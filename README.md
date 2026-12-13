# Falconova Sales CRM

[**Open the live demo**](https://it-sloutions--erp.falconova.workers.dev/) · [Walk through a sale](#walk-through-a-sale) · [Architecture](#how-the-application-works) · [Setup](#run-a-private-installation) · [Safety](#data-and-access) · [Customization](#customization) · [Roadmap](#roadmap)

Falconova Sales helps service teams follow a customer from the first enquiry through an estimate, invoice, project and support ticket. It’s a PHP application based on Perfex CRM and CodeIgniter 3, with a staff workspace, a customer portal and an Android WebView client.

> [!TIP]
> Choose **Open demo** to enter as **Visitor** (`visitor@example.com`). No personal account is needed. The hosted preview uses sample records and temporary visitor changes. Administrative controls are simulated. A fresh installation uses your own staff and customer accounts.

## Walk through a sale

[![From an enquiry to an open balance. Balance due  /  ₹30,000 billed − ₹12,000 received = ₹18,000 outstanding.](docs/diagrams/workflow.svg)](docs/diagrams/workflow.svg)

Imagine a design studio preparing a website proposal for a fictional customer, **Cedar Studio**. Follow one record across departments. If the preview presents a sample form, use an existing example to inspect the next step.

| Step | Where to go | What to check |
| --- | --- | --- |
| 1. Qualify the enquiry | **Leads** | Find a sample lead. Review the source, assigned owner and next follow-up. Search for a matching customer before converting. |
| 2. Agree on scope | **Customers**, then **Sales → Estimates** | Open the customer, then find or prepare an estimate for that customer. Review line items, tax, validity and total. |
| 3. Bill the work | **Sales → Invoices** | In a staff installation, convert an accepted estimate to an invoice. Compare customer, currency and total before issuing it. |
| 4. Reconcile payment | **Sales → Payments** | Match the payment to the invoice and check the balance. On a ₹30,000 invoice, a ₹12,000 payment leaves ₹18,000 due before credits. |
| 5. Deliver and support | **Projects**, **Tasks**, **Support** | Check the customer linked to the project, assign a task and review the support history. |

**Daily routine.** Sales staff can start with leads due for follow-up. Finance can filter unpaid invoices before reviewing individual payments. Project leads can work from tasks by assignee and deadline. At month end, use the same customer, dates and currency when reconciling payments with reports.

**Preview boundaries.** Try the sidebar, reports, module shortcuts and **Settings** with fictional values. Keep real contact details, contracts, credentials, attachments and payment information out of the preview. Simulated changes can reset. A preview of an email, payment or backup does not establish that a provider received it.

## Who uses which area?

| Audience | Entry point on a private installation | Typical work |
| --- | --- | --- |
| Sales, delivery and finance staff | `/admin` | Leads, proposals, estimates, invoices, payments, credit notes, expenses, projects and tasks |
| Customer contacts | `/customer/login` | Review the documents, projects and support conversations shared with that contact |
| Administrators | **Setup** and **Settings** in the staff workspace | Staff, roles, custom fields, currencies, taxes, email templates and modules |
| Mobile staff | [Android client](android-app/README.md) | Use the configured HTTPS staff site in a WebView, attach files and download documents |

Available actions depend on the role, contact permissions and enabled modules. The Android wrapper targets a configured site. Review its destination before building an APK for a different installation.

## How the application works

[![From a request to a customer record via PHP 8.2 · CodeIgniter 3 and External MySQL / MariaDB](docs/diagrams/architecture.svg)](docs/diagrams/architecture.svg)

An estimate conversion starts in the [estimates controller](application/controllers/admin/Estimates.php). The [estimate model](application/models/Estimates_model.php) handles the conversion. When changing that workflow, check both the original estimate and the resulting invoice, including what the customer can see.

| Repository path | Responsibility |
| --- | --- |
| [application/controllers/admin](application/controllers/admin) and [application/views/admin](application/views/admin) | Staff actions, forms, dashboards, settings and tables |
| [application/controllers/Clients.php](application/controllers/Clients.php) and [routes](application/config/routes.php) | Customer-facing pages and URL mappings |
| [application/models](application/models) and [services](application/services) | Business rules, queries and integrations |
| [application/hooks](application/hooks) and [modules](modules) | Application events, session handling and extensions such as goals, surveys, accounting and backup |
| [resources](resources), [assets](assets) and [webpack.mix.js](webpack.mix.js) | Frontend sources, distributed assets and the build configuration |
| [Dockerfile](Dockerfile) and [docker-compose.yml](docker-compose.yml) | PHP 8.2 with Apache, runtime settings and persistent storage |

## Run a private installation

**Prerequisites** · Docker with Compose, a reachable MySQL or MariaDB instance and a compatible, licensed application database. This repository omits customer dumps. An empty database by itself will not produce a working CRM.

> [!IMPORTANT]
> The current [Compose file](docker-compose.yml) starts **only the PHP application**. Supply the database separately. The older bundled-database example and repository name in [DEPLOY.md](DEPLOY.md) differ from this checkout. Use this repository and the managed database instructions.

1. Prepare an isolated database with the correct schema and synthetic records for testing. Use a dedicated database user. Keep any SQL export outside the checkout and Docker build context.
2. Use [.env.example](.env.example) as a list of variable names. Set `APP_BASE_URL` with a trailing slash, `APP_DB_HOSTNAME`, `APP_DB_NAME`, `APP_DB_USERNAME`, `APP_DB_PASSWORD` and `APP_ENC_KEY` through the deployment environment. Override the site-specific defaults. Keep secrets outside the Docker build context. For a new installation, generate a random, persistent encryption key of at least 32 characters. For an existing one, preserve its original key.
3. Configure a reverse proxy to reach service `app` on port `80`, with HTTPS at the public address. Compose exposes the internal port only. Set `CI_ENV=production` for the deployed application.
4. From the root of a clean checkout with the environment configured, validate and start the service.

```sh
docker compose config --quiet
docker compose up -d --build
docker compose ps
```

5. Test staff sign-in and customer sign-in separately. Open a sample invoice from each side, confirm the customer sees only their documents and check an upload after a restart.

Keep the volumes for `/var/www/html/uploads` and `/var/www/html/temp`. Back up the external database and uploads together. Store the encryption key separately and verify a restore on an isolated instance.

**Common setup issues**

| Symptom | First check |
| --- | --- |
| A directory or forbidden page appears | Send the request to the PHP/Apache service. A static file host cannot execute the PHP entry point. |
| Login redirects to another site | Compare `APP_BASE_URL`, the proxy’s HTTPS handling and the actual domain. |
| The application reports missing tables | Verify the selected database and the imported schema version before running migrations. |
| Previously saved integration settings fail | Verify that the deployment still uses the original `APP_ENC_KEY`. |

## Data and access

- **Separate duties.** Grant access by task. A salesperson may prepare estimates without managing staff, exports, gateways or backups. Test each workflow with a restricted staff account and a separate customer contact.
- **Protect sessions.** Review [application settings](application/config/app-config.php), [security headers](application/hooks/SecurityHeaders.php) and the [idle-session guard](application/hooks/SessionGuard.php). Keep HTTPS, secure cookies and CSRF protection enabled. Review route exceptions when adding integrations.
- **Control outbound effects.** In staging, use a test mailbox and sandbox payment accounts. Disable scheduled messages until recipients and templates are verified. Restrict access to logs, uploaded files and backups.
- **Check dependencies.** The backup module applies a [Flysystem 1.x validation fix](modules/backup/apply-flysystem-fix.php) through its [Composer scripts](modules/backup/composer.json). The upstream version can still appear in audits. Review the installed patch and any remaining findings before rollout.

## Customization

| Need | Recommended starting point | How to verify it |
| --- | --- | --- |
| Track a sales region | Add a custom field and adjust the relevant staff permissions. | Reopen a record as two roles and check the intended reports. |
| Change the interface | Update the relevant view or theme and rebuild changed assets with `npm ci` and `npm run build`. | Check narrow screens, printed invoices and the customer portal. |
| Add an approval stage | Use a module and [hooks](application/helpers/core_hooks_helper.php). Enforce authorization on the server. | Test approval, rejection, a repeated request and an account without permission. |
| Connect another system | Put provider-specific logic in a service or module. Store secrets in the environment. | Replay a test event and confirm a single payment or task exists. |

Keep vendor changes small so future upgrades remain reviewable. Follow the [branch and review guide](CONTRIBUTING.md). Run `git diff --check`, lint changed PHP files with `php -l` and exercise the affected roles on test data.

## Roadmap

Proposed priorities for a team adopting this edition:

1. **Repeatable onboarding** — document a licensed, anonymized database fixture and verify a clean restore without customer information.
2. **Workflow regression tests** — cover lead conversion, estimate totals, partial payments, credit notes and contact visibility.
3. **Extension maintenance** — review module compatibility and the backup dependency before each upgrade. Rehearse rollback with a database and uploads restored together.

## Credits and licensing

Maintained by [Jay Kakarla](https://github.com/jaykakarla-dev) at [Falconova.com](https://falconova.com). Based on Perfex CRM and CodeIgniter. Original vendor notices and licensing continue to apply. Public demo access does not grant redistribution rights.

© 2026 Jay Kakarla for original contributions to this edition. Third-party code, designs and assets retain their respective copyrights.
