<!DOCTYPE html>
<html lang="id" class="min-h-screen">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#141415">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Minima">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    @php
        $ogTitle = isset($sharedSong) && $sharedSong
            ? "{$sharedSong->title} — {$sharedSong->artist} | Minima Interactive Audio"
            : 'Minima - Platform Jelajah Musik Interaktif & Objek 3D';
        $ogDesc = isset($sharedSong) && $sharedSong
            ? \Illuminate\Support\Str::limit(strip_tags($sharedSong->description ?? "Dengarkan {$sharedSong->title} oleh {$sharedSong->artist} lengkap dengan Piringan 3D Vinyl, 3D Audio Visualizer FFT, Lirik Tersinkronisasi, dan Video MV."), 155)
            : 'Platform jelajah musik interaktif berbasis web dengan 200+ lagu lintas era, Piringan 3D Vinyl Blender, 3D Audio Visualizer FFT, Live-Synced Lyrics, dan Video MV.';
        $ogImage = isset($sharedSong) && $sharedSong && $sharedSong->image
            ? asset($sharedSong->image)
            : asset('image/login-bg-hd.jpg');
        $ogUrl = isset($sharedSong) && $sharedSong
            ? route('home', ['song' => $sharedSong->id])
            : route('home');
    @endphp
    <title>{{ $ogTitle }}</title>
    <meta name="description" content="{{ $ogDesc }}">
    <meta property="og:type" content="{{ isset($sharedSong) && $sharedSong ? 'music.song' : 'website' }}">
    <meta property="og:site_name" content="Minima Interactive Audio">
    <meta property="og:title" content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $ogDesc }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:url" content="{{ $ogUrl }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $ogTitle }}">
    <meta name="twitter:description" content="{{ $ogDesc }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}?v=2">

    <!-- Google Fonts: Inter (600 Semibold & 800 Extrabold per design.md) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (Configured with design.md Color & Radius Tokens) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            500: '#00b24b',
                            600: '#009e42',
                            700: '#008236'
                        },
                        secondary: {
                            500: '#0075ff',
                            600: '#0062d6'
                        },
                        emerald: {
                            300: '#33d17a',
                            400: '#00c853',
                            500: '#00b24b',
                            600: '#009e42',
                            800: '#004d20',
                            950: '#071f12'
                        },
                        slate: {
                            100: '#f0f2f5',
                            200: '#e2e5ec',
                            300: '#c5cad6',
                            400: '#9aa1b1',
                            500: '#53575f',
                            600: '#3a3d44',
                            700: '#2d2f33',
                            750: '#26282c',
                            800: '#2e3035',
                            900: '#141415',
                            950: '#0c0c0d'
                        }
                    },
                    borderRadius: {
                        'xs': '4px',
                        'sm': '6px',
                        'md': '8px',
                        'lg': '10px',
                        'xl': '12px',
                        '2xl': '16px',
                        '3xl': '16px',
                        'card': '16px',
                        'full': '999px'
                    }
                }
            }
        }
    </script>

    <!-- Cropper.js CSS lokal untuk foto playlist (tanpa blokir CDN eksternal) -->
    <link rel="stylesheet" href="{{ asset('vendor/cropper.min.css') }}">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('style.css') }}?v={{ filemtime(public_path('style.css')) }}">
    <style>
        .vinyl-canvas-container {
            position: relative;
            width: 100%;
            height: 320px;
            background: radial-gradient(circle, #222428 0%, #141415 100%);
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #2d2f33;
        }
        .audio-bar {
            backdrop-filter: blur(16px);
            background: rgba(20, 20, 21, 0.96);
        }
    </style>
</head>
<body class="bg-[#141415] text-[#f0f2f5] font-sans font-semibold min-h-screen flex flex-col antialiased selection:bg-[#00b24b] selection:text-white">

    <!-- Top Navigation Bar (design.md top-nav: canvas #141415 + hairline #2d2f33) -->
    <nav class="bg-[#141415] border-b border-[#2d2f33] fixed top-0 left-0 w-full z-50">
        <div class="w-full px-3.5 sm:px-6 lg:px-10">
            <div class="flex justify-between items-center h-14 md:h-16 gap-2">
                <!-- Brand Logo & Navigation Links -->
                <div class="flex items-center space-x-6 min-w-0">
                    <a href="javascript:void(0)" onclick="showSection('home', document.querySelector('.nav-btn'))" class="flex items-center space-x-2 flex-shrink-0">
                        <svg class="h-7 w-7 md:h-8 md:w-8 text-[#00b24b]" viewBox="0 0 24 24" fill="currentColor">
                            <rect x="3" y="8" width="4" height="8" rx="1" class="opacity-70"></rect>
                            <rect x="9" y="4" width="6" height="16" rx="2"></rect>
                            <rect x="17" y="8" width="4" height="8" rx="1" class="opacity-70"></rect>
                        </svg>
                        <span class="hidden md:inline text-2xl font-extrabold tracking-wide text-[#f0f2f5]">Minima</span>
                        <span id="mobileScreenTitle" class="md:hidden text-[20px] font-extrabold tracking-tight text-[#f0f2f5] truncate">Minima</span>
                    </a>
                    
                    <div class="hidden md:flex relative items-center gap-1" id="nav-buttons-container">
                        <button onclick="showSection('home', this)" class="nav-btn inline-flex items-center justify-center px-4 py-2 text-[14px] font-semibold text-[#9aa1b1] hover:text-[#f0f2f5] rounded-[10px] transition-colors z-10 active">Beranda</button> 
                        <button onclick="showSection('discover', this)" class="nav-btn inline-flex items-center justify-center px-4 py-2 text-[14px] font-semibold text-[#9aa1b1] hover:text-[#f0f2f5] rounded-[10px] transition-colors z-10">Telusuri</button>
                        <button onclick="showSection('playlists', this)" class="nav-btn inline-flex items-center justify-center px-4 py-2 text-[14px] font-semibold text-[#9aa1b1] hover:text-[#f0f2f5] rounded-[10px] transition-colors z-10">Playlist</button>
                        <div class="h-6 w-px bg-[#2d2f33] mx-2 z-10"></div>
                        <button id="btn-about" onclick="showSection('about', this)" class="nav-btn inline-flex items-center justify-center px-4 py-2 text-[14px] font-semibold text-[#9aa1b1] hover:text-[#f0f2f5] rounded-[10px] transition-colors z-10">Tentang Kami</button>
                        <div id="nav-slider" class="absolute bottom-0 left-0 h-[3.5px] rounded-full pointer-events-none"></div>
                    </div>
                </div>

                <!-- Search Input, Live Recommendations Dropdown & User Account Auth -->
                <div class="flex items-center gap-2 md:space-x-3 md:gap-0 flex-shrink-0">
                    <!-- Mobile-Only Search Trigger Icon -->
                    <button type="button" id="mobileSearchOpenBtn" onclick="openMobileSearch()" class="md:hidden h-9 w-9 rounded-full bg-[#2e3035] hover:bg-[#383b42] border border-[#2d2f33] text-[#f0f2f5] inline-flex items-center justify-center flex-shrink-0 active:scale-95 transition-transform" title="Cari musik, artis, album">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>

                    <div class="hidden md:block relative md:w-64 lg:w-80" id="searchWrapper">
                        <!-- Mobile-Only Back Button inside Search Overlay -->
                        <button type="button" id="mobileSearchCloseBtn" onclick="closeMobileSearch()" class="md:hidden w-9 h-9 rounded-full bg-[#2e3035] text-[#f0f2f5] border border-[#2d2f33] inline-flex items-center justify-center flex-shrink-0" title="Tutup Pencarian">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>

                        <div class="relative flex-1 min-w-0">
                            <input type="text" id="searchInput" placeholder="Cari musik, artis, album..." autocomplete="off"
                                class="bg-[#2e3035] text-[#f0f2f5] placeholder-[#53575f] text-[14px] font-semibold px-3 py-2 rounded-[8px] w-full border border-[#2d2f33] focus:outline-none focus:border-[#0075ff] pr-9 transition-all"> 
                            <button id="searchButton" onclick="triggerSearch()" class="absolute right-2 top-1/2 -translate-y-1/2 text-[#9aa1b1] hover:text-[#f0f2f5] p-1 rounded-full hover:bg-[#383b42] transition-colors" title="Cari">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </button>
                        </div>

                        <!-- Live Search Recommendations Dropdown (design.md feature-card-elevated: #2e3035 + #2d2f33 + 16px rounded) -->
                        <div id="searchSuggestions" class="hidden absolute top-full left-0 right-0 mt-2 bg-[#2e3035] border border-[#2d2f33] rounded-[16px] overflow-hidden z-50 max-h-[420px] overflow-y-auto text-left">
                            <!-- Diisi via JavaScript -->
                        </div>
                    </div>

                    <!-- Bagikan Website Button -->
                    <button type="button" onclick="openShareModal('web')" class="h-9 w-9 md:h-10 md:w-auto md:px-3 rounded-full md:rounded-[10px] bg-[#2e3035] hover:bg-[#383b42] border border-[#2d2f33] text-[#f0f2f5] text-[13px] font-semibold transition-colors inline-flex items-center justify-center gap-1.5 flex-shrink-0 whitespace-nowrap" title="Bagikan Website Minima ke Media Sosial">
                        <svg class="w-4 h-4 text-[#00b24b] flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/></svg>
                        <span class="hidden xl:inline">Bagikan</span>
                    </button>

                    <!-- User Account Auth Button / Profile Badge -->
                    <div id="navAuthContainer" class="flex items-center flex-shrink-0">
                        @auth
                            <button type="button" onclick="confirmMobileLogout()" class="md:hidden w-9 h-9 rounded-full bg-[#00b24b] text-white font-extrabold text-xs flex items-center justify-center uppercase ring-2 ring-[#2d2f33] active:scale-95 transition-transform" title="{{ Auth::user()->name }}">
                                {{ collect(explode(' ', Auth::user()->name))->map(fn($w) => substr($w, 0, 1))->take(2)->implode('') }}
                            </button>
                            <div class="hidden md:flex items-center gap-2 bg-[#2e3035] border border-[#2d2f33] rounded-[12px] px-2.5 py-1.5">
                                <div class="w-7 h-7 rounded-[8px] bg-[#00b24b] text-white font-extrabold text-xs flex items-center justify-center uppercase">
                                    {{ collect(explode(' ', Auth::user()->name))->map(fn($w) => substr($w, 0, 1))->take(2)->implode('') }}
                                </div>
                                <div class="text-left max-w-[120px]">
                                    <p class="text-xs font-extrabold text-[#f0f2f5] truncate leading-tight">{{ Auth::user()->name }}</p>
                                    <p class="text-[10px] font-semibold text-[#00b24b] truncate leading-tight">@<span>{{ Auth::user()->username ?? 'member' }}</span></p>
                                </div>
                                <button onclick="handleLogout()" class="ml-1 px-2.5 py-1 rounded-[8px] bg-[#141415] hover:bg-red-500/20 text-[#9aa1b1] hover:text-red-400 border border-[#2d2f33] hover:border-red-500/40 text-[11px] font-semibold transition-colors" title="Keluar dari Akun">
                                    Keluar
                                </button>
                            </div>
                        @else
                            <div class="flex items-center gap-2">
                                <button onclick="openAuthModal('login')" class="px-3.5 py-1.5 md:px-3 md:py-2 rounded-full md:rounded-[10px] bg-[#0075ff] hover:bg-[#0062d6] text-white font-semibold text-[12px] md:text-[13px] leading-[1.3] transition-colors inline-flex items-center gap-1.5 whitespace-nowrap">
                                    <span>Masuk</span>
                                </button>
                                <button onclick="openAuthModal('register')" class="hidden md:inline-flex px-3 py-2 rounded-[10px] bg-[#00b24b] hover:bg-[#00c853] text-white font-semibold text-[13px] leading-[1.3] transition-colors items-center gap-1.5 whitespace-nowrap">
                                    <span>Daftar</span>
                                </button>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main id="mainContent" class="flex-1 w-full px-3.5 sm:px-6 lg:px-10 py-5 sm:py-8 pt-20 sm:pt-24 pb-28 md:pb-32">
        @yield('content')
    </main>

    <!-- Native Mobile Bottom Tab Navigation Bar (< 768px Only, Hidden on Desktop md:hidden) -->
    <nav id="mobileBottomNav" aria-label="Navigasi Mobile" class="md:hidden fixed bottom-0 left-0 right-0 z-[45] bg-[#141415]/95 backdrop-blur-xl border-t border-[#2d2f33]">
        <div class="grid grid-cols-4 h-16 px-1.5">
            <button type="button" data-section="home" onclick="showSection('home', null)" class="mobile-nav-btn active flex flex-col items-center justify-center gap-1 text-[11px] font-semibold text-[#9aa1b1] transition-colors">
                <span class="mobile-nav-icon-pill w-10 h-6 rounded-full flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                </span>
                <span>Beranda</span>
            </button>
            <button type="button" data-section="discover" onclick="showSection('discover', null)" class="mobile-nav-btn flex flex-col items-center justify-center gap-1 text-[11px] font-semibold text-[#9aa1b1] transition-colors">
                <span class="mobile-nav-icon-pill w-10 h-6 rounded-full flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                </span>
                <span>Telusuri</span>
            </button>
            <button type="button" data-section="playlists" onclick="showSection('playlists', null)" class="mobile-nav-btn flex flex-col items-center justify-center gap-1 text-[11px] font-semibold text-[#9aa1b1] transition-colors">
                <span class="mobile-nav-icon-pill w-10 h-6 rounded-full flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </span>
                <span>Playlist</span>
            </button>
            <button type="button" data-section="about" onclick="showSection('about', null)" class="mobile-nav-btn flex flex-col items-center justify-center gap-1 text-[11px] font-semibold text-[#9aa1b1] transition-colors">
                <span class="mobile-nav-icon-pill w-10 h-6 rounded-full flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                </span>
                <span>Tentang</span>
            </button>
        </div>
    </nav>

    <!-- Sticky Bottom Audio Player Bar with 3D Vinyl Indicator (Hidden initially until a song is played) -->
    <div id="bottomAudioPlayer" class="fixed bottom-0 left-0 w-full z-40 border-t border-[#2d2f33] bg-[#141415] py-3 px-4 sm:px-6 lg:px-8 transition-all duration-500 ease-in-out transform translate-y-full opacity-0 pointer-events-none">
        <div class="audio-bar-inner w-full flex flex-col gap-2.5 md:flex-row md:items-center md:justify-between xl:grid xl:grid-cols-[minmax(0,1fr)_minmax(280px,380px)_minmax(0,max-content)] md:gap-4">
            <!-- Left: Song Info & Cover -->
            <div class="player-track-info flex items-center space-x-3 min-w-0 w-full md:w-auto xl:max-w-full xl:justify-self-start">
                <div class="relative group flex-shrink-0">
                    <img id="playerCover" src="{{ asset('image/queen1.jpg') }}" decoding="async" class="w-12 h-12 sm:w-14 sm:h-14 rounded-[10px] object-cover border border-[#2d2f33]">
                    <button onclick="openVinylModal()" title="Buka 3D Vinyl Player" class="absolute inset-0 bg-black/65 rounded-[10px] flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity text-[#00b24b]">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M16 3.937A9 9 0 1 0 21 12"/><path d="M11 12a1 1 0 1 0 2 0a1 1 0 1 0-2 0m8-8a1 1 0 1 0 2 0a1 1 0 1 0-2 0"/><path d="m20 4l-3.5 10l-2.5 2"/></g></svg>
                    </button>
                </div>
                <div class="min-w-0 truncate">
                    <h4 id="playerTitle" class="text-[14px] font-semibold text-[#f0f2f5] truncate hover:underline cursor-pointer" onclick="openVinylModal()">Pilih Lagu</h4>
                    <p id="playerArtist" class="text-[12px] font-semibold text-[#9aa1b1] truncate">-</p>
                </div>
            </div>

            <!-- Center: Audio Controls & Progress (Centered symmetrically across player bar) -->
            <div class="player-controls-col flex flex-col items-center w-full md:flex-1 md:max-w-md xl:max-w-none mx-auto">
                <div class="player-transport-row flex items-center space-x-4 mb-1">
                    <button onclick="playPrevSong()" class="player-prev-btn text-[#9aa1b1] hover:text-[#f0f2f5] transition-colors" title="Lagu Sebelumnya">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M6 6h2v12H6zm3.5 6l8.5 6V6z"/></svg>
                    </button>
                    <button id="mainPlayBtn" onclick="togglePlayAudio()" class="w-10 h-10 p-0 leading-none bg-[#00b24b] hover:bg-[#00c853] rounded-full flex items-center justify-center text-white font-bold transition-transform hover:scale-105" title="Play/Pause">
                        <svg id="playIcon" class="w-5 h-5 fill-current block m-auto" viewBox="0 0 24 24"><path d="M7.5 5.5v13l10-6.5z"/></svg>
                        <svg id="pauseIcon" class="w-5 h-5 fill-current hidden m-auto" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                    </button>
                    <button onclick="playNextSong()" class="player-next-btn text-[#9aa1b1] hover:text-[#f0f2f5] transition-colors" title="Lagu Selanjutnya">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M6 18l8.5-6L6 6v12zM16 6v12h2V6h-2z"/></svg>
                    </button>
                </div>
                <div class="player-seek-row w-full flex items-center space-x-2.5 text-xs text-[#9aa1b1] select-none">
                    <span id="playerCurrentTime" class="w-10 text-right font-mono font-semibold text-[#f0f2f5]">0:00</span>
                    <div class="relative w-full flex items-center py-2 cursor-pointer">
                        <input type="range" id="playerProgressBar" min="0" max="100" value="0" step="0.1" class="player-seek-slider" title="Geser atau klik untuk memilih menit lagu">
                    </div>
                    <span id="playerDuration" class="w-10 text-left font-mono font-semibold text-[#9aa1b1]">3:30</span>
                </div>
            </div>

            <!-- Right: Volume, Unified Multimedia Mode Dock (3D Vinyl | Lirik | Video MV) & Close Button -->
            <div class="player-actions-col flex items-center justify-between md:justify-end gap-2 w-full md:w-auto xl:justify-self-end flex-shrink-0">
                <!-- Volume Control Pill -->
                <div class="hidden lg:flex items-center gap-2 h-10 px-2.5 bg-[#2e3035] rounded-[12px] border border-[#2d2f33] flex-shrink-0">
                    <button id="playerVolumeBtn" onclick="toggleMuteAudio()" class="text-[#9aa1b1] hover:text-[#f0f2f5] transition-colors flex items-center justify-center" title="Mute/Unmute Volume">
                        <svg id="volumeHighIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
                        </svg>
                        <svg id="volumeMuteIcon" class="w-4 h-4 hidden text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 14l4-4m0 4l-4-4" />
                        </svg>
                    </button>
                    <input type="range" id="playerVolumeSlider" min="0" max="1" step="0.02" value="1" oninput="setAudioVolume(this.value)" class="w-16 2xl:w-20 player-volume-slider" title="Atur Volume Suara">
                </div>

                <!-- Unified Multimedia Mode Switcher Dock -->
                <div class="player-mode-dock h-10 p-1 bg-[#2e3035] rounded-[12px] border border-[#2d2f33] inline-flex items-center gap-1 flex-shrink-0">
                    <button onclick="openVinylModal()" class="h-8 px-2.5 rounded-[8px] bg-[#141415] hover:bg-[#383b42] border border-[#2d2f33] text-[13px] font-semibold text-[#f0f2f5] transition-colors inline-flex items-center justify-center gap-1.5 whitespace-nowrap" title="Tampilkan Piringan Hitam 3D">
                        <svg class="w-4 h-4 text-[#00b24b] flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M16 3.937A9 9 0 1 0 21 12"/><path d="M11 12a1 1 0 1 0 2 0a1 1 0 1 0-2 0m8-8a1 1 0 1 0 2 0a1 1 0 1 0-2 0"/><path d="m20 4l-3.5 10l-2.5 2"/></g></svg>
                        <span class="hidden sm:inline">Piringan 3D</span>
                    </button>

                    <button onclick="openLyricsModal()" class="h-8 px-2.5 rounded-[8px] bg-[#141415] hover:bg-[#383b42] border border-[#2d2f33] text-[13px] font-semibold text-[#f0f2f5] transition-colors inline-flex items-center justify-center gap-1.5 whitespace-nowrap" title="Tampilkan Lirik">
                        <svg class="w-3.5 h-3.5 text-[#0075ff] flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M470.8 365.6c-.9-53.7-1.6-107.4-2.4-161.1c-.9-63.6-1.7-127.3-2.6-190.9c-.1-9.9-6.6-15.2-15.9-13.1c-25.8 5.9-51.7 11.7-77.5 17.5C306.7 32.7 241 47.5 175.3 62.2c-9.1 2-12.2 6.1-12.1 15.5c.2 7.5.3 14.9.4 22.4c1.3 90.7 2.5 181.4 3.7 272.1v9.8c-2.5-1.9-4.4-3.5-6.4-5c-17-12.6-36.1-17.4-56.9-14c-51.5 8.5-78.6 64.8-53.4 110.5c15.3 27.7 48.4 43.4 78.8 37.3c38-7.6 62.5-38.6 61.7-77.8c-.4-20.2-.8-40.4-1.1-60.7l-3-224.1c-.1-4.6 0-9.2 0-14c85.6-19.2 171.1-38.4 256.8-57.6c1.1 81.6 2.2 162.6 3.3 244.4c-1.7-1.3-2.6-2.1-3.6-2.9c-17.3-13.9-37.1-19.3-58.9-16c-54.2 8.2-83.1 71.4-49.5 117.3c17.9 24.4 42.6 35.1 72.6 30.4c30.3-4.8 50.1-23 59.9-52c3.6-10.6 3.4-21.4 3.2-32.2M115.6 489.4c-28.6.1-51.7-23.7-51.6-52.8s23.6-52.6 53-52.2c27.9.4 51.4 22.4 51.2 53.2c-.2 29.6-23.7 51.8-52.6 51.8m327.7-438c0 .9-2.1 2.3-3.4 2.6c-12.5 3-25 5.8-37.5 8.6c-20 4.5-40.1 8.9-60.1 13.4c-41.4 9.3-82.8 18.5-124.3 27.8c-9.6 2.2-19.3 4.3-28.9 6.5c-.6.1-1.2.1-3 .3c0-8.8-.1-17.4.2-25.9c0-.9 2.2-2.2 3.5-2.5c14.7-3.4 29.5-6.7 44.3-10c19.8-4.4 39.5-8.8 59.3-13.3l113.7-25.5c10.6-2.4 21.2-4.9 31.9-7.3c1.1-.2 2.2-.2 4.4-.4c.1 8.9.2 17.3-.1 25.7m-47.4 377c-28.1 0-52-24.1-52-52.4c0-28.6 23.8-52.7 52.1-52.7c28.9 0 52.3 23.7 52.3 53.1c-.2 28.3-24 52-52.4 52"/><path fill="currentColor" d="M64 436.6c.1-29.1 23.6-52.6 53-52.2c27.9.4 51.4 22.4 51.2 53.2c-.2 29.6-23.7 51.8-52.6 51.8c-28.6.1-51.7-23.7-51.6-52.8m384.2-60.2c0-29.4-23.3-53.1-52.3-53.1c-28.3 0-52.1 24.1-52.1 52.7c0 28.2 24 52.4 52 52.4c28.5 0 52.3-23.7 52.4-52m-259-266c9.6-2.2 19.3-4.3 28.9-6.5c41.4-9.3 82.8-18.6 124.3-27.8c20-4.5 40.1-8.9 60.1-13.4c12.5-2.8 25-5.6 37.5-8.6c1.3-.3 3.4-1.7 3.4-2.6c.3-8.4.2-16.9.2-25.8c-2.2.2-3.3.1-4.4.4c-10.6 2.4-21.2 4.9-31.9 7.3L293.6 58.9c-19.8 4.4-39.5 8.8-59.3 13.3c-14.8 3.3-29.5 6.6-44.3 10c-1.4.3-3.5 1.6-3.5 2.5c-.3 8.6-.2 17.1-.2 25.9c1.7-.1 2.3-.1 2.9-.2" opacity=".7"/></svg>
                        <span class="hidden sm:inline">Lirik</span>
                    </button>

                    <button onclick="openVideoModalForCurrentSong()" class="h-8 px-2.5 rounded-[8px] bg-[#141415] hover:bg-red-600 border border-[#2d2f33] text-[13px] font-semibold text-[#f0f2f5] hover:text-white transition-colors inline-flex items-center justify-center gap-1.5 whitespace-nowrap group" title="Tonton Video Musik Resmi">
                        <svg class="w-4 h-4 text-red-500 group-hover:text-white fill-current flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><title>youtube</title><path fill="currentColor" d="m10 15l5.19-3L10 9zm11.56-7.83c.13.47.22 1.1.28 1.9c.07.8.1 1.49.1 2.09L22 12c0 2.19-.16 3.8-.44 4.83c-.25.9-.83 1.48-1.73 1.73c-.47.13-1.33.22-2.65.28c-1.3.07-2.49.1-3.59.1L12 19c-4.19 0-6.8-.16-7.83-.44c-.9-.25-1.48-.83-1.73-1.73c-.13-.47-.22-1.1-.28-1.9c-.07-.8-.1-1.49-.1-2.09L2 12c0-2.19.16-3.8.44-4.83c.25-.9.83-1.48 1.73-1.73c.47-.13 1.33-.22 2.65-.28c1.3-.07 2.49-.1 3.59-.1L12 5c4.19 0 6.8.16 7.83.44c.9.25 1.48.83 1.73 1.73"/></svg>
                        <span class="hidden sm:inline">Video MV</span>
                    </button>

                    <button type="button" onclick="openShareModalForCurrentSong()" class="h-8 w-8 sm:w-auto sm:px-2.5 rounded-[8px] bg-[#141415] hover:bg-[#383b42] border border-[#2d2f33] text-[13px] font-semibold text-[#f0f2f5] transition-colors inline-flex items-center justify-center gap-1.5 whitespace-nowrap" title="Bagikan Lagu Ini">
                        <svg class="w-3.5 h-3.5 text-[#00b24b] flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/></svg>
                        <span class="hidden 2xl:inline">Bagikan</span>
                    </button>
                </div>

                <!-- Close Audio Player Button -->
                <button onclick="closeAudioPlayer()" class="player-close-btn w-10 h-10 flex-shrink-0 inline-flex items-center justify-center text-[#9aa1b1] hover:text-white bg-[#2e3035] hover:bg-red-600 rounded-[12px] border border-[#2d2f33] transition-colors" title="Hentikan & Tutup Pemutar Musik">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Hidden HTML5 Audio Element (Fallback) -->
    <audio id="globalAudioPlayer" preload="auto"></audio>

    <!-- Background YouTube Player Container for Full-Duration Music Playback -->
    <div id="ytAudioPlayerContainer" class="fixed bottom-0 left-0 w-[200px] h-[200px] pointer-events-none opacity-[0.001] -z-50 overflow-hidden" aria-hidden="true">
        <div id="ytAudioPlayer"></div>
    </div>

    <!-- 3D Vinyl Interactive Modal (Three.js) -->
    <div id="vinylModal" class="modal">
        <div class="ex-modal-card bg-[#2e3035] border border-[#2d2f33] rounded-[16px] max-w-2xl w-full mx-4 p-6 relative overflow-hidden">
            <!-- Modal Header -->
            <div class="flex justify-between items-center gap-3 mb-3.5 border-b border-[#2d2f33] pb-3">
                <div class="flex items-center space-x-2.5 min-w-0">
                    <span id="vinylModalDot" class="w-2.5 h-2.5 rounded-full bg-[#00b24b] flex-shrink-0"></span>
                    <h3 class="text-[20px] font-extrabold text-[#f0f2f5] flex items-center gap-2 flex-wrap">
                        <span id="vinylModalHeading">Objek 3D Piringan Hitam</span>
                        <span id="vinylModalModePill" class="bg-[#0075ff] text-white text-[11px] font-semibold px-2.5 py-1 rounded-full leading-none whitespace-nowrap">Turntable Interaktif</span>
                    </h3>
                </div>
                <div class="flex items-center gap-2.5 flex-shrink-0">
                    <span id="vinylStatusBadge" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#141415] text-[#9aa1b1] text-[12px] font-semibold border border-[#2d2f33] leading-none whitespace-nowrap">Status: Berhenti</span>
                    <button onclick="closeVinylModal()" class="text-[#9aa1b1] hover:text-white text-2xl transition-colors p-1 leading-none" title="Tutup">&times;</button>
                </div>
            </div>

            <!-- 3D Mode Switcher Toolbar: Piringan Vinyl 3D vs 3D Audio Visualizer (Real-Time FFT) -->
            <div class="mb-3.5 bg-[#141415] p-1.5 rounded-[12px] border border-[#2d2f33] flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-1.5 flex-1 sm:flex-initial">
                    <button type="button" id="btn3dModeVinyl" onclick="switch3DSceneMode('vinyl')" class="flex-1 sm:flex-initial h-8 px-3 rounded-[8px] bg-[#00b24b] text-white text-[12px] font-semibold transition-all inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                        <svg class="w-3.5 h-3.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M16 3.937A9 9 0 1 0 21 12"/><path d="M11 12a1 1 0 1 0 2 0a1 1 0 1 0-2 0m8-8a1 1 0 1 0 2 0a1 1 0 1 0-2 0"/><path d="m20 4l-3.5 10l-2.5 2"/></g></svg>
                        <span>Piringan Vinyl 3D</span>
                    </button>
                    <button type="button" id="btn3dModeVisualizer" onclick="switch3DSceneMode('visualizer')" class="flex-1 sm:flex-initial h-8 px-3 rounded-[8px] bg-[#2e3035] hover:bg-[#383b42] text-[#9aa1b1] hover:text-[#f0f2f5] border border-[#2d2f33] text-[12px] font-semibold transition-all inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                        <svg class="w-3.5 h-3.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 10v3"/><path d="M6 6v11"/><path d="M10 3v18"/><path d="M14 8v7"/><path d="M18 5v13"/><path d="M22 10v3"/></svg>
                        <span>3D Audio Visualizer</span>
                        <span class="px-1.5 py-0.5 rounded-[4px] bg-[#141415]/80 text-[#00b24b] text-[10px] font-extrabold leading-none">FFT</span>
                    </button>
                </div>

                <!-- Sub-Preset Style Switcher (Tampil saat mode 3D Audio Visualizer aktif) -->
                <div id="vis3dStyleSwitcher" class="hidden w-full sm:w-auto overflow-x-auto no-scrollbar h-swipe-track items-center gap-1 bg-[#2e3035] p-1 rounded-[8px] border border-[#2d2f33]">
                    <button type="button" id="btnVisStyleFabric" onclick="switch3DVisualizerStyle('fabric')" class="px-2.5 py-1 rounded-[6px] bg-[#0075ff] text-white text-[11px] font-semibold transition-colors whitespace-nowrap" title="Jaring Gelombang 3D AudioFabric (rolyatmax/audiofabric)">
                        AudioFabric Wave
                    </button>
                    <button type="button" id="btnVisStyleWayou" onclick="switch3DVisualizerStyle('wayou')" class="px-2.5 py-1 rounded-[6px] text-[#9aa1b1] hover:text-[#f0f2f5] text-[11px] font-semibold transition-colors whitespace-nowrap" title="Pilar 3D Spektrum + Peak-Hold Caps (wayou/3D_Audio_Spectrum_VIsualizer)">
                        Spectrum + Caps
                    </button>
                    <button type="button" id="btnVisStyleSphere" onclick="switch3DVisualizerStyle('sphere')" class="px-2.5 py-1 rounded-[6px] text-[#9aa1b1] hover:text-[#f0f2f5] text-[11px] font-semibold transition-colors whitespace-nowrap" title="Bola Energi 3D Morphing Vertex Displacement">
                        Morph Sphere
                    </button>
                </div>
            </div>

            <!-- 3D Canvas Container -->
            <div id="vinyl3dContainer" class="vinyl-canvas-container flex items-center justify-center relative cursor-grab active:cursor-grabbing select-none">
                <!-- Hint badge overlay (di bawah-kiri pada mobile agar tidak menabrak telemetry BASS/MID/HIGH, top-left pada sm:+) -->
                <div class="absolute bottom-2.5 left-2.5 sm:bottom-auto sm:top-3 sm:left-3 z-10 bg-[#141415]/90 px-2.5 py-1.5 rounded-[8px] border border-[#2d2f33] text-[10px] sm:text-[11px] font-semibold text-[#9aa1b1] flex items-center gap-1.5 pointer-events-none">
                    <svg class="w-3.5 h-3.5 text-[#0075ff] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span id="vinyl3dHintText"><strong class="text-[#f0f2f5]">Klik</strong> Play/Pause • <strong class="text-[#f0f2f5]">Geser</strong> Rotasi 3D</span>
                </div>

                <!-- Live Real-Time FFT Frequency Telemetry Overlay (Tampil pada mode 3D Audio Visualizer) -->
                <div id="vis3dLiveMeters" class="hidden absolute top-3 right-3 z-10 bg-[#141415]/90 px-3 py-1.5 rounded-[8px] border border-[#2d2f33] text-[10px] font-mono font-semibold text-[#9aa1b1] items-center gap-2.5 pointer-events-none">
                    <div class="flex items-center gap-1">
                        <span class="text-[#00b24b] font-bold">BASS</span>
                        <div class="w-8 h-1.5 bg-[#2e3035] rounded-full overflow-hidden">
                            <div id="vis3dMeterBass" class="h-full bg-[#00b24b] transition-all duration-75" style="width: 15%"></div>
                        </div>
                    </div>
                    <div class="flex items-center gap-1">
                        <span class="text-[#33d17a] font-bold">MID</span>
                        <div class="w-8 h-1.5 bg-[#2e3035] rounded-full overflow-hidden">
                            <div id="vis3dMeterMid" class="h-full bg-[#33d17a] transition-all duration-75" style="width: 15%"></div>
                        </div>
                    </div>
                    <div class="flex items-center gap-1">
                        <span class="text-[#0075ff] font-bold">HIGH</span>
                        <div class="w-8 h-1.5 bg-[#2e3035] rounded-full overflow-hidden">
                            <div id="vis3dMeterTreble" class="h-full bg-[#0075ff] transition-all duration-75" style="width: 15%"></div>
                        </div>
                    </div>
                </div>

                <p id="vinylLoadingText" class="text-[#9aa1b1] text-sm">Memuat model 3D Three.js...</p>
            </div>

            <!-- Interactive Player Controls Inside 3D Modal -->
            <div class="mt-4 bg-[#141415] rounded-[16px] p-4 border border-[#2d2f33]">
                <div class="grid grid-cols-1 sm:grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] items-center gap-3 sm:gap-4">
                    <!-- Current Song Info -->
                    <div class="flex items-center space-x-3 min-w-0 w-full justify-center sm:justify-start text-left">
                        <img id="vinylModalCover" src="{{ asset('image/queen1.jpg') }}" decoding="async" class="w-12 h-12 rounded-[10px] object-cover border border-[#2d2f33] flex-shrink-0">
                        <div class="min-w-0 truncate">
                            <h4 id="vinylSongTitle" class="text-[14px] font-semibold text-[#f0f2f5] truncate">Bohemian Rhapsody</h4>
                            <p id="vinylSongArtist" class="text-[12px] font-semibold text-[#9aa1b1] truncate">Queen</p>
                        </div>
                    </div>

                    <!-- Center Play/Pause & Prev/Next Controls -->
                    <div class="flex items-center justify-center space-x-3 flex-shrink-0">
                        <button onclick="playPrevSong()" class="w-9 h-9 rounded-full bg-[#2e3035] hover:bg-[#383b42] text-[#f0f2f5] border border-[#2d2f33] flex items-center justify-center transition-transform hover:scale-105" title="Lagu Sebelumnya">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M6 6h2v12H6zm3.5 6l8.5 6V6z"/></svg>
                        </button>
                        <button id="vinylPlayToggleBtn" onclick="togglePlayAudio()" class="w-12 h-12 p-0 leading-none bg-[#00b24b] hover:bg-[#00c853] text-white rounded-full flex items-center justify-center font-bold transition-transform hover:scale-105" title="Play / Pause Piringan">
                            <svg id="vinylModalPlayIcon" class="w-6 h-6 fill-current block m-auto" viewBox="0 0 24 24"><path d="M7.5 5.5v13l10-6.5z"/></svg>
                            <svg id="vinylModalPauseIcon" class="w-6 h-6 fill-current hidden m-auto" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                        </button>
                        <button onclick="playNextSong()" class="w-9 h-9 rounded-full bg-[#2e3035] hover:bg-[#383b42] text-[#f0f2f5] border border-[#2d2f33] flex items-center justify-center transition-transform hover:scale-105" title="Lagu Selanjutnya">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M6 18l8.5-6L6 6v12zM16 6v12h2V6h-2z"/></svg>
                        </button>
                    </div>

                    <!-- Switch to Lyrics / Video MV Shortcuts -->
                    <div class="flex items-center justify-center sm:justify-end gap-2 flex-shrink-0">
                        <button onclick="openLyricsModal()" class="h-9 px-3 rounded-[10px] bg-[#2e3035] hover:bg-[#383b42] text-[#f0f2f5] text-[13px] font-semibold border border-[#2d2f33] transition-colors inline-flex items-center gap-1.5 whitespace-nowrap" title="Beralih ke Lirik tanpa menghentikan lagu">
                            <svg class="w-3.5 h-3.5 text-[#0075ff] flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M470.8 365.6c-.9-53.7-1.6-107.4-2.4-161.1c-.9-63.6-1.7-127.3-2.6-190.9c-.1-9.9-6.6-15.2-15.9-13.1c-25.8 5.9-51.7 11.7-77.5 17.5C306.7 32.7 241 47.5 175.3 62.2c-9.1 2-12.2 6.1-12.1 15.5c.2 7.5.3 14.9.4 22.4c1.3 90.7 2.5 181.4 3.7 272.1v9.8c-2.5-1.9-4.4-3.5-6.4-5c-17-12.6-36.1-17.4-56.9-14c-51.5 8.5-78.6 64.8-53.4 110.5c15.3 27.7 48.4 43.4 78.8 37.3c38-7.6 62.5-38.6 61.7-77.8c-.4-20.2-.8-40.4-1.1-60.7l-3-224.1c-.1-4.6 0-9.2 0-14c85.6-19.2 171.1-38.4 256.8-57.6c1.1 81.6 2.2 162.6 3.3 244.4c-1.7-1.3-2.6-2.1-3.6-2.9c-17.3-13.9-37.1-19.3-58.9-16c-54.2 8.2-83.1 71.4-49.5 117.3c17.9 24.4 42.6 35.1 72.6 30.4c30.3-4.8 50.1-23 59.9-52c3.6-10.6 3.4-21.4 3.2-32.2M115.6 489.4c-28.6.1-51.7-23.7-51.6-52.8s23.6-52.6 53-52.2c27.9.4 51.4 22.4 51.2 53.2c-.2 29.6-23.7 51.8-52.6 51.8m327.7-438c0 .9-2.1 2.3-3.4 2.6c-12.5 3-25 5.8-37.5 8.6c-20 4.5-40.1 8.9-60.1 13.4c-41.4 9.3-82.8 18.5-124.3 27.8c-9.6 2.2-19.3 4.3-28.9 6.5c-.6.1-1.2.1-3 .3c0-8.8-.1-17.4.2-25.9c0-.9 2.2-2.2 3.5-2.5c14.7-3.4 29.5-6.7 44.3-10c19.8-4.4 39.5-8.8 59.3-13.3l113.7-25.5c10.6-2.4 21.2-4.9 31.9-7.3c1.1-.2 2.2-.2 4.4-.4c.1 8.9.2 17.3-.1 25.7m-47.4 377c-28.1 0-52-24.1-52-52.4c0-28.6 23.8-52.7 52.1-52.7c28.9 0 52.3 23.7 52.3 53.1c-.2 28.3-24 52-52.4 52"/><path fill="currentColor" d="M64 436.6c.1-29.1 23.6-52.6 53-52.2c27.9.4 51.4 22.4 51.2 53.2c-.2 29.6-23.7 51.8-52.6 51.8c-28.6.1-51.7-23.7-51.6-52.8m384.2-60.2c0-29.4-23.3-53.1-52.3-53.1c-28.3 0-52.1 24.1-52.1 52.7c0 28.2 24 52.4 52 52.4c28.5 0 52.3-23.7 52.4-52m-259-266c9.6-2.2 19.3-4.3 28.9-6.5c41.4-9.3 82.8-18.6 124.3-27.8c20-4.5 40.1-8.9 60.1-13.4c12.5-2.8 25-5.6 37.5-8.6c1.3-.3 3.4-1.7 3.4-2.6c.3-8.4.2-16.9.2-25.8c-2.2.2-3.3.1-4.4.4c-10.6 2.4-21.2 4.9-31.9 7.3L293.6 58.9c-19.8 4.4-39.5 8.8-59.3 13.3c-14.8 3.3-29.5 6.6-44.3 10c-1.4.3-3.5 1.6-3.5 2.5c-.3 8.6-.2 17.1-.2 25.9c1.7-.1 2.3-.1 2.9-.2" opacity=".7"/></svg>
                            <span>Lirik</span>
                        </button>
                        <button onclick="openVideoModalForCurrentSong()" class="h-9 px-3 rounded-[10px] bg-[#2e3035] hover:bg-red-600 text-[#f0f2f5] hover:text-white text-[13px] font-semibold border border-[#2d2f33] transition-colors inline-flex items-center gap-1.5 whitespace-nowrap group" title="Tonton Video Musik (MV)">
                            <svg class="w-4 h-4 text-red-500 group-hover:text-white fill-current flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill="currentColor" d="m10 15l5.19-3L10 9zm11.56-7.83c.13.47.22 1.1.28 1.9c.07.8.1 1.49.1 2.09L22 12c0 2.19-.16 3.8-.44 4.83c-.25.9-.83 1.48-1.73 1.73c-.47.13-1.33.22-2.65.28c-1.3.07-2.49.1-3.59.1L12 19c-4.19 0-6.8-.16-7.83-.44c-.9-.25-1.48-.83-1.73-1.73c-.13-.47-.22-1.1-.28-1.9c-.07-.8-.1-1.49-.1-2.09L2 12c0-2.19.16-3.8.44-4.83c.25-.9.83-1.48 1.73-1.73c.47-.13 1.33-.22 2.65-.28c1.3-.07 2.49-.1 3.59-.1L12 5c4.19 0 6.8.16 7.83.44c.9.25 1.48.83 1.73 1.73"/></svg>
                            <span>Video MV</span>
                        </button>
                        <button type="button" onclick="openShareModalForCurrentSong()" class="h-9 w-9 rounded-[10px] bg-[#2e3035] hover:bg-[#383b42] text-[#f0f2f5] border border-[#2d2f33] transition-colors inline-flex items-center justify-center flex-shrink-0" title="Bagikan Lagu Ini">
                            <svg class="w-4 h-4 text-[#00b24b]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Progress Bar Inside 3D Modal -->
                <div class="mt-3 pt-3 border-t border-[#2d2f33] flex items-center space-x-2.5 text-xs text-[#9aa1b1] select-none">
                    <span id="vinylCurrentTime" class="w-10 text-right font-mono font-semibold text-[#f0f2f5]">0:00</span>
                    <div class="relative w-full flex items-center py-1 cursor-pointer">
                        <input type="range" id="vinylProgressBar" min="0" max="100" value="0" step="0.1" class="player-seek-slider" title="Geser untuk memilih menit lagu">
                    </div>
                    <span id="vinylDuration" class="w-10 text-left font-mono font-semibold text-[#9aa1b1]">3:30</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Live Synced Lyrics Modal (Spotify / YT Music Style) -->
    <div id="lyricsModal" class="modal">
        <div class="ex-modal-card bg-[#2e3035] border border-[#2d2f33] rounded-[16px] max-w-2xl w-full mx-4 p-6 relative overflow-hidden flex flex-col max-h-[88vh]">
            <!-- Modal Header -->
            <div class="flex justify-between items-center mb-4 border-b border-[#2d2f33] pb-3 flex-shrink-0">
                <div class="flex items-center">
                    <h3 class="text-[20px] font-extrabold text-[#f0f2f5]">Lirik</h3>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="closeLyricsModal()" class="text-[#9aa1b1] hover:text-white text-2xl transition-colors p-1 leading-none" title="Tutup">&times;</button>
                </div>
            </div>

            <!-- Scrollable Synced Lyrics Viewport -->
            <div id="lyricsScrollContainer" class="relative flex-1 min-h-[290px] max-h-[380px] overflow-y-auto rounded-[16px] bg-[#141415] border border-[#2d2f33] px-6 py-10 space-y-5 text-center select-none scroll-smooth">
                <div class="py-16 text-[#9aa1b1] text-sm">Pilih lagu untuk menampilkan lirik tersinkronisasi...</div>
            </div>

            <!-- Interactive Player Controls Inside Lyrics Modal -->
            <div class="mt-4 bg-[#141415] rounded-[16px] p-4 border border-[#2d2f33] flex-shrink-0">
                <div class="grid grid-cols-1 sm:grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] items-center gap-3 sm:gap-4">
                    <!-- Current Song Info -->
                    <div class="flex items-center space-x-3 min-w-0 w-full justify-center sm:justify-start text-left">
                        <img id="lyricsModalCover" src="{{ asset('image/queen1.jpg') }}" decoding="async" class="w-12 h-12 rounded-[10px] object-cover border border-[#2d2f33] flex-shrink-0">
                        <div class="min-w-0 truncate">
                            <h4 id="lyricsSongTitle" class="text-[14px] font-semibold text-[#f0f2f5] truncate">Bohemian Rhapsody</h4>
                            <p id="lyricsSongArtist" class="text-[12px] font-semibold text-[#9aa1b1] truncate">Queen</p>
                        </div>
                    </div>

                    <!-- Center Play/Pause & Prev/Next Controls -->
                    <div class="flex items-center justify-center space-x-3 flex-shrink-0">
                        <button onclick="playPrevSong()" class="w-9 h-9 rounded-full bg-[#2e3035] hover:bg-[#383b42] text-[#f0f2f5] border border-[#2d2f33] flex items-center justify-center transition-transform hover:scale-105" title="Lagu Sebelumnya">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M6 6h2v12H6zm3.5 6l8.5 6V6z"/></svg>
                        </button>
                        <button onclick="togglePlayAudio()" class="w-12 h-12 p-0 leading-none bg-[#00b24b] hover:bg-[#00c853] text-white rounded-full flex items-center justify-center font-bold transition-transform hover:scale-105" title="Play / Pause Lagu">
                            <svg id="lyricsModalPlayIcon" class="w-6 h-6 fill-current block m-auto" viewBox="0 0 24 24"><path d="M7.5 5.5v13l10-6.5z"/></svg>
                            <svg id="lyricsModalPauseIcon" class="w-6 h-6 fill-current hidden m-auto" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                        </button>
                        <button onclick="playNextSong()" class="w-9 h-9 rounded-full bg-[#2e3035] hover:bg-[#383b42] text-[#f0f2f5] border border-[#2d2f33] flex items-center justify-center transition-transform hover:scale-105" title="Lagu Selanjutnya">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M6 18l8.5-6L6 6v12zM16 6v12h2V6h-2z"/></svg>
                        </button>
                    </div>

                    <!-- Switch to 3D Vinyl & Video MV shortcuts -->
                    <div class="flex items-center justify-center sm:justify-end gap-2 flex-shrink-0">
                        <button onclick="openVinylModal()" class="h-9 px-3 rounded-[10px] bg-[#2e3035] hover:bg-[#383b42] text-[#f0f2f5] text-[13px] font-semibold border border-[#2d2f33] transition-colors inline-flex items-center gap-1.5 whitespace-nowrap" title="Beralih ke 3D Vinyl tanpa menghentikan lagu">
                            <svg class="w-4 h-4 text-[#00b24b] flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M16 3.937A9 9 0 1 0 21 12"/><path d="M11 12a1 1 0 1 0 2 0a1 1 0 1 0-2 0m8-8a1 1 0 1 0 2 0a1 1 0 1 0-2 0"/><path d="m20 4l-3.5 10l-2.5 2"/></g></svg>
                            <span>3D Vinyl</span>
                        </button>
                        <button onclick="openVideoModalForCurrentSong()" class="h-9 px-3 rounded-[10px] bg-[#2e3035] hover:bg-red-600 text-[#f0f2f5] hover:text-white text-[13px] font-semibold border border-[#2d2f33] transition-colors inline-flex items-center gap-1.5 whitespace-nowrap group" title="Tonton Video Musik (MV)">
                            <svg class="w-4 h-4 text-red-500 group-hover:text-white fill-current flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill="currentColor" d="m10 15l5.19-3L10 9zm11.56-7.83c.13.47.22 1.1.28 1.9c.07.8.1 1.49.1 2.09L22 12c0 2.19-.16 3.8-.44 4.83c-.25.9-.83 1.48-1.73 1.73c-.47.13-1.33.22-2.65.28c-1.3.07-2.49.1-3.59.1L12 19c-4.19 0-6.8-.16-7.83-.44c-.9-.25-1.48-.83-1.73-1.73c-.13-.47-.22-1.1-.28-1.9c-.07-.8-.1-1.49-.1-2.09L2 12c0-2.19.16-3.8.44-4.83c.25-.9.83-1.48 1.73-1.73c.47-.13 1.33-.22 2.65-.28c1.3-.07 2.49-.1 3.59-.1L12 5c4.19 0 6.8.16 7.83.44c.9.25 1.48.83 1.73 1.73"/></svg>
                            <span>Video MV</span>
                        </button>
                        <button type="button" onclick="openShareModalForCurrentSong()" class="h-9 w-9 rounded-[10px] bg-[#2e3035] hover:bg-[#383b42] text-[#f0f2f5] border border-[#2d2f33] transition-colors inline-flex items-center justify-center flex-shrink-0" title="Bagikan Lagu Ini">
                            <svg class="w-4 h-4 text-[#00b24b]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Progress Bar Inside Lyrics Modal -->
                <div class="mt-3 pt-3 border-t border-[#2d2f33] flex items-center space-x-2.5 text-xs text-[#9aa1b1] select-none">
                    <span id="lyricsCurrentTime" class="w-10 text-right font-mono font-semibold text-[#f0f2f5]">0:00</span>
                    <div class="relative w-full flex items-center py-1 cursor-pointer">
                        <input type="range" id="lyricsProgressBar" min="0" max="100" value="0" step="0.1" class="player-seek-slider" title="Geser untuk memilih menit lagu">
                    </div>
                    <span id="lyricsDuration" class="w-10 text-left font-mono font-semibold text-[#9aa1b1]">3:30</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Dedicated Video MV Modal (YouTube Player HD) -->
    <div id="videoModal" class="modal">
        <div class="ex-modal-card bg-[#2e3035] border border-[#2d2f33] rounded-[16px] max-w-4xl w-full mx-4 p-5 sm:p-6 relative overflow-hidden flex flex-col max-h-[92vh]">
            <!-- Modal Header -->
            <div class="flex justify-between items-center mb-4 border-b border-[#2d2f33] pb-3 flex-shrink-0">
                <div class="flex items-center space-x-2.5">
                    <svg class="w-6 h-6 text-red-500 fill-current flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><title>youtube</title><path fill="currentColor" d="m10 15l5.19-3L10 9zm11.56-7.83c.13.47.22 1.1.28 1.9c.07.8.1 1.49.1 2.09L22 12c0 2.19-.16 3.8-.44 4.83c-.25.9-.83 1.48-1.73 1.73c-.47.13-1.33.22-2.65.28c-1.3.07-2.49.1-3.59.1L12 19c-4.19 0-6.8-.16-7.83-.44c-.9-.25-1.48-.83-1.73-1.73c-.13-.47-.22-1.1-.28-1.9c-.07-.8-.1-1.49-.1-2.09L2 12c0-2.19.16-3.8.44-4.83c.25-.9.83-1.48 1.73-1.73c.47-.13 1.33-.22 2.65-.28c1.3-.07 2.49-.1 3.59-.1L12 5c4.19 0 6.8.16 7.83.44c.9.25 1.48.83 1.73 1.73"/></svg>
                    <h3 class="text-[20px] font-extrabold text-[#f0f2f5] flex items-center gap-2">
                        <span id="videoModalTitleHeader">Video Musik Resmi</span>
                        <span id="videoModalModeBadge" class="bg-[#0075ff] text-white text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                            YouTube Player HD
                        </span>
                    </h3>
                </div>
                <div class="flex items-center gap-2">
                    <button id="videoToggleModeBtn" onclick="toggleVideoVisualizerMode()" class="h-8 px-3 rounded-[10px] bg-[#141415] hover:bg-[#383b42] text-[13px] font-semibold text-[#f0f2f5] border border-[#2d2f33] flex items-center gap-1.5 transition-colors" title="Ganti antara Video dan Visualizer">
                        <svg class="w-3.5 h-3.5 text-[#00b24b]" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/></svg>
                        <span id="videoToggleModeText">Mode Visualizer</span>
                    </button>
                    <button onclick="closeVideoModal()" class="text-[#9aa1b1] hover:text-white text-2xl transition-colors p-1 leading-none" title="Tutup">&times;</button>
                </div>
            </div>

            <!-- Video Player Iframe & Visualizer Container (16:9 Responsive) -->
            <div class="relative w-full aspect-video rounded-[16px] overflow-hidden bg-black border border-[#2d2f33] flex-shrink-0">
                <!-- 1. Video Iframe Layer with Loading Shield -->
                <div id="videoIframeWrapper" class="w-full h-full relative flex items-center justify-center">
                    <div id="videoLoadingCurtain" class="absolute inset-0 bg-[#141415] flex flex-col items-center justify-center z-10 transition-opacity duration-300">
                        <div class="w-8 h-8 border-2 border-red-500 border-t-transparent rounded-full animate-spin mb-2"></div>
                        <p class="text-xs text-[#9aa1b1] font-semibold">Menyiapkan video musik...</p>
                    </div>
                    <div id="mainVideoMount" class="w-full h-full"></div>
                </div>

                <!-- 2. Audiovisualizer Fallback Layer -->
                <div id="videoVisualizerFallback" onmousemove="handleVisualizerActivity()" onclick="handleVisualizerActivity()" class="hidden absolute inset-0 w-full h-full flex flex-col justify-between p-5 sm:p-6 select-none overflow-hidden z-20">
                    <!-- Dynamic Backdrop Image with blur & vignette -->
                    <div id="visualizerBackdrop" class="absolute inset-0 bg-cover bg-center transition-all duration-700 transform scale-105"></div>
                    <div class="absolute inset-0 bg-[#141415]/80"></div>

                    <!-- Center Artwork & Title -->
                    <div class="relative z-10 flex flex-col items-center justify-center text-center my-auto">
                        <div class="relative group mb-3 cursor-pointer select-none" onclick="toggleVisualizerPlayback()" title="Klik untuk Play / Pause">
                            <img id="visualizerCenterImg" src="{{ asset('image/queen1.jpg') }}" class="w-24 h-24 sm:w-28 sm:h-28 rounded-[16px] object-cover border border-[#2d2f33] transition-transform group-hover:scale-105">
                            <button id="visPlayPauseBtn" onclick="event.stopPropagation(); toggleVisualizerPlayback()" class="absolute inset-0 m-auto w-11 h-11 rounded-full bg-[#00b24b] hover:bg-[#00c853] text-white flex items-center justify-center" title="Play / Pause Audio">
                                <svg id="visPlayIcon" class="w-5 h-5 fill-current ml-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                <svg id="visPauseIcon" class="w-5 h-5 fill-current hidden" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                            </button>
                        </div>
                        <h3 id="visualizerTitle" class="text-lg sm:text-2xl font-extrabold text-[#f0f2f5] truncate max-w-md">Blinding Lights</h3>
                        <p id="visualizerArtist" class="text-xs sm:text-sm text-[#00b24b] font-semibold truncate max-w-md mt-0.5">The Weeknd</p>
                    </div>

                    <!-- Bottom Equalizer Bars & Seeker -->
                    <div class="relative z-10">
                        <div id="visEqualizerContainer" class="flex items-end justify-center gap-1 sm:gap-1.5 h-8 sm:h-9 mb-2">
                            <!-- 16 animated visualizer bars -->
                            <div class="visualizer-bar" style="animation-duration: 0.8s; animation-delay: 0.1s;"></div>
                            <div class="visualizer-bar" style="animation-duration: 1.1s; animation-delay: 0.2s;"></div>
                            <div class="visualizer-bar" style="animation-duration: 0.9s; animation-delay: 0.3s;"></div>
                            <div class="visualizer-bar" style="animation-duration: 1.3s; animation-delay: 0.15s;"></div>
                            <div class="visualizer-bar" style="animation-duration: 0.7s; animation-delay: 0.25s;"></div>
                            <div class="visualizer-bar" style="animation-duration: 1.2s; animation-delay: 0.05s;"></div>
                            <div class="visualizer-bar" style="animation-duration: 1.0s; animation-delay: 0.35s;"></div>
                            <div class="visualizer-bar" style="animation-duration: 0.85s; animation-delay: 0.18s;"></div>
                            <div class="visualizer-bar" style="animation-duration: 1.25s; animation-delay: 0.22s;"></div>
                            <div class="visualizer-bar" style="animation-duration: 0.95s; animation-delay: 0.08s;"></div>
                            <div class="visualizer-bar" style="animation-duration: 1.15s; animation-delay: 0.3s;"></div>
                            <div class="visualizer-bar" style="animation-duration: 0.75s; animation-delay: 0.12s;"></div>
                            <div class="visualizer-bar" style="animation-duration: 1.35s; animation-delay: 0.28s;"></div>
                            <div class="visualizer-bar" style="animation-duration: 0.9s; animation-delay: 0.16s;"></div>
                            <div class="visualizer-bar" style="animation-duration: 1.05s; animation-delay: 0.24s;"></div>
                            <div class="visualizer-bar" style="animation-duration: 0.8s; animation-delay: 0.32s;"></div>
                        </div>

                        <!-- Progress Bar Inside Visualizer -->
                        <div class="flex items-center space-x-2 text-xs text-slate-300 font-mono select-none">
                            <span id="visCurrentTime" class="w-10 text-right">0:00</span>
                            <div class="relative w-full flex items-center py-1">
                                <input type="range" id="visProgressBar" min="0" max="100" value="0" step="0.1" class="player-seek-slider" oninput="seekVisualizerAudio(this.value)">
                            </div>
                            <span id="visDuration" class="w-10 text-left">3:20</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Video Info & Multi-Pillar Controls -->
            <div class="mt-4 bg-[#141415] rounded-[16px] p-4 border border-[#2d2f33] flex-shrink-0">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center space-x-3 text-center sm:text-left truncate max-w-xs w-full sm:w-auto">
                        <img id="videoModalCover" src="{{ asset('image/queen1.jpg') }}" class="w-12 h-12 rounded-[10px] object-cover border border-[#2d2f33] flex-shrink-0">
                        <div class="truncate">
                            <h4 id="videoModalTitle" class="text-[14px] font-semibold text-[#f0f2f5] truncate">Bohemian Rhapsody</h4>
                            <p id="videoModalArtist" class="text-[12px] font-semibold text-[#9aa1b1] truncate">Queen</p>
                        </div>
                    </div>

                    <div class="flex items-center flex-wrap justify-center sm:justify-end gap-2">
                        <button id="videoBtnSwitch3D" onclick="switchFromVideoTo3D()" class="h-9 px-3 rounded-[10px] bg-[#2e3035] hover:bg-[#383b42] text-[#f0f2f5] text-[13px] font-semibold border border-[#2d2f33] transition-colors inline-flex items-center gap-1.5 whitespace-nowrap" title="Beralih ke Piringan Hitam 3D">
                            <svg class="w-4 h-4 text-[#00b24b] flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M16 3.937A9 9 0 1 0 21 12"/><path d="M11 12a1 1 0 1 0 2 0a1 1 0 1 0-2 0m8-8a1 1 0 1 0 2 0a1 1 0 1 0-2 0"/><path d="m20 4l-3.5 10l-2.5 2"/></g></svg>
                            <span>Piringan 3D</span>
                        </button>
                        <button id="videoBtnSwitchLyrics" onclick="switchFromVideoToLyrics()" class="h-9 px-3 rounded-[10px] bg-[#2e3035] hover:bg-[#383b42] text-[#f0f2f5] text-[13px] font-semibold border border-[#2d2f33] transition-colors inline-flex items-center gap-1.5 whitespace-nowrap" title="Buka Lirik Lagu">
                            <svg class="w-4 h-4 text-[#0075ff] flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M470.8 365.6c-.9-53.7-1.6-107.4-2.4-161.1c-.9-63.6-1.7-127.3-2.6-190.9c-.1-9.9-6.6-15.2-15.9-13.1c-25.8 5.9-51.7 11.7-77.5 17.5C306.7 32.7 241 47.5 175.3 62.2c-9.1 2-12.2 6.1-12.1 15.5c.2 7.5.3 14.9.4 22.4c1.3 90.7 2.5 181.4 3.7 272.1v9.8c-2.5-1.9-4.4-3.5-6.4-5c-17-12.6-36.1-17.4-56.9-14c-51.5 8.5-78.6 64.8-53.4 110.5c15.3 27.7 48.4 43.4 78.8 37.3c38-7.6 62.5-38.6 61.7-77.8c-.4-20.2-.8-40.4-1.1-60.7l-3-224.1c-.1-4.6 0-9.2 0-14c85.6-19.2 171.1-38.4 256.8-57.6c1.1 81.6 2.2 162.6 3.3 244.4c-1.7-1.3-2.6-2.1-3.6-2.9c-17.3-13.9-37.1-19.3-58.9-16c-54.2 8.2-83.1 71.4-49.5 117.3c17.9 24.4 42.6 35.1 72.6 30.4c30.3-4.8 50.1-23 59.9-52c3.6-10.6 3.4-21.4 3.2-32.2M115.6 489.4c-28.6.1-51.7-23.7-51.6-52.8s23.6-52.6 53-52.2c27.9.4 51.4 22.4 51.2 53.2c-.2 29.6-23.7 51.8-52.6 51.8m327.7-438c0 .9-2.1 2.3-3.4 2.6c-12.5 3-25 5.8-37.5 8.6c-20 4.5-40.1 8.9-60.1 13.4c-41.4 9.3-82.8 18.5-124.3 27.8c-9.6 2.2-19.3 4.3-28.9 6.5c-.6.1-1.2.1-3 .3c0-8.8-.1-17.4.2-25.9c0-.9 2.2-2.2 3.5-2.5c14.7-3.4 29.5-6.7 44.3-10c19.8-4.4 39.5-8.8 59.3-13.3l113.7-25.5c10.6-2.4 21.2-4.9 31.9-7.3c1.1-.2 2.2-.2 4.4-.4c.1 8.9.2 17.3-.1 25.7m-47.4 377c-28.1 0-52-24.1-52-52.4c0-28.6 23.8-52.7 52.1-52.7c28.9 0 52.3 23.7 52.3 53.1c-.2 28.3-24 52-52.4 52"/><path fill="currentColor" d="M64 436.6c.1-29.1 23.6-52.6 53-52.2c27.9.4 51.4 22.4 51.2 53.2c-.2 29.6-23.7 51.8-52.6 51.8c-28.6.1-51.7-23.7-51.6-52.8m384.2-60.2c0-29.4-23.3-53.1-52.3-53.1c-28.3 0-52.1 24.1-52.1 52.7c0 28.2 24 52.4 52 52.4c28.5 0 52.3-23.7 52.4-52m-259-266c9.6-2.2 19.3-4.3 28.9-6.5c41.4-9.3 82.8-18.6 124.3-27.8c20-4.5 40.1-8.9 60.1-13.4c12.5-2.8 25-5.6 37.5-8.6c1.3-.3 3.4-1.7 3.4-2.6c.3-8.4.2-16.9.2-25.8c-2.2.2-3.3.1-4.4.4c-10.6 2.4-21.2 4.9-31.9 7.3L293.6 58.9c-19.8 4.4-39.5 8.8-59.3 13.3c-14.8 3.3-29.5 6.6-44.3 10c-1.4.3-3.5 1.6-3.5 2.5c-.3 8.6-.2 17.1-.2 25.9c1.7-.1 2.3-.1 2.9-.2" opacity=".7"/></svg>
                            <span>Lirik</span>
                        </button>
                        <a id="videoModalYtLink" href="#" target="_blank" rel="noopener noreferrer" class="h-9 px-3 rounded-[10px] bg-red-600 hover:bg-red-500 text-white text-[13px] font-semibold transition-colors inline-flex items-center gap-1.5 whitespace-nowrap" title="Buka langsung di YouTube">
                            <svg class="w-4 h-4 text-white fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><title>youtube</title><path fill="currentColor" d="m10 15l5.19-3L10 9zm11.56-7.83c.13.47.22 1.1.28 1.9c.07.8.1 1.49.1 2.09L22 12c0 2.19-.16 3.8-.44 4.83c-.25.9-.83 1.48-1.73 1.73c-.47.13-1.33.22-2.65.28c-1.3.07-2.49.1-3.59.1L12 19c-4.19 0-6.8-.16-7.83-.44c-.9-.25-1.48-.83-1.73-1.73c-.13-.47-.22-1.1-.28-1.9c-.07-.8-.1-1.49-.1-2.09L2 12c0-2.19.16-3.8.44-4.83c.25-.9.83-1.48 1.73-1.73c.47-.13 1.33-.22 2.65-.28c1.3-.07 2.49-.1 3.59-.1L12 5c4.19 0 6.8.16 7.83.44c.9.25 1.48.83 1.73 1.73"/></svg>
                            <span>Tonton di YouTube</span>
                            <svg class="w-3.5 h-3.5 text-white ml-0.5 inline flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                        <button type="button" onclick="openShareModalForCurrentSong()" class="h-9 w-9 rounded-[10px] bg-[#2e3035] hover:bg-[#383b42] text-[#f0f2f5] border border-[#2d2f33] transition-colors inline-flex items-center justify-center flex-shrink-0" title="Bagikan Lagu Ini">
                            <svg class="w-4 h-4 text-[#00b24b]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Helpful Hint -->
                <div class="mt-2.5 pt-2 border-t border-[#2d2f33] flex items-center justify-between text-[11px] text-[#9aa1b1]">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-[#53575f] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Jika pemutaran video dibatasi oleh label hak cipta lagu, gunakan tombol <strong class="text-[#f0f2f5]">Tonton di YouTube</strong> atau beralih ke <strong class="text-[#0075ff]">Mode Visualizer</strong>.</span>
                    </span>
                    <span class="text-[#53575f] hidden sm:inline font-mono">YouTube Official</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Social Share Modal (Bagikan Lagu & Bagikan Website ke WhatsApp, Facebook, Instagram, X, & Copy Link) -->
    <div id="shareModal" class="modal" style="z-index: 1150;">
        <div class="ex-modal-card bg-[#2e3035] border border-[#2d2f33] rounded-[16px] max-w-lg w-full mx-4 p-6 relative overflow-y-auto max-h-[92vh]">
            <div class="md:hidden w-10 h-1 bg-[#53575f] rounded-full mx-auto mb-3"></div>
            <!-- Header -->
            <div class="flex justify-between items-center gap-3 mb-4 border-b border-[#2d2f33] pb-3.5">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-9 h-9 rounded-[10px] bg-[#141415] border border-[#2d2f33] flex items-center justify-center text-[#00b24b] flex-shrink-0">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/></svg>
                    </span>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <h3 id="shareModalHeading" class="text-[18px] font-extrabold text-[#f0f2f5] truncate">Bagikan ke Media Sosial</h3>
                            <span id="shareModeBadge" class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#0075ff] text-white flex-shrink-0">Lagu</span>
                        </div>
                        <p class="text-[11px] font-semibold text-[#9aa1b1]">Kirim ke WhatsApp, Facebook, Instagram, X, atau salin tautan langsung</p>
                    </div>
                </div>
                <button type="button" onclick="closeShareModal()" class="w-8 h-8 rounded-full bg-[#141415] hover:bg-[#383b42] text-[#9aa1b1] hover:text-white flex items-center justify-center border border-[#2d2f33] transition-colors text-sm flex-shrink-0" title="Tutup (Esc)">✕</button>
            </div>

            <!-- Mode Toggle Switcher (Bagikan Lagu vs Bagikan Website) -->
            <div id="shareTargetTabs" class="mb-4 bg-[#141415] p-1 rounded-[10px] border border-[#2d2f33] flex items-center gap-1">
                <button type="button" id="shareTabSongBtn" onclick="switchShareMode('song')" class="flex-1 py-1.5 px-3 rounded-[8px] text-[12px] font-semibold transition-colors bg-[#00b24b] text-white">
                    Bagikan Lagu
                </button>
                <button type="button" id="shareTabWebBtn" onclick="switchShareMode('web')" class="flex-1 py-1.5 px-3 rounded-[8px] text-[12px] font-semibold transition-colors text-[#9aa1b1] hover:text-[#f0f2f5]">
                    Bagikan Website
                </button>
            </div>

            <!-- Preview Card -->
            <div class="bg-[#141415] rounded-[14px] p-3.5 border border-[#2d2f33] flex items-center gap-3.5 mb-5">
                <div class="w-14 h-14 rounded-[10px] overflow-hidden bg-[#222428] border border-[#2d2f33] flex-shrink-0 flex items-center justify-center">
                    <img id="sharePreviewImage" src="{{ asset('image/queen1.jpg') }}" alt="Preview" class="w-full h-full object-cover">
                    <div id="sharePreviewBrandIcon" class="hidden w-full h-full items-center justify-center bg-[#141415]">
                        <svg class="h-8 w-8 text-[#00b24b]" viewBox="0 0 24 24" fill="currentColor">
                            <rect x="3" y="8" width="4" height="8" rx="1" class="opacity-70"></rect>
                            <rect x="9" y="4" width="6" height="16" rx="2"></rect>
                            <rect x="17" y="8" width="4" height="8" rx="1" class="opacity-70"></rect>
                        </svg>
                    </div>
                </div>
                <div class="min-w-0 flex-1">
                    <h4 id="sharePreviewTitle" class="text-[14px] font-extrabold text-[#f0f2f5] truncate">Minima Interactive Audio</h4>
                    <p id="sharePreviewSubtitle" class="text-[12px] font-semibold text-[#00b24b] truncate mt-0.5">Platform Jelajah Musik Interaktif</p>
                    <p id="shareCaptionPreview" class="text-[11px] font-medium text-[#9aa1b1] line-clamp-2 mt-1 leading-relaxed"></p>
                </div>
            </div>

            <!-- Social Platforms Grid: WhatsApp, Facebook, Instagram, X -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 mb-4">
                <!-- WhatsApp -->
                <button type="button" onclick="shareToPlatform('whatsapp')" class="flex flex-col items-center justify-center gap-1.5 py-3 px-2 rounded-[12px] bg-[#141415] hover:bg-[#16291e] border border-[#2d2f33] hover:border-[#25D366]/60 transition-all group">
                    <span class="w-9 h-9 rounded-full bg-[#25D366]/15 text-[#25D366] flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21c5.46 0 9.91-4.45 9.91-9.91c0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m5.79 14.12c-.24.68-1.41 1.3-1.95 1.38c-.5.08-1.14.11-1.84-.12c-.43-.14-.98-.32-1.69-.63c-2.97-1.28-4.91-4.27-5.06-4.47c-.15-.2-1.21-1.61-1.21-3.07s.77-2.18 1.04-2.48c.27-.3.59-.37.79-.37h.57c.18 0 .43-.07.67.51c.24.6.83 2.04.9 2.19c.07.15.12.32.02.52c-.1.2-.15.32-.3.5c-.15.17-.31.39-.44.52c-.15.15-.3.31-.13.61c.17.3.77 1.27 1.65 2.05c1.14 1.01 2.09 1.33 2.39 1.48c.3.15.47.12.64-.08c.18-.2.74-.86.94-1.16c.2-.3.4-.25.67-.15c.27.1 1.73.82 2.03.97c.3.15.5.22.57.34c.07.13.07.72-.17 1.4"/></svg>
                    </span>
                    <span class="text-[12px] font-semibold text-[#f0f2f5]">WhatsApp</span>
                </button>

                <!-- Facebook -->
                <button type="button" onclick="shareToPlatform('facebook')" class="flex flex-col items-center justify-center gap-1.5 py-3 px-2 rounded-[12px] bg-[#141415] hover:bg-[#162033] border border-[#2d2f33] hover:border-[#1877F2]/60 transition-all group">
                    <span class="w-9 h-9 rounded-full bg-[#1877F2]/15 text-[#1877F2] flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
                    </span>
                    <span class="text-[12px] font-semibold text-[#f0f2f5]">Facebook</span>
                </button>

                <!-- Instagram -->
                <button type="button" onclick="shareToPlatform('instagram')" class="flex flex-col items-center justify-center gap-1.5 py-3 px-2 rounded-[12px] bg-[#141415] hover:bg-[#2a1724] border border-[#2d2f33] hover:border-[#E4405F]/60 transition-all group" title="Salin tautan & caption lalu buka Instagram">
                    <span class="w-9 h-9 rounded-full bg-[#E4405F]/15 text-[#E4405F] flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8A1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5a5 5 0 0 1-5 5a5 5 0 0 1-5-5a5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3a3 3 0 0 0 3 3a3 3 0 0 0 3-3a3 3 0 0 0-3-3z"/></svg>
                    </span>
                    <span class="text-[12px] font-semibold text-[#f0f2f5]">Instagram</span>
                </button>

                <!-- X (Twitter) -->
                <button type="button" onclick="shareToPlatform('x')" class="flex flex-col items-center justify-center gap-1.5 py-3 px-2 rounded-[12px] bg-[#141415] hover:bg-[#23252a] border border-[#2d2f33] hover:border-white/40 transition-all group">
                    <span class="w-9 h-9 rounded-full bg-white/10 text-[#f0f2f5] flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26l8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </span>
                    <span class="text-[12px] font-semibold text-[#f0f2f5]">X (Twitter)</span>
                </button>
            </div>

            <!-- Copy Link Bar -->
            <div class="bg-[#141415] p-2 rounded-[12px] border border-[#2d2f33] flex items-center gap-2">
                <input id="shareUrlInput" type="text" readonly onclick="this.select()" value="" class="flex-1 bg-transparent text-[12px] font-mono font-semibold text-[#9aa1b1] px-2 py-1 focus:outline-none truncate">
                <button type="button" id="shareCopyBtn" onclick="copyShareLink()" class="px-3.5 py-2 rounded-[8px] bg-[#00b24b] hover:bg-[#00c853] text-white text-[12px] font-semibold transition-colors inline-flex items-center gap-1.5 flex-shrink-0 whitespace-nowrap">
                    <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
                    <span id="shareCopyBtnText">Salin Link</span>
                </button>
            </div>

            <!-- Inline Feedback Status (e.g. Copy sukses / Instagram guide) -->
            <div id="shareFeedbackBanner" class="hidden mt-3 px-3 py-2 rounded-[10px] bg-[#071f12] border border-[#00b24b]/50 text-[#33d17a] text-[12px] font-semibold items-center gap-2"></div>

            <!-- Optional Native System Share (Muncul di browser/HP yang mendukung Web Share API) -->
            <button type="button" id="shareNativeSystemBtn" onclick="triggerNativeWebShare()" class="hidden w-full mt-3 py-2 px-3 rounded-[10px] bg-[#141415] hover:bg-[#383b42] border border-[#2d2f33] text-[#f0f2f5] text-[12px] font-semibold items-center justify-center gap-2 transition-colors">
                <svg class="w-4 h-4 text-[#0075ff]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><polyline points="16 6 12 2 8 6"/><line x1="12" x2="12" y1="2" y2="15"/></svg>
                <span>Bagikan Lewat Menu Perangkat (HP / OS Share)</span>
            </button>
        </div>
    </div>

    <!-- Full-Screen Split-Panel Authentication Page (design.md Canvas & Two-Signal Action System) -->
    <div id="authModal" class="modal" onclick="if(event.target === this) closeAuthModal()">
        <div class="h-screen w-screen bg-[#141415] flex overflow-hidden">
            <!-- Left Panel - Image Section -->
            <div class="hidden lg:flex flex-1 relative overflow-hidden bg-[#141415]">
                <!-- Back Button -->
                <div class="absolute top-6 left-6 z-20">
                    <button type="button" onclick="closeAuthModal()" class="w-10 h-10 bg-[#141415]/85 hover:bg-[#2e3035] border border-[#2d2f33] rounded-full flex items-center justify-center text-[#f0f2f5] transition-colors" title="Kembali ke Beranda">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>
                        </svg>
                    </button>
                </div>

                <!-- Full HD Background Image + Lapisan Gelap Netral Halus -->
                <div class="absolute inset-0">
                    <img src="{{ asset('image/login-bg-hd.jpg') }}?v={{ filemtime(public_path('image/login-bg-hd.jpg')) }}" alt="Minima Audio Visual" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-[#141415]/60"></div>
                </div>

                <!-- Centered Headline & Tagline -->
                <div class="relative z-10 flex flex-col items-center justify-center text-center px-12 w-full h-full select-none">
                    <div class="max-w-md">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#0075ff] text-white mb-5">
                            <svg class="h-4 w-4 text-white" viewBox="0 0 24 24" fill="currentColor">
                                <rect x="3" y="8" width="4" height="8" rx="1" class="opacity-75"></rect>
                                <rect x="9" y="4" width="6" height="16" rx="2"></rect>
                                <rect x="17" y="8" width="4" height="8" rx="1" class="opacity-75"></rect>
                            </svg>
                            <span class="text-[11px] font-semibold text-white tracking-wider uppercase">Minima Interactive Audio</span>
                        </div>
                        <h2 class="text-4xl xl:text-5xl font-extrabold text-[#f0f2f5] leading-tight tracking-tight drop-shadow-[0_4px_24px_rgba(0,0,0,0.65)] mb-4">
                            Rasakan Musik Secara <span class="text-[#00b24b]">Lebih Hidup.</span>
                        </h2>
                        <p class="text-[#f0f2f5]/90 text-sm leading-relaxed font-semibold drop-shadow-[0_2px_10px_rgba(0,0,0,0.6)]">
                            Eksplorasi 200+ komposisi musik lintas era dengan Piringan Hitam 3D interaktif, lirik sinkronisasi waktu nyata, dan koleksi playlist pribadi Anda.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right Panel - Form Section (design.md canvas #141415 + #2d2f33) -->
            <div class="flex-1 flex flex-col justify-center items-center bg-[#141415] border-l border-[#2d2f33] px-6 py-10 overflow-y-auto relative">
                <!-- Mobile / Tablet Back Button & Top-Right Close Button -->
                <div class="w-full max-w-md flex items-center justify-between lg:justify-end mb-4">
                    <button type="button" onclick="closeAuthModal()" class="lg:hidden inline-flex items-center gap-2 px-3 py-2 rounded-[10px] bg-[#2e3035] hover:bg-[#383b42] text-[#f0f2f5] text-[13px] font-semibold border border-[#2d2f33] transition-colors">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>
                        </svg>
                        <span>Kembali</span>
                    </button>
                    <button type="button" onclick="closeAuthModal()" class="w-9 h-9 rounded-full bg-[#2e3035] hover:bg-[#383b42] text-[#9aa1b1] hover:text-white border border-[#2d2f33] flex items-center justify-center transition-colors" title="Tutup (Esc)">
                        ✕
                    </button>
                </div>

                <div class="w-full max-w-md p-2 sm:p-4">
                    <!-- Dynamic Heading & Switch Link -->
                    <div class="mb-7">
                        <div class="inline-flex items-center gap-2 mb-3">
                            <svg class="h-7 w-7 text-[#00b24b]" viewBox="0 0 24 24" fill="currentColor">
                                <rect x="3" y="8" width="4" height="8" rx="1" class="opacity-70"></rect>
                                <rect x="9" y="4" width="6" height="16" rx="2"></rect>
                                <rect x="17" y="8" width="4" height="8" rx="1" class="opacity-70"></rect>
                            </svg>
                            <span class="text-lg font-extrabold tracking-wide text-[#f0f2f5]">Minima</span>
                        </div>
                        <h1 id="authModalHeading" class="text-[33px] leading-[1.1] font-extrabold text-[#f0f2f5] mb-2">
                            Welcome Back
                        </h1>
                        <p id="authModalSubheading" class="text-[14px] font-semibold text-[#9aa1b1]">
                            Belum punya akun?
                            <button type="button" onclick="switchAuthTab('register')" class="text-[#0075ff] hover:underline font-semibold ml-1">
                                Daftar akun (Sign up)
                            </button>
                        </p>
                    </div>

                    <!-- Error / Info Banner -->
                    <div id="authErrorBanner" class="hidden mb-5 px-4 py-3 rounded-xl bg-red-500/15 border border-red-500/40 text-red-300 text-xs font-medium"></div>

                    <!-- FORM 1: SIGN IN (MASUK) -->
                    <form id="authLoginForm" onsubmit="handleLoginSubmit(event)" class="space-y-5">
                        <!-- Username / Email -->
                        <div>
                            <label class="block text-[13px] font-semibold text-[#f0f2f5] mb-1.5">
                                Username atau Alamat Email
                            </label>
                            <input
                                type="text"
                                id="loginIdentifier"
                                required
                                placeholder="Masukkan username atau email Anda"
                                class="w-full px-3 py-2.5 bg-[#2e3035] text-[#f0f2f5] placeholder-[#53575f] border border-[#2d2f33] rounded-[8px] focus:border-[#0075ff] outline-none text-[14px] font-semibold transition-all"
                            />
                        </div>

                        <!-- Password with Eye / EyeOff SVG Icon -->
                        <div>
                            <label class="block text-[13px] font-semibold text-[#f0f2f5] mb-1.5">
                                Password
                            </label>
                            <div class="relative">
                                <input
                                    type="password"
                                    id="loginPassword"
                                    required
                                    placeholder="Masukkan password"
                                    class="w-full px-3 py-2.5 pr-11 bg-[#2e3035] text-[#f0f2f5] placeholder-[#53575f] border border-[#2d2f33] rounded-[8px] focus:border-[#0075ff] outline-none text-[14px] font-semibold transition-all"
                                />
                                <button
                                    type="button"
                                    onclick="toggleAuthPasswordVisibility('loginPassword', 'loginEyeIcon', 'loginEyeOffIcon')"
                                    class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1.5 text-[#9aa1b1] hover:text-white hover:bg-[#383b42] rounded-full transition-colors"
                                    title="Tampilkan / Sembunyikan Password"
                                >
                                    <!-- Lucide Eye Icon -->
                                    <svg id="loginEyeIcon" class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <!-- Lucide EyeOff Icon -->
                                    <svg id="loginEyeOffIcon" class="w-4 h-4 hidden" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path d="m2 2 20 20"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Remember Me + Forgot Password -->
                        <div class="flex items-center justify-between">
                            <label class="flex items-center space-x-2 text-[13px] font-semibold text-[#9aa1b1] cursor-pointer select-none">
                                <input
                                    type="checkbox"
                                    checked
                                    class="w-4 h-4 accent-[#00b24b] bg-[#2e3035] border-[#2d2f33] rounded-[4px] cursor-pointer"
                                />
                                <span>Ingat saya</span>
                            </label>
                            <button
                                type="button"
                                onclick="switchAuthTab('register')"
                                class="text-[13px] text-[#0075ff] hover:underline font-semibold"
                            >
                                Buat akun baru?
                            </button>
                        </div>

                        <!-- Submit Button (design.md button-primary: #00b24b + #ffffff + 10px rounded) -->
                        <button
                            type="submit"
                            id="authLoginSubmitBtn"
                            class="w-full bg-[#00b24b] hover:bg-[#00c853] text-white py-2.5 px-3 rounded-[10px] font-semibold text-[14px] leading-[1.4] transition-all"
                        >
                            Sign In (Masuk)
                        </button>

                        <!-- Divider -->
                        <div class="relative my-6">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-[#2d2f33]"></div>
                            </div>
                            <div class="relative flex justify-center text-xs uppercase tracking-wider">
                                <span class="px-3 bg-[#141415] text-[#53575f] font-semibold">atau</span>
                            </div>
                        </div>

                        <!-- Social / Quick Access Buttons (design.md button-tertiary: #2e3035 + #2d2f33 + 12px rounded) -->
                        <div class="grid grid-cols-2 gap-3">
                            <button
                                type="button"
                                onclick="switchAuthTab('register'); document.getElementById('registerUsername')?.focus();"
                                class="flex items-center justify-center px-3 py-2.5 border border-[#2d2f33] bg-[#2e3035] hover:bg-[#383b42] rounded-[12px] transition-all"
                            >
                                <svg class="w-4 h-4 mr-2 flex-shrink-0" viewBox="0 0 24 24">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                                </svg>
                                <span class="text-[13px] font-semibold text-[#f0f2f5]">
                                    Google
                                </span>
                            </button>

                            <a
                                href="https://github.com/Benaya-Bagas-Christianto/minima-interactive-audio"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="flex items-center justify-center px-3 py-2.5 border border-[#2d2f33] bg-[#2e3035] hover:bg-[#383b42] rounded-[12px] transition-all"
                            >
                                <svg class="w-4 h-4 mr-2 flex-shrink-0 text-white fill-current" viewBox="0 0 24 24">
                                    <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                </svg>
                                <span class="text-[13px] font-semibold text-[#f0f2f5]">
                                    GitHub
                                </span>
                            </a>
                        </div>
                    </form>

                    <!-- FORM 2: SIGN UP (DAFTAR AKUN BARU) -->
                    <form id="authRegisterForm" onsubmit="handleRegisterSubmit(event)" class="space-y-5 hidden">
                        <div>
                            <label class="block text-[13px] font-semibold text-[#f0f2f5] mb-1.5">
                                Username / Nama Tampilan
                            </label>
                            <input
                                type="text"
                                id="registerUsername"
                                required
                                minlength="3"
                                placeholder="Masukkan username atau nama tampilan"
                                class="w-full px-3 py-2.5 bg-[#2e3035] text-[#f0f2f5] placeholder-[#53575f] border border-[#2d2f33] rounded-[8px] focus:border-[#0075ff] outline-none text-[14px] font-semibold transition-all"
                            />
                        </div>
                        <div>
                            <label class="block text-[13px] font-semibold text-[#f0f2f5] mb-1.5">
                                Alamat Email
                            </label>
                            <input
                                type="email"
                                id="registerEmail"
                                required
                                placeholder="Contoh: nama@email.com"
                                class="w-full px-3 py-2.5 bg-[#2e3035] text-[#f0f2f5] placeholder-[#53575f] border border-[#2d2f33] rounded-[8px] focus:border-[#0075ff] outline-none text-[14px] font-semibold transition-all"
                            />
                        </div>
                        <div>
                            <label class="block text-[13px] font-semibold text-[#f0f2f5] mb-1.5">
                                Password (Min. 6 Karakter)
                            </label>
                            <div class="relative">
                                <input
                                    type="password"
                                    id="registerPassword"
                                    required
                                    minlength="6"
                                    placeholder="Buat password akun..."
                                    class="w-full px-3 py-2.5 pr-11 bg-[#2e3035] text-[#f0f2f5] placeholder-[#53575f] border border-[#2d2f33] rounded-[8px] focus:border-[#0075ff] outline-none text-[14px] font-semibold transition-all"
                                />
                                <button
                                    type="button"
                                    onclick="toggleAuthPasswordVisibility('registerPassword', 'registerEyeIcon', 'registerEyeOffIcon')"
                                    class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1.5 text-[#9aa1b1] hover:text-white hover:bg-[#383b42] rounded-full transition-colors"
                                    title="Tampilkan / Sembunyikan Password"
                                >
                                    <svg id="registerEyeIcon" class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg id="registerEyeOffIcon" class="w-4 h-4 hidden" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path d="m2 2 20 20"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <button
                            type="submit"
                            id="authRegisterSubmitBtn"
                            class="w-full bg-[#00b24b] hover:bg-[#00c853] text-white py-2.5 px-3 rounded-[10px] font-semibold text-[14px] leading-[1.4] transition-all"
                        >
                            Sign Up (Buat Akun & Masuk)
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts (Vendor lokal agar cepat meski sinyal WiFi lambat, dengan fallback CDN otomatis) -->
    <script>
        window.currentUser = @json(Auth::user());
        window.sharedSongIdOnLoad = {{ isset($sharedSong) && $sharedSong ? (int) $sharedSong->id : 'null' }};
    </script>
    <script src="{{ asset('vendor/three.min.js') }}" onerror="this.onerror=null;this.src='https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js'"></script>
    <script src="{{ asset('vendor/GLTFLoader.js') }}"></script>
    <script src="{{ asset('vendor/cropper.min.js') }}" onerror="this.onerror=null;this.src='https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js'"></script>
    <script src="{{ asset('js/minima-app.js') }}?v={{ filemtime(public_path('js/minima-app.js')) }}"></script>
</body>
</html>