<?php

namespace App\Repositories;

/**
 * @template TModel of \Illuminate\Database\Eloquent\Model
 */
abstract class BaseRepository
{
    /**
     * Instance of Eloquent Model.
     *
     * @var TModel
     */
    protected $model;

    /**
     * Instance of Eloquent Builder.
     *
     * @var \Illuminate\Database\Eloquent\Builder<TModel>
     */
    protected $query;

    /**
     * Array of related models to eager load.
     *
     * @var array
     */
    protected $relations = [];

    /**
     * Array of scope methods (local scope) to call on the model.
     *
     * @var array
     */
    protected $scopes = [];

    /**
     * Array of one or more WHERE clause parameters.
     *
     * @var array
     */
    protected $wheres = [];

    /**
     * Array of one or more WHERE IN clause parameters.
     *
     * @var array
     */
    protected $whereIns = [];

    /**
     * Array of one or more WHERE EXISTS clause parameters.
     *
     * @var array
     */
    protected $whereExists = [];

    /**
     * Array of one or more ORDER BY column/value pairs.
     *
     * @var array
     */
    protected $orderBys = [];

    /**
     * Alias for the query offset.
     *
     * @var int|null
     */
    protected $skip = null;

    /**
     * Alias for the query limit.
     *
     * @var int|null
     */
    protected $take = null;

    /**
     * Execute of creating a new model and return the instance.
     *
     * @param  array  $attributes
     * @return TModel
     */
    protected function create($attributes)
    {
        return $this->model::create($attributes);
    }

    /**
     * Store a new model and return the instance.
     *
     * @param  array  $attributes
     * @return TModel
     *
     * @throws \Exception
     * @throws \App\Exceptions\GeneralException
     */
    abstract public function store($attributes = []);

    /**
     * Get all of the models from the database.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, TModel>
     */
    public function all()
    {
        $this->unsetScopes()->unsetClauses();

        $this->newQuery()->eagerLoad();

        return $this->query->get();
    }

    /**
     * Get the total of items in the database.
     *
     * @return int
     */
    public function count()
    {
        return $this->clone()->get()->count();
    }

    /**
     * Determine if items in database is empty or not.
     *
     * @return bool
     */
    public function isEmpty()
    {
        return $this->count() === 0;
    }

    /**
     * Determine if items in database is not empty.
     *
     * @return bool
     */
    public function isNotEmpty()
    {
        return ! $this->isEmpty();
    }

    /**
     * Execute the query and get the first result.
     *
     * @return TModel|null
     */
    public function first()
    {
        $this->newQuery()->eagerLoad()->setScopes()->setClauses();

        $model = $this->query->first();

        $this->unsetScopes()->unsetClauses();

        return $model;
    }

    /**
     * Execute the query and get the first result or throw an exception.
     *
     * @return TModel
     */
    public function firstOrFail()
    {
        $this->newQuery()->eagerLoad()->setScopes()->setClauses();

        $model = $this->query->firstOrFail();

        $this->unsetScopes()->unsetClauses();

        return $model;
    }

    /**
     * Execute the query as a "select" statement.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, TModel>
     */
    public function get()
    {
        $this->newQuery()->eagerLoad()->setScopes()->setClauses();

        $models = $this->query->get();

        $this->unsetScopes()->unsetClauses();

        return $models;
    }

    /**
     * Paginate the given query.
     *
     * @param  int|null|\Closure  $perPage
     * @param  array|string  $columns
     * @param  string  $pageName
     * @param  int|null  $page
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function paginate($perPage = 15, $columns = ['*'], $pageName = 'page', $page = null)
    {
        $this->newQuery()->eagerLoad()->setScopes()->setClauses();

        $paginator = $this->query->paginate($perPage, $columns, $pageName, $page);

        $this->unsetScopes()->unsetClauses();

        return $paginator;
    }

    /**
     * Get the specified model record from the database.
     *
     * @param  mixed  $id
     * @return TModel
     */
    public function find($id)
    {
        $this->unsetClauses()->newQuery()->eagerLoad()->setScopes();

        $model = $this->query->whereKey($id)->firstOrFail();

        $this->unsetScopes();

        return $model;
    }

