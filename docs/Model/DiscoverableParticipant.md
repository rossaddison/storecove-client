# # DiscoverableParticipant

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**document_types** | **string[]** | An array of document types to discover. The default is &#39;[\&quot;invoice\&quot;, \&quot;creditnote\&quot;]&#39;. This is ignored when only checking existence. | [optional]
**network** | **string** | The network to check. Currently only &#39;peppol&#39; is supported. | [optional] [default to 'peppol']
**flags** | [**\RossAddison\StorecoveClient\Model\DiscoveryFlag**](DiscoveryFlag.md) |  | [optional]
**meta_scheme** | **string** | The meta scheme of the identifier. For Peppol this is always &#39;iso6523-actorid-upis&#39;. | [optional] [default to 'iso6523-actorid-upis']
**scheme** | **string** | The scheme of the identifier. See &lt;&lt;_receiver_identifiers_list&gt;&gt; for a list. |
**identifier** | **string** | The actual identifier. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
