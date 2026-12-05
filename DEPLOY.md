# Deploying Falconova Sales CRM to Dokploy

This app is a Perfex-based CRM (CodeIgniter 3, PHP 8.2). There are two ways to
run it in Dokploy:

- **Option 1 - Compose (easiest):** deploy `docker-compose.yml`, which starts
  the app **and** MySQL together with persistent volumes. Jump to
  "Compose deployment" below.
- **Option 2 - Dockerfile + managed DB:** build the app from the `Dockerfile`
  and provision a separate Dokploy MySQL service. Steps 1-6 below.

---

## Compose deployment (Option 1)

1. Create a new Dokploy **Compose** service from the GitHub repo
   `jaykakarla-dev/falconova-sales` (branch `main`). It auto-detects
   `docker-compose.yml`.
2. In **Environment**, set (see `.env.example`):
   `APP_BASE_URL`, `APP_ENC_KEY`, `APP_DB_USERNAME`, `APP_DB_PASSWORD`,
   `APP_DB_ROOT_PASSWORD`, `APP_DB_NAME`.
3. In **Domains**, add `sales.falconova.com` -> service `app`, port `80`,
   enable HTTPS.
4. Deploy. Then import the DB into the `db` service (see "Import the database").

---

## Dockerfile + managed DB (Option 2)

## 1. Create the database service

1. In Dokploy, create a new **Database â†’ MySQL** (8.x) or **MariaDB** (10.6+).
2. Set:
   - Database name: `sales_falconova`
   - User: `falconova`
   - Password: a strong password (save it)
3. Deploy it. Note the **internal host name** Dokploy assigns (used as
   `APP_DB_HOSTNAME`, e.g. `falconova-db`).

## 2. Create the application

1. New **Application** â†’ source **GitHub** â†’ repo
   `jaykakarla-dev/falconova-sales`, branch `main`.
2. Build type: **Dockerfile** (auto-detected from the repo root).
3. Deploy port: **80**.

## 3. Set environment variables

In the app's **Environment** tab, add (see `.env.example`):

```
APP_BASE_URL=https://sales.falconova.com/
CI_ENV=production
APP_ENC_KEY=
APP_DB_HOSTNAME=<db internal host>
APP_DB_USERNAME=falconova
APP_DB_PASSWORD=<db password>
APP_DB_NAME=sales_falconova
APP_DB_CHARSET=utf8mb4
APP_DB_COLLATION=utf8mb4_unicode_ci
SESS_DRIVER=files
APP_SESSION_COOKIE_SAME_SITE=Lax
APP_CSRF_PROTECTION=true
```

> Keep `APP_ENC_KEY` identical to the original install or previously encrypted
> data (e.g. saved SMTP/gateway credentials) becomes unreadable.

## 4. Domain + HTTPS

1. In the app's **Domains** tab add `sales.falconova.com`, container port `80`,
   and enable **HTTPS (Let's Encrypt)**. Dokploy's Traefik proxy terminates TLS.
2. Point a DNS **A record** for `sales.falconova.com` at your Dokploy server IP.

## 5. Import the database

The repo intentionally does **not** contain the SQL dump (it holds real
customer data). Import it into the Dokploy MySQL service once:

- Use Dokploy's DB console / an SSH tunnel / Adminer, then import the
  `2025-...backup.sql` dump, or run:

```bash
mysql -h <db host> -u falconova -p sales_falconova < backup.sql
```

## 6. Deploy

Click **Deploy**. On success, browse to:

- Admin:    `https://sales.falconova.com/admin`
- Customer: `https://sales.falconova.com/customer/login`

## Persistent storage (recommended)

Add Dokploy **Volume Mounts** so uploads and sessions survive redeploys:

| Container path                | Purpose            |
|-------------------------------|--------------------|
| `/var/www/html/uploads`       | Uploaded files     |
| `/var/www/html/temp`          | Sessions / temp    |

## Notes

- The app trusts `APP_BASE_URL` for generating links, so all URLs render as
  `https://sales.falconova.com/...` behind the proxy.
- To temporarily see errors, set `CI_ENV=development` and redeploy.
