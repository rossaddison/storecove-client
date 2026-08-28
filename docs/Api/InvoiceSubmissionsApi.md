# RossAddison\StorecoveClient\InvoiceSubmissionsApi

All URIs are relative to https://api.storecove.com/api/v2, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**createInvoiceSubmission()**](InvoiceSubmissionsApi.md#createInvoiceSubmission) | **POST** /invoice_submissions | DEPRECATED. Submit a new invoice |
| [**preflightInvoiceRecipient()**](InvoiceSubmissionsApi.md#preflightInvoiceRecipient) | **POST** /invoice_submissions/preflight | DEPRECATED. Preflight an invoice recipient |
| [**showInvoiceSubmissionEvidence()**](InvoiceSubmissionsApi.md#showInvoiceSubmissionEvidence) | **GET** /invoice_submissions/{guid}/evidence | DEPRECATED. Get InvoiceSubmission Evidence |


## `createInvoiceSubmission()`

```php
createInvoiceSubmission($invoice_submission): \RossAddison\StorecoveClient\Model\InvoiceSubmissionResult
```

DEPRECATED. Submit a new invoice

DEPRECATED. Use the new /document_submissions endpoint. Submit an invoice for delivery.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\InvoiceSubmissionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$invoice_submission = new \RossAddison\StorecoveClient\Model\InvoiceSubmission(); // \RossAddison\StorecoveClient\Model\InvoiceSubmission | Invoice to submit

try {
    $result = $apiInstance->createInvoiceSubmission($invoice_submission);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InvoiceSubmissionsApi->createInvoiceSubmission: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **invoice_submission** | [**\RossAddison\StorecoveClient\Model\InvoiceSubmission**](../Model/InvoiceSubmission.md)| Invoice to submit | |

### Return type

[**\RossAddison\StorecoveClient\Model\InvoiceSubmissionResult**](../Model/InvoiceSubmissionResult.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `preflightInvoiceRecipient()`

```php
preflightInvoiceRecipient($invoice_recipient_preflight): \RossAddison\StorecoveClient\Model\PreflightInvoiceRecipientResult
```

DEPRECATED. Preflight an invoice recipient

Deprecated. Use the new /discovery endpoint. Check whether Storecove can deliver an invoice for a list of ids.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\InvoiceSubmissionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$invoice_recipient_preflight = new \RossAddison\StorecoveClient\Model\InvoiceRecipientPreflight(); // \RossAddison\StorecoveClient\Model\InvoiceRecipientPreflight | The invoice recipient to preflight

try {
    $result = $apiInstance->preflightInvoiceRecipient($invoice_recipient_preflight);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InvoiceSubmissionsApi->preflightInvoiceRecipient: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **invoice_recipient_preflight** | [**\RossAddison\StorecoveClient\Model\InvoiceRecipientPreflight**](../Model/InvoiceRecipientPreflight.md)| The invoice recipient to preflight | |

### Return type

[**\RossAddison\StorecoveClient\Model\PreflightInvoiceRecipientResult**](../Model/PreflightInvoiceRecipientResult.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `showInvoiceSubmissionEvidence()`

```php
showInvoiceSubmissionEvidence($guid): \RossAddison\StorecoveClient\Model\InvoiceSubmissionEvidence
```

DEPRECATED. Get InvoiceSubmission Evidence

Deprecated. Use the new /document_submissions/{guid}/evidence endpoint. Get evidence for an InvoiceSubmission by GUID with corresponding status

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\InvoiceSubmissionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$guid = 'guid_example'; // string | InvoiceSubmission GUID

try {
    $result = $apiInstance->showInvoiceSubmissionEvidence($guid);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InvoiceSubmissionsApi->showInvoiceSubmissionEvidence: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **guid** | **string**| InvoiceSubmission GUID | |

### Return type

[**\RossAddison\StorecoveClient\Model\InvoiceSubmissionEvidence**](../Model/InvoiceSubmissionEvidence.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
