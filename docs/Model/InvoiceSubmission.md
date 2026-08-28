# # InvoiceSubmission

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**create_primary_image** | **bool** | DEPRECATED. In the future we will no longer support creating PDF invoices. Whether or not to create a primary image (PDF) if one is not provided. For customers who started from December 1st 2022, the default is false. For customers who started before that, the default is true. | [optional]
**mode** | **string** | DEPRECATED. | [optional]
**supplier_id** | **int** | DEPRECATED. | [optional]
**legal_supplier_id** | **int** | DEPRECATED. Use legalEntityId | [optional]
**legal_entity_id** | **int** | The id of the LegalEntity this invoice should be sent for. | [optional]
**idempotency_guid** | **string** | A guid that you generated for this InvoiceSubmission to achieve idempotency. If you submit multiple documents with the same idempotencyGuid, only the first one will be processed. | [optional]
**invoice_recipient** | [**\RossAddison\StorecoveClient\Model\InvoiceRecipient**](InvoiceRecipient.md) |  | [optional]
**routing** | [**\RossAddison\StorecoveClient\Model\Routing**](Routing.md) |  | [optional]
**attachments** | [**\RossAddison\StorecoveClient\Model\Attachment[]**](Attachment.md) | An array of attachments. You may provide up to 10 attchments, but the total size must not exceed 100MB after Base64 encoding. | [optional]
**document** | **string** | DEPRECATED. Use attachments. | [optional]
**document_url** | **string** | DEPRECATED. Use attachments. | [optional]
**invoice** | [**\RossAddison\StorecoveClient\Model\Invoice**](Invoice.md) |  | [optional]
**invoice_data** | [**\RossAddison\StorecoveClient\Model\InvoiceData**](InvoiceData.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
