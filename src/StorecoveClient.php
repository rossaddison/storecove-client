<?php

declare(strict_types=1);

namespace RossAddison\StorecoveClient;

use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use RossAddison\StorecoveClient\Exception\StorecoveApiException;
use RossAddison\StorecoveClient\Model\DocumentSubmission;
use RossAddison\StorecoveClient\Model\DocumentSubmissionResult;

/**
 * Minimal Storecove API v2 client — deliberately only wraps the one
 * endpoint rossaddison/invoice actually calls (POST /document_submissions),
 * rather than a generated client covering Storecove's full ~35-endpoint
 * surface. See rossaddison/invoice's project_openapi_storecove_client_pivot
 * memory for why this replaced a full OpenAPI-generated client.
 */
final readonly class StorecoveClient
{
    private const string DEFAULT_BASE_URI = 'https://api.storecove.com/api/v2/';

    private ClientInterface $http;

    public function __construct(
        private string $apiKey,
        ?ClientInterface $http = null,
        string $baseUri = self::DEFAULT_BASE_URI,
    ) {
        $this->http = $http ?? new HttpClient(['base_uri' => $baseUri]);
    }

    /**
     * @throws StorecoveApiException on a non-2xx response
     * @throws GuzzleException on a transport-level failure (DNS, timeout, ...)
     */
    public function createDocumentSubmission(
        DocumentSubmission $submission,
    ): DocumentSubmissionResult {
        $response = $this->http->request('POST', 'document_submissions', [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ],
            'json' => $submission,
            'http_errors' => false,
        ]);

        $status = $response->getStatusCode();
        $body = (string) $response->getBody();

        if ($status < 200 || $status >= 300) {
            throw new StorecoveApiException($status, $body);
        }

        $decoded = json_decode($body, true);
        if (!is_array($decoded) || !isset($decoded['guid']) || !is_string($decoded['guid'])) {
            throw new StorecoveApiException($status, $body);
        }

        /** @var array{guid: string} $decoded */
        return DocumentSubmissionResult::fromArray($decoded);
    }
}
