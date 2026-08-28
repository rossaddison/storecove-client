# RossAddison\StorecoveClient\AdministrationsApi

All URIs are relative to https://api.storecove.com/api/v2, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**createAdministration()**](AdministrationsApi.md#createAdministration) | **POST** /legal_entities/{legal_entity_id}/administrations | DEPRECATED. Create a new Administration |
| [**deleteAdministration()**](AdministrationsApi.md#deleteAdministration) | **DELETE** /legal_entities/{legal_entity_id}/administrations/{id} | DEPRECATED. Delete Administration |
| [**getAdministration()**](AdministrationsApi.md#getAdministration) | **GET** /legal_entities/{legal_entity_id}/administrations/{id} | DEPRECATED. Get Administration |
| [**updateAdministration()**](AdministrationsApi.md#updateAdministration) | **PATCH** /legal_entities/{legal_entity_id}/administrations/{id} | DEPRECATED. Update Administration |


## `createAdministration()`

```php
createAdministration($legal_entity_id, $administration): \RossAddison\StorecoveClient\Model\Administration
```

DEPRECATED. Create a new Administration

DEPRECATED. Create a new Administration. An Administration is an email destination for purchase invoices.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\AdministrationsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$legal_entity_id = 56; // int | The id of the LegalEntity for which to create the Administration
$administration = new \RossAddison\StorecoveClient\Model\AdministrationCreate(); // \RossAddison\StorecoveClient\Model\AdministrationCreate | Administration to create

try {
    $result = $apiInstance->createAdministration($legal_entity_id, $administration);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdministrationsApi->createAdministration: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity_id** | **int**| The id of the LegalEntity for which to create the Administration | |
| **administration** | [**\RossAddison\StorecoveClient\Model\AdministrationCreate**](../Model/AdministrationCreate.md)| Administration to create | |

### Return type

[**\RossAddison\StorecoveClient\Model\Administration**](../Model/Administration.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteAdministration()`

```php
deleteAdministration($legal_entity_id, $id)
```

DEPRECATED. Delete Administration

DEPRECATED. Delete an Administration

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\AdministrationsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$legal_entity_id = 56; // int | The id of the LegalEntity the Administration belongs to
$id = 56; // int | The id of the Administration

try {
    $apiInstance->deleteAdministration($legal_entity_id, $id);
} catch (Exception $e) {
    echo 'Exception when calling AdministrationsApi->deleteAdministration: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity_id** | **int**| The id of the LegalEntity the Administration belongs to | |
| **id** | **int**| The id of the Administration | |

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

## `getAdministration()`

```php
getAdministration($legal_entity_id, $id): \RossAddison\StorecoveClient\Model\Administration
```

DEPRECATED. Get Administration

DEPRECATED. Get an Administration

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\AdministrationsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$legal_entity_id = 56; // int | The id of the LegalEntity the Administration belongs to
$id = 56; // int | The id of the Administration

try {
    $result = $apiInstance->getAdministration($legal_entity_id, $id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdministrationsApi->getAdministration: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity_id** | **int**| The id of the LegalEntity the Administration belongs to | |
| **id** | **int**| The id of the Administration | |

### Return type

[**\RossAddison\StorecoveClient\Model\Administration**](../Model/Administration.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateAdministration()`

```php
updateAdministration($legal_entity_id, $id, $administration): \RossAddison\StorecoveClient\Model\Administration
```

DEPRECATED. Update Administration

DEPRECATED. Update an Administration

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\AdministrationsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$legal_entity_id = 56; // int | The id of the LegalEntity the Administration belongs to
$id = 56; // int | The id of the Administration to be updated
$administration = new \RossAddison\StorecoveClient\Model\AdministrationUpdate(); // \RossAddison\StorecoveClient\Model\AdministrationUpdate | Administration to update

try {
    $result = $apiInstance->updateAdministration($legal_entity_id, $id, $administration);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdministrationsApi->updateAdministration: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity_id** | **int**| The id of the LegalEntity the Administration belongs to | |
| **id** | **int**| The id of the Administration to be updated | |
| **administration** | [**\RossAddison\StorecoveClient\Model\AdministrationUpdate**](../Model/AdministrationUpdate.md)| Administration to update | |

### Return type

[**\RossAddison\StorecoveClient\Model\Administration**](../Model/Administration.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
