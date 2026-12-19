@extends('admin.layout', ['title' => 'Kelas & Kode Masuk'])

@section('content')
<div class="space-y-6">

    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-['Jua'] text-xl text-slate-900">Daftar Kelas</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">
                Siswa masuk dengan kode kelasnya. Tutup kelas saat jam belajar selesai; jawaban siswa tetap tersimpan.
            </p>
        </div>
        <a href="{{ route('admin.classes.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#0077B6] hover:bg-[#005f92] text-white text-xs font-bold transition-all shadow-sm shadow-[#0077B6]/20 shrink-0">
            Tambah Kelas
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                        <th class="py-4 px-6">Sekolah</th>
                        <th class="py-4 px-6">Kelas</th>
                        <th class="py-4 px-6">Kode Masuk</th>
                        <th class="py-4 px-6">Siswa</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($classes as $class)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-4 px-6 font-medium text-slate-700">{{ $class->school_name }}</td>
                            <td class="py-4 px-6 font-bold text-slate-900">{{ $class->name }}</td>
                            <td class="py-4 px-6 font-mono text-lg font-bold tracking-wider text-slate-900 select-all">{{ $class->code }}</td>
                            <td class="py-4 px-6">
                                <a href="{{ route('admin.users.index', ['kelas' => $class->id]) }}" class="font-bold text-[#0077B6] hover:underline whitespace-nowrap">
                                    {{ $class->users_count }} siswa
                                </a>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $class->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $class->is_active ? 'Dibuka' : 'Ditutup' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <form method="POST" action="{{ route('admin.classes.toggle', $class->id) }}"
                                          @if ($class->is_active) onsubmit="return confirm({{ Js::from("Tutup kelas {$class->label()}? Siswa yang sedang masuk akan dikeluarkan.") }})" @endif>
                                        @csrf
                                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all cursor-pointer">
                                            {{ $class->is_active ? 'Tutup Kelas' : 'Buka Kelas' }}
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.classes.edit', $class->id) }}" aria-label="Edit kelas {{ $class->label() }}"
                                       class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
                                        Edit
                                    </a>
                                    @if ($class->users_count === 0)
                                        <form method="POST" action="{{ route('admin.classes.destroy', $class->id) }}"
                                              onsubmit="return confirm({{ Js::from("Hapus kelas {$class->label()}?") }})">
                                            @csrf
                                            <button type="submit" aria-label="Hapus kelas {{ $class->label() }}"
                                                    class="px-5 py-2.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold transition-all border border-red-100 cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 px-6 text-center text-sm font-bold text-slate-500">
                                Belum ada kelas. Tambahkan kelas agar siswa bisa masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
