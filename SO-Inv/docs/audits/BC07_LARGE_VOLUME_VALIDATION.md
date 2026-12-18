# BC07 • Large-volume synthetic validation

## 17 December 2026 • BC07 actual MySQL transaction validation

A subsequent real MySQL run reconciled 82,035 synthetic observations across 149 pages in 126.835 seconds. The earlier in-memory measurements below remain separate. [Actual MySQL validation](BC07_ACTUAL_MYSQL_TRANSACTION_VALIDATION.md)

17 December 2026 • **IMPLEMENTED — ISOLATED VALIDATION PASSED**

From the project root, run the following offline CLI commands separately. They use PHP process-local test doubles and randomly keyed temporary encrypted files. No COM, real database or accounting writes.

```powershell
& 'C:\xampp\php\php.exe' -d error_reporting=-1 tests/unit/sync_reliability.php
& 'C:\xampp\php\php.exe' -d error_reporting=-1 tests/unit/sync_reliability.php pages
```

A deterministic generator expands the existing synthetic order fixture. Customer, item, order and invoice iterator requests keep MaxReturned 200. Each transaction has one line. Each invoice references an order. One deletion flag exercises matching. Counts below are known generator expectations. The SDK independent source count remains null.

| Dataset | Retrieved, validated and verified effects |
| --- | ---: |
| Customers | 867 |
| Items | 157 |
| Sales tax codes | 2 |
| Sites | 8 |
| Orders | 3,000 |
| Order lines | 3,000 |
| Invoices | 25,000 |
| Invoice lines | 25,000 |
| Supported relationships | 25,000 |
| Matched deletion | 1 |

All ten classes matched. 82,035 observations across 149 pages, zero rejected. The deletion is an effect on an existing invoice. Seven checkpoint records and the simulated publication matched. The full synthetic run reached finalization in 11,445.457 ms. Mean page time 38.488 ms, range 16.291–75.533 ms. Page timing includes local work and diagnostic overhead up to the page event. Authenticated diagnostic file 815,838 bytes. Current PHP usage at report collection 121,856,136 bytes. Peak 124,455,216 bytes.

| Page | PHP bytes |
| ---: | ---: |
| 1 | 1,118,144 |
| 25 | 16,804,976 |
| 50 | 38,793,776 |
| 75 | 60,864,496 |
| 100 | 81,624,496 |
| 125 | 105,005,936 |
| 148 | 124,105,136 |
| 149 | 121,796,984 |

Memory rose through the invoice dataset because the simulated store retains all cache rows and the importer retains dataset identity keys. It fell at the dataset boundary. In the separate page-only pass, 125 invoice pages and 25,000 mapped invoices used 735,712 to 738,328 bytes at page boundaries, a first-to-last increase of 2,616 bytes. This isolates XML iteration and mapping from cache storage. It does not bound COM memory, PDO buffering, large multilevel responses, full baseline fingerprints on repeat runs, unpaged deletion volume or InnoDB undo.

The simulated store models this fixture's single-line mappings. It does not reproduce SQL constraint enforcement, disk pressure, true transaction durability, network errors or contention. No live throughput projection. Retain 512M CLI memory, unlimited CLI execution time, existing page size and server settings. Observe real memory, disk and worker lifetime under separate authorization. Never split the atomic transaction to improve timing.
