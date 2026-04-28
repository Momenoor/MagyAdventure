@if($announcements->count() > 0)
    <div class="bg-amber py-3 px-4 relative z-40 mt-20 overflow-hidden w-full">
        <div class="marquee-wrapper flex w-max">
            {{-- First Set --}}
            <div class="marquee-content flex animate-marquee">
                @foreach($announcements as $announcement)
                    <div class="flex items-center gap-3 pr-10 whitespace-nowrap">
                    <span class="bg-forest text-amber text-[0.6rem] font-bold px-2 py-0.5 rounded-full uppercase tracking-tighter">
                        {{ $announcement->type->label ?? $announcement->type }}
                    </span>
                        <span class="text-forest text-sm">
                        <strong>{{ $announcement->title }}:</strong>
                        {!! preg_replace('/<\/?p[^>]*>/', '', $announcement->body) !!}
                    </span>
                    </div>
                @endforeach
            </div>

            {{-- Duplicate Set for Seamless Loop --}}
            <div class="marquee-content flex animate-marquee" aria-hidden="true">
                @foreach($announcements as $announcement)
                    <div class="flex items-center gap-3 pr-10 whitespace-nowrap">
                    <span class="bg-forest text-amber text-[0.6rem] font-bold px-2 py-0.5 rounded-full uppercase tracking-tighter">
                        {{ $announcement->type->label ?? $announcement->type }}
                    </span>
                        <span class="text-forest text-sm">
                        <strong>{{ $announcement->title }}:</strong>
                        {!! preg_replace('/<\/?p[^>]*>/', '', $announcement->body) !!}
                    </span>
                    </div>
                @endforeach
            </div>
            {{-- Duplicate Set for Seamless Loop --}}
            <div class="marquee-content flex animate-marquee" aria-hidden="true">
                @foreach($announcements as $announcement)
                    <div class="flex items-center gap-3 pr-10 whitespace-nowrap">
                    <span class="bg-forest text-amber text-[0.6rem] font-bold px-2 py-0.5 rounded-full uppercase tracking-tighter">
                        {{ $announcement->type->label ?? $announcement->type }}
                    </span>
                        <span class="text-forest text-sm">
                        <strong>{{ $announcement->title }}:</strong>
                        {!! preg_replace('/<\/?p[^>]*>/', '', $announcement->body) !!}
                    </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <style>
        .animate-marquee {
            animation: marquee-scroll 30s linear infinite;
        }

        .marquee-wrapper:hover .animate-marquee {
            animation-play-state: paused;
        }

        @keyframes marquee-scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }

        /* Essential for layout stability */
        .marquee-content {
            flex-shrink: 0;
        }
    </style>
@endif
