{{--
    Activity Item Component
    Props:
      $item  — array ['title', 'desc', 'time', 'type', 'status']
      $last  — bool, apakah item terakhir (sembunyikan garis)
--}}
@props(['item', 'last' => false])

@php
    $typeColors = [
        'booking' => ['bg' => 'bg-amber-500', 'ring' => 'ring-amber-500/30'],
        'order'   => ['bg' => 'bg-blue-500',  'ring' => 'ring-blue-500/30'],
        'alert'   => ['bg' => 'bg-red-500',   'ring' => 'ring-red-500/30'],
    ];
    $color = $typeColors[$item['type']] ?? $typeColors['order'];

    $timeAgo = '';
    if ($item['time']) {
        $diff = now()->diffInMinutes($item['time']);
        if ($diff < 60)       $timeAgo = $diff . ' MINS AGO';
        elseif ($diff < 1440) $timeAgo = round($diff/60) . ' HOURS AGO';
        else                  $timeAgo = round($diff/1440) . ' DAYS AGO';
    }
@endphp

<div class="flex gap-3 relative">

    {{-- Timeline line --}}
    @unless($last)
        <div class="absolute left-4 top-8 bottom-0 w-px bg-amber-900/20"></div>
    @endunless

    {{-- Icon --}}
    <div class="flex-shrink-0 w-8 h-8 rounded-xl {{ $color['bg'] }} ring-4 {{ $color['ring'] }}
                flex items-center justify-center z-10 mt-0.5">
        @if($item['type'] === 'booking')
            <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        @elseif($item['type'] === 'order')
            <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
        @else
            <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        @endif
    </div>

    {{-- Content --}}
    <div class="flex-1 pb-4 min-w-0">
        <p class="text-sm font-semibold text-dark-900 leading-tight">{{ $item['title'] }}</p>
        <p class="text-xs text-dark-500/70 mt-0.5 leading-relaxed">{{ $item['desc'] }}</p>
        <p class="text-[10px] font-semibold tracking-wider text-dark-500/40 mt-1.5 uppercase">{{ $timeAgo }}</p>
    </div>

</div>
