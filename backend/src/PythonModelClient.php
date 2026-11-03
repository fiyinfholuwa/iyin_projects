<?php
declare(strict_types=1);

namespace FraudGuard;

final class PythonModelClient
{
    public function __construct(private string $scriptPath, private string $pythonBinary = 'python3') {}

    public function score(array $features): array
    {
        $payload = json_encode(['features' => $features], JSON_UNESCAPED_SLASHES);
        $command = escapeshellcmd($this->pythonBinary) . ' ' . escapeshellarg($this->scriptPath);
        $descriptor = [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']];
        $process = proc_open($command, $descriptor, $pipes);
        if (!is_resource($process)) {
            return $this->fallback($features);
        }
        fwrite($pipes[0], $payload . PHP_EOL);
        fclose($pipes[0]);
        $output = stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exitCode = proc_close($process);
        $result = json_decode((string) $output, true);
        return $exitCode === 0 && is_array($result) && isset($result['score'])
            ? $result
            : $this->fallback($features);
    }

    private function fallback(array $features): array
    {
        $weights = [
            'amount' => 0.25, 'hour' => 0.08, 'time_since_last_tx' => -0.08,
            'tx_count_24h' => 0.18, 'avg_amount_7d' => 0.10, 'distance_from_home_km' => 0.35,
            'merchant_risk_score' => 0.40, 'new_device_flag' => 0.35,
            'new_merchant_flag' => 0.25, 'velocity_1h' => 0.25, 'is_foreign' => 0.25,
            'account_age_days' => -0.08,
        ];
        $raw = -2.0;
        $contributions = [];
        foreach ($weights as $feature => $weight) {
            $value = (float) ($features[$feature] ?? 0);
            $contribution = $value * $weight;
            $raw += $contribution;
            $contributions[] = ['feature' => $feature, 'impact' => round($contribution, 4)];
        }
        $score = 1 / (1 + exp(-$raw));
        usort($contributions, fn(array $a, array $b): int => abs($b['impact']) <=> abs($a['impact']));
        return ['score' => round($score, 6), 'explanations' => array_slice($contributions, 0, 5), 'engine' => 'php-fallback'];
    }
}

