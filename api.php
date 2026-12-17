<?php
declare(strict_types=1);

if (strtolower((string) (getenv('FLEETFIX_ENV') ?: 'development')) === 'production') {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    error_reporting(E_ALL);
}

require_once __DIR__ . '/state_mirror.php';

function respond(array $body, int $status = 200): void
{
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function require_user(): array
{
    if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
        respond(['error' => 'Please sign in again.'], 401);
    }

    return $_SESSION['user'];
}

function require_admin(array $user): void
{
    if (($user['role'] ?? '') !== 'Admin') {
        respond(['error' => 'Administrator access is required.'], 403);
    }
}

function require_admin_or_owner(array $user): void
{
    if (!in_array($user['role'] ?? '', ['Admin', 'Owner'], true)) {
        respond(['error' => 'Administrator or Owner access is required.'], 403);
    }
}

function clean_user(PDO $pdo, int $id): ?array
{
    $query = $pdo->prepare('SELECT id, username, display_name AS name, user_role AS role FROM app_users WHERE id = ?');
    $query->execute([$id]);
    $user = $query->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        return null;
    }

    $user['id'] = (int) $user['id'];
    return $user;
}

function establish_session(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'username' => (string) $user['username'],
        'name' => (string) $user['name'],
        'role' => (string) $user['role'],
    ];
}

function read_state(PDO $pdo, ?int &$revision = null, bool $forUpdate = false): ?array
{
    $query = $pdo->query(
        'SELECT state_json, revision FROM app_state WHERE id = 1' .
        ($forUpdate ? ' FOR UPDATE' : '')
    );
    $row = $query->fetch();
    if (!$row) {
        $revision = 0;
        return null;
    }

    $revision = (int) $row['revision'];
    if ($revision === 0) {
        return null;
    }

    $state = json_decode((string) $row['state_json'], true);
    if (!is_array($state)) {
        throw new RuntimeException('The saved application data is invalid.');
    }

    if (normalized_migration_active($pdo)) {
        $state = read_normalized_state($pdo, $state);
    }

    return $state;
}

function state_collections(): array
{
    return [
        'fleet',
        'workOrders',
        'mechanics',
        'drivers',
        'maintenanceSchedules',
        'workOrderTimeline',
        'maintenanceHistory',
        'inventory',
        'notifications',
    ];
}

function optional_state_collections(): array
{
    return ['userHistory', 'driverShifts', 'technicianIncentives'];
}

function normalized_migration_active(PDO $pdo): bool
{
    $query = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?'
    );
    $query->execute(['app_migrations']);
    if ((int) $query->fetchColumn() === 0) {
        return false;
    }

    $query = $pdo->prepare('SELECT COUNT(*) FROM app_migrations WHERE version = ?');
    $query->execute(['001_normalized_records']);
    return (int) $query->fetchColumn() > 0;
}

function read_normalized_state(PDO $pdo, array $state): array
{
    foreach (normalized_state_tables() as $table => $definition) {
        $collection = $definition['collection'];
        $rows = $pdo->query('SELECT record_json FROM `' . $table . '`')->fetchAll(PDO::FETCH_COLUMN);
        $byId = [];
        foreach ($rows as $recordJson) {
            $record = json_decode((string) $recordJson, true);
            if (!is_array($record) || !isset($record['id'])) {
                throw new RuntimeException('The normalized ' . $collection . ' data is invalid.');
            }
            $byId[(string) $record['id']] = $record;
        }

        $ordered = [];
        foreach (is_array($state[$collection] ?? null) ? $state[$collection] : [] as $previous) {
            if (is_array($previous) && isset($previous['id'])) {
                $id = (string) $previous['id'];
                if (isset($byId[$id])) {
                    $ordered[] = $byId[$id];
                    unset($byId[$id]);
                }
            }
        }
        foreach ($byId as $record) {
            $ordered[] = $record;
        }
        $state[$collection] = $ordered;
    }

    return $state;
}

function deny_state_change(PDO $pdo, string $message): void
{
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    respond(['error' => $message], 403);
}

function records_by_id(array $records): array
{
    $indexed = [];
    foreach ($records as $record) {
        if (is_array($record) && isset($record['id'])) {
            $indexed[(string) $record['id']] = $record;
        }
    }
    return $indexed;
}

