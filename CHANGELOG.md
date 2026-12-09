# Change Log

## [9.9.0](https://github.com/auth0/auth0-PHP/tree/9.9.0) (2026-12-09)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/9.8.0...9.9.0)

**Added**

- feat!: add Workload Federation, Metric Streams and Organization Templates [\#908](https://github.com/auth0/auth0-PHP/pull/908) ([fern-api[bot]](https://github.com/apps/fern-api))

**Fixed**

- fix: replace deprecated mb_ereg functions in filterString() [\#913](https://github.com/auth0/auth0-PHP/pull/913) ([dominikhajduk](https://github.com/dominikhajduk))

## [9.8.0](https://github.com/auth0/auth0-PHP/tree/9.8.0) (2026-11-23)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/9.7.0...9.8.0)

**Added**

- feat!: add Google Account Linking and Universal Logout, and remove GenAI Trial flag [\#904](https://github.com/auth0/auth0-PHP/pull/904) ([fern-api[bot]](https://github.com/apps/fern-api))

## [9.7.0](https://github.com/auth0/auth0-PHP/tree/9.7.0) (2026-11-12)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/9.6.0...9.7.0)

**Added**

- feat: add Passkey Signup Behavior and Pending Consent screen group [\#902](https://github.com/auth0/auth0-PHP/pull/902) ([fern-api[bot]](https://github.com/apps/fern-api))

**Fixed**

- fix: keep the transient state of a login in progress when renew() fails [\#886](https://github.com/auth0/auth0-PHP/pull/886) ([awss1i](https://github.com/awss1i))
- fix: keep the session when renew() gets a 429 or 5xx from the token endpoint [\#890](https://github.com/auth0/auth0-PHP/pull/890) ([awss1i](https://github.com/awss1i))

## [9.6.0](https://github.com/auth0/auth0-PHP/tree/9.6.0) (2026-11-04)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/9.5.0...9.6.0)

**Added**

- feat!: add Universal Portals, Client Agent ID and Resource Server Agent Subject Claims [\#897](https://github.com/auth0/auth0-PHP/pull/897) ([fern-api[bot]](https://github.com/apps/fern-api))
- feat: add Consent Signing Keys, OTP Settings and Resource Server type, and remove CAPTCHA Policies [\#895](https://github.com/auth0/auth0-PHP/pull/895) ([fern-api[bot]](https://github.com/apps/fern-api))

**Fixed**

- fix: check the stored nonce and max_age in exchange() instead of decode() [\#892](https://github.com/auth0/auth0-PHP/pull/892) ([awss1i](https://github.com/awss1i))
- fix: throw from loginWithCustomTokenExchange() when the response has no ID token [\#888](https://github.com/auth0/auth0-PHP/pull/888) ([awss1i](https://github.com/awss1i))
- fix: send the configured audience and organization in loginWithCustomTokenExchange() [\#884](https://github.com/auth0/auth0-PHP/pull/884) ([awss1i](https://github.com/awss1i))

**Changed**

- chore: remove redundant ext-json requirement [\#806](https://github.com/auth0/auth0-PHP/pull/806) ([garak](https://github.com/garak))

## [9.5.0](https://github.com/auth0/auth0-PHP/tree/9.5.0) (2026-10-14)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/9.4.0...9.5.0)

**Added**

- feat: add Application Profiles, CAPTCHA policies and client search, and remove experiment status endpoints [\#875](https://github.com/auth0/auth0-PHP/pull/875) ([fern-api[bot]](https://github.com/apps/fern-api))

**Fixed**

- fix: verify and validate the ID token returned by renew() [\#874](https://github.com/auth0/auth0-PHP/pull/874) ([kishore7snehil](https://github.com/kishore7snehil))
- fix: guard non-string data field in CookieStore decrypt and clear undecryptable cookies [\#873](https://github.com/auth0/auth0-PHP/pull/873) ([kishore7snehil](https://github.com/kishore7snehil))

## [9.4.0](https://github.com/auth0/auth0-PHP/tree/9.4.0) (2026-09-30)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/9.3.0...9.4.0)

**Added**

- feat: adds Experiment Center APIs (EA) and removes OrganizationTemplate [\#871](https://github.com/auth0/auth0-PHP/pull/871) ([fern-api[bot]](https://github.com/apps/fern-api))

**Fixed**

- fix: force the Secure cookie flag when SameSite=None applies [\#861](https://github.com/auth0/auth0-PHP/pull/861) ([kishore7snehil](https://github.com/kishore7snehil))

## [9.3.0](https://github.com/auth0/auth0-PHP/tree/9.3.0) (2026-09-16)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/9.2.0...9.3.0)

**Added**

- feat: add Guardian MFA config, anonymous sessions, search APIs, and experimentation client [\#866](https://github.com/auth0/auth0-PHP/pull/866) ([fern-api[bot]](https://github.com/apps/fern-api))

**Changed**

- docs: restore Auth API reference site and automate docs publish on release [\#865](https://github.com/auth0/auth0-PHP/pull/865) ([kishore7snehil](https://github.com/kishore7snehil))

## [9.2.0](https://github.com/auth0/auth0-PHP/tree/9.2.0) (2026-09-02)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/9.1.0...9.2.0)

**Added**

- feat: add Organization Templates, Connection Profile SCIM provisioning, and Network ACL HTTP message signatures [\#863](https://github.com/auth0/auth0-PHP/pull/863) ([fern-api[bot]](https://github.com/apps/fern-api))

**Fixed**

- fix: enforce back-channel logout on subsequent requests by rehydrating session state [\#852](https://github.com/auth0/auth0-PHP/pull/852) ([kishore7snehil](https://github.com/kishore7snehil))
- fix: clear all session entries in SessionStore::purge() regardless of key order [\#851](https://github.com/auth0/auth0-PHP/pull/851) ([kishore7snehil](https://github.com/kishore7snehil))

## [9.1.0](https://github.com/auth0/auth0-PHP/tree/9.1.0) (2026-08-19)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/9.0.0...9.1.0)

**Added**

- feat: add Network ACL Key read/delete, Cross App Access resource app, third-party client access, and useOauthSpecScope [\#859](https://github.com/auth0/auth0-PHP/pull/859) ([fern-api[bot]](https://github.com/apps/fern-api))

## [9.0.0](https://github.com/auth0/auth0-PHP/tree/9.0.0) (2026-08-12)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/8.19.0...9.0.0)

Note: As this is a major release it is recommended to understand the `Breaking Changes` section before upgrading. The [v9 Migration Guide](v9_MIGRATION_GUIDE.md) and [UPGRADE.md](UPGRADE.md) contain details on the version upgrade.

v9.0.0 is the first stable release of the v9 line. The Management API client is now generated from Auth0's OpenAPI specification via [Fern](https://github.com/fern-api/fern), with strongly-typed requests and responses, built-in pagination, and automatic token management through the `ManagementClient` wrapper.

### ⚠️ Breaking Changes

**Management API**

- Minimum PHP raised from 8.1 to 8.2
- Management API client namespace changed and initialization reworked (`new Management(token: ...)` with sub-clients as public properties)
- `Auth0::management()` removed, use the `ManagementClient` wrapper instead
- `getAll()` renamed to `list()` across every endpoint, and sub-resource operations moved to dedicated sub-clients
- `grants()` renamed to `userGrants`, and `usersByEmail()` merged into `users->listUsersByEmail()`
- Management methods now return typed objects instead of raw PSR-7 responses

**Authentication API**

- `client_id`, `response_type`, and `response_mode` can no longer be overridden through the `$params` argument on `Auth0::login()`, `Auth0::signup()`, `Auth0::handleInvitation()`, `Authentication::getLoginLink()`, and the Pushed Authorization Request flow. They are always resolved from your `SdkConfiguration`. If you previously passed any of these through `$params` they are now ignored in favor of the configured value
- `Auth0::handleBackchannelLogout()` now stores cache entries with the configured relative expiry (`backchannelLogoutExpires`, default 30 days) instead of an absolute timestamp. If you ran a persistent backchannel logout cache on 8.10.0 or later, flush it once after upgrading to clear the old long-lived entries

### Added

- Custom Token Exchange support via `Authentication::customTokenExchange()` and `Auth0::loginWithCustomTokenExchange()`, exchanging an external or legacy token for Auth0 tokens without a browser redirect

## [9.0.0-beta.6](https://github.com/auth0/auth0-PHP/tree/9.0.0-beta.6) (2026-08-05)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/9.0.0-beta.5...9.0.0-beta.6)

**Added**

- feat: add Agents, Organization Clients, and Directory Provisioning sync groups, plus Event Stream deliveries fix [\#848](https://github.com/auth0/auth0-PHP/pull/848) ([fern-api[bot]](https://github.com/apps/fern-api))

**Fixed**

- fix: correct backchannel logout cache expiry to use relative duration [\#847](https://github.com/auth0/auth0-PHP/pull/847) ([kishore7snehil](https://github.com/kishore7snehil))
- fix: prevent caller params from overriding security-critical authorization parameters [\#845](https://github.com/auth0/auth0-PHP/pull/845) ([kishore7snehil](https://github.com/kishore7snehil))

## [9.0.0-beta.5](https://github.com/auth0/auth0-PHP/tree/9.0.0-beta.5) (2026-07-22)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/9.0.0-beta.4...9.0.0-beta.5)

**Added**

- feat: add XAA Resource App config, ID-JAG, branding theme identifiers, and session actor metadata [\#843](https://github.com/auth0/auth0-PHP/pull/843) ([fern-api[bot]](https://github.com/apps/fern-api))

## [9.0.0-beta.4](https://github.com/auth0/auth0-PHP/tree/9.0.0-beta.4) (2026-07-15)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/9.0.0-beta.3...9.0.0-beta.4)

**Added**

- feat: add Organization Roles, Connection lifecycle events, and Token Vault access grants, and rename Connection attribute identifier [\#838](https://github.com/auth0/auth0-PHP/pull/838) ([fern-api[bot]](https://github.com/apps/fern-api))
- feat: add Network ACL curated-list match and Confirmation prompt partial [\#840](https://github.com/auth0/auth0-PHP/pull/840) ([fern-api[bot]](https://github.com/apps/fern-api))

**Fixed**

- fix: regenerate session ID on login and logout to prevent session fixation [\#837](https://github.com/auth0/auth0-PHP/pull/837) ([kishore7snehil](https://github.com/kishore7snehil))

**Breaking Changes**

- feat!: remove Token Vault v1 federated connections access tokens [\#841](https://github.com/auth0/auth0-PHP/pull/841) ([fern-api[bot]](https://github.com/apps/fern-api))
- Rename `ConnectionAttributeIdentifier` to `EmailAttributeIdentifier` [\#838](https://github.com/auth0/auth0-PHP/pull/838) ([fern-api[bot]](https://github.com/apps/fern-api))
- Replace the `None` case on `PhoneProviderProtectionBackoffStrategyEnum` with `Default` [\#838](https://github.com/auth0/auth0-PHP/pull/838) ([fern-api[bot]](https://github.com/apps/fern-api))

## [9.0.0-beta.3](https://github.com/auth0/auth0-PHP/tree/9.0.0-beta.3) (2026-06-29)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/9.0.0-beta.2...9.0.0-beta.3)

**Added**

- feat: add Phone Provider Protection endpoints, Token Vault privileged access, and Cross-App Access connection support [\#835](https://github.com/auth0/auth0-PHP/pull/835) ([fern-api[bot]](https://github.com/apps/fern-api))

**Fixed**

- fix: correct offset pagination page-skipping, and split Client update FedCM/native-social types [\#833](https://github.com/auth0/auth0-PHP/pull/833) ([fern-api[bot]](https://github.com/apps/fern-api))

## [9.0.0-beta.2](https://github.com/auth0/auth0-PHP/tree/9.0.0-beta.2) (2026-06-11)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/9.0.0-beta.1...9.0.0-beta.2)

**Added**

- feat: add Tenant Security Headers and Connection Session Expiry, and remove Branding Phone Display [\#830](https://github.com/auth0/auth0-PHP/pull/830) ([fern-api[bot]](https://github.com/apps/fern-api))

## [9.0.0-beta.1](https://github.com/auth0/auth0-PHP/tree/9.0.0-beta.1) (2026-05-28)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/9.0.0-beta.0...9.0.0-beta.1)

**Added**

- feat: add Rate Limit Policies, Events SSE, Token Vault Orgs, and HRI Client Settings [\#820](https://github.com/auth0/auth0-PHP/pull/820) ([fern-api[bot]](https://github.com/apps/fern-api))
- feat: add SCIM Groups RBAC, User Effective Permissions/Roles, and Tenant Country Codes [\#826](https://github.com/auth0/auth0-PHP/pull/826) ([fern-api[bot]](https://github.com/apps/fern-api))

## [9.0.0-beta.0](https://github.com/auth0/auth0-PHP/tree/9.0.0-beta.0) (2026-04-17)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/8.19.0...9.0.0-beta.0)

**Breaking Changes**

- Management API client has been completely rewritten using Fern code generation from the Auth0 OpenAPI specification
- Management API methods now return strongly-typed response objects instead of PSR-7 `ResponseInterface`
- Management API methods now accept typed request parameter classes instead of associative arrays
- Management sub-clients are accessed as properties (`->users`) instead of methods (`->users()`)
- List methods renamed from `getAll()` to `list()`
- Pagination now uses built-in `Pager<T>` instead of `HttpResponsePaginator`
- Non-2xx API responses now throw `Auth0ApiException` instead of returning error responses

**Added**

- New `ManagementClient` wrapper with built-in OAuth 2.0 client credentials token management
- Support for static tokens, automatic client credentials grant, PSR-6 token caching, and custom token providers
- Strongly-typed request and response objects for all Management API endpoints
- Built-in `Pager<T>` pagination with automatic page fetching
- Built-in retry middleware for rate-limited requests
- Telemetry headers (`Auth0-Client`, `User-Agent`) on Management API requests
- Complete API coverage auto-generated from the Auth0 OpenAPI specification
- `UPGRADE.md` v8 to v9 migration guide

**Unchanged**

- Authentication API (`Auth0\SDK\API\Authentication`) - no changes
- Session handling, token management, and the `Auth0\SDK\Auth0` entry point class - no changes

## [8.19.0](https://github.com/auth0/auth0-PHP/tree/8.19.0) (2026-04-01)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/8.18.0...8.19.0)

**Fixed**

- Security fix: Resolve CVE-2026-34236

**Changed**

- Dropped support for PHP 8.1 (EOL since Dec 2025). The minimum supported PHP version is now 8.2.

## [8.18.0](https://github.com/auth0/auth0-PHP/tree/8.18.0) (2025-12-16)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/8.17.0...8.18.0)

**Fixed**

- Security fix: Resolve CVE-2025-68129

## [8.17.0](https://github.com/auth0/auth0-PHP/tree/8.17.0) (2025-10-01)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/8.16.0...8.17.0)

**Fixed**

- Security fix: Resolve CVE-2025-58769

## [8.16.0](https://github.com/auth0/auth0-PHP/tree/8.16.0) (2025-09-11)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/8.15.0...8.16.0)

**Added**
- feat: add Network ACLs management API support [\#797](https://github.com/auth0/auth0-PHP/pull/797) ([kishore7snehil](https://github.com/kishore7snehil))

**Fixed**
- chore: Bump deps, remove Semgrep workflow, doc update [\#798](https://github.com/auth0/auth0-PHP/pull/798) ([kishore7snehil](https://github.com/kishore7snehil))

## [8.15.0](https://github.com/auth0/auth0-PHP/tree/8.15.0) (2025-05-30)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/8.14.0...8.15.0)

**Added**
- feat: Adding M2M Quota Support [\#788](https://github.com/auth0/auth0-PHP/pull/788) ([kishore7snehil](https://github.com/kishore7snehil))

## [8.14.0](https://github.com/auth0/auth0-PHP/tree/8.14.0) (2025-05-16)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/8.13.0...8.14.0)

**Fixed**

- Security fix: Resolve CVE-2025-47275

## [8.13.0](https://github.com/auth0/auth0-PHP/tree/8.13.0) (2024-11-15)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/8.12.0...8.13.0)

**Added**
- feat: Adding Support For BYOK [\#782](https://github.com/auth0/auth0-PHP/pull/782) ([kishore7snehil](https://github.com/kishore7snehil))

- feat: Validation Test Case For Show as Button Parameter [\#783](https://github.com/auth0/auth0-PHP/pull/783) ([kishore7snehil](https://github.com/kishore7snehil))

**Fixed**

- docs: Adjusted link typo on codeExchange method to the right url [\#782](https://github.com/auth0/auth0-PHP/pull/782) ([GabrielBrittoDev](https://github.com/GabrielBrittoDev))

## [8.12.0](https://github.com/auth0/auth0-PHP/tree/8.12.0) (2024-11-05)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/8.11.1...8.12.0)

**Added**
- feat: Adding client credentials support [\#775](https://github.com/auth0/auth0-PHP/pull/775) ([kishore7snehil](https://github.com/kishore7snehil))

- feat: Adding Support For CYOK [\#779](https://github.com/auth0/auth0-PHP/pull/779) ([kishore7snehil](https://github.com/kishore7snehil))

**Fixed**

- fix: fix jobs test fail [\#773](https://github.com/auth0/auth0-PHP/pull/773) ([yasuaki640](https://github.com/ramonschriks))

## [8.11.1](https://github.com/auth0/auth0-PHP/tree/8.11.1) (2024-01-10)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/8.11.0...8.11.1)

**Fixed**
- fix: Resolve erroneous exception throw on tenant domain validation [\#755](https://github.com/auth0/auth0-PHP/pull/755) ([ramonschriks](https://github.com/ramonschriks))

## [8.11.0](https://github.com/auth0/auth0-PHP/tree/8.11.0) (2024-01-08)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/8.10.0...8.11.0)

**Added**
- feat: Support validating tokens with tenant domain in the case of custom domains [\#753](https://github.com/auth0/auth0-PHP/pull/753) ([ramonschriks](https://github.com/ramonschriks))

## [8.10.0](https://github.com/auth0/auth0-PHP/tree/8.10.0) (2023-12-05)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/8.9.3...8.10.0)

**Added**
- feat(SDK-4731): Implement support for Back-Channel Logout [\#747](https://github.com/auth0/auth0-PHP/pull/747) ([evansims](https://github.com/evansims))

**Changed**
- PHP 8.1 is now the minimum supported runtime [\#748](https://github.com/auth0/auth0-PHP/pull/748) ([evansims](https://github.com/evansims))

## [8.9.3](https://github.com/auth0/auth0-PHP/tree/8.9.3) (2023-11-30)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/8.9.1...8.9.3)

**Fixed**
- fix: Remove redundant token verification step [\#742](https://github.com/auth0/auth0-PHP/pull/742) ([evansims](https://github.com/evansims))

## [8.9.2](https://github.com/auth0/auth0-PHP/tree/8.9.2) (2023-11-29)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/8.9.1...8.9.2)

**Fixed**
- fix: Remove redundant token verification step [\#742](https://github.com/auth0/auth0-PHP/pull/742) ([evansims](https://github.com/evansims))

## [8.9.1](https://github.com/auth0/auth0-PHP/tree/8.9.1) (2023-11-20)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/8.9.0...8.9.1)

**Fixed**
- fix(SDK-4716): Resolve thrown exception when enumerating device cookies that include non-string keys/names [\#739](https://github.com/auth0/auth0-PHP/pull/739) ([evansims](https://github.com/evansims))

## [8.9.0](https://github.com/auth0/auth0-PHP/tree/8.9.0) (2023-11-13)
[Full Changelog](https://github.com/auth0/auth0-PHP/compare/8.8.0...8.9.0)

**Added**
- feat(SDK-4543): Support Organizations with Client Grants [\#736](https://github.com/auth0/auth0-PHP/pull/736) ([evansims](https://github.com/evansims))

## [8.8.0](https://github.com/auth0/auth0-PHP/tree/8.8.0) - 2023-10-18

**Added**

- Support `initiate_login_uri` property for `PATCH` requests to the `/api/v2/clients/:id` Management API endpoint. [#732](https://github.com/auth0/auth0-PHP/pull/732)

**Fixed**

- Token generator typo in claim header. [#729](https://github.com/auth0/auth0-PHP/pull/729)

**Changed**

- `composer.json` now identifies `mbstring` as a required extension. [#730](https://github.com/auth0/auth0-PHP/pull/730)
- PHP 8.3 nightlies have been added to the continuous integration testing matrix. [#733](https://github.com/auth0/auth0-PHP/pull/733)

## [8.7.1](https://github.com/auth0/auth0-PHP/tree/8.7.1) - 2023-08-06

**Fixed**

- Corrected Management API route for deploy action endpoint by [@speercy](https://github.com/speercy) ([#723](https://github.com/auth0/auth0-PHP/pull/723))

## [8.7.0](https://github.com/auth0/auth0-PHP/tree/8.7.0) - 2023-07-20

**Added**

- Organization Name support added for Authentication API and token handling¹ ([#719](https://github.com/auth0/auth0-PHP/pull/719))

> **Note**
> ¹ To use this feature, an Auth0 tenant must have support for it enabled. This feature is not yet available to all tenants.

## [8.6.0](https://github.com/auth0/auth0-PHP/tree/8.6.0) - 2023-05-02

**Added**

- **[PAR (Pushed Authorization Request)](https://www.rfc-editor.org/rfc/rfc6749) support¹** ([#714](https://github.com/auth0/auth0-PHP/pull/714)):
  - `Auth0\SDK\API\Authentication\PushedAuthorizationRequest` is a new class for issuing Pushed Authorization Requests and producing authorization links for them.
  - `Auth0\SDK\API\Authentication::pushedAuthorizationRequest()` has been added as a shortcut method for returning a configured instantiation of the above class.
  - `Auth0\SDK\Auth0::login()` has been updated to support issuing Pushed Authorization Requests and returning authorization links for them.
  - `Auth0\SDK\Configuration\SdkConfiguration` has been updated to accept a `pushedAuthorizationRequest` boolean to enable this feature.
- `Auth0\SDK\Auth0::isAuthenticated()` has been added as a shortcut method. It is an alias for `getCredentials() !== null`.

> **Note**
> ¹ To use this feature, an Auth0 tenant must have support for it enabled. This feature is not yet available to all tenants.

## [8.5.0](https://github.com/auth0/auth0-PHP/tree/8.5.0) - 2023-03-27

This release improves the SDK's automatic discovery process of compatible HTTP clients, factories and messages (PSR-18, 17 and 7, respectively). If you encounter issues with your implementation not being discovered, please open an issue.

This release also introduces support for a number of additional Management API endpoints.

**Added**

- **State Management**

  - Added `Auth0\SDK\Auth0::refreshState()` to force a refresh of the SDK's internal state. This is useful when you have updated the SDK's configuration and want to ensure the SDK is using the latest values.

- **Management API**
  - `Auth0\APIs\Management\Users`
    - `DELETE /users/:id/authenticators` → `deleteAllAuthenticators()` ([#702](https://github.com/auth0/auth0-PHP/pull/702)) ([Documentation](https://auth0.github.io/auth0-PHP/API/Management/Management.html#method-deleteAllAuthenticators))
  - Support for Authentication Method endpoints: ([#707](https://github.com/auth0/auth0-PHP/pull/707)):
    - `GET /api/v2/users/:user/authentication-methods` → `getAuthenticationMethods()` ([Documentation](https://auth0.com/docs/api/management/v2#!/Users/get_authentication_methods))
    - `PUT /api/v2/users/:user/authentication-methods` → `replaceAuthenticationMethods()` ([Documentation](https://auth0.com/docs/api/management/v2#!/Users/put_authentication_methods))
    - `DELETE /api/v2/users/:user/authentication-methods` → `deleteAuthenticationMethods(string user)` ([Documentation](https://auth0.com/docs/api/management/v2#!/Users/delete_authentication_methods))
    - `POST /api/v2/users/:user/authentication-methods` → `createAuthenticationMethod()` ([Documentation](https://auth0.com/docs/api/management/v2#!/Users/post_authentication_methods))
    - `GET /api/v2/users/:user/authentication-methods/:method` → `getAuthenticationMethod()` ([Documentation](https://auth0.com/docs/api/management/v2#!/Users/get_authentication_methods_by_authentication_method_id))
    - `PATCH /api/v2/users/:user/authentication-methods/:method` → `updateAuthenticationMethod()` ([Documentation](https://auth0.com/docs/api/management/v2#!/Users/patch_authentication_methods_by_authentication_method_id))
    - `DELETE /api/v2/users/:user/authentication-methods/:method` → `deleteAuthenticationMethod()` ([Documentation](https://auth0.com/docs/api/management/v2#!/Users/delete_authentication_methods_by_authentication_method_id))

**Fixed**

- Transient storage would sometimes not be fully cleared after a successful code exchange under certain conditions.
- Calls to certain methods under `Auth0\SDK\API\Authentication` with manually assigned `client_id` or `client_secret` parameters could have those values overwritten by the SDK's assigned configuration. [\#705](https://github.com/auth0/auth0-PHP/issues/705)

**Changed**

- Upgraded test suite to [PEST](https://pestphp.com/) 2.0 framework.
- Updated code styling rules, along with some light refactoring.
- Updated production dependencies:
  - Replaced `php-http/discovery` dependency with `psr-discovery/all`.
  - Replaced `php-http/httplug` dependency with `psr-discovery/all`.
- Updated development dependencies:
  - Removed `ergebnis/composer-normalize` as it now runs in CI.
  - Removed `firebase/php-jwt` as it was replaced by an in-library generator.
  - Replaced `hyperf/event` with `symfony/event-dispatcher`.
  - Replaced `laravel/pint` with `friendsofphp/php-cs-fixer`.
  - Replaced `nyholm/psr7` with `psr-mock/http-factory-implementation`.
  - Replaced `php-http/mock-client` with `psr-mock/http-client-implementation`.
  - Updated `vimeo/psalm` to 5.8.
  - Updated `phpstan/phpstan` to 1.10.
  - Updated `rector/rector` to 0.15.

Thanks to our contributors for this release: [knash94](https://github.com/knash94)

## [8.4.0](https://github.com/auth0/auth0-PHP/tree/8.4.0) - 2023-01-24

**Added**

- Client Assertion ([private_key_jwt](https://oauth.net/private-key-jwt/)) support [\#699](https://github.com/auth0/auth0-PHP/pull/699) ([evansims](https://github.com/evansims))
- Client Credentials management endpoints [\#700](https://github.com/auth0/auth0-PHP/pull/700) ([evansims](https://github.com/evansims))
- JSON Web Token generator classes, `Auth0\SDK\Token\Generator` and `Auth0\SDK\Token\ClientAssertionGenerator`. [\#698](https://github.com/auth0/auth0-PHP/pull/698) ([evansims](https://github.com/evansims))

**Changed**

- Restore test coverage to 100% [\#697](https://github.com/auth0/auth0-PHP/pull/697) ([evansims](https://github.com/evansims))
- Exclude unnecessary files from distribution package [\#696](https://github.com/auth0/auth0-PHP/pull/696) ([ramsey](https://github.com/ramsey))

## [8.3.8](https://github.com/auth0/auth0-PHP/tree/8.3.8) - 2022-11-28

**Fixed**

- fix: Always store provided state in transient medium [\#674](https://github.com/auth0/auth0-PHP/pull/674) ([evansims](https://github.com/evansims))

## [8.3.7](https://github.com/auth0/auth0-PHP/tree/8.3.7) - 2022-11-07

**Fixed**

- fix: emailPasswordlessStart() incorrectly passes `params` as `array` under some conditions [\#670](https://github.com/auth0/auth0-PHP/pull/670) ([evansims](https://github.com/evansims))
- fix: Remove redundant Cache `getItem()` call in `Auth0\SDK\Token\Verifier::getKeySet()` [\#669](https://github.com/auth0/auth0-PHP/pull/669) ([pkivits-litebit](https://github.com/pkivits-litebit))

## [8.3.6](https://github.com/auth0/auth0-PHP/tree/8.3.6) - 2022-10-24

**Fixed**

- fix: Restore previous behavior of SdkConfiguration::setScope() being nullable [\#665](https://github.com/auth0/auth0-PHP/pull/665) ([evansims](https://github.com/evansims))

## [8.3.5](https://github.com/auth0/auth0-PHP/tree/8.3.5) - 2022-10-21

**Fixed**

- [SDK-3722] Fix: Stateless strategies should not invoke stateful session classes [\#662](https://github.com/auth0/auth0-PHP/pull/662) ([evansims](https://github.com/evansims))

## [8.3.4](https://github.com/auth0/auth0-PHP/tree/8.3.4) - 2022-10-19

**Fixed**

- Fix `SdkConfiguration::setScope()` not assigning default values when an empty array is passed [\#659](https://github.com/auth0/auth0-PHP/pull/659) ([evansims](https://github.com/evansims))

## [8.3.3](https://github.com/auth0/auth0-PHP/tree/8.3.3) - 2022-10-19

**Fixed**

- Configuration validator improvements [\#657](https://github.com/auth0/auth0-PHP/pull/657) ([evansims](https://github.com/evansims))

## [8.3.2](https://github.com/auth0/auth0-PHP/tree/8.3.2) - 2022-10-18

**Fixed**

- [SDK-3719] Fix PHP 8.0+ SdkConfiguration named arguments usage [\#654](https://github.com/auth0/auth0-PHP/pull/654) ([evansims](https://github.com/evansims))

## [8.3.1](https://github.com/auth0/auth0-PHP/tree/8.3.1) - 2022-09-24

**Changed**

- [SDK-3647] Add PHP 8.2.0-dev to test matrix [\#650](https://github.com/auth0/auth0-PHP/pull/650) ([evansims](https://github.com/evansims))

**Fixed**

- [SDK-3646] Reliability and performance improvements to CookieStore [\#649](https://github.com/auth0/auth0-PHP/pull/649) ([evansims](https://github.com/evansims))

## [8.3.0](https://github.com/auth0/auth0-PHP/tree/8.3.0) - 2022-09-22

**Added**

- [SDK-3636] Add PSR-14 Event Dispatcher, for ultra customizable session storage purposes [\#646](https://github.com/auth0/auth0-PHP/pull/646) ([evansims](https://github.com/evansims))

**Changed**

- [SDK-3633] Treat passing an empty string to SdkConfiguration as the default undefined value type of NULL [\#643](https://github.com/auth0/auth0-PHP/pull/643) ([evansims](https://github.com/evansims))
- [SDK-3635] Enable configuration of SessionStore and CookieStore `samesite` property [\#645](https://github.com/auth0/auth0-PHP/pull/645) ([evansims](https://github.com/evansims))
- [SDK-3634] Add hardcoded debugging flag to CookieStore to disable encryption of session cookies [\#644](https://github.com/auth0/auth0-PHP/pull/644) ([evansims](https://github.com/evansims))
- [SDK-3632] Update `getRequestParameter()` filter to use FILTER_SANITIZE_FULL_SPECIAL_CHARS and allow passing extra filter options [\#642](https://github.com/auth0/auth0-PHP/pull/642) ([evansims](https://github.com/evansims))
- [SDK-3631] Defer/batch "Set-Cookie" headers at `login()` for transient cookies, and `clear()` [\#641](https://github.com/auth0/auth0-PHP/pull/641) ([evansims](https://github.com/evansims))

## [8.2.1](https://github.com/auth0/auth0-PHP/tree/8.2.1) - 2022-06-06

**Fixed**

- Fixed an issue in `Auth0\SDK\Configuration\SdkConfiguration` where `customDomain` was not properly formatted in some configurations, leading to inconsistencies in certain SDK functions, such as Token validation. `customDomain` is now formatted identically to `domain`. [#633](https://github.com/auth0/auth0-PHP/pull/633) ([evansims](https://github.com/evansims))

**Closed Issues**

- Resolves [#630](https://github.com/auth0/auth0-PHP/issues/630) ([barasimumatik](https://github.com/barasimumatik))

## [8.2.0](https://github.com/auth0/auth0-PHP/tree/8.2.0) - 2022-04-25

Many thanks to our community contributors for this release: [elbebass](https://github.com/elbebass), [fullstackfool](https://github.com/fullstackfool), [jeromefitzpatrick](https://github.com/jeromefitzpatrick), [marko-ilic](https://github.com/marko-ilic) and [sepiariver](https://github.com/sepiariver).

**Added**

- Add bearer token extraction helper, `Auth0\SDK\Auth0::getBearerToken()` [#620](https://github.com/auth0/auth0-PHP/pull/620) ([evansims](https://github.com/evansims))
- Add configuration strategy constants, e.g. `Auth0\SDK\Configuration\SdkConfiguration::STRATEGY_API` [#619](https://github.com/auth0/auth0-PHP/pull/619) ([evansims](https://github.com/evansims))

**Changed**

- Throw `Auth0\SDK\Exception\InvalidTokenException` on JsonException [#614](https://github.com/auth0/auth0-PHP/pull/614) ([marko-ilic](https://github.com/marko-ilic))
- Throw `Auth0\SDK\Exception\NetworkException` when Management API credential exchange fails [#608](https://github.com/auth0/auth0-PHP/pull/608) ([sepiariver](https://github.com/sepiariver))

**Documentation Contributions**

- Correct the new method name for get_authorize_link() for 8.x in UPGRADE.md [#623](https://github.com/auth0/auth0-PHP/pull/623) ([jeromefitzpatrick](https://github.com/jeromefitzpatrick))
- Remove PHP 7.3 README note (deprecated) [#610](https://github.com/auth0/auth0-PHP/pull/610) ([evansims](https://github.com/evansims))
- Update CONTRIBUTING.md guidance [#609](https://github.com/auth0/auth0-PHP/pull/609) ([sepiariver](https://github.com/sepiariver))
- Update README.md guidance on `management` configuration strategy (`domain` is required) [#604](https://github.com/auth0/auth0-PHP/pull/604) ([fullstackfool](https://github.com/fullstackfool))
- Correct README.md typos in Management API example [#602](https://github.com/auth0/auth0-PHP/pull/602) ([elbebass](https://github.com/elbebass))

**Other Improvements**

- Relax `pestphp/pest-plugin-parallel` dev dependency from `^0.2` to `^0.2 || ^1.0` [#617](https://github.com/auth0/auth0-PHP/pull/617)
- Bump `firebase/php-jwt` dev dependency to `^6.0` [#613](https://github.com/auth0/auth0-PHP/pull/613) ([evansims](https://github.com/evansims))
- Add Semgrep to continous integration test suite [#616](https://github.com/auth0/auth0-PHP/pull/616) ([evansims](https://github.com/evansims))

## [8.1.0](https://github.com/auth0/auth0-PHP/tree/8.1.0) - 2022-02-17

**Added**

- Add Attack Protection endpoints [#593](https://github.com/auth0/auth0-PHP/pull/597) ([evansims](https://github.com/evansims))

## [8.0.6](https://github.com/auth0/auth0-PHP/tree/8.0.6) - 2022-01-25

**Fixed**

- Auth0->renew(): now correctly updates all appropriate session details after a successful token refresh [#593](https://github.com/auth0/auth0-PHP/pull/593) ([evansims](https://github.com/evansims))

## [8.0.5](https://github.com/auth0/auth0-PHP/tree/8.0.5) - 2022-01-04

**Fixed**

- Auth0->exchange(): optimize setcookie() calls [#591](https://github.com/auth0/auth0-PHP/pull/591) ([Nebual](https://github.com/Nebual))

## [8.0.4](https://github.com/auth0/auth0-PHP/tree/8.0.4) - 2021-12-13

**Fixed**

- Require `domain` configuration for `management` strategy [#589](https://github.com/auth0/auth0-PHP/pull/589) ([evansims](https://github.com/evansims))

**Documentation**

- Update UPGRADE.md with additional notes about `Auth0::login()` changes from v7. [#585](https://github.com/auth0/auth0-PHP/pull/585) ([BGehrels](https://github.com/BGehrels))
- Update UPGRADE.md with additional notes about `Auth0::exchange()` changes from v7. [#584](https://github.com/auth0/auth0-PHP/pull/584) ([BGehrels](https://github.com/BGehrels))

**Tests**

- Add Semgrep to test suite [#588](https://github.com/auth0/auth0-PHP/pull/588) ([evansims](https://github.com/evansims))
- Upgrade test suite to use 8.1 GA (up from RC builds) [#587](https://github.com/auth0/auth0-PHP/pull/587) ([evansims](https://github.com/evansims))
- Fix warnings introduced in new Psalm update [#586](https://github.com/auth0/auth0-PHP/pull/586) ([evansims](https://github.com/evansims))

## [8.0.3](https://github.com/auth0/auth0-PHP/tree/8.0.3) - 2021-11-01

**Changes**

- Introduce Interfaces to Final Classes [#581](https://github.com/auth0/auth0-PHP/pull/581) ([komando82](https://github.com/komando82))

## [8.0.2](https://github.com/auth0/auth0-PHP/tree/8.0.2) - 2021-10-18

**Fixed**

- Resolve `SessionStore::purge()` not iterating over session storage when a falsey value is stored [#577](https://github.com/auth0/auth0-PHP/pull/577) ([evansims](https://github.com/evansims))

## [8.0.1](https://github.com/auth0/auth0-PHP/tree/8.0.1) - 2021-09-23

**Fixed**

- Simplify decoding of Access Tokens via `Auth0::decode()` [#534](https://github.com/auth0/auth0-PHP/pull/571) ([shadowhand](https://github.com/shadowhand))

## [8.0.0](https://github.com/auth0/auth0-PHP/tree/8.0.0) - 2021-09-20

**BEFORE YOU UPGRADE**

- This is a major release that includes breaking changes. Please see [UPGRADE.md](UPGRADE.md) before upgrading. This release will require changes to your application.
- The SDK no longer specifically relies on Guzzle for network requests. Options for supplying your libraries of choice have been added through [PSR-18](https://www.php-fig.org/psr/psr-18/) and [PSR-17](https://www.php-fig.org/psr/psr-17/) configuration options.
- PHP 7.4 is now the minimum supported PHP version, but we encourage using PHP 8.0. PHP 7.4 will be the last supported 7.x release. This library follows [the official support schedule for PHP](https://www.php.net/supported-versions.php).

**8.0 Highlights**

- Updated SDK API for more intuitive use and improved usability. Now follows fluent interface principles.
- Updated SDK API designed with PHP 8.0's named arguments as the encouraged interface method.
- New configuration object, SdkConfiguration, allows for dynamic changes within your application.
- Updated PHP language support, including typed properties and return types, are now used throughout the SDK.
- Added support for the following PHP-FIG standards interfaces:
  - [PSR-6](https://www.php-fig.org/psr/psr-6/) caches are now used for caching JWKs and Management API tokens.
  - [PSR-7](https://www.php-fig.org/psr/psr-7/) HTTP messages are now returned by methods that initiate network requests.
  - [PSR-14](https://www.php-fig.org/psr/psr-14/) events are now raised, allowing for deeper integration into the SDK's behavior.
  - [PSR-17](https://www.php-fig.org/psr/psr-17/) HTTP factories are now used during network requests for generating PSR-7 messages.
  - [PSR-18](https://www.php-fig.org/psr/psr-18/) HTTP clients are now supported, allowing you to choose your network client.
- Improved Token handling system.
- Encrypted session cookies, with cookies being the default session handler. PHP sessions may be phased out in a future release.
- New Management API auto-pagination helper for iterating through API results.
- [PKCE](https://auth0.com/docs/flows/call-your-api-using-the-authorization-code-flow-with-pkce) is now enabled by default.

For a complete overview of API changes, please see [UPGRADE.md](UPGRADE.md).

For guidance on using the new configuration interface or SDK API, please see [README.md](README.md).

---

> Changelog entries for releases prior to 8.0 have been relocated to [CHANGELOG.ARCHIVE.md](CHANGELOG.ARCHIVE.md).
