# RossAddison\StorecoveClient\ReceivedDocumentsApi

All URIs are relative to https://api.storecove.com/api/v2, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getReceivedDocument()**](ReceivedDocumentsApi.md#getReceivedDocument) | **GET** /received_documents/{guid}/{format} | Get a new ReceivedDocument |
| [**receiveDocument()**](ReceivedDocumentsApi.md#receiveDocument) | **POST** /legal_entities/{legal_entity_id}/received_documents | Receive a new Document |


## `getReceivedDocument()`

```php
getReceivedDocument($guid, $format, $version): \RossAddison\StorecoveClient\Model\Transportable
```

Get a new ReceivedDocument

Get a new ReceivedDocument that you have been notified for via received_document webhook.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\ReceivedDocumentsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$guid = 'guid_example'; // string | The guid of the document that was received. This is the \"document_guid\" property of the \"received_document\" webhook.
$format = 'json'; // string | The format in which to receive the received document.
$version = '1970-01-01'; // string | The JSON content version date. The default is '1970-01-01' meaning you get all deprecated elements since nothing was deprecated before that ;). If you do not want deprecated elements, use a later date. Do not use a dynamic date, because that means when we deprecate elements they will disappear from our responses. Only used for 'json' packaging, not for 'original'. Not currently used for invoices, only for orders.

try {
    $result = $apiInstance->getReceivedDocument($guid, $format, $version);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ReceivedDocumentsApi->getReceivedDocument: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **guid** | **string**| The guid of the document that was received. This is the \&quot;document_guid\&quot; property of the \&quot;received_document\&quot; webhook. | |
| **format** | **string**| The format in which to receive the received document. | [default to &#39;json&#39;] |
| **version** | **string**| The JSON content version date. The default is &#39;1970-01-01&#39; meaning you get all deprecated elements since nothing was deprecated before that ;). If you do not want deprecated elements, use a later date. Do not use a dynamic date, because that means when we deprecate elements they will disappear from our responses. Only used for &#39;json&#39; packaging, not for &#39;original&#39;. Not currently used for invoices, only for orders. | [optional] [default to &#39;1970-01-01&#39;] |

### Return type

[**\RossAddison\StorecoveClient\Model\Transportable**](../Model/Transportable.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `receiveDocument()`

```php
receiveDocument($legal_entity_id, $received_document): \RossAddison\StorecoveClient\Model\ReceivedDocument
```

Receive a new Document

Let us know about a new Document you have received. It will be parsed and then you will receive the \"received_document\" webhook. You can use the information in the webhook to retrieve the parsed JSON or the original through a GET request.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: Bearer
$config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = RossAddison\StorecoveClient\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new RossAddison\StorecoveClient\Api\ReceivedDocumentsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$legal_entity_id = 56; // int | The id of the LegalEntity for which the document was received.
$received_document = new \RossAddison\StorecoveClient\Model\ReceivedDocumentCreate(); // \RossAddison\StorecoveClient\Model\ReceivedDocumentCreate | Received document to process.

try {
    $result = $apiInstance->receiveDocument($legal_entity_id, $received_document);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ReceivedDocumentsApi->receiveDocument: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **legal_entity_id** | **int**| The id of the LegalEntity for which the document was received. | |
| **received_document** | [**\RossAddison\StorecoveClient\Model\ReceivedDocumentCreate**](../Model/ReceivedDocumentCreate.md)| Received document to process. | |

### Return type

[**\RossAddison\StorecoveClient\Model\ReceivedDocument**](../Model/ReceivedDocument.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
