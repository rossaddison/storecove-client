# RossAddison\StorecoveClient\DiscoveryApi

All URIs are relative to https://api.storecove.com/api/v2, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**discoveryExists()**](DiscoveryApi.md#discoveryExists) | **POST** /discovery/exists | Discover Network Participant Existence |
| [**discoveryIdentifiers()**](DiscoveryApi.md#discoveryIdentifiers) | **GET** /discovery/identifiers | Discover Country Identifiers ** EXPERIMENTAL |
| [**discoveryReceives()**](DiscoveryApi.md#discoveryReceives) | **POST** /discovery/receives | Discover Network Participant Capabilites |


## `discoveryExists()`

```php
discoveryExists($discoverable_participant): \RossAddison\StorecoveClient\Model\DiscoveredParticipant
```

Discover Network Participant Existence

Discover if a network participant exists.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\DiscoveryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$discoverable_participant = new \RossAddison\StorecoveClient\Model\DiscoverableParticipant(); // \RossAddison\StorecoveClient\Model\DiscoverableParticipant | The participant to check

try {
    $result = $apiInstance->discoveryExists($discoverable_participant);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DiscoveryApi->discoveryExists: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **discoverable_participant** | [**\RossAddison\StorecoveClient\Model\DiscoverableParticipant**](../Model/DiscoverableParticipant.md)| The participant to check | |

### Return type

[**\RossAddison\StorecoveClient\Model\DiscoveredParticipant**](../Model/DiscoveredParticipant.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `discoveryIdentifiers()`

```php
discoveryIdentifiers(): \RossAddison\StorecoveClient\Model\CountrySpecifications
```

Discover Country Identifiers ** EXPERIMENTAL

Discover the identifiers used in each country, for routing, for legal identification as well as for tax identification purposes. We are currently testing this endpoint with selected Customers. If you would like to participate, please contact us.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\DiscoveryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->discoveryIdentifiers();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DiscoveryApi->discoveryIdentifiers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\RossAddison\StorecoveClient\Model\CountrySpecifications**](../Model/CountrySpecifications.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `discoveryReceives()`

```php
discoveryReceives($discoverable_participant): \RossAddison\StorecoveClient\Model\DiscoveredParticipant
```

Discover Network Participant Capabilites

Discover a network participant and their capabilities.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\DiscoveryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$discoverable_participant = new \RossAddison\StorecoveClient\Model\DiscoverableParticipant(); // \RossAddison\StorecoveClient\Model\DiscoverableParticipant | The participant to check

try {
    $result = $apiInstance->discoveryReceives($discoverable_participant);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DiscoveryApi->discoveryReceives: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **discoverable_participant** | [**\RossAddison\StorecoveClient\Model\DiscoverableParticipant**](../Model/DiscoverableParticipant.md)| The participant to check | |

### Return type

[**\RossAddison\StorecoveClient\Model\DiscoveredParticipant**](../Model/DiscoveredParticipant.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
