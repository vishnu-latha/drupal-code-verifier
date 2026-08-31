# Usage Guide — Drupal Code Verifier

Automated Drupal code verification via **PHPCS** (Drupal + DrupalPractice), **PHPStan** (drupal), and **PHP lint**, wired up through GitHub Actions.

---

## 📦 What This Repo Does

On every push / pull request, this project runs:

| Check | Tool | Standard / Level |
|-------|------|------------------|
| Coding standards | `phpcs` | `Drupal`, `DrupalPractice` |
| Static analysis  | `phpstan` | Drupal (`phpstan-drupal`) |
| Syntax check     | `php -l` | PHP lint on all `.php`/`.module`/`.inc`/`.install`/`.theme` files |

---

## 🚀 Quick Start

### 1. Add your Drupal code
Place your custom modules/themes under a path such as:

```
web/modules/custom/
web/themes/custom/
```

### 2. Trigger the workflow
Push to `main` or open a pull request — GitHub Actions will run all three checks automatically.

### 3. Review results
Check the **Actions** tab in GitHub for detailed reports per job.

---

## 🛠️ Local Setup

Run the same checks locally before pushing.

### Install dependencies
```bash
composer require --dev \
  squizlabs/php_codesniffer \
  drupal/coder \
  phpstan/phpstan \
  mglaman/phpstan-drupal
```

### Register the Drupal coding standard
```bash
./vendor/bin/phpcs --config-set installed_paths vendor/drupal/coder/coder_sniffer
```

### Run checks
```bash
# Coding standards
./vendor/bin/phpcs --standard=Drupal,DrupalPractice \
  --extensions=php,module,inc,install,test,profile,theme \
  web/modules/custom web/themes/custom

# Static analysis
./vendor/bin/phpstan analyse web/modules/custom web/themes/custom

# Lint
find web/modules/custom web/themes/custom \
  -type f \( -name '*.php' -o -name '*.module' -o -name '*.inc' \
  -o -name '*.install' -o -name '*.theme' \) \
  -exec php -l {} \;
```

---

## ⚙️ Configuration

### `phpcs.xml`
Customize which paths, extensions, or rules to include/exclude.

### `phpstan.neon`
```neon
includes:
    - vendor/mglaman/phpstan-drupal/extension.neon
parameters:
    level: 2
    paths:
        - web/modules/custom
        - web/themes/custom
```

---

## 🧩 Extending

- **Bump PHPStan level** (0 → 9) in `phpstan.neon` for stricter analysis.
- **Add PHPCS excludes** for legacy code that shouldn't be linted yet.
- **Cache Composer** in the workflow for faster CI runs.

---

## 🐛 Troubleshooting

| Symptom | Fix |
|--------|-----|
| `ERROR: the "Drupal" coding standard is not installed` | Re-run the `installed_paths` command above. |
| PHPStan complains about unknown Drupal services | Ensure `phpstan-drupal` is included in `phpstan.neon`. |
| Workflow skips your files | Verify paths and extensions in `phpcs.xml`. |

---

## 📄 License

See repository for license details.
