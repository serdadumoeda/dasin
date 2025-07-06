<x-app-layout>
    <x-slot name="header">
        Edit Pengguna: {{ $user->name }}
    </x-slot>

    <div class="content-card form-card">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <p><strong>Nama:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
            </div>

            <div class="form-group">
                <label class="form-label">Peran (Roles)</label>
                <div class="form-checkbox-group">
                    @foreach ($roles as $role)
                        <label class="form-checkbox-label">
                            <input type="checkbox" name="roles[]" value="{{ $role }}" {{ $user->hasRole($role) ? 'checked' : '' }}>
                            <span>{{ $role }}</span>
                        </label>
                    @endforeach
                </div>
                @error('roles') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</x-app-layout>