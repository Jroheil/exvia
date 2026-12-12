#!/usr/bin/env bash
cd "$(dirname "$0")"
exec php artisan serve --host=0.0.0.0 --port=8015
