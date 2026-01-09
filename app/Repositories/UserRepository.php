<?php

namespace App\Repositories;

use App\Exceptions\GeneralException;
use App\Models\User;
use App\Repositories\Concerns\SoftDeletes;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * @template TModel of User
 *
 * @extends BaseRepository<TModel>
 */
final class UserRepository extends BaseRepository
{
    use SoftDeletes;

    /**
     * Create the repository instance.
     *
     * @return void
     */
    public function __construct(User $model)
    {
        $this->model = $model;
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
    public function store($attributes = [])
    {
        DB::beginTransaction();

        try {
            $model = $this->create([
                'type' => $attributes['type'] ?? User::TYPE_PATIENT,
                'name' => $attributes['name'],
                'email' => $attributes['email'],
                'password' => Hash::make($attributes['password']),
            ]);
        } catch (Exception $e) {
            DB::rollBack();

            throw new GeneralException(__('There is a problem. Please try again later.'));
        }

        DB::commit();

        return $model;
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
    public function update($id, $attributes = [], $options = null)
    {
        DB::beginTransaction();

        try {
            $result = ($model = $this->edit($id, $attributes))->forceFill(
                is_callable($options) ? $options($model) : []
            )->updateOrFail();
        } catch (Exception $e) {
            DB::rollBack();

            throw new GeneralException(__('There is a problem. Please try again later.'));
        }

        DB::commit();

        return $result;
    }

    /**
     * Delete the selected model from the database.
     *
     * @param  mixed  $id
     * @return bool|null
     *
     * @throws \Exception
     * @throws \App\Exceptions\GeneralException
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $result = $this->find($id)->deleteOrFail();
        } catch (Exception $e) {
            DB::rollBack();

            throw new GeneralException(__('There is a problem. Please try again later.'));
        }

        DB::commit();

        return $result;
    }

    /**
     * Set eloquent to load only users of a given type.
     *
     * @param  string  $type
     * @return static
     */
    public function typeOf($type)
    {
        $this->scopes['typeOf'] = [$type];

        return $this;
    }

    /**
     * Set eloquent to load only admin's type users.
     *
     * @return static
     */
    public function ofAdmin()
    {
        $this->scopes['ofAdmin'] = [];

        return $this;
    }

    /**
     * Set eloquent to load only doctor's type users.
     *
     * @return static
     */
    public function ofDoctor()
    {
        $this->scopes['ofDoctor'] = [];

        return $this;
    }

    /**
     * Set eloquent to load only pharmacist's type users.
     *
     * @return static
     */
    public function ofPharmacist()
    {
        $this->scopes['ofPharmacist'] = [];

        return $this;
    }

    /**
     * Set eloquent to load only patient's type users.
     *
     * @return static
     */
    public function ofPatient()
    {
        $this->scopes['ofPatient'] = [];

        return $this;
    }
}
