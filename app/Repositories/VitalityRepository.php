<?php

namespace App\Repositories;

use App\Exceptions\GeneralException;
use App\Models\Vitality;
use App\Support\BloodPreasure;
use App\Support\BodyCount;
use Exception;
use Illuminate\Support\Facades\DB;

/**
 * @template TModel of Vitality
 *
 * @extends BaseRepository<TModel>
 */
final class VitalityRepository extends BaseRepository
{
    /**
     * Create the repository instance.
     *
     * @return void
     */
    public function __construct(Vitality $model)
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
                'patient_id' => $attributes['patient_id'],
                'checkup_date' => $attributes['checkup_date'] ?? now()->toDateString(),
                'temperature' => $attributes['temperature'],
                'blood_preasure' => new BloodPreasure(systole: $attributes['blood_preasure_systole'], diastole: $attributes['blood_preasure_diastole']),
                'heart_rate' => $attributes['heart_rate'],
                'respiration_rate' => $attributes['respiration_rate'],
                'body_count' => new BodyCount(weight: $attributes['body_count_weight'], height: $attributes['body_count_height']),
                'notes' => $attributes['notes'] ?? null,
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
