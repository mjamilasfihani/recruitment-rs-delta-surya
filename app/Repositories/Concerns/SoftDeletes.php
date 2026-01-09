<?php

namespace App\Repositories\Concerns;

trait SoftDeletes
{
    /**
     * Scope an Eloquent model to load with trashed items.
     *
     * @param  bool  $withTrashed
     * @return static
     */
    public function withTrashed($withTrashed = true)
    {
        $this->scopes['withTrashed'] = [$withTrashed];

        return $this;
    }

    /**
     * Force a hard delete on a soft deleted model.
     *
     * @param  mixed  $id
     * @return bool|null
     */
    public function forceDelete($id)
    {
        $this->unsetClauses()->newQuery()->withTrashed()->setScopes();

        $model = $this->query->whereKey($id)->first();

        $this->unsetScopes();

        return $model?->forceDelete();
    }

    /**
     * Scope an Eloquent model to load only trashed items.
     *
     * @return static
     */
    public function onlyTrashed()
    {
        $this->scopes['onlyTrashed'] = [];

        return $this;
    }

    /**
     * Restore a soft-deleted model instance.
     *
     * @param  mixed  $id
     * @return bool
     */
    public function restore($id)
    {
        $this->unsetClauses()->newQuery()->onlyTrashed()->setScopes();

        $model = $this->query->whereKey($id)->first();

        $this->unsetScopes();

        return $model && $model->restore();
    }
}
