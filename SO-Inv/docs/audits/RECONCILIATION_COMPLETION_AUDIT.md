# BC14 • reconciliation

The scan reads persisted draft estimates, source IDs, quantities, rates, cached invoice lines, returned order links and cumulative invoiced quantities. It checks missing details, unresolved operations and incomplete sync independently. Differences in order, rate, item, currency, unit, site, tax code, quantity and amount require review. Exact cumulative differences may reflect later transactions. An SDK header link and fulfillment do not prove an invoice line relationship.

The pre-tax estimate is compared with the reported subtotal. Tax is separate. Only an available official total can be checked against subtotal and tax. InvoiceRet parsing leaves that field unknown. No amount is reconstructed as an official total. Rounding, adjustments and missing evidence are surfaced.

Unit cases distinguished expected tax, unexpected differences and missing official totals. MySQL synthetic scans produced ten stable findings including missing link, incomplete scope, missing site, quantity, rate and fulfillment. Only local findings are recorded. No correction, automatic clearance or QuickBooks modification. Real integration remains blocked.
