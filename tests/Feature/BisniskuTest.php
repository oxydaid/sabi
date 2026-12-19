<?php

namespace Tests\Feature;

use App\Models\GameLevel;
use App\Models\SchoolClass;
use App\Models\SpendingItem;
use App\Models\StudentSubmission;
use App\Models\User;
use App\Services\StudentSubmissionExportService;
use Database\Seeders\SpendingItemSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class BisniskuTest extends TestCase
{
    use RefreshDatabase;

    public function test_game_belanja_hanya_menerima_tiga_barang_benar_yang_berbeda(): void
    {
        $this->seed(SpendingItemSeeder::class);
        $this->actingAs(User::factory()->create());
        $benar = SpendingItem::where('is_correct', true)->pluck('id')->all();
        $salah = SpendingItem::where('is_correct', false)->value('id');

        $ditolak = [
            [$benar[0], $benar[0], $benar[0]],
            [$benar[0], (string) $benar[0], $benar[1]],
            [$benar[0], $benar[1], $salah],
            [$benar[0], $benar[1], [$benar[2]]],
            [...$benar, $salah],
            'bukan-array',
        ];

        foreach ($ditolak as $ids) {
            $this->postJson(route('bisnisku.rencana-keuangan.game'), ['selected_ids' => $ids])
                ->assertOk()
                ->assertJson(['is_correct' => false]);
        }
        $this->assertDatabaseCount('student_submissions', 0);

        $this->postJson(route('bisnisku.rencana-keuangan.game'), ['selected_ids' => $benar])
            ->assertOk()
            ->assertJson(['is_correct' => true, 'total_spending' => 700000]);
        $this->assertSame($benar, StudentSubmission::sole()->payload['selected_ids']);
    }

    public function test_halaman_hasil_menampilkan_jawaban_milik_siswa_sendiri(): void
    {
        $this->get('/bisnisku/hasil')->assertRedirect('/?masuk=1');
        $this->seed(SpendingItemSeeder::class);
        $siswa = User::factory()->create();
        $lain = User::factory()->create();
        StudentSubmission::create(['user_id' => $lain->id, 'step_key' => 'ide_bisnis', 'payload' => ['ide' => 'Rahasia teman', 'alasan' => 'x'], 'answer_text' => 'x']);

        $this->actingAs($siswa)->get('/bisnisku/hasil')->assertOk()
            ->assertSee('0 dari 6')->assertSee('Belum dikerjakan')->assertDontSee('Rahasia teman');

        $this->postJson(route('bisnisku.ide-bisnis.submit'), ['ide' => '<b>Lampu</b>', 'alasan' => 'Unik']);
        $this->postJson(route('bisnisku.rencana-keuangan.game'), ['selected_ids' => SpendingItem::where('is_correct', true)->pluck('id')->all()]);
        $this->postJson(route('bisnisku.rencana-keuangan.hitung-modal'), ['answer' => '5000']);

        $this->get('/bisnisku/hasil')->assertOk()->assertHeader('Cache-Control', 'no-store, private')
            ->assertSee('2 dari 6')->assertSee('<b>Lampu</b>')->assertSee('Rp700.000')->assertSee('Gaji dua pegawai')
            ->assertSee('Rp5.000')->assertSee('Belum tepat');

        $this->postJson(route('bisnisku.rencana-keuangan.hitung-modal'), ['answer' => '300000']);
        $this->postJson(route('bisnisku.pengembangan-bisnis.hitung-total'), ['jawaban' => '1800000']);
        $this->postJson(route('bisnisku.pengembangan-bisnis.tabungan'), ['jawaban' => 'Untuk darurat']);
        $this->postJson(route('bisnisku.pengembangan-bisnis.investasi'), ['jawaban' => 'Mesin baru']);
        $this->get('/bisnisku/hasil')->assertSee('menyelesaikan semua tugas')->assertSee('Mesin baru')->assertDontSee('Belum');
        $this->get('/bisnisku')->assertSee(route('bisnisku.hasil'));
    }

    public function test_halaman_hasil_hanya_menampilkan_teman_sekelas_yang_sudah_selesai(): void
    {
        $kelas = SchoolClass::create(['school_name' => 'SD A', 'name' => '5A', 'code' => 'AAAAA']);
        $kelasLain = SchoolClass::create(['school_name' => 'SD A', 'name' => '5B', 'code' => 'BBBBB']);
        $buat = function (string $nama, SchoolClass $kelas, bool $modalBenar = true, int $jumlah = 6) {
            $siswa = User::factory()->create(['name' => $nama, 'school_class_id' => $kelas->id]);
            $tugas = ['ide_bisnis' => ['ide' => "Produk {$nama}", 'alasan' => "Alasan {$nama}"], 'game_belanja' => [], 'hitung_modal' => ['is_correct' => $modalBenar],
                'hitung_total_usaha' => [], 'studi_kasus_tabungan' => [], 'studi_kasus_investasi' => []];
            foreach (array_slice($tugas, 0, $jumlah) as $step => $payload) {
                StudentSubmission::create(['user_id' => $siswa->id, 'step_key' => $step, 'payload' => $payload, 'answer_text' => "Jawaban {$nama}"]);
            }

            return $siswa;
        };
        $selesai = $buat('Siti', $kelas);
        $belum = $buat('Bayu', $kelas, jumlah: 5);
        $salah = $buat('Dewi', $kelas, modalBenar: false);
        $luar = $buat('Rangga', $kelasLain);

        $this->actingAs($buat('Aku', $kelas, jumlah: 1));
        $this->get('/bisnisku/hasil?tab=teman')->assertOk()->assertSee('Teman Sekelas (1)')->assertSee('Produk Siti')
            ->assertDontSee('Bayu')->assertDontSee('Dewi')->assertDontSee('Rangga')->assertDontSee('Produk Aku');
        $this->get("/bisnisku/hasil?teman={$selesai->id}")->assertOk()->assertSee('Alasan Siti');
        foreach ([$belum, $salah, $luar] as $siswa) {
            $this->get("/bisnisku/hasil?teman={$siswa->id}")->assertOk()->assertDontSee($siswa->name);
        }

        $this->actingAs(User::factory()->create());
        $this->get('/bisnisku/hasil?tab=teman')->assertOk()->assertSee('Teman Sekelas (0)')->assertDontSee('Siti');
    }

    public function test_satu_siswa_hanya_punya_satu_baris_per_tugas(): void
    {
        $siswa = User::factory()->create();
        StudentSubmission::create(['user_id' => $siswa->id, 'step_key' => 'ide_bisnis', 'payload' => [], 'answer_text' => 'a']);

        $this->expectException(\Illuminate\Database\UniqueConstraintViolationException::class);
        StudentSubmission::create(['user_id' => $siswa->id, 'step_key' => 'ide_bisnis', 'payload' => [], 'answer_text' => 'b']);
    }

    public function test_skor_mini_game_dibatasi_isi_peta(): void
    {
        $level = GameLevel::create(['title' => 'L1', 'is_active' => true, 'map_data' => ['coins' => [[], [], []], 'npcs' => [[], []]]]);
        $siswa = User::factory()->create(['quiz_points' => 5]);

        $this->actingAs($siswa)->postJson(route('minigame.submit'), ['coins' => 999999, 'quiz_correct' => 999])
            ->assertOk()->assertJson(['earned_points' => 3 + 20]);
        $this->assertSame(28, $siswa->fresh()->quiz_points);
    }

    public function test_login_dibatasi_jumlah_percobaan(): void
    {
        for ($i = 0; $i < 30; $i++) {
            $this->post('/login', ['kode_kelas' => 'SALAH', 'name' => 'Budi']);
        }
        $this->post('/login', ['kode_kelas' => 'SALAH', 'name' => 'Budi'])->assertStatus(429);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => 'a@b.test', 'password' => 'x']);
        }
        $this->post('/admin/login', ['email' => 'a@b.test', 'password' => 'x'])->assertStatus(429);
    }

    public function test_halaman_materi_terbuka_tanpa_menulis_ke_database(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $this->actingAs(User::factory()->create());
        $kolom = fn () => [\DB::table('page_contents')->count(), \DB::table('instrument_items')->count()];
        $sebelum = $kolom();

        foreach (['asal-usul', 'alat-musik-oklik', 'profil-seniman'] as $slug) {
            $this->get("/page/{$slug}")->assertOk();
        }
        $this->assertSame($sebelum, $kolom());
        $this->get('/page/alat-musik-oklik')->assertViewHas('instruments', fn ($daftar) => count($daftar) === 4);
    }

    public function test_ekspor_menyimpan_jawaban_berawalan_sama_dengan_sebagai_teks(): void
    {
        $jawaban = ['=saya mau nabung', '=HYPERLINK("http://contoh.test","klik")'];

        foreach ($jawaban as $teks) {
            StudentSubmission::create([
                'user_id' => User::factory()->create(['name' => $teks])->id,
                'step_key' => 'studi_kasus_investasi',
                'payload' => ['jawaban' => $teks],
                'answer_text' => $teks,
            ]);
        }

        $file = tempnam(sys_get_temp_dir(), 'sabi');
        try {
            ob_start();
            try {
                app(StudentSubmissionExportService::class)->export()->sendContent();
            } finally {
                $isi = ob_get_clean();
            }
            file_put_contents($file, $isi);
            $excel = IOFactory::load($file);
        } finally {
            unlink($file);
        }

        $sheet = $excel->getSheetByName('3. Pengembangan Bisnis');
        $hasil = [];
        foreach ([5, 6] as $row) {
            $this->assertSame(DataType::TYPE_STRING, $sheet->getCell("B{$row}")->getDataType());
            $this->assertSame(DataType::TYPE_STRING, $sheet->getCell("G{$row}")->getDataType());
            $hasil[] = $sheet->getCell("G{$row}")->getValue();
        }
        $this->assertEqualsCanonicalizing($jawaban, $hasil);
        $this->assertSame(DataType::TYPE_NUMERIC, $sheet->getCell('A5')->getDataType());
    }
}
