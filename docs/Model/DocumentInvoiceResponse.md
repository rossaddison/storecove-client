# # DocumentInvoiceResponse

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**clarifications** | [**\RossAddison\StorecoveClient\Model\InvoiceResponseClarification[]**](InvoiceResponseClarification.md) | A list of clarifications why a received invoice was rejected (RE), under query (UQ) or partially approved (CA), and what action to take. For responses CA, UQ and RE, at least one clarification with a clarificationCode is required. For invoices received through the French (fr-dgfip) workflow, at least one of them must have clarificationCodeType OPStatusReason. | [optional]
**effective_date** | **string** | The date when the status became effective. Format: yyyy-mm-dd. | [optional]
**note** | **string** | A note to add to the invoice reponse | [optional]
**response_code** | **string** | The response code. For details see https://docs.peppol.eu/poacc/upgrade-3/codelist/UNCL4343-T111/. For invoices received through the French (fr-dgfip) workflow, Storecove delivers the response to the supplier over Peppol using the corresponding French lifecycle (CDV) status: AB/AP as 205 Approuvée, IP as 204 Prise en charge, CA as 206 Approuvée partiellement, UQ as 207 En litige, RE as 210 Refusée and PD as 211 Paiement transmis. Only RE (210 Refusée) is subsequently reported to the PPF; facultative statuses (204–207, 211) are Peppol-only and are never transmitted to the tax administration. See the France appendix for details. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
