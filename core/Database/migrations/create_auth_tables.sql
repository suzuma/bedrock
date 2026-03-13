-- ============================================================
-- Bedrock — Auth Tables Migration
-- Prefijo de tablas: szm_
-- Motor: MySQL 8.0+ / InnoDB / utf8mb4
-- ============================================================

-- ------------------------------------------------------------
-- szm_roles
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `szm_roles` (
                                           `id`          TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
                                           `name`        VARCHAR(50)      NOT NULL COMMENT 'admin, user, etc.',
    `label`       VARCHAR(100)     NOT NULL COMMENT 'Etiqueta legible',
    `created_at`  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_szm_roles_name` (`name`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- szm_permissions
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `szm_permissions` (
                                                 `id`          SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
                                                 `name`        VARCHAR(100)      NOT NULL COMMENT 'users.create, posts.edit, etc.',
    `label`       VARCHAR(150)      NOT NULL,
    `group`       VARCHAR(50)       NOT NULL COMMENT 'Agrupación: users, posts, reports...',
    `created_at`  TIMESTAMP         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  TIMESTAMP         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_szm_permissions_name` (`name`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- szm_role_permissions  (pivot szm_roles ↔ szm_permissions)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `szm_role_permissions` (
                                                      `role_id`       TINYINT UNSIGNED  NOT NULL,
                                                      `permission_id` SMALLINT UNSIGNED NOT NULL,
                                                      PRIMARY KEY (`role_id`, `permission_id`),
    CONSTRAINT `fk_szm_rp_role`       FOREIGN KEY (`role_id`)       REFERENCES `szm_roles`(`id`)       ON DELETE CASCADE,
    CONSTRAINT `fk_szm_rp_permission` FOREIGN KEY (`permission_id`) REFERENCES `szm_permissions`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- szm_users
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `szm_users` (
                                           `id`                  INT UNSIGNED     NOT NULL AUTO_INCREMENT,
                                           `role_id`             TINYINT UNSIGNED NOT NULL DEFAULT 2 COMMENT '1=admin, 2=user',
                                           `name`                VARCHAR(100)     NOT NULL,
    `email`               VARCHAR(150)     NOT NULL,
    `password`            VARCHAR(255)     NOT NULL COMMENT 'bcrypt hash',
    `active`              TINYINT(1)       NOT NULL DEFAULT 1,
    -- Recuperación de contraseña
    `reset_token`         VARCHAR(100)     NULL DEFAULT NULL,
    `reset_token_expires` TIMESTAMP        NULL DEFAULT NULL,
    -- Bloqueo por intentos fallidos
    `failed_attempts`     TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `locked_until`        TIMESTAMP        NULL DEFAULT NULL,
    -- Auditoría
    `last_login_at`       TIMESTAMP        NULL DEFAULT NULL,
    `last_login_ip`       VARCHAR(45)      NULL DEFAULT NULL COMMENT 'IPv4 o IPv6',
    `created_at`          TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`          TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_szm_users_email` (`email`),
    KEY `idx_szm_users_role`        (`role_id`),
    KEY `idx_szm_users_reset_token` (`reset_token`),
    CONSTRAINT `fk_szm_users_role` FOREIGN KEY (`role_id`) REFERENCES `szm_roles`(`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Datos iniciales
-- ------------------------------------------------------------
INSERT INTO `szm_roles` (`name`, `label`) VALUES
                                              ('admin', 'Administrador'),
                                              ('user',  'Usuario');

INSERT INTO `szm_permissions` (`name`, `label`, `group`) VALUES
                                                             ('users.view',   'Ver usuarios',     'users'),
                                                             ('users.create', 'Crear usuarios',   'users'),
                                                             ('users.edit',   'Editar usuarios',  'users'),
                                                             ('users.delete', 'Eliminar usuarios','users');

-- El rol admin tiene todos los permisos
INSERT INTO `szm_role_permissions` (`role_id`, `permission_id`)
SELECT 1, `id` FROM `szm_permissions`;

-- Usuario administrador por defecto
-- Password: Admin1234! (cambiar en producción)
INSERT INTO `szm_users` (`role_id`, `name`, `email`, `password`) VALUES
    (1, 'Administrador', 'admin@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');