# # PeppolIdentifier

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**identifier** | **string** | The identifier. | [optional]
**scheme** | **string** | The scheme of the identifier. See &lt;&lt;_receiver_identifiers_list&gt;&gt; for a list. | [optional]
**superscheme** | **string** | The superscheme of the identifier. Should always be \&quot;iso6523-actorid-upis\&quot;. | [optional]
**corppass** | [**\RossAddison\StorecoveClient\Model\CorpPass**](CorpPass.md) |  | [optional]
**annuaire_line_id_instance** | **string** | Read-only PPF idInstance for the directory line provisioned for this identifier. Omitted until the first successful sync. Present only for identifiers advertised on the \&quot;dgfip\&quot; network. | [optional] [readonly]
**annuaire_routing_code_id_instance** | **string** | Read-only PPF idInstance for the routing code provisioned for this identifier. Omitted until the first successful sync, or when the identifier has no routing code. Present only for identifiers advertised on the \&quot;dgfip\&quot; network. | [optional] [readonly]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
