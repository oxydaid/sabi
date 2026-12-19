<?php

namespace App\Http\Controllers\Admin;

use App\Models\SchoolClass;
use App\Models\StudentSubmission;
use App\Services\StudentSubmissionExportService;
use Illuminate\Http\Request;

class AdminSubmissionController extends AdminController
{
    public function index(Request $request)
    {
        $stepFilter = $request->query('module');
        $search = $request->query('q');
        $kelas = $request->query('kelas');
        $inKelas = fn () => StudentSubmission::query()
            ->when($kelas, fn ($q) => $q->whereHas('user', fn ($u) => $u->inKelas($kelas)));

        $query = $inKelas()->with('user.schoolClass')->latest();

        if ($stepFilter) {
            $query->where('step_key', $stepFilter);
        }

        if ($search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $submissions = $query->paginate(15)->withQueryString();

        $perStep = $inKelas()->selectRaw('step_key, COUNT(*) as jumlah')->groupBy('step_key')->pluck('jumlah', 'step_key');
        $counts = ['all' => $perStep->sum()];
        foreach (['ide_bisnis', 'game_belanja', 'hitung_modal', 'hitung_total_usaha', 'studi_kasus_tabungan', 'studi_kasus_investasi'] as $step) {
            $counts[$step] = (int) $perStep->get($step, 0);
        }

        $classes = SchoolClass::orderBy('school_name')->orderBy('name')->get();

        return view('admin.submissions.index', compact('submissions', 'counts', 'stepFilter', 'search', 'kelas', 'classes'));
    }

    public function exportExcel(Request $request, StudentSubmissionExportService $exportService)
    {
        return $exportService->export($request->query('kelas'));
    }

    public function destroy($id)
    {
        $submission = StudentSubmission::findOrFail($id);
        $submission->delete();

        return back()->with('status', 'Jawaban siswa berhasil dihapus.');
    }
}
