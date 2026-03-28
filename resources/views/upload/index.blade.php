@extends('layouts.app')

@section('title', 'رفع الملفات')

@php
    $breadcrumbs = [
        ['label' => 'الرئيسية', 'url' => route('dashboard')],
        ['label' => 'رفع الملفات', 'url' => route('upload.index')],
    ];
@endphp

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="mb-6">
        <h2 class="text-xl font-bold text-foreground">رفع الملفات</h2>
        <p class="text-sm text-muted-foreground mt-1">
            اسحب وأفلت ملفاتك أو انقر لاختيارها. يمكنك رفع عدة ملفات في آنٍ واحد.
        </p>
    </div>

    {{-- Folder selector (optional) --}}
    @if(isset($folders) && $folders->count() > 0)
    <div class="card mb-4">
        <label for="upload_folder" class="form-label">حفظ في المجلد</label>
        <select id="upload_folder" name="folder_id" class="form-input">
            <option value="">المجلد الرئيسي</option>
            @foreach($folders as $folder)
            <option value="{{ $folder->id }}">{{ $folder->name }}</option>
            @endforeach
        </select>
    </div>
    @endif

    {{-- Upload zone --}}
    <x-upload-zone :upload-url="route('upload.store')" accept="*" :multiple="true" />

    {{-- Info box --}}
    <div class="alert-info mt-4">
        <i data-lucide="info" class="w-4 h-4 shrink-0 mt-0.5"></i>
        <div class="space-y-1">
            <p class="font-medium">قواعد الرفع:</p>
            <ul class="list-disc list-inside space-y-0.5 text-xs">
                <li>الحجم الأقصى للملف: {{ $maxFileSize ?? '100 MB' }}</li>
                <li>الأنواع المسموح بها: {{ $allowedTypes ?? 'جميع الأنواع' }}</li>
                <li>يمكنك رفع عدة ملفات في نفس الوقت</li>
            </ul>
        </div>
    </div>
</div>
@endsection
