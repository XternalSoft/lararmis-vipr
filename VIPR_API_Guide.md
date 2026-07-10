# VIPR API Guide

## Overview

The VIPR API (version 0.1.0) enables programmatic access to the Armis Centrix™ vulnerability prioritization and remediation capabilities. It allows security and development groups, SBOM Lite objects, and background jobs within their environment.

> [!NOTE]
> **In all examples throughout this document:**
> - Replace `silkapi.us1.app.silk.security` with the actual base URL of the VIPR API.
> - Replace `YOUR_CLIENT_ID` and `YOUR_CLIENT_SECRET` with your actual API key credentials obtained from VIPR.
> - Replace `YOUR_JWT_TOKEN` with the valid JWT token obtained from the `/api/v1/authenticate` endpoint.
> - Replace other placeholder values (like `your_silk_id`, `your_asset_id`, etc.) with your actual data.

---

## Authentication

The VIPR API uses JWT (JSON Web Token) for authentication. You need to exchange your API Key ID and Secret for a valid JWT Token, which then needs to be included in subsequent requests.

### Authenticate

Exchanges the API Key ID and Secret pair for a valid JWT Token to be used as the header for further requests.

* **API Call:** `POST /api/v1/authenticate`
* **Request Body:** `application/json`

#### Request Body (JSON)
```json
{
  "client_id": "your_client_id",
  "client_secret": "your_client_secret"
}
```

#### Responses
* **`200 OK`** — Successful Response
  ```json
  {
    "token": "YOUR_JWT_TOKEN"
  }
  ```
* **`422 Unprocessable Entity`** — Validation Error

#### cURL Example
```bash
curl -X POST "https://silkapi.us1.app.silk.security/api/v1/authenticate" \
  -H "Content-Type: application/json" \
  -d '{
    "client_id": "YOUR_CLIENT_ID",
    "client_secret": "YOUR_CLIENT_SECRET"
  }'
```

---

## Assets

These endpoints allow you to manage and retrieve information about assets.

### List assets by offset

Lists assets with offset-based pagination.

* **API Call:** `GET /api/v1/assets`
* **Parameters (Query):**
  * `page` (optional, integer): Page number starting from 1. Default: `1`.
  * `page_size` (optional, integer): Number of items per page (max 100). Default: `10`.
  * `sort_order` (optional, string): Sort order: `asc` for ascending or `desc` for descending. Default: `asc`.
  * `sort_by` (optional, string): Field name to sort by. You can sort by `silk_created`, `silk_updated`.

#### Responses
* **`200 OK`** — Successful Response
* **`422 Unprocessable Entity`** — Validation Error

#### cURL Example
```bash
curl -X GET "https://silkapi.us1.app.silk.security/api/v1/assets?page=1&page_size=20&sort_order=desc&sort_by=silk_updated" \
  -H "Authorization: YOUR_JWT_TOKEN"
```

### List assets by cursor

Lists assets with cursor-based pagination.

* **API Call:** `GET /api/v1/assets/cursor`
* **Parameters (Query):**
  * `cursor` (optional, string): Cursor starting from the desired sequence.
  * `page_size` (optional, integer): Number of items per page (max 100). Default: `10`.
  * `sort_order` (optional, string): Sort order: `asc` for ascending or `desc` for descending. Default: `asc`.
  * `sort_by` (optional, string): Field name to sort by. You can sort by `silk_created`, `silk_updated`.

#### Responses
* **`200 OK`** — Successful Response
* **`422 Unprocessable Entity`** — Validation Error

#### cURL Example
```bash
curl -X GET "https://silkapi.us1.app.silk.security/api/v1/assets/cursor?page_size=15&sort_order=asc&sort_by=silk_created" \
  -H "Authorization: YOUR_JWT_TOKEN"
```

### Get Asset

Retrieves a single asset by its VIPR ID.

* **API Call:** `GET /api/v1/assets/{silk_id}`
* **Parameters (Path):**
  * `silk_id` (required, string): Silk ID of the asset.

#### Responses
* **`200 OK`** — Successful Response
* **`422 Unprocessable Entity`** — Validation Error

#### cURL Example
```bash
curl -X GET "https://silkapi.us1.app.silk.security/api/v1/assets/ast_01HBF3P2Y8K3M4J5N6P7Q8R9S0" \
  -H "Authorization: YOUR_JWT_TOKEN"
```

