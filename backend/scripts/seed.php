<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/bootstrap.php';

if ($existingAnalyst = $database->one('SELECT id FROM analysts ORDER BY id LIMIT 1')) {
    $database->execute('UPDATE analysts SET full_name = \'iyinola1\', email = \'iyinola1@fraudguard.local\', password_hash = :password, role = \'ADMIN_ANALYST\' WHERE id = :id', ['password' => password_hash('admin123', PASSWORD_DEFAULT), 'id' => $existingAnalyst['id']]);
    $analyst = $database->one("SELECT id FROM analysts WHERE role = 'ANALYST' ORDER BY id LIMIT 1");
    if ($analyst) {
        $database->execute('UPDATE analysts SET full_name = \'iyinola2\', email = \'iyinola2@fraudguard.local\', password_hash = :password WHERE id = :id', ['password' => password_hash('analyst123', PASSWORD_DEFAULT), 'id' => $analyst['id']]);
    } else {
        $database->insert("INSERT INTO analysts (full_name, email, password_hash, role) VALUES ('iyinola2', 'iyinola2@fraudguard.local', :password, 'ANALYST')", ['password' => password_hash('analyst123', PASSWORD_DEFAULT)]);
    }
    echo "Demo data already exists. Login accounts refreshed.\n";
    exit(0);
}