function assert_records_append_only(PDO $pdo, array $before, array $after, string $label): void
{
    $afterById = records_by_id($after);
    foreach (records_by_id($before) as $id => $record) {
        if (!isset($afterById[$id]) || $afterById[$id] !== $record) {
            deny_state_change($pdo, 'Your role cannot edit or remove existing ' . $label . ' records.');
        }
    }
}

function validate_staff_state(PDO $pdo, array $existing, array &$state, array $user): void
{
    $editable = ['workOrders', 'workOrderTimeline', 'maintenanceHistory', 'inventory', 'notifications', 'drivers', 'maintenanceSchedules', 'driverShifts'];
    foreach (array_merge(state_collections(), optional_state_collections()) as $collection) {
        if (!in_array($collection, $editable, true) &&
            ($state[$collection] ?? null) !== ($existing[$collection] ?? [])) {
            deny_state_change($pdo, 'Your role cannot change ' . $collection . ' records.');
        }
    }

    assert_records_append_only($pdo, $existing['workOrderTimeline'] ?? [], $state['workOrderTimeline'], 'work-order timeline');
    assert_records_append_only($pdo, $existing['maintenanceHistory'] ?? [], $state['maintenanceHistory'], 'maintenance history');
    assert_records_append_only($pdo, $existing['driverShifts'] ?? [], $state['driverShifts'], 'driver shift');

    $beforeWorkOrders = records_by_id($existing['workOrders'] ?? []);
    $afterWorkOrders = records_by_id($state['workOrders']);
    $approvalResubmissions = [];
    foreach ($beforeWorkOrders as $id => $before) {
        $after = $afterWorkOrders[$id] ?? null;
        if ($after === null) {
            deny_state_change($pdo, 'Your role cannot delete work orders.');
        }
        $approvalChanged = false;
        foreach (['approvalStatus', 'approvedBy', 'approvedAt', 'approvalNote'] as $approvalField) {
            if (($after[$approvalField] ?? null) !== ($before[$approvalField] ?? null)) {
                $approvalChanged = true;
            }
        }
        if ($approvalChanged) {
            $isResubmission = ($before['approvalStatus'] ?? '') === 'Changes Requested' &&
                ($after['approvalStatus'] ?? '') === 'Pending' &&
                empty($after['approvedBy']) && empty($after['approvedAt']) && empty($after['approvalNote']);
            if (!$isResubmission) {
                deny_state_change($pdo, 'Only an Admin or Owner can change work-order approval.');
            }
            $approvalResubmissions[$id] = $after;
        }
    }
    foreach ($afterWorkOrders as $id => $after) {
        if (!isset($beforeWorkOrders[$id]) &&
            (($after['approvalStatus'] ?? '') !== 'Pending' ||
                !empty($after['approvedBy']) || !empty($after['approvedAt']) || !empty($after['approvalNote']))) {
            deny_state_change($pdo, 'New Staff work orders must be submitted as pending approval.');
        }
    }
    $newWorkOrders = [];
    foreach ($afterWorkOrders as $id => $workOrder) {
        if (!isset($beforeWorkOrders[$id])) {
            $newWorkOrders[$id] = $workOrder;
        }
    }

    $beforeInventory = records_by_id($existing['inventory'] ?? []);
    $afterInventory = records_by_id($state['inventory']);
    foreach ($beforeInventory as $id => $before) {
        $after = $afterInventory[$id] ?? null;
        if ($after === null) {
            deny_state_change($pdo, 'Your role cannot delete inventory records.');
        }
        $expected = $before;
        $expected['quantity'] = $after['quantity'] ?? null;
        if ($expected !== $after) {
            deny_state_change($pdo, 'Your role can only adjust inventory quantities on existing parts.');
        }
    }

    $beforeNotifications = records_by_id($existing['notifications'] ?? []);
    $afterNotifications = records_by_id($state['notifications']);
    $canonicalNotifications = [];
    foreach ($existing['notifications'] ?? [] as $before) {
        if (!is_array($before) || !isset($before['id'])) {
            continue;
        }
        $id = (string) $before['id'];
        $after = $afterNotifications[$id] ?? null;
        if ($after === null) {
            deny_state_change($pdo, 'Your role cannot delete notifications.');
        }
        if (is_array($before['targetRoles'] ?? null)) {
            if ($after !== $before) {
                deny_state_change($pdo, 'Your role cannot change Admin or Owner notifications.');
            }
            $canonicalNotifications[] = $before;
            continue;
        }

        $expected = $before;
        $expected['read'] = !empty($after['read']);
        if ($expected !== $after) {
            deny_state_change($pdo, 'Your role can only mark general notifications as read.');
        }
        $canonicalNotifications[] = $expected;
    }

    foreach ($state['notifications'] as $notification) {
        if (!is_array($notification) || !isset($notification['id'])) {
            deny_state_change($pdo, 'Invalid notification data.');
        }
        if (!isset($beforeNotifications[(string) $notification['id']])) {
            $workOrderId = (string) ($notification['workOrderId'] ?? '');
            $requestExists = isset($newWorkOrders[$workOrderId]) || isset($approvalResubmissions[$workOrderId]);
            if (($notification['targetRoles'] ?? null) !== ['Admin', 'Owner'] || !$requestExists) {
                deny_state_change($pdo, 'Staff notifications must be tied to a pending work-order request.');
            }
        }
    }

    foreach (array_merge($newWorkOrders, $approvalResubmissions) as $workOrderId => $workOrder) {
        if (($workOrder['approvalStatus'] ?? '') !== 'Pending') {
            deny_state_change($pdo, 'New Staff work orders must be submitted as pending approval.');
        }
        $canonicalNotifications[] = [
            'id' => 'NOTIF-' . bin2hex(random_bytes(8)),
            'title' => 'Work Order Approval Requested',
            'message' => (string) ($user['name'] ?? 'Staff') . ' requested approval for ' .
                $workOrderId . ' (' . (string) ($workOrder['truck'] ?? '') . ').',
            'type' => 'info',
            'time' => date('Y-m-d H:i:s'),
            'createdAt' => gmdate('c'),
            'read' => false,
            'readBy' => [],
            'targetRoles' => ['Admin', 'Owner'],
            'workOrderId' => $workOrderId,
        ];
    }
    $state['notifications'] = $canonicalNotifications;
}

