<?php

namespace Auth0\SDK\API\Management\Clients;

use Auth0\SDK\API\Management\Clients\Credentials\CredentialsClient;
use Auth0\SDK\API\Management\Clients\Connections\ConnectionsClient;
use Psr\Http\Client\ClientInterface;
use Auth0\SDK\API\Management\Core\Client\RawClient;
use Auth0\SDK\API\Management\Clients\Requests\ListClientsRequestParameters;
use Auth0\SDK\API\Management\Core\Pagination\Pager;
use Auth0\SDK\API\Management\Types\Client;
use Auth0\SDK\API\Management\Core\Pagination\OffsetPager;
use Auth0\SDK\API\Management\Types\ListClientsOffsetPaginatedResponseContent;
use Auth0\SDK\API\Management\Clients\Requests\CreateClientRequestContent;
use Auth0\SDK\API\Management\Types\CreateClientResponseContent;
use Auth0\SDK\API\Management\Exceptions\Auth0Exception;
use Auth0\SDK\API\Management\Exceptions\Auth0ApiException;
use Auth0\SDK\API\Management\Core\Json\JsonApiRequest;
use Auth0\SDK\API\Management\Environments;
use Auth0\SDK\API\Management\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Auth0\SDK\API\Management\Clients\Requests\PreviewCimdMetadataRequestContent;
use Auth0\SDK\API\Management\Types\PreviewCimdMetadataResponseContent;
use Auth0\SDK\API\Management\Clients\Requests\RegisterCimdClientRequestContent;
use Auth0\SDK\API\Management\Types\RegisterCimdClientResponseContent;
use Auth0\SDK\API\Management\Clients\Requests\SearchClientsRequestParameters;
use Auth0\SDK\API\Management\Types\ClientSearchResponse;
use Auth0\SDK\API\Management\Core\Pagination\CursorPager;
use Auth0\SDK\API\Management\Types\SearchClientsResponseContent;
use Auth0\SDK\API\Management\Clients\Requests\GetClientRequestParameters;
use Auth0\SDK\API\Management\Types\GetClientResponseContent;
use Auth0\SDK\API\Management\Clients\Requests\UpdateClientRequestContent;
use Auth0\SDK\API\Management\Types\UpdateClientResponseContent;
use Auth0\SDK\API\Management\Types\RotateClientSecretResponseContent;
use Auth0\SDK\API\Management\Clients\Credentials\CredentialsClientInterface;
use Auth0\SDK\API\Management\Clients\Connections\ConnectionsClientInterface;

class ClientsClient implements ClientsClientInterface
{
    /**
     * @var CredentialsClient $credentials
     */
    public CredentialsClient $credentials;

