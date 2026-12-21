@extends('layouts.app')

@section('content')

    <!-- ==================== 1. BERANDA SECTION ==================== -->
    <section id="home" class="section active transition-opacity duration-300">
        <!-- Mobile-Only Native Genre Quick Filter Pills -->
        <div class="md:hidden flex items-center gap-2 overflow-x-auto no-scrollbar -mx-3.5 px-3.5 pb-1 mb-5 h-swipe-track scroll-px-3.5 select-none">
            <button type="button" onclick="showSection('discover', null); setGenreFilter('All', document.querySelector('#genreFilterButtons .genre-btn'));" class="whitespace-nowrap flex-shrink-0 px-3.5 py-1.5 rounded-full bg-[#00b24b] text-white text-[12px] font-semibold">Semua</button>
            @foreach($genres as $genre)
                <button type="button" onclick="showSection('discover', null); setGenreFilter('{{ $genre }}', null);" class="whitespace-nowrap flex-shrink-0 px-3.5 py-1.5 rounded-full bg-[#2e3035] text-[#f0f2f5] border border-[#2d2f33] text-[12px] font-semibold active:scale-95 transition-transform">{{ $genre }}</button>
            @endforeach
        </div>

        <!-- Rekomendasi Teratas (10 Lagu: Tampil 6 Awal + Horizontal Slide Gaya YouTube Music) -->
        <div class="mb-8 sm:mb-14">
            <div class="flex items-center justify-between gap-3 sm:gap-4 mb-3.5 sm:mb-5">
                <div class="min-w-0">
                    <h2 class="text-[20px] sm:text-3xl font-extrabold text-[#f0f2f5] tracking-tight flex items-center gap-2 sm:gap-2.5 flex-wrap">
                        <span>Direkomendasikan</span>
                        <span class="hidden sm:inline-flex text-xs bg-[#0075ff] text-white font-bold px-2.5 py-0.5 rounded-full">Top 10 Rated</span>
                    </h2>
                    <p class="hidden sm:block text-sm text-slate-400 mt-1">Lagu pilihan dengan apresiasi dan rating tertinggi.</p>
                </div>

                <!-- Kontrol Kanan Atas Gaya YouTube Music: Tombol "Selengkapnya" + Panah Bulat < > (Desktop) -->
                <div class="flex items-center gap-2 flex-shrink-0">
                    <button type="button" onclick="showSection('discover', document.querySelectorAll('.nav-btn')[1])" class="px-3 sm:px-3.5 py-1 sm:py-1.5 rounded-full bg-transparent md:bg-[#0075ff] hover:bg-[#0062d6] text-[12px] sm:text-[13px] font-semibold text-[#00b24b] md:text-white transition-colors whitespace-nowrap">
                        Selengkapnya
                    </button>
                    <button type="button" id="recPrevBtn" onclick="slideRecommended(-1)" disabled class="hidden sm:flex w-9 h-9 rounded-full bg-[#2e3035] border border-[#2d2f33] text-[#53575f] cursor-not-allowed items-center justify-center transition-all" title="Sebelumnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" id="recNextBtn" onclick="slideRecommended(1)" class="hidden sm:flex w-9 h-9 rounded-full bg-[#2e3035] hover:bg-[#383b42] border border-[#2d2f33] text-[#f0f2f5] items-center justify-center transition-all active:scale-95" title="Selanjutnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <!-- Horizontal Carousel Container (Silky smooth swipe/momentum scroll + subtle edge depth fade) -->
            <div class="relative">
                <div id="recFadeLeft" class="pointer-events-none absolute top-0 bottom-0 left-0 w-7 sm:w-12 bg-gradient-to-r from-[#141415] via-[#141415]/65 to-transparent z-10 opacity-0 transition-opacity duration-300"></div>
                <div id="recFadeRight" class="pointer-events-none absolute top-0 bottom-0 right-0 w-8 sm:w-14 bg-gradient-to-l from-[#141415] via-[#141415]/65 to-transparent z-10 opacity-100 transition-opacity duration-300"></div>
                <div id="forYouGrid" onscroll="onRecommendedScroll()" class="flex items-stretch gap-3 sm:gap-4 overflow-x-auto no-scrollbar py-2 px-0.5 select-none h-swipe-track cursor-grab active:cursor-grabbing">
                    @foreach($recommended as $song)
                        <div class="game-tile home-rec-card flex-shrink-0 w-[calc((100%-0.75rem)/2.3)] sm:w-[calc((100%-2rem)/3)] md:w-[calc((100%-3rem)/4)] lg:w-[calc((100%-5rem)/6)] bg-[#2e3035] rounded-[16px] border border-[#2d2f33] overflow-hidden group flex flex-col justify-between">
                            <!-- Top: Full-Bleed Artwork -->
                            <div class="home-rec-art relative w-full aspect-square bg-[#222428] overflow-hidden cursor-pointer" onclick="openMusicModal({{ $song->id }})">
                                <img src="{{ asset($song->image ?? 'image/queen1.jpg') }}" alt="{{ $song->title }}" draggable="false" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                                <!-- Desktop Hover Overlay Play, 3D, Live Lyrics & Video MV Buttons -->
                                <div class="hidden md:flex absolute inset-0 bg-black/65 opacity-0 group-hover:opacity-100 transition-opacity items-center justify-center gap-1.5 px-1">
                                    <button onclick="event.stopPropagation(); playSong({{ $song->id }}, '{{ addslashes($song->title) }}', '{{ addslashes($song->artist) }}', '{{ asset($song->image ?? 'image/queen1.jpg') }}', '{{ $song->audio_url }}', '{{ $song->video_id }}')" class="w-9 h-9 p-0 leading-none bg-[#00b24b] hover:bg-[#00c853] text-white rounded-full flex items-center justify-center font-bold transition-transform hover:scale-110 flex-shrink-0" title="Putar Musik">
                                        <svg class="w-4 h-4 fill-current block m-auto" viewBox="0 0 24 24"><path d="M7.5 5.5v13l10-6.5z"/></svg>
                                    </button>
                                    <button onclick="event.stopPropagation(); openVinylWithSong('{{ addslashes($song->title) }}', '{{ addslashes($song->artist) }}', '{{ asset($song->image ?? 'image/queen1.jpg') }}', {{ $song->id }}, '{{ $song->audio_url }}', '{{ $song->video_id }}')" class="w-8 h-8 bg-[#2e3035] hover:bg-[#383b42] text-[#f0f2f5] border border-[#2d2f33] rounded-full flex items-center justify-center transition-transform hover:scale-110 flex-shrink-0" title="Putar di Piringan 3D">
                                        <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M16 3.937A9 9 0 1 0 21 12"/><path d="M11 12a1 1 0 1 0 2 0a1 1 0 1 0-2 0m8-8a1 1 0 1 0 2 0a1 1 0 1 0-2 0"/><path d="m20 4l-3.5 10l-2.5 2"/></g></svg>
                                    </button>
                                    <button onclick="event.stopPropagation(); openLyricsWithSong('{{ addslashes($song->title) }}', '{{ addslashes($song->artist) }}', '{{ asset($song->image ?? 'image/queen1.jpg') }}', {{ $song->id }}, '{{ $song->audio_url }}', '{{ $song->video_id }}')" class="w-8 h-8 bg-[#2e3035] hover:bg-[#383b42] text-[#f0f2f5] border border-[#2d2f33] rounded-full flex items-center justify-center transition-transform hover:scale-110 flex-shrink-0" title="Putar dengan Lirik">
                                        <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M470.8 365.6c-.9-53.7-1.6-107.4-2.4-161.1c-.9-63.6-1.7-127.3-2.6-190.9c-.1-9.9-6.6-15.2-15.9-13.1c-25.8 5.9-51.7 11.7-77.5 17.5C306.7 32.7 241 47.5 175.3 62.2c-9.1 2-12.2 6.1-12.1 15.5c.2 7.5.3 14.9.4 22.4c1.3 90.7 2.5 181.4 3.7 272.1v9.8c-2.5-1.9-4.4-3.5-6.4-5c-17-12.6-36.1-17.4-56.9-14c-51.5 8.5-78.6 64.8-53.4 110.5c15.3 27.7 48.4 43.4 78.8 37.3c38-7.6 62.5-38.6 61.7-77.8c-.4-20.2-.8-40.4-1.1-60.7l-3-224.1c-.1-4.6 0-9.2 0-14c85.6-19.2 171.1-38.4 256.8-57.6c1.1 81.6 2.2 162.6 3.3 244.4c-1.7-1.3-2.6-2.1-3.6-2.9c-17.3-13.9-37.1-19.3-58.9-16c-54.2 8.2-83.1 71.4-49.5 117.3c17.9 24.4 42.6 35.1 72.6 30.4c30.3-4.8 50.1-23 59.9-52c3.6-10.6 3.4-21.4 3.2-32.2M115.6 489.4c-28.6.1-51.7-23.7-51.6-52.8s23.6-52.6 53-52.2c27.9.4 51.4 22.4 51.2 53.2c-.2 29.6-23.7 51.8-52.6 51.8m327.7-438c0 .9-2.1 2.3-3.4 2.6c-12.5 3-25 5.8-37.5 8.6c-20 4.5-40.1 8.9-60.1 13.4c-41.4 9.3-82.8 18.5-124.3 27.8c-9.6 2.2-19.3 4.3-28.9 6.5c-.6.1-1.2.1-3 .3c0-8.8-.1-17.4.2-25.9c0-.9 2.2-2.2 3.5-2.5c14.7-3.4 29.5-6.7 44.3-10c19.8-4.4 39.5-8.8 59.3-13.3l113.7-25.5c10.6-2.4 21.2-4.9 31.9-7.3c1.1-.2 2.2-.2 4.4-.4c.1 8.9.2 17.3-.1 25.7m-47.4 377c-28.1 0-52-24.1-52-52.4c0-28.6 23.8-52.7 52.1-52.7c28.9 0 52.3 23.7 52.3 53.1c-.2 28.3-24 52-52.4 52"/><path fill="currentColor" d="M64 436.6c.1-29.1 23.6-52.6 53-52.2c27.9.4 51.4 22.4 51.2 53.2c-.2 29.6-23.7 51.8-52.6 51.8c-28.6.1-51.7-23.7-51.6-52.8m384.2-60.2c0-29.4-23.3-53.1-52.3-53.1c-28.3 0-52.1 24.1-52.1 52.7c0 28.2 24 52.4 52 52.4c28.5 0 52.3-23.7 52.4-52m-259-266c9.6-2.2 19.3-4.3 28.9-6.5c41.4-9.3 82.8-18.6 124.3-27.8c20-4.5 40.1-8.9 60.1-13.4c12.5-2.8 25-5.6 37.5-8.6c1.3-.3 3.4-1.7 3.4-2.6c.3-8.4.2-16.9.2-25.8c-2.2.2-3.3.1-4.4.4c-10.6 2.4-21.2 4.9-31.9 7.3L293.6 58.9c-19.8 4.4-39.5 8.8-59.3 13.3c-14.8 3.3-29.5 6.6-44.3 10c-1.4.3-3.5 1.6-3.5 2.5c-.3 8.6-.2 17.1-.2 25.9c1.7-.1 2.3-.1 2.9-.2" opacity=".7"/></svg>
                                    </button>
                                    <button onclick="event.stopPropagation(); openVideoModal({{ $song->id }}, '{{ addslashes($song->title) }}', '{{ addslashes($song->artist) }}', '{{ $song->video_id }}', '{{ asset($song->image ?? 'image/queen1.jpg') }}')" class="w-8 h-8 bg-[#2e3035] hover:bg-red-600 text-red-400 hover:text-white border border-[#2d2f33] rounded-full flex items-center justify-center transition-transform hover:scale-110 flex-shrink-0" title="Tonton Video MV">
                                        <svg class="w-3.5 h-3.5 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><title>youtube</title><path fill="currentColor" d="m10 15l5.19-3L10 9zm11.56-7.83c.13.47.22 1.1.28 1.9c.07.8.1 1.49.1 2.09L22 12c0 2.19-.16 3.8-.44 4.83c-.25.9-.83 1.48-1.73 1.73c-.47.13-1.33.22-2.65.28c-1.3.07-2.49.1-3.59.1L12 19c-4.19 0-6.8-.16-7.83-.44c-.9-.25-1.48-.83-1.73-1.73c-.13-.47-.22-1.1-.28-1.9c-.07-.8-.1-1.49-.1-2.09L2 12c0-2.19.16-3.8.44-4.83c.25-.9.83-1.48 1.73-1.73c.47-.13 1.33-.22 2.65-.28c1.3-.07 2.49-.1 3.59-.1L12 5c4.19 0 6.8.16 7.83.44c.9.25 1.48.83 1.73 1.73"/></svg>
                                    </button>
                                </div>
                                <!-- Mobile Touch Floating Play Pill -->
                                <button type="button" onclick="event.stopPropagation(); playSong({{ $song->id }}, '{{ addslashes($song->title) }}', '{{ addslashes($song->artist) }}', '{{ asset($song->image ?? 'image/queen1.jpg') }}', '{{ $song->audio_url }}', '{{ $song->video_id }}')" class="md:hidden absolute bottom-2 right-2 w-8 h-8 rounded-full bg-[#00b24b] active:scale-90 text-white shadow-lg flex items-center justify-center z-10" title="Putar Musik">
                                    <svg class="w-4 h-4 fill-current block m-auto" viewBox="0 0 24 24"><path d="M7.5 5.5v13l10-6.5z"/></svg>
                                </button>
                                <span class="hidden sm:flex absolute top-2.5 right-2.5 bg-[#141415]/90 px-2 py-0.5 rounded-[4px] text-[12px] font-semibold text-yellow-400 items-center gap-0.5 border border-[#2d2f33]">
                                    ★ {{ $song->rating }}
                                </span>
                            </div>

                            <!-- Bottom Metadata Interior -->
                            <div class="home-rec-meta p-2.5 sm:p-3 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="font-semibold text-[#f0f2f5] text-[13px] sm:text-[15px] leading-[1.3] truncate cursor-pointer hover:text-[#00b24b] transition-colors" onclick="openMusicModal({{ $song->id }})">{{ $song->title }}</h3>
                                    <p class="text-[11px] sm:text-[12px] font-semibold text-[#9aa1b1] leading-[1.3] truncate mt-0.5 sm:mt-1">{{ $song->artist }} <span class="hidden sm:inline">• {{ $song->genre }}</span></p>
                                </div>
                                <div class="card-web-footer mt-2 pt-2 border-t border-[#2d2f33] flex items-center justify-between gap-1.5 sm:gap-2 text-[11px] sm:text-[12px] font-semibold text-[#9aa1b1]">
                                    <span>{{ $song->year }}</span>
                                    <div class="flex items-center gap-1.5 sm:gap-2">
                                        <button type="button" onclick="event.stopPropagation(); openShareModal('song', {{ $song->id }})" class="text-[#9aa1b1] hover:text-[#00b24b] transition-colors p-0.5" title="Bagikan Lagu Ini">
                                            <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/></svg>
                                        </button>
                                        <button onclick="openMusicModal({{ $song->id }})" class="text-[#0075ff] hover:underline font-semibold">Detail & Analisis →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Scrollbar Horizontal Penuh Gaya YouTube Music dengan Warna Hijau Action (Desktop sm:flex) -->
                <div class="hidden sm:flex mt-2.5 items-center gap-2 w-full select-none">
                    <button type="button" onclick="slideRecommended(-1)" class="text-[#00b24b] hover:text-[#00c853] transition-colors p-0.5 flex-shrink-0" title="Geser Kiri">
                        <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 10 10"><polygon points="8,1 2,5 8,9"/></svg>
                    </button>
                    <div id="recommendedScrollbarTrack" class="relative flex-1 h-2 bg-[#2e3035] border border-[#2d2f33] rounded-full overflow-hidden cursor-pointer transition-colors" title="Tarik atau klik untuk menggeser">
                        <div id="recommendedScrollbarThumb" class="absolute top-0 bottom-0 left-0 rounded-full bg-[#00b24b] hover:bg-[#00c853] transition-colors" style="width: 60%; transform: translateX(0%);"></div>
                    </div>
                    <button type="button" onclick="slideRecommended(1)" class="text-[#00b24b] hover:text-[#00c853] transition-colors p-0.5 flex-shrink-0" title="Geser Kanan">
                        <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 10 10"><polygon points="2,1 8,5 2,9"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Trending Minggu Ini (Gaya Tangga Lagu / Top 10 Weekly Chart #01 - #10) -->
        <div class="mb-4 sm:mb-14">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-3 sm:mb-6">
                <div>
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h2 class="text-[20px] sm:text-3xl font-extrabold text-[#f0f2f5] tracking-tight">Trending Minggu Ini</h2>
                        <span class="hidden sm:inline-flex text-xs bg-[#0075ff] text-white font-bold px-2.5 py-0.5 rounded-full">Top 10 Chart</span>
                    </div>
                    <p class="hidden sm:block text-sm text-slate-400 mt-1">Tangga lagu paling sering dieksplorasi penikmat musik minggu ini.</p>
                </div>
                <span class="text-xs text-slate-500 font-mono hidden sm:inline">Peringkat 01 – 10</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 lg:grid-rows-5 lg:grid-flow-col gap-0 sm:gap-3.5" id="trendingGrid">
                @foreach($trending as $index => $song)
                    @php
                        $rank = $index + 1;
                        $rankFormatted = str_pad($rank, 2, '0', STR_PAD_LEFT);
                        if ($rank === 1) {
                            $rankStyle = 'text-yellow-400';
                        } elseif ($rank === 2) {
                            $rankStyle = 'text-slate-200';
                        } elseif ($rank === 3) {
                            $rankStyle = 'text-amber-500';
                        } else {
                            $rankStyle = 'text-[#9aa1b1]';
                        }
                    @endphp
                    <div class="trending-chart-row bg-[#2e3035] hover:bg-[#34373d] rounded-[16px] p-3 border border-[#2d2f33] transition-colors duration-200 group flex items-center justify-between gap-3">
                        <!-- Left: Rank Badge + Cover + Song Metadata -->
                        <div class="flex items-center gap-3 min-w-0 flex-1 cursor-pointer sm:cursor-default" onclick="if (window.innerWidth < 768) openMusicModal({{ $song->id }})">
                            <!-- Rank Number -->
                            <span class="w-6 sm:w-7 text-center {{ $rankStyle }} font-extrabold text-[15px] sm:text-[16px] leading-none flex-shrink-0">{{ $rankFormatted }}</span>

                            <!-- Album Cover with Play Overlay -->
                            <div class="relative w-12 h-12 sm:w-14 sm:h-14 rounded-[10px] overflow-hidden bg-[#222428] flex-shrink-0 cursor-pointer border border-[#2d2f33]" onclick="event.stopPropagation(); openMusicModal({{ $song->id }})">
                                <img src="{{ asset($song->image ?? 'image/queen1.jpg') }}" alt="{{ $song->title }}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                <button onclick="event.stopPropagation(); playSong({{ $song->id }}, '{{ addslashes($song->title) }}', '{{ addslashes($song->artist) }}', '{{ asset($song->image ?? 'image/queen1.jpg') }}', '{{ $song->audio_url }}', '{{ $song->video_id }}')" class="hidden md:flex absolute inset-0 bg-black/65 opacity-0 group-hover:opacity-100 transition-opacity items-center justify-center text-[#00b24b]" title="Putar Lagu">
                                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M7.5 5.5v13l10-6.5z"/></svg>
                                </button>
                            </div>

                            <!-- Title, Artist & Badges -->
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <h4 class="font-semibold text-[14px] sm:text-[15px] leading-[1.3] text-[#f0f2f5] truncate cursor-pointer hover:text-[#00b24b] transition-colors" onclick="event.stopPropagation(); openMusicModal({{ $song->id }})">
                                        {{ $song->title }}
                                    </h4>
                                    <span class="hidden sm:inline-flex px-1.5 py-0.5 rounded-[4px] bg-[#141415] border border-[#2d2f33] text-[11px] font-semibold text-yellow-400 flex-shrink-0">
                                        ★ {{ $song->rating }}
                                    </span>
                                </div>
                                <p class="text-[12px] font-semibold text-[#9aa1b1] truncate mt-0.5">
                                    <span class="text-[#f0f2f5]">{{ $song->artist }}</span> <span class="sm:hidden">• <span class="text-yellow-400">★ {{ $song->rating }}</span></span><span class="hidden sm:inline">• {{ $song->genre }} • {{ $song->year }}</span>
                                </p>
                                <div class="hidden sm:flex items-center gap-2 mt-1 text-[12px] font-semibold text-[#9aa1b1]">
                                    <span class="font-mono">{{ $song->duration ?? '3:30' }}</span>
                                    <span>•</span>
                                    <button onclick="openMusicModal({{ $song->id }})" class="text-[#0075ff] hover:underline font-semibold">Detail & Analisis →</button>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Quick Multimedia Mode Buttons (Mobile: Play + More ⋯; Desktop: Full Play | 3D | Lirik | MV | Share) -->
                        <div class="flex items-center gap-1 flex-shrink-0">
                            <button onclick="playSong({{ $song->id }}, '{{ addslashes($song->title) }}', '{{ addslashes($song->artist) }}', '{{ asset($song->image ?? 'image/queen1.jpg') }}', '{{ $song->audio_url }}', '{{ $song->video_id }}')" class="w-9 h-9 sm:w-8 sm:h-8 rounded-full sm:rounded-[10px] bg-[#00b24b] hover:bg-[#00c853] text-white flex items-center justify-center transition-transform hover:scale-105" title="Putar Musik">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M7.5 5.5v13l10-6.5z"/></svg>
                            </button>
                            <button type="button" onclick="openMusicModal({{ $song->id }})" class="sm:hidden w-8 h-9 rounded-full text-[#9aa1b1] hover:text-[#f0f2f5] flex items-center justify-center" title="Detail & Aksi Lagu">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.8"/><circle cx="12" cy="12" r="1.8"/><circle cx="12" cy="19" r="1.8"/></svg>
                            </button>
                            <div class="hidden sm:flex items-center gap-1.5">
                                <button onclick="openVinylWithSong('{{ addslashes($song->title) }}', '{{ addslashes($song->artist) }}', '{{ asset($song->image ?? 'image/queen1.jpg') }}', {{ $song->id }}, '{{ $song->audio_url }}', '{{ $song->video_id }}')" class="w-8 h-8 rounded-[10px] bg-[#141415] hover:bg-[#383b42] text-[#f0f2f5] border border-[#2d2f33] flex items-center justify-center transition-transform hover:scale-105" title="Putar di Piringan 3D">
                                    <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M16 3.937A9 9 0 1 0 21 12"/><path d="M11 12a1 1 0 1 0 2 0a1 1 0 1 0-2 0m8-8a1 1 0 1 0 2 0a1 1 0 1 0-2 0"/><path d="m20 4l-3.5 10l-2.5 2"/></g></svg>
                                </button>
                                <button onclick="openLyricsWithSong('{{ addslashes($song->title) }}', '{{ addslashes($song->artist) }}', '{{ asset($song->image ?? 'image/queen1.jpg') }}', {{ $song->id }}, '{{ $song->audio_url }}', '{{ $song->video_id }}')" class="w-8 h-8 rounded-[10px] bg-[#141415] hover:bg-[#383b42] text-[#f0f2f5] border border-[#2d2f33] flex items-center justify-center transition-transform hover:scale-105" title="Putar dengan Lirik">
                                    <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M470.8 365.6c-.9-53.7-1.6-107.4-2.4-161.1c-.9-63.6-1.7-127.3-2.6-190.9c-.1-9.9-6.6-15.2-15.9-13.1c-25.8 5.9-51.7 11.7-77.5 17.5C306.7 32.7 241 47.5 175.3 62.2c-9.1 2-12.2 6.1-12.1 15.5c.2 7.5.3 14.9.4 22.4c1.3 90.7 2.5 181.4 3.7 272.1v9.8c-2.5-1.9-4.4-3.5-6.4-5c-17-12.6-36.1-17.4-56.9-14c-51.5 8.5-78.6 64.8-53.4 110.5c15.3 27.7 48.4 43.4 78.8 37.3c38-7.6 62.5-38.6 61.7-77.8c-.4-20.2-.8-40.4-1.1-60.7l-3-224.1c-.1-4.6 0-9.2 0-14c85.6-19.2 171.1-38.4 256.8-57.6c1.1 81.6 2.2 162.6 3.3 244.4c-1.7-1.3-2.6-2.1-3.6-2.9c-17.3-13.9-37.1-19.3-58.9-16c-54.2 8.2-83.1 71.4-49.5 117.3c17.9 24.4 42.6 35.1 72.6 30.4c30.3-4.8 50.1-23 59.9-52c3.6-10.6 3.4-21.4 3.2-32.2M115.6 489.4c-28.6.1-51.7-23.7-51.6-52.8s23.6-52.6 53-52.2c27.9.4 51.4 22.4 51.2 53.2c-.2 29.6-23.7 51.8-52.6 51.8m327.7-438c0 .9-2.1 2.3-3.4 2.6c-12.5 3-25 5.8-37.5 8.6c-20 4.5-40.1 8.9-60.1 13.4c-41.4 9.3-82.8 18.5-124.3 27.8c-9.6 2.2-19.3 4.3-28.9 6.5c-.6.1-1.2.1-3 .3c0-8.8-.1-17.4.2-25.9c0-.9 2.2-2.2 3.5-2.5c14.7-3.4 29.5-6.7 44.3-10c19.8-4.4 39.5-8.8 59.3-13.3l113.7-25.5c10.6-2.4 21.2-4.9 31.9-7.3c1.1-.2 2.2-.2 4.4-.4c.1 8.9.2 17.3-.1 25.7m-47.4 377c-28.1 0-52-24.1-52-52.4c0-28.6 23.8-52.7 52.1-52.7c28.9 0 52.3 23.7 52.3 53.1c-.2 28.3-24 52-52.4 52"/><path fill="currentColor" d="M64 436.6c.1-29.1 23.6-52.6 53-52.2c27.9.4 51.4 22.4 51.2 53.2c-.2 29.6-23.7 51.8-52.6 51.8c-28.6.1-51.7-23.7-51.6-52.8m384.2-60.2c0-29.4-23.3-53.1-52.3-53.1c-28.3 0-52.1 24.1-52.1 52.7c0 28.2 24 52.4 52 52.4c28.5 0 52.3-23.7 52.4-52m-259-266c9.6-2.2 19.3-4.3 28.9-6.5c41.4-9.3 82.8-18.6 124.3-27.8c20-4.5 40.1-8.9 60.1-13.4c12.5-2.8 25-5.6 37.5-8.6c1.3-.3 3.4-1.7 3.4-2.6c.3-8.4.2-16.9.2-25.8c-2.2.2-3.3.1-4.4.4c-10.6 2.4-21.2 4.9-31.9 7.3L293.6 58.9c-19.8 4.4-39.5 8.8-59.3 13.3c-14.8 3.3-29.5 6.6-44.3 10c-1.4.3-3.5 1.6-3.5 2.5c-.3 8.6-.2 17.1-.2 25.9c1.7-.1 2.3-.1 2.9-.2" opacity=".7"/></svg>
                                </button>
                                <button onclick="openVideoModal({{ $song->id }}, '{{ addslashes($song->title) }}', '{{ addslashes($song->artist) }}', '{{ $song->video_id }}', '{{ asset($song->image ?? 'image/queen1.jpg') }}')" class="w-8 h-8 rounded-[10px] bg-[#141415] hover:bg-red-600 text-red-400 hover:text-white border border-[#2d2f33] flex items-center justify-center transition-transform hover:scale-105" title="Tonton Video MV">
                                    <svg class="w-3.5 h-3.5 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill="currentColor" d="m10 15l5.19-3L10 9zm11.56-7.83c.13.47.22 1.1.28 1.9c.07.8.1 1.49.1 2.09L22 12c0 2.19-.16 3.8-.44 4.83c-.25.9-.83 1.48-1.73 1.73c-.47.13-1.33.22-2.65.28c-1.3.07-2.49.1-3.59.1L12 19c-4.19 0-6.8-.16-7.83-.44c-.9-.25-1.48-.83-1.73-1.73c-.13-.47-.22-1.1-.28-1.9c-.07-.8-.1-1.49-.1-2.09L2 12c0-2.19.16-3.8.44-4.83c.25-.9.83-1.48 1.73-1.73c.47-.13 1.33-.22 2.65-.28c1.3-.07 2.49-.1 3.59-.1L12 5c4.19 0 6.8.16 7.83.44c.9.25 1.48.83 1.73 1.73"/></svg>
                                </button>
                                <button type="button" onclick="openShareModal('song', {{ $song->id }})" class="w-8 h-8 rounded-[10px] bg-[#141415] hover:bg-[#383b42] text-[#00b24b] hover:text-white border border-[#2d2f33] flex items-center justify-center transition-transform hover:scale-105" title="Bagikan Lagu Ini">
                                    <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Footer Navigations (Desktop Only - di mobile sudah digantikan Bottom Navigation native app) -->
        <footer id="desktopFooter" class="hidden md:block mt-16 pt-10 pb-6 border-t border-[#2d2f33] text-sm text-[#9aa1b1]">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">
                <!-- Kolom 1: Brand & Deskripsi -->
                <div class="space-y-3">
                    <a href="javascript:void(0)" onclick="showSection('home', document.querySelectorAll('.nav-btn')[0]); window.scrollTo({ top: 0, behavior: 'smooth' });" class="inline-flex items-center space-x-2">
                        <svg class="h-7 w-7 text-[#00b24b]" viewBox="0 0 24 24" fill="currentColor">
                            <rect x="3" y="8" width="4" height="8" rx="1" class="opacity-70"></rect>
                            <rect x="9" y="4" width="6" height="16" rx="2"></rect>
                            <rect x="17" y="8" width="4" height="8" rx="1" class="opacity-70"></rect>
                        </svg>
                        <span class="text-xl font-extrabold tracking-wide text-[#f0f2f5]">Minima</span>
                    </a>
                    <p class="text-xs text-[#9aa1b1] leading-relaxed">
                        Platform jelajah musik interaktif berbasis Web dengan integrasi 5 elemen multimedia: Teks Analisis & Lirik, Gambar, Audio Digital Full, Video MV, dan Objek 3D Piringan Hitam.
                    </p>
                    <!-- Quick Share Website Links -->
                    <div class="pt-1">
                        <p class="text-[11px] font-extrabold text-[#f0f2f5] uppercase tracking-wider mb-2">Bagikan Website</p>
                        <div class="flex flex-wrap items-center gap-1.5">
                            <button type="button" onclick="quickShareWebsite('whatsapp')" class="w-8 h-8 rounded-[8px] bg-[#2e3035] hover:bg-[#16291e] border border-[#2d2f33] hover:border-[#25D366]/60 text-[#25D366] flex items-center justify-center transition-colors" title="Bagikan ke WhatsApp">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21c5.46 0 9.91-4.45 9.91-9.91c0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m5.79 14.12c-.24.68-1.41 1.3-1.95 1.38c-.5.08-1.14.11-1.84-.12c-.43-.14-.98-.32-1.69-.63c-2.97-1.28-4.91-4.27-5.06-4.47c-.15-.2-1.21-1.61-1.21-3.07s.77-2.18 1.04-2.48c.27-.3.59-.37.79-.37h.57c.18 0 .43-.07.67.51c.24.6.83 2.04.9 2.19c.07.15.12.32.02.52c-.1.2-.15.32-.3.5c-.15.17-.31.39-.44.52c-.15.15-.3.31-.13.61c.17.3.77 1.27 1.65 2.05c1.14 1.01 2.09 1.33 2.39 1.48c.3.15.47.12.64-.08c.18-.2.74-.86.94-1.16c.2-.3.4-.25.67-.15c.27.1 1.73.82 2.03.97c.3.15.5.22.57.34c.07.13.07.72-.17 1.4"/></svg>
                            </button>
                            <button type="button" onclick="quickShareWebsite('facebook')" class="w-8 h-8 rounded-[8px] bg-[#2e3035] hover:bg-[#162033] border border-[#2d2f33] hover:border-[#1877F2]/60 text-[#1877F2] flex items-center justify-center transition-colors" title="Bagikan ke Facebook">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
                            </button>
                            <button type="button" onclick="quickShareWebsite('instagram')" class="w-8 h-8 rounded-[8px] bg-[#2e3035] hover:bg-[#2a1724] border border-[#2d2f33] hover:border-[#E4405F]/60 text-[#E4405F] flex items-center justify-center transition-colors" title="Bagikan ke Instagram (Salin & Buka IG)">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8A1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5a5 5 0 0 1-5 5a5 5 0 0 1-5-5a5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3a3 3 0 0 0 3 3a3 3 0 0 0 3-3a3 3 0 0 0-3-3z"/></svg>
                            </button>
                            <button type="button" onclick="quickShareWebsite('x')" class="w-8 h-8 rounded-[8px] bg-[#2e3035] hover:bg-[#383b42] border border-[#2d2f33] text-[#f0f2f5] flex items-center justify-center transition-colors" title="Bagikan ke X (Twitter)">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26l8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </button>
                            <button type="button" onclick="quickShareWebsite('copy')" class="px-2.5 h-8 rounded-[8px] bg-[#2e3035] hover:bg-[#383b42] border border-[#2d2f33] text-[#f0f2f5] text-[11px] font-semibold inline-flex items-center gap-1 transition-colors" title="Salin Tautan Website">
                                <svg class="w-3.5 h-3.5 text-[#00b24b]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
                                <span>Copy Link</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Kolom 2: Navigasi Utama (Desktop Only - di mobile sudah ada Bottom Tab Bar) -->
                <div class="hidden md:block">
                    <h4 class="text-xs font-extrabold text-[#f0f2f5] uppercase tracking-wider mb-3.5">Navigasi Halaman</h4>
                    <ul class="space-y-2 text-xs">
                        <li>
                            <button type="button" onclick="showSection('home', document.querySelectorAll('.nav-btn')[0]); window.scrollTo({ top: 0, behavior: 'smooth' });" class="text-[#9aa1b1] hover:text-[#f0f2f5] transition-colors">Beranda Utama</button>
                        </li>
                        <li>
                            <button type="button" onclick="showSection('discover', document.querySelectorAll('.nav-btn')[1]); window.scrollTo({ top: 0, behavior: 'smooth' });" class="text-[#9aa1b1] hover:text-[#f0f2f5] transition-colors">Telusuri Katalog (200 Lagu)</button>
                        </li>
                        <li>
                            <button type="button" onclick="showSection('playlists', document.querySelectorAll('.nav-btn')[2]); window.scrollTo({ top: 0, behavior: 'smooth' });" class="text-[#9aa1b1] hover:text-[#f0f2f5] transition-colors">Koleksi Playlist</button>
                        </li>
                        <li>
                            <button type="button" onclick="showSection('about', document.getElementById('btn-about')); window.scrollTo({ top: 0, behavior: 'smooth' });" class="text-[#9aa1b1] hover:text-[#f0f2f5] transition-colors">Tentang Kami (Kelompok 2)</button>
                        </li>
                    </ul>
                </div>

                <!-- Kolom 3: Jelajah Genre Cepat -->
                <div>
                    <h4 class="text-xs font-extrabold text-[#f0f2f5] uppercase tracking-wider mb-3.5">Jelajah Genre Musik</h4>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($genres as $genre)
                            <button type="button" onclick="showSection('discover', document.querySelectorAll('.nav-btn')[1]); setGenreFilter('{{ $genre }}', null); window.scrollTo({ top: 0, behavior: 'smooth' });" class="px-2.5 py-1 rounded-[8px] bg-[#2e3035] hover:bg-[#0075ff] text-[#f0f2f5] hover:text-white border border-[#2d2f33] hover:border-[#0075ff] text-xs font-semibold transition-colors">
                                {{ $genre }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Kolom 4: Fitur Multimedia Interaktif (Pajangan / Non-Interaktif) -->
                <div>
                    <h4 class="text-xs font-extrabold text-[#f0f2f5] uppercase tracking-wider mb-3.5">Fitur Multimedia</h4>
                    <ul class="space-y-2 text-xs">
                        <li>
                            <span class="text-[#9aa1b1] hover:text-[#f0f2f5] transition-colors inline-flex items-center gap-2 cursor-default select-none">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#00b24b]"></span>
                                <span>3D Vinyl &amp; 3D Audio Visualizer (Three.js)</span>
                            </span>
                        </li>
                        <li>
                            <span class="text-[#9aa1b1] hover:text-[#f0f2f5] transition-colors inline-flex items-center gap-2 cursor-default select-none">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#0075ff]"></span>
                                <span>Live Synced Lyrics Interaktif</span>
                            </span>
                        </li>
                        <li>
                            <span class="text-[#9aa1b1] hover:text-[#f0f2f5] transition-colors inline-flex items-center gap-2 cursor-default select-none">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#00b24b]"></span>
                                <span>Video MV & Audiovisualizer HD</span>
                            </span>
                        </li>
                        <li>
                            <span class="text-[#9aa1b1] hover:text-[#f0f2f5] transition-colors inline-flex items-center gap-2 cursor-default select-none">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#0075ff]"></span>
                                <span>Akun & Playlist Pribadi</span>
                            </span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Copyright Bar -->
            <div class="pt-6 border-t border-[#2d2f33] flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#53575f]">
                <p>© 2026 <strong class="text-[#9aa1b1]">Minima Interactive Audio</strong> • Proyek Sistem Multimedia Kelompok 2 (Kelas 17.5A.27 - UBSI)</p>
                <div class="flex items-center gap-4">
                    <button type="button" onclick="showSection('about', document.getElementById('btn-about')); window.scrollTo({ top: 0, behavior: 'smooth' });" class="text-[#9aa1b1] hover:text-[#f0f2f5] transition-colors">Profil Tim</button>
                    <span>•</span>
                    <button type="button" onclick="showSection('discover', document.querySelectorAll('.nav-btn')[1]); window.scrollTo({ top: 0, behavior: 'smooth' });" class="text-[#9aa1b1] hover:text-[#f0f2f5] transition-colors">Katalog Musik</button>
                    <span>•</span>
                    <button type="button" onclick="window.scrollTo({ top: 0, behavior: 'smooth' });" class="text-[#0075ff] hover:underline font-semibold">Kembali ke Atas ↑</button>
                </div>
            </div>
        </footer>
    </section>

    <!-- ==================== 2. TELUSURI SECTION ==================== -->
    <section id="discover" class="section hidden transition-opacity duration-300">
        <!-- Detail Artis jika sedang dipilih -->
        <div id="artistInfoContainer" class="hidden mb-8">
            <button onclick="handleBackToArtists()" class="text-[#9aa1b1] hover:text-[#f0f2f5] mb-4 inline-flex items-center text-sm font-semibold transition-colors">
                <svg class="h-4 w-4 mr-1.5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali ke Daftar Artis
            </button>
            <div class="bg-[#2e3035] rounded-[16px] p-6 sm:p-8 border border-[#2d2f33] flex flex-col md:flex-row items-center gap-8">
                <img id="artistDisplayImg" src="" class="w-36 h-36 rounded-[16px] object-cover border border-[#2d2f33]">
                <div class="text-center md:text-left flex-1">
                    <h2 id="artistNameDisplay" class="text-3xl md:text-4xl font-extrabold text-[#f0f2f5] mb-2">Nama Artis</h2>
                    <p class="text-[#0075ff] font-semibold mb-3 text-sm">
                        <span id="artistListeners">0</span> pendengar bulanan
                    </p>
                    <p id="artistDescription" class="text-[#9aa1b1] text-sm leading-relaxed max-w-3xl">Deskripsi...</p>
                </div>
            </div>
        </div>

        <!-- Mobile Native Inline Search Pill -->
        <button type="button" onclick="openMobileSearch()" class="md:hidden w-full mb-4 flex items-center gap-3 px-4 py-3 rounded-full bg-[#2e3035] border border-[#2d2f33] text-left text-[13px] font-semibold text-[#9aa1b1] active:scale-[0.99] transition-transform">
            <svg class="w-4 h-4 text-[#00b24b] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <span class="truncate">Cari lagu, artis, atau genre...</span>
        </button>

        <div class="flex flex-row md:flex-row items-center justify-between gap-3 mb-4 sm:mb-8">
            <div class="min-w-0">
                <h2 id="discoverTitle" class="text-[20px] sm:text-3xl font-extrabold text-[#f0f2f5] tracking-tight truncate">Katalog Musik <span class="hidden sm:inline">&amp; Artis</span></h2>
                <p class="hidden sm:block text-sm text-[#9aa1b1] mt-1">Menampilkan seluruh koleksi musik (<span id="discoverTotalCount" class="text-[#00b24b] font-bold">200 Lagu</span>) lengkap dari berbagai genre dan era.</p>
            </div>

            <!-- Sort By -->
            <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
                <label class="hidden sm:inline text-xs font-semibold text-[#9aa1b1] uppercase tracking-wider">Urutkan:</label>
                <select id="discoverSortSelect" onchange="fetchMusics()" class="bg-[#2e3035] text-[#f0f2f5] text-[12px] sm:text-[14px] font-semibold border border-[#2d2f33] rounded-full sm:rounded-[8px] px-3 py-1.5 sm:py-2 focus:outline-none focus:border-[#0075ff] cursor-pointer">
                    <option value="rating">Rating Tertinggi</option>
                    <option value="az">Abjad (A - Z)</option>
                    <option value="za">Abjad (Z - A)</option>
                    <option value="year">Tahun Rilis Terbaru</option>
                </select>
            </div>
        </div>

        <!-- Filter Genre Buttons -->
        <div class="mb-3 sm:mb-7">
            <h3 class="hidden sm:block text-xs font-bold text-[#9aa1b1] uppercase tracking-wider mb-3">Pilih Genre</h3>
            <div class="flex flex-nowrap overflow-x-auto no-scrollbar pb-1 -mx-3.5 px-3.5 md:mx-0 md:px-0 md:flex-wrap md:overflow-visible gap-2 h-swipe-track scroll-px-3.5 select-none" id="genreFilterButtons">
                <button onclick="setGenreFilter('All', this)" class="genre-btn whitespace-nowrap flex-shrink-0 px-3.5 py-1.5 rounded-full text-[12px] sm:text-[13px] font-semibold transition-colors bg-[#00b24b] text-white border border-[#00b24b]">Semua</button>
                @foreach($genres as $genre)
                    <button onclick="setGenreFilter('{{ $genre }}', this)" class="genre-btn whitespace-nowrap flex-shrink-0 px-3.5 py-1.5 rounded-full text-[12px] sm:text-[13px] font-semibold transition-colors bg-[#2e3035] text-[#f0f2f5] hover:bg-[#383b42] border border-[#2d2f33]">{{ $genre }}</button>
                @endforeach
            </div>
        </div>

        <!-- Filter Decade Era -->
        <div class="mb-4 sm:mb-8">
            <h3 class="hidden sm:block text-xs font-bold text-[#9aa1b1] uppercase tracking-wider mb-3">Era / Dekade Rilis</h3>
            <div class="flex flex-nowrap overflow-x-auto no-scrollbar pb-1 -mx-3.5 px-3.5 md:mx-0 md:px-0 md:flex-wrap md:overflow-visible gap-1.5 sm:gap-2 h-swipe-track scroll-px-3.5 select-none" id="decadeButtons">
                <button onclick="setDecadeFilter('all', this)" class="decade-btn whitespace-nowrap flex-shrink-0 px-3 py-1.5 sm:py-2 rounded-full sm:rounded-[8px] text-[12px] sm:text-[13px] font-semibold transition-colors bg-[#0075ff] text-white border border-[#0075ff]">Semua Era</button>
                <button onclick="setDecadeFilter('1960', this)" class="decade-btn whitespace-nowrap flex-shrink-0 px-3 py-1.5 sm:py-2 rounded-full sm:rounded-[8px] text-[12px] sm:text-[13px] font-semibold transition-colors bg-[#2e3035] text-[#f0f2f5] hover:bg-[#383b42] border border-[#2d2f33]">1960s</button>
                <button onclick="setDecadeFilter('1970', this)" class="decade-btn whitespace-nowrap flex-shrink-0 px-3 py-1.5 sm:py-2 rounded-full sm:rounded-[8px] text-[12px] sm:text-[13px] font-semibold transition-colors bg-[#2e3035] text-[#f0f2f5] hover:bg-[#383b42] border border-[#2d2f33]">1970s</button>
                <button onclick="setDecadeFilter('1980', this)" class="decade-btn whitespace-nowrap flex-shrink-0 px-3 py-1.5 sm:py-2 rounded-full sm:rounded-[8px] text-[12px] sm:text-[13px] font-semibold transition-colors bg-[#2e3035] text-[#f0f2f5] hover:bg-[#383b42] border border-[#2d2f33]">1980s</button>
                <button onclick="setDecadeFilter('1990', this)" class="decade-btn whitespace-nowrap flex-shrink-0 px-3 py-1.5 sm:py-2 rounded-full sm:rounded-[8px] text-[12px] sm:text-[13px] font-semibold transition-colors bg-[#2e3035] text-[#f0f2f5] hover:bg-[#383b42] border border-[#2d2f33]">1990s</button>
                <button onclick="setDecadeFilter('2000', this)" class="decade-btn whitespace-nowrap flex-shrink-0 px-3 py-1.5 sm:py-2 rounded-full sm:rounded-[8px] text-[12px] sm:text-[13px] font-semibold transition-colors bg-[#2e3035] text-[#f0f2f5] hover:bg-[#383b42] border border-[#2d2f33]">2000s</button>
                <button onclick="setDecadeFilter('2010', this)" class="decade-btn whitespace-nowrap flex-shrink-0 px-3 py-1.5 sm:py-2 rounded-full sm:rounded-[8px] text-[12px] sm:text-[13px] font-semibold transition-colors bg-[#2e3035] text-[#f0f2f5] hover:bg-[#383b42] border border-[#2d2f33]">2010s</button>
                <button onclick="setDecadeFilter('2020', this)" class="decade-btn whitespace-nowrap flex-shrink-0 px-3 py-1.5 sm:py-2 rounded-full sm:rounded-[8px] text-[12px] sm:text-[13px] font-semibold transition-colors bg-[#2e3035] text-[#f0f2f5] hover:bg-[#383b42] border border-[#2d2f33]">2020s &amp; Baru</button>
            </div>
        </div>

        <!-- Dynamic Musics Grid Container (Mobile: crisp 1-col Spotify song list via style.css; Desktop: 3/4-col cards) -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-0 md:gap-5" id="discoverGrid">
            <!-- Diisi lewat JavaScript fetch API -->
        </div>

        <!-- Navigasi Halaman (Pagination) -->
        <div id="discoverPagination" class="mt-10 border-t border-[#2d2f33] pt-6">
            <!-- Diisi dinamis lewat JavaScript -->
        </div>
    </section>


    <!-- ==================== 3. PLAYLISTS SECTION ==================== -->
    <section id="playlists" class="section hidden transition-opacity duration-300">
        <div class="flex justify-between items-center gap-3 mb-4 sm:mb-8">
            <div>
                <h2 class="text-[20px] sm:text-3xl font-extrabold text-[#f0f2f5] tracking-tight">Koleksi Playlist</h2>
                <p class="hidden sm:block text-sm text-[#9aa1b1] mt-1">Atur daftar putar multimedia sesuai suasana hatimu.</p>
            </div>
            <button onclick="openCreatePlaylistModal()" class="px-3.5 py-2 bg-[#00b24b] hover:bg-[#00c853] text-white font-semibold rounded-full md:rounded-[10px] text-[12px] sm:text-[14px] leading-[1.4] transition-colors flex items-center gap-1.5 whitespace-nowrap">
                <span>+</span> <span class="sm:hidden">Buat Baru</span><span class="hidden sm:inline">Buat Playlist Baru</span>
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-1 md:gap-5" id="playlistsGrid">
            <!-- Diisi lewat JavaScript -->
        </div>
    </section>

    <!-- ==================== 4. PLAYLIST DETAIL VIEW ==================== -->
    <section id="playlist-view" class="section hidden transition-opacity duration-300">
        <button onclick="showSection('playlists', document.querySelector('.nav-btn:nth-child(3)'))" class="mb-4 sm:mb-6 flex items-center text-sm font-semibold text-[#9aa1b1] hover:text-[#f0f2f5] transition-colors">
            <svg class="h-4 w-4 mr-1.5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
            </svg>
            Kembali ke Playlist
        </button>

        <div class="flex flex-col md:flex-row items-center md:items-end gap-5 sm:gap-8 mb-6 sm:mb-8 bg-gradient-to-b from-[#00b24b]/15 to-transparent md:bg-none md:bg-[#2e3035] p-3 pt-4 md:p-8 rounded-[16px] border-0 md:border md:border-[#2d2f33]">
            <div class="relative group w-44 h-44 sm:w-48 sm:h-48 flex-shrink-0 shadow-2xl md:shadow-none rounded-[16px]">
                <div id="playlistViewImage" class="w-full h-full bg-[#141415] rounded-[16px] flex items-center justify-center overflow-hidden border border-[#2d2f33]">
                    <svg class="w-16 h-16 text-[#53575f]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/></svg>
                </div>
                <button type="button" onclick="triggerPlaylistImageUpload()" title="Ganti & Crop Gambar Sampul Playlist" class="absolute bottom-2.5 left-2.5 z-10 w-10 h-10 rounded-[10px] bg-[#141415]/90 hover:bg-[#00b24b] text-[#f0f2f5] hover:text-white border border-[#2d2f33] flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/>
                        <circle cx="12" cy="13" r="3"/>
                    </svg>
                </button>
                <input type="file" id="playlistImageInput" accept="image/*" class="hidden" onchange="handlePlaylistImageSelect(event)">
            </div>
            <div class="w-full text-center md:text-left">
                <span id="playlistViewOwnerBadge" class="text-[11px] font-semibold uppercase tracking-wider bg-[#0075ff] text-white px-2.5 py-0.5 rounded-full mb-2 inline-block">Playlist Komunitas</span>
                <h1 id="playlistViewTitle" class="text-2xl sm:text-3xl md:text-5xl font-extrabold text-[#f0f2f5] mb-1.5 sm:mb-3">Nama Playlist</h1>
                <p id="playlistViewDescription" class="text-[#9aa1b1] text-xs sm:text-sm mb-4">Deskripsi playlist...</p>
                <div class="flex items-center justify-center md:justify-start text-xs text-[#9aa1b1] gap-3">
                    <span class="bg-[#2e3035] md:bg-[#141415] px-3 py-1 rounded-full border border-[#2d2f33] font-semibold text-[#f0f2f5]"><span id="playlistViewCount">0</span> Lagu</span>
                    <button onclick="openEditPlaylistModal()" class="text-[#0075ff] hover:underline font-semibold">Edit Info</button>
                    <span class="text-[#53575f]">•</span>
                    <button id="deletePlaylistBtn" class="text-red-400 hover:underline font-semibold">Hapus</button>
                </div>
            </div>
        </div>

        <div class="bg-transparent md:bg-[#2e3035] rounded-[16px] p-0 md:p-6 border-0 md:border md:border-[#2d2f33]">
            <div class="flex items-center justify-between gap-3 mb-3 sm:mb-4">
                <h3 class="text-[16px] sm:text-[18px] font-extrabold text-[#f0f2f5]">Daftar Lagu</h3>
                <button type="button" onclick="focusPlaylistSongSearch()" class="px-3.5 py-1.5 sm:py-2 bg-[#00b24b] hover:bg-[#00c853] text-white font-semibold rounded-full md:rounded-[10px] text-[12px] sm:text-[13px] leading-[1.4] transition-colors inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                    <span>+ Tambah Lagu</span>
                </button>
            </div>
            <div id="playlistViewSongs" class="space-y-1 sm:space-y-2"></div>
        </div>

        <!-- Inline Song Picker: Cari & Tambahkan Lagu Langsung ke Playlist -->
        <div id="playlistAddSongsSection" class="mt-6 bg-transparent md:bg-[#2e3035] rounded-[16px] p-0 md:p-6 border-0 md:border md:border-[#2d2f33]">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3 sm:mb-4">
                <div>
                    <h3 class="text-[16px] sm:text-[18px] font-extrabold text-[#f0f2f5]">Cari &amp; Tambahkan Lagu</h3>
                    <p class="hidden sm:block text-[13px] text-[#9aa1b1] mt-0.5">Cari lagu berdasarkan judul atau nama artis, lalu klik <strong class="text-[#f0f2f5]">+ Tambah</strong> untuk memasukkannya ke playlist ini.</p>
                </div>
            </div>

            <div class="relative mb-3 sm:mb-4">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[#53575f] pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input
                    type="text"
                    id="playlistSongSearchInput"
                    oninput="searchSongsForPlaylist(this.value)"
                    placeholder="Ketik judul lagu, artis, atau album..."
                    autocomplete="off"
                    class="w-full pl-10 pr-10 py-2.5 bg-[#2e3035] md:bg-[#141415] text-[#f0f2f5] placeholder-[#53575f] text-[14px] font-semibold rounded-full md:rounded-[8px] border border-[#2d2f33] focus:outline-none focus:border-[#0075ff] transition-colors"
                />
                <button
                    type="button"
                    id="playlistSongSearchClear"
                    onclick="clearPlaylistSongSearch()"
                    title="Bersihkan pencarian"
                    class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-[#2e3035] hover:bg-[#383b42] text-[#9aa1b1] hover:text-white flex items-center justify-center text-xs transition-colors"
                >&times;</button>
            </div>

            <div id="playlistAddSongResults" class="space-y-1 sm:space-y-2 max-h-[380px] overflow-y-auto pr-1">
                <p class="text-[#9aa1b1] text-sm py-3">Memuat daftar katalog lagu...</p>
            </div>
        </div>
    </section>

    <!-- ==================== 5. ULASAN SAYA SECTION ==================== -->
    <section id="reviews" class="section hidden transition-opacity duration-300">
        <div class="mb-8">
            <h2 class="text-3xl font-extrabold text-[#f0f2f5] tracking-tight">Semua Ulasan & Rating</h2>
            <p class="text-sm text-[#9aa1b1] mt-1">Daftar ulasan yang Anda berikan terhadap lagu dan komposisi audio.</p>
        </div>
        <div class="space-y-4 max-w-4xl" id="myReviewsList">
            <!-- Diisi lewat JavaScript -->
        </div>
    </section>

    <!-- ==================== 6. TENTANG KAMI SECTION ==================== -->
    @php
        $aboutSongsCollection = isset($allMusics) ? $allMusics : collect();
        $aboutTotalSongs = $aboutSongsCollection->count() ?: 200;
        $aboutTotalArtists = isset($artistsCount) && $artistsCount > 0 ? $artistsCount : 40;
        $aboutTotalGenres = isset($genres) && $genres->count() > 0 ? $genres->count() : 8;
        $aboutYearMin = $aboutSongsCollection->min('year') ?: 1956;
        $aboutYearMax = $aboutSongsCollection->max('year') ?: 2025;
    @endphp
    <section id="about" class="section hidden transition-opacity duration-300 space-y-6 md:space-y-10">
        <!-- Hero Banner Studio + Statistik Katalog Real-Time -->
        <div class="relative overflow-hidden bg-transparent md:bg-[#2e3035] rounded-[20px] p-1 pt-2 md:p-10 border-0 md:border md:border-[#2d2f33]">
            <div class="hidden md:block pointer-events-none absolute -top-24 -left-24 w-72 h-72 rounded-full bg-[#00b24b]/10 blur-3xl"></div>
            <div class="hidden md:block pointer-events-none absolute -bottom-24 -right-24 w-72 h-72 rounded-full bg-[#0075ff]/10 blur-3xl"></div>

            <div class="relative z-10 text-center max-w-3xl mx-auto">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#2e3035] md:bg-[#141415] border border-[#2d2f33] text-[11px] font-bold uppercase tracking-wider text-[#f0f2f5] mb-3 md:mb-4">
                    <svg class="w-3.5 h-3.5 text-[#00b24b]" viewBox="0 0 24 24" fill="currentColor">
                        <rect x="3" y="8" width="4" height="8" rx="1" class="opacity-70"></rect>
                        <rect x="9" y="4" width="6" height="16" rx="2"></rect>
                        <rect x="17" y="8" width="4" height="8" rx="1" class="opacity-70"></rect>
                    </svg>
                    <span>Platform Musik Multimedia Interaktif</span>
                </div>

                <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-[#f0f2f5] mb-2 md:mb-3 tracking-tight">Tentang Minima</h2>
                <p class="text-[#9aa1b1] text-[13px] sm:text-base leading-relaxed">
                    Menyatukan audio digital latensi rendah, lirik tersinkronisasi, telaah makna lagu, video musik HD, serta panggung 3D Piringan Hitam &amp; 3D Audio Visualizer FFT dalam satu pengalaman ringkas.
                </p>
            </div>

            <!-- Live Stat Strip (Mobile: compact 4-col bar; Desktop: 4 rich cards) -->
            <div class="relative z-10 grid grid-cols-4 lg:grid-cols-4 gap-2 sm:gap-3.5 mt-5 md:mt-8">
                <div class="bg-[#2e3035] md:bg-[#141415]/90 rounded-[12px] md:rounded-[14px] p-2.5 sm:p-4 border border-[#2d2f33] text-center hover:border-[#00b24b]/60 transition-colors">
                    <div class="text-lg sm:text-3xl font-extrabold text-[#00b24b] tracking-tight">{{ $aboutTotalSongs }}</div>
                    <div class="text-[11px] sm:text-[12px] font-semibold text-[#f0f2f5] mt-0.5 sm:mt-1 truncate">Lagu</div>
                    <div class="hidden sm:block text-[11px] text-[#9aa1b1] mt-0.5">Era {{ $aboutYearMin }}–{{ $aboutYearMax }}</div>
                </div>
                <div class="bg-[#2e3035] md:bg-[#141415]/90 rounded-[12px] md:rounded-[14px] p-2.5 sm:p-4 border border-[#2d2f33] text-center hover:border-[#0075ff]/60 transition-colors">
                    <div class="text-lg sm:text-3xl font-extrabold text-[#0075ff] tracking-tight">{{ $aboutTotalArtists }}</div>
                    <div class="text-[11px] sm:text-[12px] font-semibold text-[#f0f2f5] mt-0.5 sm:mt-1 truncate">Musisi</div>
                    <div class="hidden sm:block text-[11px] text-[#9aa1b1] mt-0.5">Lengkap Profil &amp; Bio</div>
                </div>
                <div class="bg-[#2e3035] md:bg-[#141415]/90 rounded-[12px] md:rounded-[14px] p-2.5 sm:p-4 border border-[#2d2f33] text-center hover:border-[#00b24b]/60 transition-colors">
                    <div class="text-lg sm:text-3xl font-extrabold text-[#00b24b] tracking-tight">{{ $aboutTotalGenres }}</div>
                    <div class="text-[11px] sm:text-[12px] font-semibold text-[#f0f2f5] mt-0.5 sm:mt-1 truncate">Genre</div>
                    <div class="hidden sm:block text-[11px] text-[#9aa1b1] mt-0.5">Filter Era &amp; Pencarian</div>
                </div>
                <div class="bg-[#2e3035] md:bg-[#141415]/90 rounded-[12px] md:rounded-[14px] p-2.5 sm:p-4 border border-[#2d2f33] text-center hover:border-[#0075ff]/60 transition-colors">
                    <div class="text-lg sm:text-3xl font-extrabold text-[#0075ff] tracking-tight">2+3</div>
                    <div class="text-[11px] sm:text-[12px] font-semibold text-[#f0f2f5] mt-0.5 sm:mt-1 truncate">3D &amp; FFT</div>
                    <div class="hidden sm:block text-[11px] text-[#9aa1b1] mt-0.5">Blender GLB &amp; WebGL</div>
                </div>
            </div>
        </div>

        <!-- Grid 6 Pilar Fitur Multimedia Interaktif (Mobile: swipeable horizontal app carousel; Desktop: 3-col grid) -->
        <div>
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-3.5 md:mb-5">
                <div>
                    <h3 class="text-[19px] sm:text-2xl font-extrabold text-[#f0f2f5] tracking-tight">Eksplorasi Elemen Multimedia</h3>
                    <p class="hidden sm:block text-sm text-[#9aa1b1] mt-0.5">Klik tombol pada setiap kartu untuk mencoba langsung fitur interaktif Minima.</p>
                </div>
                <span class="hidden sm:inline-block text-xs font-semibold text-[#00b24b] bg-[#2e3035] border border-[#2d2f33] px-3 py-1 rounded-full self-start sm:self-auto">
                    Teks • Gambar • Audio • Video • Animasi • 3D
                </span>
            </div>

            <div class="flex flex-nowrap overflow-x-auto no-scrollbar snap-x snap-proximity md:snap-none gap-3 -mx-3.5 px-3.5 pb-1 h-swipe-track scroll-px-3.5 select-none md:mx-0 md:px-0 md:pb-0 md:grid md:grid-cols-2 lg:grid-cols-3 md:gap-4 md:overflow-visible">
                <!-- 1. 3D Vinyl Turntable -->
                <div class="about-feature-card w-[76%] sm:w-[46%] md:w-auto flex-shrink-0 snap-start group bg-[#2e3035] hover:bg-[#34373d] rounded-[16px] p-4 sm:p-5 border border-[#2d2f33] hover:border-[#00b24b]/60 transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3.5">
                            <span class="w-10 h-10 rounded-[12px] bg-[#141415] border border-[#2d2f33] flex items-center justify-center text-[#00b24b]">
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 3.937A9 9 0 1 0 21 12"/><path d="M11 12a1 1 0 1 0 2 0a1 1 0 1 0-2 0m8-8a1 1 0 1 0 2 0a1 1 0 1 0-2 0"/><path d="m20 4l-3.5 10l-2.5 2"/></svg>
                            </span>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-[#141415] text-[#00b24b] border border-[#2d2f33]">3D • Blender GLB</span>
                        </div>
                        <h4 class="text-[17px] font-extrabold text-[#f0f2f5] mb-1.5">Piringan Hitam 3D</h4>
                        <p class="text-[13px] text-[#9aa1b1] leading-relaxed">
                            Simulasi turntable analog hasil pemodelan Blender dengan rotasi kamera bebas 360°, stiker album dinamis, dan lengan tonearm mekanis.
                        </p>
                    </div>
                    <button type="button" onclick="launchAboutInteractiveDemo('vinyl')" class="mt-4 w-full py-2 px-3 rounded-[10px] bg-[#141415] hover:bg-[#00b24b] text-[#f0f2f5] hover:text-white border border-[#2d2f33] hover:border-[#00b24b] text-[13px] font-semibold transition-colors flex items-center justify-between">
                        <span>Coba Piringan 3D</span>
                        <span>&rarr;</span>
                    </button>
                </div>

                <!-- 2. 3D Audio Visualizer FFT -->
                <div class="about-feature-card w-[76%] sm:w-[46%] md:w-auto flex-shrink-0 snap-start group bg-[#2e3035] hover:bg-[#34373d] rounded-[16px] p-4 sm:p-5 border border-[#2d2f33] hover:border-[#0075ff]/60 transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3.5">
                            <span class="w-10 h-10 rounded-[12px] bg-[#141415] border border-[#2d2f33] flex items-center justify-center text-[#0075ff]">
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 10v3"/><path d="M6 6v11"/><path d="M10 3v18"/><path d="M14 8v7"/><path d="M18 5v13"/><path d="M22 10v3"/></svg>
                            </span>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-[#141415] text-[#0075ff] border border-[#2d2f33]">3D • Web Audio FFT</span>
                        </div>
                        <h4 class="text-[17px] font-extrabold text-[#f0f2f5] mb-1.5">3D Audio Visualizer</h4>
                        <p class="text-[13px] text-[#9aa1b1] leading-relaxed">
                            Reaktivitas spektrum audio 60 FPS dengan 3 mode (AudioFabric Wave, Spectrum + Caps, Morph Sphere) serta telemetry BASS, MID, HIGH.
                        </p>
                    </div>
                    <button type="button" onclick="launchAboutInteractiveDemo('visualizer')" class="mt-4 w-full py-2 px-3 rounded-[10px] bg-[#141415] hover:bg-[#0075ff] text-[#f0f2f5] hover:text-white border border-[#2d2f33] hover:border-[#0075ff] text-[13px] font-semibold transition-colors flex items-center justify-between">
                        <span>Buka Visualizer FFT</span>
                        <span>&rarr;</span>
                    </button>
                </div>

                <!-- 3. Fast-Path HTTP 206 Audio -->
                <div class="about-feature-card w-[76%] sm:w-[46%] md:w-auto flex-shrink-0 snap-start group bg-[#2e3035] hover:bg-[#34373d] rounded-[16px] p-4 sm:p-5 border border-[#2d2f33] hover:border-[#00b24b]/60 transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3.5">
                            <span class="w-10 h-10 rounded-[12px] bg-[#141415] border border-[#2d2f33] flex items-center justify-center text-[#00b24b]">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/></svg>
                            </span>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-[#141415] text-[#00b24b] border border-[#2d2f33]">Audio • HTTP 206</span>
                        </div>
                        <h4 class="text-[17px] font-extrabold text-[#f0f2f5] mb-1.5">Audio Player Persisten</h4>
                        <p class="text-[13px] text-[#9aa1b1] leading-relaxed">
                            Streaming audio byte-range berlatensi rendah (&lt; 1 ms) yang tetap berjalan mulus saat berpindah halaman atau menutup jendela modal.
                        </p>
                    </div>
                    <button type="button" onclick="launchAboutInteractiveDemo('audio')" class="mt-4 w-full py-2 px-3 rounded-[10px] bg-[#141415] hover:bg-[#00b24b] text-[#f0f2f5] hover:text-white border border-[#2d2f33] hover:border-[#00b24b] text-[13px] font-semibold transition-colors flex items-center justify-between">
                        <span>Putar Sampel Lagu</span>
                        <span>&rarr;</span>
                    </button>
                </div>

                <!-- 4. Live-Synced Lyrics & Analisis -->
                <div class="about-feature-card w-[76%] sm:w-[46%] md:w-auto flex-shrink-0 snap-start group bg-[#2e3035] hover:bg-[#34373d] rounded-[16px] p-4 sm:p-5 border border-[#2d2f33] hover:border-[#0075ff]/60 transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3.5">
                            <span class="w-10 h-10 rounded-[12px] bg-[#141415] border border-[#2d2f33] flex items-center justify-center text-[#0075ff]">
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
                            </span>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-[#141415] text-[#0075ff] border border-[#2d2f33]">Teks • Live Sync</span>
                        </div>
                        <h4 class="text-[17px] font-extrabold text-[#f0f2f5] mb-1.5">Lirik Interaktif &amp; Makna</h4>
                        <p class="text-[13px] text-[#9aa1b1] leading-relaxed">
                            Lirik karaoke tersinkronisasi real-time lengkap dengan auto-scroll, lompat waktu saat diklik, serta telaah komposisi lagu instan (0 ms).
                        </p>
                    </div>
                    <button type="button" onclick="launchAboutInteractiveDemo('lyrics')" class="mt-4 w-full py-2 px-3 rounded-[10px] bg-[#141415] hover:bg-[#0075ff] text-[#f0f2f5] hover:text-white border border-[#2d2f33] hover:border-[#0075ff] text-[13px] font-semibold transition-colors flex items-center justify-between">
                        <span>Buka Live Lirik</span>
                        <span>&rarr;</span>
                    </button>
                </div>

                <!-- 5. Video MV & Audiovisualizer Fallback -->
                <div class="about-feature-card w-[76%] sm:w-[46%] md:w-auto flex-shrink-0 snap-start group bg-[#2e3035] hover:bg-[#34373d] rounded-[16px] p-4 sm:p-5 border border-[#2d2f33] hover:border-red-500/60 transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3.5">
                            <span class="w-10 h-10 rounded-[12px] bg-[#141415] border border-[#2d2f33] flex items-center justify-center text-red-400">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="m10 15l5.19-3L10 9zm11.56-7.83c.13.47.22 1.1.28 1.9c.07.8.1 1.49.1 2.09L22 12c0 2.19-.16 3.8-.44 4.83c-.25.9-.83 1.48-1.73 1.73c-.47.13-1.33.22-2.65.28c-1.3.07-2.49.1-3.59.1L12 19c-4.19 0-6.8-.16-7.83-.44c-.9-.25-1.48-.83-1.73-1.73c-.13-.47-.22-1.1-.28-1.9c-.07-.8-.1-1.49-.1-2.09L2 12c0-2.19.16-3.8.44-4.83c.25-.9.83-1.48 1.73-1.73c.47-.13 1.33-.22 2.65-.28c1.3-.07 2.49-.1 3.59-.1L12 5c4.19 0 6.8.16 7.83.44c.9.25 1.48.83 1.73 1.73"/></svg>
                            </span>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-[#141415] text-red-400 border border-[#2d2f33]">Video • YouTube HD</span>
                        </div>
                        <h4 class="text-[17px] font-extrabold text-[#f0f2f5] mb-1.5">Video MV &amp; Mode Studio</h4>
                        <p class="text-[13px] text-[#9aa1b1] leading-relaxed">
                            Pemutar Video Musik resmi 16:9 terintegrasi yang otomatis beralih ke Audiovisualizer Studio HD apabila video dibatasi hak cipta.
                        </p>
                    </div>
                    <button type="button" onclick="launchAboutInteractiveDemo('video')" class="mt-4 w-full py-2 px-3 rounded-[10px] bg-[#141415] hover:bg-red-600 text-[#f0f2f5] hover:text-white border border-[#2d2f33] hover:border-red-600 text-[13px] font-semibold transition-colors flex items-center justify-between">
                        <span>Tonton Video MV</span>
                        <span>&rarr;</span>
                    </button>
                </div>

                <!-- 6. Katalog, Playlist & Cropper 1:1 -->
                <div class="about-feature-card w-[76%] sm:w-[46%] md:w-auto flex-shrink-0 snap-start group bg-[#2e3035] hover:bg-[#34373d] rounded-[16px] p-4 sm:p-5 border border-[#2d2f33] hover:border-[#00b24b]/60 transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3.5">
                            <span class="w-10 h-10 rounded-[12px] bg-[#141415] border border-[#2d2f33] flex items-center justify-center text-[#00b24b]">
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            </span>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-[#141415] text-[#00b24b] border border-[#2d2f33]">Gambar • Playlist</span>
                        </div>
                        <h4 class="text-[17px] font-extrabold text-[#f0f2f5] mb-1.5">Katalog, Playlist &amp; Ulasan</h4>
                        <p class="text-[13px] text-[#9aa1b1] leading-relaxed">
                            Eksplorasi 8 genre lintas dekade, akun &amp; playlist pribadi dengan pemotong kover 1:1 (Cropper.js), ulasan bintang, dan berbagi media sosial.
                        </p>
                    </div>
                    <button type="button" onclick="showSection('discover', document.querySelectorAll('.nav-btn')[1]); window.scrollTo({ top: 0, behavior: 'smooth' });" class="mt-4 w-full py-2 px-3 rounded-[10px] bg-[#141415] hover:bg-[#00b24b] text-[#f0f2f5] hover:text-white border border-[#2d2f33] hover:border-[#00b24b] text-[13px] font-semibold transition-colors flex items-center justify-between">
                        <span>Jelajahi Katalog</span>
                        <span>&rarr;</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Teknologi di Balik Minima -->
        <div class="bg-[#2e3035] rounded-[16px] p-5 sm:p-6 border border-[#2d2f33]">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h3 class="text-[15px] font-extrabold text-[#f0f2f5]">Teknologi di Balik Minima</h3>
                    <p class="text-xs text-[#9aa1b1] mt-0.5">Arsitektur MVC, aset 3D lokal, dan API multimedia terintegrasi.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1 rounded-full bg-[#141415] border border-[#2d2f33] text-xs font-semibold text-[#f0f2f5]">PHP 8.3</span>
                    <span class="px-3 py-1 rounded-full bg-[#141415] border border-[#2d2f33] text-xs font-semibold text-[#00b24b]">Laravel 13 (MVC)</span>
                    <span class="px-3 py-1 rounded-full bg-[#141415] border border-[#2d2f33] text-xs font-semibold text-[#f0f2f5]">SQLite 3</span>
                    <span class="px-3 py-1 rounded-full bg-[#141415] border border-[#2d2f33] text-xs font-semibold text-[#0075ff]">Blender 4.x (.glb)</span>
                    <span class="px-3 py-1 rounded-full bg-[#141415] border border-[#2d2f33] text-xs font-semibold text-[#0075ff]">Three.js WebGL</span>
                    <span class="px-3 py-1 rounded-full bg-[#141415] border border-[#2d2f33] text-xs font-semibold text-[#00b24b]">Web Audio API (FFT)</span>
                    <span class="px-3 py-1 rounded-full bg-[#141415] border border-[#2d2f33] text-xs font-semibold text-[#f0f2f5]">Tailwind CSS</span>
                    <span class="px-3 py-1 rounded-full bg-[#141415] border border-[#2d2f33] text-xs font-semibold text-[#f0f2f5]">Cropper.js</span>
                    <span class="px-3 py-1 rounded-full bg-[#141415] border border-[#2d2f33] text-xs font-semibold text-[#9aa1b1]">LRCLIB API</span>
                    <span class="px-3 py-1 rounded-full bg-[#141415] border border-[#2d2f33] text-xs font-semibold text-red-400">YouTube IFrame API</span>
                </div>
            </div>
        </div>

        <!-- Profil Tim Pengembang (Kelompok 2 Kelas 17.5A.27) -->
        <div class="bg-transparent md:bg-[#2e3035] rounded-[20px] p-0 md:p-10 border-0 md:border md:border-[#2d2f33] text-center relative overflow-hidden">
            <div class="relative z-10">
                <span class="inline-block text-[11px] font-bold text-white uppercase tracking-wider bg-[#0075ff] px-3.5 py-1 rounded-full">Project Akhir Sistem Multimedia</span>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-[#f0f2f5] mt-3 mb-1">Tim Pengembang (Kelompok 2)</h3>
                <p class="text-[#9aa1b1] text-xs sm:text-sm mb-5 md:mb-8">Kelas 17.5A.27 &bull; Teknologi Informasi (S1) &bull; UBSI</p>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-0 md:gap-4 rounded-[16px] md:rounded-none overflow-hidden md:overflow-visible border border-[#2d2f33] md:border-0 divide-y divide-[#2d2f33] md:divide-y-0 bg-[#2e3035] md:bg-transparent text-left">
                    <!-- Muhammad Surya Triabadi -->
                    <div class="flex md:block items-center justify-between gap-3 bg-transparent md:bg-[#141415] p-3.5 md:p-5 md:rounded-[16px] md:border md:border-[#2d2f33] hover:border-[#0075ff] md:hover:-translate-y-0.5 transition-all">
                        <div class="flex md:block items-center gap-3 min-w-0">
                            <div class="w-10 h-10 md:w-11 md:h-11 bg-[#0075ff] text-white rounded-full flex items-center justify-center font-extrabold md:mb-3.5 text-sm md:text-base ring-4 ring-[#0075ff]/15 flex-shrink-0">
                                MS
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-semibold text-[#f0f2f5] text-[14px] md:text-[15px] leading-snug truncate">Muhammad Surya Triabadi</h4>
                                <p class="text-[11px] md:text-xs font-mono text-[#9aa1b1] mt-0.5 md:mt-1">NIM: 17240151</p>
                            </div>
                        </div>
                        <a href="https://instagram.com/surrddawg" target="_blank" rel="noopener noreferrer" class="text-[12px] text-[#0075ff] hover:underline md:mt-3 inline-flex items-center gap-1.5 flex-shrink-0">
                            <svg class="w-4 h-4 md:w-3.5 md:h-3.5 fill-current" viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8A1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5a5 5 0 0 1-5 5a5 5 0 0 1-5-5a5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3a3 3 0 0 0 3 3a3 3 0 0 0 3-3a3 3 0 0 0-3-3z"/></svg>
                            <span class="hidden md:inline">@surrddawg</span>
                        </a>
                    </div>

                    <!-- Al Muzamil Sahri Ramadhan -->
                    <div class="flex md:block items-center justify-between gap-3 bg-transparent md:bg-[#141415] p-3.5 md:p-5 md:rounded-[16px] md:border md:border-[#2d2f33] hover:border-[#00b24b] md:hover:-translate-y-0.5 transition-all">
                        <div class="flex md:block items-center gap-3 min-w-0">
                            <div class="w-10 h-10 md:w-11 md:h-11 bg-[#00b24b] text-white rounded-full flex items-center justify-center font-extrabold md:mb-3.5 text-sm md:text-base ring-4 ring-[#00b24b]/15 flex-shrink-0">
                                AM
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-semibold text-[#f0f2f5] text-[14px] md:text-[15px] leading-snug truncate">Al Muzamil Sahri Ramadhan</h4>
                                <p class="text-[11px] md:text-xs font-mono text-[#9aa1b1] mt-0.5 md:mt-1">NIM: 17240641</p>
                            </div>
                        </div>
                        <a href="https://instagram.com/almzmlsahrii_" target="_blank" rel="noopener noreferrer" class="text-[12px] text-[#00b24b] hover:underline md:mt-3 inline-flex items-center gap-1.5 flex-shrink-0">
                            <svg class="w-4 h-4 md:w-3.5 md:h-3.5 fill-current" viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8A1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5a5 5 0 0 1-5 5a5 5 0 0 1-5-5a5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3a3 3 0 0 0 3 3a3 3 0 0 0 3-3a3 3 0 0 0-3-3z"/></svg>
                            <span class="hidden md:inline">@almzmlsahrii_</span>
                        </a>
                    </div>

                    <!-- Benaya Bagas Christianto -->
                    <div class="flex md:block items-center justify-between gap-3 bg-transparent md:bg-[#141415] p-3.5 md:p-5 md:rounded-[16px] md:border md:border-[#2d2f33] hover:border-[#0075ff] md:hover:-translate-y-0.5 transition-all">
                        <div class="flex md:block items-center gap-3 min-w-0">
                            <div class="w-10 h-10 md:w-11 md:h-11 bg-[#0075ff] text-white rounded-full flex items-center justify-center font-extrabold md:mb-3.5 text-sm md:text-base ring-4 ring-[#0075ff]/15 flex-shrink-0">
                                BB
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-semibold text-[#f0f2f5] text-[14px] md:text-[15px] leading-snug truncate">Benaya Bagas Christianto</h4>
                                <p class="text-[11px] md:text-xs font-mono text-[#9aa1b1] mt-0.5 md:mt-1">NIM: 17240313</p>
                            </div>
                        </div>
                        <a href="https://www.instagram.com/nothingyoucanfoundhere/" target="_blank" rel="noopener noreferrer" class="text-[12px] text-[#0075ff] hover:underline md:mt-3 inline-flex items-center gap-1.5 flex-shrink-0">
                            <svg class="w-4 h-4 md:w-3.5 md:h-3.5 fill-current flex-shrink-0" viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8A1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5a5 5 0 0 1-5 5a5 5 0 0 1-5-5a5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3a3 3 0 0 0 3 3a3 3 0 0 0 3-3a3 3 0 0 0-3-3z"/></svg>
                            <span class="hidden md:inline truncate">@nothingyoucanfoundhere</span>
                        </a>
                    </div>

                    <!-- Reihan Rismana -->
                    <div class="flex md:block items-center justify-between gap-3 bg-transparent md:bg-[#141415] p-3.5 md:p-5 md:rounded-[16px] md:border md:border-[#2d2f33] hover:border-[#00b24b] md:hover:-translate-y-0.5 transition-all">
                        <div class="flex md:block items-center gap-3 min-w-0">
                            <div class="w-10 h-10 md:w-11 md:h-11 bg-[#00b24b] text-white rounded-full flex items-center justify-center font-extrabold md:mb-3.5 text-sm md:text-base ring-4 ring-[#00b24b]/15 flex-shrink-0">
                                RR
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-semibold text-[#f0f2f5] text-[14px] md:text-[15px] leading-snug truncate">Reihan Rismana</h4>
                                <p class="text-[11px] md:text-xs font-mono text-[#9aa1b1] mt-0.5 md:mt-1">NIM: 17240196</p>
                            </div>
                        </div>
                        <a href="https://www.instagram.com/rehanrismana/" target="_blank" rel="noopener noreferrer" class="text-[12px] text-[#00b24b] hover:underline md:mt-3 inline-flex items-center gap-1.5 flex-shrink-0">
                            <svg class="w-4 h-4 md:w-3.5 md:h-3.5 fill-current" viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8A1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5a5 5 0 0 1-5 5a5 5 0 0 1-5-5a5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3a3 3 0 0 0 3 3a3 3 0 0 0 3-3a3 3 0 0 0-3-3z"/></svg>
                            <span class="hidden md:inline">@rehanrismana</span>
                        </a>
                    </div>
                </div>

                <!-- Action Buttons Bar -->
                <div class="mt-6 md:mt-8 flex flex-wrap items-center justify-center gap-2.5 md:gap-3">
                    <button type="button" onclick="openShareModal('web')" class="flex-1 sm:flex-initial justify-center px-4 py-2.5 rounded-full md:rounded-[10px] bg-[#00b24b] hover:bg-[#00c853] text-white text-[13px] font-semibold inline-flex items-center gap-2 transition-colors whitespace-nowrap">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/></svg>
                        <span>Bagikan Platform</span>
                    </button>
                    <button type="button" onclick="showSection('home', document.querySelectorAll('.nav-btn')[0]); window.scrollTo({ top: 0, behavior: 'smooth' });" class="hidden sm:inline-flex px-4 py-2.5 rounded-[10px] bg-[#0075ff] hover:bg-[#0062d6] text-white text-[13px] font-semibold items-center gap-2 transition-colors">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M7.5 5.5v13l10-6.5z"/></svg>
                        <span>Mulai Jelajahi Musik</span>
                    </button>
                    <a href="https://github.com/Benaya-Bagas-Christianto/minima-interactive-audio" target="_blank" rel="noopener noreferrer" class="flex-1 sm:flex-initial justify-center px-4 py-2.5 rounded-full md:rounded-[10px] bg-[#2e3035] md:bg-[#141415] hover:bg-[#383b42] text-[#f0f2f5] border border-[#2d2f33] text-[13px] font-semibold inline-flex items-center gap-2 transition-colors whitespace-nowrap">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2A10 10 0 0 0 2 12c0 4.42 2.87 8.17 6.84 9.5c.5.08.66-.23.66-.5v-1.69c-2.77.6-3.36-1.34-3.36-1.34c-.46-1.16-1.11-1.47-1.11-1.47c-.91-.62.07-.6.07-.6c1 .07 1.53 1.03 1.53 1.03c.87 1.52 2.34 1.07 2.91.83c.09-.65.35-1.09.63-1.34c-2.22-.25-4.55-1.11-4.55-4.92c0-1.11.38-2 1.03-2.71c-.1-.25-.45-1.29.1-2.64c0 0 .84-.27 2.75 1.02c.79-.22 1.65-.33 2.5-.33s1.71.11 2.5.33c1.91-1.29 2.75-1.02 2.75-1.02c.55 1.35.2 2.39.1 2.64c.65.71 1.03 1.6 1.03 2.71c0 3.82-2.34 4.66-4.57 4.91c.36.31.69.92.69 1.85V21c0 .27.16.59.67.5C19.14 20.16 22 16.42 22 12A10 10 0 0 0 12 2"/></svg>
                        <span>GitHub</span>
                    </a>
                </div>

                <p class="hidden md:block text-[#53575f] text-xs mt-7">&copy; 2026 Minima Interactive Audio &bull; Proyek Sistem Multimedia Kelompok 2</p>
            </div>
        </div>
    </section>

    <!-- ==================== MODAL: DETAIL MUSIK LENGKAP ==================== -->
    <div id="musicModal" class="modal" onclick="if(event.target === this) closeMusicModal()">
        <div class="ex-modal-card modal-card bg-[#2e3035] rounded-[16px] max-w-4xl w-full mx-4 max-h-[92vh] overflow-y-auto border border-[#2d2f33] relative p-6 sm:p-8">
            <div class="md:hidden w-10 h-1 bg-[#53575f] rounded-full mx-auto mb-3"></div>
            <!-- Modal Header -->
            <div class="flex justify-between items-start border-b border-[#2d2f33] pb-4 sm:pb-5 mb-5 sm:mb-6">
                <div class="min-w-0 pr-3">
                    <div class="hidden sm:flex items-center gap-2 mb-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#0075ff] text-white uppercase tracking-wider">Detail Komposisi & Analisis</span>
                    </div>
                    <h2 id="modalTitle" class="text-xl sm:text-3xl font-extrabold text-[#f0f2f5] tracking-tight truncate">Judul Lagu</h2>
                    <p id="modalSubtitle" class="text-xs sm:text-sm text-[#9aa1b1] font-semibold mt-0.5 truncate">Nama Artis • Album</p>
                </div>
                <button onclick="closeMusicModal()" class="w-9 h-9 rounded-full bg-[#141415] hover:bg-[#383b42] text-[#9aa1b1] hover:text-white flex items-center justify-center border border-[#2d2f33] transition-colors text-sm flex-shrink-0" title="Tutup Modal (Esc)">✕</button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-[300px_1fr] gap-6 sm:gap-7">
                <!-- Kolom Kiri: Cover Art, Tombol Aksi & Simpan Playlist -->
                <div class="modal-card-col-left">
                    <div class="relative group mb-4 sm:mb-5 max-w-[175px] sm:max-w-none mx-auto shadow-2xl sm:shadow-none rounded-[16px]">
                        <img id="modalCoverImg" src="" decoding="async" class="w-full aspect-square rounded-[16px] object-cover border border-[#2d2f33] relative z-10">
                    </div>
                    
                    <!-- Quick Action Buttons: Mobile -> Full pill Play + 5 icon pill bar; Desktop -> Stacked Buttons -->
                    <div class="modal-action-stack space-y-2.5 mb-5 sm:mb-6">
                        <button id="modalPlayAudioBtn" class="modal-primary-play w-full bg-[#00b24b] hover:bg-[#00c853] text-white font-semibold py-2.5 px-3 rounded-full sm:rounded-[10px] text-[14px] leading-[1.4] transition-colors flex items-center justify-center gap-2.5">
                            <svg class="w-4 h-4 fill-current block" viewBox="0 0 24 24"><path d="M7.5 5.5v13l10-6.5z"/></svg>
                            <span class="sm:hidden">Putar Lagu</span>
                            <span class="hidden sm:inline">Putar Musik Asli (Full Durasi)</span>
                        </button>
                        <div class="modal-quick-dock grid grid-cols-5 sm:grid-cols-1 gap-1.5 sm:gap-2.5">
                            <button id="modalOpen3dBtn" class="w-full bg-[#141415] hover:bg-[#383b42] text-[#f0f2f5] font-semibold py-2 sm:py-2.5 px-1 sm:px-3 rounded-[12px] text-[11px] sm:text-[14px] leading-[1.4] transition-colors flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-2.5 border border-[#2d2f33]">
                                <svg class="w-4 h-4 text-[#00b24b] flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M16 3.937A9 9 0 1 0 21 12"/><path d="M11 12a1 1 0 1 0 2 0a1 1 0 1 0-2 0m8-8a1 1 0 1 0 2 0a1 1 0 1 0-2 0"/><path d="m20 4l-3.5 10l-2.5 2"/></g></svg>
                                <span class="sm:hidden">3D</span>
                                <span class="hidden sm:inline">Putar di Piringan 3D Vinyl</span>
                            </button>
                            <button id="modalOpen3dVisBtn" class="w-full bg-[#141415] hover:bg-[#383b42] text-[#f0f2f5] font-semibold py-2 sm:py-2.5 px-1 sm:px-3 rounded-[12px] text-[11px] sm:text-[14px] leading-[1.4] transition-colors flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-2.5 border border-[#2d2f33]">
                                <svg class="w-4 h-4 text-[#0075ff] flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 10v3"/><path d="M6 6v11"/><path d="M10 3v18"/><path d="M14 8v7"/><path d="M18 5v13"/><path d="M22 10v3"/></svg>
                                <span class="sm:hidden">FFT</span>
                                <span class="hidden sm:inline">Putar di 3D Audio Visualizer (FFT)</span>
                            </button>
                            <button id="modalOpenLyricsBtn" class="w-full bg-[#141415] hover:bg-[#383b42] text-[#f0f2f5] font-semibold py-2 sm:py-2.5 px-1 sm:px-3 rounded-[12px] text-[11px] sm:text-[14px] leading-[1.4] transition-colors flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-2.5 border border-[#2d2f33]">
                                <svg class="w-4 h-4 text-[#0075ff] flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M470.8 365.6c-.9-53.7-1.6-107.4-2.4-161.1c-.9-63.6-1.7-127.3-2.6-190.9c-.1-9.9-6.6-15.2-15.9-13.1c-25.8 5.9-51.7 11.7-77.5 17.5C306.7 32.7 241 47.5 175.3 62.2c-9.1 2-12.2 6.1-12.1 15.5c.2 7.5.3 14.9.4 22.4c1.3 90.7 2.5 181.4 3.7 272.1v9.8c-2.5-1.9-4.4-3.5-6.4-5c-17-12.6-36.1-17.4-56.9-14c-51.5 8.5-78.6 64.8-53.4 110.5c15.3 27.7 48.4 43.4 78.8 37.3c38-7.6 62.5-38.6 61.7-77.8c-.4-20.2-.8-40.4-1.1-60.7l-3-224.1c-.1-4.6 0-9.2 0-14c85.6-19.2 171.1-38.4 256.8-57.6c1.1 81.6 2.2 162.6 3.3 244.4c-1.7-1.3-2.6-2.1-3.6-2.9c-17.3-13.9-37.1-19.3-58.9-16c-54.2 8.2-83.1 71.4-49.5 117.3c17.9 24.4 42.6 35.1 72.6 30.4c30.3-4.8 50.1-23 59.9-52c3.6-10.6 3.4-21.4 3.2-32.2M115.6 489.4c-28.6.1-51.7-23.7-51.6-52.8s23.6-52.6 53-52.2c27.9.4 51.4 22.4 51.2 53.2c-.2 29.6-23.7 51.8-52.6 51.8m327.7-438c0 .9-2.1 2.3-3.4 2.6c-12.5 3-25 5.8-37.5 8.6c-20 4.5-40.1 8.9-60.1 13.4c-41.4 9.3-82.8 18.5-124.3 27.8c-9.6 2.2-19.3 4.3-28.9 6.5c-.6.1-1.2.1-3 .3c0-8.8-.1-17.4.2-25.9c0-.9 2.2-2.2 3.5-2.5c14.7-3.4 29.5-6.7 44.3-10c19.8-4.4 39.5-8.8 59.3-13.3l113.7-25.5c10.6-2.4 21.2-4.9 31.9-7.3c1.1-.2 2.2-.2 4.4-.4c.1 8.9.2 17.3-.1 25.7m-47.4 377c-28.1 0-52-24.1-52-52.4c0-28.6 23.8-52.7 52.1-52.7c28.9 0 52.3 23.7 52.3 53.1c-.2 28.3-24 52-52.4 52"/><path fill="currentColor" d="M64 436.6c.1-29.1 23.6-52.6 53-52.2c27.9.4 51.4 22.4 51.2 53.2c-.2 29.6-23.7 51.8-52.6 51.8c-28.6.1-51.7-23.7-51.6-52.8m384.2-60.2c0-29.4-23.3-53.1-52.3-53.1c-28.3 0-52.1 24.1-52.1 52.7c0 28.2 24 52.4 52 52.4c28.5 0 52.3-23.7 52.4-52m-259-266c9.6-2.2 19.3-4.3 28.9-6.5c41.4-9.3 82.8-18.6 124.3-27.8c20-4.5 40.1-8.9 60.1-13.4c12.5-2.8 25-5.6 37.5-8.6c1.3-.3 3.4-1.7 3.4-2.6c.3-8.4.2-16.9.2-25.8c-2.2.2-3.3.1-4.4.4c-10.6 2.4-21.2 4.9-31.9 7.3L293.6 58.9c-19.8 4.4-39.5 8.8-59.3 13.3c-14.8 3.3-29.5 6.6-44.3 10c-1.4.3-3.5 1.6-3.5 2.5c-.3 8.6-.2 17.1-.2 25.9c1.7-.1 2.3-.1 2.9-.2" opacity=".7"/></svg>
                                <span class="sm:hidden">Lirik</span>
                                <span class="hidden sm:inline">Putar dengan Lirik</span>
                            </button>
                            <button id="modalOpenVideoBtn" class="w-full bg-[#141415] hover:bg-[#383b42] text-[#f0f2f5] font-semibold py-2 sm:py-2.5 px-1 sm:px-3 rounded-[12px] text-[11px] sm:text-[14px] leading-[1.4] transition-colors flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-2.5 border border-[#2d2f33]">
                                <svg class="w-4 h-4 text-red-500 fill-current flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill="currentColor" d="m10 15l5.19-3L10 9zm11.56-7.83c.13.47.22 1.1.28 1.9c.07.8.1 1.49.1 2.09L22 12c0 2.19-.16 3.8-.44 4.83c-.25.9-.83 1.48-1.73 1.73c-.47.13-1.33.22-2.65.28c-1.3.07-2.49.1-3.59.1L12 19c-4.19 0-6.8-.16-7.83-.44c-.9-.25-1.48-.83-1.73-1.73c-.13-.47-.22-1.1-.28-1.9c-.07-.8-.1-1.49-.1-2.09L2 12c0-2.19.16-3.8.44-4.83c.25-.9.83-1.48 1.73-1.73c.47-.13 1.33-.22 2.65-.28c1.3-.07 2.49-.1 3.59-.1L12 5c4.19 0 6.8.16 7.83.44c.9.25 1.48.83 1.73 1.73"/></svg>
                                <span class="sm:hidden">MV</span>
                                <span class="hidden sm:inline">Tonton Video Musik (MV)</span>
                            </button>
                            <button id="modalShareSongBtn" type="button" class="w-full bg-[#141415] hover:bg-[#383b42] text-[#f0f2f5] font-semibold py-2 sm:py-2.5 px-1 sm:px-3 rounded-[12px] text-[11px] sm:text-[14px] leading-[1.4] transition-colors flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-2.5 border border-[#2d2f33]">
                                <svg class="w-4 h-4 text-[#00b24b] flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/></svg>
                                <span class="sm:hidden">Bagikan</span>
                                <span class="hidden sm:inline">Bagikan Lagu (WA, FB, IG, X)</span>
                            </button>
                        </div>
                    </div>

                    <!-- Add to Playlist dropdown -->
                    <div class="bg-[#141415] p-4 rounded-[16px] border border-[#2d2f33]">
                        <h4 class="text-xs font-bold text-[#f0f2f5] uppercase tracking-wider mb-2 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-[#00b24b] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            <span>Simpan ke Playlist:</span>
                        </h4>
                        <select id="modalPlaylistSelect" class="w-full bg-[#2e3035] text-[#f0f2f5] text-[13px] font-semibold px-3 py-2 rounded-[8px] border border-[#2d2f33] mb-2 focus:outline-none focus:border-[#0075ff]">
                            <option value="">Pilih Playlist...</option>
                        </select>
                        <button onclick="addCurrentSongToPlaylist()" class="w-full bg-[#0075ff] hover:bg-[#0062d6] text-white text-[13px] font-semibold py-2 px-3 rounded-[10px] transition-colors">
                            + Masukkan ke Playlist
                        </button>
                    </div>
                </div>

                <!-- Kolom Kanan: Info Metadata, Analisis Makna & Ulasan Real Database -->
                <div class="modal-card-col-right space-y-6">
                    <!-- Metadata Info Badges -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                        <div class="bg-[#141415] p-3.5 rounded-[12px] border border-[#2d2f33]">
                            <span class="text-[#9aa1b1] block mb-0.5 text-[11px] font-semibold flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-[#9aa1b1] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>Tahun Rilis</span>
                            </span>
                            <strong id="modalYear" class="text-[#f0f2f5] text-sm font-extrabold">1975</strong>
                        </div>
                        <div class="bg-[#141415] p-3.5 rounded-[12px] border border-[#2d2f33]">
                            <span class="text-[#9aa1b1] block mb-0.5 text-[11px] font-semibold flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-[#00b24b] flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/></svg>
                                <span>Genre</span>
                            </span>
                            <strong id="modalGenre" class="text-[#00b24b] text-sm font-extrabold">Rock</strong>
                        </div>
                        <div class="bg-[#141415] p-3.5 rounded-[12px] border border-[#2d2f33]">
                            <span class="text-[#9aa1b1] block mb-0.5 text-[11px] font-semibold flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-[#9aa1b1] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Durasi</span>
                            </span>
                            <strong id="modalDuration" class="text-[#f0f2f5] text-sm font-extrabold">5:55</strong>
                        </div>
                        <div class="bg-[#141415] p-3.5 rounded-[12px] border border-[#2d2f33]">
                            <span class="text-[#9aa1b1] block mb-0.5 text-[11px] font-semibold flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-yellow-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <span>Rating</span>
                            </span>
                            <strong id="modalRating" class="text-yellow-400 text-sm font-extrabold">★ 4.8</strong>
                        </div>
                    </div>

                    <!-- Analisis & Deskripsi Multimedia -->
                    <div class="bg-[#141415] p-5 rounded-[16px] border border-[#2d2f33]">
                        <div class="flex items-center gap-2 mb-2.5">
                            <span class="w-6 h-6 rounded-[6px] bg-[#0075ff] text-white flex items-center justify-center">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            </span>
                            <h4 class="text-xs font-extrabold text-[#f0f2f5] uppercase tracking-wider">Latar Belakang & Analisis Makna</h4>
                        </div>
                        <div id="modalDescriptionText" class="text-[#9aa1b1] text-[14px] leading-relaxed space-y-2 whitespace-pre-line"></div>
                    </div>

                    <!-- Review & Rating Input -->
                    <div class="border-t border-[#2d2f33] pt-6">
                        <h4 class="text-sm font-extrabold text-[#f0f2f5] mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-yellow-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span>Berikan Ulasan & Rating Anda:</span>
                        </h4>
                        <div class="flex items-center gap-1.5 mb-3" id="inputStarContainer" onmouseleave="resetSongFormRatingPreview()">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button" 
                                    onclick="setSongFormRating({{ $i }})" 
                                    onmouseenter="previewSongFormRating({{ $i }})" 
                                    class="star-btn text-2xl text-[#53575f] transition-all duration-150 transform hover:scale-125 focus:outline-none cursor-pointer select-none" 
                                    data-star="{{ $i }}"
                                    title="Rating {{ $i }} Bintang">★</button>
                            @endfor
                            <span id="starRatingLabel" class="text-xs text-[#9aa1b1] ml-2 font-semibold select-none">Beri rating 1 - 5 bintang</span>
                        </div>
                        <textarea id="inputReviewText" rows="3" placeholder="Tulis pendapat atau apresiasi Anda tentang komposisi audio, instrumen, dan makna lagu ini..." class="w-full bg-[#141415] text-[#f0f2f5] text-[14px] font-semibold p-3 rounded-[8px] border border-[#2d2f33] focus:outline-none focus:border-[#0075ff] resize-none transition-all placeholder:text-[#53575f]"></textarea>
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 mt-2.5">
                            <span class="text-[11px] text-[#9aa1b1] italic">*Ulasan Anda langsung tersimpan permanen di database.</span>
                            <button id="btnSubmitSongReview" onclick="submitSongReview()" class="px-3.5 py-2 bg-[#00b24b] hover:bg-[#00c853] text-white font-semibold rounded-[10px] text-[13px] transition-colors flex items-center gap-1.5">
                                <span>Kirim Ulasan</span>
                            </button>
                        </div>
                    </div>

                    <!-- Daftar Ulasan Komunitas -->
                    <div class="border-t border-[#2d2f33] pt-6">
                        <div class="flex items-center justify-between mb-3.5">
                            <h4 class="text-sm font-extrabold text-[#f0f2f5] flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#0075ff] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                <span>Ulasan Komunitas (<span id="modalReviewsCount">0</span>)</span>
                            </h4>
                            <span class="text-[11px] text-[#f0f2f5] font-semibold flex items-center gap-1.5 bg-[#141415] border border-[#2d2f33] px-2.5 py-0.5 rounded-full">
                                <span class="w-2 h-2 rounded-full bg-[#00b24b]"></span>
                                Tersimpan di Database
                            </span>
                        </div>
                        <div id="modalSongReviewsList" class="space-y-2.5 max-h-56 overflow-y-auto pr-1">
                            <!-- Diisi dinamis dari database via JavaScript -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL: BUAT PLAYLIST ==================== -->
    <div id="createPlaylistModal" class="modal">
        <div class="ex-modal-card bg-[#2e3035] rounded-[16px] max-w-md w-full mx-4 p-6 border border-[#2d2f33] relative">
            <div class="flex justify-between items-center mb-4 border-b border-[#2d2f33] pb-3">
                <h3 class="text-[20px] font-extrabold text-[#f0f2f5]">Buat Playlist Baru</h3>
                <button onclick="closeCreatePlaylistModal()" class="text-[#9aa1b1] hover:text-white text-2xl">&times;</button>
            </div>
            <form onsubmit="handleCreatePlaylistSubmit(event)" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-[#9aa1b1] uppercase mb-1.5">Nama Playlist</label>
                    <input type="text" id="newPlaylistName" required placeholder="Contoh: Playlist Santai Malam" class="w-full bg-[#141415] text-[#f0f2f5] placeholder-[#53575f] text-[14px] font-semibold px-3 py-2 rounded-[8px] border border-[#2d2f33] focus:outline-none focus:border-[#0075ff]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#9aa1b1] uppercase mb-1.5">Deskripsi (Opsional)</label>
                    <textarea id="newPlaylistDesc" rows="3" placeholder="Ceritakan tentang tema playlist ini..." class="w-full bg-[#141415] text-[#f0f2f5] placeholder-[#53575f] text-[14px] font-semibold px-3 py-2 rounded-[8px] border border-[#2d2f33] focus:outline-none focus:border-[#0075ff] resize-none"></textarea>
                </div>
                <button type="submit" class="w-full py-2.5 px-3 bg-[#00b24b] hover:bg-[#00c853] text-white font-semibold rounded-[10px] text-[14px] transition-colors">
                    Simpan Playlist
                </button>
            </form>
        </div>
    </div>

    <!-- ==================== MODAL: EDIT PLAYLIST ==================== -->
    <div id="editPlaylistModal" class="modal">
        <div class="ex-modal-card bg-[#2e3035] rounded-[16px] max-w-md w-full mx-4 p-6 border border-[#2d2f33] relative">
            <div class="flex justify-between items-center mb-4 border-b border-[#2d2f33] pb-3">
                <h3 class="text-[20px] font-extrabold text-[#f0f2f5]">Edit Info Playlist</h3>
                <button onclick="closeEditPlaylistModal()" class="text-[#9aa1b1] hover:text-white text-2xl">&times;</button>
            </div>
            <form onsubmit="handleEditPlaylistSubmit(event)" class="space-y-4">
                <input type="hidden" id="editPlaylistId">
                <div>
                    <label class="block text-xs font-semibold text-[#9aa1b1] uppercase mb-1.5">Nama Playlist</label>
                    <input type="text" id="editPlaylistName" required placeholder="Nama playlist..." class="w-full bg-[#141415] text-[#f0f2f5] placeholder-[#53575f] text-[14px] font-semibold px-3 py-2 rounded-[8px] border border-[#2d2f33] focus:outline-none focus:border-[#0075ff]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#9aa1b1] uppercase mb-1.5">Deskripsi (Opsional)</label>
                    <textarea id="editPlaylistDesc" rows="3" placeholder="Ceritakan tentang tema playlist ini..." class="w-full bg-[#141415] text-[#f0f2f5] placeholder-[#53575f] text-[14px] font-semibold px-3 py-2 rounded-[8px] border border-[#2d2f33] focus:outline-none focus:border-[#0075ff] resize-none"></textarea>
                </div>
                <div class="flex gap-2">
                    <button type="button" onclick="closeEditPlaylistModal()" class="flex-1 py-2 px-3 bg-[#141415] hover:bg-[#383b42] text-[#f0f2f5] border border-[#2d2f33] rounded-[12px] text-[14px] font-semibold">Batal</button>
                    <button type="submit" class="flex-1 py-2 px-3 bg-[#00b24b] hover:bg-[#00c853] text-white font-semibold rounded-[10px] text-[14px]">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== MODAL: CROP GAMBAR PLAYLIST (CROPPER.JS) ==================== -->
    <div id="cropPlaylistImageModal" class="modal" onclick="if(event.target === this) closeCropPlaylistModal()">
        <div class="ex-modal-card bg-[#2e3035] rounded-[16px] max-w-lg w-full mx-4 p-6 border border-[#2d2f33] relative">
            <div class="flex justify-between items-center mb-4 border-b border-[#2d2f33] pb-3">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-[10px] bg-[#0075ff] flex items-center justify-center text-white">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2v14a2 2 0 0 0 2 2h14"/><path d="M18 22V8a2 2 0 0 0-2-2H2"/></svg>
                    </span>
                    <div>
                        <h3 class="text-lg font-extrabold text-[#f0f2f5] leading-tight">Sesuaikan & Crop Sampul Playlist</h3>
                        <p class="text-[11px] text-[#9aa1b1]">Geser dan perbesar area gambar persegi (1:1) sesuai keinginan Anda</p>
                    </div>
                </div>
                <button type="button" onclick="closeCropPlaylistModal()" class="text-[#9aa1b1] hover:text-white text-2xl leading-none">&times;</button>
            </div>

            <!-- Cropper Canvas Area -->
            <div class="w-full h-72 sm:h-80 bg-[#141415] rounded-[12px] overflow-hidden border border-[#2d2f33] flex items-center justify-center relative">
                <img id="cropperTargetImage" src="" alt="Preview Crop" class="max-w-full max-h-full block">
            </div>

            <!-- Crop Controls Toolbar -->
            <div class="flex items-center justify-between gap-2 mt-4 bg-[#141415] px-3 py-2 rounded-[12px] border border-[#2d2f33]">
                <div class="flex items-center gap-1.5">
                    <button type="button" onclick="cropperZoom(0.1)" title="Perbesar (Zoom In)" class="p-2 rounded-[8px] bg-[#2e3035] hover:bg-[#383b42] text-[#f0f2f5] border border-[#2d2f33] transition-colors">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" x2="16.65" y1="21" y2="16.65"/><line x1="11" x2="11" y1="8" y2="14"/><line x1="8" x2="14" y1="11" y2="11"/></svg>
                    </button>
                    <button type="button" onclick="cropperZoom(-0.1)" title="Perkecil (Zoom Out)" class="p-2 rounded-[8px] bg-[#2e3035] hover:bg-[#383b42] text-[#f0f2f5] border border-[#2d2f33] transition-colors">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" x2="16.65" y1="21" y2="16.65"/><line x1="8" x2="14" y1="11" y2="11"/></svg>
                    </button>
                    <button type="button" onclick="cropperRotate(-90)" title="Putar Kiri 90°" class="p-2 rounded-[8px] bg-[#2e3035] hover:bg-[#383b42] text-[#f0f2f5] border border-[#2d2f33] transition-colors">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                    </button>
                    <button type="button" onclick="cropperRotate(90)" title="Putar Kanan 90°" class="p-2 rounded-[8px] bg-[#2e3035] hover:bg-[#383b42] text-[#f0f2f5] border border-[#2d2f33] transition-colors">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/></svg>
                    </button>
                    <button type="button" onclick="cropperReset()" title="Reset Posisi" class="px-2.5 py-1.5 rounded-[8px] bg-[#2e3035] hover:bg-[#383b42] text-[#f0f2f5] border border-[#2d2f33] text-xs font-semibold transition-colors">
                        Reset
                    </button>
                </div>
                <button type="button" onclick="triggerPlaylistImageUpload()" class="px-3 py-1.5 rounded-[8px] bg-[#0075ff] hover:bg-[#0062d6] text-white text-xs font-semibold transition-colors inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
                    Pilih File Lain
                </button>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-2.5 mt-5">
                <button type="button" onclick="closeCropPlaylistModal()" class="flex-1 py-2.5 px-3 bg-[#141415] hover:bg-[#383b42] text-[#f0f2f5] border border-[#2d2f33] rounded-[12px] text-[14px] font-semibold transition-colors">
                    Batal
                </button>
                <button type="button" id="saveCroppedPlaylistBtn" onclick="saveCroppedPlaylistImage()" class="flex-1 py-2.5 px-3 bg-[#00b24b] hover:bg-[#00c853] text-white font-semibold rounded-[10px] text-[14px] transition-colors">
                    Potong & Simpan Gambar
                </button>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL: EDIT REVIEW ==================== -->
    <div id="editReviewModal" class="modal">
        <div class="ex-modal-card bg-[#2e3035] rounded-[16px] max-w-md w-full mx-4 p-6 border border-[#2d2f33] relative">
            <div class="flex justify-between items-center mb-4 border-b border-[#2d2f33] pb-3">
                <h3 class="text-[20px] font-extrabold text-[#f0f2f5]">Edit Ulasan Anda</h3>
                <button onclick="closeEditReviewModal()" class="text-[#9aa1b1] hover:text-white text-2xl">&times;</button>
            </div>
            <form onsubmit="handleUpdateReviewSubmit(event)" class="space-y-4">
                <input type="hidden" id="editReviewId">
                <div>
                    <label class="block text-xs font-semibold text-[#9aa1b1] uppercase mb-2">Rating</label>
                    <div class="flex items-center gap-1.5" id="editStarContainer" onmouseleave="resetEditFormRatingPreview()">
                        @for($i = 1; $i <= 5; $i++)
                            <button type="button" 
                                onclick="setEditFormRating({{ $i }})" 
                                onmouseenter="previewEditFormRating({{ $i }})" 
                                class="edit-star-btn text-2xl text-[#53575f] transition-all duration-150 transform hover:scale-125 focus:outline-none cursor-pointer select-none" 
                                data-star="{{ $i }}"
                                title="Rating {{ $i }} Bintang">★</button>
                        @endfor
                        <span id="editStarRatingLabel" class="text-xs text-[#9aa1b1] ml-2 font-semibold select-none">5 Bintang</span>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#9aa1b1] uppercase mb-1.5">Teks Ulasan</label>
                    <textarea id="editReviewText" rows="4" required class="w-full bg-[#141415] text-[#f0f2f5] text-[14px] font-semibold p-3 rounded-[8px] border border-[#2d2f33] focus:outline-none focus:border-[#0075ff] resize-none"></textarea>
                </div>
                <div class="flex gap-2">
                    <button type="button" onclick="closeEditReviewModal()" class="flex-1 py-2.5 px-3 bg-[#141415] hover:bg-[#383b42] text-[#f0f2f5] border border-[#2d2f33] rounded-[12px] text-[14px] font-semibold">Batal</button>
                    <button type="submit" class="flex-1 py-2.5 px-3 bg-[#00b24b] hover:bg-[#00c853] text-white rounded-[10px] text-[14px] font-semibold">Perbarui</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        window.songDataCache = @json(isset($allMusics) ? $allMusics->keyBy('id') : $recommended->concat($trending)->keyBy('id'));
        window.initialPlaylists = @json($playlists ?? []);
        window.initialQueue = @json($recommended->values());
    </script>
@endsection
