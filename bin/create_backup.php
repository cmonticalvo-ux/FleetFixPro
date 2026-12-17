<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

if ($argc !== 2 || trim($argv[1]) === '') {
    fwrite(STDERR, "Usage: php bin/create_backup.php <new-backup-file.json>\n");
    exit(2);
}

try {
    $config = require dirname(__DIR__) . '/config.php';
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $config['db_host'],
        $config['db_port'],
        $config['db_name']
    );
    $pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $row = $pdo->query('SELECT state_json, revision FROM app_state WHERE id = 1')->fetch();
    if (!$row || (int) $row['revision'] === 0 || !is_array(json_decode((string) $row['state_json'], true))) {
        throw new RuntimeException('There is no initialized application state to back up.');
    }

    $stateJson = (string) $row['state_json'];
    $backup = [
        'format' => 'fleetfix-backup-v1',
        'createdAt' => gmdate('c'),
        'revision' => (int) $row['revision'],
        'sourceStateSha256' => hash('sha256', $stateJson),
        'stateJson' => $stateJson,
    ];
    $encoded = json_encode($backup, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    $handle = fopen($argv[1], 'x');
    if ($handle === false) {
        throw new RuntimeException('Could not create the backup file. Choose a new path that does not already exist.');
    }
    try {
        $contents = $encoded . PHP_EOL;
        $offset = 0;
        while ($offset < strlen($contents)) {
            $written = fwrite($handle, substr($contents, $offset));
            if ($written === false || $written === 0) {
                throw new RuntimeException('Could not write the complete backup file.');
            }
            $offset += $written;
        }
    } finally {
        fclose($handle);
    }
    fwrite(STDOUT, "Backup created. User accounts and passwords are not included.\n");
} catch (Throwable $error) {
    fwrite(STDERR, 'Backup failed: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