    /**
     * @var ConnectionsClient $connections
     */
    public ConnectionsClient $connections;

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
        $this->credentials = new CredentialsClient($this->client, $this->options);
        $this->connections = new ConnectionsClient($this->client, $this->options);
    }

    /**
     * Retrieve clients (applications and SSO integrations) matching provided filters. A list of fields to include or exclude may also be specified.
     * For more information, read [Applications in Auth0](https://www.auth0.com/docs/get-started/applications) and [Single Sign-On](https://www.auth0.com/docs/authenticate/single-sign-on).
     *
     * - The following can be retrieved with any scope:
     *     `client_id`, `app_type`, `name`, and `description`.
     * - The following properties can only be retrieved with the `read:clients` or
     *     `read:client_keys` scope:
     *     `callbacks`, `oidc_logout`, `allowed_origins`,
     *     `web_origins`, `tenant`, `global`, `config_route`,
     *     `callback_url_template`, `jwt_configuration`,
     *     `jwt_configuration.lifetime_in_seconds`, `jwt_configuration.secret_encoded`,
     *     `jwt_configuration.scopes`, `jwt_configuration.alg`, `api_type`,
     *     `logo_uri`, `allowed_clients`, `owners`, `custom_login_page`,
     *     `custom_login_page_on`, `sso`, `addons`, `form_template`,
     *     `custom_login_page_codeview`, `resource_servers`, `client_metadata`,
     *     `mobile`, `mobile.android`, `mobile.ios`, `allowed_logout_urls`,
     *     `token_endpoint_auth_method`, `is_first_party`, `oidc_conformant`,
     *     `is_token_endpoint_ip_header_trusted`, `initiate_login_uri`, `grant_types`,
     *     `refresh_token`, `refresh_token.rotation_type`, `refresh_token.expiration_type`,
     *     `refresh_token.leeway`, `refresh_token.token_lifetime`, `refresh_token.policies`, `organization_usage`,
     *     `organization_require_behavior`.
     * - The following properties can only be retrieved with the
     *     `read:client_keys` or `read:client_credentials` scope:
     *     `encryption_key`, `encryption_key.pub`, `encryption_key.cert`,
     *     `client_secret`, `client_authentication_methods` and `signing_key`.
     *
     * Example:
     * ```php
     * $client->clients->list(
     *     new ListClientsRequestParameters([
     *         'fields' => 'fields',
     *         'includeFields' => true,
     *         'page' => 1,
     *         'perPage' => 1,
     *         'includeTotals' => true,
     *         'isGlobal' => true,
     *         'isFirstParty' => true,
     *         'appType' => 'app_type',
     *         'externalClientId' => 'external_client_id',
     *         'agentId' => 'agent_id',
     *         'workloadIdentityIssuerId' => 'workload_identity_issuer_id',
     *         'q' => 'q',
     *     ]),
     * );
     * ```
     *
     * @param ListClientsRequestParameters $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return Pager<Client>
     */
    public function list(ListClientsRequestParameters $request = new ListClientsRequestParameters(), ?array $options = null): Pager
    {
        return new OffsetPager(
            request: $request,
            getNextPage: fn (ListClientsRequestParameters $request) => $this->_list($request, $options),
            /* @phpstan-ignore-next-line */
            getOffset: fn (ListClientsRequestParameters $request) => $request?->getPage() ?? 0,
            setOffset: function (ListClientsRequestParameters $request, int $offset) {
                $request->setPage($offset);
            },
            getStep: null,
            /* @phpstan-ignore-next-line */
            getItems: fn (?ListClientsOffsetPaginatedResponseContent $response) => $response?->getClients() ?? [],
            /* @phpstan-ignore-next-line */
            hasNextPage: null,
        );
    }

    /**
     * Create a new client (application or SSO integration). For more information, read [Create Applications](https://www.auth0.com/docs/get-started/auth0-overview/create-applications)
     * [API Endpoints for Single Sign-On](https://www.auth0.com/docs/authenticate/single-sign-on/api-endpoints-for-single-sign-on).
     *
     * Notes:
     * - We recommend leaving the `client_secret` parameter unspecified to allow the generation of a safe secret.
     * - The `client_authentication_methods` and `token_endpoint_auth_method` properties are mutually exclusive. Use
     * `client_authentication_methods` to configure the client with Private Key JWT authentication method. Otherwise, use `token_endpoint_auth_method`
     * to configure the client with client secret (basic or post) or with no authentication method (none).
     * - When using `client_authentication_methods` to configure the client with Private Key JWT authentication method, specify fully defined credentials.
     * These credentials will be automatically enabled for Private Key JWT authentication on the client.
     * - To configure `client_authentication_methods`, the `create:client_credentials` scope is required.
     * - To configure `client_authentication_methods`, the property `jwt_configuration.alg` must be set to RS256.
     *
     * SSO Integrations created via this endpoint will accept login requests and share user profile information.
     *
     * Example:
     * ```php
     * $client->clients->create(
     *     new CreateClientRequestContent([
     *         'name' => 'name',
     *     ]),
     * );
     * ```
     *
     * @param CreateClientRequestContent $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CreateClientResponseContent
     * @throws Auth0Exception
     * @throws Auth0ApiException
     */
    public function create(CreateClientRequestContent $request, ?array $options = null): ?CreateClientResponseContent
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "clients",
                    method: HttpMethod::POST,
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
                return CreateClientResponseContent::fromJson($json);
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
     *
     *       Fetches and validates a Client ID Metadata Document without creating a client.
     *       Returns the raw metadata and how it would be mapped to Auth0 client fields.
     *       This endpoint is useful for testing metadata URIs before creating CIMD clients.
     *
     *
     * Example:
     * ```php
     * $client->clients->previewCimdMetadata(
     *     new PreviewCimdMetadataRequestContent([
     *         'externalClientId' => 'external_client_id',
     *     ]),
     * );
     * ```
     *
     * @param PreviewCimdMetadataRequestContent $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PreviewCimdMetadataResponseContent
     * @throws Auth0Exception
     * @throws Auth0ApiException
     */
    public function previewCimdMetadata(PreviewCimdMetadataRequestContent $request, ?array $options = null): ?PreviewCimdMetadataResponseContent
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "clients/cimd/preview",
                    method: HttpMethod::POST,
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
                return PreviewCimdMetadataResponseContent::fromJson($json);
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
     * Idempotent registration for Client ID Metadata Document (CIMD) clients.
     * Uses external_client_id as the unique identifier for upsert operations.
     *
     * **Create:** Returns 201 when a new client is created (requires `create:clients` scope).
     * **Update:** Returns 200 when an existing client is updated (requires `update:clients` scope).
     *
     * This endpoint automatically:
     * - Fetches and validates the metadata document
     * - Maps CIMD fields to Auth0 client configuration
     * - Creates/rotates credentials from the JWKS
     * - Enforces CIMD security policies (HTTPS-only, no shared secrets)
     *
     * Example:
     * ```php
     * $client->clients->registerCimdClient(
     *     new RegisterCimdClientRequestContent([
     *         'externalClientId' => 'external_client_id',
     *     ]),
     * );
     * ```
     *
     * @param RegisterCimdClientRequestContent $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?RegisterCimdClientResponseContent
     * @throws Auth0Exception
     * @throws Auth0ApiException
     */
    public function registerCimdClient(RegisterCimdClientRequestContent $request, ?array $options = null): ?RegisterCimdClientResponseContent
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "clients/cimd/register",
                    method: HttpMethod::POST,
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
                return RegisterCimdClientResponseContent::fromJson($json);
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
     * Search clients using SCIM or Lucene filter syntax with low-latency, eventually consistent results.
     * Use the parser parameter to specify "scim" or "lucene" syntax (default: "lucene").
     * This endpoint provides an alternative to the standard GET /clients endpoint with better performance
     * for complex queries. Results may not reflect recent updates immediately.
     *
     * - This endpoint only supports `read:clients` and `read:client_summary` scopes. The `read:client_keys` and `read:client_credentials` scopes are not supported.
     * - The following fields are never returned by this endpoint:
     *   - `client_secret`
     *   - `encryption_key`
     *   - `signing_keys`
     *   - `owners`
     *   - `addons`
     *
     * Example:
     * ```php
     * $client->clients->search(
     *     new SearchClientsRequestParameters([
     *         'q' => 'q',
     *         'parser' => SearchParserEnum::Scim->value,
     *         'fields' => 'fields',
     *         'includeFields' => true,
     *         'take' => 1,
     *         'from' => 'from',
     *         'sort' => ClientSortFieldEnum::Name->value,
     *     ]),
     * );
     * ```
     *
     * @param SearchClientsRequestParameters $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return Pager<ClientSearchResponse>
     */
    public function search(SearchClientsRequestParameters $request = new SearchClientsRequestParameters(), ?array $options = null): Pager
    {
        return new CursorPager(
            request: $request,
            getNextPage: fn (SearchClientsRequestParameters $request) => $this->_search($request, $options),
            setCursor: function (SearchClientsRequestParameters $request, ?string $cursor) {
                $request->setFrom($cursor);
            },
            /* @phpstan-ignore-next-line */
            getNextCursor: fn (?SearchClientsResponseContent $response) => $response?->getNext() ?? null,
            /* @phpstan-ignore-next-line */
            getItems: fn (?SearchClientsResponseContent $response) => $response?->getClients() ?? [],
        );
    }

    /**
     * Retrieve client details by ID. Clients are SSO connections or Applications linked with your Auth0 tenant. A list of fields to include or exclude may also be specified.
     * For more information, read [Applications in Auth0](https://www.auth0.com/docs/get-started/applications) and [Single Sign-On](https://www.auth0.com/docs/authenticate/single-sign-on).
     *
     * - The following properties can be retrieved with any of the scopes:
     *     `client_id`, `app_type`, `name`, and `description`.
     * - The following properties can only be retrieved with the `read:clients` or
     *     `read:client_keys` scopes:
     *     `callbacks`, `oidc_logout`, `allowed_origins`,
     *     `web_origins`, `tenant`, `global`, `config_route`,
     *     `callback_url_template`, `jwt_configuration`,
     *     `jwt_configuration.lifetime_in_seconds`, `jwt_configuration.secret_encoded`,
     *     `jwt_configuration.scopes`, `jwt_configuration.alg`, `api_type`,
     *     `logo_uri`, `allowed_clients`, `owners`, `custom_login_page`,
     *     `custom_login_page_on`, `sso`, `addons`, `form_template`,
     *     `custom_login_page_codeview`, `resource_servers`, `client_metadata`,
     *     `mobile`, `mobile.android`, `mobile.ios`, `allowed_logout_urls`,
     *     `token_endpoint_auth_method`, `is_first_party`, `oidc_conformant`,
     *     `is_token_endpoint_ip_header_trusted`, `initiate_login_uri`, `grant_types`,
     *     `refresh_token`, `refresh_token.rotation_type`, `refresh_token.expiration_type`,
     *     `refresh_token.leeway`, `refresh_token.token_lifetime`, `refresh_token.policies`, `organization_usage`,
     *     `organization_require_behavior`.
     * - The following properties can only be retrieved with the `read:client_keys` or `read:client_credentials` scopes:
     *     `encryption_key`, `encryption_key.pub`, `encryption_key.cert`,
     *     `client_secret`, `client_authentication_methods` and `signing_key`.
     *
     * Example:
     * ```php
     * $client->clients->get(
     *     'id',
     *     new GetClientRequestParameters([
     *         'fields' => 'fields',
     *         'includeFields' => true,
     *     ]),
     * );
     * ```
     *
     * @param string $id ID of the client to retrieve.
     * @param GetClientRequestParameters $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetClientResponseContent
     * @throws Auth0Exception
     * @throws Auth0ApiException
     */
    public function get(string $id, GetClientRequestParameters $request = new GetClientRequestParameters(), ?array $options = null): ?GetClientResponseContent
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->getFields() != null) {
            $query['fields'] = $request->getFields();
        }
        if ($request->getIncludeFields() != null) {
            $query['include_fields'] = $request->getIncludeFields();
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "clients/" . RawClient::encodePathParam($id),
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
                return GetClientResponseContent::fromJson($json);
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
     * Delete a client and related configuration (rules, connections, etc).
     *
     * Example:
     * ```php
     * $client->clients->delete(
     *     'id',
     * );
     * ```
     *
     * @param string $id ID of the client to delete.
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
                    path: "clients/" . RawClient::encodePathParam($id),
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
     * Updates a client's settings. For more information, read [Applications in Auth0](https://www.auth0.com/docs/get-started/applications) and [Single Sign-On](https://www.auth0.com/docs/authenticate/single-sign-on).
     *
     * Notes:
     * - The `client_secret` and `signing_key` attributes can only be updated with the `update:client_keys` scope.
     * - The `client_authentication_methods` and `token_endpoint_auth_method` properties are mutually exclusive. Use `client_authentication_methods` to configure the client with Private Key JWT authentication method. Otherwise, use `token_endpoint_auth_method` to configure the client with client secret (basic or post) or with no authentication method (none).
     * - When using `client_authentication_methods` to configure the client with Private Key JWT authentication method, only specify the credential IDs that were generated when creating the credentials on the client.
     * - To configure `client_authentication_methods`, the `update:client_credentials` scope is required.
     * - To configure `client_authentication_methods`, the property `jwt_configuration.alg` must be set to RS256.
     * - To change a client's `is_first_party` property to `false`, the `organization_usage` and `organization_require_behavior` properties must be unset.
     *
     * Example:
     * ```php
     * $client->clients->update(
     *     'id',
     *     new UpdateClientRequestContent([]),
     * );
     * ```
     *
     * @param string $id ID of the client to update.
     * @param UpdateClientRequestContent $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UpdateClientResponseContent
     * @throws Auth0Exception
     * @throws Auth0ApiException
     */
    public function update(string $id, UpdateClientRequestContent $request = new UpdateClientRequestContent(), ?array $options = null): ?UpdateClientResponseContent
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "clients/" . RawClient::encodePathParam($id),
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
                return UpdateClientResponseContent::fromJson($json);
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
     * Rotate a client secret.
     *
     * This endpoint cannot be used with clients configured with Private Key JWT authentication method (client_authentication_methods configured with private_key_jwt). The generated secret is NOT base64 encoded.
     *
     * For more information, read [Rotate Client Secrets](https://www.auth0.com/docs/get-started/applications/rotate-client-secret).
     *
     * Example:
     * ```php
     * $client->clients->rotateSecret(
     *     'id',
     * );
     * ```
     *
     * @param string $id ID of the client that will rotate secrets.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?RotateClientSecretResponseContent
     * @throws Auth0Exception
     * @throws Auth0ApiException
     */
    public function rotateSecret(string $id, ?array $options = null): ?RotateClientSecretResponseContent
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "clients/" . RawClient::encodePathParam($id) . "/rotate-secret",
                    method: HttpMethod::POST,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return RotateClientSecretResponseContent::fromJson($json);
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
     * @return CredentialsClientInterface
     */
    public function getCredentials(): CredentialsClientInterface
    {
        return $this->credentials;
    }

    /**
     * @return ConnectionsClientInterface
     */
    public function getConnections(): ConnectionsClientInterface
    {
        return $this->connections;
    }

    /**
     * Retrieve clients (applications and SSO integrations) matching provided filters. A list of fields to include or exclude may also be specified.
     * For more information, read [Applications in Auth0](https://www.auth0.com/docs/get-started/applications) and [Single Sign-On](https://www.auth0.com/docs/authenticate/single-sign-on).
     *
     * - The following can be retrieved with any scope:
     *     `client_id`, `app_type`, `name`, and `description`.
     * - The following properties can only be retrieved with the `read:clients` or
     *     `read:client_keys` scope:
     *     `callbacks`, `oidc_logout`, `allowed_origins`,
     *     `web_origins`, `tenant`, `global`, `config_route`,
     *     `callback_url_template`, `jwt_configuration`,
     *     `jwt_configuration.lifetime_in_seconds`, `jwt_configuration.secret_encoded`,
     *     `jwt_configuration.scopes`, `jwt_configuration.alg`, `api_type`,
     *     `logo_uri`, `allowed_clients`, `owners`, `custom_login_page`,
     *     `custom_login_page_on`, `sso`, `addons`, `form_template`,
     *     `custom_login_page_codeview`, `resource_servers`, `client_metadata`,
     *     `mobile`, `mobile.android`, `mobile.ios`, `allowed_logout_urls`,
     *     `token_endpoint_auth_method`, `is_first_party`, `oidc_conformant`,
     *     `is_token_endpoint_ip_header_trusted`, `initiate_login_uri`, `grant_types`,
     *     `refresh_token`, `refresh_token.rotation_type`, `refresh_token.expiration_type`,
     *     `refresh_token.leeway`, `refresh_token.token_lifetime`, `refresh_token.policies`, `organization_usage`,
     *     `organization_require_behavior`.
     * - The following properties can only be retrieved with the
     *     `read:client_keys` or `read:client_credentials` scope:
     *     `encryption_key`, `encryption_key.pub`, `encryption_key.cert`,
     *     `client_secret`, `client_authentication_methods` and `signing_key`.
     *
     * @param ListClientsRequestParameters $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListClientsOffsetPaginatedResponseContent
     * @throws Auth0Exception
     * @throws Auth0ApiException
     */
    private function _list(ListClientsRequestParameters $request = new ListClientsRequestParameters(), ?array $options = null): ?ListClientsOffsetPaginatedResponseContent
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->getFields() != null) {
            $query['fields'] = $request->getFields();
        }
        if ($request->getIncludeFields() != null) {
            $query['include_fields'] = $request->getIncludeFields();
        }
        if ($request->getPage() != null) {
            $query['page'] = $request->getPage();
        }
        if ($request->getPerPage() != null) {
            $query['per_page'] = $request->getPerPage();
        }
        if ($request->getIncludeTotals() != null) {
            $query['include_totals'] = $request->getIncludeTotals();
        }
        if ($request->getIsGlobal() != null) {
            $query['is_global'] = $request->getIsGlobal();
        }
        if ($request->getIsFirstParty() != null) {
            $query['is_first_party'] = $request->getIsFirstParty();
        }
        if ($request->getAppType() != null) {
            $query['app_type'] = $request->getAppType();
        }
        if ($request->getExternalClientId() != null) {
            $query['external_client_id'] = $request->getExternalClientId();
        }
        if ($request->getAgentId() != null) {
            $query['agent_id'] = $request->getAgentId();
        }
        if ($request->getWorkloadIdentityIssuerId() != null) {
            $query['workload_identity_issuer_id'] = $request->getWorkloadIdentityIssuerId();
        }
        if ($request->getQ() != null) {
            $query['q'] = $request->getQ();
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "clients",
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
                return ListClientsOffsetPaginatedResponseContent::fromJson($json);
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
     * Search clients using SCIM or Lucene filter syntax with low-latency, eventually consistent results.
     * Use the parser parameter to specify "scim" or "lucene" syntax (default: "lucene").
     * This endpoint provides an alternative to the standard GET /clients endpoint with better performance
     * for complex queries. Results may not reflect recent updates immediately.
     *
     * - This endpoint only supports `read:clients` and `read:client_summary` scopes. The `read:client_keys` and `read:client_credentials` scopes are not supported.
     * - The following fields are never returned by this endpoint:
     *   - `client_secret`
     *   - `encryption_key`
     *   - `signing_keys`
     *   - `owners`
     *   - `addons`
     *
     * @param SearchClientsRequestParameters $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SearchClientsResponseContent
     * @throws Auth0Exception
     * @throws Auth0ApiException
     */
    private function _search(SearchClientsRequestParameters $request = new SearchClientsRequestParameters(), ?array $options = null): ?SearchClientsResponseContent
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->getQ() != null) {
            $query['q'] = $request->getQ();
        }
        if ($request->getParser() != null) {
            $query['parser'] = $request->getParser();
        }
        if ($request->getFields() != null) {
            $query['fields'] = $request->getFields();
        }
        if ($request->getIncludeFields() != null) {
            $query['include_fields'] = $request->getIncludeFields();
        }
        if ($request->getTake() != null) {
            $query['take'] = $request->getTake();
        }
        if ($request->getFrom() != null) {
            $query['from'] = $request->getFrom();
        }
        if ($request->getSort() != null) {
            $query['sort'] = $request->getSort();
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "clients/search",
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
                return SearchClientsResponseContent::fromJson($json);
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
