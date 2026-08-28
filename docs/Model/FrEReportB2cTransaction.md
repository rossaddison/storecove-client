# # FrEReportB2cTransaction

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**date** | **string** | Format: yyyy-mm-dd. |
**currency** | **string** |  | [optional]
**vat_payment_option** | **string** |  | [optional]
**category** | **string** | Flux 10 CategoryCode (Annexe 7 G1.68). Required; omitting it or sending a blank/unknown value makes PPF reject the archive as IRR_SYNTAX. |
**amount_excluding_vat** | **float** |  | [optional]
**amount_including_vat** | **float** |  | [optional]
**transactions_count** | **int** |  | [optional]
**tax_subtotals** | **array<string,mixed>[]** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
