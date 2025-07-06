<x-guest-layout>
    <div class="auth-card">
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="auth-header">
                <h2>Buat Akun Baru</h2>
                <p>Silakan isi form di bawah untuk mendaftar.</p>
            </div>

            <div class="form-group">
                <label for="name" class="form-label">Nama</label>
                <input id="name" class="form-input" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input id="email" class="form-input" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input id="password" class="form-input" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input id="password_confirmation" class="form-input" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="form-actions" style="flex-direction: column; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    Daftar
                </button>
                <a class="link" href="{{ route('login') }}">
                    Sudah punya akun? Masuk
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>