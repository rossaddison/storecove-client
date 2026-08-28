# # PeppolIdentifierCreate

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**identifier** | **string** | The identifier. |
**scheme** | **string** | The scheme of the identifier. See &lt;&lt;_receiver_identifiers_list&gt;&gt; for a list. |
**superscheme** | **string** | The superscheme of the identifier. Should always be \&quot;iso6523-actorid-upis\&quot;. |
**networks** | **string[]** | DEPRECATED. Use the new \&quot;networks_specification\&quot; property. The networks to advertise the identifier on. Note that \&quot;dbnalliance\&quot; currently requires manual provisioning in the DBNAlliance SML, so you need to contact us before using this. | [optional]
**networks_specification** | [**\RossAddison\StorecoveClient\Model\NetworkSpecification[]**](NetworkSpecification.md) | A specification of the networks to advertise the identifier on. | [optional]
**corppass** | [**\RossAddison\StorecoveClient\Model\CorpPassCreate**](CorpPassCreate.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
