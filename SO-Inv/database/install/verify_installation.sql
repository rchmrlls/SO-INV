-- MET SO-INVOICE 0.2-dev | read-only checks after installation.
-- Stop on a wrong server or missing table. Keep identity results private.
SELECT DATABASE() AS selected_database, VERSION() AS server_version,
       @@version_comment AS vendor, @@hostname AS server_name, @@port AS server_port,
       @@server_uuid AS server_uuid, @@bind_address AS binding, @@session.sql_mode AS sql_modes,
       @@session.foreign_key_checks AS fk_checks, @@session.unique_checks AS unique_checks,
       @@session.autocommit AS autocommit_enabled,
       @@character_set_database AS db_charset, @@collation_database AS db_collation;

WITH expected (table_name) AS (
    SELECT 'schema_migrations'
    UNION ALL SELECT 'qb_companies'
    UNION ALL SELECT 'customers'
    UNION ALL SELECT 'items'
    UNION ALL SELECT 'tax_codes'
    UNION ALL SELECT 'inventory_sites'
    UNION ALL SELECT 'invoice_drafts'
    UNION ALL SELECT 'sales_orders'
    UNION ALL SELECT 'sales_order_lines'
    UNION ALL SELECT 'invoices'
    UNION ALL SELECT 'invoice_lines'
    UNION ALL SELECT 'invoice_sales_order_links'
    UNION ALL SELECT 'invoice_draft_lines'
    UNION ALL SELECT 'invoice_allocations'
    UNION ALL SELECT 'qb_jobs'
    UNION ALL SELECT 'qb_sync_state'
    UNION ALL SELECT 'qb_sync_runs'
    UNION ALL SELECT 'qb_request_logs'
    UNION ALL SELECT 'reconciliation_issues'
    UNION ALL SELECT 'activity_logs'
    UNION ALL SELECT 'app_settings'
), actual AS (
    SELECT TABLE_NAME, TABLE_TYPE, ENGINE, TABLE_COLLATION
    FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()
)
SELECT e.table_name AS expected_name, a.TABLE_NAME AS actual_name,
       a.TABLE_TYPE, a.ENGINE, a.TABLE_COLLATION,
       CASE WHEN a.TABLE_NAME IS NULL THEN 'MISSING'
            WHEN a.ENGINE = 'InnoDB' AND a.TABLE_COLLATION = 'utf8mb4_0900_bin' THEN 'OK'
            ELSE 'CHECK DEFINITION' END AS result
FROM expected e LEFT JOIN actual a ON CAST(a.TABLE_NAME AS BINARY) = CAST(e.table_name AS BINARY)
UNION ALL
SELECT NULL, a.TABLE_NAME, a.TABLE_TYPE, a.ENGINE, a.TABLE_COLLATION, 'EXTRA'
FROM actual a LEFT JOIN expected e ON CAST(a.TABLE_NAME AS BINARY) = CAST(e.table_name AS BINARY)
WHERE e.table_name IS NULL;

SELECT COUNT(*) AS objects_found, SUM(TABLE_TYPE = 'BASE TABLE') AS base_tables,
       SUM(ENGINE = 'InnoDB' AND TABLE_COLLATION = 'utf8mb4_0900_bin') AS matching_tables
FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE();
SELECT COUNT(*) AS column_count FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE();
SELECT CONSTRAINT_TYPE, COUNT(*) AS constraint_count
FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE()
GROUP BY CONSTRAINT_TYPE ORDER BY CONSTRAINT_TYPE;

SELECT TABLE_NAME, CONSTRAINT_NAME, ENFORCED
FROM information_schema.TABLE_CONSTRAINTS
WHERE TABLE_SCHEMA = DATABASE() AND CONSTRAINT_TYPE = 'CHECK'
ORDER BY TABLE_NAME, CONSTRAINT_NAME;

SELECT TABLE_NAME, CONSTRAINT_NAME, REFERENCED_TABLE_NAME,
       GROUP_CONCAT(CONCAT(COLUMN_NAME, ' -> ', REFERENCED_COLUMN_NAME)
                    ORDER BY ORDINAL_POSITION SEPARATOR ', ') AS column_pairs
FROM information_schema.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = DATABASE() AND REFERENCED_TABLE_NAME IS NOT NULL
GROUP BY TABLE_NAME, CONSTRAINT_NAME, REFERENCED_TABLE_NAME
ORDER BY TABLE_NAME, CONSTRAINT_NAME;

SELECT TABLE_NAME, INDEX_NAME, NON_UNIQUE, SEQ_IN_INDEX, COLUMN_NAME, EXPRESSION
FROM information_schema.STATISTICS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'qb_jobs' AND NON_UNIQUE = 0
ORDER BY INDEX_NAME, SEQ_IN_INDEX;

SELECT version, checksum, installed FROM schema_migrations ORDER BY version;
SELECT COUNT(*) = 1 AND COUNT(CASE WHEN version = 1 AND
       checksum = '42ecd2c718573aade2471b8975ccc12ae4b8fd0f397c20d3d9c72ac5c09b46cc' THEN 1 END) = 1 AS migration_ok
FROM schema_migrations;
SELECT COUNT(*) AS settings_rows, 0 AS required_settings FROM app_settings;

-- Restrict all business data counts to the exact synthetic desktop identity and marker.
WITH demo AS (
    SELECT company FROM qb_companies
    WHERE company = 'feedface0000e592431be9280a896e2030b504c9956574ead97c34ad7abae2ef'
      AND path_hash = 'a3ee4b933df1b0014a87510602f3f14db66d1029d254f6779a2ac5385dbeedba'
)
SELECT (SELECT COUNT(*) FROM demo) AS mock_company,
       (SELECT COUNT(*) FROM customers JOIN demo USING (company)) AS mock_customers,
       (SELECT COUNT(*) FROM items JOIN demo USING (company)) AS mock_items,
       (SELECT COUNT(*) FROM tax_codes JOIN demo USING (company)) AS mock_tax_codes,
       (SELECT COUNT(*) FROM inventory_sites JOIN demo USING (company)) AS mock_inventory_sites,
       (SELECT COUNT(*) FROM sales_orders JOIN demo USING (company)) AS mock_sales_orders,
       (SELECT COUNT(*) FROM sales_order_lines JOIN demo USING (company)) AS mock_sales_order_lines,
       (SELECT COUNT(*) FROM invoices JOIN demo USING (company)) AS mock_invoices;

SELECT s.txn, s.po, l.item, l.unit, l.site, l.qty - l.invoiced AS available_qty, l.rate
FROM qb_companies c JOIN sales_orders s ON s.company = c.company
JOIN sales_order_lines l ON l.company = s.company AND l.txn = s.txn
WHERE c.company = 'feedface0000e592431be9280a896e2030b504c9956574ead97c34ad7abae2ef'
  AND c.path_hash = 'a3ee4b933df1b0014a87510602f3f14db66d1029d254f6779a2ac5385dbeedba'
  AND s.customer = 'C1' AND s.po = '001' AND l.item = 'I1'
  AND s.deleted = 0 AND s.closed = 0 AND s.compatible = 1 AND l.closed = 0
ORDER BY s.txn_date, s.created, s.txn, l.pos;
