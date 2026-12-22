@if (session('success'))
    <div class="alert alert-success"><span class="material-symbols-rounded">check_circle</span>{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-error"><span class="material-symbols-rounded">error</span>{{ session('error') }}</div>
@endif
