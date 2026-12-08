<?php

namespace Auth0\SDK\API\Management\MetricStreams;

use Psr\Http\Client\ClientInterface;
use Auth0\SDK\API\Management\Core\Client\RawClient;
use Auth0\SDK\API\Management\MetricStreams\Requests\ListMetricStreamsRequestParameters;
use Auth0\SDK\API\Management\Core\Pagination\Pager;
use Auth0\SDK\API\Management\Types\DatadogMetricStream;
use Auth0\SDK\API\Management\Types\OtlpMetricStream;
use Auth0\SDK\API\Management\Types\CloudWatchMetricStream;
use Auth0\SDK\API\Management\Core\Pagination\CursorPager;
use Auth0\SDK\API\Management\Types\ListMetricStreamsResponseContent;
use Auth0\SDK\API\Management\Types\CreateMetricStreamDatadogRequestContent;
use Auth0\SDK\API\Management\Types\CreateMetricStreamOtlpRequestContent;
use Auth0\SDK\API\Management\Types\CreateMetricStreamCloudWatchRequestContent;
use Auth0\SDK\API\Management\Exceptions\Auth0Exception;
use Auth0\SDK\API\Management\Exceptions\Auth0ApiException;
use Auth0\SDK\API\Management\Core\Json\JsonApiRequest;
use Auth0\SDK\API\Management\Environments;
use Auth0\SDK\API\Management\Core\Client\HttpMethod;
use Auth0\SDK\API\Management\Core\Json\JsonSerializer;
use Auth0\SDK\API\Management\Core\Types\Union;
use Auth0\SDK\API\Management\Core\Json\JsonDecoder;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Auth0\SDK\API\Management\MetricStreams\Requests\UpdateMetricStreamRequestContent;

class MetricStreamsClient implements MetricStreamsClientInterface
{
    /**
     * @var array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options @phpstan-ignore-next-line Property is used in endpoint methods via HttpEndpointGenerator
     */
    private array $options;

    /**
     * @var RawClient $client
     */
    private RawClient $client;

    /**
     * @param RawClient $client
     * @param ?array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options
     */
    public function __construct(
        RawClient $client,
        ?array $options = null,
    ) {
        $this->client = $client;
        $this->options = $options ?? [];
    }

    /**
     * Retrieve a list of metric streams available in your tenant.
     *
     * Example:
     * ```php
     * $client->metricStreams->list(
     *     new ListMetricStreamsRequestParameters([
     *         'from' => 'from',
     *         'take' => 1,
     *     ]),
     * );
     * ```
     *
     * @param ListMetricStreamsRequestParameters $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return Pager<(
     *    DatadogMetricStream
     *   |OtlpMetricStream
     *   |CloudWatchMetricStream
     * )>
     */
    public function list(ListMetricStreamsRequestParameters $request = new ListMetricStreamsRequestParameters(), ?array $options = null): Pager
    {
        return new CursorPager(
            request: $request,
            getNextPage: fn (ListMetricStreamsRequestParameters $request) => $this->_list($request, $options),
            setCursor: function (ListMetricStreamsRequestParameters $request, ?string $cursor) {
                $request->setFrom($cursor);
            },
            /* @phpstan-ignore-next-line */
            getNextCursor: fn (?ListMetricStreamsResponseContent $response) => $response?->getNext() ?? null,
            /* @phpstan-ignore-next-line */
            getItems: fn (?ListMetricStreamsResponseContent $response) => $response?->getMetricStreams() ?? [],
        );
    }

