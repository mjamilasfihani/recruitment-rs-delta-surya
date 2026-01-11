@props(['disabled' => false, 'hasError' => false])

<textarea {{ $disabled ? 'disabled' : '' }} {{ $attributes->class(['is-invalid' => $hasError])->merge(['class' => 'form-control']) }}>{{ $slot }}</textarea>

