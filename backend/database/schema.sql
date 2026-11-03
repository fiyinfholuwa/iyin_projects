CREATE TABLE IF NOT EXISTS analysts (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255),
    role VARCHAR(32) NOT NULL DEFAULT 'ANALYST',
    status VARCHAR(32) NOT NULL DEFAULT 'ACTIVE',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_analysts_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS models (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    version VARCHAR(100) NOT NULL,
    algorithm VARCHAR(255) NOT NULL,
    trained_at DATETIME NOT NULL,
    dataset_ref VARCHAR(255),
    status VARCHAR(32) NOT NULL DEFAULT 'ARCHIVED',
    metrics_json LONGTEXT NOT NULL,
    artifact_ref VARCHAR(255),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_models_version (version)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS settings (
    `key` VARCHAR(100) NOT NULL,
    value VARCHAR(255) NOT NULL,
    label VARCHAR(255) NOT NULL,
    description VARCHAR(500),
    updated_by INT UNSIGNED,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`key`),
    CONSTRAINT fk_settings_analyst FOREIGN KEY (updated_by) REFERENCES analysts(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS rules (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    expression VARCHAR(500) NOT NULL,
    threshold_value DECIMAL(12, 4) NOT NULL DEFAULT 0,
    action VARCHAR(32) NOT NULL DEFAULT 'FLAG',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    updated_by INT UNSIGNED,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_rules_analyst FOREIGN KEY (updated_by) REFERENCES analysts(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS transactions (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    external_id VARCHAR(255) NOT NULL,
    card_ref VARCHAR(255) NOT NULL,
    merchant_id VARCHAR(255) NOT NULL,
    device_id VARCHAR(255),
    amount DECIMAL(18, 2) NOT NULL,
    currency CHAR(3) NOT NULL DEFAULT 'NGN',
    transaction_time DATETIME NOT NULL,
    merchant_category VARCHAR(255),
    channel VARCHAR(64) NOT NULL,
    location VARCHAR(255),
    status VARCHAR(32) NOT NULL DEFAULT 'PENDING',
    is_fraud TINYINT(1),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_transactions_external_id (external_id),
    KEY idx_transactions_card_time (card_ref, transaction_time),
    KEY idx_transactions_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS risk_scores (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    transaction_id INT UNSIGNED NOT NULL,
    model_id INT UNSIGNED NOT NULL,
    score DECIMAL(10, 8) NOT NULL,
    decision VARCHAR(32) NOT NULL,
    top_features_json LONGTEXT NOT NULL,
    scored_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_risk_scores_transaction FOREIGN KEY (transaction_id) REFERENCES transactions(id),
    CONSTRAINT fk_risk_scores_model FOREIGN KEY (model_id) REFERENCES models(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS alerts (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    transaction_id INT UNSIGNED NOT NULL,
    risk_score_id INT UNSIGNED NOT NULL,
    status VARCHAR(32) NOT NULL DEFAULT 'OPEN',
    priority VARCHAR(32) NOT NULL DEFAULT 'MEDIUM',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_alerts_transaction FOREIGN KEY (transaction_id) REFERENCES transactions(id),
    CONSTRAINT fk_alerts_risk_score FOREIGN KEY (risk_score_id) REFERENCES risk_scores(id),
    KEY idx_alerts_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cases (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    alert_id INT UNSIGNED NOT NULL,
    analyst_id INT UNSIGNED,
    status VARCHAR(32) NOT NULL DEFAULT 'PENDING',
    resolution VARCHAR(32),
    notes TEXT,
    opened_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    closed_at DATETIME,
    PRIMARY KEY (id),
    CONSTRAINT fk_cases_alert FOREIGN KEY (alert_id) REFERENCES alerts(id),
    CONSTRAINT fk_cases_analyst FOREIGN KEY (analyst_id) REFERENCES analysts(id),
    KEY idx_cases_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS decisions (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    case_id INT UNSIGNED NOT NULL,
    analyst_id INT UNSIGNED NOT NULL,
    decision VARCHAR(32) NOT NULL,
    notes TEXT,
    model_score DECIMAL(10, 8),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_decisions_case FOREIGN KEY (case_id) REFERENCES cases(id),
    CONSTRAINT fk_decisions_analyst FOREIGN KEY (analyst_id) REFERENCES analysts(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS audit_logs (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    actor_id INT UNSIGNED,
    action VARCHAR(255) NOT NULL,
    entity_type VARCHAR(100) NOT NULL,
    entity_id VARCHAR(255),
    details_json LONGTEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_audit_logs_analyst FOREIGN KEY (actor_id) REFERENCES analysts(id),
    KEY idx_audit_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

