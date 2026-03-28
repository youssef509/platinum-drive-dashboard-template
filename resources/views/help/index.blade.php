@extends('layouts.app')

@section('title', 'المساعدة')

@php
    $breadcrumbs = [
        ['label' => 'الرئيسية', 'url' => route('dashboard')],
        ['label' => 'المساعدة', 'url' => route('help.index')],
    ];

    $sections = [
        ['id' => 'intro',         'icon' => 'book-open',     'title' => 'مقدمة وبدء الاستخدام'],
        ['id' => 'auth',          'icon' => 'log-in',        'title' => 'تسجيل الدخول والمصادقة'],
        ['id' => 'upload',        'icon' => 'upload-cloud',  'title' => 'رفع الملفات'],
        ['id' => 'management',    'icon' => 'folder-open',   'title' => 'إدارة الملفات'],
        ['id' => 'sharing',       'icon' => 'share-2',       'title' => 'مشاركة الملفات'],
        ['id' => 'search',        'icon' => 'search',        'title' => 'البحث'],
        ['id' => 'notifications', 'icon' => 'bell',          'title' => 'الإشعارات'],
        ['id' => 'media',         'icon' => 'play-circle',   'title' => 'معاينة الوسائط'],
        ['id' => 'profile',       'icon' => 'user',          'title' => 'إدارة الملف الشخصي'],
        ['id' => 'settings',      'icon' => 'settings',      'title' => 'الإعدادات'],
        ['id' => 'admin',         'icon' => 'shield',        'title' => 'دليل المسؤول'],
        ['id' => 'favorites',     'icon' => 'star',          'title' => 'المفضلة وسلة المهملات'],
        ['id' => 'tips',          'icon' => 'lightbulb',     'title' => 'نصائح وحيل'],
        ['id' => 'security',      'icon' => 'lock',          'title' => 'دليل الأمان'],
    ];
@endphp

@section('content')

<div class="flex flex-col lg:flex-row gap-6">

    {{-- ── Sidebar: section index ───────────────────────────── --}}
    <aside class="lg:w-56 shrink-0">
        <div class="card p-2 space-y-0.5 sticky top-20">
            <p class="section-title mb-2">محتويات الدليل</p>
            @foreach($sections as $sec)
            <a
                href="#{{ $sec['id'] }}"
                class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-muted-foreground
                       hover:bg-accent hover:text-foreground transition-colors"
            >
                <i data-lucide="{{ $sec['icon'] }}" class="w-3.5 h-3.5 shrink-0"></i>
                <span class="truncate">{{ $sec['title'] }}</span>
            </a>
            @endforeach
        </div>
    </aside>

    {{-- ── Main content ────────────────────────────────────────── --}}
    <main class="flex-1 min-w-0 space-y-8">
        <h2 class="text-xl font-bold text-foreground">مركز المساعدة</h2>

        {{-- Section: Intro --}}
        <section id="intro" class="card scroll-mt-20">
            <h3 class="text-base font-bold text-foreground flex items-center gap-2 mb-3">
                <i data-lucide="book-open" class="w-5 h-5 text-primary"></i>
                مقدمة وبدء الاستخدام
            </h3>
            <p class="text-sm text-muted-foreground leading-relaxed">
                Platinum Drive هي منصة احترافية لإدارة الملفات تتيح لك رفع ملفاتك وتنظيمها ومشاركتها بأمان.
                تدعم المنصة جميع أنواع الملفات بما فيها الصور والفيديو والمستندات والأرشيف.
            </p>
            <ul class="mt-3 space-y-1.5 text-sm text-muted-foreground list-disc list-inside">
                <li>قم بإنشاء حساب أو تسجيل الدخول إذا كان لديك حساب</li>
                <li>ارفع ملفاتك عبر صفحة "رفع الملفات"</li>
                <li>نظّم ملفاتك في مجلدات</li>
                <li>شارك الملفات مع الآخرين برابط مخصص</li>
            </ul>
        </section>

        {{-- Section: Upload --}}
        <section id="upload" class="card scroll-mt-20">
            <h3 class="text-base font-bold text-foreground flex items-center gap-2 mb-3">
                <i data-lucide="upload-cloud" class="w-5 h-5 text-primary"></i>
                رفع الملفات
            </h3>
            <p class="text-sm text-muted-foreground leading-relaxed mb-3">
                يمكنك رفع الملفات بطريقتين:
            </p>
            <ol class="space-y-2 text-sm text-muted-foreground list-decimal list-inside">
                <li><span class="font-medium text-foreground">السحب والإفلات:</span> اسحب الملفات مباشرة إلى منطقة الرفع</li>
                <li><span class="font-medium text-foreground">اختيار الملفات:</span> انقر على منطقة الرفع لفتح مستعرض الملفات</li>
            </ol>
            <div class="alert-info mt-4">
                <i data-lucide="info" class="w-4 h-4 shrink-0"></i>
                يمكنك رفع عدة ملفات في آنٍ واحد. ستظهر قائمة تقدم الرفع لكل ملف.
            </div>
        </section>

        {{-- Section: Sharing --}}
        <section id="sharing" class="card scroll-mt-20">
            <h3 class="text-base font-bold text-foreground flex items-center gap-2 mb-3">
                <i data-lucide="share-2" class="w-5 h-5 text-primary"></i>
                مشاركة الملفات
            </h3>
            <p class="text-sm text-muted-foreground leading-relaxed mb-3">
                لمشاركة ملف، انقر على قائمة الخيارات (⋮) للملف ثم اختر "مشاركة".
            </p>
            <ul class="space-y-1.5 text-sm text-muted-foreground list-disc list-inside">
                <li>يمكنك تحديد تاريخ انتهاء للرابط</li>
                <li>يمكنك حماية الرابط بكلمة مرور</li>
                <li>يمكنك تحديد الصلاحية: عرض فقط أو تنزيل</li>
            </ul>
        </section>

        {{-- Section: Security --}}
        <section id="security" class="card scroll-mt-20">
            <h3 class="text-base font-bold text-foreground flex items-center gap-2 mb-3">
                <i data-lucide="lock" class="w-5 h-5 text-primary"></i>
                دليل الأمان
            </h3>
            <ul class="space-y-2 text-sm text-muted-foreground list-disc list-inside">
                <li>فعّل التحقق الثنائي (2FA) من الإعدادات لحماية حسابك</li>
                <li>استخدم كلمة مرور قوية تحتوي على حروف وأرقام ورموز</li>
                <li>راجع سجل تسجيل الدخول بانتظام من صفحة الملف الشخصي</li>
                <li>لا تشارك روابط الملفات الحساسة في أماكن عامة</li>
            </ul>
        </section>

        {{-- Generic sections for remaining items --}}
        @foreach(array_slice($sections, 0, count($sections)) as $sec)
        @if(!in_array($sec['id'], ['intro', 'upload', 'sharing', 'security']))
        <section id="{{ $sec['id'] }}" class="card scroll-mt-20">
            <h3 class="text-base font-bold text-foreground flex items-center gap-2">
                <i data-lucide="{{ $sec['icon'] }}" class="w-5 h-5 text-primary"></i>
                {{ $sec['title'] }}
            </h3>
            <p class="text-sm text-muted-foreground mt-3 leading-relaxed">
                سيتم توثيق هذا القسم قريباً. يُرجى التواصل مع الدعم إذا كنت تحتاج مساعدة.
            </p>
        </section>
        @endif
        @endforeach

    </main>
</div>

@endsection
