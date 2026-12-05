# Contributing & Development Workflow

This project uses a **feature-branch + pull-request** workflow. `main` is the
protected, always-deployable branch — do not commit to it directly.

## Branch naming

Create a branch off the latest `main` for every change:

```bash
git checkout main
git pull origin main
git checkout -b <type>/<short-description>
```

Use one of these prefixes:

| Prefix      | Use for                                        |
| ----------- | ---------------------------------------------- |
| `feat/`     | New features                                   |
| `fix/`      | Bug fixes                                       |
| `chore/`    | Tooling, config, dependencies, housekeeping    |
| `refactor/` | Code restructuring with no behavior change     |
| `docs/`     | Documentation only                             |
| `security/` | Security hardening                             |

Example: `feat/project-time-insights`, `fix/invoice-pdf-total`.

## Commit messages

Follow Conventional Commits: `<type>: <imperative summary>`.

```
feat: add per-project time insights with CSV export
fix: correct expense tax2-only uninitialized total
security: add HTTP security headers and idle session timeout
```

Keep each commit focused on one logical change so it can be reviewed or
reverted independently.

## Before you open a PR

Run the same checks used throughout this repo and make sure they are clean:

- **PHP lint** on every changed PHP file:
  ```bash
  php -l path/to/file.php
  ```
- **Editor diagnostics** — resolve real errors (pre-existing analyzer
  false positives on runtime view variables such as `$project` can be
  ignored, but do not add new ones).
- **Whitespace check:**
  ```bash
  git diff --check
  ```
- **UI changes** — verify in the browser at the relevant page and confirm
  there are **no console errors**, no horizontal scroll on mobile widths
  (test 1440, 768, 390 and 320px), and that `prefers-reduced-motion` is
  respected.
- Remove any temporary test scripts or artifacts before committing.

## Opening the pull request

```bash
git push -u origin <your-branch>
```

Then open a PR against `main` (GitHub prints a ready-to-use link after the
push), fill in the template, and request review. Squash-merge once approved
and CI (if configured) is green. Delete the branch after merge.

## Security notes

- Never commit real secrets. Use environment variables (see `.env.example`).
- Flag any change that touches authentication, sessions, cookies, headers,
  or infrastructure in the PR description.
