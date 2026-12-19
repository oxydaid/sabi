<select name="kelas" aria-label="Saring menurut kelas"
        class="h-11 max-w-full px-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 outline-none focus:bg-white focus:border-[#0077B6] focus:ring-2 focus:ring-[#0077B6]/20 transition-all">
    <option value="">Semua kelas</option>
    @foreach ($classes->groupBy('school_name') as $school => $schoolClasses)
        <optgroup label="{{ $school }}">
            <option value="sekolah:{{ $school }}" @selected($kelas === 'sekolah:'.$school)>Semua kelas {{ $school }}</option>
            @foreach ($schoolClasses as $class)
                <option value="{{ $class->id }}" @selected($kelas === (string) $class->id)>{{ $class->name }}</option>
            @endforeach
        </optgroup>
    @endforeach
</select>
