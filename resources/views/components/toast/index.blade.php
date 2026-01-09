@props(['icon', 'title', 'text' => null])

@if ($text)
    @push('after-scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                toast.fire({
                    icon: "{{ $icon }}",
                    title: "{{ $title }}",
                    text: "{{ $text }}",
                });
            });
        </script>
    @endpush
@endif

