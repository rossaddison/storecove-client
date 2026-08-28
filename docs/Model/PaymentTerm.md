# # PaymentTerm

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**settlement_days** | **int** | The number of days within which the invoice must be settled for the term to apply. |
**discount_percentage** | **float** | The discount percentage that applies if the invoice is settled within the required number of days. Provide only one of discountPercentage or surchargePercentage. | [optional]
**surcharge_percentage** | **float** | The surcharge percentage that applies if the invoice is settled after the required number of days. Provide only one of discountPercentage or surchargePercentage. | [optional]
**base_amount** | **float** | The base amount on which the discount percentage is applied. | [optional]
**note** | **string** | The note for this payment term. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