    /**
     * Get the specific model recored by column/value pairs from the database.
     *
     * @param  (\Closure(\Illuminate\Database\Eloquent\Builder<TModel>|TModel): mixed)|string|array|\Illuminate\Contracts\Database\Query\Expression  $column
     * @param  mixed  $operator
     * @param  mixed  $value
     * @return TModel
     */
    public function findWhere($column, $operator = null, $value = null)
    {
        $this->unsetClauses()->newQuery()->eagerLoad()->setScopes();

        $model = $this->query->where($column, $operator, $value)->firstOrFail();

        $this->unsetScopes();

        return $model;
    }

    /**
     * Edit an existing model with an array set and return the instance.
     *
     * @param  mixed  $id
     * @param  array  $attributes
     * @return TModel
     */
    protected function edit($id, $attributes)
    {
        return $this->find($id)->fill($attributes);
    }

    /**
     * Update an existing model from the database.
     *
     * @param  mixed  $id
     * @param  array  $attributes
     * @param  (\Closure(TModel): array)|null  $options
     * @return bool
     *
     * @throws \Exception
     * @throws \App\Exceptions\GeneralException
     */
    abstract public function update($id, $attributes = [], $options = null);

    /**
     * Delete the selected model from the database.
     *
     * @param  mixed  $id
     * @return bool|null
     *
     * @throws \Exception
     * @throws \App\Exceptions\GeneralException
     */
    abstract public function destroy($id);

    /**
     * Begin querying a model with eager loading.
     *
     * @param  array|string  $relations
     * @return static
     */
    public function with($relations)
    {
        if (is_string($relations)) {
            $relations = func_get_args();
        }

        foreach ($relations as $relation) {
            if (! in_array($relation, $this->relations)) {
                $this->relations[] = $relation;
            }
        }

        return $this;
    }

    /**
     * Set the "offset" or skip value of the query.
     *
     * @param  int  $value
     * @return static
     */
    public function offset($value)
    {
        $this->skip = $value;

        return $this;
    }

    /**
     * Set the "limit" or take value of the query.
     *
     * @param  int  $value
     * @return static
     */
    public function limit($value)
    {
        $this->take = $value;

        return $this;
    }

    /**
     * Add a basic "order by" clause to the query.
     *
     * @param  \Closure|\Illuminate\Database\Query\Builder|\Illuminate\Database\Eloquent\Builder<TModel>|\Illuminate\Contracts\Database\Query\Expression|string  $column
     * @param  string  $direction
     * @return static
     */
    public function orderBy($column, $direction = 'asc')
    {
        $this->orderBys[] = compact('column', 'direction');

        return $this;
    }

    /**
     * Add an "order by ASC" clause for a timestamp (default) to the query.
     *
     * @param  \Closure|\Illuminate\Database\Query\Builder|\Illuminate\Database\Eloquent\Builder<TModel>|\Illuminate\Contracts\Database\Query\Expression|string  $column
     * @return static
     */
    public function oldest($column = null)
    {
        if (is_null($column)) {
            $column = $this->model->getCreatedAtColumn() ?? 'created_at';
        }

        return $this->orderBy($column, 'asc');
    }

    /**
     * Add an "order by DESC" clause for a timestamp (default) to the query.
     *
     * @param  \Closure|\Illuminate\Database\Query\Builder|\Illuminate\Database\Eloquent\Builder<TModel>|\Illuminate\Contracts\Database\Query\Expression|string  $column
     * @return static
     */
    public function latest($column = null)
    {
        if (is_null($column)) {
            $column = $this->model->getCreatedAtColumn() ?? 'created_at';
        }

        return $this->orderBy($column, 'desc');
    }

    /**
     * Add a basic "where" clause to the query.
     *
     * @param  (\Closure(\Illuminate\Database\Eloquent\Builder<TModel>|TModel): mixed)|string|array|\Illuminate\Contracts\Database\Query\Expression  $column
     * @param  mixed  $operator
     * @param  mixed  $value
     * @param  string  $boolean
     * @return static
     */
    public function where($column, $operator = null, $value = null, $boolean = 'and')
    {
        $this->wheres[] = compact('column', 'operator', 'value', 'boolean');

        return $this;
    }

