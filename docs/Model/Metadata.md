# # Metadata

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**document_number** | **string** | The number of the document. For UBL documents, this is the Invoice/ID or CreditNote/ID. |
**document_date** | **string** | The date of the document. For UBL documents, this is the Invoice/IssueDate or CreditNote/IssueDate. |
**receiver_name** | **string** | The name of the receiver of the document. For UBL documents, this is the Invoice/AccountingCustomerParty/PartyName/Name or CreditNote/AccountingCustomerParty/PartyName/Name. |
**receiver_country** | **string** | The country of the receiver of the document in ISO 3166-1 Alpha-2 format. For UBL documents, this is the Invoice/AccountingCustomerParty/PostalAddress/Country/IdentificationCode or CreditNote/AccountingCustomerParty/PostalAddress/Country/IdentificationCode. |
**payload_type** | **string** | The type of payload. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
