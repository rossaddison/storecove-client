# RossAddison\StorecoveClient\LegalEntitiesApi

All URIs are relative to https://api.storecove.com/api/v2, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**createLegalEntity()**](LegalEntitiesApi.md#createLegalEntity) | **POST** /legal_entities | Create a new LegalEntity |
| [**deleteLegalEntity()**](LegalEntitiesApi.md#deleteLegalEntity) | **DELETE** /legal_entities/{id} | Delete LegalEntity |
| [**getLegalEntity()**](LegalEntitiesApi.md#getLegalEntity) | **GET** /legal_entities/{id} | Get LegalEntity |
| [**updateLegalEntity()**](LegalEntitiesApi.md#updateLegalEntity) | **PATCH** /legal_entities/{id} | Update LegalEntity |


## `createLegalEntity()`

```php
createLegalEntity($legal_entity): \RossAddison\StorecoveClient\Model\LegalEntity
```

Create a new LegalEntity

Create a new LegalEntity.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\LegalEntitiesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$legal_entity = new \RossAddison\StorecoveClient\Model\LegalEntityCreate(); // \RossAddison\StorecoveClient\Model\LegalEntityCreate | LegalEntity to create

try {
    $result = $apiInstance->createLegalEntity($legal_entity);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling LegalEntitiesApi->createLegalEntity: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity** | [**\RossAddison\StorecoveClient\Model\LegalEntityCreate**](../Model/LegalEntityCreate.md)| LegalEntity to create | |

### Return type

[**\RossAddison\StorecoveClient\Model\LegalEntity**](../Model/LegalEntity.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteLegalEntity()`

```php
deleteLegalEntity($id)
```

Delete LegalEntity

Delete a specific LegalEntity.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\LegalEntitiesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int | legal_entity id

try {
    $apiInstance->deleteLegalEntity($id);
} catch (Exception $e) {
    echo 'Exception when calling LegalEntitiesApi->deleteLegalEntity: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| legal_entity id | |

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

## `getLegalEntity()`

```php
getLegalEntity($id): \RossAddison\StorecoveClient\Model\LegalEntity
```

Get LegalEntity

Get a specific LegalEntity.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\LegalEntitiesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int | legal_entity id

try {
    $result = $apiInstance->getLegalEntity($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling LegalEntitiesApi->getLegalEntity: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| legal_entity id | |

### Return type

[**\RossAddison\StorecoveClient\Model\LegalEntity**](../Model/LegalEntity.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateLegalEntity()`

```php
updateLegalEntity($id, $legal_entity): \RossAddison\StorecoveClient\Model\LegalEntity
```

Update LegalEntity

Update a specific LegalEntity.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\LegalEntitiesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int | legal_entity id
$legal_entity = new \RossAddison\StorecoveClient\Model\LegalEntityUpdate(); // \RossAddison\StorecoveClient\Model\LegalEntityUpdate | LegalEntity updates

try {
    $result = $apiInstance->updateLegalEntity($id, $legal_entity);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling LegalEntitiesApi->updateLegalEntity: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| legal_entity id | |
| **legal_entity** | [**\RossAddison\StorecoveClient\Model\LegalEntityUpdate**](../Model/LegalEntityUpdate.md)| LegalEntity updates | |

### Return type

[**\RossAddison\StorecoveClient\Model\LegalEntity**](../Model/LegalEntity.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
