@extends('layouts.app')

@section('title', isset($user) ? 'Edit Akun' : 'Tambah Akun')
@section('page-title', 'Form Akun Pengguna')

@section('content')
<div class="page-heading">
    <h4>{{ isset($user) ? 'Edit Akun' : 'Tambah Akun Baru' }}</h4>
    <p>Masukkan informasi akun dan tentukan hak aksesnya.</p>
</div>

<div class="panel" style="max-width:800px">
    <form action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}"
          method="POST">
        @csrf

        @if(isset($user))
            @method('PUT')
        @endif

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $user->name ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">NIM / NIP</label>
            <input type="text" name="nim_nip" class="form-control"
                   value="{{ old('nim_nip', $user->nim_nip ?? '') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email', $user->email ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select" required>
                @foreach(['admin' => 'Administrator', 'laboran' => 'Laboran', 'pengguna' => 'Pengguna'] as $value => $label)
                    <option value="{{ $value }}"
                        @selected(old('role', $user->role ?? 'pengguna') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Password {{ isset($user) ? '(kosongkan jika tidak diubah)' : '' }}
            </label>
            <input type="password" name="password" class="form-control"
                   {{ isset($user) ? '' : 'required' }}>
        </div>

        <div class="mb-3">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control"
                   {{ isset($user) ? '' : 'required' }}>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.users.index') }}" class="btn btn-light border">
                Batal
            </a>

            <button class="btn btn-primary">
                Simpan Akun
            </button>
        </div>
    </form>
</div>
@endsection