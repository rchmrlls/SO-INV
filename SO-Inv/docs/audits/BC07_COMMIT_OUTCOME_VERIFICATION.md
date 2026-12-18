# BC07 • Commit outcome verification

## 17 December 2026 • BC07 actual MySQL transaction validation

The earlier matrix below used stand-ins. A later 12-case exercise verified real InnoDB transactions, worker serialization, invalid proof rejection and two controlled database disconnects. A dropped network COMMIT reply remains untested. [Actual MySQL validation](BC07_ACTUAL_MYSQL_TRANSACTION_VALIDATION.md)

17 December 2026 • **IMPLEMENTED — ACTUAL INTEGRATION UNVERIFIED**

## Evidence and ordering

1. Jobs claims the exact company, operation and kind on the connection holding met_so_invoice_dev_worker. A connection ID in running progress identifies the observed lock owner. The owner remains separate from the cache writer. An observation is not a permanent lease or proof of liveness after restart.
2. SyncProof rejects a previous publication marker or reused seen token. It fingerprints baseline rows by logical key. All seven datasets, corresponding checkpoints, child replacements, links and deletion effects remain in one writer transaction. Independent progress writes finish before taking the job row lock to avoid a conflict with the progress foreign key.
3. Verify the exact seven checkpoint names and values, generation counts and applied deletion effects. Hash the company, operation, ordered persisted rows including seen values and ordered checkpoint map using SHA-256 over the current PHP representation. Lock the running job row and insert one activity_logs entry with operation Sync publication, related equal to the run ID and result equal to the digest. The marker shares the cache commit. This uses existing columns and also covers an empty dataset. It is an internal consistency proof, not an external accounting attestation.
4. Record commit request, acknowledgement or rollback acknowledgement separately. After a commit request, dispose of the writer reference and independently check even if its response was lost. A newly constructed, identity-checked Database transaction takes the same job row FOR UPDATE before its consistent reads. This waits for the original row lock to resolve. Require the correct running job, exactly one marker for this company and operation, matching digest, counts and checkpoint values. The operation key prevents a later import with similar totals being credited to an earlier one. Changed content or missing evidence cannot pass. A missing marker after that barrier and without a positive acknowledgement establishes no publication under the single-writer protocol. If the barrier or reader fails, do not infer absence.
5. Confirm the original lock is still held and finish SDK cleanup. Final dataset statuses, job and activity are written atomically. If that final transaction throws, preserve its uncertain result and inspect it independently. Do not relabel or rerun it automatically. On process termination the job may remain running. The UI overlays an unverified outcome when a matching owner cannot be established. Startup recovery excludes running sync and full jobs. Existing posting recovery remains separate.

## Terminal mapping

| Stored state | Meaning |
| --- | --- |
| done | Completed and verified. Independent content and checkpoints matched, cleanup succeeded, diagnostic stream intact and terminal update recorded. |
| failed with no publication verified | No publication started, rollback acknowledged before commit request, or resolved absence of the marker. Preserve the failure stage. |
| failed with interrupted outcome unverified, or stale running | Evidence insufficient. Preserve lock and history, investigate before any new operation. |
| failed with committed but verification or cleanup incomplete | Positive commit or marker evidence with incomplete comparison, logging or cleanup. Never replay blindly. |

A failed terminal write may leave the prior running row. Inspect authenticated events, exact marker, all seven checkpoints, immutable operation ID and register evidence before any separately authorized correction. The manual queue blocks unresolved publication outcomes for the same company. No automatic correction or retry.

## Fault matrix • isolated pass

The CLI fixture replaces SDK transport and SQL storage only inside its own process. It exercises Jobs, Sync, Cache, mapping, proof and diagnostic code. A separate PDO stand-in exercises the actual Database::atomic observer. These tests establish decision logic. They do not prove MySQL commit, lock wait or network semantics.

| # | Injection | Observed decision |
| ---: | --- | --- |
| 1 | Normal full | Completed after matching independent read |
| 2 | Before first dataset | No publication |
| 3 | Pagination transport exception | No publication |
| 4 | Inconsistent remaining count | Rejected continuation |
| 5 | Duplicate ID across pages | Rejected, duplicate counted |
| 6 | Missing master or line ID | Rejected, missing counted |
| 7 | Invalid date and malformed XML | Validation failure and separate parse failure |
| 8 | Before writer admission | No publication |
| 9 | Cache upsert failure | Rollback observed |
| 10 | Checkpoint write failure | No publication |
| 11 | Explicit rollback | Snapshot restored by stand-in and observer confirmed |
| 12 | Lost response, simulated rollback | Absent marker after barrier |
| 13 | Lost response, simulated commit | Completed only after independent proof |
| 14 | Terminal status failure | Publication retained, running job and terminal warning |
| 15 | Closed diagnostic stream after commit | Committed, incomplete |
| 16 | Reader unavailable | Acknowledged commit incomplete, lost acknowledgement unverified |
| 17 | SDK cleanup exception | Committed, incomplete |
| 18 | Database cleanup guard exception | Committed, incomplete |
| 19 | Child exits 73 on second request | First 200 records recoverable from authenticated log, no terminal claim |
| 20 | Running job without matching owner | Unverified overlay, no recovery mutation |
| 21 | Worker lock unavailable | Refused before claim |
| 22 | Identity rejection | Stopped before publication |
| 23 | Other company row | Verification rejected |
| 24 | Repeated full run | Same logical rows, unchanged classification |

Additional cases passed for an edited customer, unsupported line group and relationship, marker insertion failure, wrong run digest, missing checkpoint and changed content. The child-exit case simulates early process termination, not a power failure. A separate disposable MySQL test would require a new approved target and authorization for initialization, migration, synthetic writes, two concurrent connections, controlled disconnection at commit and read-back. Do not repurpose the active database or the populated restore directory.
