# # AETransactionType

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**free_trade_zone** | **bool** | The supply involves a free trade zone. When true, the beneficiary must be identified through a publicIdentifier of the accountingCustomerParty. | [optional] [default to false]
**deemed_supply** | **bool** | The supply is a deemed supply. | [optional] [default to false]
**margin_scheme** | **bool** | The supply falls under the profit margin scheme. | [optional] [default to false]
**summary_invoice** | **bool** | The document is a summary invoice. When true, provide the billingFrequency and the invoicePeriod. | [optional] [default to false]
**continuous_supply** | **bool** | The supply is a continuous supply. | [optional] [default to false]
**disclosed_agent_billing** | **bool** | The document is issued by a disclosed agent on behalf of a principal. When true, the principal must be identified through a publicIdentifier of the accountingSupplierParty (on the LegalEntity). | [optional] [default to false]
**e_commerce** | **bool** | The supply is made through e-commerce. | [optional] [default to false]
**exports** | **bool** | The supply is an export outside the UAE. | [optional] [default to false]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
