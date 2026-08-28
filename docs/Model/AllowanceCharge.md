# # AllowanceCharge

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**amount_excluding_vat** | **float** | DEPRECATED. Use amountExcludingTax. The amount for the allowance or charge, excluding VAT. | [optional]
**amount_excluding_tax** | **float** | The amount for the allowance or charge, excluding tax. | [optional]
**base_amount_excluding_tax** | **float** | The base amount for the allowance or charge, excluding tax. | [optional]
**amount_including_tax** | **float** | The amount for the allowance or charge, including tax. | [optional]
**base_amount_including_tax** | **float** | The base amount for the allowance or charge, including tax. | [optional]
**tax** | [**\RossAddison\StorecoveClient\Model\Tax**](Tax.md) |  | [optional]
**taxes_duties_fees** | [**\RossAddison\StorecoveClient\Model\Tax[]**](Tax.md) | An array of taxes, duties and fees for this invoice line. At this moment, multiple Tax items is allowed only for IN (India) and US (USA) taxes. All other countries can only have a single Tax item in this array. | [optional]
**reason** | **string** | The reason for the allowance or charge, free text. Defaults to &#39;Mutually Agreed&#39; if neither reason nor reasonCode are provided. | [optional]
**reason_code** | **string** | The reason code for the allowance or charge | [optional]
**tax_exemption_reason** | **string** | Free-text reason explaining why the tax on this allowance or charge is exempt or zero-rated. Used for the French e-invoicing reform (FR-FE EXT-FR-FE-187/189). Maps to UBL AllowanceCharge/TaxCategory/TaxExemptionReason and CII SpecifiedTradeAllowanceCharge/CategoryTradeTax/ExemptionReason. | [optional]
**tax_exemption_reason_code** | **string** | Coded reason (VATEX code) explaining why the tax on this allowance or charge is exempt or zero-rated. Used for the French e-invoicing reform (FR-FE EXT-FR-FE-188/190). Maps to UBL AllowanceCharge/TaxCategory/TaxExemptionReasonCode and CII SpecifiedTradeAllowanceCharge/CategoryTradeTax/ExemptionReasonCode. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
