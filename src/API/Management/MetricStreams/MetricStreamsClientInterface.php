<?php

namespace Auth0\SDK\API\Management\MetricStreams;

use Auth0\SDK\API\Management\MetricStreams\Requests\ListMetricStreamsRequestParameters;
use Auth0\SDK\API\Management\Core\Pagination\Pager;
use Auth0\SDK\API\Management\Types\DatadogMetricStream;
use Auth0\SDK\API\Management\Types\OtlpMetricStream;
use Auth0\SDK\API\Management\Types\CloudWatchMetricStream;
use Auth0\SDK\API\Management\Types\CreateMetricStreamDatadogRequestContent;
use Auth0\SDK\API\Management\Types\CreateMetricStreamOtlpRequestContent;
use Auth0\SDK\API\Management\Types\CreateMetricStreamCloudWatchRequestContent;
use Auth0\SDK\API\Management\MetricStreams\Requests\UpdateMetricStreamRequestContent;

interface MetricStreamsClientInterface
{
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
    public function list(ListMetricStreamsRequestParameters $request = new ListMetricStreamsRequestParameters(), ?array $options = null): Pager;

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
     */
    public function create(CreateMetricStreamDatadogRequestContent|CreateMetricStreamOtlpRequestContent|CreateMetricStreamCloudWatchRequestContent $request, ?array $options = null): DatadogMetricStream|OtlpMetricStream|CloudWatchMetricStream|null;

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
     */
    public function get(string $id, ?array $options = null): DatadogMetricStream|OtlpMetricStream|CloudWatchMetricStream|null;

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
     */
    public function delete(string $id, ?array $options = null): void;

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
     */
    public function update(string $id, UpdateMetricStreamRequestContent $request = new UpdateMetricStreamRequestContent(), ?array $options = null): DatadogMetricStream|OtlpMetricStream|CloudWatchMetricStream|null;
}
