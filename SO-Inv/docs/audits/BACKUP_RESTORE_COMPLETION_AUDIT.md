# BC15 • encrypted backup and disposable restore

## Prior change record MET-BC15-20261214

User explicitly approved a separate disposable development instance and a synthetic restore, with shutdown after checks. Source is the authenticated BC03 fixture scope on 3307. Backup reads only. Store ciphertext privately outside htdocs and reload the existing DPAPI key separately.

Use only the existing 8.4.13 binaries under the private root and a previously absent restore-check folder. No service, no overwrite, no external bind. Port 3317 appeared unused. Recheck before initialization. Require independent UUID, PID, path, version, loopback and expired initial credential. Verify fresh schemas, grants and clients before provisioning scoped users and met_so_invoice_dev. No existing application data to back up on the new target. Apply unchanged migration 001 once to empty schema and verify runtime identity and grants. Restore once into empty tables with worker lock, verify contents and posting hold and stop only this instance. No company-file operations.


## Results

MySQL Community Server 8.4.13 on [private host], 127.0.0.1 port 3317, UUID [restore UUID withheld]. Fresh no-service process, PID 9392. Checked expired bootstrap, rotated credential, confirmed no application schemas, users or other clients. Created met_so_invoice_dev with escaped grants on this target only. Installer and runtime each saw zero tables. Migration 001 at 07:00:13 UTC matched the primary checksum, all 21 InnoDB PKs, 38 FKs, 3 checks, 8 unique constraints, 51 indexes and exact comparison probes. Runtime [runtime account]@127.0.0.1. No primary DDL.

- %LOCALAPPDATA%\MET-SO-MySQL84 ACL limited to workstation user and SYSTEM with inheritance for these subdirectories. Backup in backups, separate archive key protected with user DPAPI. No plaintext export. No secret, payload or backup in the tree. Key successfully reopened from a separate process. Preserve Windows user profile and arrange an independently protected recovery copy before relying on it. No off-machine recovery claim.
- Repeatable-read snapshot of one synthetic fixture only. AES-256-GCM per record binds company, schema digest, file ID and position. Authenticated end, flush, readback and publish. Wrong key, truncated record and reordering rejected. Failure may leave encrypted .partial files. No partial observed. Private server logs retained, including expired setup evidence.
- Reopened and restored 29,754 bytes of ciphertext. All 69 rows across 20 tables matched SHA-256 0b0cfa88e438b7543e69559519b2134c3efb316d2714758fec0996d0997c8f1c after excluding only restored and verified_at. These were checked independently as 1 and NULL. Proof includes empty tables. Additional synthetic recovery scenarios use distinct scopes outside this single-company archive.
- Second restore refused on nonempty tables. Worker lock released. Restored company cannot enqueue posts. Require fresh full sync and reconciliation, no automatic unlock. Confirmed identity again before SHUTDOWN. PIDs 19196 and 9392 gone, no 3317 listener, primary 3307 still listening. No service or deletion. Do not reuse the retained restore-check directory as empty.
