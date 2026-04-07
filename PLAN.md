# Skorozvon API Client Roadmap (100% PDF Coverage)

## Summary
Build a standalone package `skorozvon/api-client` with architecture designed for full coverage of `SkorozvonAPI.pdf` (REST API, reports, recordings, and webhooks). Deliver in phases so we can release early without breaking future expansion.

## Public API and Interfaces
- Facade: `Skorozvon\ApiClient`
- Module accessors:
  - `auth()`, `account()`, `users()`, `userGroups()`
  - `leads()`, `calls()`, `customFields()`
  - `scenarios()`, `scenarioResults()`
  - `callProjects()`, `reports()`, `webhooks()`
- Authentication:
  - `BearerOAuthAuthenticator` for OAuth2 `password` and `refresh_token`
  - `ApiKeyAuthenticator` for report endpoints that use `Authorization: Key`
- Shared transport:
  - Unified `HttpTransport` for retries, 429 handling, timeouts, and normalized errors
- Fallback API:
  - `rawRequest(string $method, string $path, array $query = [], array $body = [], string $authMode = 'oauth')`
- Shared contracts:
  - `ApiResponse`, `Pagination`, `ApiException` (+ typed variants for auth, validation, rate limit)
  - Request/query DTOs for list/create/update operations

## Implementation Phases
1. Phase 0: Foundation
- Create new repository and Composer package metadata.
- Setup PSR-4 autoload, CI pipeline, PHPUnit, static analysis, and coding standards.
- Implement base transport, auth providers, shared exceptions, and pagination parser.
- Add initial README and quickstart examples.

2. Phase 1: Core Operations
- `account`: balance
- `users`: list
- `user_groups`: list/create/update/add users/remove users
- `leads`: list/get/create/update/delete
- `calls`: list/get and recording URL helper (`/api/v2/calls/{id}.mp3?access_token=...`)

3. Phase 2: Lead Async Workflows
- `POST /api/v2/leads/bulk_deletes`
- `GET /api/v2/bulk_deletes/{id}`
- `POST /api/v2/leads/import`
- `GET /api/v2/leads/import/{id}`
- `GET /api/v2/leads?stored_file_id={id}`

4. Phase 3: Calling Domain Resources
- `custom_fields` CRUD
- `scenarios` CRUD
- `scenarios/{id}/results` CRUD
- `call_projects`: list/start/stop/complete, assign leads, update leads, statistic

5. Phase 4: Reports
- `POST /api/reports/calls_total.json`
- `POST /api/reports/managers_employment.json`
- `POST /api/reports/<report>/records` archive export flow with URL polling
- Apply report-specific timeout and rate-limit handling

6. Phase 5: Webhooks Toolkit
- Typed payload DTOs for:
  - `call_result`
  - `form_response`
  - `call_project_case_failed`
- Add parser and validation helpers
- Add idempotency/deduplication helper support for webhook consumers

7. Phase 6: Release and Distribution
- Tag phased releases (`v0.x`), maintain changelog, and publish GitHub releases.
- Publish package to Packagist (or private Composer registry).
- Keep public API stable to reach `v1.0` without breaking changes.

## Test Plan
- Unit tests:
  - OAuth token issue/refresh/expiry behavior
  - Error mapping for `401`, `403`, `422`, `429`, and `5xx`
  - DTO serialization and validation
- Integration tests (HTTP mocked):
  - Happy and error paths for each endpoint group
  - Pagination and filters
  - Async polling workflows
  - Reports and recording URL behavior
- Acceptance gates:
  - `composer validate` passes
  - test suite passes
  - coverage is at least 80%

## Assumptions and Defaults
- Base URL: `https://api.skorozvon.ru`
- API limit respected: up to 10 requests/second for REST paths
- Reports may use stricter per-path throttling and longer processing time
- Full PDF functionality is the target, delivered incrementally by phase
