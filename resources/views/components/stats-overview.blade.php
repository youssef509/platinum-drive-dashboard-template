{{--
    Stats Overview Card — totals summary
    Props:
      $totalFiles   — int
      $totalFolders — int
      $totalShared  — int
      $totalTrash   — int
--}}
@props([
    'totalFiles'   => 0,
    'totalFolders' => 0,
    'totalShared'  => 0,
    'totalTrash'   => 0,
])

<div class="card h-full flex flex-col gap-3">
    <div class="flex items-center gap-2 mb-1">
        <i data-lucide="trending-up" class="w-5 h-5 text-muted-foreground"></i>
        <h3 class="font-semibold text-foreground">الإحصاءات</h3>
    </div>

    <div class="flex items-center justify-between py-2.5 px-3 rounded-lg bg-secondary">
        <div class="flex items-center gap-2">
            <div class="w-7 h-7 rounded-lg bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center">
                <i data-lucide="file" class="w-3.5 h-3.5 text-blue-500"></i>
            </div>
            <span class="text-sm text-foreground">الملفات</span>
        </div>
        <span class="text-sm font-bold text-foreground">{{ number_format($totalFiles) }}</span>
    </div>

    <div class="flex items-center justify-between py-2.5 px-3 rounded-lg bg-secondary">
        <div class="flex items-center gap-2">
            <div class="w-7 h-7 rounded-lg bg-yellow-100 dark:bg-yellow-900/20 flex items-center justify-center">
                <i data-lucide="folder" class="w-3.5 h-3.5 text-yellow-500"></i>
            </div>
            <span class="text-sm text-foreground">المجلدات</span>
        </div>
        <span class="text-sm font-bold text-foreground">{{ number_format($totalFolders) }}</span>
    </div>

    <div class="flex items-center justify-between py-2.5 px-3 rounded-lg bg-secondary">
        <div class="flex items-center gap-2">
            <div class="w-7 h-7 rounded-lg bg-green-100 dark:bg-green-900/20 flex items-center justify-center">
                <i data-lucide="share-2" class="w-3.5 h-3.5 text-green-500"></i>
            </div>
            <span class="text-sm text-foreground">مشاركة</span>
        </div>
        <span class="text-sm font-bold text-foreground">{{ number_format($totalShared) }}</span>
    </div>

    <div class="flex items-center justify-between py-2.5 px-3 rounded-lg bg-secondary">
        <div class="flex items-center gap-2">
            <div class="w-7 h-7 rounded-lg bg-red-100 dark:bg-red-900/20 flex items-center justify-center">
                <i data-lucide="trash-2" class="w-3.5 h-3.5 text-red-500"></i>
            </div>
            <span class="text-sm text-foreground">المحذوفات</span>
        </div>
        <span class="text-sm font-bold text-foreground">{{ number_format($totalTrash) }}</span>
    </div>
</div>
