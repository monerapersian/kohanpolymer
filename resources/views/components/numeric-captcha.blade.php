@props([
    'purpose',
    'label' => 'کد امنیتی',
    'variant' => 'light',
])

@php
    $isDark = $variant === 'dark';

    $labelClass = $isDark ? 'text-white/70' : 'text-[#053a41]';
    $imageClass = $isDark ? 'border-white/10' : 'border-[#b7ced1]';
    $refreshClass = $isDark
        ? 'border-white/10 bg-[#020c0f]/60 text-[#4ea0ab] hover:border-[#2a9da6] hover:bg-[#0b2f34] hover:text-[#f67608]'
        : 'border-[#b7ced1] bg-white text-[#044f58] hover:border-[#044f58] hover:bg-[#F4F0EE]';
    $inputClass = $isDark
        ? 'border-white/10 bg-[#020c0f] text-white placeholder:text-white/25 focus:border-[#2a9da6] focus:ring-[#2a9da6]/30'
        : 'border-[#b7ced1] bg-white text-[#053a41] placeholder:text-[#7a9497] focus:border-[#044f58] focus:ring-[#044f58]/25';
@endphp

<div class="space-y-2">
    <label for="captcha-{{ $purpose }}" class="block text-sm font-medium {{ $labelClass }}">
        {{ $label }}
    </label>

    <div class="flex flex-wrap items-center gap-3">
        <div class="flex items-center gap-2">
            <img
                id="captcha-image-{{ $purpose }}"
                src="{{ route('captcha.image', ['purpose' => $purpose]) }}"
                alt="کد امنیتی"
                class="h-[52px] w-[150px] rounded-lg border bg-[#F4F0EE] {{ $imageClass }}"
            >

            <button
                type="button"
                onclick="refreshNumericCaptcha('{{ $purpose }}')"
                class="group flex h-[52px] w-[52px] shrink-0 items-center justify-center rounded-lg border transition-all duration-200 active:scale-95 {{ $refreshClass }}"
                aria-label="تغییر کد امنیتی"
                title="تغییر کد امنیتی"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-6 w-6"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M20 11a8 8 0 0 0-14.9-4L3 10"/>
                    <path d="M3 4v6h6"/>
                    <path d="M4 13a8 8 0 0 0 14.9 4L21 14"/>
                    <path d="M21 20v-6h-6"/>
                </svg>
            </button>
        </div>

        <input
            type="text"
            id="captcha-{{ $purpose }}"
            name="captcha"
            inputmode="numeric"
            autocomplete="off"
            maxlength="5"
            required
            placeholder="کد تصویر را وارد کنید"
            class="min-w-[180px] flex-1 rounded-lg border px-3 py-2 text-sm outline-none transition focus:ring-1 {{ $inputClass }}"
        >
    </div>

    @error('captcha')
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

@once
    <script>
        function refreshNumericCaptcha(purpose) {
            const image = document.getElementById('captcha-image-' + purpose);

            if (!image) {
                return;
            }

            image.src = '{{ url('/captcha') }}/' + encodeURIComponent(purpose) + '?t=' + Date.now();
        }
    </script>
@endonce