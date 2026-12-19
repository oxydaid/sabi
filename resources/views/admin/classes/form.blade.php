@extends('admin.layout', ['title' => $class->exists ? 'Edit Kelas' : 'Tambah Kelas'])

@php
    $label = 'block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-1.5';
    $input = 'w-full h-11 px-4 rounded-xl bg-slate-50 border border-slate-200 text-sm font-medium text-slate-800 outline-none focus:bg-white focus:border-[#0077B6] focus:ring-2 focus:ring-[#0077B6]/20 transition-all';
@endphp

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
    <form method="POST" action="{{ $class->exists ? route('admin.classes.update', $class->id) : route('admin.classes.store') }}" class="space-y-5">
        @csrf

        <div>
            <label class="{{ $label }}" for="school_name">Nama Sekolah <span class="text-red-500">*</span></label>
            <input type="text" id="school_name" name="school_name" value="{{ old('school_name', $class->school_name) }}" required maxlength="100"
                   list="daftarSekolah" autocomplete="off" placeholder="Contoh: SDN 1" class="{{ $input }}">
            <datalist id="daftarSekolah">
                @foreach ($schools as $school)
                    <option value="{{ $school }}"></option>
                @endforeach
            </datalist>
        </div>

        <div>
            <label class="{{ $label }}" for="name">Nama Kelas <span class="text-red-500">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $class->name) }}" required maxlength="50"
                   autocomplete="off" placeholder="Contoh: 5A 2027" class="{{ $input }}">
        </div>

        <div>
            <label class="{{ $label }}" for="code">Kode Masuk</label>
            <input type="text" id="code" name="code" value="{{ old('code', $class->code) }}" minlength="4" maxlength="10"
                   autocomplete="off" aria-describedby="codeHint" class="{{ $input }}">
            <p id="codeHint" class="text-xs text-slate-500 mt-1.5">
                {{ $class->exists ? 'Jika kode diganti, siswa harus masuk dengan kode yang baru.' : 'Kosongkan agar kode dibuat otomatis.' }}
                4 sampai 10 huruf atau angka.
            </p>
        </div>

        <div>
            <label class="{{ $label }}" for="is_active">Status</label>
            <select id="is_active" name="is_active" class="{{ $input }}">
                <option value="1" @selected(old('is_active', $class->is_active ? '1' : '0') === '1')>Dibuka (siswa bisa masuk)</option>
                <option value="0" @selected(old('is_active', $class->is_active ? '1' : '0') === '0')>Ditutup (siswa tidak bisa masuk)</option>
            </select>
        </div>

        <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
            <a href="{{ route('admin.classes.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0077B6] hover:bg-[#005f92] text-white text-xs font-bold transition-all shadow-sm shadow-[#0077B6]/20 cursor-pointer">
                {{ $class->exists ? 'Simpan Perubahan' : 'Tambah Kelas' }}
            </button>
        </div>
    </form>
</div>
@endsection
