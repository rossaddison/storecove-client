# # PurchaseInvoicePaymentMeans

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**type** | **string** | The type of payment means. Which type are returned is determined by the &amp;pmv&#x3D; query parameter. For details see documentation for that field. | [optional]
**account** | **string** | The account number to which to transfer. | [optional]
**holder** | **string** | The account holder name to which to transfer. | [optional]
**branch_code** | **string** | The code identifying the bank branch. May contain a BIC/SWIFT or something appropriate for the payment method, such as \&quot;NPP\&quot; for type NppPaymentMean. | [optional]
**mandate** | **string** | The mandate, used only for type DirectDebitPaymentMean. | [optional]
**network** | **string** | The payment network. Used only for type CardPaymentType. | [optional]
**payment_id** | **string** | The payment id to use when making the payment. The invoice sender will use this to match the received funds to the invoice. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
