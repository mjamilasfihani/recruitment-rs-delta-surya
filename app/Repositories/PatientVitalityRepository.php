<?php

namespace App\Repositories;

use App\Exceptions\GeneralException;
use App\Models\PatientVitality;
use App\Support\BloodPreassure;
use App\Support\BodyCount;
use Exception;
use Illuminate\Support\Facades\DB;

/**
 * @template TModel of PatientVitality
 *
 * @extends BaseRepository<TModel>
 */
final class PatientVitalityRepository extends BaseRepository
{
    /**
     * Create the repository instance.
     *
     * @return void
     */
    public function __construct(PatientVitality $model)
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
                'temperature' => $attributes['temperature'],
                'blood_preassure' => new BloodPreassure(systole: $attributes['blood_preassure_systole'], diastole: $attributes['blood_preassure_diastole']),
                'heart_rate' => $attributes['heart_rate'],
                'respiration_rate' => $attributes['respiration_rate'],
                'body_count' => new BodyCount(height: $attributes['body_count_height'], weight: $attributes['body_count_weight']),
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
