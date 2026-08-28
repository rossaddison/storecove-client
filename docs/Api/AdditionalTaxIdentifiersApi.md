# RossAddison\StorecoveClient\AdditionalTaxIdentifiersApi

All URIs are relative to https://api.storecove.com/api/v2, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**createAdditionalTaxIdentifier()**](AdditionalTaxIdentifiersApi.md#createAdditionalTaxIdentifier) | **POST** /legal_entities/{legal_entity_id}/additional_tax_identifiers | Create a new AdditionalTaxIdentifier |
| [**deleteAdditionalTaxIdentifier()**](AdditionalTaxIdentifiersApi.md#deleteAdditionalTaxIdentifier) | **DELETE** /legal_entities/{legal_entity_id}/additional_tax_identifiers/{id} | Delete AdditionalTaxIdentifier |
| [**getAdditionalTaxIdentifier()**](AdditionalTaxIdentifiersApi.md#getAdditionalTaxIdentifier) | **GET** /legal_entities/{legal_entity_id}/additional_tax_identifiers/{id} | Get AdditionalTaxIdentifier |
| [**updateAdditionalTaxIdentifier()**](AdditionalTaxIdentifiersApi.md#updateAdditionalTaxIdentifier) | **PATCH** /legal_entities/{legal_entity_id}/additional_tax_identifiers/{id} | Update AdditionalTaxIdentifier |


## `createAdditionalTaxIdentifier()`

```php
createAdditionalTaxIdentifier($legal_entity_id, $additional_tax_identifier): \RossAddison\StorecoveClient\Model\AdditionalTaxIdentifier
```

Create a new AdditionalTaxIdentifier

Create a new AdditionalTaxIdentifier. An AdditionalTaxIdentifier is a seconday tax identifier that is used inside the EU when sending invoices to consumers. In that case, the VAT of the receiving country is used and if the sender has a local VAT identifier, that is used to identifiy the sender, instead of the sender's origin country VAT number. To use these identifiers, use the invoice.consumerTaxMode = true property.

### Example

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

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity_id** | **int**| The id of the LegalEntity for which to create the AdditionalTaxIdentifier | |
| **additional_tax_identifier** | [**\RossAddison\StorecoveClient\Model\AdditionalTaxIdentifierCreate**](../Model/AdditionalTaxIdentifierCreate.md)| AdditionalTaxIdentifier to create | |

### Return type

[**\RossAddison\StorecoveClient\Model\AdditionalTaxIdentifier**](../Model/AdditionalTaxIdentifier.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteAdditionalTaxIdentifier()`

```php
deleteAdditionalTaxIdentifier($legal_entity_id, $id)
```

Delete AdditionalTaxIdentifier

Delete an AdditionalTaxIdentifier

### Example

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
$legal_entity_id = 56; // int | The id of the LegalEntity the AdditionalTaxIdentifier belongs to
$id = 56; // int | The id of the AdditionalTaxIdentifier

try {
    $apiInstance->deleteAdditionalTaxIdentifier($legal_entity_id, $id);
} catch (Exception $e) {
    echo 'Exception when calling AdditionalTaxIdentifiersApi->deleteAdditionalTaxIdentifier: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity_id** | **int**| The id of the LegalEntity the AdditionalTaxIdentifier belongs to | |
| **id** | **int**| The id of the AdditionalTaxIdentifier | |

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

## `getAdditionalTaxIdentifier()`

```php
getAdditionalTaxIdentifier($legal_entity_id, $id): \RossAddison\StorecoveClient\Model\AdditionalTaxIdentifier
```

Get AdditionalTaxIdentifier

Get an AdditionalTaxIdentifier

### Example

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
$legal_entity_id = 56; // int | The id of the LegalEntity the AdditionalTaxIdentifier belongs to
$id = 56; // int | The id of the AdditionalTaxIdentifier

try {
    $result = $apiInstance->getAdditionalTaxIdentifier($legal_entity_id, $id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdditionalTaxIdentifiersApi->getAdditionalTaxIdentifier: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity_id** | **int**| The id of the LegalEntity the AdditionalTaxIdentifier belongs to | |
| **id** | **int**| The id of the AdditionalTaxIdentifier | |

### Return type

[**\RossAddison\StorecoveClient\Model\AdditionalTaxIdentifier**](../Model/AdditionalTaxIdentifier.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateAdditionalTaxIdentifier()`

```php
updateAdditionalTaxIdentifier($legal_entity_id, $id, $additional_tax_identifier): \RossAddison\StorecoveClient\Model\AdditionalTaxIdentifier
```

Update AdditionalTaxIdentifier

Update an AdditionalTaxIdentifier

### Example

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
$legal_entity_id = 56; // int | The id of the LegalEntity the AdditionalTaxIdentifier belongs to
$id = 56; // int | The id of the AdditionalTaxIdentifier to be updated
$additional_tax_identifier = new \RossAddison\StorecoveClient\Model\AdditionalTaxIdentifierUpdate(); // \RossAddison\StorecoveClient\Model\AdditionalTaxIdentifierUpdate | AdditionalTaxIdentifier to update

try {
    $result = $apiInstance->updateAdditionalTaxIdentifier($legal_entity_id, $id, $additional_tax_identifier);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdditionalTaxIdentifiersApi->updateAdditionalTaxIdentifier: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity_id** | **int**| The id of the LegalEntity the AdditionalTaxIdentifier belongs to | |
| **id** | **int**| The id of the AdditionalTaxIdentifier to be updated | |
| **additional_tax_identifier** | [**\RossAddison\StorecoveClient\Model\AdditionalTaxIdentifierUpdate**](../Model/AdditionalTaxIdentifierUpdate.md)| AdditionalTaxIdentifier to update | |

### Return type

[**\RossAddison\StorecoveClient\Model\AdditionalTaxIdentifier**](../Model/AdditionalTaxIdentifier.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
