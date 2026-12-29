-- تفعيل التحقق بخطوتين لحسابات مقدمي الطلبات (التدريسيين) فقط.
-- نفّذ هذا الملف مرة واحدة على قاعدة البيانات stu_patents_v2.
CREATE TABLE IF NOT EXISTS applicant_login_2fa (
    user_id BIGINT(20) UNSIGNED NOT NULL,
    code_hash VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    attempts TINYINT(3) UNSIGNED NOT NULL DEFAULT 0,
    locked_until DATETIME DEFAULT NULL,
    resend_after DATETIME NOT NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (user_id),
    CONSTRAINT fk_applicant_login_2fa_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
