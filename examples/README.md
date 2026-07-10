# Lararmis VIPR PHP SDK Examples

This folder contains simple, standalone PHP scripts that demonstrate how to use the `lararmis-vipr` package to interact with the Armis VIPR API. They serve as clean copy-paste templates to get you up and running quickly.

---

## ⚙️ Configuration & Prerequisites

Before running any script, ensure you have:
1. Run `composer install` in your project root to generate the autoloader.
2. Configured your API credentials.

### Setting Credentials

You have two ways to provide credentials to these examples:

#### Option 1: Via Environment Variables (Recommended)
Set the following environment variables in your terminal before executing the scripts:

```bash
export ARMIS_VIPR_CLIENT_ID="your-client-id"
export ARMIS_VIPR_CLIENT_SECRET="your-client-secret"
# Optional overrides:
# export ARMIS_VIPR_BASE_URL="https://silkapi.us1.app.silk.security"
# export ARMIS_VIPR_TOKEN="your-pre-obtained-jwt-token"
```

#### Option 2: Edit `examples/bootstrap.php` Directly
Open `examples/bootstrap.php` and replace the placeholder values directly with your credentials:

```php
$clientId = 'YOUR_CLIENT_ID'; // Replace with actual Client ID
$clientSecret = 'YOUR_CLIENT_SECRET'; // Replace with actual Client Secret
```

---

## 📂 Scripts Directory

| Filename | Description | How to Run |
| :--- | :--- | :--- |
| **`01_authenticate.php`** | Demonstrates manual login with client credentials to get a JWT token. | `php examples/01_authenticate.php` |
| **`02_list_assets.php`** | Shows how to paginate and retrieve assets using offset-based pagination. | `php examples/02_list_assets.php` |
| **`03_search_assets.php`** | Performs search for assets using active filter criteria. | `php examples/03_search_assets.php` |
| **`04_manage_users.php`** | Lists users using offset-based pagination. | `php examples/04_manage_users.php` |
| **`05_export_reports.php`** | Triggers a data export report run. | `php examples/05_export_reports.php` |
| **`06_jobs_status.php`** | Demonstrates how to check status of background jobs. | `php examples/06_jobs_status.php` |
| **`07_custom_reports.php`** | Lists scheduled custom reports. | `php examples/07_custom_reports.php` |

---

## 🚀 Running the Examples

You can run any script from the package root directory using the command line:

```bash
php examples/07_custom_reports.php
```

Each script will output exactly and only the raw, single-line JSON string returned by the API.
