<?php
declare(strict_types=1);

$environment = strtolower(trim((string) (getenv('FLEETFIX_ENV') ?: 'development')));
$readSetting = static function (string $name, string $default): string {
    $value = getenv($name);
    return $value === false || $value === '' ? $default : $value;
};

$readRailwaySetting = static function (array $names, string $default): string {
    foreach ($names as $name) {
        $value = getenv($name);
        if ($value !== false && $value !== '') {
            return $value;
        }
    }
    return $default;
};

$settings = [
    'db_host' => $readSetting('FLEETFIX_DB_HOST', $readRailwaySetting(['MYSQLHOST', 'MYSQL_HOST'], '127.0.0.1')),
    'db_port' => $readSetting('FLEETFIX_DB_PORT', $readRailwaySetting(['MYSQLPORT', 'MYSQL_PORT'], '3307')),
    'db_name' => $readSetting('FLEETFIX_DB_NAME', $readRailwaySetting(['MYSQLDATABASE', 'MYSQL_DATABASE'], 'fleetfix_pro')),
    'db_user' => $readSetting('FLEETFIX_DB_USER', $readRailwaySetting(['MYSQLUSER', 'MYSQL_USER'], 'root')),
    'db_pass' => $readSetting('FLEETFIX_DB_PASS', $readRailwaySetting(['MYSQLPASSWORD', 'MYSQL_PASSWORD'], '')),
];

if ($environment === 'production') {
    foreach ([
        'db_host' => 'FLEETFIX_DB_HOST',
        'db_port' => 'FLEETFIX_DB_PORT',
        'db_name' => 'FLEETFIX_DB_NAME',
        'db_user' => 'FLEETFIX_DB_USER',
        'db_pass' => 'FLEETFIX_DB_PASS',
    ] as $setting => $variable) {
        $value = getenv($variable);
        if ($value === false || trim($value) === '') {
            throw new RuntimeException('Production database settings must be provided through environment variables.');
        }
    }

    if (strtolower($settings['db_user']) === 'root') {
        throw new RuntimeException('Production must use a dedicated non-root database account.');
    }
}

return [
    'db_host' => $settings['db_host'],
    'db_port' => $settings['db_port'],
    'db_name' => $settings['db_name'],
    'db_user' => $settings['db_user'],
    'db_pass' => $settings['db_pass'],
];
