{{-- Kalci, maskot Pelari Kalcer: pelari mungil dengan ikat kepala dan nomor dada.
     Pakai: @include('partials.mascot', ['say' => '...', 'class' => 'w-28', 'bubbleId' => 'x', 'flip' => true]) --}}
@once
    <style>
        @keyframes k-bob-idle { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-3px); } }
        @keyframes k-bob-walk { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-7px); } }
        @keyframes k-leg-idle { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-2px); } }
        @keyframes k-leg-walk { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-11px); } }
        @keyframes k-arm-idle { 0%, 100% { transform: rotate(5deg); } 50% { transform: rotate(-5deg); } }
        @keyframes k-arm-walk { 0%, 100% { transform: rotate(32deg); } 50% { transform: rotate(-32deg); } }
        @keyframes k-blink { 0%, 92%, 100% { transform: scaleY(1); } 96% { transform: scaleY(.08); } }
        @keyframes k-shadow { 0%, 100% { transform: scaleX(1); opacity: .2; } 50% { transform: scaleX(.85); opacity: .12; } }
        .k-bob { animation: k-bob-idle 2.4s ease-in-out infinite; }
        .k-leg-l { animation: k-leg-idle 2.4s ease-in-out infinite; }
        .k-leg-r { animation: k-leg-idle 2.4s ease-in-out -1.2s infinite; }
        .k-arm-l { animation: k-arm-idle 2.4s ease-in-out infinite; transform-origin: 28px 84px; }
        .k-arm-r { animation: k-arm-idle 2.4s ease-in-out -1.2s infinite; transform-origin: 92px 84px; }
        .k-eye { animation: k-blink 4.5s infinite; transform-origin: center; transform-box: fill-box; }
        .k-shadow { animation: k-shadow 2.4s ease-in-out infinite; transform-origin: center; transform-box: fill-box; }
        .walking .k-bob { animation: k-bob-walk .46s ease-in-out infinite; }
        .walking .k-leg-l { animation: k-leg-walk .46s ease-in-out infinite; }
        .walking .k-leg-r { animation: k-leg-walk .46s ease-in-out -.23s infinite; }
        .walking .k-arm-l { animation: k-arm-walk .46s ease-in-out infinite; }
        .walking .k-arm-r { animation: k-arm-walk .46s ease-in-out -.23s infinite; }
        .walking .k-shadow { animation-duration: .46s; }
        @media (prefers-reduced-motion: reduce) { .k-bob, .k-leg-l, .k-leg-r, .k-arm-l, .k-arm-r, .k-eye, .k-shadow, .walking .k-bob, .walking .k-leg-l, .walking .k-leg-r, .walking .k-arm-l, .walking .k-arm-r { animation: none; } }
    </style>
@endonce

<figure class="flex items-end gap-3 {{ !empty($flip) ? 'flex-row-reverse' : '' }} {{ $wrap ?? '' }}" aria-label="Kalci, maskot Pelari Kalcer">
    <svg viewBox="0 0 120 166" class="shrink-0 {{ $class ?? 'w-28' }}" role="img" aria-label="Kalci, pelari mungil yang tersenyum">
        <ellipse class="k-shadow" cx="60" cy="160" rx="34" ry="5" fill="#34200F"/>

        {{-- kaki + sepatu --}}
        <g class="k-leg-l">
            <rect x="38" y="118" width="14" height="24" rx="6" fill="#FFF4B8" stroke="#34200F" stroke-width="4"/>
            <path d="M31 150v-6c0-4 3-6 7-6h14c4 0 7 3 7 7v5z" fill="#FF8A1F" stroke="#34200F" stroke-width="4" stroke-linejoin="round"/>
            <path d="M31 152h28" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round"/>
        </g>
        <g class="k-leg-r">
            <rect x="68" y="118" width="14" height="24" rx="6" fill="#FFF4B8" stroke="#34200F" stroke-width="4"/>
            <path d="M61 150v-6c0-4 3-6 7-6h14c4 0 7 3 7 7v5z" fill="#FF8A1F" stroke="#34200F" stroke-width="4" stroke-linejoin="round"/>
            <path d="M61 152h28" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round"/>
        </g>

        <g class="k-bob">
            {{-- lengan --}}
            <g class="k-arm-l"><rect x="14" y="82" width="14" height="30" rx="7" fill="#FFD93D" stroke="#34200F" stroke-width="4"/></g>
            <g class="k-arm-r"><rect x="92" y="82" width="14" height="30" rx="7" fill="#FFD93D" stroke="#34200F" stroke-width="4"/></g>

            {{-- badan --}}
            <rect x="24" y="36" width="72" height="88" rx="20" fill="#FFD93D" stroke="#34200F" stroke-width="5"/>

            {{-- ikat kepala --}}
            <rect x="24" y="44" width="72" height="14" fill="#FF8A1F" stroke="#34200F" stroke-width="4"/>
            <path d="M24 51l-12-5v14z" fill="#FF8A1F" stroke="#34200F" stroke-width="3.5" stroke-linejoin="round"/>

            {{-- wajah --}}
            <g class="k-eye"><ellipse cx="46" cy="76" rx="8.5" ry="10.5" fill="#FFFFFF" stroke="#34200F" stroke-width="3.5"/><ellipse cx="48.5" cy="78" rx="4.2" ry="5.2" fill="#34200F"/></g>
            <g class="k-eye"><ellipse cx="74" cy="76" rx="8.5" ry="10.5" fill="#FFFFFF" stroke="#34200F" stroke-width="3.5"/><ellipse cx="76.5" cy="78" rx="4.2" ry="5.2" fill="#34200F"/></g>
            <path d="M52 94q8 8 16 0" fill="none" stroke="#34200F" stroke-width="4" stroke-linecap="round"/>
            <ellipse cx="36" cy="92" rx="5" ry="3.5" fill="#D94F00" opacity=".35"/>
            <ellipse cx="84" cy="92" rx="5" ry="3.5" fill="#D94F00" opacity=".35"/>

            {{-- nomor dada --}}
            <rect x="42" y="102" width="36" height="16" rx="3" fill="#FFFFFF" stroke="#34200F" stroke-width="3"/>
            <text x="60" y="116" text-anchor="middle" font-family="Nunito, sans-serif" font-weight="800" font-size="14" fill="#D94F00">K</text>
        </g>
    </svg>

    @if (isset($say) || !empty($bubbleId))
        <figcaption @if (!empty($bubbleId)) id="{{ $bubbleId }}" @endif class="relative mb-12 w-max max-w-[13rem] rounded-xl bg-white px-4 py-3 text-sm font-bold leading-snug text-ink shadow-lg shadow-ink/10 ring-1 ring-ink/5">
            <span class="kalci-text">{{ $say ?? '' }}</span>
            @if (!empty($flip))
                <span class="absolute -right-1.5 bottom-4 h-3 w-3 rotate-45 bg-white" style="clip-path: polygon(100% 0, 100% 100%, 0 100%)" aria-hidden="true"></span>
            @else
                <span class="absolute -left-1.5 bottom-4 h-3 w-3 rotate-45 bg-white ring-1 ring-ink/5" style="clip-path: polygon(0 0, 0 100%, 100% 100%)" aria-hidden="true"></span>
            @endif
        </figcaption>
    @endif
</figure>
