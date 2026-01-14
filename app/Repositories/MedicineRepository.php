<?php

namespace App\Repositories;

use App\Exceptions\GeneralException;
use App\Models\Medicine;
use Exception;
use Illuminate\Support\Facades\DB;

/**
 * @template TModel of Medicine
 *
 * @extends BaseRepository<TModel>
 */
final class MedicineRepository extends BaseRepository
{
    /**
     * Create the repository instance.
     *
     * @return void
     */
    public function __construct(Medicine $model)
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
                'data' => [
                    'id' => $attributes['data']['id'],
                    'name' => $attributes['data']['name'],
                    'quantity' => $attributes['quantity'] ?? 1,
                ],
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
}
