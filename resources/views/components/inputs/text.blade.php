@props(['disabled' => false, 'hasError' => false])

<input {{ $disabled ? 'disabled' : '' }} {{ $attributes->class(['is-invalid' => $hasError])->merge(['class' => 'form-control']) }} />

