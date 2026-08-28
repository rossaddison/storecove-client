# RossAddison\StorecoveClient\DocumentSubmissionsApi

All URIs are relative to https://api.storecove.com/api/v2, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**createDocumentSubmission()**](DocumentSubmissionsApi.md#createDocumentSubmission) | **POST** /document_submissions | Submit a new document. |
| [**showDocumentSubmissionEvidence()**](DocumentSubmissionsApi.md#showDocumentSubmissionEvidence) | **GET** /document_submissions/{guid}/evidence/{evidence_type} | Get DocumentSubmission Evidence |


## `createDocumentSubmission()`

```php
createDocumentSubmission($document_submission): \RossAddison\StorecoveClient\Model\DocumentSubmissionResult
```

Submit a new document.

Submit a document for delivery.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\DocumentSubmissionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$document_submission = new \RossAddison\StorecoveClient\Model\DocumentSubmission(); // \RossAddison\StorecoveClient\Model\DocumentSubmission | Document to submit

try {
    $result = $apiInstance->createDocumentSubmission($document_submission);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DocumentSubmissionsApi->createDocumentSubmission: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **document_submission** | [**\RossAddison\StorecoveClient\Model\DocumentSubmission**](../Model/DocumentSubmission.md)| Document to submit | |

### Return type

[**\RossAddison\StorecoveClient\Model\DocumentSubmissionResult**](../Model/DocumentSubmissionResult.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `showDocumentSubmissionEvidence()`

```php
showDocumentSubmissionEvidence($guid, $evidence_type): \RossAddison\StorecoveClient\Model\DocumentSubmissionEvidence
```

Get DocumentSubmission Evidence

Get evidence for a DocumentSubmission by GUID with corresponding status

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\DocumentSubmissionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$guid = 'guid_example'; // string | DocumentSubmission GUID
$evidence_type = 'sending'; // string | Type of evidence requested

try {
    $result = $apiInstance->showDocumentSubmissionEvidence($guid, $evidence_type);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DocumentSubmissionsApi->showDocumentSubmissionEvidence: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **guid** | **string**| DocumentSubmission GUID | |
| **evidence_type** | **string**| Type of evidence requested | [default to &#39;sending&#39;] |

### Return type

[**\RossAddison\StorecoveClient\Model\DocumentSubmissionEvidence**](../Model/DocumentSubmissionEvidence.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
