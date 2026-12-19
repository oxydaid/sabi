<?php

namespace App\Http\Controllers\Admin;

use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminSchoolClassController extends AdminController
{
    public function index()
    {
        $classes = SchoolClass::withCount('users')->orderBy('school_name')->orderBy('name')->get();

        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        return $this->form(new SchoolClass(['is_active' => true]));
    }

    public function store(Request $request)
    {
        $class = SchoolClass::create($this->validated($request));

        return redirect()->route('admin.classes.index')
            ->with('status', "Kelas {$class->label()} dibuat. Kode masuk: {$class->code}");
    }

    public function edit($id)
    {
        return $this->form(SchoolClass::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $class = SchoolClass::findOrFail($id);
        $class->update($this->validated($request, $class));

        return redirect()->route('admin.classes.index')
            ->with('status', "Kelas {$class->label()} diperbarui. Kode masuk: {$class->code}");
    }

    public function toggle($id)
    {
        $class = SchoolClass::findOrFail($id);
        $class->update(['is_active' => ! $class->is_active]);

        return back()->with('status', "Kelas {$class->label()} ".($class->is_active ? 'dibuka.' : 'ditutup.'));
    }

    public function destroy($id)
    {
        $class = SchoolClass::findOrFail($id);

        if ($class->users()->exists()) {
            return back()->withErrors(['kelas' => "Kelas {$class->label()} masih punya siswa. Tutup kelasnya, atau hapus dulu siswanya."]);
        }

        $class->delete();

        return back()->with('status', "Kelas {$class->label()} dihapus.");
    }

    private function form(SchoolClass $class)
    {
        return view('admin.classes.form', [
            'class' => $class,
            'schools' => SchoolClass::distinct()->orderBy('school_name')->pluck('school_name'),
        ]);
    }

    private function validated(Request $request, ?SchoolClass $class = null): array
    {
        $request->merge(['code' => Str::upper((string) $request->input('code')) ?: null]);

        $data = $request->validate([
            'school_name' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:50'],
            'code' => ['nullable', 'regex:/^[A-Z0-9]{4,10}$/', Rule::unique('school_classes')->ignore($class)],
            'is_active' => ['required', 'boolean'],
        ], [
            'school_name.required' => 'Nama sekolah wajib diisi.',
            'name.required' => 'Nama kelas wajib diisi.',
            'code.regex' => 'Kode masuk harus 4 sampai 10 huruf atau angka, tanpa spasi.',
            'code.unique' => 'Kode masuk itu sudah dipakai kelas lain.',
        ]);

        $data['code'] ??= $class?->code ?? SchoolClass::generateCode();

        return $data;
    }
}
