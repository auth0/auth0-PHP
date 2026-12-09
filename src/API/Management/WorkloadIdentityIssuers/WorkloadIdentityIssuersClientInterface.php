<?php

namespace Auth0\SDK\API\Management\WorkloadIdentityIssuers;

use Auth0\SDK\API\Management\WorkloadIdentityIssuers\Requests\ListWorkloadIdentityIssuersRequestParameters;
use Auth0\SDK\API\Management\Core\Pagination\Pager;
use Auth0\SDK\API\Management\Types\WorkloadIdentityIssuer;
use Auth0\SDK\API\Management\WorkloadIdentityIssuers\Requests\CreateWorkloadIdentityIssuerRequestContent;
use Auth0\SDK\API\Management\WorkloadIdentityIssuers\Requests\UpdateWorkloadIdentityIssuerRequestContent;

interface WorkloadIdentityIssuersClientInterface
{
    /**
     * List the tenant's workload identity issuers, newest first by <code>created_at</code>. Uses checkpoint pagination: pass the <code>next</code> cursor from a previous response as the <code>from</code> query parameter to retrieve the following page.
     *
     * Example:
     * ```php
     * $client->workloadIdentityIssuers->list(
     *     new ListWorkloadIdentityIssuersRequestParameters([
     *         'from' => 'from',
     *         'take' => 1,
     *     ]),
     * );
     * ```
     *
     * @param ListWorkloadIdentityIssuersRequestParameters $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return Pager<WorkloadIdentityIssuer>
     */
    public function list(ListWorkloadIdentityIssuersRequestParameters $request = new ListWorkloadIdentityIssuersRequestParameters(), ?array $options = null): Pager;

    /**
     * Create a workload identity issuer for the tenant. A tenant may hold at most 10 issuers, and the <code>issuer</code> URL is unique per tenant, so a duplicate returns <code>409 Conflict</code>.
     *
     * Example:
     * ```php
     * $client->workloadIdentityIssuers->create(
     *     new CreateWorkloadIdentityIssuerRequestContent([
     *         'issuer' => 'issuer',
     *         'jwksUri' => 'jwks_uri',
     *     ]),
     * );
     * ```
     *
     * @param CreateWorkloadIdentityIssuerRequestContent $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?WorkloadIdentityIssuer
     */
    public function create(CreateWorkloadIdentityIssuerRequestContent $request, ?array $options = null): ?WorkloadIdentityIssuer;

    /**
     * Retrieve a single workload identity issuer by its identifier. Returns <code>404</code> if no issuer with the given ID exists for the tenant.
     *
     * Example:
     * ```php
     * $client->workloadIdentityIssuers->get(
     *     'issuer_id',
     * );
     * ```
     *
     * @param string $issuerId ID of the workload identity issuer.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?WorkloadIdentityIssuer
     */
    public function get(string $issuerId, ?array $options = null): ?WorkloadIdentityIssuer;

    /**
     * Delete a workload identity issuer. Idempotent: returns <code>204 No Content</code> whether or not an issuer with the given ID existed. Deleting an issuer that a client is still associated with returns <code>409 Conflict</code>.
     *
     * Example:
     * ```php
     * $client->workloadIdentityIssuers->delete(
     *     'issuer_id',
     * );
     * ```
     *
     * @param string $issuerId ID of the workload identity issuer.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     */
    public function delete(string $issuerId, ?array $options = null): void;

    /**
     * Update a workload identity issuer. Omitted top-level fields remain unchanged, and a supplied <code>mappings</code> replaces the stored array. <code>issuer</code> and <code>jwks_uri</code> cannot be cleared.
     *
     * Example:
     * ```php
     * $client->workloadIdentityIssuers->update(
     *     'issuer_id',
     *     new UpdateWorkloadIdentityIssuerRequestContent([]),
     * );
     * ```
     *
     * @param string $issuerId ID of the workload identity issuer.
     * @param UpdateWorkloadIdentityIssuerRequestContent $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?WorkloadIdentityIssuer
     */
    public function update(string $issuerId, UpdateWorkloadIdentityIssuerRequestContent $request = new UpdateWorkloadIdentityIssuerRequestContent(), ?array $options = null): ?WorkloadIdentityIssuer;
}
