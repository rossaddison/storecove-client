# # AdditionalTaxIdentifierCreate

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**country** | **string** | The ISO3166 country code to use this identifier for in case of consumerTaxMode. |
**county** | **string** | The county/state inside the country code to use this identifier for in case of consumerTaxMode. Leave empty to create an additional tax identifier for the entire country. For India, use the two last characters of ISO 3166-2:IN (https://en.wikipedia.org/wiki/States_and_union_territories_of_India). | [optional]
**superscheme** | **string** | The superscheme of the identifier. Should always be \&quot;iso6523-actorid-upis\&quot;. |
**scheme** | **string** | The scheme of the identifier. |
**identifier** | **string** | The identifier. |
**third_party_username** | **string** | The username to use to authenticate to a system through which to send the document, or to obtain tax authority approval to send it. This field is currently relevant only for India and mandatory when creating an IN tax identifier. | [optional]
**third_party_password** | **string** | The password to use to authenticate to a system through which to send the document, or to obtain tax authority approval to send it. This field is currently relevant only for India and mandatory when creating an IN tax identifier. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
