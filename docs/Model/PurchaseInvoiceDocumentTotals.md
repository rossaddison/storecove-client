# # PurchaseInvoiceDocumentTotals

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**total** | **float** | The total invoice amount, including tax. This is equal to the sum of the invoice_lines (amount_excluding_tax + tax.amount) and the allowances and charges. | [optional]
**rounding** | **float** | The difference between the payable amount and the total invoice amount including tax. | [optional]
**prepaid** | **float** | The amount already paid. | [optional]
**payable** | **float** | The total invoice amount payable including tax. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