function audit_state_changes(?array $existing, array $state, array $user): array
{
    if ($existing === null) {
        return [];
    }

    $labels = [
        'fleet' => 'Vehicle',
        'workOrders' => 'Work order',
        'mechanics' => 'Technician',
        'drivers' => 'Driver',
        'maintenanceSchedules' => 'Maintenance schedule',
        'workOrderTimeline' => 'Work-order timeline',
        'maintenanceHistory' => 'Maintenance history',
        'inventory' => 'Inventory part',
        'driverShifts' => 'Driver shift',
        'technicianIncentives' => 'Technician incentive',
    ];
    $events = [];
    foreach ($labels as $collection => $label) {
        $before = records_by_id($existing[$collection] ?? []);
        $after = records_by_id($state[$collection] ?? []);
        foreach (array_unique(array_merge(array_keys($before), array_keys($after))) as $id) {
            $oldRecord = $before[$id] ?? null;
            $newRecord = $after[$id] ?? null;
            if ($oldRecord === $newRecord) {
                continue;
            }

            if ($oldRecord === null) {
                $action = 'Created';
            } elseif ($newRecord === null) {
                $action = 'Deleted';
            } elseif ($collection === 'workOrders' &&
                ($oldRecord['approvalStatus'] ?? '') !== ($newRecord['approvalStatus'] ?? '')) {
                $action = match ((string) ($newRecord['approvalStatus'] ?? '')) {
                    'Approved' => 'Approved',
                    'Rejected' => 'Rejected',
                    'Changes Requested' => 'Returned for changes',
                    default => 'Changed approval status',
                };
            } elseif ($collection === 'workOrders' &&
                ($oldRecord['status'] ?? '') !== ($newRecord['status'] ?? '')) {
                $action = 'Changed status to ' . (string) ($newRecord['status'] ?? '');
            } elseif ($collection === 'inventory' &&
                ($oldRecord['quantity'] ?? null) !== ($newRecord['quantity'] ?? null)) {
                $action = 'Adjusted stock';
            } else {
                $action = 'Updated';
            }

            $events[] = [
                'id' => 'LOG-' . bin2hex(random_bytes(8)),
                'userId' => (int) ($user['id'] ?? 0),
                'userName' => (string) ($user['name'] ?? ''),
                'role' => (string) ($user['role'] ?? ''),
                'action' => $action,
                'recordType' => $label,
                'recordId' => (string) $id,
                'createdAt' => gmdate('c'),
            ];
        }
    }

    return $events;
}

