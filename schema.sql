CREATE TABLE users (
    user_id        BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name           VARCHAR(150) NOT NULL,
    username       VARCHAR(100) NOT NULL UNIQUE,
    email          VARCHAR(150) NOT NULL UNIQUE,
    phone          VARCHAR(50),
    role           ENUM('admin','manager','staff') NOT NULL DEFAULT 'staff',
    password       VARCHAR(255) NOT NULL,
    reset_token    VARCHAR(255),
    reset_token_expiry DATETIME,
    created_at     DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE otps (
    otp_id       BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id      BIGINT UNSIGNED NOT NULL,
    otp_code     VARCHAR(4) NOT NULL COMMENT '4-digit OTP code',
    phone        VARCHAR(50) NOT NULL COMMENT 'Phone number OTP was sent to',
    is_verified  TINYINT(1) DEFAULT 0 COMMENT 'Whether OTP was verified',
    created_at   DATETIME NOT NULL,
    expires_at   DATETIME NOT NULL COMMENT 'OTP expiration time (5 minutes)',
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON UPDATE CASCADE ON DELETE CASCADE,
    KEY (otp_code),
    KEY (user_id)
) ENGINE=InnoDB;

CREATE TABLE greenhouses (
    greenhouse_id  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name           VARCHAR(150) NOT NULL,
    location       VARCHAR(255),
    size           DECIMAL(10,2),
    manager_id     BIGINT UNSIGNED,
    FOREIGN KEY (manager_id) REFERENCES users(user_id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE crops (
    crop_id        BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    crop_name      VARCHAR(150) NOT NULL,
    variety        VARCHAR(150),
    description    TEXT
) ENGINE=InnoDB;

CREATE TABLE seed_batches (
    batch_id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    crop_id            BIGINT UNSIGNED NOT NULL,
    supplier           VARCHAR(150),
    seed_quantity      INT UNSIGNED,
    purchase_date      DATE,
    germination_rate   DECIMAL(5,2),
    FOREIGN KEY (crop_id) REFERENCES crops(crop_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE seedling_trays (
    tray_id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    batch_id            BIGINT UNSIGNED NOT NULL,
    greenhouse_id       BIGINT UNSIGNED NOT NULL,
    tray_quantity       INT UNSIGNED NOT NULL,
    planting_date       DATE NOT NULL,
    expected_ready_date DATE,
    status              ENUM('planted','growing','ready','sold','discarded') DEFAULT 'planted',
    FOREIGN KEY (batch_id) REFERENCES seed_batches(batch_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (greenhouse_id) REFERENCES greenhouses(greenhouse_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE inventory_items (
    item_id        BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    item_name      VARCHAR(150) NOT NULL,
    category       VARCHAR(150),
    unit           VARCHAR(50),
    current_stock  INT NOT NULL DEFAULT 0,
    reorder_level  INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE inventory_transactions (
    transaction_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    item_id        BIGINT UNSIGNED NOT NULL,
    quantity       INT NOT NULL,
    transaction_type ENUM('in','out') NOT NULL,
    transaction_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    recorded_by    BIGINT UNSIGNED NOT NULL,
    FOREIGN KEY (item_id) REFERENCES inventory_items(item_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES users(user_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE customers (
    customer_id  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(150) NOT NULL,
    phone        VARCHAR(50),
    email        VARCHAR(150),
    location     VARCHAR(255),
    created_at   DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE orders (
    order_id      BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id   BIGINT UNSIGNED NOT NULL,
    order_date    DATETIME DEFAULT CURRENT_TIMESTAMP,
    status        ENUM('pending','paid','cancelled','completed') DEFAULT 'pending',
    total_amount  DECIMAL(12,2) DEFAULT 0,
    created_by    BIGINT UNSIGNED,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(user_id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE order_items (
    order_item_id    BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id         BIGINT UNSIGNED NOT NULL,
    tray_id          BIGINT UNSIGNED NOT NULL,
    quantity         INT NOT NULL,
    price_per_unit   DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (tray_id) REFERENCES seedling_trays(tray_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tasks (
    task_id        BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title          VARCHAR(255) NOT NULL,
    description    TEXT,
    assigned_to    BIGINT UNSIGNED,
    greenhouse_id  BIGINT UNSIGNED,
    status         ENUM('pending','in_progress','completed','cancelled') DEFAULT 'pending',
    due_date       DATE,
    created_at     DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (assigned_to) REFERENCES users(user_id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    FOREIGN KEY (greenhouse_id) REFERENCES greenhouses(greenhouse_id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE activity_logs (
    log_id      BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     BIGINT UNSIGNED NOT NULL,
    activity    TEXT NOT NULL,
    timestamp   DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;