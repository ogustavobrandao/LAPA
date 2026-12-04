@if (session('success') || session('error') || session('warning') || session('info'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                toast.success(@json(session('success')));
            @endif

            @if(session('error'))
                toast.error(@json(session('error')));
            @endif

            @if(session('warning'))
                toast.warning(@json(session('warning')));
            @endif

            @if(session('info'))
                toast.info(@json(session('info')));
            @endif
        });
    </script>
@endif
