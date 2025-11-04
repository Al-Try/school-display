<div 
    class="h-screen w-screen flex flex-col bg-gradient-to-br from-indigo-900 via-purple-800 to-orange-500 text-white overflow-hidden"
    wire:poll.10s="loadData"
>
    {{-- HEADER ORGANIZATION --}}
    <div class="flex justify-between items-center px-6 py-3 bg-black/40">
        <div class="flex items-center space-x-3">
            @if($organizations->isNotEmpty())
                <img src="{{ asset('storage/' . $organizations->first()->logo_path) }}" alt="Logo" class="h-12 w-12 rounded-full border border-white shadow-lg">
            @endif
            <h1 class="text-2xl font-bold uppercase tracking-wide">
                {{ $organizations->first()->name ?? 'Nama Sekolah' }}
            </h1>
        </div>
        <div class="text-right text-sm">
            <div>{{ now()->format('l, d F Y') }}</div>
            <div id="clock" class="text-xl font-semibold"></div>
        </div>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="flex-grow flex items-center justify-center relative">

        {{-- Announcement Section --}}
        @if($announcements->isNotEmpty())
        <div 
            key="announcement-{{ $currentAnnouncementIndex }}" 
            class="absolute inset-0 flex flex-col justify-center items-center text-center px-16 transition-all duration-700"
        >
            <h2 class="text-4xl font-bold mb-4 drop-shadow-lg">
                {{ $announcements[$currentAnnouncementIndex]->title }}
            </h2>
            <p class="text-2xl leading-relaxed bg-black/30 px-6 py-3 rounded-xl shadow-lg">
                {{ $announcements[$currentAnnouncementIndex]->content }}
            </p>
        </div>
        @endif

        {{-- Video Section --}}
        @if($videos->isNotEmpty())
        <div 
            key="video-{{ $currentVideoIndex }}" 
            class="absolute inset-0 flex items-center justify-center transition-all duration-700"
        >
            <iframe 
                width="100%" 
                height="100%" 
                src="https://www.youtube.com/embed/{{ $videos[$currentVideoIndex]->youtube_id }}?autoplay=1&mute=1&loop=1&controls=0" 
                frameborder="0" 
                allowfullscreen
            ></iframe>
        </div>
        @endif
    </div>

    {{-- RUNNING TEXT --}}
    @if($runningTexts->isNotEmpty())
    <div class="bg-black/80 py-2 text-yellow-300 font-semibold text-xl whitespace-nowrap overflow-hidden relative">
        <div class="animate-marquee inline-block">
            {{ implode(' ∘ ', $runningTexts->pluck('text')->toArray()) }}
        </div>
    </div>
    @endif

    <style>
        @keyframes marquee {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
        .animate-marquee {
            display: inline-block;
            animation: marquee 20s linear infinite;
        }
    </style>

    <script>
        setInterval(() => {
            const now = new Date();
            document.getElementById('clock').innerText =
                now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        }, 1000);
    </script>
</div>
