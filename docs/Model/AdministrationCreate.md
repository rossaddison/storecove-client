# # AdministrationCreate

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**sender_email_identity_id** | **int** | The id of the SenderEmailIdentity. If not provided, the Storecove default sender will be used | [optional]
**legal_entity_id** | **int** | The LegalEntity the Administration belongs to. | [optional]
**email** | **string** | The email address to send the received document to | [optional]
**packaging** | **string** | How to package the purchase invoice. | [optional] [default to 'ubl']
**package_version** | **string** | The version of the package. | [optional] [default to 'peppol_bis_v3']

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
