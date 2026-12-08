<?php

namespace Yazan\DataTable\Mysql\QueryBuilder;

use Illuminate\Support\Facades\DB;

trait QueryBuilder
{
    use Helper;

    protected $request;
    protected $namespace;
    protected $dataTableName;

    public function __construct()
    {
        $this->request = request();
        $this->namespace = $this->model;
        $this->dataTableName = app($this->namespace)->getTable();
        $this->searchColumns = ($this->searchColumns ?? []) ?: [$this->dataTableName . '.id'];
    }

    protected function create()
    {
        $this->model = DB::table($this->dataTableName);
    }

    protected function columns()
    {
        if (!empty($this->columns)) {
            $this->model->select(...$this->columns);
        }
    }

    protected function join()
    {
        foreach ($this->join ?? [] as $table => $arguments) {
            $this->model->leftJoin($table, ...$arguments);
        }
    }

    protected function search()
    {
        $term = $this->request->input('search');
        if (!is_scalar($term) || (string) $term === '') {
            return;
        }

        $this->model->where(function ($query) {
            $search = new Search($query);
            $search->normal($this->searchColumns);
        });
    }

    protected function select()
    {
        $select = new Select($this->model);
        foreach ((array) $this->request->input('select', []) as $filter) {
            if (!is_array($filter) || !is_scalar($filter['value'] ?? null) || $filter['value'] === '') {
                continue;
            }

            $type = $filter['type'] ?? 'normal';
            if (in_array($type, ['normal', 'relational', 'translatable'], true)) {
                $select->{$type}($filter);
            }
        }
    }

    protected function orderBy()
    {
        $sort = (array) $this->request->input('sort', []);
        if (isset($sort['sortDir']) && !in_array($sort['sortDir'], ['asc', 'desc'], true)) {
            unset($sort['sortDir']);
        }

        $type = $sort['type'] ?? 'normal';
        $order = new Order($this->model, $this->namespace);
        if (!in_array($type, ['normal', 'relational'], true)) {
            $type = 'normal';
            $sort = [];
        }

        $order->{$type}($sort);
    }

    protected function paginate()
    {
        $perPage = filter_var($this->request->input('perPage'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        return $this->model = $this->model->paginate($perPage ?: 15);
    }

    protected function runCustomQuery(callable $callback)
    {
        $callback($this->model);
    }

    protected function mapping(callable $callback)
    {
        $this->model = $this->model->toArray();
        $this->model['data'] = array_map(function ($row) use ($callback) {
            return $callback((array) $row);
        }, $this->model['data']);
    }

    public function render()
    {
        $this->create();
        $this->columns();
        $this->join();
        $this->search();
        $this->select();
        if ($this->isCustomQuery()) {
            $this->setCustomQuery();
        }
        $this->orderBy();
        $this->paginate();

        if ($this->isMapping()) {
            $this->reMapping();
        }

        return $this->resultHandling();
    }
}
