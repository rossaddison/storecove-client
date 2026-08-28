# # FrEReportPaymentReport

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**period** | **string** | The period the payment report covers. Format: yyyy-mm-dd - yyyy-mm-dd. |
**b2bi_payments** | [**\RossAddison\StorecoveClient\Model\FrEReportB2bPayment[]**](FrEReportB2bPayment.md) | Payments for B2B / cross-border invoices in scope. | [optional]
**b2c_payments** | [**\RossAddison\StorecoveClient\Model\FrEReportB2cPayment[]**](FrEReportB2cPayment.md) | B2C payment aggregates. Each item supplies the payment &#x60;date&#x60; and a &#x60;taxSubtotal&#x60; list (per-rate amounts and currency; see the shared converter). Other keys are ignored. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
