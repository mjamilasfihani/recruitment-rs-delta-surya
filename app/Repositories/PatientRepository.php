<?php

namespace App\Repositories;

use App\Exceptions\GeneralException;
use App\Models\Patient;
use App\Repositories\Concerns\SoftDeletes;
use Exception;
use HosmelQ\NameOfPerson\PersonName;
use Illuminate\Support\Facades\DB;

/**
 * @template TModel of Patient
 *
 * @extends BaseRepository<TModel>
 */
final class PatientRepository extends BaseRepository
{
    use SoftDeletes;

    /**
     * Create the repository instance.
     *
     * @return void
     */
    public function __construct(Patient $model)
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
                'doctor_id' => $attributes['doctor_id'],
                'checkup_date' => $attributes['checkup_date'] ?? now()->toDateString(),
                'name' => PersonName::fromFull(fullName: $attributes['name']),
                'age' => $attributes['age'],
                'gender' => $attributes['gender'],
                'date_of_birth' => $attributes['date_of_birth'],
                'address' => $attributes['address'] ?? null,
                'phone' => $attributes['phone'] ?? null,
                'email' => $attributes['email'] ?? null,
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
     * Set eloquent to load only patients of a given recipe status.
     *
     * @param  \App\Enums\RecipeStatus  $status
     * @return static
     */
    public function recipeWas($status)
    {
        $this->scopes['recipeWas'] = [$status];

        return $this;
    }
}
