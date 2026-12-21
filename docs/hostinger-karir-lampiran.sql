-- Klik nama database website di panel kiri phpMyAdmin, lalu buka tab SQL atau Impor.
-- Gunakan nama DB_DATABASE dari .env di hosting. Jangan pilih information_schema.
-- Tabel careers harus sudah tersedia. Riwayat dicatat jika tabel migrations ada.
-- Data lowongan dan akun yang ada tidak diubah.

SET @karir_migration = '2026_12_21_000001_add_attachment_path_to_careers_table';
SET @karir_siap = EXISTS (
    SELECT 1
    FROM information_schema.TABLES
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_TYPE = 'BASE TABLE'
      AND TABLE_NAME = 'careers'
);
SET @karir_riwayat = EXISTS (
    SELECT 1
    FROM information_schema.TABLES
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_TYPE = 'BASE TABLE'
      AND TABLE_NAME = 'migrations'
);

SET @karir_sql = CASE
    WHEN NOT @karir_siap THEN
        'SELECT DATABASE() AS database_aktif, ''Pilih database website yang berisi tabel careers, lalu jalankan ulang.'' AS petunjuk'
    WHEN EXISTS (
        SELECT 1 FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'careers'
          AND COLUMN_NAME = 'attachment_path'
    ) THEN 'SELECT ''Kolom attachment_path sudah tersedia'' AS info'
    ELSE 'ALTER TABLE careers ADD COLUMN attachment_path VARCHAR(255) NULL DEFAULT NULL'
END;
PREPARE karir_stmt FROM @karir_sql;
EXECUTE karir_stmt;
DEALLOCATE PREPARE karir_stmt;

-- Catat migrasi sekali saja jika kolom sudah sesuai.
SET @karir_sesuai = @karir_siap AND EXISTS (
    SELECT 1 FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'careers'
      AND COLUMN_NAME = 'attachment_path'
      AND DATA_TYPE = 'varchar'
      AND CHARACTER_MAXIMUM_LENGTH >= 255
      AND IS_NULLABLE = 'YES'
);
SET @karir_sql = IF(@karir_sesuai AND @karir_riwayat,
    'INSERT INTO migrations (migration, batch)
     SELECT @karir_migration, COALESCE(MAX(batch), 0) + 1
     FROM migrations
     HAVING COUNT(CASE WHEN migration = @karir_migration THEN 1 END) = 0',
    'SELECT ''Migrasi tidak dicatat'' AS info'
);
PREPARE karir_stmt FROM @karir_sql;
EXECUTE karir_stmt;
DEALLOCATE PREPARE karir_stmt;

SET @karir_sql = CASE
    WHEN NOT @karir_siap THEN
        'SELECT TABLE_SCHEMA AS pilihan_database_website
         FROM information_schema.TABLES
         WHERE TABLE_NAME = ''careers'' AND TABLE_TYPE = ''BASE TABLE'''
    WHEN NOT @karir_sesuai THEN
        'SELECT ''Periksa tipe kolom careers.attachment_path yang sudah ada.'' AS petunjuk'
    WHEN NOT @karir_riwayat THEN
        'SELECT DATABASE() AS database_website, ''attachment_path tersedia'' AS hasil, ''Tabel migrations tidak tersedia'' AS info'
    ELSE
        'SELECT DATABASE() AS database_website, ''attachment_path tersedia'' AS hasil, COUNT(*) AS jumlah_migrasi
         FROM migrations WHERE migration = @karir_migration'
END;
PREPARE karir_stmt FROM @karir_sql;
EXECUTE karir_stmt;
DEALLOCATE PREPARE karir_stmt;
