# Laravel Datatable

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

## Testing

Run `composer install` and `composer test` with PHP and PDO SQLite enabled.
