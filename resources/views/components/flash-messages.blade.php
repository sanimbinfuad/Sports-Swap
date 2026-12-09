@if (session('status'))
    <div class="mb-4 rounded bg-green-100 p-4 text-green-800">{{ session('status') }}</div>
@endif

@if (session('error'))
    <div class="mb-4 rounded bg-red-100 p-4 text-red-800">{{ session('error') }}</div>
@endif
