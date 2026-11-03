# FraudGuard

FraudGuard is a self-contained prototype of the AI-driven digital payment fraud detection system described in `project_requirement.md`.

It includes:

- Separate HTML pages in `frontend/` for overview, case queue, scoring, data ingestion, reports, model registry, settings, audit trail, and login, with shared CSS/JavaScript behavior.
- Session login with role-based access: administrator and fraud analyst accounts see the pages and governance actions available to them.
- A data-ingestion page that accepts `.csv` and `.xlsx` uploads, validates and scores each row, reports row-level errors, and provides a ready-to-use template plus sample file.
- A pure PHP 8 OOP backend in `backend/` with a small route layer, PDO/MySQL persistence, configurable approve/review/decline thresholds, case decisions, reporting, audit logging, and model versioning.
- A Python scoring adapter that returns a probability and top contributing features for every scored transaction.
- A dependency-free retraining command plus `python/requirements.txt` for the full pandas/scikit-learn/XGBoost/SMOTE/SHAP research environment.

## Run locally

```bash
cd /Users/macbook/Desktop/iyin_project

# Python is required because PHP calls the scoring adapter.
python3 --version

# The prototype model has no third-party Python dependencies.
python3 -m py_compile python/model_service.py python/train_model.py python/import_sheet.py

# Create the database once (adjust the MySQL account as needed).
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS fraudguard CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Configure the connection before running the seed script.
export DB_HOST=127.0.0.1
export DB_PORT=3306
export DB_NAME=fraudguard
export DB_USER=root
export DB_PASSWORD='your-mysql-password'

php backend/scripts/seed.php
php -S 127.0.0.1:8080 backend/index.php
```

Open <http://127.0.0.1:8080>.

### Optional full Python ML environment

Install the research dependencies only if you are replacing the default dependency-free adapter with the full pandas/scikit-learn/XGBoost/SMOTE/SHAP pipeline:

```bash
python3 -m venv python/.venv
source python/.venv/bin/activate       # Windows: python/.venv/Scripts/activate
python -m pip install --upgrade pip
python -m pip install -r python/requirements.txt
php backend/scripts/seed.php
php -S 127.0.0.1:8080 backend/index.php
```

The PHP backend invokes `python3`, so start the PHP server from the activated virtual environment when using the optional packages.

The seed script creates the MySQL tables and demo data with a production model, settings, sample transactions, and review cases. It is safe to run again; it will not duplicate demo data.

The backend reads `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`, and optional `DB_CHARSET` environment variables. Defaults are `127.0.0.1`, `3306`, `fraudguard`, `root`, an empty password, and `utf8mb4` respectively.

Demo logins:

- Administrator: `iyinola1` / `admin123`
- Fraud analyst: `iyinola2` / `analyst123`

The upload template is available inside the Data ingestion page. The sample file is also available at `frontend/assets/fraudguard-transaction-sample.csv` and can be opened in Excel.

Frontend pages are linked directly through the side menu: `/index.html`, `/queue.html`, `/score.html`, `/ingestion.html`, `/reports.html`, `/models.html`, `/settings.html`, and `/audit.html`.

## API overview

| Endpoint | Purpose |
| --- | --- |
| `POST /api/login` / `POST /api/logout` | Start or end an authenticated session |
| `GET /api/session` | Return the current signed-in user and role |
| `GET /api/dashboard` | Operations metrics, queue preview, trend, production model |
| `GET /api/cases` | Filterable analyst queue |
| `GET /api/cases/{id}` | Transaction, score, explanation, and case history |
| `POST /api/cases/{id}/decision` | Record legitimate, fraud, or escalation feedback |
| `POST /api/transactions/score` | Validate, feature-engineer, score, and decide a transaction |
| `POST /api/import` | Parse CSV/XLSX rows and score them through the transaction pipeline |
| `GET /api/import/template` | Download the Excel-compatible CSV template |
| `GET/PATCH /api/settings` | Read or update decision thresholds |
| `GET /api/reports` | Performance summary for the reporting period |
| `GET /api/models` | Model registry |
| `POST /api/models/retrain` | Run the Python retraining artifact and deploy a new version |
| `GET /api/audit` | Review audit events |

The default model adapter is intentionally dependency-free so the prototype works immediately. Install the packages in `python/requirements.txt` and replace the adapter artifact with the full experimental pipeline when moving toward production research validation.

