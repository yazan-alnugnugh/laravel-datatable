# Laravel Datatable

[![Documentation](https://img.shields.io/badge/documentation-GitHub%20Pages-2854a5)](https://yazan-alnugnugh.github.io/laravel-datatable/)
[![GitHub tag](https://img.shields.io/github/v/tag/yazan-alnugnugh/laravel-datatable?sort=semver&label=GitHub%20tag)](https://github.com/yazan-alnugnugh/laravel-datatable/tags)
[![Build and tests](https://github.com/yazan-alnugnugh/laravel-datatable/actions/workflows/laravel.yml/badge.svg)](https://github.com/yazan-alnugnugh/laravel-datatable/actions/workflows/laravel.yml)
[![Packagist version](https://img.shields.io/packagist/v/yazan/laravel-datatable)](https://packagist.org/packages/yazan/laravel-datatable)
[![Packagist downloads](https://img.shields.io/packagist/dt/yazan/laravel-datatable)](https://packagist.org/packages/yazan/laravel-datatable)
[![MIT license](https://img.shields.io/badge/license-MIT-slate)](https://github.com/yazan-alnugnugh/laravel-datatable/blob/master/LICENSE)

[Documentation and interactive playground](https://yazan-alnugnugh.github.io/laravel-datatable/)

Build searchable, sortable, paginated Laravel grids. Return the paginator as JSON for your own frontend or integrate with [Vue Datatable](https://github.com/yazan-alnugnugh/vue-datatable).

## Installation

```sh
composer require yazan/laravel-datatable
```

## Usage

```php
use App\Models\Product;
use Yazan\DataTable\Mysql\Eloquent\Eloquent;

class ProductGrid
{
    use Eloquent;

    protected $model = Product::class;
    protected $searchColumns = ['normal' => ['name']];
    protected $sortColumn = 'name';
    protected $sortDirection = 'asc';
}
```

In your controller, authorize the request and return:

```php
return response()->json(['collection' => (new ProductGrid())->render()]);
```

The grid reads `search`, `perPage`, `page`, and these structured inputs:

| Input | Example |
| --- | --- |
| `sort` | `{"type":"normal","column":"name","sortDir":"asc"}` |
| `select` | `[{"type":"normal","searchColumn":"category_id","value":0}]` |

Validate page size and authorize all requested columns, relations and tables in the controller before calling `render()`. Select identifiers from server-owned allowlists. Add tenant or visibility constraints in `setCustomQuery()` by calling `$this->runCustomQuery($callback)`.

Use `Yazan\DataTable\Mysql\QueryBuilder\QueryBuilder` for joined tables. Its `$searchColumns` is a flat list of SQL column names. For Eloquent, use `$with` to eager-load relations. The `translatable` and `translatableRelations` search and filter modes require compatible translation methods on the models. Define `reMapping()` and call `$this->mapping($callback)` to transform each returned row.

## Upgrade

The 2.2 release adds Laravel 13 support. It keeps the existing grid traits, request fields, and paginator response used by 2.1. The package has no database migrations.

1. Start on a branch and keep the deployed build, `composer.json`, and `composer.lock` for rollback.
2. For a package-only upgrade, update the package constraint and preview Composer's changes before applying them.

```sh
composer require "yazan/laravel-datatable:^2.2" --no-update
composer update yazan/laravel-datatable --with-all-dependencies --dry-run
composer update yazan/laravel-datatable --with-all-dependencies
composer show yazan/laravel-datatable
```

3. On staging, call your existing grid endpoints with the same request before and after the update. Compare row IDs and totals, check pagination links and sorting, and test zero-valued filters, joined columns, mapped rows, and any custom authorization scopes.
4. Deploy the tested lockfile with `composer install`. If the package needs to be rolled back, redeploy the previous application build and lockfile.

If you are also moving the application from Laravel 12 to 13, use PHP 8.3 or later and review the framework's breaking changes. Update the application's Laravel dependencies and this package constraint on the same branch, then resolve and test the full dependency set before deploying. [Laravel 13 upgrade guide](https://laravel.com/docs/13.x/upgrade)

### From Laravel Datatable 1.x

- Replace subclasses of `Yazan\DataTable\DataGrid` with a grid class that uses `Yazan\DataTable\Mysql\Eloquent\Eloquent`. Keep your model class in `$model` and change a flat list such as `['name']` to `['normal' => ['name']]`. Multiple Eloquent `normal` fields now match with AND. Test multi-column searches that previously matched with OR.
- Send relationship filters under `select`. For example, send `{"type":"relational","relation":"category","searchColumn":"id","value":7}` in the `select` array. Validate allowed identifiers at the endpoint. A `reMapping()` method enables mapping automatically, so remove or rename it when mapping was previously disabled by `$isMapping`.
- Read the request contract before switching your frontend and backend together.


## Testing

Run `composer install` and `composer test` with PHP and PDO SQLite enabled. CI tests Laravel 12 and Laravel 13.
