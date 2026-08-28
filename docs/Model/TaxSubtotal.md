# # TaxSubtotal

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**taxable_amount** | **float** | The amount on which the tax is levied. For Malaysian LHDNM sales_exempt and service_exempt categories, this is the Amount Exempted from Tax. | [optional]
**tax_amount** | **float** | The amount of tax. |
**percentage** | **float** | The tax percentage. This should be a valid tax percentage in the country at the time of the taxpointDate of this invoice. | [optional]
**category** | **string** | The tax category. For a description see &lt;&lt;_openapi_tax&gt;&gt; | [optional]
**country** | [**\RossAddison\StorecoveClient\Model\Country**](Country.md) |  |
**tax_exemption_reason_code** | **string** | The VAT exemption reason code for this tax subtotal. For Peppol BIS Billing 3.0 this should be a valid VATEX code. | [optional]
**tax_exemption_reason** | **string** | The VAT exemption reason text for this tax subtotal. For Malaysian LHDNM, this is the Details of Tax Exemption (for example the buyer&#39;s SST exemption certificate number or a gazette order) and is mandatory when tax exemption applies. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
