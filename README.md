# Beehive application starter

An editable Laravel 13 application composed from released Beehive packages.
Use PHP 8.5 with PDO SQLite, Composer 2, and Node 24.

## Local setup

Run `composer install`, copy `.env.example` to `.env` if needed, and run
`php artisan key:generate` once. Create an empty `database/database.sqlite`
if the file does not exist. Set `DB_DATABASE` to its absolute path if you
use a different file.

Run these commands in order against the fresh local database:

```sh
php artisan vendor:publish --tag=permission-migrations
php artisan vendor:publish --tag=sanctum-migrations
php artisan migrate
php artisan vendor:publish --tag=access-control-migrations
php artisan vendor:publish --tag=user-management-migrations
php artisan migrate
php artisan vendor:publish --tag=sample-tasks-migrations
php artisan migrate
php artisan user-management:schema:validate
php artisan platform:permissions:sync
npm ci
npm run build
php artisan serve
```

Keep the published migrations under source control once your application adopts
them. Subsequent deployments run migrations and synchronize permissions.
Navigation is assembled from installed packages at runtime.

There is no seeded account. Supply a real local account through your host's
trusted provisioning process, then run
`php artisan platform:access:bootstrap --user-id=<existing-id>` as a trusted
operator. This grants the Access Control management abilities. Assign any
additional application permissions explicitly. Test first in a disposable database.

## Removing or extending capabilities

Remove Sample Tasks UI before removing Sample Tasks, or remove both in one
Composer transaction with `composer remove vnrlabs/sample-tasks-ui vnrlabs/sample-tasks`.
Remove any host-specific task configuration or references and rebuild the assets.
Protected navigation follows the installed modules and the current grants.
Retain previously applied migrations and task data unless you have a separate
reviewed data migration plan. Confirm that dependent packages have also been
removed before removing shared packages such as UI Shell or User Management.

For a new domain, use Sample Tasks as a reference for package-owned services,
migrations, permission contribution and authorization. Put browser pages in a
separate UI adapter and register their navigation with UI Shell.
