<?php


namespace Yazan\DataTable\Mysql\Eloquent;


use Illuminate\Support\Facades\DB;

class Order
{
    protected $model;
    protected $namespace;
    protected $sortColumn;
    protected $sortDirection;

    public function __construct($model, $namespace, $sortColumn = 'id', $sortDirection = 'asc')
    {
        $this->model = $model;
        $this->namespace = $namespace;
        $this->sortColumn = $sortColumn;
        $this->sortDirection = $sortDirection;


    }

    /*
        * select: {
        * Admins: {
        * type: relational
        * table: "admins",
        * foreign_key: created_by,
        * value: 1,
        * },
        * Places: {
        * type: normal
        * column:'id'
        * value: 1
        * }
        * }
        * */

    public function normal($order)
    {

        $this->model->orderBy($order['column'] ?? $this->sortColumn, $order['sortDir'] ?? $this->sortDirection);

    }

    public function relational($order)
    {
        $table = $order['table'];
        $column = $order['column'];
        $foreignKey = $order['foreign_key'] ?? '';
        $modelTable = app($this->namespace)->getTable();
        $subQuery = DB::table($table)->select($column)->whereColumn("$table.id", "$modelTable.$foreignKey");


        $this->model->orderBy($subQuery, $order['sortDir'] ?? $this->sortDirection);


    }

    public function translatable($order)
    {

        $this->model->orderByTranslation($order['column'] ?? $this->sortColumn, $order['sortDir'] ?? $this->sortDirection);

    }
}
