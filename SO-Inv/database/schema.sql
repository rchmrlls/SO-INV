CREATE TABLE schema_migrations (
  version INT PRIMARY KEY, checksum CHAR(64) NOT NULL, installed TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE qb_companies (
  company CHAR(64) PRIMARY KEY, name VARCHAR(255) NOT NULL, path_hash CHAR(64) NOT NULL UNIQUE,
  verified_at DATETIME NULL, restored BOOLEAN NOT NULL DEFAULT FALSE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE customers (
  company CHAR(64) NOT NULL,
  list_id VARCHAR(64) NOT NULL, name VARCHAR(512) NOT NULL, description TEXT, active BOOLEAN NOT NULL,
  seen CHAR(32) NOT NULL, PRIMARY KEY(company,list_id), INDEX(company,name(110)),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE items (
  company CHAR(64) NOT NULL,
  list_id VARCHAR(64) NOT NULL, name VARCHAR(512) NOT NULL, description TEXT, active BOOLEAN NOT NULL,
  seen CHAR(32) NOT NULL, PRIMARY KEY(company,list_id), INDEX(company,name(110)),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE tax_codes (
  company CHAR(64) NOT NULL,
  list_id VARCHAR(64) NOT NULL, name VARCHAR(512) NOT NULL, description TEXT, active BOOLEAN NOT NULL,
  seen CHAR(32) NOT NULL, PRIMARY KEY(company,list_id), INDEX(company,name(110)),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE inventory_sites (
  company CHAR(64) NOT NULL,
  list_id VARCHAR(64) NOT NULL, name VARCHAR(512) NOT NULL, description TEXT, active BOOLEAN NOT NULL,
  seen CHAR(32) NOT NULL, PRIMARY KEY(company,list_id), INDEX(company,name(110)),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE invoice_drafts (
  company CHAR(64) NOT NULL,
  draft CHAR(32) NOT NULL, customer VARCHAR(64) NOT NULL, po VARCHAR(100) NOT NULL, txn_date DATE NOT NULL,
  state ENUM('Draft','Allocated','Ready','Processing','Posted','Failed','Verification Required','Cancelled') NOT NULL,
  version INT UNSIGNED NOT NULL, review JSON, created DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY(company,draft), INDEX(company,state,updated),
  FOREIGN KEY(company,customer) REFERENCES customers(company,list_id),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE sales_orders (
  company CHAR(64) NOT NULL,
  txn VARCHAR(64) NOT NULL, ref VARCHAR(64), customer VARCHAR(64) NOT NULL, po VARCHAR(100), txn_date DATE NOT NULL,
  created DATETIME(6) NOT NULL, modified DATETIME(6) NOT NULL, edit_seq VARCHAR(64) NOT NULL,
  currency VARCHAR(64), amount DECIMAL(38,10), tax DECIMAL(38,10), subtotal DECIMAL(38,10),
  deleted BOOLEAN NOT NULL DEFAULT FALSE, seen CHAR(32) NOT NULL, compatible BOOLEAN NOT NULL,
  closed BOOLEAN NOT NULL,
  PRIMARY KEY(company,txn), INDEX(company,customer,po,txn_date), INDEX(company,ref), INDEX(company,modified),
  FOREIGN KEY(company,customer) REFERENCES customers(company,list_id),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE sales_order_lines (
  company CHAR(64) NOT NULL,
  txn VARCHAR(64) NOT NULL, line_id VARCHAR(64) NOT NULL, pos INT UNSIGNED NOT NULL,
  item VARCHAR(64), description TEXT, unit VARCHAR(64), site VARCHAR(64), tax_code VARCHAR(64),
  qty DECIMAL(30,10), rate DECIMAL(32,12), amount DECIMAL(38,10),
  invoiced DECIMAL(30,10), closed BOOLEAN NOT NULL,
  PRIMARY KEY(company,txn,line_id), UNIQUE(company,txn,pos), INDEX(company,item),
  FOREIGN KEY(company,txn) REFERENCES sales_orders(company,txn),
  FOREIGN KEY(company,item) REFERENCES items(company,list_id),
  FOREIGN KEY(company,site) REFERENCES inventory_sites(company,list_id),
  FOREIGN KEY(company,tax_code) REFERENCES tax_codes(company,list_id),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE invoices (
  company CHAR(64) NOT NULL,
  txn VARCHAR(64) NOT NULL, ref VARCHAR(64), customer VARCHAR(64) NOT NULL, po VARCHAR(100), txn_date DATE NOT NULL,
  created DATETIME(6) NOT NULL, modified DATETIME(6) NOT NULL, edit_seq VARCHAR(64) NOT NULL,
  currency VARCHAR(64), amount DECIMAL(38,10), tax DECIMAL(38,10), subtotal DECIMAL(38,10),
  deleted BOOLEAN NOT NULL DEFAULT FALSE, seen CHAR(32) NOT NULL, compatible BOOLEAN NOT NULL,
  draft CHAR(32), verification VARCHAR(64) NOT NULL DEFAULT 'Unverified',
  UNIQUE(company,draft), FOREIGN KEY(company,draft) REFERENCES invoice_drafts(company,draft),
  PRIMARY KEY(company,txn), INDEX(company,customer,po,txn_date), INDEX(company,ref), INDEX(company,modified),
  FOREIGN KEY(company,customer) REFERENCES customers(company,list_id),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE invoice_lines (
  company CHAR(64) NOT NULL,
  txn VARCHAR(64) NOT NULL, line_id VARCHAR(64) NOT NULL, pos INT UNSIGNED NOT NULL,
  item VARCHAR(64), description TEXT, unit VARCHAR(64), site VARCHAR(64), tax_code VARCHAR(64),
  qty DECIMAL(30,10), rate DECIMAL(32,12), amount DECIMAL(38,10),
  PRIMARY KEY(company,txn,line_id), UNIQUE(company,txn,pos), INDEX(company,item),
  FOREIGN KEY(company,txn) REFERENCES invoices(company,txn),
  FOREIGN KEY(company,item) REFERENCES items(company,list_id),
  FOREIGN KEY(company,site) REFERENCES inventory_sites(company,list_id),
  FOREIGN KEY(company,tax_code) REFERENCES tax_codes(company,list_id),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE invoice_sales_order_links (
  company CHAR(64) NOT NULL,
  invoice VARCHAR(64) NOT NULL, so VARCHAR(64) NOT NULL, link_type VARCHAR(64), amount DECIMAL(38,10),
  PRIMARY KEY(company,invoice,so), FOREIGN KEY(company,invoice) REFERENCES invoices(company,txn),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE invoice_draft_lines (
  company CHAR(64) NOT NULL,
  draft CHAR(32) NOT NULL, pos INT UNSIGNED NOT NULL, item VARCHAR(64) NOT NULL,
  qty DECIMAL(30,10) NOT NULL CHECK(qty>0), unit VARCHAR(64) NOT NULL,
  PRIMARY KEY(company,draft,pos), FOREIGN KEY(company,draft) REFERENCES invoice_drafts(company,draft),
  FOREIGN KEY(company,item) REFERENCES items(company,list_id),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE invoice_allocations (
  company CHAR(64) NOT NULL,
  draft CHAR(32) NOT NULL, pos INT UNSIGNED NOT NULL, so VARCHAR(64) NOT NULL, line_id VARCHAR(64) NOT NULL,
  qty DECIMAL(30,10) NOT NULL CHECK(qty>0), rate DECIMAL(32,12) NOT NULL, snapshot JSON NOT NULL,
  PRIMARY KEY(company,draft,pos,so,line_id),
  FOREIGN KEY(company,draft,pos) REFERENCES invoice_draft_lines(company,draft,pos),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE qb_jobs (
  company CHAR(64) NOT NULL,
  operation CHAR(32) PRIMARY KEY, kind ENUM('verify','sync','full','post') NOT NULL, draft CHAR(32), version INT,
  state ENUM('queued','running','sending','uncertain','rejected','failed','done','review','confirmed') NOT NULL,
  message_id CHAR(24) UNIQUE, result VARCHAR(255), created DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CHECK ((kind='post' AND draft IS NOT NULL AND version IS NOT NULL AND message_id IS NOT NULL)
      OR (kind<>'post' AND draft IS NULL AND version IS NULL AND message_id IS NULL)),
  UNIQUE KEY one_active_post (company, (CASE WHEN kind='post' AND state IN
      ('queued','running','sending','uncertain','confirmed','done') THEN draft ELSE NULL END)),
  UNIQUE(company,draft,version), UNIQUE(company,operation), INDEX(company,state,created),
  FOREIGN KEY(company,draft) REFERENCES invoice_drafts(company,draft),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE qb_sync_state (
  company CHAR(64) NOT NULL,
  dataset VARCHAR(64) NOT NULL, checkpoint DATETIME NOT NULL, PRIMARY KEY(company,dataset),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE qb_sync_runs (
  company CHAR(64) NOT NULL,
  operation CHAR(32) NOT NULL, dataset VARCHAR(64) NOT NULL, processed INT UNSIGNED DEFAULT 0,
  status VARCHAR(128) NOT NULL, updated DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY(company,operation,dataset), FOREIGN KEY(company,operation) REFERENCES qb_jobs(company,operation),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE qb_request_logs (
  company CHAR(64) NOT NULL,
  operation CHAR(32) NOT NULL, request MEDIUMTEXT NOT NULL, request_hash CHAR(64) NOT NULL, response MEDIUMTEXT, recovery_response MEDIUMTEXT,
  created DATETIME DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY(company,operation),
  FOREIGN KEY(company,operation) REFERENCES qb_jobs(company,operation),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE reconciliation_issues (
  company CHAR(64) NOT NULL,
  issue CHAR(64) NOT NULL, related VARCHAR(64) NOT NULL, severity ENUM('warning','critical') NOT NULL,
  detail VARCHAR(255) NOT NULL, detected DATETIME DEFAULT CURRENT_TIMESTAMP, resolved BOOLEAN DEFAULT FALSE,
  PRIMARY KEY(company,issue), INDEX(company,resolved,severity),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE activity_logs (
  company CHAR(64) NOT NULL,
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, created DATETIME DEFAULT CURRENT_TIMESTAMP,
  workstation VARCHAR(255) NOT NULL, operation VARCHAR(64) NOT NULL, related VARCHAR(64),
  result VARCHAR(64) NOT NULL, category VARCHAR(64), detail VARCHAR(255), INDEX(company,created),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE app_settings (
  company CHAR(64) NOT NULL,
  setting VARCHAR(64) NOT NULL, value_text VARCHAR(255) NOT NULL, PRIMARY KEY(company,setting),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;
