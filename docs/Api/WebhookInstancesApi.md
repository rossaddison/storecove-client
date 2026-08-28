# RossAddison\StorecoveClient\WebhookInstancesApi

All URIs are relative to https://api.storecove.com/api/v2, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**deleteWebhookInstance()**](WebhookInstancesApi.md#deleteWebhookInstance) | **DELETE** /webhook_instances/{guid} | DELETE a WebhookInstance |
| [**getWebhookInstances()**](WebhookInstancesApi.md#getWebhookInstances) | **GET** /webhook_instances/ | GET a WebhookInstance |


## `deleteWebhookInstance()`

```php
deleteWebhookInstance($guid)
```

DELETE a WebhookInstance

DELETE a specific WebhookInstance

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\WebhookInstancesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$guid = 'guid_example'; // string | WebhookInstance guid

try {
    $apiInstance->deleteWebhookInstance($guid);
} catch (Exception $e) {
    echo 'Exception when calling WebhookInstancesApi->deleteWebhookInstance: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **guid** | **string**| WebhookInstance guid | |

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

## `getWebhookInstances()`

```php
getWebhookInstances(): \RossAddison\StorecoveClient\Model\WebhookInstance
```

GET a WebhookInstance

GET a WebhookInstance from the queue. After processing it successfully, DELETE it and GET the next one. When a 204 is received, the queue is empty and the polling process can sleep for a while.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\WebhookInstancesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getWebhookInstances();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WebhookInstancesApi->getWebhookInstances: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\RossAddison\StorecoveClient\Model\WebhookInstance**](../Model/WebhookInstance.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
