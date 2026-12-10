# Contributing

Thanks for helping. Bug reports and pull requests are welcome at
https://github.com/catlynmdm/ecommerce-bundle.

## Before you open a pull request

- One change per pull request, with a short description of what and why.
- Add or update a test when you change behaviour.
- Keep the original copyright headers in existing files. New files get the Catlyn header (see
  `src/Twig/TrackingExtension.php`).
- Contributions are accepted under the GNU General Public License version 3.

## Run the checks locally

You need Docker and a MariaDB or MySQL database for the tests.

```bash
.github/ci/scripts/setup-catlyn-environment.sh          # test app: config, kernel, classes
docker run --rm -it -v "$PWD":/app -w /app catlynmdm/php:8.5 composer install
docker run --rm -it -v "$PWD":/app -w /app catlynmdm/php:8.5 vendor/bin/phpstan analyse

# tests: point CATLYN_TEST_DB_DSN at an empty database
docker run --rm -it -v "$PWD":/app -w /app --network <your-network> \
    -e APP_ENV=test -e CATLYN_TEST=1 -e CATLYN_PROJECT_ROOT=/app \
    -e CATLYN_TEST_DB_DSN=mysql://user:password@db:3306/ecommerce_test \
    catlynmdm/php:8.5 vendor/bin/codecept run -c .
```

CI runs the same steps on every pull request.
