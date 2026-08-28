# # DocumentSubmission

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**routing** | [**\RossAddison\StorecoveClient\Model\Routing**](Routing.md) |  | [optional]
**legal_entity_id** | **int** | The id of the LegalEntity this document should be sent on behalf of. Either legalEntityId or forDocumentGuid is mandatory, unless the document type uses forDocumentSubmissionGuid instead. | [optional]
**receive_guid** | **string** | DEPRECATED. The GUID that was in the received_document webhook. Use forDocumentGuid instead. | [optional]
**for_document_guid** | **string** | The GUID that was in the received_document webhook. Use this field for document types that refer to a received document, such as InvoiceResponse and OrderResponse. Provide forDocumentGuid instead of legalEntityId for those flows. | [optional]
**for_document_submission_guid** | **string** | The GUID of an earlier DocumentSubmission that this submission refers to. For documentType&#x3D;payment_received_notification, this must be the GUID of the original French invoice DocumentSubmission the payment notification is for. For this document type, provide forDocumentSubmissionGuid instead of legalEntityId or forDocumentGuid. | [optional]
**idempotency_guid** | **string** | A guid that you generated for this DocumentSubmission to achieve idempotency. If you submit multiple documents with the same idempotencyGuid, only the first one will be processed and any subsequent ones will trigger an HTTP 422 Unprocessable Entity response. | [optional]
**create_primary_image** | **bool** | DEPRECATED. In the future we will no longer support creating PDF invoices. Whether or not to create a primary image (PDF) if one is not provided. For customers who started from April 1st 2023, the default is false. For customers who started before that, the default is true. | [optional]
**attachments** | [**\RossAddison\StorecoveClient\Model\Attachment[]**](Attachment.md) | DEPRECATED. Use the attachments array inside the &#39;document&#39; property. An array of attachments. You may provide up to 10 attchments, but the total size must not exceed 100MB after Base64 encoding. | [optional]
**document** | [**\RossAddison\StorecoveClient\Model\SendableDocument**](SendableDocument.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
