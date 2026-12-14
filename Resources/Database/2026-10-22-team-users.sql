-- Company team directory and invitations. Run once on each database.
CREATE TABLE IF NOT EXISTS company_team_members (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    owner_user_id INT UNSIGNED NOT NULL,
    member_user_id INT UNSIGNED DEFAULT NULL,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NOT NULL,
    job_title VARCHAR(150) DEFAULT NULL,
    team_role VARCHAR(30) NOT NULL DEFAULT 'member',
    permission_level VARCHAR(30) NOT NULL DEFAULT 'standard_member',
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    invite_token_hash CHAR(64) DEFAULT NULL,
    invite_expires_at DATETIME DEFAULT NULL,
    invite_sent_at DATETIME DEFAULT NULL,
    invite_delivery VARCHAR(20) NOT NULL DEFAULT 'link',
    accepted_at DATETIME DEFAULT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY owner_email (owner_user_id, email),
    UNIQUE KEY invite_token_hash (invite_token_hash),
    KEY member_status (member_user_id, status),
    KEY owner_status (owner_user_id, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
