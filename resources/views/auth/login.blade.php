@extends('layouts.app') 
@section('content') 
<div class="aks-card aks-narrow"> 
    <h2>Masuk</h2> 
    <form method="POST" action="{{ route('login') }}"> 
        @csrf 
        <label>Email <input class="aks-input" type="email" name="email" 
        value="{{ old('email') }}" required></label> 
        <label>Kata sandi <input class="aks-input" type="password" 
        name="password" required></label> 
        <button class="btn-aks-primary">Masuk</button> 
    </form> 
    <p>Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p> 
</div> 
@endsection