# # DocumentSubmissionEvidence

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**guid** | **string** | The guid for the InvoiceSubmission. | [optional]
**sender** | **string** | The legal identifier of the sender, or the tax identifier if there is no legal identifier. | [optional]
**receiver** | **string** | The legal identifier of the receiver, or the tax identifier if there is no legal identifier. | [optional]
**network** | **string** | The network that was used to clear or send the document | [optional]
**documents** | [**\RossAddison\StorecoveClient\Model\DocumentSubmissionEvidenceDocument[]**](DocumentSubmissionEvidenceDocument.md) | An array of documents that were sent. For OpenPeppol, this is always a single document (it may contain a PDF inside). For Email, the number of documents depends on the number of attachments, which in turn depends on the country of the receiver. For email, the raw email in RFC822 format is also included. | [optional]
**evidence** | [**\RossAddison\StorecoveClient\Model\DocumentSubmissionEvidenceEvidence**](DocumentSubmissionEvidenceEvidence.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