    /**
     * Add a basic "or where" clause to the query.
     *
     * @param  (\Closure(\Illuminate\Database\Eloquent\Builder<TModel>|TModel): mixed)|string|array|\Illuminate\Contracts\Database\Query\Expression  $column
     * @param  mixed  $operator
     * @param  mixed  $value
     * @return static
     */
    public function orWhere($column, $operator = null, $value = null)
    {
        [$value, $operator] = $this->model->query()->toBase()->prepareValueAndOperator($value, $operator, func_num_args() === 2);

        return $this->where($column, $operator, $value, 'or');
    }

    /**
     * Add a basic "where not" clause to the query.
     *
     * @param  (\Closure(\Illuminate\Database\Eloquent\Builder<TModel>|TModel): mixed)|string|array|\Illuminate\Contracts\Database\Query\Expression  $column
     * @param  mixed  $operator
     * @param  mixed  $value
     * @param  string  $boolean
     * @return static
     */
    public function whereNot($column, $operator = null, $value = null, $boolean = 'and')
    {
        return $this->where($column, $operator, $value, $boolean.' not');
    }

    /**
     * Add an "or where not" clause to the query.
     *
     * @param  (\Closure(\Illuminate\Database\Eloquent\Builder<TModel>|TModel): mixed)|string|array|\Illuminate\Contracts\Database\Query\Expression  $column
     * @param  mixed  $operator
     * @param  mixed  $value
     * @return static
     */
    public function orWhereNot($column, $operator = null, $value = null)
    {
        return $this->whereNot($column, $operator, $value, 'or');
    }

    /**
     * Add a "where in" clause to the query.
     *
     * @param  \Illuminate\Contracts\Database\Query\Expression|string  $column
     * @param  mixed  $values
     * @param  string  $boolean
     * @param  bool  $not
     * @return static
     */
    public function whereIn($column, $values, $boolean = 'and', $not = false)
    {
        $this->whereIns[] = compact('column', 'values', 'boolean', 'not');

        return $this;
    }

    /**
     * Add a "or where in" clause to the query.
     *
     * @param  \Illuminate\Contracts\Database\Query\Expression|string  $column
     * @param  mixed  $values
     * @return static
     */
    public function orWhereIn($column, $values)
    {
        return $this->whereIn($column, $values, 'or');
    }

    /**
     * Add a "where not in" clause to the query.
     *
     * @param  \Illuminate\Contracts\Database\Query\Expression|string  $column
     * @param  mixed  $values
     * @param  string  $boolean
     * @return static
     */
    public function whereNotIn($column, $values, $boolean = 'and')
    {
        return $this->whereIn($column, $values, $boolean, true);
    }

    /**
     * Add a "or where not in" clause to the query.
     *
     * @param  \Illuminate\Contracts\Database\Query\Expression|string  $column
     * @param  mixed  $values
     * @return static
     */
    public function orWhereNotIn($column, $values)
    {
        return $this->whereNotIn($column, $values, 'or');
    }

    /**
     * Add an "where exists" clause to the query.
     *
     * @param  \Closure|\Illuminate\Database\Query\Builder|\Illuminate\Database\Eloquent\Builder<TModel>  $callback
     * @param  string  $boolean
     * @param  bool  $not
     * @return static
     */
    public function whereExists($callback, $boolean = 'and', $not = false)
    {
        $this->whereExists[] = compact('callback', 'boolean', 'not');

        return $this;
    }

    /**
     * Add an "or where exists" clause to the query.
     *
     * @param  \Closure|\Illuminate\Database\Query\Builder|\Illuminate\Database\Eloquent\Builder<TModel>  $callback
     * @param  bool  $not
     * @return static
     */
    public function orWhereExists($callback, $not = false)
    {
        return $this->whereExists($callback, 'or', $not);
    }

    /**
     * Add a "where not exists" clause to the query.
     *
     * @param  \Closure|\Illuminate\Database\Query\Builder|\Illuminate\Database\Eloquent\Builder<TModel>  $callback
     * @param  string  $boolean
     * @return static
     */
    public function whereNotExists($callback, $boolean = 'and')
    {
        return $this->whereExists($callback, $boolean, true);
    }

    /**
     * Add a "or where not exists" clause to the query.
     *
     * @param  \Closure|\Illuminate\Database\Query\Builder|\Illuminate\Database\Eloquent\Builder<TModel>  $callback
     * @return static
     */
    public function orWhereNotExists($callback)
    {
        return $this->orWhereExists($callback, true);
    }

