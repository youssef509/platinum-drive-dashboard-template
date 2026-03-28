@extends('layouts.app')

@section('title', 'لوحة الإدارة')

@php
    $breadcrumbs = [
        ['label' => 'الرئيسية', 'url' => route('dashboard')],
        ['label' => 'لوحة الإدارة', 'url' => route('admin.index')],
    ];
@endphp

@section('content')
<div x-data="{ tab: '{{ request('tab', 'dashboard') }}' }">

    <div class="flex items-center gap-3 mb-5">
        <div class="w-9 h-9 rounded-xl bg-primary/10 flex items-center justify-center">
            <i data-lucide="shield" class="w-5 h-5 text-primary"></i>
        </div>
        <h2 class="text-xl font-bold text-foreground">لوحة الإدارة</h2>
    </div>

    {{-- Tabs --}}
    <div class="flex flex-wrap border-b border-border mb-6 gap-0">
        @foreach(['dashboard' => ['icon' => 'layout-dashboard', 'label' => 'لوحة التحكم'],
                  'users'     => ['icon' => 'users',            'label' => 'المستخدمون'],
                  'filetypes' => ['icon' => 'file-type',        'label' => 'أنواع الملفات'],
                  'system'    => ['icon' => 'settings',         'label' => 'إعدادات النظام']] as $key => $item)
        <button
            @click="tab = '{{ $key }}'"
            :class="tab === '{{ $key }}' ? 'border-b-2 border-primary text-primary font-semibold' : 'text-muted-foreground hover:text-foreground'"
            class="flex items-center gap-1.5 px-4 py-2.5 text-sm transition-colors"
        >
            <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4"></i>
            <span>{{ $item['label'] }}</span>
        </button>
        @endforeach
    </div>

    {{-- ── Tab 1: Dashboard ─────────────────────────────────── --}}
    <div x-show="tab === 'dashboard'">
        {{-- Stat cards --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-6">
            @php
                $adminStats = [
                    ['icon' => 'users',      'label' => 'المستخدمون',       'value' => $totalUsers ?? 0,      'color' => 'text-blue-500', 'bg' => 'bg-blue-50 dark:bg-blue-900/10'],
                    ['icon' => 'user-check', 'label' => 'نشطون',            'value' => $activeUsers ?? 0,     'color' => 'text-green-500','bg' => 'bg-green-50 dark:bg-green-900/10'],
                    ['icon' => 'user-x',     'label' => 'معطّلون',          'value' => $inactiveUsers ?? 0,   'color' => 'text-red-500',  'bg' => 'bg-red-50 dark:bg-red-900/10'],
                    ['icon' => 'file',       'label' => 'الملفات',          'value' => $totalFiles ?? 0,      'color' => 'text-purple-500','bg' => 'bg-purple-50 dark:bg-purple-900/10'],
                    ['icon' => 'hard-drive', 'label' => 'التخزين المستخدم', 'value' => $totalStorage ?? '0', 'color' => 'text-orange-500','bg' => 'bg-orange-50 dark:bg-orange-900/10'],
                ];
            @endphp
            @foreach($adminStats as $stat)
            <div class="card flex items-center gap-3">
                <div class="w-9 h-9 {{ $stat['bg'] }} rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="{{ $stat['icon'] }}" class="w-4 h-4 {{ $stat['color'] }}"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-lg font-bold text-foreground truncate">{{ $stat['value'] }}</div>
                    <div class="text-xs text-muted-foreground">{{ $stat['label'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- ── Tab 2: Users Management ──────────────────────────── --}}
    <div x-show="tab === 'users'" x-cloak>
        {{-- Search + filter bar --}}
        <div class="flex flex-wrap items-center gap-2 mb-4">
            <div class="relative flex-1 min-w-[200px] max-w-xs">
                <i data-lucide="search" class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground"></i>
                <input type="text" placeholder="بحث عن مستخدم..." class="form-input pr-9 h-8 text-xs"
                       name="search" value="{{ request('search') }}" />
            </div>
            <select class="form-input h-8 text-xs py-0" name="role">
                <option value="">جميع الأدوار</option>
                <option value="admin">مسؤول</option>
                <option value="user">مستخدم</option>
            </select>
            <select class="form-input h-8 text-xs py-0" name="status">
                <option value="">جميع الحالات</option>
                <option value="active">نشط</option>
                <option value="inactive">معطّل</option>
            </select>
        </div>

        <div class="card p-0 overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-border bg-secondary/50">
                        <th class="text-right text-xs font-medium text-muted-foreground px-4 py-3">المستخدم</th>
                        <th class="text-right text-xs font-medium text-muted-foreground px-4 py-3 hidden md:table-cell">البريد</th>
                        <th class="text-right text-xs font-medium text-muted-foreground px-4 py-3">الدور</th>
                        <th class="text-right text-xs font-medium text-muted-foreground px-4 py-3">الحالة</th>
                        <th class="text-right text-xs font-medium text-muted-foreground px-4 py-3 hidden sm:table-cell">انضم</th>
                        <th class="text-right text-xs font-medium text-muted-foreground px-4 py-3">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($users ?? [] as $u)
                    <tr class="hover:bg-accent/50 transition-colors">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-primary/20 flex items-center justify-center shrink-0">
                                    <span class="text-xs font-bold text-primary">{{ strtoupper(substr($u->name, 0, 1)) }}</span>
                                </div>
                                <span class="font-medium text-foreground">{{ $u->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-muted-foreground text-xs hidden md:table-cell" dir="ltr">{{ $u->email }}</td>
                        <td class="px-4 py-3">
                            <x-badge :type="$u->role === 'admin' ? 'info' : 'default'" :label="$u->role === 'admin' ? 'مسؤول' : 'مستخدم'" />
                        </td>
                        <td class="px-4 py-3">
                            <x-badge :type="$u->active ? 'success' : 'destructive'" :label="$u->active ? 'نشط' : 'معطّل'" />
                        </td>
                        <td class="px-4 py-3 text-xs text-muted-foreground hidden sm:table-cell">
                            {{ $u->created_at->format('d/m/Y') }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-1" x-data="{ open: false }" @click.outside="open = false">
                                <button @click="open = !open" class="btn-ghost btn-icon h-7 w-7 rounded-md">
                                    <i data-lucide="more-vertical" class="w-3.5 h-3.5"></i>
                                </button>
                                <div
                                    x-show="open"
                                    x-transition
                                    class="absolute bg-card border border-border rounded-lg shadow-lg z-30 py-1 w-40"
                                    x-cloak
                                >
                                    <form method="POST" action="{{ route('admin.users.toggle', $u->id) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="flex items-center gap-2 w-full px-3 py-2 text-xs text-foreground hover:bg-accent">
                                            <i data-lucide="{{ $u->active ? 'user-x' : 'user-check' }}" class="w-3.5 h-3.5"></i>
                                            {{ $u->active ? 'تعطيل الحساب' : 'تفعيل الحساب' }}
                                        </button>
                                    </form>
                                    <button
                                        @click="$dispatch('open-modal', 'delete-user-{{ $u->id }}'); open = false"
                                        class="flex items-center gap-2 w-full px-3 py-2 text-xs text-destructive hover:bg-destructive/10"
                                    >
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        حذف المستخدم
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @push('modals')
                    <x-confirm-dialog
                        :id="'delete-user-' . $u->id"
                        title="حذف المستخدم"
                        :description="'سيتم حذف مستخدم \'' . $u->name . '\' وجميع ملفاته نهائياً. هل أنت متأكد؟'"
                        action-label="حذف المستخدم"
                        :form-action="route('admin.users.destroy', $u->id)"
                        method="DELETE"
                    />
                    @endpush
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-sm text-muted-foreground">
                            لا يوجد مستخدمون
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($users) && $users->hasPages())
        <div class="mt-4">{{ $users->links() }}</div>
        @endif
    </div>

    {{-- ── Tab 3: File Types Management ────────────────────── --}}
    <div x-show="tab === 'filetypes'" x-cloak>
        <div class="grid md:grid-cols-2 gap-6">
            {{-- Add new type --}}
            <div class="card">
                <h3 class="font-semibold text-foreground mb-4">إضافة نوع ملف مسموح</h3>
                <form method="POST" action="{{ route('admin.filetypes.store') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="form-label">الامتداد (مثال: pdf, jpg)</label>
                        <input type="text" name="extension" class="form-input" placeholder="pdf" dir="ltr" required />
                    </div>
                    <div>
                        <label class="form-label">MIME Type</label>
                        <input type="text" name="mime_type" class="form-input" placeholder="application/pdf" dir="ltr" />
                    </div>
                    <button type="submit" class="btn-default btn-sm gap-1">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        إضافة
                    </button>
                </form>
            </div>
            {{-- Current types --}}
            <div class="card">
                <h3 class="font-semibold text-foreground mb-4">الأنواع المسموح بها</h3>
                <div class="flex flex-wrap gap-2">
                    @forelse($fileTypes ?? [] as $ft)
                    <div class="flex items-center gap-1 badge-default pr-1">
                        <span class="text-xs font-mono">.{{ $ft->extension }}</span>
                        <form method="POST" action="{{ route('admin.filetypes.destroy', $ft->id) }}" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-muted-foreground hover:text-destructive ml-0.5">
                                <i data-lucide="x" class="w-3 h-3"></i>
                            </button>
                        </form>
                    </div>
                    @empty
                    <p class="text-sm text-muted-foreground">لا توجد أنواع مسموح بها</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- ── Tab 4: System Settings ───────────────────────────── --}}
    <div x-show="tab === 'system'" x-cloak>
        <form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-xl space-y-5">
            @csrf @method('PATCH')

            <div class="card space-y-4">
                <h3 class="font-semibold text-foreground border-b border-border pb-3">إعدادات التطبيق</h3>
                <div>
                    <label class="form-label">اسم التطبيق</label>
                    <input type="text" name="app_name" value="{{ $settings->app_name ?? 'Platinum Drive' }}" class="form-input" />
                </div>
                <div>
                    <label class="form-label">وصف التطبيق</label>
                    <textarea name="app_description" rows="2" class="form-input">{{ $settings->app_description ?? '' }}</textarea>
                </div>
            </div>

            <div class="card space-y-4">
                <h3 class="font-semibold text-foreground border-b border-border pb-3">خيارات النظام</h3>
                @foreach([
                    ['key' => 'registration_enabled', 'label' => 'السماح بالتسجيل الجديد'],
                    ['key' => 'require_2fa',           'label' => 'إلزامية التحقق الثنائي (2FA)'],
                    ['key' => 'maintenance_mode',      'label' => 'وضع الصيانة'],
                ] as $toggle)
                <div class="flex items-center justify-between">
                    <span class="text-sm text-foreground">{{ $toggle['label'] }}</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="{{ $toggle['key'] }}" value="1"
                               class="sr-only peer"
                               {{ ($settings->{$toggle['key']} ?? false) ? 'checked' : '' }} />
                        <div class="w-10 h-5 bg-secondary rounded-full peer
                                    peer-checked:bg-primary transition-colors relative">
                            <div class="absolute top-0.5 right-0.5 peer-checked:right-auto peer-checked:left-0.5
                                        w-4 h-4 bg-white rounded-full shadow transition-all"></div>
                        </div>
                    </label>
                </div>
                @endforeach
                <div>
                    <label class="form-label">الحد الأقصى لحجم الملف (MB)</label>
                    <input type="number" name="max_file_size_mb" min="1"
                           value="{{ $settings->max_file_size_mb ?? 100 }}" class="form-input w-32" />
                </div>
            </div>

            <button type="submit" class="btn-default gap-2">
                <i data-lucide="save" class="w-4 h-4"></i>
                حفظ الإعدادات
            </button>
        </form>
    </div>

</div>
@endsection
