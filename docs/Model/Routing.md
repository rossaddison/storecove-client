# # Routing

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**e_identifiers** | [**\RossAddison\StorecoveClient\Model\RoutingIdentifier[]**](RoutingIdentifier.md) | A list of electronic routing identifiers. These are the identifiers used on the Peppol network or for other destinations. | [optional]
**networks** | [**\RossAddison\StorecoveClient\Model\RoutingNetwork[]**](RoutingNetwork.md) | Any additional networks to consider for routing | [optional]
**emails** | **string[]** | The email addresses the invoice should be sent to if none of the other identifiers can be used | [optional]
**clear_without_sending** | **bool** | If you wish to send the document yourself in a Y-flow, use this flag. Wait for the &#39;cleared&#39; webhook and use the &lt;&lt;_openapi_show_document_submission_evidence&gt;&gt; endpoint to retrieve the clearing evidence. This will include a sendable document. | [optional] [default to false]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
