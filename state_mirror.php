<?php
declare(strict_types=1);

function mirror_date($value): ?string
{
    $date = substr(trim((string) $value), 0, 10);
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $parts)) {
        return null;
    }

    return checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]) ? $date : null;
}

function mirror_datetime($value): ?string
{
    $value = trim((string) $value);
    if ($value === '') {
        return null;
    }

    try {
        return (new DateTimeImmutable($value))->format('Y-m-d H:i:s');
    } catch (Exception $error) {
        return null;
    }
}

function mirror_decimal($value): string
{
    if (!is_numeric($value) || !is_finite((float) $value)) {
        return '0.00';
    }

    return number_format((float) $value, 2, '.', '');
}

function mirror_json(array $value): string
{
    return json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
}

function normalized_state_tables(): array
{
    return [
        'fleet_vehicles' => [
            'collection' => 'fleet',
            'fields' => ['record_id', 'name', 'plate', 'brand', 'vehicle_type', 'status', 'driver_name', 'mileage', 'vin', 'fuel_type', 'registration_expiry', 'insurance_status', 'record_json'],
            'map' => static function (array $record): array {
                return [(string) ($record['id'] ?? ''), (string) ($record['name'] ?? ''), (string) ($record['plate'] ?? ''), (string) ($record['brand'] ?? ''), (string) ($record['type'] ?? ''), (string) ($record['status'] ?? ''), (string) ($record['driver'] ?? ''), (string) ($record['mileage'] ?? ''), (string) ($record['vin'] ?? ''), (string) ($record['fuelType'] ?? ''), mirror_date($record['registrationExpiry'] ?? ''), (string) ($record['insuranceStatus'] ?? '')];
            },
        ],
        'mechanics' => [
            'collection' => 'mechanics',
            'fields' => ['record_id', 'name', 'specialization', 'phone', 'experience', 'status', 'record_json'],
            'map' => static function (array $record): array {
                return [(string) ($record['id'] ?? ''), (string) ($record['name'] ?? ''), (string) ($record['specialization'] ?? ''), (string) ($record['phone'] ?? ''), max(0, (int) ($record['experience'] ?? 0)), (string) ($record['status'] ?? '')];
            },
        ],
        'drivers' => [
            'collection' => 'drivers',
            'fields' => ['record_id', 'name', 'phone', 'license', 'status', 'assigned_truck', 'route', 'record_json'],
            'map' => static function (array $record): array {
                return [(string) ($record['id'] ?? ''), (string) ($record['name'] ?? ''), (string) ($record['phone'] ?? ''), (string) ($record['license'] ?? ''), (string) ($record['status'] ?? ''), (string) ($record['assignedTruck'] ?? ''), (string) ($record['route'] ?? '')];
            },
        ],
        'maintenance_schedules' => [
            'collection' => 'maintenanceSchedules',
            'fields' => ['record_id', 'truck', 'service_type', 'due_date', 'service_interval', 'status', 'assigned_to', 'record_json'],
            'map' => static function (array $record): array {
                return [(string) ($record['id'] ?? ''), (string) ($record['truck'] ?? ''), (string) ($record['type'] ?? ''), mirror_date($record['dueDate'] ?? ''), (string) ($record['interval'] ?? ''), (string) ($record['status'] ?? ''), (string) ($record['assignedTo'] ?? '')];
            },
        ],
        'work_orders' => [
            'collection' => 'workOrders',
            'fields' => ['record_id', 'truck', 'issue', 'description', 'priority', 'mechanic', 'status', 'approval_status', 'approval_note', 'approved_by', 'approved_at', 'estimated_completion', 'created_date', 'completed_date', 'labor_cost', 'parts_cost', 'total_cost', 'record_json'],
            'map' => static function (array $record): array {
                return [
                    (string) ($record['id'] ?? ''), (string) ($record['truck'] ?? ''), (string) ($record['issue'] ?? ''), (string) ($record['description'] ?? ''),
                    (string) ($record['priority'] ?? ''), (string) ($record['mechanic'] ?? ''), (string) ($record['status'] ?? ''),
                    (string) ($record['approvalStatus'] ?? 'Approved'), (string) ($record['approvalNote'] ?? ''), (string) ($record['approvedBy'] ?? ''),
                    mirror_datetime($record['approvedAt'] ?? ''), mirror_date($record['estimatedCompletion'] ?? ''), mirror_date($record['createdAt'] ?? $record['date'] ?? ''),
                    mirror_date($record['completedAt'] ?? ''), mirror_decimal($record['laborCost'] ?? 0), mirror_decimal($record['partsCost'] ?? 0), mirror_decimal($record['totalCost'] ?? 0),
                ];
            },
        ],
        'work_order_timeline' => [
            'collection' => 'workOrderTimeline',
            'fields' => ['record_id', 'work_order_id', 'message', 'event_type', 'occurred_at', 'record_json'],
            'map' => static function (array $record): array {
                return [(string) ($record['id'] ?? ''), (string) ($record['workOrderId'] ?? ''), (string) ($record['message'] ?? ''), (string) ($record['type'] ?? ''), mirror_datetime($record['createdAt'] ?? '')];
            },
        ],
        'maintenance_history' => [
            'collection' => 'maintenanceHistory',
            'fields' => ['record_id', 'truck', 'service_type', 'service_date', 'mechanic', 'cost', 'description', 'parts_replaced_json', 'work_order_id', 'mileage_at_service', 'next_service_due', 'record_json'],
            'map' => static function (array $record): array {
                $parts = is_array($record['partsReplaced'] ?? null) ? $record['partsReplaced'] : [];
                return [(string) ($record['id'] ?? ''), (string) ($record['truck'] ?? ''), (string) ($record['type'] ?? ''), mirror_date($record['date'] ?? ''), (string) ($record['mechanic'] ?? ''), mirror_decimal($record['cost'] ?? 0), (string) ($record['description'] ?? ''), mirror_json($parts), (string) ($record['workOrderId'] ?? ''), (string) ($record['mileageAtService'] ?? ''), (string) ($record['nextServiceDue'] ?? '')];
            },
        ],
        'inventory_parts' => [
            'collection' => 'inventory',
            'fields' => ['record_id', 'name', 'sku', 'category', 'quantity', 'min_stock', 'unit', 'unit_price', 'location', 'record_json'],
            'map' => static function (array $record): array {
                return [(string) ($record['id'] ?? ''), (string) ($record['name'] ?? ''), (string) ($record['sku'] ?? ''), (string) ($record['category'] ?? ''), (int) ($record['quantity'] ?? 0), (int) ($record['minStock'] ?? 0), (string) ($record['unit'] ?? ''), mirror_decimal($record['unitPrice'] ?? 0), (string) ($record['location'] ?? '')];
            },
        ],
        'app_notifications' => [
            'collection' => 'notifications',
            'fields' => ['record_id', 'title', 'message', 'notification_type', 'created_at', 'read_flag', 'target_roles_json', 'read_by_json', 'work_order_id', 'record_json'],
            'map' => static function (array $record): array {
                $roles = is_array($record['targetRoles'] ?? null) ? $record['targetRoles'] : [];
                $readBy = is_array($record['readBy'] ?? null) ? $record['readBy'] : [];
                return [(string) ($record['id'] ?? ''), (string) ($record['title'] ?? ''), (string) ($record['message'] ?? ''), (string) ($record['type'] ?? ''), mirror_datetime($record['createdAt'] ?? ''), !empty($record['read']) ? 1 : 0, mirror_json($roles), mirror_json($readBy), (string) ($record['workOrderId'] ?? '')];
            },
        ],
        'user_history' => [
            'collection' => 'userHistory',
            'fields' => ['record_id', 'user_id', 'user_name', 'user_role', 'action', 'record_type', 'affected_record_id', 'created_at', 'record_json'],
            'map' => static function (array $record): array {
                $userId = filter_var($record['userId'] ?? null, FILTER_VALIDATE_INT);
                return [(string) ($record['id'] ?? ''), $userId === false ? null : $userId, (string) ($record['userName'] ?? ''), (string) ($record['role'] ?? ''), (string) ($record['action'] ?? ''), (string) ($record['recordType'] ?? ''), (string) ($record['recordId'] ?? ''), mirror_datetime($record['createdAt'] ?? '')];
            },
        ],
        'driver_shifts' => [
            'collection' => 'driverShifts',
            'fields' => ['record_id', 'driver_id', 'driver_name', 'shift_date', 'shift_name', 'duty_status', 'overtime_hours', 'record_json'],
            'map' => static function (array $record): array {
                return [(string) ($record['id'] ?? ''), (string) ($record['driverId'] ?? ''), (string) ($record['driverName'] ?? ''), mirror_date($record['date'] ?? ''), (string) ($record['shift'] ?? ''), (string) ($record['status'] ?? ''), mirror_decimal($record['overtimeHours'] ?? 0)];
            },
        ],
        'technician_incentives' => [
            'collection' => 'technicianIncentives',
            'fields' => ['record_id', 'technician', 'incentive_month', 'amount', 'notes', 'updated_at', 'updated_by', 'record_json'],
            'map' => static function (array $record): array {
                $month = (string) ($record['month'] ?? '');
                $month = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month) ? $month : '';
                return [(string) ($record['id'] ?? ''), (string) ($record['technician'] ?? ''), $month, mirror_decimal($record['amount'] ?? 0), (string) ($record['notes'] ?? ''), mirror_datetime($record['updatedAt'] ?? ''), (string) ($record['updatedBy'] ?? '')];
            },
        ],
    ];
}

function sync_normalized_state(PDO $pdo, array $state): void
{
    foreach (normalized_state_tables() as $table => $definition) {
        $collection = $definition['collection'];
        $records = $state[$collection] ?? [];
        if (!is_array($records)) {
            throw new RuntimeException('Cannot mirror invalid state collection: ' . $collection);
        }

        $columns = $definition['fields'];
        $quotedColumns = implode(', ', array_map(static function (string $column): string {
            return '`' . $column . '`';
        }, $columns));
        $placeholders = implode(', ', array_fill(0, count($columns), '?'));
        $pdo->exec('DELETE FROM `' . $table . '`');
        if ($records === []) {
            continue;
        }

        $insert = $pdo->prepare('INSERT INTO `' . $table . '` (' . $quotedColumns . ') VALUES (' . $placeholders . ')');
        foreach ($records as $index => $record) {
            if (!is_array($record) || !isset($record['id']) || (string) $record['id'] === '') {
                throw new RuntimeException('Invalid record in ' . $collection . ' at index ' . $index);
            }

            $values = ($definition['map'])($record);
            $values[] = mirror_json($record);
            $insert->execute($values);
        }
    }
}