    /**
     * Apply the callback if the given "value" is (or resolves to) truthy.
     *
     * @template TWhenParameter
     * @template TWhenReturnType
     *
     * @param  (\Closure(static): TWhenParameter)|TWhenParameter|null  $value
     * @param  (\Closure(static, TWhenParameter): TWhenReturnType)|null  $callback
     * @param  (\Closure(static, TWhenParameter): TWhenReturnType)|null  $default
     * @return static|TWhenReturnType
     */
    public function when($value, $callback, $default = null)
    {
        $value = value($value, $this);

        if ($value) {
            return $callback($this, $value) ?? $this;
        }

        if ($default) {
            return $default($this, $value) ?? $this;
        }

        return $this;
    }

    /**
     * Apply the callback if the given "value" is (or resolves to) falsy.
     *
     * @template TUnlessParameter
     * @template TUnlessReturnType
     *
     * @param  (\Closure(static): TUnlessParameter)|TUnlessParameter|null  $value
     * @param  (\Closure(static, TUnlessParameter): TUnlessReturnType)|null  $callback
     * @param  (\Closure(static, TUnlessParameter): TUnlessReturnType)|null  $default
     * @return static|TUnlessReturnType
     */
    public function unless($value, $callback, $default = null)
    {
        $value = value($value, $this);

        if (! $value) {
            return $callback($this, $value) ?? $this;
        }

        if ($default) {
            return $default($this, $value) ?? $this;
        }

        return $this;
    }

    /**
     * Dump the given arguments and terminate execution.
     *
     * @param  mixed  ...$args
     * @return never
     */
    public function dd(...$args)
    {
        dd(get_object_vars($this), ...$args);
    }

    /**
     * Dump the items.
     *
     * @param  mixed  ...$args
     * @return static
     */
    public function dump(...$args)
    {
        dump(get_object_vars($this), ...$args);

        return $this;
    }

    /**
     * Create a new instance of the model's query builder.
     *
     * @return static
     */
    protected function newQuery()
    {
        $this->query = $this->model->newQuery();

        return $this;
    }

    /**
     * Add relationships to the query builder to eager load.
     *
     * @return static
     */
    protected function eagerLoad()
    {
        $this->query->with($this->relations);

        return $this;
    }

    /**
     * Set the query local scopes.
     *
     * @return static
     */
    protected function setScopes()
    {
        foreach ($this->scopes as $method => $arguments) {
            $this->query->{$method}(...$arguments);
        }

        return $this;
    }

    /**
     * Set clauses on the query builder.
     *
     * @return static
     */
    protected function setClauses()
    {
        foreach ($this->wheres as $where) {
            $this->query->where($where['column'], $where['operator'], $where['value'], $where['boolean']);
        }

        foreach ($this->whereIns as $whereIn) {
            $this->query->whereIn($whereIn['column'], $whereIn['values'], $whereIn['boolean'], $whereIn['not']);
        }

        foreach ($this->whereExists as $whereExists) {
            $this->query->whereExists($whereExists['callback'], $whereExists['boolean'], $whereExists['not']);
        }

        foreach ($this->orderBys as $orderBy) {
            $this->query->orderBy($orderBy['column'], $orderBy['direction']);
        }

        if ($this->skip !== null) {
            $this->query->offset($this->skip);
        }

        if ($this->take !== null) {
            $this->query->limit($this->take);
        }

        return $this;
    }

    /**
     * Reset the query scopes parameter arrays.
     *
     * @return static
     */
    protected function unsetScopes()
    {
        $this->scopes = [];

        return $this;
    }

    /**
     * Reset the query clause parameter arrays.
     *
     * @return static
     */
    protected function unsetClauses()
    {
        $this->wheres = $this->whereIns = $this->whereExists = $this->orderBys = [];

        $this->skip = $this->take = null;

        return $this;
    }

    /**
     * Clone the Repository model builder.
     *
     * @return static
     */
    public function clone()
    {
        return clone $this;
    }

    /**
     * Force a clone of the underlying model repository builder when cloning.
     *
     * @return void
     */
    public function __clone()
    {
        $this->model = clone $this->model;
    }
}
