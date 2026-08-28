# # CountrySpecificationIdentifier

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**scheme_type** | **string** | The scheme type of the identifier. Currently always \&quot;iso6523-actorid-upis\&quot; | [optional]
**scheme** | **string** | The scheme of the identifier | [optional]
**scheme_numercial** | **string** | The numerical version of the scheme of the identifier | [optional]
**description** | **string** | Identifier description. | [optional]
**centralized** | **bool** | Whether or not the identifier represents a centralized routing identifier. This is used in SG, AT and FR where all government invoices are routed to a central accesspoint with a single identifier. This field can only be present for routing identifiers. | [optional]
**centralized_identifier** | **string** | The centralized identifier to use for routing, if the \&quot;centralized\&quot; proprerty is true. | [optional]
**centalized_identifier_test** | **string** | The centralized identifier to use for routing in test cases, if the \&quot;centralized\&quot; proprerty is true. May not always be available depending on the country and network. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
