@extends('layouts.app')

@section('title', 'Masuk')
@section('compact_footer', '1')

@section('content')
<div class="lp-auth">
    <aside class="lp-auth-promo">
        <p class="lp-kicker">“We Serve With Love” — Sejak 1999</p>
        <h1>Layanan apotek,<br>lebih mudah diakses</h1>
        <p class="lp-auth-desc">Unggah resep, pesan obat, dan lacak pesanan Anda di satu akun Apotek Karya Sehat.</p>
        <img src="{{ asset('images/apotek/apoteker-melayani-pelanggan.png') }}" alt="Apotek Karya Sehat">
    </aside>

    <section class="lp-auth-card">
        <h2>Masuk ke Akun</h2>
        <p class="lp-auth-sub">Gunakan email dan kata sandi akun Anda untuk masuk.</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label class="lp-field">
                <span>Email</span>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" required autofocus>
                @error('email') <small class="lp-error">{{ $message }}</small> @enderror
            </label>

            <label class="lp-field">
                <span class="lp-field-row">Kata sandi <a href="#" class="lp-link">Lupa kata sandi?</a></span>
                <div class="lp-pass">
                    <input type="password" name="password" placeholder="Masukkan kata sandi" required>
                    <button type="button" class="lp-eye" aria-label="Tampilkan kata sandi">
                        <img src="{{ asset('images/apotek/eye.svg') }}" alt="" width="18" height="18">
                    </button>
                </div>
            </label>

            <button type="submit" class="lp-auth-btn">Masuk</button>
        </form>

        <p class="lp-auth-foot">Belum punya akun pelanggan? <a href="{{ route('register') }}" class="lp-link">Daftar sekarang</a></p>
    </section>
</div>

<script>
document.querySelectorAll('.lp-eye').forEach(function (b) {
    b.addEventListener('click', function () {
        const i = b.parentElement.querySelector('input');
        i.type = i.type === 'password' ? 'text' : 'password';
    });
});
</script>
@endsection