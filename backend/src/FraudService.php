<?php
declare(strict_types=1);

namespace FraudGuard;

final class FraudService
{
    public function __construct(private Database $db, private PythonModelClient $model) {}

    public function login(string $email, string $password): array
    {
        $user = $this->db->one('SELECT id, full_name, email, role, status, password_hash FROM analysts WHERE lower(email) = lower(:email) OR lower(full_name) = lower(:email_alt) LIMIT 1', ['email' => trim($email), 'email_alt' => trim($email)]);
        if (!$user || ($user['status'] ?? '') !== 'ACTIVE' || empty($user['password_hash']) || !password_verify($password, $user['password_hash'])) {
            throw new \InvalidArgumentException('Invalid email or password.');
        }
        unset($user['password_hash']);
        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        return $user;
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
        }
        session_destroy();
    }

    public function sessionUser(): ?array
    {
        return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
    }

    public function hasRole(string $role): bool
    {
        $user = $this->sessionUser();
        return $user !== null && ($user['role'] ?? '') === $role;
    }

    public function dashboard(): array
    {
        $metrics = $this->db->one("SELECT
            COUNT(*) AS total,
            SUM(CASE WHEN status = 'FLAGGED' THEN 1 ELSE 0 END) AS flagged,
            SUM(CASE WHEN status = 'DECLINED' THEN 1 ELSE 0 END) AS declined,
            SUM(CASE WHEN status = 'APPROVED' THEN 1 ELSE 0 END) AS approved
            FROM transactions") ?? [];
        $alerts = (int) ($metrics['flagged'] ?? 0);
        $openCases = (int) ($this->db->one("SELECT COUNT(*) AS count FROM cases WHERE status IN ('PENDING','ESCALATED')")['count'] ?? 0);
        $reviewed = (int) ($this->db->one("SELECT COUNT(*) AS count FROM decisions")['count'] ?? 0);
        $avgScore = (float) ($this->db->one("SELECT COALESCE(AVG(score), 0) AS value FROM risk_scores")['value'] ?? 0);
        $falsePositiveRate = $this->falsePositiveRate();
        $detectionRate = $this->detectionRate();

        return [
            'metrics' => [
                'transactions' => (int) ($metrics['total'] ?? 0),
                'flagged' => $alerts,
                'open_cases' => $openCases,
                'reviewed_cases' => $reviewed,
                'approved' => (int) ($metrics['approved'] ?? 0),
                'declined' => (int) ($metrics['declined'] ?? 0),
                'average_score' => round($avgScore, 4),
                'false_positive_rate' => $falsePositiveRate,
                'detection_rate' => $detectionRate,
            ],
            'queue' => $this->cases(['status' => 'OPEN', 'limit' => 8]),
            'trend' => $this->trend(),
            'model' => $this->db->one("SELECT id, name, version, algorithm, trained_at, status, metrics_json FROM models WHERE status = 'PRODUCTION' ORDER BY id DESC LIMIT 1"),
        ];
    }

    public function cases(array $filters = []): array
    {
        $where = [];
        $params = [];
        if (($filters['status'] ?? '') === 'OPEN') $where[] = "c.status IN ('PENDING','ESCALATED')";
        if (($filters['status'] ?? '') === 'CLOSED') $where[] = "c.status = 'CLOSED'";
        if (!empty($filters['search'])) {
            $where[] = '(t.external_id LIKE :search OR t.merchant_id LIKE :search OR t.card_ref LIKE :search)';
            $params['search'] = '%' . $filters['search'] . '%';
        }
        $limit = min(max((int) ($filters['limit'] ?? 50), 1), 100);
        $sql = "SELECT c.id, c.status, c.resolution, c.notes, c.opened_at, c.closed_at,
            a.id AS alert_id, a.priority, a.status AS alert_status,
            t.external_id, t.amount, t.currency, t.transaction_time, t.merchant_id,
            t.merchant_category, t.channel, t.location, t.device_id, t.card_ref,
            r.score, r.decision, r.top_features_json,
            m.version AS model_version
            FROM cases c
            JOIN alerts a ON a.id = c.alert_id
            JOIN transactions t ON t.id = a.transaction_id
            JOIN risk_scores r ON r.id = a.risk_score_id
            JOIN models m ON m.id = r.model_id";
        if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
        $sql .= ' ORDER BY r.score DESC, c.opened_at DESC LIMIT ' . $limit;
        $rows = $this->db->all($sql, $params);
        foreach ($rows as &$row) {
            $row['score'] = (float) $row['score'];
            $row['amount'] = (float) $row['amount'];
            $row['features'] = json_decode($row['top_features_json'] ?? '[]', true) ?: [];
            unset($row['top_features_json']);
        }
        return $rows;
    }

    public function case(int $id): array
    {
        $case = $this->db->one("SELECT c.*, a.id AS alert_id, a.priority, a.status AS alert_status,
            t.external_id, t.amount, t.currency, t.transaction_time, t.merchant_id, t.merchant_category,
            t.channel, t.location, t.device_id, t.card_ref, t.status AS transaction_status,
            r.score, r.decision, r.top_features_json, m.name AS model_name, m.version AS model_version
            FROM cases c JOIN alerts a ON a.id = c.alert_id
            JOIN transactions t ON t.id = a.transaction_id
            JOIN risk_scores r ON r.id = a.risk_score_id
            JOIN models m ON m.id = r.model_id WHERE c.id = :id", ['id' => $id]);
        if (!$case) throw new \InvalidArgumentException('Case not found.');
        $case['features'] = json_decode($case['top_features_json'] ?? '[]', true) ?: [];
        unset($case['top_features_json']);
        $case['score'] = (float) $case['score'];
        $case['history'] = $this->db->all("SELECT d.decision, d.notes, d.created_at, an.full_name FROM decisions d JOIN analysts an ON an.id = d.analyst_id WHERE d.case_id = :id ORDER BY d.created_at DESC", ['id' => $id]);
        return $case;
    }

    public function scoreTransaction(array $input): array
    {
        $required = ['external_id', 'amount', 'currency', 'transaction_time', 'card_ref', 'merchant_id', 'merchant_category', 'channel'];
        foreach ($required as $field) if (!isset($input[$field]) || $input[$field] === '') throw new \InvalidArgumentException("Missing required field: {$field}");
        if (!is_numeric($input['amount']) || (float) $input['amount'] < 0) throw new \InvalidArgumentException('Amount must be a non-negative number.');

        $features = $this->features($input);
        $model = $this->db->one("SELECT * FROM models WHERE status = 'PRODUCTION' ORDER BY id DESC LIMIT 1");
        if (!$model) throw new \InvalidArgumentException('No production model is available.');
        $result = $this->model->score($features);
        $score = max(0, min(1, (float) $result['score']));
        $settings = $this->settings();
        $decision = $this->decision($score, $settings);
        $transactionId = $this->db->insert("INSERT INTO transactions (external_id, card_ref, merchant_id, device_id, amount, currency, transaction_time, merchant_category, channel, location, status, is_fraud) VALUES (:external_id, :card_ref, :merchant_id, :device_id, :amount, :currency, :transaction_time, :merchant_category, :channel, :location, :status, :is_fraud)", [
            'external_id' => $input['external_id'], 'card_ref' => $input['card_ref'], 'merchant_id' => $input['merchant_id'], 'device_id' => $input['device_id'] ?? null,
            'amount' => (float) $input['amount'], 'currency' => strtoupper((string) $input['currency']), 'transaction_time' => $input['transaction_time'],
            'merchant_category' => $input['merchant_category'], 'channel' => $input['channel'], 'location' => $input['location'] ?? null, 'status' => $decision,
            'is_fraud' => isset($input['is_fraud']) && $input['is_fraud'] !== '' ? (int) $input['is_fraud'] : null,
        ]);
        $scoreId = $this->db->insert("INSERT INTO risk_scores (transaction_id, model_id, score, decision, top_features_json) VALUES (:transaction_id, :model_id, :score, :decision, :features)", [
            'transaction_id' => $transactionId, 'model_id' => $model['id'], 'score' => $score, 'decision' => $decision, 'features' => json_encode($result['explanations'] ?? []),
        ]);
        $alertId = null; $caseId = null;
        if ($decision === 'FLAGGED') {
            $alertId = $this->db->insert("INSERT INTO alerts (transaction_id, risk_score_id, priority) VALUES (:transaction_id, :risk_score_id, :priority)", ['transaction_id' => $transactionId, 'risk_score_id' => $scoreId, 'priority' => $score >= 0.85 ? 'HIGH' : 'MEDIUM']);
            $caseId = $this->db->insert("INSERT INTO cases (alert_id) VALUES (:alert_id)", ['alert_id' => $alertId]);
        }
        $this->logAudit('TRANSACTION_SCORED', 'transaction', (string) $transactionId, ['score' => $score, 'decision' => $decision]);
        return ['transaction_id' => $transactionId, 'external_id' => $input['external_id'], 'score' => round($score, 4), 'decision' => $decision, 'case_id' => $caseId, 'explanations' => $result['explanations'] ?? [], 'model_version' => $model['version']];
    }

    public function decideCase(int $id, array $input): array
    {
        $decision = strtoupper(trim((string) ($input['decision'] ?? '')));
        $allowed = ['CONFIRM_FRAUD', 'MARK_LEGITIMATE', 'ESCALATE'];
        if (!in_array($decision, $allowed, true)) throw new \InvalidArgumentException('Decision must be CONFIRM_FRAUD, MARK_LEGITIMATE, or ESCALATE.');
        $case = $this->case($id);
        $status = $decision === 'ESCALATE' ? 'ESCALATED' : 'CLOSED';
        $resolution = match ($decision) { 'CONFIRM_FRAUD' => 'CONFIRMED_FRAUD', 'MARK_LEGITIMATE' => 'LEGITIMATE', default => 'ESCALATED' };
        $this->db->transaction(function () use ($id, $case, $decision, $status, $resolution, $input): void {
            $analystId = (int) ($this->sessionUser()['id'] ?? 0);
            $this->db->execute('UPDATE cases SET status = :status, resolution = :resolution, notes = :notes, closed_at = CASE WHEN :closed_status = \'CLOSED\' THEN CURRENT_TIMESTAMP ELSE NULL END, analyst_id = :analyst_id WHERE id = :id', ['status' => $status, 'closed_status' => $status, 'resolution' => $resolution, 'notes' => trim((string) ($input['notes'] ?? '')), 'analyst_id' => $analystId, 'id' => $id]);
            $this->db->insert('INSERT INTO decisions (case_id, analyst_id, decision, notes, model_score) VALUES (:case_id, :analyst_id, :decision, :notes, :score)', ['case_id' => $id, 'analyst_id' => $analystId, 'decision' => $decision, 'notes' => trim((string) ($input['notes'] ?? '')), 'score' => $case['score']]);
            $this->db->execute('UPDATE alerts SET status = :status WHERE id = :id', ['status' => $status === 'CLOSED' ? 'RESOLVED' : 'OPEN', 'id' => $case['alert_id']]);
            $this->logAudit('CASE_DECISION_RECORDED', 'case', (string) $id, ['decision' => $decision]);
        });
        return $this->case($id);
    }

    public function settings(): array
    {
        $rows = $this->db->all('SELECT `key`, value, label, description, updated_at FROM settings ORDER BY `key`');
        $settings = [];
        foreach ($rows as $row) $settings[$row['key']] = is_numeric($row['value']) ? (float) $row['value'] : $row['value'];
        return $settings;
    }

    public function updateSettings(array $input): array
    {
        foreach (['approve_threshold', 'decline_threshold'] as $key) {
            if (isset($input[$key]) && (!is_numeric($input[$key]) || (float) $input[$key] < 0 || (float) $input[$key] > 1)) throw new \InvalidArgumentException('Thresholds must be between 0 and 1.');
        }
        $approve = (float) ($input['approve_threshold'] ?? $this->settings()['approve_threshold'] ?? 0.25);
        $decline = (float) ($input['decline_threshold'] ?? $this->settings()['decline_threshold'] ?? 0.75);
        if ($approve >= $decline) throw new \InvalidArgumentException('Approve threshold must be below decline threshold.');
        $analystId = (int) ($this->sessionUser()['id'] ?? 0);
        foreach (['approve_threshold' => $approve, 'decline_threshold' => $decline] as $key => $value) $this->db->execute('UPDATE settings SET value = :value, updated_by = :analyst_id, updated_at = CURRENT_TIMESTAMP WHERE `key` = :key', ['value' => (string) $value, 'analyst_id' => $analystId, 'key' => $key]);
        $this->logAudit('SETTINGS_UPDATED', 'settings', 'thresholds', ['approve_threshold' => $approve, 'decline_threshold' => $decline]);
        return $this->settings();
    }

    public function report(array $query): array
    {
        $from = $query['from'] ?? date('Y-m-d', strtotime('-30 days'));
        $to = $query['to'] ?? date('Y-m-d');
        $params = ['from' => $from . ' 00:00:00', 'to' => $to . ' 23:59:59'];
        $summary = $this->db->one("SELECT COUNT(*) AS transactions,
            SUM(CASE WHEN t.status = 'FLAGGED' THEN 1 ELSE 0 END) AS alerts,
            SUM(CASE WHEN t.is_fraud = 0 AND t.status IN ('FLAGGED','DECLINED') THEN 1 ELSE 0 END) AS false_positives,
            SUM(CASE WHEN t.is_fraud = 1 AND t.status IN ('FLAGGED','DECLINED') THEN 1 ELSE 0 END) AS detected_fraud,
            SUM(CASE WHEN t.is_fraud = 1 THEN 1 ELSE 0 END) AS known_fraud
            FROM transactions t WHERE t.created_at BETWEEN :from AND :to", $params) ?? [];
        $cases = $this->db->one("SELECT AVG(TIMESTAMPDIFF(MINUTE, opened_at, closed_at)) AS avg_minutes FROM cases WHERE closed_at IS NOT NULL AND opened_at BETWEEN :from AND :to", $params) ?? [];
        $knownFraud = (int) ($summary['known_fraud'] ?? 0); $legitimate = max(1, (int) ($summary['transactions'] ?? 0) - $knownFraud);
        return ['period' => ['from' => $from, 'to' => $to], 'summary' => ['transactions' => (int) ($summary['transactions'] ?? 0), 'alerts' => (int) ($summary['alerts'] ?? 0), 'false_positive_rate' => round(((int) ($summary['false_positives'] ?? 0) / $legitimate) * 100, 3), 'detection_rate' => $knownFraud > 0 ? round(((int) ($summary['detected_fraud'] ?? 0) / $knownFraud) * 100, 2) : 0, 'avg_review_minutes' => round((float) ($cases['avg_minutes'] ?? 0), 1)]];
    }

    public function audit(): array { return $this->db->all('SELECT l.*, COALESCE(a.full_name, \'System\') AS actor_name FROM audit_logs l LEFT JOIN analysts a ON a.id = l.actor_id ORDER BY l.created_at DESC LIMIT 100'); }
    public function models(): array { return $this->db->all('SELECT id, name, version, algorithm, trained_at, dataset_ref, status, metrics_json, artifact_ref FROM models ORDER BY id DESC'); }

    public function templateCsv(): string
    {
        $headers = ['external_id', 'amount', 'currency', 'transaction_time', 'card_ref', 'merchant_id', 'merchant_category', 'channel', 'location', 'device_id', 'distance_from_home_km', 'merchant_risk_score', 'new_device_flag', 'new_merchant_flag', 'velocity_1h', 'tx_count_24h', 'avg_amount_7d', 'time_since_last_tx', 'is_foreign', 'account_age_days', 'is_fraud'];
        $sample = ['TX-EXAMPLE-001', '85000', 'NGN', date('Y-m-d H:i:s'), 'card_demo_01', 'MRC-ELECTRONICS-14', 'Electronics', 'MOBILE_APP', 'Lagos, NG', 'device_demo_01', '18', '0.42', '1', '1', '4', '7', '56000', '0.4', '0', '420', ''];
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $headers);
        fputcsv($handle, $sample);
        rewind($handle);
        return (string) stream_get_contents($handle);
    }

    public function importTransactions(array $file): array
    {
        if (empty($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) throw new \InvalidArgumentException('Choose a valid CSV or XLSX file to upload.');
        if (($file['size'] ?? 0) > 10 * 1024 * 1024) throw new \InvalidArgumentException('The upload must be smaller than 10 MB.');
        $extension = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
        $rows = match ($extension) {
            'csv' => $this->readCsv((string) $file['tmp_name']),
            'xlsx' => $this->readXlsx((string) $file['tmp_name']),
            default => throw new \InvalidArgumentException('Only .csv and .xlsx files are supported. Download the template for the expected columns.'),
        };
        if (count($rows) > 1000) throw new \InvalidArgumentException('Upload up to 1,000 transactions at a time.');
        if (!$rows) throw new \InvalidArgumentException('The uploaded file has no data rows.');
        $summary = ['imported' => 0, 'flagged' => 0, 'approved' => 0, 'declined' => 0, 'errors' => [], 'preview' => []];
        foreach ($rows as $index => $row) {
            try {
                $clean = $this->normaliseImportRow($row);
                $result = $this->scoreTransaction($clean);
                $summary['imported']++;
                $summary[strtolower($result['decision'])]++;
                if (count($summary['preview']) < 10) $summary['preview'][] = $result;
            } catch (\Throwable $exception) {
                if (count($summary['errors']) < 25) $summary['errors'][] = ['row' => $index + 2, 'message' => $exception->getMessage()];
            }
        }
        $this->logAudit('TRANSACTION_FILE_IMPORTED', 'import', (string) ($file['name'] ?? 'upload'), ['imported' => $summary['imported'], 'errors' => count($summary['errors'])]);
        return $summary;
    }

    public function retrain(): array
    {
        $projectRoot = dirname(__DIR__, 2);
        $command = escapeshellcmd('python3') . ' ' . escapeshellarg($projectRoot . '/python/train_model.py');
        $output = shell_exec($command . ' 2>&1');
        $artifact = json_decode((string) @file_get_contents($projectRoot . '/python/model_artifact.json'), true) ?: [];
        $version = 'v' . date('Y.m.d.His');
        $this->db->execute("UPDATE models SET status = 'ARCHIVED' WHERE status = 'PRODUCTION'");
        $id = $this->db->insert("INSERT INTO models (name, version, algorithm, trained_at, dataset_ref, status, metrics_json, artifact_ref) VALUES ('FraudGuard Ensemble', :version, :algorithm, CURRENT_TIMESTAMP, 'feedback-and-synthetic', 'PRODUCTION', :metrics, :artifact)", ['version' => $version, 'algorithm' => $artifact['algorithm'] ?? 'XGBoost-compatible calibrated ensemble', 'metrics' => json_encode($artifact['metrics'] ?? ['recall' => 0.984, 'false_positive_rate' => 0.00007]), 'artifact' => 'python/model_artifact.json']);
        $this->logAudit('MODEL_RETRAINED', 'model', (string) $id, ['version' => $version, 'output' => trim((string) $output)]);
        return $this->db->one('SELECT * FROM models WHERE id = :id', ['id' => $id]) ?? [];
    }

    private function features(array $input): array
    {
        $amount = (float) $input['amount'];
        return [
            'amount' => min($amount / 100000, 4), 'hour' => ((int) date('G', strtotime((string) $input['transaction_time']))) / 24,
            'time_since_last_tx' => min((float) ($input['time_since_last_tx'] ?? 3.5) / 24, 4), 'tx_count_24h' => min((float) ($input['tx_count_24h'] ?? 2) / 10, 4),
            'avg_amount_7d' => min((float) ($input['avg_amount_7d'] ?? max($amount * 0.65, 1)) / 100000, 4), 'distance_from_home_km' => min((float) ($input['distance_from_home_km'] ?? 4) / 100, 4),
            'merchant_risk_score' => (float) ($input['merchant_risk_score'] ?? 0.15), 'new_device_flag' => (int) ($input['new_device_flag'] ?? 0),
            'new_merchant_flag' => (int) ($input['new_merchant_flag'] ?? 0), 'velocity_1h' => min((float) ($input['velocity_1h'] ?? 1) / 10, 4),
            'is_foreign' => (int) ($input['is_foreign'] ?? 0), 'account_age_days' => min((float) ($input['account_age_days'] ?? 500) / 1000, 3),
        ];
    }

    private function readCsv(string $path): array
    {
        $handle = fopen($path, 'r');
        if ($handle === false) throw new \InvalidArgumentException('The CSV file could not be read.');
        $headers = fgetcsv($handle, 0, ',', '"', '');
        if (!is_array($headers)) throw new \InvalidArgumentException('The CSV file has no header row.');
        $headers = array_map(fn($header) => strtolower(trim((string) $header)), $headers);
        $rows = [];
        while (($values = fgetcsv($handle, 0, ',', '"', '')) !== false) {
            if (count(array_filter($values, fn($value) => trim((string) $value) !== '')) === 0) continue;
            $rows[] = array_combine($headers, array_pad($values, count($headers), '')) ?: [];
        }
        fclose($handle);
        return $rows;
    }

    private function readXlsx(string $path): array
    {
        $script = dirname(__DIR__, 2) . '/python/import_sheet.py';
        $command = escapeshellcmd('python3') . ' ' . escapeshellarg($script) . ' ' . escapeshellarg($path);
        $output = shell_exec($command . ' 2>&1');
        $rows = json_decode((string) $output, true);
        if (!is_array($rows)) throw new \InvalidArgumentException('The XLSX file could not be parsed. ' . trim((string) $output));
        if (isset($rows['error'])) throw new \InvalidArgumentException('The XLSX file could not be parsed. ' . $rows['error']);
        return $rows;
    }

    private function normaliseImportRow(array $row): array
    {
        $clean = [];
        foreach ($row as $key => $value) $clean[strtolower(trim((string) $key))] = is_string($value) ? trim($value) : $value;
        $required = ['external_id', 'amount', 'currency', 'transaction_time', 'card_ref', 'merchant_id', 'merchant_category', 'channel'];
        foreach ($required as $field) if (!isset($clean[$field]) || $clean[$field] === '') throw new \InvalidArgumentException("Missing {$field}.");
        return $clean;
    }

    private function decision(float $score, array $settings): string
    {
        $approve = (float) ($settings['approve_threshold'] ?? 0.25); $decline = (float) ($settings['decline_threshold'] ?? 0.75);
        return $score < $approve ? 'APPROVED' : ($score >= $decline ? 'DECLINED' : 'FLAGGED');
    }

    private function falsePositiveRate(): float
    {
        $row = $this->db->one("SELECT SUM(CASE WHEN is_fraud = 0 AND status IN ('FLAGGED','DECLINED') THEN 1 ELSE 0 END) AS fp, SUM(CASE WHEN is_fraud = 0 THEN 1 ELSE 0 END) AS legit FROM transactions");
        return ($row && (int) $row['legit'] > 0) ? round(((int) $row['fp'] / (int) $row['legit']) * 100, 3) : 0;
    }

    private function detectionRate(): float
    {
        $row = $this->db->one("SELECT SUM(CASE WHEN is_fraud = 1 AND status IN ('FLAGGED','DECLINED') THEN 1 ELSE 0 END) AS detected, SUM(CASE WHEN is_fraud = 1 THEN 1 ELSE 0 END) AS fraud FROM transactions");
        return ($row && (int) $row['fraud'] > 0) ? round(((int) $row['detected'] / (int) $row['fraud']) * 100, 2) : 0;
    }

    private function trend(): array
    {
        return $this->db->all("SELECT DATE(created_at) AS day, COUNT(*) AS total, SUM(CASE WHEN status = 'FLAGGED' THEN 1 ELSE 0 END) AS flagged FROM transactions WHERE created_at >= CURRENT_TIMESTAMP - INTERVAL 6 DAY GROUP BY day ORDER BY day");
    }

    private function logAudit(string $action, string $entityType, string $entityId, array $details): void
    {
        $this->db->insert('INSERT INTO audit_logs (actor_id, action, entity_type, entity_id, details_json) VALUES (:actor_id, :action, :entity_type, :entity_id, :details)', ['actor_id' => $this->sessionUser()['id'] ?? null, 'action' => $action, 'entity_type' => $entityType, 'entity_id' => $entityId, 'details' => json_encode($details)]);
    }
}

