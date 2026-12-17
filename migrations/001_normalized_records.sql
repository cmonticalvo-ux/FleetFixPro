CREATE TABLE IF NOT EXISTS app_migrations (
    version VARCHAR(64) NOT NULL,
    applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (version)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS fleet_vehicles (
    record_id VARCHAR(64) NOT NULL,
    name VARCHAR(120) NOT NULL,
    plate VARCHAR(40) NOT NULL,
    brand VARCHAR(80) NOT NULL DEFAULT '',
    vehicle_type VARCHAR(80) NOT NULL DEFAULT '',
    status VARCHAR(40) NOT NULL DEFAULT '',
    driver_name VARCHAR(120) NOT NULL DEFAULT '',
    mileage VARCHAR(80) NOT NULL DEFAULT '',
    vin VARCHAR(80) NOT NULL DEFAULT '',
    fuel_type VARCHAR(40) NOT NULL DEFAULT '',
    registration_expiry DATE NULL,
    insurance_status VARCHAR(40) NOT NULL DEFAULT '',
    record_json LONGTEXT NOT NULL,
    PRIMARY KEY (record_id),
    KEY ix_fleet_status (status),
    KEY ix_fleet_plate (plate)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS mechanics (
    record_id VARCHAR(64) NOT NULL,
    name VARCHAR(120) NOT NULL,
    specialization VARCHAR(120) NOT NULL DEFAULT '',
    phone VARCHAR(40) NOT NULL DEFAULT '',
    experience INT UNSIGNED NOT NULL DEFAULT 0,
    status VARCHAR(40) NOT NULL DEFAULT '',
    record_json LONGTEXT NOT NULL,
    PRIMARY KEY (record_id),
    KEY ix_mechanics_name (name)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS drivers (
    record_id VARCHAR(64) NOT NULL,
    name VARCHAR(120) NOT NULL,
    phone VARCHAR(40) NOT NULL DEFAULT '',
    license VARCHAR(80) NOT NULL DEFAULT '',
    status VARCHAR(40) NOT NULL DEFAULT '',
    assigned_truck VARCHAR(120) NOT NULL DEFAULT '',
    route VARCHAR(180) NOT NULL DEFAULT '',
    record_json LONGTEXT NOT NULL,
    PRIMARY KEY (record_id),
    KEY ix_drivers_status (status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS maintenance_schedules (
    record_id VARCHAR(64) NOT NULL,
    truck VARCHAR(120) NOT NULL DEFAULT '',
    service_type VARCHAR(100) NOT NULL DEFAULT '',
    due_date DATE NULL,
    service_interval VARCHAR(100) NOT NULL DEFAULT '',
    status VARCHAR(40) NOT NULL DEFAULT '',
    assigned_to VARCHAR(120) NOT NULL DEFAULT '',
    record_json LONGTEXT NOT NULL,
    PRIMARY KEY (record_id),
    KEY ix_schedule_due (due_date)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS work_orders (
    record_id VARCHAR(64) NOT NULL,
    truck VARCHAR(120) NOT NULL DEFAULT '',
    issue VARCHAR(255) NOT NULL DEFAULT '',
    description TEXT NOT NULL,
    priority VARCHAR(24) NOT NULL DEFAULT '',
    mechanic VARCHAR(120) NOT NULL DEFAULT '',
    status VARCHAR(40) NOT NULL DEFAULT '',
    approval_status VARCHAR(32) NOT NULL DEFAULT 'Approved',
    approval_note TEXT NOT NULL,
    approved_by VARCHAR(120) NOT NULL DEFAULT '',
    approved_at DATETIME NULL,
    estimated_completion DATE NULL,
    created_date DATE NULL,
    completed_date DATE NULL,
    labor_cost DECIMAL(14,2) NOT NULL DEFAULT 0,
    parts_cost DECIMAL(14,2) NOT NULL DEFAULT 0,
    total_cost DECIMAL(14,2) NOT NULL DEFAULT 0,
    record_json LONGTEXT NOT NULL,
    PRIMARY KEY (record_id),
    KEY ix_work_order_status (status),
    KEY ix_work_order_approval (approval_status),
    KEY ix_work_order_created (created_date),
    KEY ix_work_order_completed (completed_date)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS work_order_timeline (
    record_id VARCHAR(64) NOT NULL,
    work_order_id VARCHAR(64) NOT NULL DEFAULT '',
    message TEXT NOT NULL,
    event_type VARCHAR(32) NOT NULL DEFAULT '',
    occurred_at DATETIME NULL,
    record_json LONGTEXT NOT NULL,
    PRIMARY KEY (record_id),
    KEY ix_timeline_work_order (work_order_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS maintenance_history (
    record_id VARCHAR(64) NOT NULL,
    truck VARCHAR(120) NOT NULL DEFAULT '',
    service_type VARCHAR(100) NOT NULL DEFAULT '',
    service_date DATE NULL,
    mechanic VARCHAR(120) NOT NULL DEFAULT '',
    cost DECIMAL(14,2) NOT NULL DEFAULT 0,
    description TEXT NOT NULL,
    parts_replaced_json LONGTEXT NOT NULL,
    work_order_id VARCHAR(64) NOT NULL DEFAULT '',
    mileage_at_service VARCHAR(80) NOT NULL DEFAULT '',
    next_service_due VARCHAR(80) NOT NULL DEFAULT '',
    record_json LONGTEXT NOT NULL,
    PRIMARY KEY (record_id),
    KEY ix_history_truck_date (truck, service_date),
    KEY ix_history_work_order (work_order_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS inventory_parts (
    record_id VARCHAR(64) NOT NULL,
    name VARCHAR(160) NOT NULL,
    sku VARCHAR(80) NOT NULL DEFAULT '',
    category VARCHAR(80) NOT NULL DEFAULT '',
    quantity INT NOT NULL DEFAULT 0,
    min_stock INT NOT NULL DEFAULT 0,
    unit VARCHAR(32) NOT NULL DEFAULT '',
    unit_price DECIMAL(14,2) NOT NULL DEFAULT 0,
    location VARCHAR(120) NOT NULL DEFAULT '',
    record_json LONGTEXT NOT NULL,
    PRIMARY KEY (record_id),
    KEY ix_parts_sku (sku),
    KEY ix_parts_category (category)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS app_notifications (
    record_id VARCHAR(64) NOT NULL,
    title VARCHAR(180) NOT NULL DEFAULT '',
    message TEXT NOT NULL,
    notification_type VARCHAR(32) NOT NULL DEFAULT '',
    created_at DATETIME NULL,
    read_flag TINYINT(1) NOT NULL DEFAULT 0,
    target_roles_json LONGTEXT NOT NULL,
    read_by_json LONGTEXT NOT NULL,
    work_order_id VARCHAR(64) NOT NULL DEFAULT '',
    record_json LONGTEXT NOT NULL,
    PRIMARY KEY (record_id),
    KEY ix_notifications_created (created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS user_history (
    record_id VARCHAR(64) NOT NULL,
    user_id INT UNSIGNED NULL,
    user_name VARCHAR(120) NOT NULL DEFAULT '',
    user_role VARCHAR(24) NOT NULL DEFAULT '',
    action VARCHAR(180) NOT NULL DEFAULT '',
    record_type VARCHAR(80) NOT NULL DEFAULT '',
    affected_record_id VARCHAR(120) NOT NULL DEFAULT '',
    created_at DATETIME NULL,
    record_json LONGTEXT NOT NULL,
    PRIMARY KEY (record_id),
    KEY ix_user_history_created (created_at),
    KEY ix_user_history_actor (user_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS driver_shifts (
    record_id VARCHAR(64) NOT NULL,
    driver_id VARCHAR(64) NOT NULL DEFAULT '',
    driver_name VARCHAR(120) NOT NULL DEFAULT '',
    shift_date DATE NULL,
    shift_name VARCHAR(16) NOT NULL DEFAULT '',
    duty_status VARCHAR(32) NOT NULL DEFAULT '',
    overtime_hours DECIMAL(8,2) NOT NULL DEFAULT 0,
    record_json LONGTEXT NOT NULL,
    PRIMARY KEY (record_id),
    KEY ix_driver_shift_date (shift_date),
    KEY ix_driver_shift_driver (driver_id, shift_date)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS technician_incentives (
    record_id VARCHAR(64) NOT NULL,
    technician VARCHAR(120) NOT NULL DEFAULT '',
    incentive_month CHAR(7) NOT NULL DEFAULT '',
    amount DECIMAL(14,2) NOT NULL DEFAULT 0,
    notes TEXT NOT NULL,
    updated_at DATETIME NULL,
    updated_by VARCHAR(120) NOT NULL DEFAULT '',
    record_json LONGTEXT NOT NULL,
    PRIMARY KEY (record_id),
    KEY ix_incentive_month (incentive_month),
    KEY ix_incentive_technician (technician)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS audit_log (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    actor_id INT UNSIGNED NULL,
    actor_name VARCHAR(120) NOT NULL DEFAULT '',
    actor_role VARCHAR(24) NOT NULL DEFAULT '',
    action VARCHAR(180) NOT NULL,
    record_type VARCHAR(80) NOT NULL DEFAULT '',
    affected_record_id VARCHAR(120) NOT NULL DEFAULT '',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY ix_audit_created (created_at),
    KEY ix_audit_actor (actor_id)
) ENGINE=InnoDB;
