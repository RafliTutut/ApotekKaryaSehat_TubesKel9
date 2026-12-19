@extends('layouts.app') 
@section('content') 
<div class="aks-card aks-narrow"> 
    <h2>Daftar Akun</h2> 
    <form method="POST" action="{{ route('register') }}"> 
        @csrf 
        <label>Nama <input class="aks-input" name="name" value="{{ 
            old('name') }}" required></label> 
            <label>Email <input class="aks-input" type="email" name="email" 
            value="{{ old('email') }}" required></label> 
            <label>Nomor HP <input class="aks-input" name="phone" value="{{ 
            old('phone') }}" required></label> 
            <label>Alamat <textarea class="aks-input" name="address">{{ 
                old('address') }}</textarea></label> 
                <label>Kata sandi (minimal 8 karakter) <input class="aks-input" 
                type="password" name="password" required></label> 
                <label>Ulangi kata sandi <input class="aks-input" type="password" 
                name="password_confirmation" required></label> 
                <button class="btn-aks-primary">Daftar</button> 
            </form> 
        </div> 
        @endsection