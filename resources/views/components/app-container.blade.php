<div id="app">
    {{ $slot }}
    @push('vuescripts')
        <script src="{{ asset('js/app.js')}}"></script>

        <!-- quill js // for editor quill-->
        <script src="{{ asset('backend/libs/quill/2.0.3/quill.js') }}"></script>
    @endpush
</div>
