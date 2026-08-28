# # CorpPassCreate

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**enabled** | **bool** | DEPRECATED. Whether or not to enable the CorpPass flow. Must be true if provided. | [optional] [default to true]
**flow_type** | **string** | The CorpPass flow type. Note that using corppass_flow_pdf requires special setup of your account by Storecove. |
**signer_name** | **string** | The name of the person who is going to perform the CorpPass process. Mandatory for flow_type&#x3D;\&quot;corppass_flow_email\&quot; | [optional]
**signer_email** | **string** | The email of the person who is going to perform the CorpPass process. Mandatory for flow_type&#x3D;\&quot;corppass_flow_email\&quot; | [optional]
**client_redirect_success_url** | **string** | The URL the CorpPass system will redirect to in case of successful identity verfication. Mandatory for flow_type&#x3D;\&quot;corppass_flow_redirect\&quot; | [optional]
**client_redirect_fail_url** | **string** | The URL the CorpPass system will redirect to in case of a failure to perform identity verfication. Mandatory for flow_type&#x3D;\&quot;corppass_flow_redirect\&quot; | [optional]
**simulate_corppass** | **bool** | Whether or not to simulate CorpPass. Instead of redirecting to a CorpPass URL, you will receive a redirect to a Storecove URL which will show a page with two buttons: success and fail. This makes development without having test CorpPass credentials possible. Note this only works in sandbox, not in the production environment. | [optional] [default to false]
**kyc_document** | **string** | The Base64-encoded PDF document used for KYC. Mandatory for flow_type&#x3D;\&quot;corppass_flow_pdf\&quot; | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
