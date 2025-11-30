#!/bin/bash
php -d extension=pdo_sqlite.so -d extension=sqlite3.so vendor/bin/phpunit "$@"

