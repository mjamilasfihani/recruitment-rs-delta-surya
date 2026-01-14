<?php

namespace App\Repositories;

use App\Exceptions\GeneralException;
use App\Models\MedicinePrice;
use Exception;
use Illuminate\Support\Facades\DB;

/**
 * @template TModel of MedicinePrice
 *
 * @extends BaseRepository<TModel>
 */
final class MedicinePriceRepository extends BaseRepository
{
    /**
     * Create the repository instance.
     *
     * @return void
     */
    public function __construct(MedicinePrice $model)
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
                'medicine_id' => $attributes['medicine_id'],
                'data' => [
                    'id' => $attributes['data']['id'],
                    'unit_price' => $attributes['data']['unit_price'],
                    'start_date' => [
                        'value' => $attributes['data']['start_date']['value'],
                        'formatted' => $attributes['data']['start_date']['formatted'],
                    ],
                    'end_date' => [
                        'value' => $attributes['data']['end_date']['value'] ?? null,
                        'formatted' => $attributes['data']['end_date']['formatted'] ?? null,
                    ],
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
