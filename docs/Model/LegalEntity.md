# # LegalEntity

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | The Storecove assigned id for the LegalEntity. | [optional]
**party_name** | **string** | The name of the company. | [optional]
**line1** | **string** | The first address line. | [optional]
**line2** | **string** | The second address line, if applicable | [optional]
**city** | **string** | The city. | [optional]
**zip** | **string** | The zipcode. | [optional]
**county** | **string** | County, if applicable | [optional]
**country** | [**\RossAddison\StorecoveClient\Model\Country**](Country.md) |  | [optional]
**registration_authority_name** | **string** | The name of the authority that issued the legal registration identifier. Used for UAE PINT-AE BTAE-11. See &lt;&lt;country_ae&gt;&gt;. | [optional]
**passport_issuing_country** | **string** | The ISO 3166-1 alpha-2 country code, or Peppol extension 1A, for the authority that issued the passport. Used for UAE PINT-AE BTAE-19. See &lt;&lt;country_ae&gt;&gt;. | [optional]
**tenant_id** | **string** | The id of the tenant, to be used in case of multi-tenant solutions. This property will included in webhook events. | [optional]
**public** | **bool** | Whether or not this LegalEntity is public. Public means it will be listed in the PEPPOL directory at https://directory.peppol.eu/ which is normally what you want. If you have a good reason to not want the LegalEntity listed, provide false. This property is ignored when for country SG, where it is always true. | [optional] [default to true]
**advertisements** | **string[]** | A list of document groups to advertise. ++++ &lt;ul&gt;    &lt;li&gt;        &lt;strong&gt;invoice&lt;/strong&gt;&lt;br/&gt;        Gives Invoice and where applicable CreditNote under the Billing process.&lt;br/&gt;    &lt;/li&gt;    &lt;li&gt;        &lt;strong&gt;invoice_response&lt;/strong&gt;&lt;br/&gt;        Gives InvoiceResponse under the Invoice Response process.&lt;br/&gt;    &lt;/li&gt;    &lt;li&gt;        &lt;strong&gt;selfbilling&lt;/strong&gt;&lt;br/&gt;        Gives Invoice and where applicable CreditNote under the Selfbilling process.&lt;br/&gt;    &lt;/li&gt;    &lt;li&gt;        &lt;strong&gt;order&lt;/strong&gt;&lt;br/&gt;        Gives Order under the Order Only process.&lt;br/&gt;    &lt;/li&gt;    &lt;li&gt;        &lt;strong&gt;ordering&lt;/strong&gt;&lt;br/&gt;        Gives Order and OrderResponse under the Ordering process.&lt;br/&gt;    &lt;/li&gt;    &lt;li&gt;        &lt;strong&gt;advanced_ordering&lt;/strong&gt;&lt;br/&gt;        Gives Order, AdvancedOrderResponse, OrderChange and OrderCancellation under the Advanced Ordering process.&lt;br/&gt;    &lt;/li&gt;    &lt;li&gt;        &lt;strong&gt;despatch_advice&lt;/strong&gt;&lt;br/&gt;        Gives DespatchAdvice under the Despatch Advice process.&lt;br/&gt;    &lt;/li&gt;    &lt;li&gt;        &lt;strong&gt;advanced_ordering_sg_order_balance&lt;/strong&gt;&lt;br/&gt;        Gives OrderBalance under the Advanced Ordering SG Order Balance process.&lt;br/&gt;    &lt;/li&gt;    &lt;li&gt;        &lt;strong&gt;remittance_advice&lt;/strong&gt;&lt;br/&gt;        Gives RemittanceAdvice (DBNAlliance only).&lt;br/&gt;    &lt;/li&gt;    &lt;li&gt;        &lt;strong&gt;pidx_invoicing_ordering&lt;/strong&gt;&lt;br/&gt;        Gives PIDX Invoice, InvoiceResponse, OrderChange, OrderCreate and OrderResponse (DBNAlliance only).&lt;br/&gt;    &lt;/li&gt;&lt;/ul&gt; ++++ | [optional]
**third_party_username** | **string** | The username to use to authenticate to a system through which to send the document, or to obtain tax authority approval to send it. This field is currently relevant only for India and mandatory when creating an IN LegalEntity. | [optional]
**third_party_password** | **string** | The password to use to authenticate to a system through which to send the document, or to obtain tax authority approval to send it. This field is currently relevant only for India and mandatory when creating an IN LegalEntity. | [optional]
**rea** | [**\RossAddison\StorecoveClient\Model\Rea**](Rea.md) |  | [optional]
**smart_inbox** | **string** | DEPRECATED. Use the &lt;&lt;_openapi_receiveddocuments_resource&gt;&gt; endpoint. The email address of the Smart Inbox for this LegalEntity. | [optional]
**acts_as_sender** | **bool** | Whether or not this LegalEntity can act as a sender of documents. | [optional] [default to true]
**acts_as_receiver** | **bool** | Whether or not this LegalEntity can act as a receiver of documents. If not, no identifiers will be provioned on any exchange network. | [optional] [default to true]
**tax_registered** | **bool** | Whether or not this LegalEntity is tax registered. This influences the validation of the data presented when sending documents. | [optional] [default to true]
**override_own_credentials** | **bool** | If true, Storecove will use default credentials/signing artifacts even if specific ones are configured for this LegalEntity. Defaults to false. | [optional] [default to false]
**classification_code** | **string** | The classification code for this LegalEntity. For Malaysia, this is the MSIC code. It is mandatory for MY legal entities. | [optional]
**peppol_identifiers** | [**\RossAddison\StorecoveClient\Model\PeppolIdentifier[]**](PeppolIdentifier.md) |  | [optional]
**additional_tax_identifiers** | [**\RossAddison\StorecoveClient\Model\AdditionalTaxIdentifier[]**](AdditionalTaxIdentifier.md) |  | [optional]
**api_keys** | **string[]** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
