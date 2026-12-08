<?php

namespace Yazan\DataTable\Mysql\Eloquent;

class Select
{
    protected $model;

    public function __construct($model)
    {
        $this->model = $model;
    }

    public function normal($select)
    {
        $this->model->where($select['searchColumn'] ?? 'id', $select['value']);
    }

    public function relational($select)
    {
        $this->model->whereHas($select['relation'], function ($query) use ($select) {
            $query->where($select['searchColumn'] ?? 'id', $select['value']);
        });
    }

    public function translatable($select)
    {
        $this->model->whereTranslation($select['searchColumn'] ?? 'id', $select['value']);
    }

    public function translatableRelations($select)
    {
        $this->model->whereHas($select['relation'], function ($query) use ($select) {
            $query->whereTranslation($select['searchColumn'] ?? 'id', $select['value']);
        });
    }
}
