<?php

namespace Yazan\DataTable\Mysql\Eloquent;

trait Eloquent
{
    use Helper;

    protected $request;
    protected $namespace;

    public function __construct()
    {
        $this->request = request();
        $this->namespace = $this->model;
        $this->searchColumns = ($this->searchColumns ?? []) ?: ['normal' => ['id']];
    }

    protected function create()
    {
        $this->model = ($this->namespace)::query();
    }

    protected function with()
    {
        if (!empty($this->with)) {
            $this->model->with($this->with);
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
            foreach ($this->searchColumns as $type => $columns) {
                if (in_array($type, ['normal', 'relational', 'translatable', 'translatableRelations'], true)) {
                    $search->{$type}($columns);
                }
            }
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
            if (in_array($type, ['normal', 'relational', 'translatable', 'translatableRelations'], true)) {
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
        $order = new Order($this->model, $this->namespace, $this->sortColumn ?? 'id', $this->sortDirection ?? 'asc');
        if (!in_array($type, ['normal', 'relational', 'translatable', 'translatableRelations'], true)) {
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

        return $this->model = $this->model->paginate($perPage ?: 15, ($this->columns ?? []) ?: ['*']);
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
        $this->with();
        if ($this->isCustomQuery()) {
            $this->setCustomQuery();
        }
        $this->search();
        $this->select();
        $this->orderBy();
        $this->paginate();

        if ($this->isMapping()) {
            $this->reMapping();
        }

        return $this->resultHandling();
    }
}
