# # DocumentOrder

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**tax_system** | **string** | The tax system used for the invoice. The system &#39;tax_line_percentages&#39; is the only one currently supported. | [optional] [default to 'tax_line_percentages']
**document_number** | **string** | The number you assigned to the document. |
**references** | [**\RossAddison\StorecoveClient\Model\Reference[]**](Reference.md) | An array of references to other documents. Note that many syntaxes do not support multiple references of the same type in which case they will be concatenated with &#39;,&#39;. Also, not all syntaxes and doucments support all documentTypes. | [optional]
**issue_date** | **string** | Format: yyyy-mm-dd. |
**issue_time** | **string** | Format: hh:mm:ss | [optional]
**time_zone** | **string** | Format: ±zzzz, where ±zzzz is the difference from UTC, e.g. +0100 or -0900 etc. The timezone will also apply to the document issue date if this field is provided. | [optional]
**order_type** | **string** | The type of this order. | [optional] [default to 'regular']
**note** | **string** | A note to add to the document | [optional]
**document_currency_code** | [**\RossAddison\StorecoveClient\Model\CurrencyCode**](CurrencyCode.md) |  | [optional]
**accounting_cost** | **string** | The buyer&#39;s accounting cost centre for this document. | [optional]
**validity_period** | **string** | The period (or specific date) to which the invoice applies. Format: yyyy-mm-dd - yyyy-mm-dd. | [optional]
**buyer_customer_party** | [**\RossAddison\StorecoveClient\Model\BuyerCustomerPartyOrder**](BuyerCustomerPartyOrder.md) |  | [optional]
**seller_supplier_party** | [**\RossAddison\StorecoveClient\Model\SellerSupplierParty**](SellerSupplierParty.md) |  |
**delivery** | [**\RossAddison\StorecoveClient\Model\Delivery**](Delivery.md) |  | [optional]
**delivery_terms** | [**\RossAddison\StorecoveClient\Model\DeliveryTerms**](DeliveryTerms.md) |  | [optional]
**payment_terms** | [**\RossAddison\StorecoveClient\Model\PaymentTerms**](PaymentTerms.md) |  | [optional]
**allowance_charges** | [**\RossAddison\StorecoveClient\Model\AllowanceCharge[]**](AllowanceCharge.md) | An array of allowance charges. | [optional]
**order_lines** | [**\RossAddison\StorecoveClient\Model\OrderLine[]**](OrderLine.md) | An array of order lines. |
**amount_including_tax** | **float** | Total amount including Tax. |
**attachments** | [**\RossAddison\StorecoveClient\Model\Attachment[]**](Attachment.md) | An array of attachments. You may provide up to 10 attchments, but the total size must not exceed 100MB after Base64 encoding. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
