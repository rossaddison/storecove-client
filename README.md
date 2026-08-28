# StorecoveClient

Storecove API


## Installation & Usage

### Requirements

PHP 7.4 and later.
Should also work with PHP 8.0.

### Composer

To install the bindings via [Composer](https://getcomposer.org/), add the following to `composer.json`:

```json
{
  "repositories": [
    {
      "type": "vcs",
      "url": "https://github.com/GIT_USER_ID/GIT_REPO_ID.git"
    }
  ],
  "require": {
    "GIT_USER_ID/GIT_REPO_ID": "*@dev"
  }
}
```

Then run `composer install`

### Manual Installation

Download the files and include `autoload.php`:

```php
<?php
require_once('/path/to/StorecoveClient/vendor/autoload.php');
```

## Getting Started

Please follow the [installation procedure](#installation--usage) and then run the following:

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\AdditionalTaxIdentifiersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$legal_entity_id = 56; // int | The id of the LegalEntity for which to create the AdditionalTaxIdentifier
$additional_tax_identifier = new \RossAddison\StorecoveClient\Model\AdditionalTaxIdentifierCreate(); // \RossAddison\StorecoveClient\Model\AdditionalTaxIdentifierCreate | AdditionalTaxIdentifier to create

try {
    $result = $apiInstance->createAdditionalTaxIdentifier($legal_entity_id, $additional_tax_identifier);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdditionalTaxIdentifiersApi->createAdditionalTaxIdentifier: ', $e->getMessage(), PHP_EOL;
}

```

## API Endpoints

All URIs are relative to *https://api.storecove.com/api/v2*

Class | Method | HTTP request | Description
------------ | ------------- | ------------- | -------------
*AdditionalTaxIdentifiersApi* | [**createAdditionalTaxIdentifier**](docs/Api/AdditionalTaxIdentifiersApi.md#createadditionaltaxidentifier) | **POST** /legal_entities/{legal_entity_id}/additional_tax_identifiers | Create a new AdditionalTaxIdentifier
*AdditionalTaxIdentifiersApi* | [**deleteAdditionalTaxIdentifier**](docs/Api/AdditionalTaxIdentifiersApi.md#deleteadditionaltaxidentifier) | **DELETE** /legal_entities/{legal_entity_id}/additional_tax_identifiers/{id} | Delete AdditionalTaxIdentifier
*AdditionalTaxIdentifiersApi* | [**getAdditionalTaxIdentifier**](docs/Api/AdditionalTaxIdentifiersApi.md#getadditionaltaxidentifier) | **GET** /legal_entities/{legal_entity_id}/additional_tax_identifiers/{id} | Get AdditionalTaxIdentifier
*AdditionalTaxIdentifiersApi* | [**updateAdditionalTaxIdentifier**](docs/Api/AdditionalTaxIdentifiersApi.md#updateadditionaltaxidentifier) | **PATCH** /legal_entities/{legal_entity_id}/additional_tax_identifiers/{id} | Update AdditionalTaxIdentifier
*AdministrationsApi* | [**createAdministration**](docs/Api/AdministrationsApi.md#createadministration) | **POST** /legal_entities/{legal_entity_id}/administrations | DEPRECATED. Create a new Administration
*AdministrationsApi* | [**deleteAdministration**](docs/Api/AdministrationsApi.md#deleteadministration) | **DELETE** /legal_entities/{legal_entity_id}/administrations/{id} | DEPRECATED. Delete Administration
*AdministrationsApi* | [**getAdministration**](docs/Api/AdministrationsApi.md#getadministration) | **GET** /legal_entities/{legal_entity_id}/administrations/{id} | DEPRECATED. Get Administration
*AdministrationsApi* | [**updateAdministration**](docs/Api/AdministrationsApi.md#updateadministration) | **PATCH** /legal_entities/{legal_entity_id}/administrations/{id} | DEPRECATED. Update Administration
*C5ActivationApi* | [**activateC5Redirect**](docs/Api/C5ActivationApi.md#activatec5redirect) | **POST** /api/v2/legal_entities/{legal_entity_id}/c5/iras/redirect/activate | Request a new C5 Redirect Activation
*C5ActivationApi* | [**apiV2LegalEntitiesLegalEntityIdC5IrasEmailCancelPut**](docs/Api/C5ActivationApi.md#apiv2legalentitieslegalentityidc5irasemailcancelput) | **PUT** /api/v2/legal_entities/{legal_entity_id}/c5/iras/email/cancel | Cancel a C5 email activation or deactivation
*C5ActivationApi* | [**apiV2LegalEntitiesLegalEntityIdC5IrasRedirectCancelPut**](docs/Api/C5ActivationApi.md#apiv2legalentitieslegalentityidc5irasredirectcancelput) | **PUT** /api/v2/legal_entities/{legal_entity_id}/c5/iras/redirect/cancel | Cancel a C5 redirect activation or deactivation
*C5ActivationApi* | [**createC5Activation**](docs/Api/C5ActivationApi.md#createc5activation) | **POST** /api/v2/legal_entities/{legal_entity_id}/c5_activation/activate | DEPRECATED. Request a new C5 Activation
*C5ActivationApi* | [**createC5Deactivation**](docs/Api/C5ActivationApi.md#createc5deactivation) | **POST** /api/v2/legal_entities/{legal_entity_id}/c5_deactivation/deactivate | DEPRECATED. Request a new C5 Deactivation
*C5ActivationApi* | [**createC5Email**](docs/Api/C5ActivationApi.md#createc5email) | **POST** /api/v2/legal_entities/{legal_entity_id}/c5/iras/email/activate | Request a new C5 Email Activation
*C5ActivationApi* | [**deactivateC5Email**](docs/Api/C5ActivationApi.md#deactivatec5email) | **POST** /api/v2/legal_entities/{legal_entity_id}/c5/iras/email/deactivate | Request a new C5 Email Deactivation
*C5ActivationApi* | [**deactivateC5Redirect**](docs/Api/C5ActivationApi.md#deactivatec5redirect) | **POST** /api/v2/legal_entities/{legal_entity_id}/c5/iras/redirect/deactivate | Request a new C5 Redirect Deactivation
*DiscoveryApi* | [**discoveryExists**](docs/Api/DiscoveryApi.md#discoveryexists) | **POST** /discovery/exists | Discover Network Participant Existence
*DiscoveryApi* | [**discoveryIdentifiers**](docs/Api/DiscoveryApi.md#discoveryidentifiers) | **GET** /discovery/identifiers | Discover Country Identifiers ** EXPERIMENTAL
*DiscoveryApi* | [**discoveryReceives**](docs/Api/DiscoveryApi.md#discoveryreceives) | **POST** /discovery/receives | Discover Network Participant Capabilites
*DocumentSubmissionsApi* | [**createDocumentSubmission**](docs/Api/DocumentSubmissionsApi.md#createdocumentsubmission) | **POST** /document_submissions | Submit a new document.
*DocumentSubmissionsApi* | [**showDocumentSubmissionEvidence**](docs/Api/DocumentSubmissionsApi.md#showdocumentsubmissionevidence) | **GET** /document_submissions/{guid}/evidence/{evidence_type} | Get DocumentSubmission Evidence
*InvoiceSubmissionsApi* | [**createInvoiceSubmission**](docs/Api/InvoiceSubmissionsApi.md#createinvoicesubmission) | **POST** /invoice_submissions | DEPRECATED. Submit a new invoice
*InvoiceSubmissionsApi* | [**preflightInvoiceRecipient**](docs/Api/InvoiceSubmissionsApi.md#preflightinvoicerecipient) | **POST** /invoice_submissions/preflight | DEPRECATED. Preflight an invoice recipient
*InvoiceSubmissionsApi* | [**showInvoiceSubmissionEvidence**](docs/Api/InvoiceSubmissionsApi.md#showinvoicesubmissionevidence) | **GET** /invoice_submissions/{guid}/evidence | DEPRECATED. Get InvoiceSubmission Evidence
*LegalEntitiesApi* | [**createLegalEntity**](docs/Api/LegalEntitiesApi.md#createlegalentity) | **POST** /legal_entities | Create a new LegalEntity
*LegalEntitiesApi* | [**deleteLegalEntity**](docs/Api/LegalEntitiesApi.md#deletelegalentity) | **DELETE** /legal_entities/{id} | Delete LegalEntity
*LegalEntitiesApi* | [**getLegalEntity**](docs/Api/LegalEntitiesApi.md#getlegalentity) | **GET** /legal_entities/{id} | Get LegalEntity
*LegalEntitiesApi* | [**updateLegalEntity**](docs/Api/LegalEntitiesApi.md#updatelegalentity) | **PATCH** /legal_entities/{id} | Update LegalEntity
*PeppolIdentifiersApi* | [**createPeppolIdentifier**](docs/Api/PeppolIdentifiersApi.md#createpeppolidentifier) | **POST** /legal_entities/{legal_entity_id}/peppol_identifiers | Create a new PeppolIdentifier
*PeppolIdentifiersApi* | [**deletePeppolIdentifier**](docs/Api/PeppolIdentifiersApi.md#deletepeppolidentifier) | **DELETE** /legal_entities/{legal_entity_id}/peppol_identifiers/{superscheme}/{scheme}/{identifier} | Delete PeppolIdentifier
*PeppolIdentifiersApi* | [**updatePeppolIdentifier**](docs/Api/PeppolIdentifiersApi.md#updatepeppolidentifier) | **PATCH** /legal_entities/{legal_entity_id}/peppol_identifiers/{superscheme}/{scheme}/{identifier} | Update a PeppolIdentifier
*PurchaseInvoicesApi* | [**getInvoiceJson**](docs/Api/PurchaseInvoicesApi.md#getinvoicejson) | **GET** /purchase_invoices/{guid} | DEPRECATED. Get Purchase invoice data as JSON
*PurchaseInvoicesApi* | [**getInvoiceUbl**](docs/Api/PurchaseInvoicesApi.md#getinvoiceubl) | **GET** /purchase_invoices/{guid}/{packaging} | DEPRECATED. Get Purchase invoice data in a selectable format
*PurchaseInvoicesApi* | [**getInvoiceUblVersioned**](docs/Api/PurchaseInvoicesApi.md#getinvoiceublversioned) | **GET** /purchase_invoices/{guid}/{packaging}/{package_version} | DEPRECATED. Get Purchase invoice data as JSON with a Base64-encoded UBL string in the specified version
*ReceivedDocumentsApi* | [**getReceivedDocument**](docs/Api/ReceivedDocumentsApi.md#getreceiveddocument) | **GET** /received_documents/{guid}/{format} | Get a new ReceivedDocument
*ReceivedDocumentsApi* | [**receiveDocument**](docs/Api/ReceivedDocumentsApi.md#receivedocument) | **POST** /legal_entities/{legal_entity_id}/received_documents | Receive a new Document
*WebhookInstancesApi* | [**deleteWebhookInstance**](docs/Api/WebhookInstancesApi.md#deletewebhookinstance) | **DELETE** /webhook_instances/{guid} | DELETE a WebhookInstance
*WebhookInstancesApi* | [**getWebhookInstances**](docs/Api/WebhookInstancesApi.md#getwebhookinstances) | **GET** /webhook_instances/ | GET a WebhookInstance

## Models

- [AETransactionType](docs/Model/AETransactionType.md)
- [AccountingCustomerParty](docs/Model/AccountingCustomerParty.md)
- [AccountingSupplierParty](docs/Model/AccountingSupplierParty.md)
- [AdditionalItemProperty](docs/Model/AdditionalItemProperty.md)
- [AdditionalTaxIdentifier](docs/Model/AdditionalTaxIdentifier.md)
- [AdditionalTaxIdentifierCreate](docs/Model/AdditionalTaxIdentifierCreate.md)
- [AdditionalTaxIdentifierUpdate](docs/Model/AdditionalTaxIdentifierUpdate.md)
- [Address](docs/Model/Address.md)
- [Administration](docs/Model/Administration.md)
- [AdministrationCreate](docs/Model/AdministrationCreate.md)
- [AdministrationUpdate](docs/Model/AdministrationUpdate.md)
- [AllowanceCharge](docs/Model/AllowanceCharge.md)
- [Attachment](docs/Model/Attachment.md)
- [BusinessReceiver](docs/Model/BusinessReceiver.md)
- [BuyerAgentParty](docs/Model/BuyerAgentParty.md)
- [BuyerCustomerPartyOrder](docs/Model/BuyerCustomerPartyOrder.md)
- [C5ActivationRequest](docs/Model/C5ActivationRequest.md)
- [C5ActivationResponse](docs/Model/C5ActivationResponse.md)
- [C5DeactivationRequest](docs/Model/C5DeactivationRequest.md)
- [C5DeactivationResponse](docs/Model/C5DeactivationResponse.md)
- [C5EmailCancellationRequest](docs/Model/C5EmailCancellationRequest.md)
- [C5EmailRequest](docs/Model/C5EmailRequest.md)
- [C5ErrorResponse](docs/Model/C5ErrorResponse.md)
- [C5ErrorResponseErrorsInner](docs/Model/C5ErrorResponseErrorsInner.md)
- [C5RedirectCancellationRequest](docs/Model/C5RedirectCancellationRequest.md)
- [C5RedirectRequest](docs/Model/C5RedirectRequest.md)
- [C5RedirectResponse](docs/Model/C5RedirectResponse.md)
- [ConsumerReceiver](docs/Model/ConsumerReceiver.md)
- [Contact](docs/Model/Contact.md)
- [CorpPass](docs/Model/CorpPass.md)
- [CorpPassCreate](docs/Model/CorpPassCreate.md)
- [Country](docs/Model/Country.md)
- [CountrySpecification](docs/Model/CountrySpecification.md)
- [CountrySpecificationIdentifier](docs/Model/CountrySpecificationIdentifier.md)
- [CountrySpecifications](docs/Model/CountrySpecifications.md)
- [CurrencyCode](docs/Model/CurrencyCode.md)
- [Delivery](docs/Model/Delivery.md)
- [DeliveryDeliveryLocation](docs/Model/DeliveryDeliveryLocation.md)
- [DeliveryParty](docs/Model/DeliveryParty.md)
- [DeliveryTerms](docs/Model/DeliveryTerms.md)
- [DgfipAnnuaire](docs/Model/DgfipAnnuaire.md)
- [DgfipAnnuaireAddress](docs/Model/DgfipAnnuaireAddress.md)
- [DgfipAnnuaireUpdate](docs/Model/DgfipAnnuaireUpdate.md)
- [DiscoverableParticipant](docs/Model/DiscoverableParticipant.md)
- [DiscoveredParticipant](docs/Model/DiscoveredParticipant.md)
- [DiscoveryFlag](docs/Model/DiscoveryFlag.md)
- [DocumentInvoiceReport](docs/Model/DocumentInvoiceReport.md)
- [DocumentInvoiceResponse](docs/Model/DocumentInvoiceResponse.md)
- [DocumentOrder](docs/Model/DocumentOrder.md)
- [DocumentSubmission](docs/Model/DocumentSubmission.md)
- [DocumentSubmissionEvidence](docs/Model/DocumentSubmissionEvidence.md)
- [DocumentSubmissionEvidenceDocument](docs/Model/DocumentSubmissionEvidenceDocument.md)
- [DocumentSubmissionEvidenceEvidence](docs/Model/DocumentSubmissionEvidenceEvidence.md)
- [DocumentSubmissionResult](docs/Model/DocumentSubmissionResult.md)
- [Envelope](docs/Model/Envelope.md)
- [EnvelopedData](docs/Model/EnvelopedData.md)
- [ErrorModel](docs/Model/ErrorModel.md)
- [FrEReport](docs/Model/FrEReport.md)
- [FrEReportB2bCrossBorderInvoice](docs/Model/FrEReportB2bCrossBorderInvoice.md)
- [FrEReportB2bPayment](docs/Model/FrEReportB2bPayment.md)
- [FrEReportB2cPayment](docs/Model/FrEReportB2cPayment.md)
- [FrEReportB2cTransaction](docs/Model/FrEReportB2cTransaction.md)
- [FrEReportDeclarantParty](docs/Model/FrEReportDeclarantParty.md)
- [FrEReportParty](docs/Model/FrEReportParty.md)
- [FrEReportPaymentReport](docs/Model/FrEReportPaymentReport.md)
- [FrEReportTransactionReport](docs/Model/FrEReportTransactionReport.md)
- [GovernmentReceiver](docs/Model/GovernmentReceiver.md)
- [Invoice](docs/Model/Invoice.md)
- [InvoiceData](docs/Model/InvoiceData.md)
- [InvoiceLine](docs/Model/InvoiceLine.md)
- [InvoiceRecipient](docs/Model/InvoiceRecipient.md)
- [InvoiceRecipientPreflight](docs/Model/InvoiceRecipientPreflight.md)
- [InvoiceResponseClarification](docs/Model/InvoiceResponseClarification.md)
- [InvoiceResponseCondition](docs/Model/InvoiceResponseCondition.md)
- [InvoiceSubmission](docs/Model/InvoiceSubmission.md)
- [InvoiceSubmissionActionEvidence](docs/Model/InvoiceSubmissionActionEvidence.md)
- [InvoiceSubmissionEvidence](docs/Model/InvoiceSubmissionEvidence.md)
- [InvoiceSubmissionResult](docs/Model/InvoiceSubmissionResult.md)
- [InvoiceeParty](docs/Model/InvoiceeParty.md)
- [InvoicerParty](docs/Model/InvoicerParty.md)
- [LegalEntity](docs/Model/LegalEntity.md)
- [LegalEntityCreate](docs/Model/LegalEntityCreate.md)
- [LegalEntityUpdate](docs/Model/LegalEntityUpdate.md)
- [LineAllowanceCharge](docs/Model/LineAllowanceCharge.md)
- [LineDelivery](docs/Model/LineDelivery.md)
- [LineDeliveryDeliveryLocation](docs/Model/LineDeliveryDeliveryLocation.md)
- [Location](docs/Model/Location.md)
- [Metadata](docs/Model/Metadata.md)
- [NetworkSettings](docs/Model/NetworkSettings.md)
- [NetworkSpecification](docs/Model/NetworkSpecification.md)
- [OrderLine](docs/Model/OrderLine.md)
- [OriginatorCustomerParty](docs/Model/OriginatorCustomerParty.md)
- [OriginatorParty](docs/Model/OriginatorParty.md)
- [Party](docs/Model/Party.md)
- [PayeeParty](docs/Model/PayeeParty.md)
- [PayerParty](docs/Model/PayerParty.md)
- [PaymentMeans](docs/Model/PaymentMeans.md)
- [PaymentMeansDEPRECATED](docs/Model/PaymentMeansDEPRECATED.md)
- [PaymentTerm](docs/Model/PaymentTerm.md)
- [PaymentTerms](docs/Model/PaymentTerms.md)
- [PeppolIdentifier](docs/Model/PeppolIdentifier.md)
- [PeppolIdentifierAnnuaireUpdate](docs/Model/PeppolIdentifierAnnuaireUpdate.md)
- [PeppolIdentifierCreate](docs/Model/PeppolIdentifierCreate.md)
- [PreflightInvoiceRecipientResult](docs/Model/PreflightInvoiceRecipientResult.md)
- [PrepaidPayment](docs/Model/PrepaidPayment.md)
- [Price](docs/Model/Price.md)
- [PublicIdentifier](docs/Model/PublicIdentifier.md)
- [PurchaseInvoice](docs/Model/PurchaseInvoice.md)
- [PurchaseInvoiceAccountingDetails](docs/Model/PurchaseInvoiceAccountingDetails.md)
- [PurchaseInvoiceAllowanceCharge](docs/Model/PurchaseInvoiceAllowanceCharge.md)
- [PurchaseInvoiceAttachment](docs/Model/PurchaseInvoiceAttachment.md)
- [PurchaseInvoiceDelivery](docs/Model/PurchaseInvoiceDelivery.md)
- [PurchaseInvoiceDocumentTotals](docs/Model/PurchaseInvoiceDocumentTotals.md)
- [PurchaseInvoiceInvoiceLine](docs/Model/PurchaseInvoiceInvoiceLine.md)
- [PurchaseInvoiceInvoiceLineAllowanceCharge](docs/Model/PurchaseInvoiceInvoiceLineAllowanceCharge.md)
- [PurchaseInvoiceInvoiceLineItem](docs/Model/PurchaseInvoiceInvoiceLineItem.md)
- [PurchaseInvoiceInvoiceLinePrice](docs/Model/PurchaseInvoiceInvoiceLinePrice.md)
- [PurchaseInvoiceParty](docs/Model/PurchaseInvoiceParty.md)
- [PurchaseInvoicePaymentMeans](docs/Model/PurchaseInvoicePaymentMeans.md)
- [PurchaseInvoiceSender](docs/Model/PurchaseInvoiceSender.md)
- [PurchaseInvoiceSenderBillingContact](docs/Model/PurchaseInvoiceSenderBillingContact.md)
- [PurchaseInvoiceTax](docs/Model/PurchaseInvoiceTax.md)
- [PurchaseInvoiceTaxElement](docs/Model/PurchaseInvoiceTaxElement.md)
- [PurchaseInvoiceTaxSubtotal](docs/Model/PurchaseInvoiceTaxSubtotal.md)
- [PurchaseInvoiceUbl](docs/Model/PurchaseInvoiceUbl.md)
- [PurchaseInvoiceVat](docs/Model/PurchaseInvoiceVat.md)
- [RawDocumentData](docs/Model/RawDocumentData.md)
- [Rea](docs/Model/Rea.md)
- [ReceivableDocument](docs/Model/ReceivableDocument.md)
- [ReceivedDocument](docs/Model/ReceivedDocument.md)
- [ReceivedDocumentCreate](docs/Model/ReceivedDocumentCreate.md)
- [Receiver](docs/Model/Receiver.md)
- [Reference](docs/Model/Reference.md)
- [Routing](docs/Model/Routing.md)
- [RoutingIdentifier](docs/Model/RoutingIdentifier.md)
- [RoutingNetwork](docs/Model/RoutingNetwork.md)
- [SalesAgentParty](docs/Model/SalesAgentParty.md)
- [SelfBillingBuyerParty](docs/Model/SelfBillingBuyerParty.md)
- [SelfBillingSupplierParty](docs/Model/SelfBillingSupplierParty.md)
- [SellerSupplierParty](docs/Model/SellerSupplierParty.md)
- [SendableDocument](docs/Model/SendableDocument.md)
- [SendableDocumentPaymentReceivedNotification](docs/Model/SendableDocumentPaymentReceivedNotification.md)
- [Sender](docs/Model/Sender.md)
- [SenderParty](docs/Model/SenderParty.md)
- [Shipment](docs/Model/Shipment.md)
- [Tax](docs/Model/Tax.md)
- [TaxAuthority](docs/Model/TaxAuthority.md)
- [TaxSubtotal](docs/Model/TaxSubtotal.md)
- [Transportable](docs/Model/Transportable.md)
- [VATDetails](docs/Model/VATDetails.md)
- [WebhookInstance](docs/Model/WebhookInstance.md)

## Authorization

Authentication schemes defined for the API:
### Bearer

- **Type**: API key
- **API key parameter name**: Authorization
- **Location**: HTTP header


## Tests

To run the tests, use:

```bash
composer install
vendor/bin/phpunit
```

## Author

apisupport@storecove.nl

## About this package

This PHP package is automatically generated by the [OpenAPI Generator](https://openapi-generator.tech) project:

- API version: `2.0.1`
    - Generator version: `7.9.0`
- Build package: `org.openapitools.codegen.languages.PhpClientCodegen`