function persist_audit_events(PDO $pdo, array $events): void
{
    if ($events === []) {
        return;
    }

    $insert = $pdo->prepare(
        'INSERT INTO audit_log (actor_id, actor_name, actor_role, action, record_type, affected_record_id) ' .
        'VALUES (?, ?, ?, ?, ?, ?)'
    );
    foreach ($events as $event) {
        $insert->execute([
            $event['userId'] ?: null,
            $event['userName'],
            $event['role'],
            $event['action'],
            $event['recordType'],
            $event['recordId'],
        ]);
    }
}

function append_system_audit_event(PDO $pdo, array $actor, string $action, string $recordType, string $recordId): array
{
    $ownsTransaction = !$pdo->inTransaction();
    if ($ownsTransaction) {
        $pdo->beginTransaction();
    }

    try {
        $revision = 0;
        $state = read_state($pdo, $revision, true);
        if ($state === null) {
            $state = array_fill_keys(array_merge(state_collections(), optional_state_collections()), []);
        }
        foreach (array_merge(state_collections(), optional_state_collections()) as $collection) {
            if (!isset($state[$collection]) || !is_array($state[$collection])) {
                $state[$collection] = [];
            }
        }

        $event = [
            'id' => 'LOG-' . bin2hex(random_bytes(8)),
            'userId' => (int) ($actor['id'] ?? 0),
            'userName' => (string) ($actor['name'] ?? ''),
            'role' => (string) ($actor['role'] ?? ''),
            'action' => $action,
            'recordType' => $recordType,
            'recordId' => $recordId,
            'createdAt' => gmdate('c'),
        ];
        $state['userHistory'][] = $event;

        if (normalized_migration_active($pdo)) {
            sync_normalized_state($pdo, $state);
            persist_audit_events($pdo, [$event]);
        }
        $encoded = json_encode($state, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $save = $pdo->prepare('UPDATE app_state SET state_json = ?, revision = revision + 1 WHERE id = 1');
        $save->execute([$encoded]);
        if ($save->rowCount() !== 1) {
            throw new RuntimeException('The user action could not be recorded in application history.');
        }
        $revision++;

        if ($ownsTransaction) {
            $pdo->commit();
        }
        return ['revision' => $revision, 'userHistory' => $state['userHistory']];
    } catch (Throwable $error) {
        if ($ownsTransaction && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
}

try {
    $config = require __DIR__ . '/config.php';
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

    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => (
            (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https'
        ),
        'samesite' => 'Strict',
        'path' => '/',
    ]);
    session_start();

    if (isset($_SESSION['user']['id'])) {
        $sessionUser = clean_user($pdo, (int) $_SESSION['user']['id']);
        if ($sessionUser === null) {
            unset($_SESSION['user']);
            session_regenerate_id(true);
        } else {
            $_SESSION['user'] = $sessionUser;
        }
    }

    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        respond(['error' => 'POST requests are required.'], 405);
    }

    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if ($origin !== '') {
        $originHost = parse_url($origin, PHP_URL_HOST);
        $requestHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
        if (!is_string($originHost) || strtolower($originHost) !== strtolower((string) preg_replace('/:\d+$/', '', $requestHost))) {
            respond(['error' => 'Cross-origin requests are not allowed.'], 403);
        }
    }

    $rawBody = file_get_contents('php://input');
    if ($rawBody === false || strlen($rawBody) > 5_000_000) {
        respond(['error' => 'The request body is too large or could not be read.'], 413);
    }
    if (stripos((string) ($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json') !== 0) {
        respond(['error' => 'JSON requests are required.'], 415);
    }

    $request = json_decode($rawBody, true);
    if (!is_array($request) || !is_string($request['action'] ?? null)) {
        respond([
            'error' => 'Invalid request.',
            'diagnostic' => [
                'bodyLength' => strlen($rawBody),
                'bodyPreview' => substr($rawBody, 0, 200),
                'contentType' => (string) ($_SERVER['CONTENT_TYPE'] ?? ''),
                'method' => (string) ($_SERVER['REQUEST_METHOD'] ?? ''),
            ],
        ], 400);
    }

    switch ($request['action']) {
        case 'status':
            $userCount = (int) $pdo->query('SELECT COUNT(*) FROM app_users')->fetchColumn();
            respond([
                'setupRequired' => $userCount === 0,
                'user' => $_SESSION['user'] ?? null,
            ]);

        case 'setup':
            $username = strtolower(trim((string) ($request['username'] ?? '')));
            $name = trim((string) ($request['name'] ?? ''));
            $password = (string) ($request['password'] ?? '');
            if (!preg_match('/^[a-z0-9._-]{3,32}$/', $username)) {
                respond(['error' => 'Username must be 3-32 characters using letters, numbers, dots, underscores, or hyphens.'], 422);
            }
            if ($name === '' || strlen($name) > 80 || strlen($password) < 12 || strlen($password) > 200) {
                respond(['error' => 'Enter a name and a password that is at least 12 characters long.'], 422);
            }

            $lock = $pdo->query("SELECT GET_LOCK('fleetfix_pro_first_admin', 5)")->fetchColumn();
            if ((int) $lock !== 1) {
                respond(['error' => 'Could not start setup. Please try again.'], 503);
            }
            $user = null;
            try {
                if ((int) $pdo->query('SELECT COUNT(*) FROM app_users')->fetchColumn() === 0) {
                    $insert = $pdo->prepare('INSERT INTO app_users (username, display_name, password_hash, user_role) VALUES (?, ?, ?, ?)');
                    $insert->execute([$username, $name, password_hash($password, PASSWORD_DEFAULT), 'Admin']);
                    $user = clean_user($pdo, (int) $pdo->lastInsertId());
                }
            } finally {
                $pdo->query("SELECT RELEASE_LOCK('fleetfix_pro_first_admin')");
            }
            if ($user === null) {
                respond(['error' => 'Setup has already been completed. Sign in instead.'], 409);
            }
            establish_session($user);

            $revision = 0;
            $state = read_state($pdo, $revision);
            respond(['user' => $_SESSION['user'], 'state' => $state, 'revision' => $revision]);

        case 'login':
            $username = strtolower(trim((string) ($request['username'] ?? '')));
            $password = (string) ($request['password'] ?? '');
            $query = $pdo->prepare('SELECT id, username, display_name AS name, password_hash, user_role AS role FROM app_users WHERE username = ?');
            $query->execute([$username]);
            $user = $query->fetch();
            if (!$user || !password_verify($password, $user['password_hash'])) {
                respond(['error' => 'Invalid username or password.'], 401);
            }

            if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                $update = $pdo->prepare('UPDATE app_users SET password_hash = ? WHERE id = ?');
                $update->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
            }
            establish_session($user);
            $revision = 0;
            $state = read_state($pdo, $revision);
            respond(['user' => $_SESSION['user'], 'state' => $state, 'revision' => $revision]);

        case 'logout':
            $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', [
                    'expires' => time() - 42000,
                    'path' => $params['path'],
                    'domain' => $params['domain'],
                    'secure' => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => 'Strict',
                ]);
            }
            session_destroy();
            respond(['ok' => true]);

        case 'load_state':
            require_user();
            $revision = 0;
            $state = read_state($pdo, $revision);
            respond(['state' => $state, 'revision' => $revision]);

        case 'backup_export':
            $user = require_user();
            require_admin_or_owner($user);
            $row = $pdo->query('SELECT state_json, revision FROM app_state WHERE id = 1')->fetch();
            if (!$row || (int) $row['revision'] === 0) {
                respond(['error' => 'There is no saved application data to back up.'], 409);
            }
            $backup = [
                'format' => 'fleetfix-backup-v1',
                'createdAt' => gmdate('c'),
                'revision' => (int) $row['revision'],
                'sourceStateSha256' => hash('sha256', (string) $row['state_json']),
                'stateJson' => (string) $row['state_json'],
            ];
            respond(['backup' => $backup]);

        case 'backup_restore':
            $user = require_user();
            require_admin_or_owner($user);
            $backup = $request['backup'] ?? null;
            if (($request['confirmation'] ?? '') !== 'RESTORE FLEETFIX DATA' ||
                !is_array($backup) ||
                ($backup['format'] ?? '') !== 'fleetfix-backup-v1' ||
                !is_string($backup['stateJson'] ?? null) ||
                !is_string($backup['sourceStateSha256'] ?? null) ||
                !preg_match('/^[a-f0-9]{64}$/i', $backup['sourceStateSha256']) ||
                !hash_equals(strtolower($backup['sourceStateSha256']), hash('sha256', $backup['stateJson']))) {
                respond(['error' => 'A valid backup and the exact restore confirmation are required.'], 422);
            }
            $restoreState = json_decode($backup['stateJson'], true);
            if (!is_array($restoreState)) {
                respond(['error' => 'The backup contains invalid application data.'], 422);
            }
            foreach (state_collections() as $collection) {
                if (!isset($restoreState[$collection]) || !is_array($restoreState[$collection])) {
                    respond(['error' => 'The backup is missing required collection: ' . $collection], 422);
                }
            }
            foreach (optional_state_collections() as $collection) {
                if (!isset($restoreState[$collection])) {
                    $restoreState[$collection] = [];
                }
                if (!is_array($restoreState[$collection])) {
                    respond(['error' => 'The backup contains an invalid collection: ' . $collection], 422);
                }
            }

            $pdo->beginTransaction();
            try {
                $revision = 0;
                read_state($pdo, $revision, true);
                $restoreEvent = [
                    'id' => 'LOG-' . bin2hex(random_bytes(8)),
                    'userId' => (int) $user['id'],
                    'userName' => (string) $user['name'],
                    'role' => (string) $user['role'],
                    'action' => 'Restored application data backup',
                    'recordType' => 'System backup',
                    'recordId' => (string) ($backup['createdAt'] ?? 'unknown'),
                    'createdAt' => gmdate('c'),
                ];
                $restoreState['userHistory'][] = $restoreEvent;
                if (normalized_migration_active($pdo)) {
                    sync_normalized_state($pdo, $restoreState);
                    persist_audit_events($pdo, [$restoreEvent]);
                }
                $encoded = json_encode($restoreState, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
                $save = $pdo->prepare('UPDATE app_state SET state_json = ?, revision = revision + 1 WHERE id = 1');
                $save->execute([$encoded]);
                $revision++;
                $pdo->commit();
            } catch (Throwable $error) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $error;
            }
            respond([
                'ok' => true,
                'revision' => $revision,
                'state' => $restoreState,
                'accountsPreserved' => true,
            ]);

        case 'save_state':
            $user = require_user();
            $state = $request['state'] ?? null;
            if (!is_array($state)) {
                respond(['error' => 'Application data is missing.'], 422);
            }
            foreach (state_collections() as $collection) {
                if (!isset($state[$collection]) || !is_array($state[$collection])) {
                    respond(['error' => 'Application data is incomplete.'], 422);
                }
            }
            foreach (optional_state_collections() as $collection) {
                if (array_key_exists($collection, $state) && !is_array($state[$collection])) {
                    respond(['error' => 'Application data is incomplete.'], 422);
                }
            }

            $expectedRevision = filter_var($request['expectedRevision'] ?? null, FILTER_VALIDATE_INT);
            if ($expectedRevision === false || $expectedRevision === null || $expectedRevision < 0) {
                respond(['error' => 'The database revision is missing. Reload the page and try again.'], 422);
            }

            $pdo->beginTransaction();
            try {
                $revision = 0;
                $existing = read_state($pdo, $revision, true);
                if ($revision !== $expectedRevision) {
                    $pdo->rollBack();
                    respond([
                        'error' => 'Another user saved newer data, so this change was not saved. Refresh to load the latest shared data.',
                        'revision' => $revision,
                        'state' => $existing,
                    ], 409);
                }
                foreach (optional_state_collections() as $collection) {
                    if (!array_key_exists($collection, $state)) {
                        $state[$collection] = is_array($existing[$collection] ?? null)
                            ? $existing[$collection]
                            : [];
                    }
                }
                $existingHistory = is_array($existing['userHistory'] ?? null)
                    ? $existing['userHistory']
                    : [];
                if ($existing !== null && $user['role'] === 'Staff') {
                    validate_staff_state($pdo, $existing, $state, $user);
                }

                $auditEvents = audit_state_changes($existing, $state, $user);
                $state['userHistory'] = array_merge($existingHistory, $auditEvents);

                if (normalized_migration_active($pdo)) {
                    sync_normalized_state($pdo, $state);
                    persist_audit_events($pdo, $auditEvents);
                }
                $encoded = json_encode($state, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
                $save = $pdo->prepare('UPDATE app_state SET state_json = ?, revision = revision + 1 WHERE id = 1');
                $save->execute([$encoded]);
                $revision++;
                $pdo->commit();
            } catch (Throwable $error) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $error;
            }
            respond(['ok' => true, 'revision' => $revision, 'userHistory' => $state['userHistory']]);

        case 'list_users':
            $user = require_user();
            require_admin($user);
            $users = $pdo->query('SELECT id, username, display_name AS name, user_role AS role, created_at AS createdAt FROM app_users ORDER BY id')
                ->fetchAll();
            foreach ($users as &$account) {
                $account['id'] = (int) $account['id'];
            }
            unset($account);
            respond(['users' => $users]);

        case 'create_user':
            $user = require_user();
            require_admin($user);
            $username = strtolower(trim((string) ($request['username'] ?? '')));
            $name = trim((string) ($request['name'] ?? ''));
            $password = (string) ($request['password'] ?? '');
            $role = (string) ($request['role'] ?? '');
            if (!preg_match('/^[a-z0-9._-]{3,32}$/', $username)) {
                respond(['error' => 'Username must be 3-32 characters using letters, numbers, dots, underscores, or hyphens.'], 422);
            }
            if ($name === '' || strlen($name) > 80 || strlen($password) < 12 || strlen($password) > 200) {
                respond(['error' => 'Enter a name and a password that is at least 12 characters long.'], 422);
            }
            if (!in_array($role, ['Admin', 'Staff', 'Owner'], true)) {
                respond(['error' => 'Choose a valid user role.'], 422);
            }
            $pdo->beginTransaction();
            try {
                $insert = $pdo->prepare('INSERT INTO app_users (username, display_name, password_hash, user_role) VALUES (?, ?, ?, ?)');
                $insert->execute([$username, $name, password_hash($password, PASSWORD_DEFAULT), $role]);
                $audit = append_system_audit_event($pdo, $user, 'Created account', 'User account', $username);
                $pdo->commit();
            } catch (Throwable $error) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                if ($error instanceof PDOException && $error->getCode() === '23000') {
                    respond(['error' => 'That username is already in use.'], 409);
                }
                throw $error;
            }
            respond(['ok' => true, 'revision' => $audit['revision'], 'userHistory' => $audit['userHistory']]);

        case 'delete_user':
            $user = require_user();
            require_admin($user);
            $id = filter_var($request['id'] ?? null, FILTER_VALIDATE_INT);
            if (!$id || (int) $id === (int) $user['id']) {
                respond(['error' => 'You cannot delete your own account.'], 422);
            }
            $target = clean_user($pdo, (int) $id);
            if (!$target) {
                respond(['error' => 'User not found.'], 404);
            }
            if ($target['role'] === 'Admin' && (int) $pdo->query("SELECT COUNT(*) FROM app_users WHERE user_role = 'Admin'")->fetchColumn() <= 1) {
                respond(['error' => 'The last administrator account cannot be deleted.'], 409);
            }
            $pdo->beginTransaction();
            try {
                $delete = $pdo->prepare('DELETE FROM app_users WHERE id = ?');
                $delete->execute([(int) $id]);
                $audit = append_system_audit_event($pdo, $user, 'Deleted account', 'User account', $target['username']);
                $pdo->commit();
            } catch (Throwable $error) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $error;
            }
            respond(['ok' => true, 'revision' => $audit['revision'], 'userHistory' => $audit['userHistory']]);

        default:
            respond(['error' => 'Unknown action.'], 404);
    }
} catch (Throwable $error) {
    error_log('FleetFix API error: ' . $error->getMessage());
    respond(['error' => 'The server could not complete the request. Check the PHP error log and database setup.'], 500);
}
