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

    $bootstrapUser = trim((string) (getenv('FLEETFIX_BOOTSTRAP_APP_USER') ?: ''));
    $bootstrapPass = (string) (getenv('FLEETFIX_BOOTSTRAP_APP_PASS') ?: '');
    if ($bootstrapUser !== '' && $bootstrapPass !== '') {
        if (!preg_match('/^[A-Za-z0-9_]{1,32}$/', $bootstrapUser)) {
            throw new RuntimeException('The bootstrap application username is invalid.');
        }
        if (strtolower($config['db_user']) !== 'root') {
            throw new RuntimeException('Dedicated-account bootstrap must connect with the MySQL root account.');
        }

        $quotedUser = $pdo->quote($bootstrapUser);
        $quotedPass = $pdo->quote($bootstrapPass);
        if (!preg_match('/^[A-Za-z0-9_]+$/', $config['db_name'])) {
            throw new RuntimeException('The bootstrap database name is invalid.');
        }
        $pdo->exec("CREATE USER IF NOT EXISTS $quotedUser@'%' IDENTIFIED BY $quotedPass");
        $pdo->exec("ALTER USER $quotedUser@'%' IDENTIFIED BY $quotedPass");
        $pdo->exec('GRANT ALL PRIVILEGES ON `' . $config['db_name'] . "`.* TO $quotedUser@'%'");
        $pdo->exec('FLUSH PRIVILEGES');
    }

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
