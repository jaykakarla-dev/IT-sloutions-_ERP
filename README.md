# Falconova Sales CRM

[**Try the live ERP demo**](https://it-sloutions--erp.falconova.workers.dev/) · [Access by role](#choose-your-entrance) · [Sign-ins and document views](#who-signed-in-and-what-did-they-see) · [Sales walkthrough](#walk-through-a-sale)

Falconova Sales helps a service team follow a customer from the first enquiry to a paid invoice, delivered project and support history. It combines a staff workspace, a customer portal and an Android WebView client built around Perfex CRM and CodeIgniter 3.

**First visit** · Choose **Open demo** to enter as **Visitor** (`visitor@example.com`). Start with a sample customer, find an invoice and compare the payment with the balance due. No personal login is needed. The hosted preview uses temporary data and simulated administrative controls.

**For developers and operators** · [Connectivity and source map](#how-the-application-works) · [Private setup](#run-a-private-installation) · [Data safety](#data-and-access) · [Customization](#customization) · [Roadmap](#roadmap) · [Release checks](#release-checks)

## Choose your entrance

[![Visitor demo, private staff sign-in and customer portal with their access rules](docs/diagrams/access.svg)](docs/diagrams/access.svg)

| If you are… | Start here | What you can do |
| --- | --- | --- |
| A visitor evaluating the ERP | [Open demo](https://it-sloutions--erp.falconova.workers.dev/) → **Open demo** | Explore the dashboard, sample customers, sales, projects and settings as **Visitor**. Use fictional details. |
| A sales representative | `/admin` on your organization’s installation | Work on assigned leads, estimates and invoices within staff permissions. |
| A finance or delivery team member | `/admin` | Review permitted payments, credit notes and expenses, or follow projects, tasks and tickets. |
| A full administrator | `/admin` → **Setup** or **Utilities** | Configure access and modules, review the Activity Log and manage staff. Use a named account for each administrator. |
| A customer contact | `/customer/login` | Open the linked customer’s portal and the documents, projects or support conversations that the contact is allowed to access. |
| A mobile staff member | [Android client](android-app/README.md) | Use the configured HTTPS staff site in a WebView. The existing staff account determines access. Check the configured site before building an APK. |

The job titles above illustrate a typical team. Your administrator defines the actual roles. **What shows in the menu, what an account can open and what it can change are separate questions.** Check the specific record and action before granting more access.

### Who can see the same invoice?

A salesperson creates an invoice for Cedar Studio. A colleague is the assigned sales agent. A customer contact wants a copy.

- **Staff workspace.** The [invoice access rule](application/helpers/invoices_helper.php) checks full invoice viewing rights, ownership under `view_own`, or assignment when the setting for assigned invoices is enabled. Someone who can see a record may still lack edit or delete rights.
- **Customer portal.** The [customer invoice list](application/controllers/Clients.php) checks the contact’s invoice permission and scopes results to the signed-in customer. Two contacts at one business can have different permissions.
- **Shared document.** An [invoice link](application/controllers/Invoice.php) has its own access rules. Require sign-in for confidential invoices, review the recipient and keep the full link private. Removing a portal menu item alone does not protect a shared link.

Review [staff permissions](application/helpers/admin_helper.php), [contact permissions](application/helpers/clients_helper.php) and [role management](application/controllers/admin/Roles.php) together when troubleshooting a mismatch.

## Who signed in and what did they see?

[![Where to find sign-in events, last login, staff activity and recorded invoice views](docs/diagrams/activity.svg)](docs/diagrams/activity.svg)

The steps below apply to a **private installation**. The public demo uses a sample identity. A visitor’s real name cannot be inferred from the shared display name, a document view or an IP address.

### Check a sign-in

1. Sign in as a full administrator. Open **Utilities → Activity Log** (`/admin/utilities/activity_log`). Choose the date of interest and check the installation’s time zone.
2. Look for **User Successfully Logged In**. Read the account ID and the **Is Staff Member** flag in the event description. **Yes** identifies a staff ID. **No** identifies a contact ID. These are separate ID lists, so the same number can refer to two different accounts.
3. Match a staff ID to **Setup → Staff** or a contact ID to the customer’s **Contacts** list. Check **Last Login**. On desktop, hover over the relative time to see the timestamp. A newer login replaces the previous value in that column.
4. Treat a failed, unknown-account or inactive-account attempt separately. An attempt alone does not establish a successful session. Use named accounts and staff two-factor authentication where available.

**Example** · A successful event for account 42 with **Is Staff Member = No** points to contact 42. Check the associated customer before discussing the event. Staff member 42 could be a different person.

The [authentication model](application/models/Authentication_model.php) updates the latest login time and IP and writes a sign-in event. The [Activity Log controller](application/controllers/admin/Utilities.php) restricts the log to administrators. The [staff list](application/views/admin/tables/staff.php) and [contact list](application/views/admin/tables/contacts.php) show the latest login. The [admin controller](application/core/AdminController.php) updates staff activity during requests, so **Last Active** can change during an existing session. It cannot establish who is watching a screen right now.

### Check a document view

Open **Sales → Invoices**, select an invoice and choose the eye icon labeled **Views Tracking**. The [invoice preview](application/views/admin/invoices/invoice_preview_template.php) displays a date and IP for each recorded view. The [tracking service](application/services/ViewsTracking.php) excludes signed-in staff and suppresses another view of the same document within an hour of the last recorded view.

A view count can therefore be lower than the number of opens. An empty list cannot prove nobody accessed the document. A recorded request cannot prove that a particular person read, accepted or paid it. Check the relevant approval or payment record for those decisions.

> [!CAUTION]
> The activity log is a partial history. It can be cleared, and the application does not provide a complete per-person replay of every page viewed. Restrict log access, set a retention policy and redact email addresses, IPs and private document links before sharing an incident report. Never publish customer logs in this repository.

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

## How the application works

[![From a request to a customer record via PHP 8.2 · CodeIgniter 3 and External MySQL / MariaDB](docs/diagrams/architecture.svg)](docs/diagrams/architecture.svg)

### From a browser click to a saved record

1. Apache sends the request to [index.php](index.php). The [route table](application/config/routes.php) maps the address to a controller.
2. Staff requests enter the [admin controller](application/core/AdminController.php). Customer requests use the customer portal. The relevant controller checks the account and action before loading the record.
3. Models read or update MySQL. Views render HTML, tables or documents. Uploads live separately from database records, so include both in a recovery plan.

```text
Falconova Sales
├── application/
│   ├── config/        Routes, database and session settings
│   ├── controllers/   Staff and customer entry points
│   ├── helpers/       Permissions and document rules
│   ├── models/        Queries and business operations
│   ├── services/      Activity logging, view tracking and integrations
│   └── views/         Screens and document templates
├── modules/           Optional business extensions
├── resources/         Editable frontend sources
├── assets/            Built files served to browsers
├── android-app/       Android wrapper for the staff site
├── uploads/           Persistent attachments
└── temp/              Runtime working files
```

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

[![Proposed rollout from a test installation through permission checks, reconciliation and upgrade rehearsal](docs/diagrams/roadmap.svg)](docs/diagrams/roadmap.svg)

These proposed milestones give each team a way to decide when it is ready to proceed. They are planning suggestions, with no promised release dates.

| Stage | Owner | Evidence to collect |
| --- | --- | --- |
| 1 · Test installation | Operator | Restore a licensed sample database and matching files. Open a known invoice and attachment after a restart. |
| 2 · Access review | Administrator | Use a full admin, a restricted employee and contacts at two fictional companies. Record which screens, documents and exports each can access. |
| 3 · Sales reconciliation | Finance lead | Compare one approved estimate, its invoice, a partial payment and the outstanding balance. Check the same figures in the report. |
| 4 · Upgrade practice | Maintainer | Test extensions, session expiry, the backup dependency and a rollback. Record the version and restore time. |

## Release checks

Run this checklist in an isolated test installation after changes to permissions, billing or deployment. Use synthetic data and test integrations.

- [ ] Sign in with each test role. Confirm a successful login appears in the admin log, a failed attempt stays separate and sign-out ends access.
- [ ] Confirm a restricted employee cannot use the administrator activity log. Verify that customer A cannot see customer B’s records in lists, details, downloads or exports.
- [ ] Check a sample invoice in the staff workspace and customer portal. Compare the expected balance, PDF and recorded view information.
- [ ] Check the dashboard, sidebar and invoice screens on a phone and desktop. Verify the Android wrapper separately on a test device.
- [ ] Restore the database and attachments together. Confirm a previously stored test integration setting can be read with the original encryption key.
- [ ] Run `git diff --check`, lint modified PHP files and verify all README links and diagrams on GitHub. Record the tested version, environment and remaining issues.

## Credits and licensing

Maintained by [Jay Kakarla](https://github.com/jaykakarla-dev) at [Falconova.com](https://falconova.com). Based on Perfex CRM and CodeIgniter. Original vendor notices and licensing continue to apply. Public demo access does not grant redistribution rights.

© 2026 Jay Kakarla for original contributions to this edition. Third-party code, designs and assets retain their respective copyrights.
