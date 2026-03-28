{{--
    Drag-and-drop file upload zone with per-file progress queue
    Props:
      $uploadUrl — route URL for POST upload (default: route('upload.store'))
      $accept    — accepted file types string (default: '*')
      $multiple  — allow multiple files (default: true)
--}}
@props([
    'uploadUrl' => '',
    'accept'    => '*',
    'multiple'  => true,
])

<div
    x-data="uploadZone('{{ $uploadUrl ?: route('upload.store') }}', '{{ csrf_token() }}')"
    class="space-y-4"
>
    {{-- ── Drop zone ──────────────────────────────────────── --}}
    <div
        @dragover.prevent="dragging = true"
        @dragleave.prevent="dragging = false"
        @drop.prevent="handleDrop($event)"
        :class="dragging ? 'border-primary bg-primary/5 scale-[1.01]' : 'border-border bg-secondary/30'"
        class="border-2 border-dashed rounded-xl p-8 sm:p-12 text-center
               transition-all duration-200 cursor-pointer"
        @click="$refs.fileInput.click()"
    >
        <div class="flex flex-col items-center gap-3">
            <div class="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center"
                 :class="dragging ? 'bg-primary/20' : ''">
                <i data-lucide="upload-cloud"
                   class="w-7 h-7 text-primary transition-transform duration-200"
                   :class="dragging ? 'scale-110' : ''"></i>
            </div>
            <div>
                <p class="text-base font-semibold text-foreground">
                    <span x-show="!dragging">اسحب وأفلت الملفات هنا</span>
                    <span x-show="dragging" x-cloak>أفلت الملفات الآن</span>
                </p>
                <p class="text-sm text-muted-foreground mt-1">
                    أو <span class="text-primary font-medium cursor-pointer hover:underline">انقر للاختيار</span>
                </p>
            </div>
        </div>

        <input
            type="file"
            x-ref="fileInput"
            class="hidden"
            accept="{{ $accept }}"
            @if($multiple) multiple @endif
            @change="handleFileInput($event)"
        />
    </div>

    {{-- ── File queue ─────────────────────────────────────── --}}
    <template x-if="hasFiles">
        <div class="space-y-2">
            {{-- Header row --}}
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-foreground">
                    قائمة الرفع
                    (<span x-text="files.length"></span> ملف)
                </span>
                <button
                    x-show="allDone"
                    @click="clearDone()"
                    class="btn-ghost text-xs text-muted-foreground"
                    x-cloak
                >
                    <i data-lucide="trash-2" class="w-3 h-3 ml-1"></i>
                    مسح المكتملة
                </button>
            </div>

            {{-- File items --}}
            <template x-for="f in files" :key="f.id">
                <div class="border border-border rounded-lg p-3 bg-card">
                    <div class="flex items-center gap-3">
                        {{-- Icon by status --}}
                        <div class="w-8 h-8 rounded-lg bg-secondary flex items-center justify-center shrink-0">
                            <i data-lucide="file"             class="w-4 h-4 text-muted-foreground" x-show="f.status === 'queued'"></i>
                            <i data-lucide="loader-2"         class="w-4 h-4 text-primary animate-spin" x-show="f.status === 'uploading'" x-cloak></i>
                            <i data-lucide="check-circle"     class="w-4 h-4 text-green-500" x-show="f.status === 'done'" x-cloak></i>
                            <i data-lucide="alert-circle"     class="w-4 h-4 text-red-500"   x-show="f.status === 'error'" x-cloak></i>
                        </div>

                        {{-- Name + info --}}
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-foreground truncate" x-text="f.name"></p>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-xs text-muted-foreground" x-text="f.size"></span>
                                {{-- Status badge --}}
                                <span
                                    class="badge text-[10px]"
                                    :class="{
                                        'badge-default':     f.status === 'queued',
                                        'badge-info':        f.status === 'uploading',
                                        'badge-success':     f.status === 'done',
                                        'badge-destructive': f.status === 'error',
                                    }"
                                    x-text="{
                                        queued: 'في الانتظار',
                                        uploading: 'يتم الرفع',
                                        done: 'تم',
                                        error: 'فشل'
                                    }[f.status]"
                                ></span>
                            </div>
                            {{-- Error message --}}
                            <p x-show="f.error" x-text="f.error" class="text-xs text-destructive mt-0.5" x-cloak></p>
                        </div>

                        {{-- Action buttons --}}
                        <div class="flex items-center gap-1 shrink-0">
                            <button
                                x-show="f.status === 'error'"
                                @click="retryFile(f)"
                                class="btn-ghost btn-icon h-7 w-7 rounded-md text-muted-foreground"
                                title="إعادة المحاولة"
                                x-cloak
                            >
                                <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                            </button>
                            <button
                                x-show="f.status !== 'uploading'"
                                @click="removeFile(f.id)"
                                class="btn-ghost btn-icon h-7 w-7 rounded-md text-muted-foreground"
                                title="إزالة"
                                x-cloak
                            >
                                <i data-lucide="x" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Progress bar --}}
                    <div x-show="f.status === 'uploading'" class="mt-2" x-cloak>
                        <div class="h-1.5 bg-secondary rounded-full overflow-hidden">
                            <div
                                class="h-full bg-primary rounded-full transition-all duration-300"
                                :style="`width: ${f.progress}%`"
                            ></div>
                        </div>
                        <div class="flex justify-between mt-1">
                            <span class="text-[10px] text-muted-foreground">جاري الرفع...</span>
                            <span class="text-[10px] text-muted-foreground" x-text="f.progress + '%'"></span>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </template>
</div>
