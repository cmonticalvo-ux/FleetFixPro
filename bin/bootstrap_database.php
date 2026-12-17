<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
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
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $sql = file_get_contents(dirname(__DIR__) . '/schema.sql');
    if ($sql === false) {
        throw new RuntimeException('Could not read schema.sql.');
    }

    $sql = preg_replace('/\bCREATE\s+DATABASE\b[^;]*;?/i', '', $sql);
    $sql = preg_replace('/\bUSE\s+[^;]+;/i', '', $sql);

    foreach (array_filter(array_map('trim', explode(';', (string) $sql))) as $statement) {
        $pdo->exec($statement);
    }

    fwrite(STDOUT, "Database schema is ready.\n");
} catch (Throwable $error) {
    fwrite(STDERR, 'Database bootstrap failed: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
