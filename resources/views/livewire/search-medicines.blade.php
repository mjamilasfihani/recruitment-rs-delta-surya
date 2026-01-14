<div>
    <div class="card card-body bg-white">
        <x-inputs.label class="required" :value="__('Recipes')" />
        <x-inputs.text class="mb-1" wire:model.live.debounce.500ms="search" placeholder="i.e. Metamizole Sodium 500mg Tablet (NOVALGIN)" />
        <small>{{ __('Please wait a while after write down the medicine name.') }}</small>
        <hr />
        @if (count($medicines) > 0)
            <ul class="list-group list-group-flush">
                @foreach ($medicines as $medicine)
                    <li class="list-group-item bg-white" wire:key="{{ $medicine['id'] }}">
                        <form action="{{ route('doctor.patients.recipes.store', [$patient]) }}" method="POST">
                            @csrf
                            <input name="data[id]" type="hidden" value="{{ $medicine['id'] }}" />
                            <input name="data[name]" type="hidden" value="{{ $medicine['name'] }}" />
                            <div class="my-auto">
                                {{ $medicine['name'] }}
                                <button class="ms-1 btn btn-outline-primary btn-sm" type="submit" style="--cui-btn-padding-y: .25rem; --cui-btn-padding-x: .5rem; --cui-btn-font-size: .75rem;">
                                    <i class="bi bi-plus-square"></i> {{ __('Add :data', ['data' => 'Item']) }}
                                </button>
                            </div>
                        </form>
                    </li>
                @endforeach
            </ul>
        @else
            <i>null</i>
        @endif
    </div>
</div>

