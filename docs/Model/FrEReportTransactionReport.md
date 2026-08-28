# # FrEReportTransactionReport

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**period** | **string** | The period the transaction report covers. Format: yyyy-mm-dd - yyyy-mm-dd. |
**b2bi_invoices** | [**\RossAddison\StorecoveClient\Model\FrEReportB2bCrossBorderInvoice[]**](FrEReportB2bCrossBorderInvoice.md) | B2B cross-border invoices to report (sales and received cross-border lines as in the DGFiP test cases). | [optional]
**b2c_transactions** | [**\RossAddison\StorecoveClient\Model\FrEReportB2cTransaction[]**](FrEReportB2cTransaction.md) | Aggregated B2C transactions in France for the period. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