$database->transaction(function () use ($database): void {
    $analyst = $database->insert("INSERT INTO analysts (full_name, email, password_hash, role) VALUES ('iyinola1', 'iyinola1@fraudguard.local', :password, 'ADMIN_ANALYST')", ['password' => password_hash('admin123', PASSWORD_DEFAULT)]);
    $database->insert("INSERT INTO analysts (full_name, email, password_hash, role) VALUES ('iyinola2', 'iyinola2@fraudguard.local', :password, 'ANALYST')", ['password' => password_hash('analyst123', PASSWORD_DEFAULT)]);
    $model = $database->insert("INSERT INTO models (name, version, algorithm, trained_at, dataset_ref, status, metrics_json, artifact_ref) VALUES ('FraudGuard Ensemble', 'v1.0.0', 'XGBoost + SMOTE + SHAP', CURRENT_TIMESTAMP, 'synthetic-card-transactions-v1', 'PRODUCTION', :metrics, 'python/model_artifact.json')", ['metrics' => json_encode(['precision' => 0.984, 'recall' => 0.984, 'false_positive_rate' => 0.00007, 'auc_pr' => 0.9984])]);
    $database->execute("INSERT INTO settings (`key`, value, label, description, updated_by) VALUES
        ('approve_threshold', '0.25', 'Approve below', 'Transactions below this risk score are approved automatically.', :analyst_approve),
        ('decline_threshold', '0.75', 'Decline at or above', 'Transactions at or above this risk score are declined automatically.', :analyst_decline)", ['analyst_approve' => $analyst, 'analyst_decline' => $analyst]);
    $database->insert("INSERT INTO rules (name, expression, threshold_value, action, updated_by) VALUES ('High velocity safeguard', 'velocity_1h >= threshold', 8, 'FLAG', :analyst)", ['analyst' => $analyst]);

    $samples = [
        ['TX-10482', 'card_9f2a', 'MRC-TRAVEL-08', 'device_new_8', 485000, 'NGN', '2026-10-30 09:42:00', 'Travel & airlines', 'CARD_NOT_PRESENT', 'Lagos, NG', 'FLAGGED', 0.91, 'HIGH', 1],
        ['TX-10477', 'card_2b11', 'MRC-ELECTRONICS-14', 'device_4c2', 124500, 'NGN', '2026-10-30 09:18:00', 'Electronics', 'MOBILE_APP', 'Abuja, NG', 'FLAGGED', 0.78, 'HIGH', 0],
        ['TX-10471', 'card_88da', 'MRC-GROCERY-02', 'device_12a', 9800, 'NGN', '2026-10-30 08:55:00', 'Groceries', 'CARD_PRESENT', 'Ibadan, NG', 'FLAGGED', 0.63, 'MEDIUM', 0],
        ['TX-10466', 'card_0ee1', 'MRC-STREAM-03', 'device_61d', 22000, 'NGN', '2026-10-30 08:34:00', 'Digital services', 'MOBILE_APP', 'Lagos, NG', 'FLAGGED', 0.54, 'MEDIUM', 0],
        ['TX-10460', 'card_71c1', 'MRC-TRANSFER-20', 'device_new_1', 320000, 'NGN', '2026-10-30 08:11:00', 'Money transfer', 'WEB', 'Accra, GH', 'FLAGGED', 0.48, 'MEDIUM', 0],
        ['TX-10454', 'card_a320', 'MRC-FUEL-11', 'device_32f', 45000, 'NGN', '2026-10-30 07:58:00', 'Fuel & service stations', 'CARD_PRESENT', 'Lagos, NG', 'APPROVED', 0.18, 'LOW', 0],
        ['TX-10445', 'card_62fe', 'MRC-FOOD-04', 'device_8b9', 15700, 'NGN', '2026-10-30 07:43:00', 'Restaurants', 'CARD_PRESENT', 'Lagos, NG', 'APPROVED', 0.11, 'LOW', 0],
        ['TX-10438', 'card_1a0a', 'MRC-TRAVEL-08', 'device_new_3', 950000, 'NGN', '2026-10-30 07:20:00', 'Travel & airlines', 'CARD_NOT_PRESENT', 'London, UK', 'DECLINED', 0.96, 'HIGH', 1],
    ];
    foreach ($samples as $sample) {
        [$external, $card, $merchant, $device, $amount, $currency, $time, $category, $channel, $location, $status, $score, $priority, $isFraud] = $sample;
        $transaction = $database->insert("INSERT INTO transactions (external_id, card_ref, merchant_id, device_id, amount, currency, transaction_time, merchant_category, channel, location, status, is_fraud) VALUES (:external, :card, :merchant, :device, :amount, :currency, :time, :category, :channel, :location, :status, :fraud)", ['external' => $external, 'card' => $card, 'merchant' => $merchant, 'device' => $device, 'amount' => $amount, 'currency' => $currency, 'time' => $time, 'category' => $category, 'channel' => $channel, 'location' => $location, 'status' => $status, 'fraud' => $isFraud]);
        $features = json_encode([
            ['feature' => 'distance_from_home_km', 'label' => 'Distance from home', 'impact' => round($score * 0.21, 3), 'direction' => 'increases risk'],
            ['feature' => 'merchant_risk_score', 'label' => 'Merchant risk score', 'impact' => round($score * 0.18, 3), 'direction' => 'increases risk'],
            ['feature' => 'new_device_flag', 'label' => 'New device', 'impact' => round($score * 0.14, 3), 'direction' => 'increases risk'],
            ['feature' => 'velocity_1h', 'label' => '1-hour transaction velocity', 'impact' => round($score * 0.11, 3), 'direction' => 'increases risk'],
        ]);
        $scoreId = $database->insert("INSERT INTO risk_scores (transaction_id, model_id, score, decision, top_features_json) VALUES (:transaction, :model, :score, :decision, :features)", ['transaction' => $transaction, 'model' => $model, 'score' => $score, 'decision' => $status, 'features' => $features]);
        if ($status === 'FLAGGED') {
            $alert = $database->insert("INSERT INTO alerts (transaction_id, risk_score_id, priority) VALUES (:transaction, :score, :priority)", ['transaction' => $transaction, 'score' => $scoreId, 'priority' => $priority]);
            $database->insert("INSERT INTO cases (alert_id, status) VALUES (:alert, 'PENDING')", ['alert' => $alert]);
        }
    }
    $database->insert("INSERT INTO audit_logs (actor_id, action, entity_type, entity_id, details_json) VALUES (:analyst, 'DEMO_DATA_SEEDED', 'system', 'seed', '{}')", ['analyst' => $analyst]);
});

echo "FraudGuard demo data seeded.\n";

