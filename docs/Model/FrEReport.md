# # FrEReport

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**type_code** | **string** | e.g. IN (initial) or RE (rectificative). |
**document_id** | **string** | Identifier for this report instance. |
**issue_date** | **string** | Format: yyyy-mm-dd. |
**issue_time** | **string** | Format: hh:mm:ss (24-hour). |
**time_zone** | **string** | Format: ±zzzz, where ±zzzz is the difference from UTC, e.g. +0100 or -0900. Applies to the report issue time (and, where relevant, the issue date context for processing). |
**declarant_party** | [**\RossAddison\StorecoveClient\Model\FrEReportDeclarantParty**](FrEReportDeclarantParty.md) |  |
**transaction_report** | [**\RossAddison\StorecoveClient\Model\FrEReportTransactionReport**](FrEReportTransactionReport.md) |  | [optional]
**payment_report** | [**\RossAddison\StorecoveClient\Model\FrEReportPaymentReport**](FrEReportPaymentReport.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
