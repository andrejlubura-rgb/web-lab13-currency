# Currency converter

![CI](https://github.com/andrejlubura-rgb/web-lab13-currency/actions/workflows/ci.yml/badge.svg)

**Live:** https://web-lab13-currency-9p7t.onrender.com

Converts an amount between EUR, USD, GBP, CHF and JPY with rates from the Frankfurter API,
fetched by our own endpoint `api/convert.php`.

## Run it locally

```bash
composer install
php -S localhost:8000 -t public      # open http://localhost:8000
vendor/bin/phpunit                   # the unit tests
```

## How it is deployed

- GitHub Actions (`.github/workflows/ci.yml`) runs the tests on every push to `main` and on every pull request.
- Render builds the `Dockerfile` and deploys `main` only after the CI checks are green (*Auto-Deploy: After CI Checks Pass*).
- `/api/health.php` shows which commit is live.

## Red run (not deployed)

https://github.com/andrejlubura-rgb/web-lab13-currency/actions/runs/52763956212
