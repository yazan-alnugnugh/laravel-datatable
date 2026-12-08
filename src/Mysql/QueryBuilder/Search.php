<?php

namespace Yazan\DataTable\Mysql\QueryBuilder;

class Search
{
    protected $model;
    protected $request;

    public function __construct($model)
    {
        $this->model = $model;
        $this->request = request();
    }

    public function normal($columns)
    {
        $term = $this->request->input('search');
        if (!is_scalar($term) || (string) $term === '') {
            return;
        }

        foreach ($columns as $column) {
            $this->model->orWhere($column, 'like', '%' . $term . '%');
        }
    }
}