    /**
     * Create a new metric stream. The request body must contain the properties of the metric stream to be created.
     *
     * Example:
     * ```php
     * $client->metricStreams->create(
     *     new CreateMetricStreamDatadogRequestContent([
     *         'name' => 'name',
     *         'subscriptions' => [
     *             new MetricTypes([
     *                 'metricType' => MetricStreamMetricTypeEnum::Auth0ApiRequestCount->value,
     *             ]),
     *         ],
     *         'destination' => new DatadogMetricStreamDestination([
     *             'type' => DatadogDestinationTypeEnum::Datadog->value,
     *             'configuration' => new DatadogMetricStreamConfiguration([
     *                 'site' => 'site',
     *                 'apiKey' => 'api_key',
     *             ]),
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param (
     *    CreateMetricStreamDatadogRequestContent
     *   |CreateMetricStreamOtlpRequestContent
     *   |CreateMetricStreamCloudWatchRequestContent
     * ) $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return (
     *    DatadogMetricStream
     *   |OtlpMetricStream
     *   |CloudWatchMetricStream
     * )|null
     * @throws Auth0Exception
     * @throws Auth0ApiException
     */
    public function create(CreateMetricStreamDatadogRequestContent|CreateMetricStreamOtlpRequestContent|CreateMetricStreamCloudWatchRequestContent $request, ?array $options = null): DatadogMetricStream|OtlpMetricStream|CloudWatchMetricStream|null
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "metric-streams",
                    method: HttpMethod::POST,
                    body: JsonSerializer::serializeUnion($request, new Union(CreateMetricStreamDatadogRequestContent::class, CreateMetricStreamOtlpRequestContent::class, CreateMetricStreamCloudWatchRequestContent::class)),
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return JsonDecoder::decodeUnion($json, new Union(DatadogMetricStream::class, OtlpMetricStream::class, CloudWatchMetricStream::class)); // @phpstan-ignore-line
            }
        } catch (JsonException $e) {
            throw new Auth0Exception(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new Auth0Exception(message: $e->getMessage(), previous: $e);
        }
        throw new Auth0ApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Retrieve details about a single metric stream specified by ID.
     *
     * Example:
     * ```php
     * $client->metricStreams->get(
     *     'id',
     * );
     * ```
     *
     * @param string $id Unique identifier for the metric stream.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return (
     *    DatadogMetricStream
     *   |OtlpMetricStream
     *   |CloudWatchMetricStream
     * )|null
     * @throws Auth0Exception
     * @throws Auth0ApiException
     */
    public function get(string $id, ?array $options = null): DatadogMetricStream|OtlpMetricStream|CloudWatchMetricStream|null
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "metric-streams/" . RawClient::encodePathParam($id),
                    method: HttpMethod::GET,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return JsonDecoder::decodeUnion($json, new Union(DatadogMetricStream::class, OtlpMetricStream::class, CloudWatchMetricStream::class)); // @phpstan-ignore-line
            }
        } catch (JsonException $e) {
            throw new Auth0Exception(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new Auth0Exception(message: $e->getMessage(), previous: $e);
        }
        throw new Auth0ApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Delete a metric stream specified by ID.
     *
     * Example:
     * ```php
     * $client->metricStreams->delete(
     *     'id',
     * );
     * ```
     *
     * @param string $id Unique identifier for the metric stream.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @throws Auth0Exception
     * @throws Auth0ApiException
     */
    public function delete(string $id, ?array $options = null): void
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "metric-streams/" . RawClient::encodePathParam($id),
                    method: HttpMethod::DELETE,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                return;
            }
        } catch (ClientExceptionInterface $e) {
            throw new Auth0Exception(message: $e->getMessage(), previous: $e);
        }
        throw new Auth0ApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Update a metric stream specified by ID. The request body must contain the updated properties of the metric stream.
     *
     * Example:
     * ```php
     * $client->metricStreams->update(
     *     'id',
     *     new UpdateMetricStreamRequestContent([]),
     * );
     * ```
     *
     * @param string $id Unique identifier for the metric stream.
     * @param UpdateMetricStreamRequestContent $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return (
     *    DatadogMetricStream
     *   |OtlpMetricStream
     *   |CloudWatchMetricStream
     * )|null
     * @throws Auth0Exception
     * @throws Auth0ApiException
     */
    public function update(string $id, UpdateMetricStreamRequestContent $request = new UpdateMetricStreamRequestContent(), ?array $options = null): DatadogMetricStream|OtlpMetricStream|CloudWatchMetricStream|null
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "metric-streams/" . RawClient::encodePathParam($id),
                    method: HttpMethod::PATCH,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return JsonDecoder::decodeUnion($json, new Union(DatadogMetricStream::class, OtlpMetricStream::class, CloudWatchMetricStream::class)); // @phpstan-ignore-line
            }
        } catch (JsonException $e) {
            throw new Auth0Exception(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new Auth0Exception(message: $e->getMessage(), previous: $e);
        }
        throw new Auth0ApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Retrieve a list of metric streams available in your tenant.
     *
     * @param ListMetricStreamsRequestParameters $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListMetricStreamsResponseContent
     * @throws Auth0Exception
     * @throws Auth0ApiException
     */
    private function _list(ListMetricStreamsRequestParameters $request = new ListMetricStreamsRequestParameters(), ?array $options = null): ?ListMetricStreamsResponseContent
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->getFrom() != null) {
            $query['from'] = $request->getFrom();
        }
        if ($request->getTake() != null) {
            $query['take'] = $request->getTake();
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "metric-streams",
                    method: HttpMethod::GET,
                    query: $query,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return ListMetricStreamsResponseContent::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new Auth0Exception(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new Auth0Exception(message: $e->getMessage(), previous: $e);
        }
        throw new Auth0ApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }
}
