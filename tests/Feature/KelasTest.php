<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\StudentSubmission;
use App\Models\User;
use App\Services\StudentSubmissionExportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class KelasTest extends TestCase
{
    use RefreshDatabase;

    private function kelas(string $kode, string $sekolah = 'SDN 1', string $nama = '5A', bool $aktif = true): SchoolClass
    {
        return SchoolClass::create(['school_name' => $sekolah, 'name' => $nama, 'code' => $kode, 'is_active' => $aktif]);
    }

    private function siswa(SchoolClass $kelas, string $nama): User
    {
        $siswa = User::factory()->create(['name' => $nama, 'school_class_id' => $kelas->id]);
        StudentSubmission::create(['user_id' => $siswa->id, 'step_key' => 'ide_bisnis', 'payload' => [], 'answer_text' => "Ide {$nama}"]);

        return $siswa;
    }

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function masuk(string $kode, string $nama, ?string $absen)
    {
        return $this->from('/')->post('/login', ['kode_kelas' => $kode, 'name' => $nama, 'no_absen' => $absen]);
    }

    public function test_nama_dan_absen_yang_sama_di_kelas_berbeda_menjadi_siswa_berbeda(): void
    {
        $a = $this->kelas('KLSA1');
        $b = $this->kelas('KLSB2', 'SDN 2');

        foreach ([['klsa1', $a, '1'], ['KLSB2', $b, '1'], ['KLSA1', $a, null], ['KLSB2', $b, null]] as [$kode, $kelas, $absen]) {
            $this->masuk($kode, 'Budi', $absen)->assertRedirect(route('menu'));
            $this->assertSame($kelas->id, auth()->user()->school_class_id);
            auth()->logout();
        }
        $this->assertSame(2, User::count());

        $this->masuk('KLSA1', 'Siti', '1')->assertSessionHasErrors('no_absen');
    }

    public function test_profil_hanya_menolak_absen_ganda_di_kelas_yang_sama(): void
    {
        $a = $this->kelas('KLSA1');
        $this->siswa($a, 'Ani')->update(['no_absen' => '1']);
        $data = ['name' => 'Budi', 'no_absen' => '1'];

        $this->actingAs($this->siswa($a, 'Budi'))->postJson('/profile', $data)->assertStatus(422);
        $this->actingAs($this->siswa($this->kelas('KLSB2'), 'Budi'))->postJson('/profile', $data)->assertOk();
    }

    public function test_kode_salah_atau_kelas_ditutup_ditolak(): void
    {
        $this->kelas('TUTUP', aktif: false);

        foreach (['TUTUP', 'NGAWUR'] as $kode) {
            $this->masuk($kode, 'Budi', '1')->assertRedirect('/')->assertSessionHasErrors('kode_kelas');
        }
        $this->assertGuest();
        $this->assertSame(0, User::count());
        $this->followingRedirects()->masuk('TUTUP', 'Budi', '1')->assertSee('Kelas ini sedang ditutup');
    }

    public function test_siswa_hanya_bisa_masuk_lewat_popup_halaman_depan(): void
    {
        $this->get('/menu')->assertRedirect('/?masuk=1');
        $this->get('/play')->assertRedirect('/?masuk=1');
        $this->get('/login')->assertRedirect('/?masuk=1');
        $this->get('/register')->assertRedirect('/?masuk=1');
        $this->postJson('/bisnisku/ide-bisnis')->assertUnauthorized()->assertJsonPath('title', 'Sesi Habis');
        $this->get('/admin/login')->assertOk();

        $siswa = $this->siswa($this->kelas('KLSA1'), 'Budi');
        $this->post('/login', ['email' => $siswa->email, 'password' => 'password'])->assertSessionHasErrors('kode_kelas');
        $this->assertGuest();
    }

    public function test_menutup_kelas_mengeluarkan_siswa_yang_sedang_masuk(): void
    {
        $kelas = $this->kelas('KLSA1');
        $siswa = $this->siswa($kelas, 'Budi');
        $this->actingAs($siswa)->get('/menu')->assertOk();

        $kelas->update(['is_active' => false]);

        $this->actingAs($siswa->fresh())->followingRedirects()->get('/menu')
            ->assertSee('Kelasmu sedang ditutup')->assertSee('modal_kode_kelas');
        $this->assertGuest();
        $this->actingAs($siswa->fresh())->postJson('/bisnisku/ide-bisnis', ['ide' => 'a', 'alasan' => 'b'])->assertForbidden();
        $this->assertDatabaseHas('student_submissions', ['answer_text' => 'Ide Budi']);
    }

    public function test_admin_mengelola_kelas(): void
    {
        $this->actingAs($this->admin());
        $data = ['school_name' => "SDN Ma'arif", 'name' => '5A', 'is_active' => '1'];

        $this->get('/admin/classes/create')->assertOk();
        $this->post('/admin/classes', $data)->assertRedirect('/admin/classes');
        $kelas = SchoolClass::sole();
        $this->assertMatchesRegularExpression('/^[A-Z0-9]{5}$/', $kelas->code);
        $this->get('/admin/classes')->assertOk()->assertSee($kelas->code);

        $this->post('/admin/classes', [...$data, 'code' => strtolower($kelas->code)])->assertSessionHasErrors('code');
        $this->post('/admin/classes', [...$data, 'code' => 'A B!'])->assertSessionHasErrors('code');

        $this->get("/admin/classes/{$kelas->id}/edit")->assertOk();
        $this->post("/admin/classes/{$kelas->id}", [...$data, 'name' => '5B', 'code' => 'baru1'])->assertSessionHasNoErrors();
        $this->assertSame(['5B', 'BARU1'], [$kelas->fresh()->name, $kelas->fresh()->code]);

        $this->post("/admin/classes/{$kelas->id}/toggle");
        $this->assertFalse($kelas->fresh()->is_active);

        $siswa = $this->siswa($kelas, 'Budi');
        $this->post("/admin/classes/{$kelas->id}/delete")->assertSessionHasErrors('kelas');
        $this->assertModelExists($kelas);

        $siswa->delete();
        $this->post("/admin/classes/{$kelas->id}/delete")->assertSessionHasNoErrors();
        $this->assertModelMissing($kelas);
    }

    public function test_siswa_tidak_bisa_mengelola_kelas(): void
    {
        $this->actingAs($this->siswa($this->kelas('KLSA1'), 'Budi'));

        $this->get('/admin/classes')->assertRedirect(route('admin.login'));
        $this->post('/admin/classes', ['school_name' => 'X', 'name' => 'X', 'is_active' => '1'])->assertRedirect(route('admin.login'));
        $this->assertSame(1, SchoolClass::count());
    }

    public function test_daftar_dan_ekspor_disaring_per_kelas_atau_sekolah(): void
    {
        $a = $this->kelas('KLSA1');
        $this->siswa($a, 'Andi');
        $this->siswa($this->kelas('KLSB2', nama: '5B'), 'Bela');
        $this->siswa($this->kelas('KLSC3', 'SDN 2'), 'Citra');
        $this->actingAs($this->admin());

        $harapan = [
            '' => ['Andi', 'Bela', 'Citra'],
            (string) $a->id => ['Andi'],
            'sekolah:SDN 1' => ['Andi', 'Bela'],
        ];

        foreach ($harapan as $filter => $nama) {
            $filter = (string) $filter;
            $users = $this->get(route('admin.users.index', ['kelas' => $filter]))->assertOk()->viewData('users');
            $this->assertEqualsCanonicalizing($nama, $users->pluck('name')->all());

            $halaman = $this->get(route('admin.submissions.index', ['kelas' => $filter]))->assertOk();
            $this->assertEqualsCanonicalizing($nama, $halaman->viewData('submissions')->pluck('user.name')->all());
            $this->assertSame(count($nama), $halaman->viewData('counts')['ide_bisnis']);

            $excel = $this->ekspor($filter);
            foreach (['Rekap Progres Siswa', 'Semua Log Jawaban', '1. Ide Bisnis'] as $judul) {
                $sheet = $excel->getSheetByName($judul);
                $this->assertSame('Kelas', $sheet->getCell('D4')->getValue());
                $this->assertSame(4 + count($nama), $sheet->getHighestDataRow());
            }
            $this->assertSame('SDN 1 - 5A', $excel->getSheet(0)->getCell('D5')->getValue());
        }
        $this->get(route('admin.submissions.export-excel', ['kelas' => $a->id]))->assertOk();
    }

    public function test_migrasi_memindahkan_siswa_lama_ke_kelas_lama(): void
    {
        $this->artisan('migrate:rollback', ['--step' => 2]);
        $admin = $this->admin();
        $siswa = User::factory()->create();
        $this->artisan('migrate');

        $kelas = SchoolClass::sole();
        $this->assertSame('Kelas Lama', $kelas->name);
        $this->assertSame($kelas->id, $siswa->fresh()->school_class_id);
        $this->assertNull($admin->fresh()->school_class_id);
    }

    private function ekspor(string $filter)
    {
        $file = tempnam(sys_get_temp_dir(), 'sabi');
        try {
            ob_start();
            try {
                app(StudentSubmissionExportService::class)->export($filter)->sendContent();
            } finally {
                $isi = ob_get_clean();
            }
            file_put_contents($file, $isi);

            return IOFactory::load($file);
        } finally {
            unlink($file);
        }
    }
}
