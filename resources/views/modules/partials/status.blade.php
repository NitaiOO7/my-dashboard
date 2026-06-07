@if (session('status'))
    <div class="status-banner">{{ session('status') }}</div>
@endif

@if ($errors->any())
    <div class="error-banner">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
