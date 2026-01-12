<?php

namespace App\Livewire;

use App\ThirdParties\RsDeltaSurya\ApiConnector;
use Livewire\Component;

class SearchMedicines extends Component
{
    /**
     * Instance of patient.
     *
     * @var \App\Models\Patient
     */
    public $patient;

    /**
     * Instance of search keywords.
     *
     * @var string
     */
    public $search = '';

    /**
     * Get the evaluated view contents for the given view.
     */
    public function render(ApiConnector $services)
    {
        return view('livewire.search-medicines', ['medicines' => when(
            fn () => filled($this->search),
            fn () => collect($services->request()->get('/medicines')->json('medicines'))
                ->filter(fn ($medicine) => $this->patient->recipe->medicines()->where('name', $medicine['name'])->doesntExist())
                ->sortBy('name')
                ->lookup('name', $this->search)->take(5),
            fn () => [],
        )]);
    }
}
