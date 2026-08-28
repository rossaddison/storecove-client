# # FrEReportB2bCrossBorderInvoice

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**invoice_number** | **string** |  | [optional]
**issue_date** | **string** | Format: yyyy-mm-dd. |
**due_date** | **string** | Format: yyyy-mm-dd. | [optional]
**document_currency** | **string** |  | [optional]
**amount_including_vat** | **float** |  | [optional]
**tax_subtotals** | **array<string,mixed>[]** |  | [optional]
**accounting_supplier_party** | [**\RossAddison\StorecoveClient\Model\AccountingSupplierParty**](AccountingSupplierParty.md) |  | [optional]
**accounting_customer_party** | [**\RossAddison\StorecoveClient\Model\AccountingCustomerParty**](AccountingCustomerParty.md) |  | [optional]
**invoice_lines** | [**\RossAddison\StorecoveClient\Model\InvoiceLine[]**](InvoiceLine.md) |  | [optional]
**references** | [**\RossAddison\StorecoveClient\Model\Reference[]**](Reference.md) | For credit notes (negative amountIncludingVat): must contain a documentType&#x3D;&#39;billing&#39; entry with both documentId and issueDate pointing to the original invoice being corrected (F10 schematron G1.32b, fatal; issueDate is mandatory, not optional, for this header-level reference). | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
