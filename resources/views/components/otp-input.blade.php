{{--
    6-digit OTP input with auto-advance, paste support, and countdown timer
    Props:
      $name      — form field name (default: 'otp_code')
      $label     — field label (default: 'رمز التحقق')
      $showTimer — show the countdown timer (default: true)
--}}
@props([
    'name'      => 'otp_code',
    'label'     => 'رمز التحقق',
    'showTimer' => true,
])

<div x-data="otpInput(6)" x-init="init()">
    {{-- Label + timer --}}
    <div class="flex items-center justify-between mb-2">
        <label class="form-label mb-0">{{ $label }}</label>
        @if($showTimer)
        <div class="flex items-center gap-1 text-xs text-muted-foreground">
            <i data-lucide="clock" class="w-3 h-3"></i>
            <span x-text="formattedTime()">02:00</span>
        </div>
        @endif
    </div>

    {{-- OTP cells --}}
    <div
        class="flex gap-2 justify-center"
        dir="ltr"
        @paste="onPaste($event)"
    >
        <template x-for="(digit, i) in digits" :key="i">
            <input
                type="text"
                inputmode="numeric"
                maxlength="1"
                :x-ref="`otp_${i}`"
                :value="digit"
                @input="onInput(i, $event)"
                @keydown="onKeydown(i, $event)"
                class="w-10 h-12 text-center text-lg font-bold rounded-lg border border-input
                       bg-background text-foreground
                       focus:outline-none focus:ring-2 focus:ring-ring
                       transition-all duration-150"
                :class="digit ? 'border-primary' : 'border-input'"
                autocomplete="one-time-code"
            />
        </template>
    </div>

    {{-- Hidden input with full value --}}
    <input type="hidden" name="{{ $name }}" :value="value" />

    {{-- Resend section --}}
    @if($showTimer)
    <div class="mt-3 text-center">
        <p x-show="!canResend" class="text-xs text-muted-foreground" x-cloak>
            يمكنك طلب رمز جديد بعد انتهاء الوقت
        </p>
        <button
            type="button"
            x-show="canResend"
            @click="startTimer(); $dispatch('resend-otp')"
            class="text-xs text-primary hover:underline font-medium"
            x-cloak
        >
            إعادة إرسال الرمز
        </button>
    </div>
    @endif
</div>
