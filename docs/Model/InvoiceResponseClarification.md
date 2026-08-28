# # InvoiceResponseClarification

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**clarification_code_type** | **string** | The type of the clarification: \&quot;OPStatusReason\&quot; for a status reason (why the invoice has this status), \&quot;OPStatusAction\&quot; for a requested action. The clarificationCode must belong to the code list of this type. For invoices received through the French (fr-dgfip) workflow this field is mandatory for every clarification that carries a clarificationCode, and responses CA, UQ and RE require at least one clarification of type OPStatusReason. | [optional]
**clarification_code** | **string** | The code for the clarification. It must be valid for the clarificationCodeType: reason codes (OPStatusReason) are NON, REF, LEG, REC, QUA, DEL, PRI, QTY, ITM, PAY, UNR, FIN, PPD and OTH; action codes (OPStatusAction) are NOA, PIN, NIN, CNF, CNP, CNA and OTH. PPD can only be used with responseCode PD, and PPD/OTH require a clarification text. For details see https://docs.peppol.eu/poacc/upgrade-3/codelist/OPStatusReason/ and https://docs.peppol.eu/poacc/upgrade-3/codelist/OPStatusAction/. For invoices received through the French (fr-dgfip) workflow, the reason code is mapped to the corresponding French CDAR motif (MDT-113) in the Peppol-delivered CDAR; for RE responses only, that motif is also reported to the PPF. | [optional]
**clarification** | **string** | A textual description of the clarification. Mandatory when clarificationCode is PPD or OTH. | [optional]
**conditions** | [**\RossAddison\StorecoveClient\Model\InvoiceResponseCondition[]**](InvoiceResponseCondition.md) | A list of conditions that triggered the error. This is only included for receiving in webhooks. You cannot currently send these conditions. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
