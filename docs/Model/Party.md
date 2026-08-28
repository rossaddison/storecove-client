# # Party

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**company_name** | **string** | The name of the company transporting the invoice | [optional]
**registration_name** | **string** | The registration name of the company transporting the invoice | [optional]
**additional_legal_information** | **string** | Additional legal information relevant for the Seller. | [optional]
**classification_code** | **string** | The classification code of the company transporting the invoice. This currently is used only for the Malaysia LHDNM application in selfBillingMode. In that case, it becomes the MSIC of the sender of the purchase invoice. | [optional]
**registration_authority_name** | **string** | The name of the authority that issued the legal registration identifier (BTAE-11). Only used when the sender country is AE (PINT-AE), where it is mandatory when the party&#39;s legal registration identifier is a commercial/trade license (publicIdentifier scheme AE:TL). Maps to the schemeAgencyName attribute of UBL PartyLegalEntity/CompanyID. See &lt;&lt;country_ae&gt;&gt;. | [optional]
**passport_issuing_country** | **string** | The country that issued the passport used as the party&#39;s legal registration identifier (BTAE-19). Only used when the sender country is AE (PINT-AE), where it is mandatory when the party&#39;s legal registration identifier is a passport (publicIdentifier scheme AE:PAS). Format: ISO 3166-1 alpha-2 country code or the Peppol extension 1A; membership is enforced in Rails validation via CodeLists::Iso3166Alpha2. Maps to the schemeAgencyName attribute of UBL PartyLegalEntity/CompanyID. See &lt;&lt;country_ae&gt;&gt;. | [optional]
**address** | [**\RossAddison\StorecoveClient\Model\Address**](Address.md) |  | [optional]
**contact** | [**\RossAddison\StorecoveClient\Model\Contact**](Contact.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
