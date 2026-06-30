@php
    $org = $organization_name ?? 'Organización';
    $name = trim(($first_name ?? '').' '.($last_name ?? '')) ?: 'Nombre completo';
    $rango = $rank ?? '';
    $title = $job_title ?? 'Puesto';
    $dept = $department ?? '';
    $eid = $employee_id ?? '';
    $mail = $email ?? '';
    $tel = $phone ?? '';
    $photoUrl = $photo_url ?? null;
    $isVertical = ($orientation ?? 'horizontal') === 'vertical';
    $bgColor = $bg_color ?? '#111827';
    $bgImage = $bg_image_url ?? null;
    $bgSize = $bg_image_size ?? 'cover';
    $textColor = $text_color ?? '#ffffff';
    $fontFamily = $font_family ?? 'sans-serif';
    $size = $card_size ?? 'cr80';

    $sizes = [
        'cr80' => ['w' => '340px', 'ratio' => '1.585'],
        'cr79' => ['w' => '330px', 'ratio' => '1.645'],
        'cr100' => ['w' => '390px', 'ratio' => '1.470'],
        'business' => ['w' => '360px', 'ratio' => '1.654'],
    ];

    $currentSize = $sizes[$size] ?? $sizes['cr80'];
    $width = $currentSize['w'];
    $ratio = $currentSize['ratio'];
    $bgOpacity = ($bg_opacity ?? 100) / 100;
    $bgPosX = ($bg_pos_x ?? 50).'%';
    $bgPosY = ($bg_pos_y ?? 50).'%';

    $baseStyles = "background-color: {$bgColor}; color: {$textColor}; font-family: {$fontFamily};";
    $bgImageStyles = "";
    if ($bgImage) {
        $bgImageStyles = "background-image: url('{$bgImage}'); background-size: {$bgSize}; background-repeat: no-repeat; background-position: {$bgPosX} {$bgPosY}; opacity: {$bgOpacity};";
    }
@endphp

<div class="mx-auto relative overflow-hidden rounded-2xl shadow-2xl ring-1 ring-white/10 transition-all duration-300" 
     style="{{ $baseStyles }} {{ $isVertical ? "aspect-ratio: 1 / {$ratio}; width: calc({$width} * 0.8);" : "aspect-ratio: {$ratio} / 1; width: {$width};" }}">
    
    @if($bgImage)
        <div class="absolute inset-0 pointer-events-none" style="{{ $bgImageStyles }}"></div>
    @endif

    <div class="relative h-full w-full @if(!$bgImage) @if($template === 'corporate') bg-gradient-to-br from-slate-900/50 via-slate-900/80 to-indigo-950/90 @elseif($template === 'minimal') bg-white text-zinc-900 @elseif($template === 'health') bg-gradient-to-br from-emerald-900/80 to-teal-950/90 @elseif($template === 'military_modern') bg-zinc-950/80 @elseif($template === 'military_gold') bg-gradient-to-br from-stone-900 via-stone-900 to-amber-950/40 @else bg-gradient-to-b from-violet-900/50 to-zinc-950/90 @endif @endif">
        
        @if($template === 'military_gold')
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-amber-600 via-yellow-400 to-amber-600"></div>
        @elseif($template === 'military_modern')
            <div class="absolute inset-0 border-4 border-emerald-900/20"></div>
        @endif

        <div class="flex h-full flex-col p-5">
            {{-- Header --}}
            <div class="flex @if($isVertical) flex-col items-center text-center @else items-start justify-between @endif gap-3">
                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-widest @if($template === 'minimal') text-zinc-400 @elseif($template === 'military_gold') text-amber-400 @else text-indigo-300/80 @endif">{{ $org }}</p>
                    @if($rango)
                        <p class="mt-1 text-[9px] font-bold uppercase text-white/60 tracking-tighter">{{ $rango }}</p>
                    @endif
                    <h2 class="mt-0.5 @if($isVertical) text-lg @else text-xl @endif font-bold leading-tight @if($template === 'minimal') text-zinc-900 @else text-white @endif">{{ $name }}</h2>
                    <p class="text-sm @if($template === 'minimal') text-zinc-500 @elseif($template === 'military_gold') text-amber-200/70 @else text-white/70 @endif">{{ $title }}</p>
                </div>
                
                <div class="@if($isVertical) h-24 w-24 mt-2 @else h-16 w-16 @endif shrink-0 overflow-hidden rounded-xl border-2 @if($template === 'minimal') border-zinc-200 bg-zinc-100 @elseif($template === 'military_gold') border-amber-500/50 bg-stone-800 @else border-white/20 bg-white/5 @endif shadow-inner">
                    @if($photoUrl)
                        <img src="{{ $photoUrl }}" alt="" class="h-full w-full object-cover" />
                    @else
                        <div class="flex h-full w-full items-center justify-center text-2xl opacity-20">?</div>
                    @endif
                </div>
            </div>

            {{-- Footer / Data --}}
            <div class="mt-auto @if($isVertical) text-center @endif">
                <div class="grid @if($isVertical) grid-cols-1 gap-1 @else grid-cols-2 gap-2 border-t border-white/10 pt-3 @endif text-[11px] @if($template === 'minimal') text-zinc-500 border-zinc-200 @elseif($template === 'military_gold') text-amber-100/60 @else text-white/60 @endif">
                    @if($dept)<span class="@if(!$isVertical) col-span-2 @endif font-medium">{{ $dept }}</span>@endif
                    @if($eid)<span>ID: {{ $eid }}</span>@endif
                    @if($mail)<span class="truncate">{{ $mail }}</span>@endif
                    @if($tel)<span class="@if(!$isVertical) col-span-2 @endif">{{ $tel }}</span>@endif
                </div>
            </div>
        </div>
    </div>
</div>

