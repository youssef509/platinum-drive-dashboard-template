{{--
    Storage Stats Card — animated SVG donut chart
    Props:
      $used       — formatted string e.g. "12 GB"
      $available  — formatted string e.g. "4 GB"
      $total      — formatted string e.g. "16 GB"
      $percentage — integer 0–100
--}}
@props([
    'used'       => '0 GB',
    'available'  => '0 GB',
    'total'      => '0 GB',
    'percentage' => 0,
])

@php
    $pct = min(100, max(0, (int) $percentage));
    $r   = 80;   // circle radius
    $cx  = 90;   $cy = 90;   // center
    $circ = round(2 * M_PI * $r, 3);   // ≈ 502.655
    $dashOffset = round($circ - ($pct / 100) * $circ, 3);

    // Color thresholds
    if ($pct <= 50)       { $color = '#22c55e'; $colorClass = 'text-green-500'; }   // green
    elseif ($pct <= 75)   { $color = '#eab308'; $colorClass = 'text-yellow-500'; }  // yellow
    elseif ($pct <= 90)   { $color = '#f97316'; $colorClass = 'text-orange-500'; }  // orange
    else                  { $color = '#ef4444'; $colorClass = 'text-red-500'; }     // red
@endphp

<div class="card h-full flex flex-col">
    <div class="flex items-center gap-2 mb-4">
        <i data-lucide="hard-drive" class="w-5 h-5 text-muted-foreground"></i>
        <h3 class="font-semibold text-foreground">المساحة التخزينية</h3>
    </div>

    {{-- SVG donut circle --}}
    <div class="flex justify-center my-2">
        <div class="relative inline-flex items-center justify-center">
            <svg width="180" height="180" viewBox="0 0 180 180" class="rotate-[-90deg]">
                {{-- Background track --}}
                <circle
                    cx="{{ $cx }}"
                    cy="{{ $cy }}"
                    r="{{ $r }}"
                    fill="none"
                    stroke="currentColor"
                    class="text-border"
                    stroke-width="14"
                />
                {{-- Progress arc --}}
                <circle
                    cx="{{ $cx }}"
                    cy="{{ $cy }}"
                    r="{{ $r }}"
                    fill="none"
                    stroke="{{ $color }}"
                    stroke-width="14"
                    stroke-linecap="round"
                    stroke-dasharray="{{ $circ }}"
                    stroke-dashoffset="{{ $dashOffset }}"
                    class="storage-circle-path"
                />
            </svg>
            {{-- Center text --}}
            <div class="absolute inset-0 flex flex-col items-center justify-center">
                <span class="text-3xl font-bold {{ $colorClass }}">{{ $pct }}%</span>
                <span class="text-xs text-muted-foreground mt-0.5">مستخدم</span>
            </div>
        </div>
    </div>

    {{-- Stats row --}}
    <div class="grid grid-cols-3 gap-2 mt-4">
        <div class="text-center p-2 rounded-lg bg-secondary">
            <div class="text-xs text-muted-foreground mb-0.5">المستخدم</div>
            <div class="text-sm font-bold text-foreground">{{ $used }}</div>
        </div>
        <div class="text-center p-2 rounded-lg bg-secondary">
            <div class="text-xs text-muted-foreground mb-0.5">المتاح</div>
            <div class="text-sm font-bold text-foreground">{{ $available }}</div>
        </div>
        <div class="text-center p-2 rounded-lg bg-secondary">
            <div class="text-xs text-muted-foreground mb-0.5">الإجمالي</div>
            <div class="text-sm font-bold text-foreground">{{ $total }}</div>
        </div>
    </div>

    {{-- Warning when > 75% --}}
    @if($pct > 75)
    <div class="alert-warning mt-4">
        <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0 mt-0.5"></i>
        <span>
            @if($pct > 90)
                مساحتك التخزينية ممتلئة تقريباً! يُرجى حذف بعض الملفات أو ترقية خطتك.
            @else
                مساحتك التخزينية تقترب من الامتلاء. فكر في إدارة ملفاتك.
            @endif
        </span>
    </div>
    @endif
</div>
