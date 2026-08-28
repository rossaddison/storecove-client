# RossAddison\StorecoveClient\C5ActivationApi

All URIs are relative to https://api.storecove.com/api/v2, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**activateC5Redirect()**](C5ActivationApi.md#activateC5Redirect) | **POST** /api/v2/legal_entities/{legal_entity_id}/c5/iras/redirect/activate | Request a new C5 Redirect Activation |
| [**apiV2LegalEntitiesLegalEntityIdC5IrasEmailCancelPut()**](C5ActivationApi.md#apiV2LegalEntitiesLegalEntityIdC5IrasEmailCancelPut) | **PUT** /api/v2/legal_entities/{legal_entity_id}/c5/iras/email/cancel | Cancel a C5 email activation or deactivation |
| [**apiV2LegalEntitiesLegalEntityIdC5IrasRedirectCancelPut()**](C5ActivationApi.md#apiV2LegalEntitiesLegalEntityIdC5IrasRedirectCancelPut) | **PUT** /api/v2/legal_entities/{legal_entity_id}/c5/iras/redirect/cancel | Cancel a C5 redirect activation or deactivation |
| [**createC5Activation()**](C5ActivationApi.md#createC5Activation) | **POST** /api/v2/legal_entities/{legal_entity_id}/c5_activation/activate | DEPRECATED. Request a new C5 Activation |
| [**createC5Deactivation()**](C5ActivationApi.md#createC5Deactivation) | **POST** /api/v2/legal_entities/{legal_entity_id}/c5_deactivation/deactivate | DEPRECATED. Request a new C5 Deactivation |
| [**createC5Email()**](C5ActivationApi.md#createC5Email) | **POST** /api/v2/legal_entities/{legal_entity_id}/c5/iras/email/activate | Request a new C5 Email Activation |
| [**deactivateC5Email()**](C5ActivationApi.md#deactivateC5Email) | **POST** /api/v2/legal_entities/{legal_entity_id}/c5/iras/email/deactivate | Request a new C5 Email Deactivation |
| [**deactivateC5Redirect()**](C5ActivationApi.md#deactivateC5Redirect) | **POST** /api/v2/legal_entities/{legal_entity_id}/c5/iras/redirect/deactivate | Request a new C5 Redirect Deactivation |


## `activateC5Redirect()`

```php
activateC5Redirect($legal_entity_id, $c5_redirect_request): \RossAddison\StorecoveClient\Model\C5RedirectResponse
```

Request a new C5 Redirect Activation

Request a new C5 Redirect Activation. Currently only used for SG:UEN identifiers towards SG IRAS.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\C5ActivationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$legal_entity_id = 56; // int | The id of the LegalEntity for which to create the C5RedirectRequest
$c5_redirect_request = new \RossAddison\StorecoveClient\Model\C5RedirectRequest(); // \RossAddison\StorecoveClient\Model\C5RedirectRequest | The C5RedirectRequest to initiate

try {
    $result = $apiInstance->activateC5Redirect($legal_entity_id, $c5_redirect_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling C5ActivationApi->activateC5Redirect: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity_id** | **int**| The id of the LegalEntity for which to create the C5RedirectRequest | |
| **c5_redirect_request** | [**\RossAddison\StorecoveClient\Model\C5RedirectRequest**](../Model/C5RedirectRequest.md)| The C5RedirectRequest to initiate | |

### Return type

[**\RossAddison\StorecoveClient\Model\C5RedirectResponse**](../Model/C5RedirectResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `apiV2LegalEntitiesLegalEntityIdC5IrasEmailCancelPut()`

```php
apiV2LegalEntitiesLegalEntityIdC5IrasEmailCancelPut($legal_entity_id, $c5_email_cancellation_request)
```

Cancel a C5 email activation or deactivation

Cancel an initiated C5 email activation or deactivation

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\C5ActivationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$legal_entity_id = 'legal_entity_id_example'; // string | Legal entity ID
$c5_email_cancellation_request = new \RossAddison\StorecoveClient\Model\C5EmailCancellationRequest(); // \RossAddison\StorecoveClient\Model\C5EmailCancellationRequest | The C5EmailCancellationRequest to cancel

try {
    $apiInstance->apiV2LegalEntitiesLegalEntityIdC5IrasEmailCancelPut($legal_entity_id, $c5_email_cancellation_request);
} catch (Exception $e) {
    echo 'Exception when calling C5ActivationApi->apiV2LegalEntitiesLegalEntityIdC5IrasEmailCancelPut: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity_id** | **string**| Legal entity ID | |
| **c5_email_cancellation_request** | [**\RossAddison\StorecoveClient\Model\C5EmailCancellationRequest**](../Model/C5EmailCancellationRequest.md)| The C5EmailCancellationRequest to cancel | |

### Return type

void (empty response body)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `apiV2LegalEntitiesLegalEntityIdC5IrasRedirectCancelPut()`

```php
apiV2LegalEntitiesLegalEntityIdC5IrasRedirectCancelPut($legal_entity_id, $c5_redirect_cancellation_request)
```

Cancel a C5 redirect activation or deactivation

Cancel an initiated C5 redirect activation or deactivation

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\C5ActivationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$legal_entity_id = 'legal_entity_id_example'; // string | Legal entity ID
$c5_redirect_cancellation_request = new \RossAddison\StorecoveClient\Model\C5RedirectCancellationRequest(); // \RossAddison\StorecoveClient\Model\C5RedirectCancellationRequest | The C5RedirectCancellationRequest to cancel

try {
    $apiInstance->apiV2LegalEntitiesLegalEntityIdC5IrasRedirectCancelPut($legal_entity_id, $c5_redirect_cancellation_request);
} catch (Exception $e) {
    echo 'Exception when calling C5ActivationApi->apiV2LegalEntitiesLegalEntityIdC5IrasRedirectCancelPut: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity_id** | **string**| Legal entity ID | |
| **c5_redirect_cancellation_request** | [**\RossAddison\StorecoveClient\Model\C5RedirectCancellationRequest**](../Model/C5RedirectCancellationRequest.md)| The C5RedirectCancellationRequest to cancel | |

### Return type

void (empty response body)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createC5Activation()`

```php
createC5Activation($legal_entity_id, $c5_activation_request): \RossAddison\StorecoveClient\Model\C5ActivationResponse
```

DEPRECATED. Request a new C5 Activation

DEPRECATED. Request a new C5 Activation. Currently only used for SG:UEN identifiers towards SG IRAS.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\C5ActivationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$legal_entity_id = 56; // int | The id of the LegalEntity for which to create the C5ActivationRequest
$c5_activation_request = new \RossAddison\StorecoveClient\Model\C5ActivationRequest(); // \RossAddison\StorecoveClient\Model\C5ActivationRequest | The C5ActivationRequest to initiate

try {
    $result = $apiInstance->createC5Activation($legal_entity_id, $c5_activation_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling C5ActivationApi->createC5Activation: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity_id** | **int**| The id of the LegalEntity for which to create the C5ActivationRequest | |
| **c5_activation_request** | [**\RossAddison\StorecoveClient\Model\C5ActivationRequest**](../Model/C5ActivationRequest.md)| The C5ActivationRequest to initiate | |

### Return type

[**\RossAddison\StorecoveClient\Model\C5ActivationResponse**](../Model/C5ActivationResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createC5Deactivation()`

```php
createC5Deactivation($legal_entity_id, $c5_deactivation_request): \RossAddison\StorecoveClient\Model\C5DeactivationResponse
```

DEPRECATED. Request a new C5 Deactivation

DEPRECATED. Request a new C5 Deactivation. Currently only used for SG:UEN identifiers towards SG IRAS.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\C5ActivationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$legal_entity_id = 56; // int | The id of the LegalEntity for which to create the C5DeactivationRequest
$c5_deactivation_request = new \RossAddison\StorecoveClient\Model\C5DeactivationRequest(); // \RossAddison\StorecoveClient\Model\C5DeactivationRequest | The C5DeactivationRequest to initiate

try {
    $result = $apiInstance->createC5Deactivation($legal_entity_id, $c5_deactivation_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling C5ActivationApi->createC5Deactivation: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity_id** | **int**| The id of the LegalEntity for which to create the C5DeactivationRequest | |
| **c5_deactivation_request** | [**\RossAddison\StorecoveClient\Model\C5DeactivationRequest**](../Model/C5DeactivationRequest.md)| The C5DeactivationRequest to initiate | |

### Return type

[**\RossAddison\StorecoveClient\Model\C5DeactivationResponse**](../Model/C5DeactivationResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createC5Email()`

```php
createC5Email($legal_entity_id, $c5_email_request)
```

Request a new C5 Email Activation

Request a new C5 Email Activation. Currently only used for SG:UEN identifiers towards SG IRAS.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\C5ActivationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$legal_entity_id = 56; // int | The id of the LegalEntity for which to create the C5EmailRequest
$c5_email_request = new \RossAddison\StorecoveClient\Model\C5EmailRequest(); // \RossAddison\StorecoveClient\Model\C5EmailRequest | The C5EmailRequest to initiate

try {
    $apiInstance->createC5Email($legal_entity_id, $c5_email_request);
} catch (Exception $e) {
    echo 'Exception when calling C5ActivationApi->createC5Email: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity_id** | **int**| The id of the LegalEntity for which to create the C5EmailRequest | |
| **c5_email_request** | [**\RossAddison\StorecoveClient\Model\C5EmailRequest**](../Model/C5EmailRequest.md)| The C5EmailRequest to initiate | |

### Return type

void (empty response body)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deactivateC5Email()`

```php
deactivateC5Email($legal_entity_id, $c5_email_request)
```

Request a new C5 Email Deactivation

Request a new C5 Email Deactivation. Currently only used for SG:UEN identifiers towards SG IRAS.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\C5ActivationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$legal_entity_id = 56; // int | The id of the LegalEntity for which to create the C5EmailRequest
$c5_email_request = new \RossAddison\StorecoveClient\Model\C5EmailRequest(); // \RossAddison\StorecoveClient\Model\C5EmailRequest | The C5EmailRequest to initiate

try {
    $apiInstance->deactivateC5Email($legal_entity_id, $c5_email_request);
} catch (Exception $e) {
    echo 'Exception when calling C5ActivationApi->deactivateC5Email: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity_id** | **int**| The id of the LegalEntity for which to create the C5EmailRequest | |
| **c5_email_request** | [**\RossAddison\StorecoveClient\Model\C5EmailRequest**](../Model/C5EmailRequest.md)| The C5EmailRequest to initiate | |

### Return type

void (empty response body)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deactivateC5Redirect()`

```php
deactivateC5Redirect($legal_entity_id, $c5_redirect_request): \RossAddison\StorecoveClient\Model\C5RedirectResponse
```

Request a new C5 Redirect Deactivation

Request a new C5 Redirect Deactivation. Currently only used for SG:UEN identifiers towards SG IRAS.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\C5ActivationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$legal_entity_id = 56; // int | The id of the LegalEntity for which to create the C5RedirectRequest
$c5_redirect_request = new \RossAddison\StorecoveClient\Model\C5RedirectRequest(); // \RossAddison\StorecoveClient\Model\C5RedirectRequest | The C5RedirectRequest to initiate

try {
    $result = $apiInstance->deactivateC5Redirect($legal_entity_id, $c5_redirect_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling C5ActivationApi->deactivateC5Redirect: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity_id** | **int**| The id of the LegalEntity for which to create the C5RedirectRequest | |
| **c5_redirect_request** | [**\RossAddison\StorecoveClient\Model\C5RedirectRequest**](../Model/C5RedirectRequest.md)| The C5RedirectRequest to initiate | |

### Return type

[**\RossAddison\StorecoveClient\Model\C5RedirectResponse**](../Model/C5RedirectResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
