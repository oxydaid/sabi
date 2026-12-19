<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Hasil Kerja - SABI</title>
        <link rel="icon" type="image/webp" href="{{ asset('assets/sabi.webp') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jua&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

        <style>
            .panel-hasil {
                scrollbar-width: thin;
                scrollbar-color: #A36E43 transparent;
            }

            /* Atap kios: garis oranye dan kuning dengan tepi bawah melengkung. */
            .atap-kios {
                height: 24px;
                background:
                    radial-gradient(circle at 10px 14px, #E8703A 9.5px, transparent 10px) 0 0 / 40px 100%,
                    radial-gradient(circle at 30px 14px, #FFD36B 9.5px, transparent 10px) 0 0 / 40px 100%,
                    repeating-linear-gradient(90deg, #E8703A 0 20px, #FFD36B 20px 40px) 0 0 / 100% 14px no-repeat;
            }
        </style>

        <x-kepala-app />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-[100dvh] h-[100dvh] overflow-hidden font-['Jua']">
        @php
            $jumlah = count($hasil);
            $berikutnya = $hasil->firstWhere('status', '!=', 'Selesai');
            $rute = [
                'Ide Bisnisku' => 'bisnisku.ide-bisnis',
                'Rencana Keuangan' => 'bisnisku.rencana-keuangan',
                'Pengembangan Bisnis' => 'bisnisku.pengembangan-bisnis',
            ];
            [$karakter, $ucapan] = match (true) {
                (bool) $teman => ['c_aksesoris', "Ini hasil kerja {$teman->name}."],
                $tab === 'teman' && $daftarTeman->isEmpty() => ['c_berpikir', 'Kiosnya masih kosong.'],
                $tab === 'teman' => ['c_menyapa', 'Yuk, mampir ke kios temanmu!'],
                ! $berikutnya => ['c_jempol', 'Hebat! Semua kerangmu sudah terkumpul.'],
                $selesai === 0 => ['c_ide', 'Selesaikan tugas untuk mengumpulkan kerang.'],
                default => ['c_kerang', 'Kurang '.($jumlah - $selesai).' kerang lagi. Ayo lanjutkan!'],
            };
        @endphp

        <div class="landscape-force">
            <div data-app-root data-content style="background-image: url('{{ asset('assets/pantai.webp') }}'); background-size: cover; background-position: center;">

                <div class="absolute left-0 right-0 -top-2 sm:-top-3 md:-top-4 flex justify-center px-4 z-20 pointer-events-none">
                    <h1><img src="{{ asset('assets/menuhasilkerja.webp') }}" alt="Hasil Kerja" class="h-20 sm:h-24 md:h-32 lg:h-36 xl:h-40 w-auto drop-shadow-xl animate-banner-float select-none"></h1>
                </div>

                <div class="absolute top-3 left-3 sm:top-4 sm:left-5 md:top-5 md:left-6 z-30">
                    <a href="{{ route('bisnisku') }}" data-sfx="hover" class="transition-transform hover:scale-105 active:scale-95 cursor-pointer block">
                        <img src="{{ asset('assets/left_button.webp') }}" alt="Kembali ke Menu Bisnisku" class="w-11 sm:w-13 md:w-16 h-auto drop-shadow-md">
                    </a>
                </div>

                <x-sound-settings />

                <!-- Karakter dan ucapannya -->
                <div class="absolute top-20 md:top-24 lg:top-44 bottom-1 left-2 md:left-4 lg:left-8 w-36 md:w-44 lg:w-64 flex flex-col items-center justify-end">
                    <p class="relative shrink-0 w-full rounded-2xl bg-white px-3 py-2 lg:px-5 lg:py-4 text-center text-sm md:text-base lg:text-2xl leading-snug text-[#6D360B] line-clamp-4 break-words">{{ $ucapan }}</p>
                    <div class="shrink-0 w-0 h-0 border-x-8 border-x-transparent border-t-[10px] border-t-white" aria-hidden="true"></div>
                    <img src="{{ asset('assets/'.$karakter.'.webp') }}" alt="" class="min-h-0 flex-1 max-h-[380px] w-full object-contain object-bottom animate-char-idle select-none">
                </div>

                <div class="absolute top-18 sm:top-20 md:top-28 lg:top-34 xl:top-38 bottom-2 md:bottom-3 left-40 md:left-52 lg:left-80 right-3 md:right-8 lg:right-14 flex flex-col">

                    <nav aria-label="Pilihan hasil kerja" class="shrink-0 flex gap-2 pl-5 md:pl-8">
                        @foreach (['saya' => 'Hasilku', 'teman' => "Teman Sekelas ({$daftarTeman->count()})"] as $kunci => $label)
                            <a href="{{ route('bisnisku.hasil', $kunci === 'teman' ? ['tab' => 'teman'] : []) }}" data-sfx="hover"
                               @if ($tab === $kunci) aria-current="page" @endif
                               class="flex items-center min-h-11 px-4 md:px-6 rounded-t-2xl border-4 border-b-0 text-sm md:text-lg lg:text-xl {{ $tab === $kunci ? 'bg-[#FFF8E7] border-[#8C5831] text-[#6D360B]' : 'bg-[#734220] border-[#5A3217] text-amber-100 hover:bg-[#8C5831]' }}">{{ $label }}</a>
                        @endforeach
                    </nav>

                    <div tabindex="0" role="region" aria-label="{{ $tab === 'teman' ? 'Hasil kerja teman sekelas' : 'Daftar hasil kerja' }}"
                         class="panel-hasil min-h-0 flex-1 overflow-y-auto rounded-3xl bg-[#FFF8E7] border-4 md:border-8 border-[#8C5831] p-3 md:p-5 lg:p-6 text-[#5C351B]">

                        @if ($tab === 'teman' && ! $teman)
                            @if ($daftarTeman->isEmpty())
                                <p class="py-6 text-center text-base md:text-xl">Belum ada teman sekelasmu yang menyelesaikan {{ $jumlah }} tugas. Kalau sudah ada, kiosnya muncul di sini.</p>
                            @else
                                <ul class="grid grid-cols-2 lg:grid-cols-3 gap-3 lg:gap-5">
                                    @foreach ($daftarTeman as $siswa)
                                        <li>
                                            <a href="{{ route('bisnisku.hasil', ['teman' => $siswa->id]) }}" data-sfx="hover"
                                               class="flex flex-col h-full overflow-hidden rounded-xl bg-white border-2 border-[#A36E43] transition-transform hover:-translate-y-1 active:scale-95">
                                                <div class="atap-kios shrink-0" aria-hidden="true"></div>
                                                <div class="flex-1 px-3 pt-1 pb-2">
                                                    <p class="text-base md:text-lg lg:text-xl leading-tight text-[#6D360B] line-clamp-2 break-words">{{ $siswa->name }}</p>
                                                    <p class="mt-1 text-sm font-semibold text-slate-700 font-['Plus_Jakarta_Sans'] line-clamp-2 break-words">{{ $siswa->hasil[0]['isi']['Ide produk'] ?? $siswa->hasil[0]['isi']['Jawaban'] }}</p>
                                                </div>
                                                <span class="bg-[#FFE3A3] px-3 py-1.5 text-center text-sm md:text-base text-[#6D360B]">Lihat hasil</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        @else
                            @if ($teman)
                                <div class="flex items-center justify-between gap-3">
                                    <h2 class="min-w-0 text-lg md:text-2xl text-[#6D360B] break-words">{{ $teman->name }}</h2>
                                    <a href="{{ route('bisnisku.hasil', ['tab' => 'teman']) }}" data-sfx="hover" class="shrink-0 flex items-center min-h-11 rounded-xl bg-[#FFE3A3] hover:bg-[#FFD36B] px-4 text-sm md:text-base text-[#6D360B]">Kios lain</a>
                                </div>
                            @else
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                                    <div class="flex gap-1 md:gap-2" aria-hidden="true">
                                        @foreach ($hasil as $item)
                                            <x-kerang :terisi="$item['status'] === 'Selesai'" class="w-8 md:w-10 lg:w-14 h-auto" />
                                        @endforeach
                                    </div>
                                    <p class="text-base md:text-lg lg:text-xl">{{ $berikutnya ? "{$selesai} dari {$jumlah} tugas selesai" : 'Kamu sudah menyelesaikan semua tugas' }}</p>
                                </div>
                            @endif

                            @foreach (($teman->hasil ?? $hasil)->groupBy('modul') as $modul => $tugas)
                                <section class="mt-4 lg:mt-6">
                                    <h2 class="inline-block rounded-lg bg-[#734220] px-4 py-1 text-base md:text-lg lg:text-xl text-amber-100">{{ $modul }}</h2>

                                    @foreach ($tugas as $item)
                                        <div class="mt-2 rounded-2xl border-2 p-3 lg:p-4 {{ $item['isi'] ? 'bg-white border-[#E5C08C]' : 'border-dashed border-[#C79A66]' }}">
                                            <div class="flex items-center gap-3">
                                                <x-kerang :terisi="$item['status'] === 'Selesai'" class="shrink-0 w-7 lg:w-9 h-auto" />
                                                <div class="min-w-0 flex-1">
                                                    <h3 class="text-sm md:text-base lg:text-lg leading-tight">{{ $item['judul'] }}</h3>
                                                    <p class="text-xs md:text-sm {{ ['Selesai' => 'text-emerald-800', 'Belum tepat' => 'text-red-700'][$item['status']] ?? 'text-[#7A5233]' }}">{{ $item['status'] }}</p>
                                                </div>
                                                @if (! $teman && $berikutnya && $item['judul'] === $berikutnya['judul'])
                                                    <a href="{{ route($rute[$modul]) }}" data-sfx="hover" class="shrink-0 flex items-center min-h-11 rounded-xl bg-[#FFC53D] hover:bg-[#FFB300] active:scale-95 transition-transform px-4 text-sm md:text-base text-[#5C351B]">{{ $item['isi'] ? 'Coba lagi' : 'Kerjakan' }}</a>
                                                @endif
                                            </div>
                                            @if ($item['isi'])
                                                <dl class="mt-2 space-y-2 font-['Plus_Jakarta_Sans']">
                                                    @foreach ($item['isi'] as $label => $teks)
                                                        <div>
                                                            @if ($label === 'Jawaban')
                                                                <dt class="sr-only">{{ $label }}</dt>
                                                            @else
                                                                <dt class="text-xs md:text-sm font-bold text-[#8A4416]">{{ $label }}</dt>
                                                            @endif
                                                            <dd class="text-sm md:text-base font-semibold text-slate-800 whitespace-pre-line break-words">{{ $teks }}</dd>
                                                        </div>
                                                    @endforeach
                                                </dl>
                                            @endif
                                        </div>
                                    @endforeach
                                </section>
                            @endforeach
                        @endif

                    </div>
                </div>

            </div>
        </div>
    </body>
</html>