### Search assets

This endpoint allows for searching assets with flexible filtering capabilities. Users can specify a variety of filters to narrow down the search results according to specific needs. A filter can include an operator to define the nature of the search (e.g., `equals`, `not equals`, `contains`).

The `filters` parameter accepts a list of filter objects, where each filter object must specify a `field`, an `operator`, and a `value`. If a filter's value is a list, the search will match any of the values within that list for the specified field. When multiple filter objects are provided, they are combined with a logical AND.

* **API Call:** `POST /api/v1/assets/search`
* **Request Body:** `application/json`

#### Request Body (JSON Example)
```json
{
  "cursor": "string",
  "page_size": 10,
  "sort_order": "asc",
  "filters": [
    {
      "field": "account_id",
      "value": [
        {
          "operator": "equals",
          "value": "1233459231"
        }
      ]
    }
  ]
}
```

#### Responses
* **`200 OK`** — Successful Response
* **`422 Unprocessable Entity`** — Validation Error

#### cURL Example (Search for assets with specific account ID)
```bash
curl -X POST "https://silkapi.us1.app.silk.security/api/v1/assets/search" \
  -H "Content-Type: application/json" \
  -H "Authorization: YOUR_JWT_TOKEN" \
  -d '{
    "page_size": 10,
    "sort_order": "asc",
    "filters": [
      {
        "field": "account_id",
        "value": [
          {
            "operator": "equals",
            "value": "123456789012"
          }
        ]
      }
    ]
  }'
```

#### cURL Example (Search for assets in specific regions)
```bash
curl -X POST "https://silkapi.us1.app.silk.security/api/v1/assets/search" \
  -H "Content-Type: application/json" \
  -H "Authorization: YOUR_JWT_TOKEN" \
  -d '{
    "page_size": 10,
    "filters": [
      {
        "field": "region",
        "value": [
          {
            "operator": "equals",
            "value": "us-east-1"
          },
          {
            "operator": "equals",
            "value": "eu-west-1"
          }
        ]
      }
    ]
  }'
```

#### cURL Example (Combine multiple filters: active, region, risk score)
```bash
curl -X POST "https://silkapi.us1.app.silk.security/api/v1/assets/search" \
  -H "Content-Type: application/json" \
  -H "Authorization: YOUR_JWT_TOKEN" \
  -d '{
    "page_size": 10,
    "sort_order": "asc",
    "filters": [
      {
        "field": "is_active",
        "value": [
          {
            "operator": "equals",
            "value": true
          }
        ]
      },
      {
        "field": "region",
        "value": [
          {
            "operator": "equals",
            "value": "us-east-1"
          }
        ]
      },
      {
        "field": "risk_score",
        "value": [
          {
            "operator": "greater_than",
            "value": 50
          }
        ]
      }
    ]
  }'
```

### Get field attributes and counts

Retrieves field attributes and their counts for assets.

* **API Call:** `POST /api/v1/assets/fields`
* **Request Body:** `application/json`

#### Request Body (JSON)
```json
{
  "cursor": "string",
  "page_size": 10,
  "sort_order": "asc",
  "field_name": "source",
  "sort_by": "value"
}
```

---

## Users

These endpoints allow you to manage and retrieve user information.

### List users by offset

Lists all users with offset-based pagination.

* **API Call:** `GET /api/v1/users`
* **Parameters (Query):**
  * `page` (optional, integer): Page number starting from 1. Default: `1`.
  * `page_size` (optional, integer): Number of items per page (max 100). Default: `10`.
  * `sort_order` (optional, string): Sort order: `asc` for ascending or `desc` for descending. Default: `asc`.
  * `sort_by` (optional, string): Field name to sort by. You can sort by `email_address`, `display_name`.

#### Responses
* **`200 OK`** — Successful Response
* **`422 Unprocessable Entity`** — Validation Error

#### cURL Example
```bash
curl -X GET "https://silkapi.us1.app.silk.security/api/v1/users?page=1&page_size=10&sort_order=asc" \
  -H "Authorization: YOUR_JWT_TOKEN"
```

### Create user

Creates a new user.

* **API Call:** `POST /api/v1/users`
* **Request Body:** `application/json`

