# # Attachment

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**document** | **string** | The base64 encoded version of the document attachment. |
**mime_type** | **string** | The document attachment mime type. |
**filename** | **string** | The name of the file attachment. | [optional]
**description** | **string** | A description for the file attachment. | [optional]
**document_id** | **string** | An id for the file attachment. | [optional]
**primary_image** | **bool** | DEPRECATED. Whether or not this document is a visual representation of the invoice data. Note that using value &#39;true&#39; is discouraged, since the invoice data itself is leading, not the image, and including an image may lead to confusion. Peppol no longer allows including primary images. | [optional] [default to false]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
