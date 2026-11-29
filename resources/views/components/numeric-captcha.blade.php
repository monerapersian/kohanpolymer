@props([
    'purpose',
    'label' => 'کد امنیتی',
])

<div class="space-y-2">
    <label for="captcha-{{ $purpose }}" class="block text-sm font-medium text-[#362727]">
        {{ $label }}
    </label>

    <div class="flex flex-wrap items-center gap-3">
        <div class="flex items-center gap-2">
            <img
                id="captcha-image-{{ $purpose }}"
                src="{{ route('captcha.image', ['purpose' => $purpose]) }}"
                alt="کد امنیتی"
                class="h-[52px] w-[150px] rounded-lg border border-[#baadad] bg-[#F4F0EE]"
            >

            <button
                type="button"
                onclick="refreshNumericCaptcha('{{ $purpose }}')"
                class="group flex h-[52px] w-[52px] shrink-0 items-center justify-center rounded-lg border border-[#baadad] bg-white text-[#674040] transition-all duration-200 hover:border-[#674040] hover:bg-[#F4F0EE] active:scale-95"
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
            class="min-w-[180px] flex-1 rounded-lg border border-[#baadad] bg-white px-3 py-2 text-sm text-[#362727] outline-none transition focus:border-[#674040] focus:ring-1 focus:ring-[#674040]"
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