#### Request Body (JSON)
```json
{
  "email_address": "string",
  "display_name": "string",
  "permissions": "user"
}
```

#### Responses
* **`200 OK`** — Successful Response
* **`422 Unprocessable Entity`** — Validation Error

#### cURL Example
```bash
curl -X POST "https://silkapi.us1.app.silk.security/api/v1/users" \
  -H "Content-Type: application/json" \
  -H "Authorization: YOUR_JWT_TOKEN" \
  -d '{
    "email_address": "john.doe@example.com",
    "display_name": "John Doe",
    "permissions": "admin"
  }'
```

### List users by cursor

Lists all users with cursor-based pagination.

* **API Call:** `GET /api/v1/users/cursor`
* **Parameters (Query):**
  * `cursor` (optional, string): Cursor starting from the desired sequence.
  * `page_size` (optional, integer): Number of items per page (max 100). Default: `10`.
  * `sort_order` (optional, string): Sort order: `asc` for ascending or `desc` for descending. Default: `asc`.
  * `sort_by` (optional, string): Field name to sort by. You can sort by `email_address`.

#### Responses
* **`200 OK`** — Successful Response
* **`422 Unprocessable Entity`** — Validation Error

#### cURL Example
```bash
curl -X GET "https://silkapi.us1.app.silk.security/api/v1/users/cursor?page_size=10&sort_order=asc&cursor=MTcwMDY2NTQzMjE" \
  -H "Authorization: YOUR_JWT_TOKEN"
```

### Get user

Retrieves a user by email address.

* **API Call:** `GET /api/v1/users/{email_address}`
* **Parameters (Path):**
  * `email_address` (required, string): Email Address of the user.

#### Responses
* **`200 OK`** — Successful Response
* **`422 Unprocessable Entity`** — Validation Error

#### cURL Example
```bash
curl -X GET "https://silkapi.us1.app.silk.security/api/v1/users/john.doe@example.com" \
  -H "Authorization: YOUR_JWT_TOKEN"
```

### Update user

Updates a user by its email address.

* **API Call:** `PATCH /api/v1/users/{email_address}`
* **Parameters (Path):**
  * `email_address` (required, string): Email Address of the user.
* **Request Body:** `application/json`

#### Request Body (JSON)
```json
{
  "display_name": "string",
  "permissions": "user"
}
```

#### Responses
* **`204 No Content`** — Successful Response
* **`422 Unprocessable Entity`** — Validation Error

#### cURL Example
```bash
curl -X PATCH "https://silkapi.us1.app.silk.security/api/v1/users/john.doe@example.com" \
  -H "Content-Type: application/json" \
  -H "Authorization: YOUR_JWT_TOKEN" \
  -d '{
    "display_name": "Jonathan Doe",
    "permissions": "user"
  }'
```

### Delete user

Deletes a user by its email address.

* **API Call:** `DELETE /api/v1/users/{email_address}`
* **Parameters (Path):**
  * `email_address` (required, string): Email Address of the user.

#### Responses
* **`204 No Content`** — Successful Response
* **`422 Unprocessable Entity`** — Validation Error

#### cURL Example
```bash
curl -X DELETE "https://silkapi.us1.app.silk.security/api/v1/users/john.doe@example.com" \
  -H "Authorization: YOUR_JWT_TOKEN"
```

---

## Reports

These endpoints are for generating and retrieving data exports and custom reports.

### Generate data export

