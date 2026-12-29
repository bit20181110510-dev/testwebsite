-- ترحيل دعم المشاركين في براءات الاختراع
-- ينفذ مرة واحدة بعد أخذ نسخة احتياطية من قاعدة البيانات.
CREATE TABLE IF NOT EXISTS patent_participants (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    patent_id BIGINT UNSIGNED NOT NULL,
    full_name VARCHAR(200) NOT NULL,
    participant_order INT UNSIGNED NOT NULL,
    affiliation VARCHAR(200) NOT NULL,
    is_account_owner TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_patent_participant_order (patent_id, participant_order),
    KEY idx_patent_participants_patent (patent_id),
    CONSTRAINT fk_patent_participants_patent FOREIGN KEY (patent_id) REFERENCES patents (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
