# RossAddison\StorecoveClient\PeppolIdentifiersApi

All URIs are relative to https://api.storecove.com/api/v2, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**createPeppolIdentifier()**](PeppolIdentifiersApi.md#createPeppolIdentifier) | **POST** /legal_entities/{legal_entity_id}/peppol_identifiers | Create a new PeppolIdentifier |
| [**deletePeppolIdentifier()**](PeppolIdentifiersApi.md#deletePeppolIdentifier) | **DELETE** /legal_entities/{legal_entity_id}/peppol_identifiers/{superscheme}/{scheme}/{identifier} | Delete PeppolIdentifier |
| [**updatePeppolIdentifier()**](PeppolIdentifiersApi.md#updatePeppolIdentifier) | **PATCH** /legal_entities/{legal_entity_id}/peppol_identifiers/{superscheme}/{scheme}/{identifier} | Update a PeppolIdentifier |


## `createPeppolIdentifier()`

```php
createPeppolIdentifier($legal_entity_id, $peppol_identifier): \RossAddison\StorecoveClient\Model\PeppolIdentifier
```

Create a new PeppolIdentifier

Create a brand new PeppolIdentifier. For <<_singapore_corppass_description>>, special rules apply. When the request includes a `dgfip` network, Annuaire provisioning runs synchronously and before the Peppol advertisement: a PPF rejection (line already held by another PDP, INSEE errors) is returned as HTTP 422 and the whole create is rolled back (no PeppolIdentifier is created). Fix the payload and retry the create.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\PeppolIdentifiersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$legal_entity_id = 56; // int | The id of the LegalEntity for which to create the PeppolIdentifier
$peppol_identifier = new \RossAddison\StorecoveClient\Model\PeppolIdentifierCreate(); // \RossAddison\StorecoveClient\Model\PeppolIdentifierCreate | PeppolIdentifier to create

try {
    $result = $apiInstance->createPeppolIdentifier($legal_entity_id, $peppol_identifier);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PeppolIdentifiersApi->createPeppolIdentifier: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity_id** | **int**| The id of the LegalEntity for which to create the PeppolIdentifier | |
| **peppol_identifier** | [**\RossAddison\StorecoveClient\Model\PeppolIdentifierCreate**](../Model/PeppolIdentifierCreate.md)| PeppolIdentifier to create | |

### Return type

[**\RossAddison\StorecoveClient\Model\PeppolIdentifier**](../Model/PeppolIdentifier.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deletePeppolIdentifier()`

```php
deletePeppolIdentifier($legal_entity_id, $superscheme, $scheme, $identifier)
```

Delete PeppolIdentifier

Delete a PeppolIdentifier.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\PeppolIdentifiersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$legal_entity_id = 56; // int | The id of the LegalEntity this PeppolIdentifier belongs to
$superscheme = 'superscheme_example'; // string | The superscheme of the identifier. Should always be \"iso6523-actorid-upis\".
$scheme = 'scheme_example'; // string | PEPPOL identifier scheme id, e.g. \"DE:VAT\". For a full list see <<_receiver_identifiers_list>>.
$identifier = 'identifier_example'; // string | PEPPOL identifier

try {
    $apiInstance->deletePeppolIdentifier($legal_entity_id, $superscheme, $scheme, $identifier);
} catch (Exception $e) {
    echo 'Exception when calling PeppolIdentifiersApi->deletePeppolIdentifier: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity_id** | **int**| The id of the LegalEntity this PeppolIdentifier belongs to | |
| **superscheme** | **string**| The superscheme of the identifier. Should always be \&quot;iso6523-actorid-upis\&quot;. | |
| **scheme** | **string**| PEPPOL identifier scheme id, e.g. \&quot;DE:VAT\&quot;. For a full list see &lt;&lt;_receiver_identifiers_list&gt;&gt;. | |
| **identifier** | **string**| PEPPOL identifier | |

### Return type

void (empty response body)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updatePeppolIdentifier()`

```php
updatePeppolIdentifier($legal_entity_id, $superscheme, $scheme, $identifier, $annuaire_update): \RossAddison\StorecoveClient\Model\PeppolIdentifier
```

Update a PeppolIdentifier

Updates the DGFiP annuaire data of an existing PeppolIdentifier on the dgfip network. Only mutable annuaire fields are accepted: routing code label and address (when the identifier carries a routing code). The addressing mesh (SIREN/SIRET/suffix/routing encoded in the identifier path) is immutable — to change it, delete this PeppolIdentifier and create a new one. Pass the fields to update in the request body `annuaire` object.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\PeppolIdentifiersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$legal_entity_id = 56; // int | The id of the LegalEntity this PeppolIdentifier belongs to
$superscheme = 'superscheme_example'; // string | The superscheme of the identifier. Should always be \"iso6523-actorid-upis\".
$scheme = 'scheme_example'; // string | PEPPOL identifier scheme id, e.g. \"FR:CTC\". For a full list see <<_receiver_identifiers_list>>.
$identifier = 'identifier_example'; // string | PEPPOL identifier
$annuaire_update = new \RossAddison\StorecoveClient\Model\PeppolIdentifierAnnuaireUpdate(); // \RossAddison\StorecoveClient\Model\PeppolIdentifierAnnuaireUpdate | The annuaire data to update

try {
    $result = $apiInstance->updatePeppolIdentifier($legal_entity_id, $superscheme, $scheme, $identifier, $annuaire_update);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PeppolIdentifiersApi->updatePeppolIdentifier: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity_id** | **int**| The id of the LegalEntity this PeppolIdentifier belongs to | |
| **superscheme** | **string**| The superscheme of the identifier. Should always be \&quot;iso6523-actorid-upis\&quot;. | |
| **scheme** | **string**| PEPPOL identifier scheme id, e.g. \&quot;FR:CTC\&quot;. For a full list see &lt;&lt;_receiver_identifiers_list&gt;&gt;. | |
| **identifier** | **string**| PEPPOL identifier | |
| **annuaire_update** | [**\RossAddison\StorecoveClient\Model\PeppolIdentifierAnnuaireUpdate**](../Model/PeppolIdentifierAnnuaireUpdate.md)| The annuaire data to update | |

### Return type

[**\RossAddison\StorecoveClient\Model\PeppolIdentifier**](../Model/PeppolIdentifier.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
