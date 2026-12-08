<?php

use Illuminate\Database\Capsule\Manager;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Facade;
use Yazan\DataTable\Mysql\Eloquent\Eloquent;
use Yazan\DataTable\Mysql\QueryBuilder\QueryBuilder;

require $argv[1] ?? __DIR__ . '/../vendor/autoload.php';

$packageLoader = new Composer\Autoload\ClassLoader();
$packageLoader->addPsr4('Yazan\\DataTable\\', __DIR__ . '/../src');
$packageLoader->register(true);

$database = new Manager();
$database->addConnection(['driver' => 'sqlite', 'database' => ':memory:']);
$database->bootEloquent();
$database->setAsGlobal();
$container = Illuminate\Container\Container::getInstance();
$container->instance('db', $database->getDatabaseManager());
Facade::setFacadeApplication($container);
$container->instance('translator', new Illuminate\Translation\Translator(new Illuminate\Translation\ArrayLoader(), 'en'));
$database->schema()->create('grid_records', function ($table) {
    $table->increments('id');
    $table->string('name');
    $table->integer('category');
});
$database->table('grid_records')->insert([
    ['name' => 'Zero 0', 'category' => 0],
    ['name' => 'Excluded 0', 'category' => 1],
    ['name' => 'Another', 'category' => 0],
]);

class GridRecord extends Model
{
    protected $table = 'grid_records';
}

class RecordGrid
{
    use Eloquent;

    protected $model = GridRecord::class;
    protected $searchColumns = ['normal' => ['name']];
    protected $sortColumn = 'name';
    protected $sortDirection = 'desc';
}

class QueryRecordGrid
{
    use QueryBuilder;

    protected $model = GridRecord::class;
    protected $searchColumns = ['name', 'id'];

    protected function setCustomQuery()
    {
        $this->runCustomQuery(function ($query) {
            $query->where('category', 0);
        });
    }
}

$container->instance('request', Request::create('/', 'POST', [
    'search' => '0',
    'select' => [['type' => 'normal', 'searchColumn' => 'category', 'value' => 0]],
    'sort' => ['column' => 'name', 'sortDir' => 'asc'],
]));

foreach ([new RecordGrid(), new QueryRecordGrid()] as $grid) {
    for ($run = 0; $run < 2; $run++) {
        $result = $grid->render();
        if (array_column($result['data'], 'name') !== ['Zero 0']) {
            throw new RuntimeException('The grid must retain zero filters and support repeated rendering.');
        }
    }
}
echo "Both grid entry points passed.\n";
