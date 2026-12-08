<?php

namespace Yazan\DataTable\Mysql\Eloquent;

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
            $this->model->where($column, 'like', '%' . $term . '%');
        }

        return $this;
    }

    public function relational($relations)
    {
        $term = $this->request->input('search');
        foreach ($relations as $relation => $columns) {
            $this->model->orWhereHas($relation, function ($query) use ($columns, $term) {
                foreach ($columns as $column) {
                    $query->where($column, $term);
                }
            });
        }
    }

    public function translatable($columns)
    {
        $term = $this->request->input('search');
        if (!is_scalar($term) || (string) $term === '') {
            return;
        }

        foreach ($columns as $column) {
            $this->model->orWhereTranslationLike($column, '%' . $term . '%');
        }

        return $this;
    }

    public function translatableRelations($relations)
    {
        $term = $this->request->input('search');
        foreach ($relations as $relation => $columns) {
            $this->model->orWhereHas($relation, function ($query) use ($columns, $term) {
                foreach ($columns as $column) {
                    $query->whereTranslation($column, $term);
                }
            });
        }
    }
}
