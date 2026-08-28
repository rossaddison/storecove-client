# # Envelope

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**sender** | **string** | The sender of the document. For UBL documents, this is the AccountingSupplierParty/EndpointID. |
**receiver** | **string** | The receiver of the document. For UBL documents, this is the AccountingCustomerParty/EndpointID. |
**type_version** | **string** | The version of the type. Only used and mandatory for EDIFACT and X12 documents. | [optional]
**mime_type** | **string** | The mime type of the document. One of the types on https://www.iana.org/assignments/media-types/media-types.xhtml startin &#39;application&#39;. Only used and mandatory for BILATERAL documents. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
