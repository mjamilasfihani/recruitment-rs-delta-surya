<?php

namespace App\Models\Traits\Relationship;

use App\Models\Media;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property-read Pivot|null $pivot Interact with pivotable relation.
 * @property-read Collection<int, Media> $attachments Get all of the patient vitality's attachments.
 */
trait PatientVitalityRelationship
{
    /**
     * Get all of the patient vitality's attachments.
     *
     * @return MorphMany<Media, $this>
     */
    public function attachments(): MorphMany
    {
        return $this->morphMany(Media::class, 'model')->album(null);
    }
}
