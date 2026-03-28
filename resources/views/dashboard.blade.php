@extends('layouts.app')

@section('title', 'الرئيسية')

@php
    $pageTitle = '';
    $breadcrumbs = [['label' => 'الرئيسية', 'url' => route('dashboard')]];
@endphp

@section('content')

{{-- ── Welcome greeting ────────────────────────────────────────── --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-foreground">
            مرحباً، {{ auth()->user()->name }} 👋
        </h2>
        <p class="text-sm text-muted-foreground mt-1">
            إليك نظرة عامة على مساحتك التخزينية
        </p>
    </div>
    {{-- Date display --}}
    <div class="text-sm text-muted-foreground text-left sm:text-right" x-data="liveClock()" x-init="init()">
        <div class="font-medium text-foreground" x-text="date">--/--/----</div>
        <div class="text-xs" x-text="time">--:--</div>
    </div>
</div>

{{-- ── Quick Actions grid ───────────────────────────────────────── --}}
<section class="mb-6">
    <h3 class="text-sm font-semibold text-muted-foreground mb-3 uppercase tracking-wider">إجراءات سريعة</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">

        @php
            $quickActions = [
                ['route' => 'upload.index',    'icon' => 'upload',   'label' => 'رفع ملف',    'color' => 'bg-blue-50 dark:bg-blue-900/10 text-blue-600'],
                ['route' => 'files.index',     'icon' => 'folder',   'label' => 'ملفاتي',     'color' => 'bg-yellow-50 dark:bg-yellow-900/10 text-yellow-600'],
                ['route' => 'search.index',    'icon' => 'search',   'label' => 'بحث',        'color' => 'bg-purple-50 dark:bg-purple-900/10 text-purple-600'],
                ['route' => 'shared.index',    'icon' => 'share-2',  'label' => 'المشاركة',   'color' => 'bg-green-50 dark:bg-green-900/10 text-green-600'],
            ];
        @endphp

        @foreach($quickActions as $action)
        <a
            href="{{ route($action['route']) }}"
            class="flex flex-col items-center gap-2 p-4 rounded-xl border border-border bg-card
                   hover:shadow-md hover:border-primary/20 transition-all duration-200 group"
        >
            <div class="{{ $action['color'] }} w-10 h-10 rounded-xl flex items-center justify-center
                        group-hover:scale-110 transition-transform duration-200">
                <i data-lucide="{{ $action['icon'] }}" class="w-5 h-5"></i>
            </div>
            <span class="text-xs font-medium text-foreground">{{ $action['label'] }}</span>
        </a>
        @endforeach
    </div>
</section>

{{-- ── Storage + Stats ─────────────────────────────────────────── --}}
<section class="mb-6">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 sm:gap-6">
        {{-- Storage circle: takes 3/4 --}}
        <div class="lg:col-span-3">
            <x-storage-stats
                :used="$storageUsed ?? '0 GB'"
                :available="$storageAvailable ?? '0 GB'"
                :total="$storageTotal ?? '0 GB'"
                :percentage="$storagePercent ?? 0"
            />
        </div>
        {{-- Stats overview: takes 1/4 --}}
        <div class="lg:col-span-1">
            <x-stats-overview
                :total-files="$totalFiles ?? 0"
                :total-folders="$totalFolders ?? 0"
                :total-shared="$totalShared ?? 0"
                :total-trash="$totalTrash ?? 0"
            />
        </div>
    </div>
</section>

{{-- ── Recent Files ─────────────────────────────────────────────── --}}
<section>
    <div class="flex items-center justify-between mb-3">
        <h3 class="font-semibold text-foreground">الملفات الأخيرة</h3>
        <a href="{{ route('files.index') }}" class="text-xs text-primary hover:underline">عرض الكل</a>
    </div>

    @if(isset($recentFiles) && $recentFiles->count() > 0)
    <div class="card p-0 overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-border bg-secondary/50">
                    <th class="text-right text-xs font-medium text-muted-foreground px-4 py-3">الاسم</th>
                    <th class="text-right text-xs font-medium text-muted-foreground px-4 py-3 hidden sm:table-cell">الحجم</th>
                    <th class="text-right text-xs font-medium text-muted-foreground px-4 py-3 hidden md:table-cell">التاريخ</th>
                    <th class="w-10"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @foreach($recentFiles as $file)
                <tr class="hover:bg-accent/50 transition-colors group">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-secondary flex items-center justify-center shrink-0">
                                <i data-lucide="file" class="w-3.5 h-3.5 text-muted-foreground"></i>
                            </div>
                            <span class="font-medium text-foreground truncate max-w-[200px]">{{ $file->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-muted-foreground hidden sm:table-cell">{{ $file->size }}</td>
                    <td class="px-4 py-3 text-muted-foreground hidden md:table-cell">{{ $file->created_at->diffForHumans() }}</td>
                    <td class="px-4 py-3">
                        <a href="{{ route('files.download', $file->id) }}"
                           class="btn-ghost btn-icon h-7 w-7 rounded-md opacity-0 group-hover:opacity-100 transition-opacity">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="card flex flex-col items-center justify-center py-12 text-center">
        <div class="w-12 h-12 rounded-xl bg-secondary flex items-center justify-center mb-3">
            <i data-lucide="file-x" class="w-6 h-6 text-muted-foreground"></i>
        </div>
        <p class="text-sm font-medium text-foreground mb-1">لا توجد ملفات بعد</p>
        <p class="text-xs text-muted-foreground mb-4">ابدأ برفع ملفاتك الأولى</p>
        <a href="{{ route('upload.index') }}" class="btn-default btn-sm">
            <i data-lucide="upload" class="w-3.5 h-3.5"></i>
            رفع الملفات
        </a>
    </div>
    @endif
</section>

@endsection
