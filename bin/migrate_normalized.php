<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/state_mirror.php';

$execute = in_array('--execute', $argv, true);
$backupPath = null;
foreach ($argv as $argument) {
    if (strpos($argument, '--confirm-backup=') === 0) {
        $backupPath = substr($argument, strlen('--confirm-backup='));
    }
}

if ($execute && (!$backupPath || !is_file($backupPath) || !is_readable($backupPath))) {
    fwrite(STDERR, "Execution requires --confirm-backup=<readable backup JSON file>.\n");
    exit(2);
}
if (!$execute && !in_array('--dry-run', $argv, true)) {
    fwrite(STDERR, "No changes made. Use --dry-run to inspect or --execute --confirm-backup=<file> to migrate.\n");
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
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $stateRow = $pdo->query('SELECT state_json, revision FROM app_state WHERE id = 1')->fetch();
    if (!$stateRow || (int) $stateRow['revision'] === 0) {
        throw new RuntimeException('Application state is not initialized.');
    }
    $stateJson = (string) $stateRow['state_json'];
    $state = json_decode($stateJson, true);
    if (!is_array($state)) {
        throw new RuntimeException('The saved application state is invalid.');
    }

    $tablesQuery = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?'
    );
    $tablesQuery->execute(['app_migrations']);
    $migrationTableExists = (int) $tablesQuery->fetchColumn() > 0;
    if ($migrationTableExists) {
        $applied = $pdo->prepare('SELECT COUNT(*) FROM app_migrations WHERE version = ?');
        $applied->execute(['001_normalized_records']);
        if ((int) $applied->fetchColumn() > 0) {
            fwrite(STDOUT, "Migration 001_normalized_records is already applied; no changes made.\n");
            exit(0);
        }
    }

    fwrite(STDOUT, 'Source revision: ' . (int) $stateRow['revision'] . PHP_EOL);
    foreach (normalized_state_tables() as $definition) {
        $collection = $definition['collection'];
        $records = $state[$collection] ?? [];
        if (!is_array($records)) {
            throw new RuntimeException('Invalid state collection: ' . $collection);
        }
        fwrite(STDOUT, sprintf("%-24s %d records\n", $collection, count($records)));
    }

    if (!$execute) {
        fwrite(STDOUT, "Dry run only. No tables or records were changed.\n");
        exit(0);
    }

    $backupContents = file_get_contents($backupPath);
    $backup = $backupContents === false ? null : json_decode($backupContents, true);
    if (!is_array($backup) ||
        ($backup['format'] ?? '') !== 'fleetfix-backup-v1' ||
        !is_string($backup['stateJson'] ?? null) ||
        !is_string($backup['sourceStateSha256'] ?? null) ||
        !hash_equals(hash('sha256', $stateJson), strtolower($backup['sourceStateSha256'])) ||
        $backup['stateJson'] !== $stateJson) {
        throw new RuntimeException('The confirmed backup does not exactly match the current database state.');
    }

    $migrationSql = file_get_contents(dirname(__DIR__) . '/migrations/001_normalized_records.sql');
    if ($migrationSql === false) {
        throw new RuntimeException('Could not read the normalized schema migration.');
    }
    $statements = preg_split('/;\s*(?:\r?\n|$)/', trim($migrationSql));
    if (!is_array($statements)) {
        throw new RuntimeException('Could not parse the normalized schema migration.');
    }
    foreach ($statements as $statement) {
        if (trim($statement) !== '') {
            $pdo->exec($statement);
        }
    }

    $pdo->beginTransaction();
    try {
        $locked = $pdo->query('SELECT state_json, revision FROM app_state WHERE id = 1 FOR UPDATE')->fetch();
        if (!$locked ||
            (string) $locked['state_json'] !== $stateJson ||
            (int) $locked['revision'] !== (int) $stateRow['revision']) {
            throw new RuntimeException('Application state changed after the backup. Create a fresh backup and retry.');
        }

        sync_normalized_state($pdo, $state);
        $mark = $pdo->prepare('INSERT INTO app_migrations (version) VALUES (?)');
        $mark->execute(['001_normalized_records']);
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }

    fwrite(STDOUT, "Migration completed. The original app_state JSON was not changed or removed.\n");
} catch (Throwable $error) {
    fwrite(STDERR, 'Migration failed: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
