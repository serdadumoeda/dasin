<x-guest-layout>
    <div class="auth-card">
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="auth-header">
                <h2>Selamat Datang Kembali</h2>
                <p>Silakan masuk untuk melanjutkan ke dashboard Anda.</p>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input id="email" class="form-input" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="form-group">
                <div style="display: flex; justify-content: space-between; align-items: baseline;">
                    <label for="password" class="form-label">Password</label>
                    @if (Route::has('password.request'))
                        <a class="link" href="{{ route('password.request') }}">
                            Lupa password?
                        </a>
                    @endif
                </div>
                <input id="password" class="form-input" type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="form-group">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="form-checkbox" name="remember">
                    <span style="margin-left: 0.5rem;">Ingat saya</span>
                </label>
            </div>

            <div class="form-actions" style="flex-direction: column; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    Masuk
                </button>
                <a class="link" href="{{ route('register') }}">
                    Belum punya akun? Daftar
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>