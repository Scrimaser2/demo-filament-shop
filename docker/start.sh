#!/bin/sh
set -eu

php artisan app:prepare-deployment
exec php artisan octane:frankenphp --host=0.0.0.0 --port=80
