# Phase 3 baseline • all pending, unauthorized

No separate Phase 1 test script supplied. Derived from the approved business rules and sections 15–24 of SYSTEM_PLAN.md.

- BR-001, 011, 013. Test direct Dashboard launch, instance and origin isolation, offline operation, restart, service failure and browser escape attempts.
- BR-002, 012. Verify approved company, iterator resume by replay, overlap, deletion, inactive data, interrupted runs, full and targeted refresh including late older orders.
- BR-003–006, 008. Verify PO case, zero prefixes and spaces, ties, repeated lines, different sites and prices, units, fractions and shortages against independent calculations.
- BR-009. Verify stale edit rejection, state transitions, cancellation and no reservations.
- BR-007, 010. In an expressly authorized disposable company verify numbering, tax, currency, discounts, rounding, one-to-many and many-to-one links, partial quantities, fulfillment, QuickBooks printing.
- Interrupt each request stage including after SDK success. Demonstrate no duplicate, preserve recovery evidence and reconcile before release. Verify backup and isolated restore with posting locked.

Capture actual inputs, expected and observed results, SDK release, evidence and sign-off separately. Build checks cannot pass these gates.
