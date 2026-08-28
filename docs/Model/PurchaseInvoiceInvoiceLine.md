# # PurchaseInvoiceInvoiceLine

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | A short name for the invoice line. | [optional]
**allowance_charge** | **float** | DEPRECATED - use allowance_charges. | [optional]
**amount_excluding_vat** | **float** | DEPRECATED - use amount_excluding_tax. The amount excluding VAT. | [optional]
**vat** | [**\RossAddison\StorecoveClient\Model\VATDetails**](VATDetails.md) |  | [optional]
**description** | **string** | The description for the invoice line. | [optional]
**period_start** | **string** | The start date of the period this invoice line relates to. Format \&quot;YYYY-MM-DD\&quot;. | [optional]
**period_end** | **string** | The end date of the period this invoice line relates to. Format \&quot;YYYY-MM-DD\&quot;. | [optional]
**allowance_charge_array** | [**\RossAddison\StorecoveClient\Model\PurchaseInvoiceInvoiceLineAllowanceCharge[]**](PurchaseInvoiceInvoiceLineAllowanceCharge.md) |  | [optional]
**allowance_charges** | **float[]** | Deprecated. | [optional]
**price** | [**\RossAddison\StorecoveClient\Model\PurchaseInvoiceInvoiceLinePrice**](PurchaseInvoiceInvoiceLinePrice.md) |  | [optional]
**units** | [**\RossAddison\StorecoveClient\Model\PurchaseInvoiceInvoiceLineItem**](PurchaseInvoiceInvoiceLineItem.md) |  | [optional]
**amount_excluding_tax** | **float** | The amount excluding Tax. This is equal to quantity x price_amount + ∑ allowance_charges. | [optional]
**tax** | [**\RossAddison\StorecoveClient\Model\PurchaseInvoiceTax**](PurchaseInvoiceTax.md) |  | [optional]
**accounting** | [**\RossAddison\StorecoveClient\Model\PurchaseInvoiceAccountingDetails**](PurchaseInvoiceAccountingDetails.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
