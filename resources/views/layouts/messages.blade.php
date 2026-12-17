@if (session('success'))
    <div class="aks-alert info">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="aks-alert danger">{{ $errors->first() }}</div>
@endif