> [!NOTE]
> This endpoint is used for exporting data, for interfacing with reports created in the UI. For custom reports, review [List scheduled custom reports](#list-scheduled-custom-reports) / [Execute a report run](#execute-a-report-run) etc.

* **API Call:** `POST /api/v1/reports`
* **Request Body:** `application/json`

#### Request Body (JSON)
```json
{
  "report_type": "export_assets",
  "override_cache": false
}
```

#### Responses
* **`201 Created`** — Successful Response
* **`422 Unprocessable Entity`** — Validation Error

#### cURL Example
```bash
curl -X POST "https://silkapi.us1.app.silk.security/api/v1/reports" \
  -H "Content-Type: application/json" \
  -H "Authorization: YOUR_JWT_TOKEN" \
  -d '{
    "report_type": "export_assets",
    "override_cache": false
  }'
```

### Get data export

This endpoint provides access to a downloadable JSON file. The content of the JSON file is structured in a multi-line format, where each line represents a separate JSON object. This allows for streaming large datasets or processing the file line-by-line to reduce memory usage.

> [!NOTE]
> This endpoint is used for exporting data, for interfacing with reports created in the UI. For custom reports, review [List scheduled custom reports](#list-scheduled-custom-reports) / [Execute a report run](#execute-a-report-run) etc.

* **API Call:** `GET /api/v1/reports/{report_id}`
* **Parameters (Path):**
  * `report_id` (required, string): Report ID of the data export.

#### Responses
* **`200 OK`** — Successful Response
* **`422 Unprocessable Entity`** — Validation Error

#### cURL Example
```bash
curl -X GET "https://silkapi.us1.app.silk.security/api/v1/reports/rep_01G3Q4R5S6T7U8V9W0X1Y2Z3A4" \
  -H "Authorization: YOUR_JWT_TOKEN"
```

### List custom report runs

Lists runs for a scheduled custom report.

* **API Call:** `GET /api/v1/custom_reports/custom_reports/list/{scheduled_report_id}`
* **Parameters (Path):**
  * `scheduled_report_id` (required, string): Scheduled Report ID.

#### Responses
* **`200 OK`** — Successful Response
* **`422 Unprocessable Entity`** — Validation Error

#### cURL Example
```bash
curl -X GET "https://silkapi.us1.app.silk.security/api/v1/custom_reports/custom_reports/list/sch_rep_01H4S5D6F7G8H9J0K1L2M" \
  -H "Authorization: YOUR_JWT_TOKEN"
```

### Get status of report run

Retrieves the status of a specific custom report run.

* **API Call:** `GET /api/v1/custom_reports/custom_reports/{report_id}`
* **Parameters (Path):**
  * `report_id` (required, string): Report ID of the custom report run.

#### Responses
* **`200 OK`** — Successful Response
* **`422 Unprocessable Entity`** — Validation Error

#### cURL Example
```bash
curl -X GET "https://silkapi.us1.app.silk.security/api/v1/custom_reports/custom_reports/rep_01H4S5D6F7G8H9J0K1L2M3N4O5" \
  -H "Authorization: YOUR_JWT_TOKEN"
```

### Execute a report run

Executes a scheduled report run.

* **API Call:** `POST /api/v1/custom_reports/custom_reports/run/{scheduled_report_id}`
* **Parameters (Path):**
  * `scheduled_report_id` (required, string): Scheduled Report ID.

#### Responses
* **`200 OK`** — Successful Response
* **`422 Unprocessable Entity`** — Validation Error

#### cURL Example
```bash
curl -X POST "https://silkapi.us1.app.silk.security/api/v1/custom_reports/custom_reports/run/sch_rep_01H4S5D6F7G8H9J0K1L2M" \
  -H "Authorization: YOUR_JWT_TOKEN"
```

### List scheduled custom reports

Lists all scheduled custom reports.

* **API Call:** `GET /api/v1/custom_reports/custom_reports`

#### Responses
* **`200 OK`** — Successful Response

#### cURL Example
```bash
curl -X GET "https://silkapi.us1.app.silk.security/api/v1/custom_reports/custom_reports" \
  -H "Authorization: YOUR_JWT_TOKEN"
```

---

## Background Jobs

These endpoints provide information about background jobs.

### Job status

Retrieves the status of a background job.

* **API Call:** `GET /api/v1/jobs/status/{job_id}`
* **Parameters (Path):**
  * `job_id` (required, string): Job ID of the background job.

#### Responses
* **`200 OK`** — Successful Response
* **`422 Unprocessable Entity`** — Validation Error

#### cURL Example
```bash
curl -X GET "https://silkapi.us1.app.silk.security/api/v1/jobs/status/job_0123456789abcdef" \
  -H "Authorization: YOUR_JWT_TOKEN"
```

---

## Authentication (Token Info)

These endpoints provide authentication information.

### Auth token information

Shows data about the current authenticated session.

* **API Call:** `GET /api/v1/token_info`

#### Responses
* **`200 OK`** — Successful Response

#### cURL Example
```bash
curl -X GET "https://silkapi.us1.app.silk.security/api/v1/token_info" \
  -H "Authorization: YOUR_JWT_TOKEN"
```

---

*Copyright © 2026 Armis. All Rights Reserved.*
