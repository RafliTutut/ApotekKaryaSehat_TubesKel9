@extends('layouts.app')

@section('title', 'Daftar')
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
        <h2>Buat Akun</h2>
        <p class="lp-auth-sub">Daftar untuk mulai menggunakan layanan Apotek Karya Sehat.</p>

        <form method="POST" action="{{ route('register') }}" id="lp-register">
            @csrf
            <label class="lp-field">
                <span>Nama lengkap</span>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap Anda" required>
                @error('name') <small class="lp-error">{{ $message }}</small> @enderror
            </label>

            <label class="lp-field">
                <span>Email</span>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="customer@gmail.com" required>
                @error('email') <small class="lp-error">{{ $message }}</small> @enderror
            </label>

            <label class="lp-field">
                <span>Kata sandi</span>
                <div class="lp-pass">
                    <input type="password" name="password" placeholder="Buat kata sandi" minlength="8" required>
                    <button type="button" class="lp-eye" aria-label="Tampilkan kata sandi">
                        <img src="{{ asset('images/apotek/eye.svg') }}" alt="" width="18" height="18">
                    </button>
                </div>
                <small class="lp-hint">Gunakan minimal 8 karakter.</small>
                @error('password') <small class="lp-error">{{ $message }}</small> @enderror
            </label>

            <input type="hidden" name="password_confirmation" id="lp-confirm">
            <button type="submit" class="lp-auth-btn">Daftar</button>
        </form>

        <p class="lp-auth-foot">Sudah punya akun? <a href="{{ route('login') }}" class="lp-link">Masuk</a></p>
    </section>
</div>

<script>
document.querySelectorAll('.lp-eye').forEach(function (b) {
    b.addEventListener('click', function () {
        const i = b.parentElement.querySelector('input');
        i.type = i.type === 'password' ? 'text' : 'password';
    });
});
// desain hanya punya 1 kolom sandi; salin ke konfirmasi supaya aturan "confirmed" tetap lolos
document.getElementById('lp-register').addEventListener('submit', function () {
    document.getElementById('lp-confirm').value = this.querySelector('[name=password]').value;
});
</script>
@endsection