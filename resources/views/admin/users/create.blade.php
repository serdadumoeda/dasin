<x-app-layout>
    <x-slot name="header">
        Tambah Pengguna Baru
    </x-slot>

    <div class="content-card form-card">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            
            <div class="form-group">
                <label for="name" class="form-label">Nama</label>
                <input id="name" class="form-input" type="text" name="name" value="{{ old('name') }}" required autofocus>
                @error('name') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}" required>
                @error('email') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input id="password" class="form-input" type="password" name="password" required>
                @error('password') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input id="password_confirmation" class="form-input" type="password" name="password_confirmation" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Peran (Roles)</label>
                <div class="form-checkbox-group">
                    @foreach ($roles as $role)
                        <label class="form-checkbox-label">
                            <input type="checkbox" name="roles[]" value="{{ $role }}">
                            <span>{{ $role }}</span>
                        </label>
                    @endforeach
                </div>
                @error('roles') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Pengguna</button>
            </div>
        </form>
    </div>
</x-app-layout>