# # CorpPass

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**enabled** | **bool** | Whether or not the CorpPass flow is enabled. | [optional] [default to false]
**flow_type** | **string** | The CorpPass flow type. | [optional]
**signer_name** | **string** | The name of the person who is going to perform the CorpPass process. | [optional]
**signer_email** | **string** | The email of the person who is going to perform the CorpPass process. | [optional]
**client_redirect_success_url** | **string** | The URL the CorpPass system will redirect to in case of successful identity verfication. | [optional]
**client_redirect_fail_url** | **string** | The URL the CorpPass system will redirect to in case of a failure to perform identity verfication. | [optional]
**corppass_url** | **string** | The CorpPass redirect URL. | [optional]
**status** | **string** | The status of the CorpPass process. | [optional]
**simulate_corppass** | **bool** | Whether or not CorpPass is being simulated. | [optional] [default to false]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
