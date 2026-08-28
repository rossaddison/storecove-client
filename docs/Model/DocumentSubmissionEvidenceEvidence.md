# # DocumentSubmissionEvidenceEvidence

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**smtp_response** | **string** | The response of the receiving SMTP server. Only used for network \&quot;email\&quot;. | [optional]
**timestamp** | **string** | The timestamp of the delivery to the receiving SMTP server. Only used for network \&quot;email\&quot;. | [optional]
**reporting_mta** | **string** | An identification for the sending SMTP. Only used for network \&quot;email\&quot;. | [optional]
**remote_mta_ip** | **string** | The IP address of the sending SMTP server. Only used for network \&quot;email\&quot;. | [optional]
**transmission_id** | **string** | The unique id for this transmission. The meaning of this field varies, depending on the network. | [optional]
**message_id** | **string** | The meaning of this field varies, depending on the network. For peppol and dbnaliance, this is the message id of the envelope. For sdi, this is the filename assigned to the document. | [optional]
**partner_key** | **string** | The meaning of this field varies, depending on the network. For my-lhdnm, it is the UUID. | [optional]
**long_id** | **string** | Only used for application my-lhdnm. | [optional]
**acknowledgement_id** | **string** | Only used for application sg-iras. | [optional]
**correlation_id** | **string** | Only used for application sg-iras. | [optional]
**document_id** | **string** | The UUID in the generated XML document. Only used for application my-lhdnm and sg-iras. | [optional]
**receiving_accesspoint** | **string** | An identification of the OpenPeppol accesspoint that the invoice was sent to. Only used for exchange networks like peppol and dbnalliance. | [optional]
**xml** | **string** | The XML evidence for the transmission. This is the XML returned by the receiving accesspoint, either OpenPeppol or DBNAlliance. | [optional]
**signature** | **string** | The signature assiged by the tax authority or its authorized partner. Used for network india. | [optional]
**signature_date_time** | **string** | The datetime of the signature assiged by the tax authority or its authorized partner. Used for network india. | [optional]
**signature_number** | **string** | The sequence number of the signature assiged by the tax authority or its authorized partner. Used for network india. | [optional]
**qr_code** | **string** | The QR Code assiged by the tax authority or its authorized partner. Used for networks india and pt-b2b. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
