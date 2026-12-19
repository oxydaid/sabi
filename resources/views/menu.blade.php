<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

        <title>Menu Utama - SABI</title>
        <link rel="icon" type="image/webp" href="{{ asset('assets/sabi.webp') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jua&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

        <script>
            try {
                if (sessionStorage.getItem('app.booted') === '1') {
                    document.documentElement.classList.add('app-booted');
                }
            } catch {
            }
        </script>
        <style>
            

            /* ============================================================
               ANIMASI PANTAI, KARAKTER & KAPAL LAUT
               ============================================================ */
            @keyframes charSlideInLeft {
                0% {
                    opacity: 0;
                    transform: translateX(-140px) translateY(50px) scale(0.9);
                }
                70% {
                    opacity: 1;
                    transform: translateX(12px) translateY(-5px) scale(1.02);
                }
                100% {
                    opacity: 1;
                    transform: translateX(0) translateY(0) scale(1);
                }
            }

            @keyframes charIdleFloat {
                0%, 100% {
                    transform: translateY(0) rotate(0deg);
                }
                50% {
                    transform: translateY(-6px) rotate(-0.8deg);
                }
            }

            @keyframes shipSail {
                0% {
                    transform: translate3d(100vw, 0, 0);
                }
                100% {
                    transform: translate3d(-450px, 0, 0);
                }
            }

            @keyframes shipBob {
                0%, 100% {
                    transform: translate3d(0, 0, 0) rotate(0deg);
                }
                50% {
                    transform: translate3d(0, -6px, 0) rotate(-1.5deg);
                }
            }

            @keyframes treeSwaySmooth {
                0%, 100% {
                    transform: translate3d(0, 0, 0) rotate(0deg);
                }
                50% {
                    transform: translate3d(0, 0, 0) rotate(1.8deg);
                }
            }

            @keyframes charIdleSmooth {
                0%, 100% {
                    transform: translate3d(0, 0, 0);
                }
                50% {
                    transform: translate3d(0, -6px, 0);
                }
            }

            @keyframes bubbleFloatSmooth {
                0%, 100% {
                    transform: translate3d(0, 0, 0);
                }
                50% {
                    transform: translate3d(0, -5px, 0);
                }
            }

            .animate-ship-sail {
                position: absolute;
                left: 0;
                animation: shipSail 38s linear infinite;
                will-change: transform;
                contain: layout style paint;
            }

            .animate-ship-bob {
                animation: shipBob 3.5s ease-in-out infinite;
                will-change: transform;
            }

            .animate-tree-sway {
                transform-origin: bottom center;
                animation: treeSwaySmooth 6s ease-in-out infinite;
                will-change: transform;
                contain: layout style paint;
            }

            .animate-char-idle {
                animation: charIdleSmooth 3.5s ease-in-out infinite;
                will-change: transform;
            }

            .animate-bubble-float {
                animation: bubbleFloatSmooth 3.8s ease-in-out infinite;
                will-change: transform;
            }

            /* Efek Tombol Kayu */
            .wooden-btn {
                background: linear-gradient(180deg, #A85D25 0%, #8D4715 20%, #A0551E 32%, #75370E 68%, #914B17 74%, #5A2505 100%);
                border: 3.5px solid #3D1804;
                box-shadow: 0 8px 16px rgba(0,0,0,0.35), 0 5px 0 #280E02, inset 0 2px 0 rgba(255,255,255,0.25), inset 0 -2px 0 rgba(0,0,0,0.35);
                transition: all 0.2s ease-in-out;
            }

            .wooden-btn:hover {
                filter: brightness(1.08);
                transform: translateX(-4px) scale(1.02);
                box-shadow: 0 12px 20px rgba(0,0,0,0.4), 0 6px 0 #280E02, inset 0 2px 0 rgba(255,255,255,0.35), inset 0 -2px 0 rgba(0,0,0,0.35);
            }

            .wooden-btn:active {
                transform: translateY(3px) scale(0.99);
                box-shadow: 0 2px 6px rgba(0,0,0,0.4), 0 2px 0 #280E02, inset 0 1px 0 rgba(255,255,255,0.2);
            }

            .wood-text-shadow {
                text-shadow: 2px 2px 0 #3D1804, -2px -2px 0 #3D1804, 2px -2px 0 #3D1804, -2px 2px 0 #3D1804, 0 3px 5px rgba(0,0,0,0.5);
            }

            /* Custom Range Slider */
            input[type=range] {
                -webkit-appearance: none;
                background: transparent;
            }
            input[type=range]:focus {
                outline: none;
            }
            input[type=range]::-webkit-slider-runnable-track {
                width: 100%;
                height: 12px;
                cursor: pointer;
                background: #E2B774;
                border-radius: 9999px;
                border: 2px solid #5A2505;
                box-shadow: inset 0 2px 4px rgba(0,0,0,0.2);
            }
            input[type=range]::-webkit-slider-thumb {
                height: 24px;
                width: 24px;
                border-radius: 50%;
                background: #2D7BFF;
                border: 3px solid #FFFFFF;
                cursor: pointer;
                -webkit-appearance: none;
                margin-top: -7px;
                box-shadow: 0 3px 6px rgba(0,0,0,0.3);
            }
        </style>

        <x-kepala-app />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-[100dvh] h-[100dvh] overflow-hidden font-['Jua'] select-none">
        @php
            $menuBackground = asset('assets/pantai.webp');
        @endphp

        <!-- Loader -->
        
        </div>

        <div class="landscape-force">
            <div data-app-root data-content style="background-image: url('{{ $menuBackground }}'); background-size: cover; background-position: center;">
                
                <!-- ============================================================
                     1. KAPAL LAUT DI CAKRAWALA (SMOOTH ANIMATED)
                     ============================================================ -->
                <div class="animate-ship-sail z-5 pointer-events-none" style="top: 37%;">
                    <div class="animate-ship-bob pointer-events-none">
                        <img src="{{ asset('assets/kapal.webp') }}" 
                             alt="Kapal Laut" 
                             class="w-[140px] sm:w-[190px] md:w-[240px] lg:w-[270px] h-auto drop-shadow-md select-none pointer-events-none">
                    </div>
                </div>

                <!-- ============================================================
                     2. DEKORASI POHON KIRI & KANAN (SMOOTH ANIMATED)
                     ============================================================ -->
                <div class="absolute z-10 pointer-events-none -top-4 sm:-top-8 md:-top-10 -left-24 sm:-left-36 md:-left-48">
                    <div class="animate-tree-sway pointer-events-none">
                        <img src="{{ asset('assets/pohon.webp') }}" 
                             alt="Pohon Kiri" 
                             class="h-[58dvh] sm:h-[75dvh] md:h-[88dvh] w-auto drop-shadow-md select-none opacity-85 sm:opacity-100 pointer-events-none">
                    </div>
                </div>

                <div class="absolute z-10 pointer-events-none -top-4 sm:-top-8 md:-top-10 -right-24 sm:-right-36 md:-right-48 scale-x-[-1]">
                    <div class="animate-tree-sway pointer-events-none" style="animation-delay: -3s;">
                        <img src="{{ asset('assets/pohon.webp') }}" 
                             alt="Pohon Kanan (Mirrored)" 
                             class="h-[58dvh] sm:h-[75dvh] md:h-[88dvh] w-auto drop-shadow-md select-none opacity-85 sm:opacity-100 pointer-events-none">
                    </div>
                </div>

                <!-- ============================================================
                     3. TOP BAR: LOGO SABI (KIRI) & PROFIL / POIN / SETTING (KANAN)
                     ============================================================ -->
                <div class="absolute top-2.5 left-3 sm:top-4 sm:left-5 md:top-5 md:left-6 z-30 flex items-center">
                    <img src="{{ asset('assets/sabi.webp') }}" alt="SABI" class="w-20 sm:w-28 md:w-36 lg:w-44 h-auto drop-shadow-lg transition-transform hover:scale-105 select-none">
                </div>



                <!-- ============================================================
                     4. KARAKTER C_MENYAPA & CLOUD CHAT (DI SISI KIRI)
                     ============================================================ -->
                <!-- Karakter c_menyapa (Berada di kiri bawah di layer belakang z-20, ukuran berbasis tinggi container %) -->
                <div class="absolute z-20 pointer-events-none animate-char-entrance-left bottom-0 left-0 sm:left-2 md:left-4 lg:left-6 h-[68%] sm:h-[74%] md:h-[80%] max-h-[min(560px,48vw)] flex items-end">
                    <div class="animate-char-idle h-full flex items-end">
                        <img src="{{ asset('assets/c_menyapa.webp') }}" 
                             alt="Karakter Menyapa" 
                             class="h-full w-auto max-h-full object-contain object-bottom drop-shadow-[0_12px_18px_rgba(0,0,0,0.3)] select-none pointer-events-none">
                    </div>
                </div>

                <!-- Cloud Chat Bubble (Dekat dengan Karakter, Layer Depan z-30) -->
                <div class="absolute z-30 left-[180px] sm:left-[210px] md:left-[270px] lg:left-[330px] xl:left-[380px] pendek:left-[calc(100dvh*0.56+1rem)] pendek:right-[calc((100dvh-5.4rem)*0.85+3rem)] top-[40%] sm:top-[42%] md:top-[44%] -translate-y-1/2 max-w-[180px] sm:max-w-[230px] md:max-w-[300px] lg:max-w-[360px] xl:max-w-[400px] pendek:max-w-[20rem] pointer-events-auto animate-bubble-float select-none">
                    <div class="relative" style="filter: drop-shadow(-6px 6px 0 #7FBFC9);">
                        <!-- White Speech Bubble Box -->
                        <div class="bg-white rounded-[18px] sm:rounded-[22px] md:rounded-[28px] px-3 sm:px-4 md:px-5 py-2 sm:py-3 md:py-3.5 text-left shadow-sm">
                            <p class="text-[#785135] text-xs sm:text-xs md:text-sm lg:text-base xl:text-lg pendek:text-base font-['Jua'] leading-snug sm:leading-relaxed tracking-wide">
                                Halo <span id="greetingUserName">{{ auth()->user()->name ?? 'Teman' }}</span>! Selamat datang di SABI! Yuk, belajar jadi pengusaha hebat dengan cara yang asyik 
                            </p>
                        </div>

                        <!-- Ekor Cloud Chat di Pojok Kiri Bawah mengarah ke Karakter -->
                        <div class="absolute -bottom-2.5 left-4 sm:left-6 w-5 sm:w-6 md:w-7 h-3.5 sm:h-4 md:h-5 overflow-visible pointer-events-none">
                            <svg viewBox="0 0 28 20" class="w-full h-full fill-white overflow-visible">
                                <path d="M0,0 L24,0 C16,8 6,15 -10,20 C-2,12 0,6 0,0 Z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- ============================================================
                     5. TOMBOL MENU UTAMA (GAMBAR TOMBOL KUSTOM)
                     ============================================================ -->
                <div class="absolute right-3 sm:right-5 md:right-7 lg:right-10 xl:right-14 top-[52%] -translate-y-1/2 pendek:top-[3.7rem] pendek:translate-y-0 z-30 flex flex-col items-center gap-2 sm:gap-2.5 md:gap-3 lg:gap-3.5 w-[190px] sm:w-[240px] md:w-[300px] lg:w-[370px] xl:w-[420px] pendek:gap-[0.35rem] pendek:w-[calc((100dvh-5.4rem)*0.85)]">
                    
                    <!-- 1. Tombol MULAI BISNISKU -->
                    <a href="{{ route('bisnisku') }}" 
                       data-sfx="hover" 
                       class="block w-full transition-transform hover:scale-105 active:scale-95 cursor-pointer">
                        <img src="{{ asset('assets/mulaibisnisku_button.webp') }}" 
                             alt="Mulai Bisnisku" 
                             class="w-full h-auto drop-shadow-xl select-none pointer-events-none">
                    </a>

                    <!-- 2. Tombol PANDUAN / PETUNJUK -->
                    <a href="{{ route('petunjuk') }}" 
                       data-sfx="hover" 
                       class="block w-full transition-transform hover:scale-105 active:scale-95 cursor-pointer">
                        <img src="{{ asset('assets/panduan_button.webp') }}" 
                             alt="Panduan" 
                             class="w-full h-auto drop-shadow-xl select-none pointer-events-none">
                    </a>

                    <!-- 3. Tombol TENTANG MEDIA -->
                    <a href="{{ route('page', ['slug' => 'tentang-media']) }}" 
                       data-sfx="hover" 
                       class="block w-full transition-transform hover:scale-105 active:scale-95 cursor-pointer">
                        <img src="{{ asset('assets/tentang_button.webp') }}" 
                             alt="Tentang Media" 
                             class="w-full h-auto drop-shadow-xl select-none pointer-events-none">
                    </a>

                    <!-- 4. Tombol EXIT (Keluar Web) -->
                    <button type="button" 
                            onclick="handleExitWeb()" 
                            data-sfx="hover" 
                            class="block w-full transition-transform hover:scale-105 active:scale-95 cursor-pointer border-none bg-transparent p-0">
                        <img src="{{ asset('assets/exit_button.webp') }}" 
                             alt="Keluar" 
                             class="w-full h-auto drop-shadow-xl select-none pointer-events-none">
                    </button>

                </div>

                <form id="globalLogoutForm" method="POST" action="{{ route('logout') }}" class="hidden">
                    @csrf
                </form>

                <!-- ============================================================
                     6. PENGATURAN SUARA & PROFIL (KOMPONEN TOP RIGHT)
                     ============================================================ -->
                <x-sound-settings :showProfile="true" />

                <!-- ============================================================
                     7. POP-UP MODAL KONFIRMASI KELUAR (THEME PAPAN KAYU SABI)
                     ============================================================ -->
                <div id="exitModal" 
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/65 backdrop-blur-sm opacity-0 pointer-events-none transition-all duration-300 font-['Jua'] select-none">
                    
                    <!-- Backdrop -->
                    <div class="absolute inset-0" onclick="closeExitModal()"></div>

                    <!-- Modal Box Papan Kayu -->
                    <div id="exitBox" 
                         class="relative z-10 w-full max-w-[420px] transform scale-90 transition-all duration-300 rounded-3xl border-4 border-[#3D1804] px-6 py-6 shadow-[0_20px_40px_rgba(0,0,0,0.5),0_8px_0_#280E02,inset_0_2px_0_rgba(255,255,255,0.25),inset_0_-3px_0_rgba(0,0,0,0.35)]"
                         style="background: linear-gradient(180deg, #9E531F 0%, #7E3E11 25%, #9E531F 30%, #6E330C 65%, #8A4416 70%, #522204 100%);">
                        
                        <!-- 4 Baut Sudut -->
                        <div class="absolute top-3 left-3 w-4 h-4 rounded-full bg-gradient-to-br from-[#E6BC7E] to-[#6A3F14] border border-[#3E1A04] shadow-inner flex items-center justify-center text-xs text-[#3E1A04] font-black select-none pointer-events-none"></div>
                        <div class="absolute top-3 right-3 w-4 h-4 rounded-full bg-gradient-to-br from-[#E6BC7E] to-[#6A3F14] border border-[#3E1A04] shadow-inner flex items-center justify-center text-xs text-[#3E1A04] font-black select-none pointer-events-none"></div>
                        <div class="absolute bottom-3 left-3 w-4 h-4 rounded-full bg-gradient-to-br from-[#E6BC7E] to-[#6A3F14] border border-[#3E1A04] shadow-inner flex items-center justify-center text-xs text-[#3E1A04] font-black select-none pointer-events-none"></div>
                        <div class="absolute bottom-3 right-3 w-4 h-4 rounded-full bg-gradient-to-br from-[#E6BC7E] to-[#6A3F14] border border-[#3E1A04] shadow-inner flex items-center justify-center text-xs text-[#3E1A04] font-black select-none pointer-events-none"></div>

                        <!-- Tombol Tutup (X) -->
                        <button type="button" 
                                onclick="closeExitModal()" 
                                class="absolute -top-3.5 -right-3.5 w-10 h-10 rounded-full bg-gradient-to-b from-[#EF4444] to-[#B91C1C] hover:from-[#F87171] hover:to-[#DC2626] text-white font-bold text-lg flex items-center justify-center border-2 border-white shadow-[0_4px_8px_rgba(0,0,0,0.3)] transition-transform hover:scale-110 active:scale-95 cursor-pointer z-20"
                                title="Tutup">
                            <svg class="w-5 h-5 text-white stroke-[2.8]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>

                        <!-- Header Modal -->
                        <div class="text-center mb-3.5 pt-1">
                            <h2 class="text-2xl sm:text-3xl font-bold text-[#FFF2A6] tracking-wide" 
                                style="text-shadow: 2px 2px 0 #3D1804, -2px -2px 0 #3D1804, 2px -2px 0 #3D1804, -2px 2px 0 #3D1804, 0 4px 6px rgba(0,0,0,0.4);">
                                Konfirmasi Keluar
                            </h2>
                            <p class="text-xs text-[#FFE8A3] font-medium mt-1">
                                Apakah kamu yakin ingin keluar dari petualangan SABI?
                            </p>
                        </div>

                        <!-- Kartu Perkamen Dalam -->
                        <div class="rounded-2xl border-3 border-[#612A07] bg-gradient-to-b from-[#FFFDF0] to-[#FCEEC7] p-4 sm:p-5 shadow-[inset_0_2px_4px_rgba(0,0,0,0.15)] text-center space-y-4">
                            <p class="text-xs sm:text-sm text-[#785135] font-semibold leading-relaxed font-['Plus_Jakarta_Sans']">
                                Progres dan catatan belajarmu telah tersimpan. Kamu dapat kembali melanjutkan belajar kapan saja!
                            </p>

                            <div class="flex flex-col sm:flex-row items-center gap-2.5 pt-1">
                                <!-- Tombol Batal / Lanjut Belajar -->
                                <button type="button" 
                                        onclick="closeExitModal()" 
                                        data-sfx="click"
                                        class="w-full flex-1 rounded-full border-3 border-white/90 bg-gradient-to-b from-[#4ADE80] via-[#22C55E] to-[#15803D] py-2.5 text-white font-bold text-sm sm:text-base tracking-wide shadow-[0_5px_0_#0F5128] hover:brightness-110 active:translate-y-[2px] active:shadow-[0_2px_0_#0F5128] transition-all cursor-pointer font-['Jua']">
                                    Lanjut Belajar
                                </button>

                                <!-- Tombol Ya, Keluar -->
                                <button type="button" 
                                        onclick="confirmExitAction()" 
                                        data-sfx="click"
                                        class="w-full sm:w-auto px-6 rounded-full border-3 border-white/90 bg-gradient-to-b from-[#EF4444] via-[#DC2626] to-[#B91C1C] py-2.5 text-white font-bold text-sm sm:text-base tracking-wide shadow-[0_5px_0_#7F1D1D] hover:brightness-110 active:translate-y-[2px] active:shadow-[0_2px_0_#7F1D1D] transition-all cursor-pointer font-['Jua']">
                                    Ya, Keluar
                                </button>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ============================================================
                     8. POP-UP MODAL IDENTITAS USER (THEME PAPAN KAYU)
                     ============================================================ -->
                <div id="profileModal" 
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/65 backdrop-blur-sm opacity-0 pointer-events-none transition-all duration-300 font-['Jua'] select-none">
                    
                    <!-- Backdrop -->
                    <div class="absolute inset-0" onclick="closeProfileModal()"></div>

                    <!-- Modal Box Papan Kayu -->
                    <div id="profileBox" 
                         class="relative z-10 w-full max-w-[430px] pendek:max-w-[36rem] transform scale-90 transition-all duration-300 rounded-3xl border-4 border-[#3D1804] px-6 py-6 shadow-[0_20px_40px_rgba(0,0,0,0.5),0_8px_0_#280E02,inset_0_2px_0_rgba(255,255,255,0.25),inset_0_-3px_0_rgba(0,0,0,0.35)]"
                         style="background: linear-gradient(180deg, #9E531F 0%, #7E3E11 25%, #9E531F 30%, #6E330C 65%, #8A4416 70%, #522204 100%);">
                        
                        <!-- 4 Baut Sudut -->
                        <div class="absolute top-3 left-3 w-4 h-4 rounded-full bg-gradient-to-br from-[#E6BC7E] to-[#6A3F14] border border-[#3E1A04] shadow-inner flex items-center justify-center text-xs text-[#3E1A04] font-black select-none pointer-events-none"></div>
                        <div class="absolute top-3 right-3 w-4 h-4 rounded-full bg-gradient-to-br from-[#E6BC7E] to-[#6A3F14] border border-[#3E1A04] shadow-inner flex items-center justify-center text-xs text-[#3E1A04] font-black select-none pointer-events-none"></div>
                        <div class="absolute bottom-3 left-3 w-4 h-4 rounded-full bg-gradient-to-br from-[#E6BC7E] to-[#6A3F14] border border-[#3E1A04] shadow-inner flex items-center justify-center text-xs text-[#3E1A04] font-black select-none pointer-events-none"></div>
                        <div class="absolute bottom-3 right-3 w-4 h-4 rounded-full bg-gradient-to-br from-[#E6BC7E] to-[#6A3F14] border border-[#3E1A04] shadow-inner flex items-center justify-center text-xs text-[#3E1A04] font-black select-none pointer-events-none"></div>

                        <!-- Tombol Tutup (X) -->
                        <button type="button" 
                                onclick="closeProfileModal()" 
                                class="absolute -top-3.5 -right-3.5 w-10 h-10 rounded-full bg-gradient-to-b from-[#EF4444] to-[#B91C1C] hover:from-[#F87171] hover:to-[#DC2626] text-white font-bold text-lg flex items-center justify-center border-2 border-white shadow-[0_4px_8px_rgba(0,0,0,0.3)] transition-transform hover:scale-110 active:scale-95 cursor-pointer z-20"
                                title="Tutup">
                            <svg class="w-5 h-5 text-white stroke-[2.8]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>

                        <!-- Header Modal -->
                        <div class="text-center mb-3">
                            <div class="pendek:hidden w-14 h-14 mx-auto mb-1.5 flex items-center justify-center">
                                <img src="{{ asset('assets/profile_button.webp') }}" alt="Profil" class="w-full h-full object-contain drop-shadow-md">
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-bold text-[#FFF2A6] tracking-wide" 
                                style="text-shadow: 2px 2px 0 #3D1804, -2px -2px 0 #3D1804, 2px -2px 0 #3D1804, -2px 2px 0 #3D1804, 0 4px 6px rgba(0,0,0,0.4);">
                                Identitas Pengusaha
                            </h2>
                            <p class="text-xs text-[#FFE8A3] font-medium mt-0.5">
                                Periksa atau ubah data identitas belajarmu
                            </p>
                        </div>

                        <!-- Kartu Perkamen Dalam -->
                        <div class="rounded-2xl border-3 border-[#612A07] bg-gradient-to-b from-[#FFFDF0] to-[#FCEEC7] p-4 sm:p-5 shadow-[inset_0_2px_4px_rgba(0,0,0,0.15)] space-y-3.5">
                            
                            <!-- Form Edit Profil -->
                            <form id="profileForm" onsubmit="handleProfileSubmit(event)" class="space-y-3 pendek:space-y-0 pendek:grid pendek:grid-cols-[2fr_1fr] pendek:gap-3">
                                @csrf

                                <!-- Input Nama Lengkap -->
                                <div>
                                    <label class="block text-xs sm:text-sm font-bold text-[#6D360B] mb-1 text-left" for="popup_profile_name">
                                        Nama Lengkap
                                    </label>
                                    <input id="popup_profile_name" 
                                           name="name" 
                                           type="text" 
                                           value="{{ auth()->user()->name ?? '' }}" 
                                           required 
                                           autocomplete="name"
                                           placeholder="Contoh: Budi Santoso"
                                           class="w-full h-11 rounded-xl bg-white border-2 border-[#A85D25] px-3.5 text-amber-950 text-sm sm:text-base font-semibold outline-none focus:ring-4 focus:ring-[#E68A2E]/35 focus:border-[#7A3408] shadow-inner font-['Jua']">
                                </div>

                                <!-- Input Nomor Absen -->
                                <div>
                                    <label class="block text-xs sm:text-sm font-bold text-[#6D360B] mb-1 text-left" for="popup_profile_no_absen">
                                        Nomor Absen
                                    </label>
                                    <input id="popup_profile_no_absen" 
                                           name="no_absen" 
                                           type="text" 
                                           value="{{ auth()->user()->no_absen ?? '' }}" 
                                           autocomplete="off"
                                           placeholder="Contoh: 12"
                                           class="w-full h-11 rounded-xl bg-white border-2 border-[#A85D25] px-3.5 text-amber-950 text-sm sm:text-base font-semibold outline-none focus:ring-4 focus:ring-[#E68A2E]/35 focus:border-[#7A3408] shadow-inner font-['Jua']">
                                </div>

                                <!-- Pesan Notifikasi Sukses / Error -->
                                <div id="profileAlert" class="pendek:col-span-full hidden rounded-xl p-2.5 text-center text-xs font-bold font-['Plus_Jakarta_Sans'] transition-all"></div>

                                <!-- Tombol Simpan Perubahan -->
                                <div class="pt-1 pendek:col-span-full">
                                    <button id="profileSubmitBtn" 
                                            type="submit" 
                                            data-sfx="click"
                                            class="w-full rounded-full border-3 border-white/90 bg-gradient-to-b from-[#4ADE80] via-[#22C55E] to-[#15803D] py-2.5 text-white font-bold text-base sm:text-lg tracking-wide shadow-[0_5px_0_#0F5128] hover:brightness-110 active:translate-y-[2px] active:shadow-[0_2px_0_#0F5128] transition-all flex items-center justify-center gap-2 cursor-pointer font-['Jua']">
                                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                        <span id="profileSubmitText">Simpan Identitas</span>
                                    </button>
                                </div>
                            </form>

                            <!-- Catatan Bantuan & Tombol Ganti Akun -->
                            <div class="pt-1 border-t border-[#E6BC7E]/60 flex items-center justify-between text-xs text-[#8A4416]">
                                <span>Progres otomatis terhubung</span>
                                <button type="button" onclick="handleExitWeb()" class="font-bold underline hover:text-[#522204] cursor-pointer">
                                    Keluar / Ganti Akun
                                </button>
                            </div>

                        </div>

                    </div>
                </div>

                <script>
                    window.handleExitWeb = function() {
                        openExitModal();
                    };

                    window.openExitModal = function() {
                        var modal = document.getElementById('exitModal');
                        var box = document.getElementById('exitBox');
                        if (modal) {
                            modal.classList.remove('opacity-0', 'pointer-events-none');
                            modal.classList.add('opacity-100', 'pointer-events-auto');
                            if (box) {
                                box.classList.remove('scale-90');
                                box.classList.add('scale-100');
                            }
                        }
                    };

                    window.closeExitModal = function() {
                        var modal = document.getElementById('exitModal');
                        var box = document.getElementById('exitBox');
                        if (modal) {
                            modal.classList.remove('opacity-100', 'pointer-events-auto');
                            modal.classList.add('opacity-0', 'pointer-events-none');
                            if (box) {
                                box.classList.remove('scale-100');
                                box.classList.add('scale-90');
                            }
                        }
                    };

                    window.confirmExitAction = function() {
                        try {
                            window.close();
                        } catch (e) {}
                        const logoutForm = document.getElementById('globalLogoutForm') || document.querySelector('form[action*="logout"]');
                        if (logoutForm) {
                            logoutForm.submit();
                        } else {
                            window.location.href = "{{ url('/') }}";
                        }
                    };

                    window.openProfileModal = function() {
                        var modal = document.getElementById('profileModal');
                        var box = document.getElementById('profileBox');
                        var nameInput = document.getElementById('popup_profile_name');
                        var alertBox = document.getElementById('profileAlert');

                        if (alertBox) {
                            alertBox.classList.add('hidden');
                        }

                        if (modal) {
                            modal.classList.remove('opacity-0', 'pointer-events-none');
                            modal.classList.add('opacity-100', 'pointer-events-auto');
                            if (box) {
                                box.classList.remove('scale-90');
                                box.classList.add('scale-100');
                            }
                            setTimeout(function() {
                                if (nameInput) nameInput.focus();
                            }, 150);
                        }
                    };

                    window.closeProfileModal = function() {
                        var modal = document.getElementById('profileModal');
                        var box = document.getElementById('profileBox');
                        if (modal) {
                            modal.classList.remove('opacity-100', 'pointer-events-auto');
                            modal.classList.add('opacity-0', 'pointer-events-none');
                            if (box) {
                                box.classList.remove('scale-100');
                                box.classList.add('scale-90');
                            }
                        }
                    };

                    window.handleProfileSubmit = function(e) {
                        e.preventDefault();

                        var form = document.getElementById('profileForm');
                        var nameInput = document.getElementById('popup_profile_name');
                        var noAbsenInput = document.getElementById('popup_profile_no_absen');
                        var submitBtn = document.getElementById('profileSubmitBtn');
                        var submitText = document.getElementById('profileSubmitText');
                        var alertBox = document.getElementById('profileAlert');
                        var greetingName = document.getElementById('greetingUserName');

                        var newName = nameInput ? nameInput.value.trim() : '';
                        var newNoAbsen = noAbsenInput ? noAbsenInput.value.trim() : '';

                        if (!newName) {
                            if (alertBox) {
                                alertBox.className = 'rounded-xl p-2.5 text-center text-xs font-bold font-[\'Plus_Jakarta_Sans\'] bg-red-100 text-red-700 border border-red-300';
                                alertBox.textContent = 'Nama lengkap tidak boleh kosong!';
                                alertBox.classList.remove('hidden');
                            }
                            return;
                        }

                        if (submitBtn) submitBtn.disabled = true;
                        if (submitText) submitText.textContent = 'Menyimpan...';

                        var csrfToken = form ? (form.querySelector('input[name="_token"]') ? form.querySelector('input[name="_token"]').value : '') : '';

                        fetch("{{ route('profile.update') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "Accept": "application/json",
                                "X-CSRF-TOKEN": csrfToken
                            },
                            body: JSON.stringify({
                                name: newName,
                                no_absen: newNoAbsen
                            })
                        })
                        .then(function(res) {
                            return res.json().then(function(data) {
                                return { ok: res.ok, status: res.status, data: data };
                            }).catch(function() {
                                return { ok: res.ok, status: res.status, data: {} };
                            });
                        })
                        .then(function(result) {
                            if (submitBtn) submitBtn.disabled = false;
                            if (submitText) submitText.textContent = 'Simpan Identitas';

                            var data = result.data;

                            if (result.ok && data.success) {
                                if (greetingName) {
                                    greetingName.textContent = data.user.name;
                                }
                                if (alertBox) {
                                    alertBox.className = 'rounded-xl p-2.5 text-center text-xs font-bold font-[\'Plus_Jakarta_Sans\'] bg-green-100 text-green-800 border border-green-300';
                                    alertBox.textContent = 'Identitas berhasil diperbarui!';
                                    alertBox.classList.remove('hidden');
                                }
                                setTimeout(function() {
                                    closeProfileModal();
                                }, 900);
                            } else {
                                if (alertBox) {
                                    alertBox.className = 'rounded-xl p-2.5 text-center text-xs font-bold font-[\'Plus_Jakarta_Sans\'] bg-red-100 text-red-700 border border-red-300';
                                    alertBox.textContent = data.message || (data.errors && data.errors.no_absen ? data.errors.no_absen[0] : 'Gagal menyimpan identitas.');
                                    alertBox.classList.remove('hidden');
                                }
                            }
                        })
                        .catch(function(err) {
                            if (submitBtn) submitBtn.disabled = false;
                            if (submitText) submitText.textContent = 'Simpan Identitas';
                            if (alertBox) {
                                alertBox.className = 'rounded-xl p-2.5 text-center text-xs font-bold font-[\'Plus_Jakarta_Sans\'] bg-red-100 text-red-700 border border-red-300';
                                alertBox.textContent = 'Terjadi kesalahan jaringan saat menyimpan.';
                                alertBox.classList.remove('hidden');
                            }
                        });
                    };

                    // Close modals on Escape
                    document.addEventListener('keydown', function(event) {
                        if (event.key === 'Escape') {
                            closeProfileModal();
                            closeExitModal();
                        }
                    });
                </script>

            </div>
        </div>
    </body>
</html>
