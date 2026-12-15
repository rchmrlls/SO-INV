# BC12 • startup recovery

See [Intuit recovery guide, pp. 405–410](https://static.developer.intuit.com/resources/QBSDK_ProGuide.pdf#page=410). The [tutorial](https://developer.intuit.com/app/developer/qbdesktop/docs/develop/tutorials/tips-and-techniques) returned an application shell. The installed US schema validated the empty status envelope. No live recovery claim.

Before the mock exchange the job already has a unique operation, draft/version and message ID. The immutable request with newMessageSetID and SHA-256 and the sending transition commit together. The reply is recorded before parsing. MySQL rollback cannot reverse external creation.

| Evidence after interruption | Result |
| --- | --- |
| Queued or running before request | Fail closed before submission. Unexpected evidence stops recovery. |
| Original explicit error 3000 with no result | Rejected. Requires correction and review. |
| Saved successful response with TxnID and reference | Confirmed, Verification Required pending fulfillment and accounting checks. |
| Creation possible, response persistence failed or interrupted | Sending remains blocking until recovery or becomes uncertain. |
| No reply, malformed message, mismatched evidence or unknown status | Uncertain, Verification Required. |
| Already confirmed, local processing incomplete | Keep confirmation and reconcile. No automatic completion. |

The optional mock lookup uses identical oldMessageSetID and newMessageSetID and no transaction child. The probe never retries Add or clears state. A recovery-only rejection cannot release the draft. The real transport permits only query operations. A failed persistence operation leaves a blocking job. The queue can still admit investigation reads. No automatic repair of unresolved evidence.

Two startup passes in each synthetic case checked original success and rejection, missing reply with stored success, no response, malformed original and malformed recovery. The test reopened PDO, checked evidence and held new attempts for unresolved companies. No induced workstation crash, real SDK response retrieval or deletion of SDK state.
