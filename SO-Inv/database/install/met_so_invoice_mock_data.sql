-- MET SO-INVOICE 0.2-dev | optional desktop Mock Mode only.
-- Synthetic cache for a NEW development installation before first startup.
-- Never run against populated data. No invoices, jobs, SDK identities or sync evidence.
-- Run in one dedicated session, stop on any error and roll back an open transaction.
START TRANSACTION;
SET @met_seed = (
    CAST(DATABASE() AS BINARY) = CAST('met_so_invoice_dev' AS BINARY)
    AND VERSION() LIKE '8.4.%'
    AND @@version_comment LIKE 'MySQL Community Server%'
    AND @@port = 3307 AND @@bind_address = '127.0.0.1'
    AND @@session.sql_mode LIKE '%STRICT%'
    AND @@session.foreign_key_checks = 1 AND @@session.unique_checks = 1
    AND @@session.autocommit = 1
    AND EXISTS (SELECT 1 FROM information_schema.SCHEMATA
                WHERE SCHEMA_NAME = DATABASE() AND DEFAULT_COLLATION_NAME = 'utf8mb4_0900_bin')
    AND (SELECT COUNT(*) FROM schema_migrations) = 1
    AND EXISTS (SELECT 1 FROM schema_migrations WHERE version = 1
                AND checksum = '42ecd2c718573aade2471b8975ccc12ae4b8fd0f397c20d3d9c72ac5c09b46cc')
    AND NOT EXISTS (SELECT 1 FROM qb_companies)
);
-- Config\Integration::company() and ::marker() for MET_MOCK_SET=desktop.
SET @met_company = 'feedface0000e592431be9280a896e2030b504c9956574ead97c34ad7abae2ef';
SET @met_seen = '434b8c8600330cf523ca3edfb61e1c3f';

INSERT INTO qb_companies (company, name, path_hash)
SELECT @met_company, 'Mock Mode - synthetic company', 'a3ee4b933df1b0014a87510602f3f14db66d1029d254f6779a2ac5385dbeedba'
WHERE @met_seed = 1;

INSERT INTO customers (company, list_id, name, description, active, seen)
SELECT company, list_id, name, description, active, seen
FROM (
    SELECT @met_company AS company, 'C1' AS list_id, 'Demo Market' AS name, 'Sample Demo Market' AS description, 1 AS active, @met_seen AS seen
    UNION ALL
    SELECT @met_company, 'C2', 'Sample Cafe', 'Sample Sample Cafe', 1, @met_seen
) AS fixture
WHERE @met_seed = 1;

INSERT INTO items (company, list_id, name, description, active, seen)
SELECT company, list_id, name, description, active, seen
FROM (
    SELECT @met_company AS company, 'I1' AS list_id, 'Rice' AS name, 'Sample Rice' AS description, 1 AS active, @met_seen AS seen
    UNION ALL
    SELECT @met_company, 'I2', 'Cooking oil', 'Sample Cooking oil', 1, @met_seen
) AS fixture
WHERE @met_seed = 1;

INSERT INTO tax_codes (company, list_id, name, description, active, seen)
SELECT @met_company, 'EXEMPT', 'Mock exempt', 'Sample Mock exempt', 1, @met_seen
WHERE @met_seed = 1;

INSERT INTO inventory_sites (company, list_id, name, description, active, seen)
SELECT company, list_id, name, description, active, seen
FROM (
    SELECT @met_company AS company, 'NORTH' AS list_id, 'North depot' AS name, 'Sample North depot' AS description, 1 AS active, @met_seen AS seen
    UNION ALL
    SELECT @met_company, 'SOUTH', 'South depot', 'Sample South depot', 1, @met_seen
) AS fixture
WHERE @met_seed = 1;

INSERT INTO sales_orders (company, txn, customer, ref, po, txn_date, created, modified, edit_seq, currency, tax, subtotal, deleted, compatible, amount, closed, seen)
SELECT company, txn, customer, ref, po, txn_date, created, modified, edit_seq, currency, tax, subtotal, deleted, compatible, amount, closed, seen
FROM (
    SELECT @met_company AS company, 'SO-A' AS txn, 'C1' AS customer, 'DEMO-SO-A' AS ref, '001' AS po, '2026-01-02' AS txn_date, '2026-01-02 08:00:00.000000' AS created, '2026-01-02 09:00:00.000000' AS modified, '2.5000000000' AS edit_seq, 'PHP' AS currency, NULL AS tax, NULL AS subtotal, 0 AS deleted, 1 AS compatible, 450.0000000000 AS amount, 0 AS closed, @met_seen AS seen
    UNION ALL
    SELECT @met_company, 'SO-B', 'C1', 'DEMO-SO-B', '001', '2026-01-03', '2026-01-03 08:00:00.000000', '2026-01-03 09:00:00.000000', '0.0000000000', 'PHP', NULL, NULL, 0, 1, 1152.0000000000, 0, @met_seen
    UNION ALL
    SELECT @met_company, 'SO-C', 'C1', 'DEMO-SO-C', '001', '2026-01-04', '2026-01-04 08:00:00.000000', '2026-01-04 09:00:00.000000', '0.0000000000', 'PHP', NULL, NULL, 0, 1, 1350.0000000000, 0, @met_seen
    UNION ALL
    SELECT @met_company, 'SO-D', 'C1', 'DEMO-SO-D', '1', '2026-01-01', '2026-01-01 08:00:00.000000', '2026-01-01 09:00:00.000000', '0.0000000000', 'PHP', NULL, NULL, 0, 1, 600.0000000000, 0, @met_seen
    UNION ALL
    SELECT @met_company, 'SO-E', 'C2', 'DEMO-SO-E', '001', '2026-01-01', '2026-01-01 08:00:00.000000', '2026-01-01 09:00:00.000000', '0.0000000000', 'PHP', NULL, NULL, 0, 1, 1100.0000000000, 0, @met_seen
) AS fixture
WHERE @met_seed = 1;

INSERT INTO sales_order_lines (company, txn, line_id, pos, item, description, unit, site, tax_code, qty, rate, amount, invoiced, closed)
SELECT company, txn, line_id, pos, item, description, unit, site, tax_code, qty, rate, amount, invoiced, closed
FROM (
    SELECT @met_company AS company, 'SO-A' AS txn, 'L1' AS line_id, 1 AS pos, 'I1' AS item, '' AS description, 'case' AS unit, 'NORTH' AS site, 'EXEMPT' AS tax_code, 10 AS qty, 45 AS rate, 450.0000000000 AS amount, 2.5000000000 AS invoiced, 0 AS closed
    UNION ALL
    SELECT @met_company, 'SO-B', 'L1', 1, 'I1', '', 'case', 'SOUTH', 'EXEMPT', 24, 48, 1152.0000000000, 0.0000000000, 0
    UNION ALL
    SELECT @met_company, 'SO-C', 'L1', 1, 'I2', '', 'case', 'NORTH', 'EXEMPT', 15, 90, 1350.0000000000, 0.0000000000, 0
    UNION ALL
    SELECT @met_company, 'SO-D', 'L1', 1, 'I1', '', 'case', 'SOUTH', 'EXEMPT', 12, 50, 600.0000000000, 0.0000000000, 0
    UNION ALL
    SELECT @met_company, 'SO-E', 'L1', 1, 'I1', '', 'case', 'NORTH', 'EXEMPT', 20, 55, 1100.0000000000, 0.0000000000, 0
) AS fixture
WHERE @met_seed = 1;

COMMIT;
SELECT IF(@met_seed = 1, 'Check the fixture counts', 'Skipped - check target and existing data') AS mock_import;
