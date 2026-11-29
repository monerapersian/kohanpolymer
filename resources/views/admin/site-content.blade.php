@extends('layouts.admin')

@section('title', 'مدیریت محتوای سایت | کهن پلیمر البرز')

@section('content')
    <div class="space-y-6">

        {{-- Page Hero --}}
        <section class="hero-animated-bg relative isolate overflow-hidden rounded-3xl border border-white/10 p-6 shadow-[0_15px_45px_rgba(54,39,39,0.18)] sm:p-8 lg:p-10">

            {{-- Animated Background --}}
            <div class="hero-orb hero-orb-one"></div>
            <div class="hero-orb hero-orb-two"></div>
            <div class="hero-orb hero-orb-three"></div>

            <div class="hero-wave"></div>

            <div class="hero-ring hero-ring-one"></div>
            <div class="hero-ring hero-ring-two"></div>

            <div class="hero-grid"></div>
            <!-- <div class="hero-shine"></div> -->

            {{-- Content --}}
            <div class="relative z-10 flex flex-col gap-7 sm:flex-row sm:items-center sm:justify-between">

                {{-- Text --}}
                <div class="min-w-0">

                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.07] px-3.5 py-2 text-xs text-white/75 backdrop-blur-md">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#baadad] opacity-50"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-[#baadad]"></span>
                        </span>
                        مدیریت وب‌سایت
                    </div>

                    <h1 class="kohan-bold text-2xl tracking-tight text-white sm:text-3xl lg:text-4xl">
                        مدیریت محتوای سایت
                    </h1>

                    <p class="mt-4 max-w-2xl text-sm leading-8 text-white/65 sm:text-base">
                        محتوای اصلی وب‌سایت، اطلاعات معرفی مجموعه و راه‌های ارتباطی را از این بخش مدیریت کنید.
                    </p>

                    <div class="mt-6 flex items-center gap-3 text-xs text-white/45">
                        <span class="h-px w-8 bg-[#baadad]/60"></span>
                        <span>مدیریت و به‌روزرسانی اطلاعات وب‌سایت</span>
                    </div>

                </div>

                {{-- Decorative Icon --}}
                <div class="relative flex h-24 w-24 shrink-0 items-center justify-center self-start sm:h-28 sm:w-28 sm:self-center">

                    <div class="absolute inset-0 rounded-[30px] border border-white/15 bg-white/[0.06] shadow-[0_0_50px_rgba(186,173,173,0.12)] backdrop-blur-md"></div>

                    <div class="absolute inset-2 rounded-[24px] border border-white/[0.08]"></div>

                    <svg class="relative h-11 w-11 text-[#baadad] sm:h-14 sm:w-14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 20h9"/>
                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                        <path d="M14.5 5.5l4 4"/>
                    </svg>

                </div>

            </div>
        </section>

        {{-- Success Message --}}
        @if (session('success'))
            <div
                role="status"
                class="flex items-start gap-3 rounded-2xl border border-[#A7CDB5] bg-[#EDF7F0] px-5 py-4 text-sm text-[#245B38] shadow-sm"
            >
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#D5EBDD]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                    </svg>
                </div>

                <div class="pt-1 font-medium leading-7">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div
                role="alert"
                class="rounded-2xl border border-[#E8B8B8] bg-[#FFF1F0] px-5 py-4 text-sm text-[#9B3030] shadow-sm"
            >
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#F9DADA]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z"/>
                        </svg>
                    </div>

                    <p class="font-bold">
                        لطفاً موارد زیر را بررسی کنید:
                    </p>
                </div>

                <ul class="list-inside list-disc space-y-2 pr-1 leading-7">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Content Tabs --}}
        <section
            class="relative overflow-hidden rounded-3xl border border-[#E8E1DE] bg-white shadow-[0_12px_40px_rgba(54,39,39,0.06)]"
            id="site-content-manager"
        >
            {{-- Tabs Navigation --}}
            <div class="border-b border-[#EEE8E5] bg-[#FAF8F7] p-3 sm:p-4">
                <div
                    class="grid grid-cols-3 gap-2"
                    role="tablist"
                    aria-label="بخش‌های مدیریت محتوا"
                >
                    <button
                        type="button"
                        id="tab-main"
                        class="content-tab is-active cursor-pointer rounded-xl border border-transparent px-3 py-3 text-sm transition-all duration-200 sm:px-5 kohan-bold"
                        role="tab"
                        aria-selected="true"
                        aria-controls="panel-main"
                        data-tab="main"
                    >
                        محتوای اصلی
                    </button>

                    <button
                        type="button"
                        id="tab-products"
                        class="content-tab cursor-pointer rounded-xl border border-transparent px-3 py-3 text-sm transition-all duration-200 sm:px-5 kohan-bold"
                        role="tab"
                        aria-selected="false"
                        aria-controls="panel-products"
                        data-tab="products"
                    >
                        محصولات
                    </button>

                    <button
                        type="button"
                        id="tab-blog"
                        class="content-tab cursor-pointer rounded-xl border border-transparent px-3 py-3 text-sm transition-all duration-200 sm:px-5 kohan-bold"
                        role="tab"
                        aria-selected="false"
                        aria-controls="panel-blog"
                        data-tab="blog"
                    >
                        بلاگ
                    </button>
                </div>
            </div>

            {{-- Main Content Tab --}}
            <div
                id="panel-main"
                class="content-panel bg-[#FCFBFA] p-5 sm:p-7 lg:p-8"
                role="tabpanel"
                aria-labelledby="tab-main"
                data-panel="main"
            >
                <form
                    action="{{ route('admin.site-content.update') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-6"
                >
                    @csrf
                    @method('PUT')

                    {{-- Logo and Hero --}}
                    <section class="rounded-2xl border border-[#EAE3E0] bg-white p-5 shadow-[0_4px_18px_rgba(54,39,39,0.035)] sm:p-6">
                        <div class="mb-6 flex items-start gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#F3E9E9] text-[#542b2e]">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 15l3-3 2 2 3-4 3 5H5"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-lg text-[#362727] kohan-bold">
                                    لوگو و بخش ابتدایی سایت
                                </h2>
                                <p class="mt-1 text-sm leading-6 text-[#948784]">
                                    لوگو، تصویر اصلی، تصویر معرفی برند و شعار صفحه نخست را مدیریت کنید.
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                            {{-- Logo --}}
                            <div>
                                <label for="logo" class="mb-2 block text-sm text-[#554744] kohan-bold">
                                    لوگوی سایت
                                </label>

                                @if ($content?->logo)
                                    <div class="mb-4 flex items-center gap-4 rounded-xl border border-[#EAE3E0] bg-[#FAF8F7] p-4">
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($content->logo) }}"
                                            alt="لوگوی فعلی سایت"
                                            class="h-20 w-32 rounded-lg border border-[#EAE3E0] bg-white p-2 object-contain"
                                        >
                                        <div>
                                            <span class="text-sm text-[#554744] kohan-bold">لوگوی فعلی</span>
                                            <p class="mt-1 text-xs text-[#A19692]">تصویر ذخیره‌شده سایت</p>
                                        </div>
                                    </div>
                                @endif

                                <input
                                    type="file"
                                    id="logo"
                                    name="logo"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    class="block w-full cursor-pointer rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] text-sm text-[#776966] file:ml-4 file:cursor-pointer file:border-0 file:bg-[#F0E8E6] file:px-4 file:py-3 file:text-[#542b2e] file:kohan-bold hover:file:bg-[#E9DAD9]"
                                >

                                <p class="mt-2 text-xs leading-6 text-[#A19692]">
                                    JPG، PNG یا WebP؛ حداکثر ۵ مگابایت. تصویر به WebP تبدیل می‌شود.
                                </p>
                            </div>

                            {{-- Hero Image --}}
                            <div>
                                <label for="hero_image" class="mb-2 block text-sm text-[#554744] kohan-bold">
                                    تصویر Hero
                                </label>

                                @if ($content?->hero_image)
                                    <div class="mb-4 rounded-xl border border-[#EAE3E0] bg-[#FAF8F7] p-3">
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($content->hero_image) }}"
                                            alt="تصویر فعلی Hero"
                                            class="h-40 w-full rounded-lg object-cover"
                                        >
                                        <p class="mt-2 text-xs text-[#948784]">تصویر فعلی</p>
                                    </div>
                                @endif

                                <input
                                    type="file"
                                    id="hero_image"
                                    name="hero_image"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    class="block w-full cursor-pointer rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] text-sm text-[#776966] file:ml-4 file:cursor-pointer file:border-0 file:bg-[#F0E8E6] file:px-4 file:py-3 file:text-[#542b2e] file:kohan-bold hover:file:bg-[#E9DAD9]"
                                >

                                <p class="mt-2 text-xs leading-6 text-[#A19692]">
                                    JPG، PNG یا WebP؛ حداکثر ۵ مگابایت.
                                </p>
                            </div>

                            {{-- Intro Brand Image --}}
                            <div class="md:col-span-2">
                                <label for="intro_brand_image" class="mb-2 block text-sm text-[#554744] kohan-bold">
                                    تصویر معرفی برند
                                </label>

                                <p class="mb-3 text-xs leading-6 text-[#948784]">
                                    این تصویر در بخش گرافیکی معرفی برند در صفحه اصلی نمایش داده می‌شود و مستقل از تصویر Hero است.
                                </p>

                                @if ($content?->intro_brand_image)
                                    <div class="mb-4 rounded-xl border border-[#EAE3E0] bg-[#FAF8F7] p-3">
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($content->intro_brand_image) }}"
                                            alt="تصویر فعلی معرفی برند"
                                            class="h-48 w-full max-w-xl rounded-lg object-cover"
                                        >
                                        <p class="mt-2 text-xs text-[#948784]">
                                            تصویر فعلی معرفی برند
                                        </p>
                                    </div>
                                @endif

                                <input
                                    type="file"
                                    id="intro_brand_image"
                                    name="intro_brand_image"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    class="block w-full cursor-pointer rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] text-sm text-[#776966] file:ml-4 file:cursor-pointer file:border-0 file:bg-[#F0E8E6] file:px-4 file:py-3 file:text-[#542b2e] file:kohan-bold hover:file:bg-[#E9DAD9]"
                                >

                                <p class="mt-2 text-xs leading-6 text-[#A19692]">
                                    JPG، PNG یا WebP؛ حداکثر ۵ مگابایت. تصویر پس از بارگذاری به WebP تبدیل می‌شود.
                                </p>
                            </div>

                        </div>

                        <div class="mt-6 border-t border-[#F0EBE9] pt-6">
                            <label for="hero_slogan" class="mb-2 block text-sm text-[#554744] kohan-bold">
                                شعار Hero
                            </label>

                            <textarea
                                id="hero_slogan"
                                name="hero_slogan"
                                rows="4"
                                maxlength="2000"
                                placeholder="شعار اصلی صفحه نخست را وارد کنید..."
                                class="w-full rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3.5 text-sm leading-7 text-[#362727] outline-none transition placeholder:text-[#B4A9A5] focus:border-[#8d6666] focus:bg-white focus:ring-2 focus:ring-[#8d6666]/10"
                            >{{ old('hero_slogan', $content?->hero_slogan) }}</textarea>
                        </div>
                    </section>

                    {{-- Industry Section --}}
                    <section class="rounded-2xl border border-[#EAE3E0] bg-white p-5 shadow-[0_4px_18px_rgba(54,39,39,0.035)] sm:p-6">
                        <div class="mb-6 flex items-start gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#F3E9E9] text-[#542b2e]">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5M9 9h.01M15 9h.01M9 12h.01M15 12h.01"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-lg text-[#362727] kohan-bold">نگاه ما به صنعت</h2>
                                <p class="mt-1 text-sm leading-6 text-[#948784]">
                                    عنوان و متن این بخش از صفحه اصلی را وارد کنید.
                                </p>
                            </div>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <label for="industry_title" class="mb-2 block text-sm text-[#554744] kohan-bold">
                                    عنوان بخش
                                </label>
                                <input
                                    type="text"
                                    id="industry_title"
                                    name="industry_title"
                                    maxlength="255"
                                    value="{{ old('industry_title', $content?->industry_title) }}"
                                    placeholder="نگاه ما به صنعت"
                                    class="w-full rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3.5 text-sm text-[#362727] outline-none transition placeholder:text-[#B4A9A5] focus:border-[#8d6666] focus:bg-white focus:ring-2 focus:ring-[#8d6666]/10"
                                >
                            </div>

                            <div>
                                <label for="industry_text" class="mb-2 block text-sm text-[#554744] kohan-bold">
                                    متن بخش
                                </label>
                                <textarea
                                    id="industry_text"
                                    name="industry_text"
                                    rows="5"
                                    maxlength="10000"
                                    placeholder="متن معرفی نگاه مجموعه به صنعت..."
                                    class="w-full rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3.5 text-sm leading-7 text-[#362727] outline-none transition placeholder:text-[#B4A9A5] focus:border-[#8d6666] focus:bg-white focus:ring-2 focus:ring-[#8d6666]/10"
                                >{{ old('industry_text', $content?->industry_text) }}</textarea>
                            </div>
                        </div>
                    </section>

                    {{-- Difference Section --}}
                    <section class="rounded-2xl border border-[#EAE3E0] bg-white p-5 shadow-[0_4px_18px_rgba(54,39,39,0.035)] sm:p-6">
                        <div class="mb-6 flex items-start gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#F3E9E9] text-[#542b2e]">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v3m0 12v3M3 12h3m12 0h3M5.64 5.64l2.12 2.12m8.48 8.48 2.12 2.12m0-12.72-2.12 2.12m-8.48 8.48-2.12 2.12M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-lg text-[#362727] kohan-bold">نگاه متفاوت</h2>
                                <p class="mt-1 text-sm leading-6 text-[#948784]">
                                    عنوان و توضیحات بخش نگاه متفاوت را مدیریت کنید.
                                </p>
                            </div>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <label for="difference_title" class="mb-2 block text-sm text-[#554744] kohan-bold">
                                    عنوان بخش
                                </label>
                                <input
                                    type="text"
                                    id="difference_title"
                                    name="difference_title"
                                    maxlength="255"
                                    value="{{ old('difference_title', $content?->difference_title) }}"
                                    placeholder="نگاه متفاوت"
                                    class="w-full rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3.5 text-sm text-[#362727] outline-none transition placeholder:text-[#B4A9A5] focus:border-[#8d6666] focus:bg-white focus:ring-2 focus:ring-[#8d6666]/10"
                                >
                            </div>

                            <div>
                                <label for="difference_text" class="mb-2 block text-sm text-[#554744] kohan-bold">
                                    توضیحات بخش
                                </label>
                                <textarea
                                    id="difference_text"
                                    name="difference_text"
                                    rows="5"
                                    maxlength="10000"
                                    placeholder="توضیحات مربوط به تفاوت‌ها و مزیت‌های مجموعه..."
                                    class="w-full rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3.5 text-sm leading-7 text-[#362727] outline-none transition placeholder:text-[#B4A9A5] focus:border-[#8d6666] focus:bg-white focus:ring-2 focus:ring-[#8d6666]/10"
                                >{{ old('difference_text', $content?->difference_text) }}</textarea>
                                <div class="border-t border-[#F0EBE9] pt-6">
                                    <label for="statement_image" class="mb-2 block text-sm text-[#554744] kohan-bold">
                                        تصویر بخش نگاه متفاوت
                                    </label>

                                    @if ($content?->statement_image)
                                        <div class="mb-4 rounded-xl border border-[#EAE3E0] bg-[#FAF8F7] p-3">
                                            <img
                                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($content->statement_image) }}"
                                                alt="تصویر فعلی بخش نگاه متفاوت"
                                                class="h-48 w-full rounded-lg object-cover"
                                            >
                                            <p class="mt-2 text-xs text-[#948784]">
                                                تصویر فعلی بخش نگاه متفاوت
                                            </p>
                                        </div>
                                    @endif

                                    <input
                                        type="file"
                                        id="statement_image"
                                        name="statement_image"
                                        accept=".jpg,.jpeg,.png,.webp"
                                        class="block w-full cursor-pointer rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] text-sm text-[#776966] file:ml-4 file:cursor-pointer file:border-0 file:bg-[#F0E8E6] file:px-4 file:py-3 file:text-[#542b2e] file:kohan-bold hover:file:bg-[#E9DAD9]"
                                    >

                                    <p class="mt-2 text-xs leading-6 text-[#A19692]">
                                        JPG، PNG یا WebP؛ حداکثر ۵ مگابایت. تصویر پس از بارگذاری به WebP تبدیل می‌شود.
                                        در صورت انتخاب‌نکردن تصویر جدید، تصویر فعلی حفظ خواهد شد.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- About Section --}}
                    <section class="rounded-2xl border border-[#EAE3E0] bg-white p-5 shadow-[0_4px_18px_rgba(54,39,39,0.035)] sm:p-6">
                        <div class="mb-6 flex items-start gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#F3E9E9] text-[#542b2e]">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-4m0-4h.01M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-lg text-[#362727] kohan-bold">درباره کهن پلیمر</h2>
                                <p class="mt-1 text-sm leading-6 text-[#948784]">
                                    عنوان و متن معرفی مجموعه را مدیریت کنید.
                                </p>
                            </div>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <label for="about_title" class="mb-2 block text-sm text-[#554744] kohan-bold">
                                    عنوان بخش
                                </label>
                                <input
                                    type="text"
                                    id="about_title"
                                    name="about_title"
                                    maxlength="255"
                                    value="{{ old('about_title', $content?->about_title) }}"
                                    placeholder="درباره کهن پلیمر"
                                    class="w-full rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3.5 text-sm text-[#362727] outline-none transition placeholder:text-[#B4A9A5] focus:border-[#8d6666] focus:bg-white focus:ring-2 focus:ring-[#8d6666]/10"
                                >
                            </div>

                            <div>
                                <label for="about_text" class="mb-2 block text-sm text-[#554744] kohan-bold">
                                    متن درباره مجموعه
                                </label>
                                <textarea
                                    id="about_text"
                                    name="about_text"
                                    rows="6"
                                    maxlength="10000"
                                    placeholder="متن معرفی کهن پلیمر البرز..."
                                    class="w-full rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3.5 text-sm leading-7 text-[#362727] outline-none transition placeholder:text-[#B4A9A5] focus:border-[#8d6666] focus:bg-white focus:ring-2 focus:ring-[#8d6666]/10"
                                >{{ old('about_text', $content?->about_text) }}</textarea>
                            </div>
                        </div>
                    </section>

                    {{-- Activity Areas --}}
                    <section class="rounded-2xl border border-[#EAE3E0] bg-white p-5 shadow-[0_4px_18px_rgba(54,39,39,0.035)] sm:p-6">
                        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-start gap-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#F3E9E9] text-[#542b2e]">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16M8 4v16"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-lg text-[#362727] kohan-bold">حوزه‌های فعالیت</h2>
                                    <p class="mt-1 text-sm leading-6 text-[#948784]">
                                        هر حوزه فعالیت را در یک فیلد جداگانه وارد کنید.
                                    </p>
                                </div>
                            </div>

                            <button
                                type="button"
                                data-add-field="activity_areas"
                                class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-[#DCCBC9] bg-[#F8F1F0] px-4 py-2.5 text-sm text-[#542b2e] transition hover:bg-[#F0E4E2] kohan-bold"
                            >
                                <span class="text-lg leading-none">+</span>
                                افزودن حوزه
                            </button>
                        </div>

                        <div id="activity-areas-container" class="space-y-3">
                            @php
                                $activityAreas = old('activity_areas', $content?->activity_areas ?? []);
                                $activityAreas = is_array($activityAreas) ? $activityAreas : [];
                            @endphp

                            @forelse ($activityAreas as $activityArea)
                                <div class="dynamic-field-row flex items-center gap-3">
                                    <input
                                        type="text"
                                        name="activity_areas[]"
                                        maxlength="255"
                                        value="{{ $activityArea }}"
                                        placeholder="مثلاً: تولید قطعات پلیمری صنعتی"
                                        class="min-w-0 flex-1 rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-sm text-[#362727] outline-none transition placeholder:text-[#B4A9A5] focus:border-[#8d6666] focus:bg-white focus:ring-2 focus:ring-[#8d6666]/10"
                                    >
                                    <button
                                        type="button"
                                        data-remove-field
                                        class="inline-flex h-11 w-11 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-red-200 bg-red-50 text-red-500 transition hover:border-red-300 hover:bg-red-100"
                                        aria-label="حذف حوزه فعالیت"
                                    >
                                        &times;
                                    </button>
                                </div>
                            @empty
                                <div class="dynamic-field-row flex items-center gap-3">
                                    <input
                                        type="text"
                                        name="activity_areas[]"
                                        maxlength="255"
                                        placeholder="مثلاً: تولید قطعات پلیمری صنعتی"
                                        class="min-w-0 flex-1 rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-sm text-[#362727] outline-none transition placeholder:text-[#B4A9A5] focus:border-[#8d6666] focus:bg-white focus:ring-2 focus:ring-[#8d6666]/10"
                                    >
                                    <button
                                        type="button"
                                        data-remove-field
                                        class="inline-flex h-11 w-11 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-red-200 bg-red-50 text-red-500 transition hover:border-red-300 hover:bg-red-100"
                                        aria-label="حذف حوزه فعالیت"
                                    >
                                        &times;
                                    </button>
                                </div>
                            @endforelse
                        </div>
                    </section>

                    {{-- Contact Information --}}
                    <section class="rounded-2xl border border-[#EAE3E0] bg-white p-5 shadow-[0_4px_18px_rgba(54,39,39,0.035)] sm:p-6">
                        <div class="mb-6 flex items-start gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#F3E9E9] text-[#542b2e]">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 0 1 2-2h2.3a2 2 0 0 1 1.9 1.4l1 3a2 2 0 0 1-.5 2l-1.5 1.5a16 16 0 0 0 5.9 5.9l1.5-1.5a2 2 0 0 1 2-.5l3 1a2 2 0 0 1 1.4 1.9V19a2 2 0 0 1-2 2h-1C10.7 21 3 13.3 3 4V5Z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-lg text-[#362727] kohan-bold">راه‌های ارتباطی</h2>
                                <p class="mt-1 text-sm leading-6 text-[#948784]">
                                    شماره تماس، ایمیل و شبکه‌های اجتماعی مجموعه را مدیریت کنید.
                                </p>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div>
                                <div class="mb-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <label class="block text-sm text-[#554744] kohan-bold">
                                        شماره‌های تماس
                                    </label>

                                    <button
                                        type="button"
                                        data-add-field="phones"
                                        class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-[#DCCBC9] bg-[#F8F1F0] px-4 py-2.5 text-sm text-[#542b2e] transition hover:bg-[#F0E4E2] kohan-bold"
                                    >
                                        <span class="text-lg leading-none">+</span>
                                        افزودن شماره
                                    </button>
                                </div>

                                <div id="phones-container" class="space-y-3">
                                    @php
                                        $phones = old('phones', $content?->phones ?? []);

                                        if (! is_array($phones) || count($phones) === 0) {
                                            $phones = [''];
                                        }
                                    @endphp

                                    @foreach ($phones as $phone)
                                        <div class="dynamic-field-row flex items-center gap-3">
                                            <input
                                                type="text"
                                                name="phones[]"
                                                maxlength="30"
                                                value="{{ $phone }}"
                                                inputmode="tel"
                                                dir="ltr"
                                                placeholder="02612345678"
                                                class="min-w-0 flex-1 rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-left text-sm text-[#362727] outline-none transition placeholder:text-[#B4A9A5] focus:border-[#8d6666] focus:bg-white focus:ring-2 focus:ring-[#8d6666]/10"
                                            >
                                            <button
                                                type="button"
                                                data-remove-field
                                                class="inline-flex h-11 w-11 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-red-200 bg-red-50 text-red-500 transition hover:border-red-300 hover:bg-red-100"
                                                aria-label="حذف شماره تلفن"
                                            >
                                                &times;
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="border-t border-[#F0EBE9] pt-6">
                                <label for="email" class="mb-2 block text-sm text-[#554744] kohan-bold">
                                    ایمیل
                                </label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    maxlength="150"
                                    value="{{ old('email', $content?->email) }}"
                                    placeholder="info@example.com"
                                    dir="ltr"
                                    class="w-full rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3.5 text-left text-sm text-[#362727] outline-none transition placeholder:text-[#B4A9A5] focus:border-[#8d6666] focus:bg-white focus:ring-2 focus:ring-[#8d6666]/10"
                                >
                            </div>

                            <div class="grid grid-cols-1 gap-5 border-t border-[#F0EBE9] pt-6 md:grid-cols-2">
                                <div>
                                    <label for="instagram" class="mb-2 block text-sm text-[#554744] kohan-bold">
                                        آیدی اینستاگرام
                                    </label>

                                    <div class="flex overflow-hidden rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] transition focus-within:border-[#8d6666] focus-within:ring-2 focus-within:ring-[#8d6666]/10" dir="ltr">
                                        <span class="flex shrink-0 items-center border-r border-[#E5DCDA] bg-[#F2ECEA] px-3 text-xs text-[#948784]">
                                            instagram.com/
                                        </span>
                                        <input
                                            type="text"
                                            id="instagram"
                                            name="instagram"
                                            maxlength="150"
                                            value="{{ old('instagram', $content?->instagram) }}"
                                            placeholder="kohanpolymer"
                                            class="min-w-0 w-full bg-transparent px-3 py-3.5 text-sm text-[#362727] outline-none placeholder:text-[#B4A9A5]"
                                        >
                                    </div>

                                    <p class="mt-2 text-xs text-[#A19692]">
                                        فقط آیدی را وارد کنید.
                                    </p>
                                </div>

                                <div>
                                    <label for="whatsapp" class="mb-2 block text-sm text-[#554744] kohan-bold">
                                        شماره واتساپ
                                    </label>

                                    <div class="flex overflow-hidden rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] transition focus-within:border-[#8d6666] focus-within:ring-2 focus-within:ring-[#8d6666]/10" dir="ltr">
                                        <span class="flex shrink-0 items-center border-r border-[#E5DCDA] bg-[#F2ECEA] px-3 text-xs text-[#948784]">
                                            wa.me/
                                        </span>
                                        <input
                                            type="text"
                                            id="whatsapp"
                                            name="whatsapp"
                                            maxlength="50"
                                            value="{{ old('whatsapp', $content?->whatsapp) }}"
                                            placeholder="989121234567"
                                            inputmode="tel"
                                            class="min-w-0 w-full bg-transparent px-3 py-3.5 text-sm text-[#362727] outline-none placeholder:text-[#B4A9A5]"
                                        >
                                    </div>

                                    <p class="mt-2 text-xs text-[#A19692]">
                                        شماره را همراه کد کشور وارد کنید.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Save Actions --}}
                    <div class="flex flex-col-reverse gap-4 rounded-2xl border border-[#EAE3E0] bg-white p-5 shadow-[0_4px_18px_rgba(54,39,39,0.035)] sm:flex-row sm:items-center sm:justify-between sm:p-6">
                        <p class="text-xs leading-6 text-[#948784]">
                            تصاویر پس از بارگذاری به WebP تبدیل می‌شوند. در صورت انتخاب‌نکردن تصویر جدید، تصویر فعلی حفظ می‌شود.
                        </p>

                        <button
                            type="submit"
                            class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#542b2e] px-7 py-3.5 text-sm text-white shadow-lg shadow-[#542b2e]/15 transition hover:bg-[#674040] focus:outline-none focus:ring-2 focus:ring-[#8d6666] focus:ring-offset-2 kohan-bold"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                            </svg>
                            ذخیره تغییرات
                        </button>
                    </div>
                </form>
            </div>

            {{-- Products Tab --}}
            <div
                id="panel-products"
                class="content-panel bg-[#FCFBFA] p-5 sm:p-7 lg:p-8"
                role="tabpanel"
                aria-labelledby="tab-products"
                data-panel="products"
                hidden
            >
                {{-- Header --}}
                <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-[#8d6666]"></span>
                            <span class="text-xs text-[#A18E89] kohan-bold">مدیریت محتوای سایت</span>
                        </div>

                        <h2 class="mt-2 text-xl text-[#362727] sm:text-2xl kohan-bold">
                            مدیریت محصولات
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-[#948784]">
                            محصولات سایت را ثبت، ویرایش و مدیریت کنید.
                        </p>
                    </div>

                    <button
                        type="button"
                        id="add-product-button"
                        class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#542b2e] px-5 py-3 text-sm text-white shadow-lg shadow-[#542b2e]/10 transition hover:-translate-y-0.5 hover:bg-[#674040] focus:outline-none focus:ring-2 focus:ring-[#8d6666] focus:ring-offset-2 kohan-bold"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                        </svg>
                        محصول جدید
                    </button>
                </div>

                {{-- Search and Filters --}}
                <form
                    action="{{ route('admin.site-content.edit') }}"
                    method="GET"
                    class="mb-6 rounded-2xl border border-[#EAE3E0] bg-white p-4 shadow-[0_4px_18px_rgba(54,39,39,0.025)] sm:p-5"
                >
                    <input type="hidden" name="tab" value="products">

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-[1fr_180px_auto]">
                        <div class="relative">
                            <svg
                                class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-[#A99994]"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                aria-hidden="true"
                            >
                                <circle cx="11" cy="11" r="7"/>
                                <path stroke-linecap="round" d="m16 16 4 4"/>
                            </svg>

                            <input
                                type="search"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="جست‌وجوی نام محصول..."
                                class="w-full rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] py-3 pr-11 pl-4 text-sm text-[#362727] outline-none transition placeholder:text-[#B4A9A5] focus:border-[#8d6666] focus:bg-white focus:ring-2 focus:ring-[#8d6666]/10"
                            >
                        </div>

                        <select
                            name="sort"
                            class="w-full cursor-pointer rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-sm text-[#554744] outline-none transition focus:border-[#8d6666] focus:ring-2 focus:ring-[#8d6666]/10"
                        >
                            <option value="newest" @selected(request('sort', 'newest') === 'newest')>
                                جدیدترین
                            </option>

                            <option value="oldest" @selected(request('sort') === 'oldest')>
                                قدیمی‌ترین
                            </option>
                        </select>

                        <button
                            type="submit"
                            class="cursor-pointer rounded-xl border border-[#E5DCDA] bg-[#F3EDEB] px-5 py-3 text-sm text-[#542b2e] transition hover:border-[#DCCBC9] hover:bg-[#EDE2E0] kohan-bold"
                        >
                            اعمال فیلتر
                        </button>
                    </div>
                </form>

                {{-- Products Table --}}
                <div class="overflow-hidden rounded-2xl border border-[#EAE3E0] bg-white shadow-[0_4px_18px_rgba(54,39,39,0.025)]">
                    <div class="flex items-center justify-between border-b border-[#F0EBE9] px-5 py-4">
                        <div>
                            <h3 class="text-sm text-[#362727] kohan-bold">
                                فهرست محصولات
                            </h3>
                            <p class="mt-1 text-xs text-[#A19692]">
                                اطلاعات و وضعیت انتشار محصولات ثبت‌شده
                            </p>
                        </div>

                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#F3E9E9] text-[#542b2e]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16v14H4zM8 9h8M8 13h5"/>
                            </svg>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[650px] text-right text-sm">
                            <thead class="bg-[#FAF8F7] text-[#8E7D78] kohan-bold">
                                <tr>
                                    <th class="px-4 py-4">ردیف</th>
                                    <th class="px-4 py-4">نام محصول</th>
                                    <th class="px-4 py-4">تاریخ انتشار</th>
                                    <th class="px-4 py-4">وضعیت</th>
                                    <th class="px-4 py-4">عملیات</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[#F0EBE9]">
                                @forelse ($products as $product)
                                    <tr class="transition duration-200 hover:bg-[#FCFAF9]">
                                        <td class="px-4 py-4 text-[#A19692]">
                                            {{ $products->firstItem() + $loop->index }}
                                        </td>

                                        <td class="px-4 py-4 text-[#362727] kohan-bold">
                                            {{ $product->name }}
                                        </td>

                                        <td class="px-4 py-4 text-[#8E7D78]">
                                            {{ $product->published_at ? \App\Support\NumberHelper::toPersian(\App\Support\DateHelper::toPersian($product->published_at)) : '—' }}
                                        </td>

                                        <td class="px-4 py-4">
                                            @if ($product->status === 'published')
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs text-emerald-700 kohan-bold">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                    منتشر شده
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs text-amber-700 kohan-bold">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                    پیش‌نویس
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-4">
                                            <div class="flex items-center gap-2">
                                                <button
                                                    type="button"
                                                    class="edit-product-button inline-flex cursor-pointer items-center gap-2 rounded-lg border border-[#E8DEDC] bg-white px-3 py-2 text-xs text-[#674040] transition hover:border-[#CBB5B2] hover:bg-[#F8F1F0] kohan-bold"
                                                    data-id="{{ $product->id }}"
                                                    data-name="{{ $product->name }}"
                                                    data-description="{{ $product->description }}"
                                                    data-status="{{ $product->status }}"
                                                >
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16 4 4 4M4 20l4-.8L19.2 8a2.26 2.26 0 0 0-3.2-3.2L4.8 16 4 20Z"/>
                                                    </svg>
                                                    ویرایش
                                                </button>

                                                <button
                                                    type="button"
                                                    class="delete-product-button inline-flex cursor-pointer items-center gap-2 rounded-lg border border-red-200 bg-white px-3 py-2 text-xs text-red-600 transition hover:border-red-300 hover:bg-red-50 kohan-bold"
                                                    data-id="{{ $product->id }}"
                                                    data-name="{{ $product->name }}"
                                                >
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M5 7l1 13h12l1-13M9 7V4h6v3"/>
                                                    </svg>
                                                    حذف
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-16 text-center">
                                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#F5EFED] text-[#8d6666]">
                                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16v14H4zM8 9h8M8 13h5"/>
                                                </svg>
                                            </div>

                                            <p class="mt-4 text-sm text-[#674040] kohan-bold">
                                                @if (request()->filled('search'))
                                                    محصولی با این نام پیدا نشد.
                                                @else
                                                    هنوز محصولی ثبت نشده است.
                                                @endif
                                            </p>

                                            <p class="mt-1 text-xs text-[#A19692]">
                                                محصولات ثبت‌شده در این قسمت نمایش داده می‌شوند.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Pagination --}}
                @if ($products->hasPages())
                    <div class="mt-5 rounded-xl border border-[#EAE3E0] bg-white px-4 py-3">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>

            {{-- Blog Tab --}}
            <div
                id="panel-blog"
                class="content-panel hidden bg-[#FCFBFA] p-5 sm:p-7 lg:p-8"
                role="tabpanel"
                aria-labelledby="tab-blog"
                data-panel="blog"
                hidden
            >
                {{-- Header --}}
                <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-[#8d6666]"></span>
                            <span class="text-xs text-[#A18E89] kohan-bold">مدیریت محتوای سایت</span>
                        </div>

                        <h2 class="mt-2 text-xl text-[#362727] sm:text-2xl kohan-bold">
                            مدیریت مقالات
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-[#948784]">
                            مقالات سایت را ثبت، ویرایش و مدیریت کنید.
                        </p>
                    </div>

                    <button
                        type="button"
                        id="add-blog-post-button"
                        class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#542b2e] px-5 py-3 text-sm text-white shadow-lg shadow-[#542b2e]/10 transition hover:-translate-y-0.5 hover:bg-[#674040] focus:outline-none focus:ring-2 focus:ring-[#8d6666] focus:ring-offset-2 kohan-bold"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                        </svg>
                        مقاله جدید
                    </button>
                </div>

                {{-- Search and Filters --}}
                <form
                    action="{{ route('admin.site-content.edit') }}"
                    method="GET"
                    class="mb-6 rounded-2xl border border-[#EAE3E0] bg-white p-4 shadow-[0_4px_18px_rgba(54,39,39,0.025)] sm:p-5"
                >
                    <input type="hidden" name="tab" value="blog">

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-[1fr_180px_auto]">
                        <div class="relative">
                            <svg
                                class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-[#A99994]"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                aria-hidden="true"
                            >
                                <circle cx="11" cy="11" r="7"/>
                                <path stroke-linecap="round" d="m16 16 4 4"/>
                            </svg>

                            <input
                                type="search"
                                name="blog_search"
                                value="{{ request('blog_search') }}"
                                placeholder="جست‌وجوی عنوان مقاله..."
                                class="w-full rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] py-3 pr-11 pl-4 text-sm text-[#362727] outline-none transition placeholder:text-[#B4A9A5] focus:border-[#8d6666] focus:bg-white focus:ring-2 focus:ring-[#8d6666]/10"
                            >
                        </div>

                        <select
                            name="blog_sort"
                            class="w-full cursor-pointer rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-sm text-[#554744] outline-none transition focus:border-[#8d6666] focus:ring-2 focus:ring-[#8d6666]/10"
                        >
                            <option value="newest" @selected(request('blog_sort', 'newest') === 'newest')>
                                جدیدترین
                            </option>

                            <option value="oldest" @selected(request('blog_sort') === 'oldest')>
                                قدیمی‌ترین
                            </option>
                        </select>

                        <button
                            type="submit"
                            class="cursor-pointer rounded-xl border border-[#E5DCDA] bg-[#F3EDEB] px-5 py-3 text-sm text-[#542b2e] transition hover:border-[#DCCBC9] hover:bg-[#EDE2E0] kohan-bold"
                        >
                            اعمال فیلتر
                        </button>
                    </div>
                </form>

                {{-- Blog Posts Table --}}
                <div class="overflow-hidden rounded-2xl border border-[#EAE3E0] bg-white shadow-[0_4px_18px_rgba(54,39,39,0.025)]">
                    <div class="flex items-center justify-between border-b border-[#F0EBE9] px-5 py-4">
                        <div>
                            <h3 class="text-sm text-[#362727] kohan-bold">
                                فهرست مقالات
                            </h3>

                            <p class="mt-1 text-xs text-[#A19692]">
                                اطلاعات و وضعیت انتشار مقالات ثبت‌شده
                            </p>
                        </div>

                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#F3E9E9] text-[#542b2e]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 4h14v16H5zM8 8h8M8 12h8M8 16h5"/>
                            </svg>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[750px] text-right text-sm">
                            <thead class="bg-[#FAF8F7] text-[#8E7D78] kohan-bold">
                                <tr>
                                    <th class="px-4 py-4">ردیف</th>
                                    <th class="px-4 py-4">عنوان مقاله</th>
                                    <th class="px-4 py-4">تاریخ انتشار</th>
                                    <th class="px-4 py-4">وضعیت</th>
                                    <th class="px-4 py-4">عملیات</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[#F0EBE9]">
                                @forelse ($blogPosts as $blogPost)
                                    <tr class="transition duration-200 hover:bg-[#FCFAF9]">
                                        <td class="px-4 py-4 text-[#A19692]">
                                            {{ $blogPosts->firstItem() + $loop->index }}
                                        </td>

                                        <td class="px-4 py-4 text-[#362727] kohan-bold">
                                            {{ $blogPost->title }}
                                        </td>

                                        <td class="px-4 py-4 text-[#8E7D78]">
                                            {{ $blogPost->published_at ? \App\Support\NumberHelper::toPersian(\App\Support\DateHelper::toPersian($blogPost->published_at, 'Y/m/d')) : '—' }}
                                        </td>

                                        <td class="px-4 py-4">
                                            @if ($blogPost->status === 'published')
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs text-emerald-700 kohan-bold">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                    منتشر شده
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs text-amber-700 kohan-bold">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                    پیش‌نویس
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-4">
                                            <div class="flex items-center gap-2">
                                                <button
                                                    type="button"
                                                    class="edit-blog-post-button inline-flex cursor-pointer items-center gap-2 rounded-lg border border-[#E8DEDC] bg-white px-3 py-2 text-xs text-[#674040] transition hover:border-[#CBB5B2] hover:bg-[#F8F1F0] kohan-bold"
                                                    data-id="{{ $blogPost->id }}"
                                                    data-title="{{ $blogPost->title }}"
                                                    data-summary="{{ $blogPost->summary }}"
                                                    data-body="{{ $blogPost->body }}"
                                                    data-status="{{ $blogPost->status }}"
                                                >
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16 4 4 4M4 20l4-.8L19.2 8a2.26 2.26 0 0 0-3.2-3.2L4.8 16 4 20Z"/>
                                                    </svg>
                                                    ویرایش
                                                </button>

                                                <button
                                                    type="button"
                                                    class="delete-blog-post-button inline-flex cursor-pointer items-center gap-2 rounded-lg border border-red-200 bg-white px-3 py-2 text-xs text-red-600 transition hover:border-red-300 hover:bg-red-50 kohan-bold"
                                                    data-id="{{ $blogPost->id }}"
                                                    data-title="{{ $blogPost->title }}"
                                                >
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M5 7l1 13h12l1-13M9 7V4h6v3"/>
                                                    </svg>
                                                    حذف
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-16 text-center">
                                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#F5EFED] text-[#8d6666]">
                                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 4h14v16H5zM8 8h8M8 12h8M8 16h5"/>
                                                </svg>
                                            </div>

                                            <p class="mt-4 text-sm text-[#674040] kohan-bold">
                                                @if (request()->filled('blog_search'))
                                                    مقاله‌ای با این عنوان پیدا نشد.
                                                @else
                                                    هنوز مقاله‌ای ثبت نشده است.
                                                @endif
                                            </p>

                                            <p class="mt-1 text-xs text-[#A19692]">
                                                مقالات ثبت‌شده در این قسمت نمایش داده می‌شوند.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Pagination --}}
                @if ($blogPosts->hasPages())
                    <div class="mt-5 rounded-xl border border-[#EAE3E0] bg-white px-4 py-3">
                        {{ $blogPosts->links() }}
                    </div>
                @endif
            </div>
        </section>

    </div>

    {{-- Product Modal --}}
    <div
        id="product-modal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-[#24191A]/60 p-4 backdrop-blur-sm"
        aria-hidden="true"
    >
        <div
            class="my-auto w-full max-w-2xl overflow-hidden rounded-2xl border border-[#EAE3E0] bg-white shadow-[0_25px_80px_rgba(36,25,26,0.25)]"
            role="dialog"
            aria-modal="true"
            aria-labelledby="product-modal-title"
        >
            {{-- Modal Header --}}
            <div class="flex items-center justify-between border-b border-[#F0EBE9] bg-[#FAF8F7] px-5 py-4 sm:px-7">
                <div>
                    <div class="mb-2 flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-[#8d6666]"></span>
                        <span class="text-xs text-[#A18E89] kohan-bold">
                            مدیریت محصولات
                        </span>
                    </div>

                    <h2 id="product-modal-title" class="text-lg text-[#362727] sm:text-xl kohan-bold">
                        افزودن محصول جدید
                    </h2>

                    <p id="product-modal-subtitle" class="mt-1 text-xs text-[#948784]">
                        اطلاعات محصول را وارد کنید.
                    </p>
                </div>

                <button
                    type="button"
                    id="close-product-modal"
                    class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl text-[#948784] transition hover:bg-[#F0E8E6] hover:text-[#542b2e]"
                    aria-label="بستن پنجره"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m18 6-12 12M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Modal Form --}}
            <form
                id="product-form"
                action="{{ route('admin.products.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <input type="hidden" name="_product_form" value="1">
                <input type="hidden" id="product-method" name="_method" value="POST">

                <div class="max-h-[70vh] space-y-7 overflow-y-auto px-5 py-6 sm:px-7">

                    {{-- Product Name --}}
                    <div>
                        <label for="product-name" class="mb-2 block text-sm text-[#554744] kohan-bold">
                            نام محصول <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="product-name"
                            name="name"
                            required
                            maxlength="255"
                            value="{{ old('_product_form') ? old('name') : '' }}"
                            placeholder="نام محصول را وارد کنید"
                            class="w-full rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-sm text-[#362727] outline-none transition placeholder:text-[#B4A9A5] focus:border-[#8d6666] focus:bg-white focus:ring-2 focus:ring-[#8d6666]/10"
                        >
                    </div>

                    {{-- Product Image --}}
                    <div>
                        <label for="product-image" class="mb-2 block text-sm text-[#554744] kohan-bold">
                            تصویر محصول
                        </label>

                        <div class="rounded-xl border border-dashed border-[#DCCBC9] bg-[#FAF8F7] p-3 transition hover:border-[#B99B98]">
                            <input
                                type="file"
                                id="product-image"
                                name="image"
                                accept=".jpg,.jpeg,.png,.webp"
                                class="block w-full cursor-pointer text-sm text-[#796B67] file:ml-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-[#F0E5E3] file:px-4 file:py-2.5 file:text-xs file:text-[#542b2e] hover:file:bg-[#E8D9D7] kohan-bold"
                            >
                        </div>

                        <p class="mt-2 text-xs leading-6 text-[#A19692]">
                            فرمت‌های مجاز: JPG، PNG و WebP؛ حداکثر حجم ۵ مگابایت.
                        </p>

                        <p id="product-image-hint" class="mt-1 hidden text-xs text-[#8d6666]">
                            اگر تصویر جدید انتخاب نکنید، تصویر فعلی حفظ می‌شود.
                        </p>
                    </div>

                    {{-- Product Description --}}
                    <div>
                        <label for="product-description" class="mb-2 block text-sm text-[#554744] kohan-bold">
                            توضیحات محصول
                        </label>

                        <textarea
                            id="product-description"
                            name="description"
                            rows="5"
                            placeholder="توضیحات محصول را وارد کنید..."
                            class="w-full resize-y rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-sm leading-7 text-[#362727] outline-none transition placeholder:text-[#B4A9A5] focus:border-[#8d6666] focus:bg-white focus:ring-2 focus:ring-[#8d6666]/10"
                        >{{ old('_product_form') ? old('description') : '' }}</textarea>
                    </div>

                    {{-- Product Properties --}}
                    <section class="border-t border-[#F0EBE9] pt-6">
                        <div class="mb-4 flex items-center justify-between gap-3">
                            <div>
                                <h3 class="text-sm text-[#554744] kohan-bold">خواص محصول</h3>
                                <p class="mt-1 text-xs text-[#A19692]">ویژگی‌های محصول را وارد کنید.</p>
                            </div>

                            <button
                                type="button"
                                id="add-property"
                                class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-lg border border-[#DCCBC9] bg-white px-3 py-2 text-xs text-[#674040] transition hover:bg-[#F8F1F0] kohan-bold"
                            >
                                <span class="text-base leading-none">+</span>
                                افزودن خاصیت
                            </button>
                        </div>

                        <div id="properties-container" class="space-y-3">
                            @if(old('_product_form') && is_array(old('properties')))
                                @foreach(old('properties') as $property)
                                    <div class="flex items-center gap-2">
                                        <input
                                            type="text"
                                            name="properties[]"
                                            value="{{ $property }}"
                                            placeholder="خاصیت محصول"
                                            class="min-w-0 flex-1 rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-sm text-[#362727] outline-none transition focus:border-[#8d6666] focus:bg-white"
                                        >
                                        <button type="button" class="remove-product-row flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-lg text-[#A18E89] transition hover:bg-red-50 hover:text-red-600" aria-label="حذف خاصیت">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3"/>
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </section>

                    {{-- Product Sizes --}}
                    <section class="border-t border-[#F0EBE9] pt-6">
                        <div class="mb-4 flex items-center justify-between gap-3">
                            <div>
                                <h3 class="text-sm text-[#554744] kohan-bold">سایز محصول</h3>
                                <p class="mt-1 text-xs text-[#A19692]">ضخامت و عرض هر سایز را مشخص کنید.</p>
                            </div>

                            <button
                                type="button"
                                id="add-size"
                                class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-lg border border-[#DCCBC9] bg-white px-3 py-2 text-xs text-[#674040] transition hover:bg-[#F8F1F0] kohan-bold"
                            >
                                <span class="text-base leading-none">+</span>
                                افزودن سایز
                            </button>
                        </div>

                        <div id="sizes-container" class="space-y-3">
                            @if(old('_product_form') && is_array(old('sizes')))
                                @foreach(old('sizes') as $size)
                                    <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-[1fr_1fr_auto]">
                                        <div>
                                            <label class="mb-2 block text-xs text-[#796B67]">ضخامت (میلی‌متر)</label>
                                            <input
                                                type="number"
                                                step="any"
                                                min="0"
                                                name="sizes[][thickness]"
                                                value="{{ $size['thickness'] ?? '' }}"
                                                placeholder="مثلاً 0.5"
                                                class="w-full rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-sm text-[#362727] outline-none transition focus:border-[#8d6666] focus:bg-white"
                                            >
                                        </div>

                                        <div>
                                            <label class="mb-2 block text-xs text-[#796B67]">عرض (سانتی‌متر)</label>
                                            <input
                                                type="number"
                                                step="any"
                                                min="0"
                                                name="sizes[][width]"
                                                value="{{ $size['width'] ?? '' }}"
                                                placeholder="مثلاً 120"
                                                class="w-full rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-sm text-[#362727] outline-none transition focus:border-[#8d6666] focus:bg-white"
                                            >
                                        </div>

                                        <button type="button" class="remove-product-row flex h-10 w-10 cursor-pointer items-center justify-center rounded-lg text-[#A18E89] transition hover:bg-red-50 hover:text-red-600" aria-label="حذف سایز">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3"/>
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </section>

                    {{-- Product EP --}}
                    <section class="border-t border-[#F0EBE9] pt-6">
                        <div class="mb-4 flex items-center justify-between gap-3">
                            <div>
                                <h3 class="text-sm text-[#554744] kohan-bold">EP</h3>
                                <p class="mt-1 text-xs text-[#A19692]">مقادیر EP محصول را وارد کنید.</p>
                            </div>

                            <button
                                type="button"
                                id="add-ep"
                                class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-lg border border-[#DCCBC9] bg-white px-3 py-2 text-xs text-[#674040] transition hover:bg-[#F8F1F0] kohan-bold"
                            >
                                <span class="text-base leading-none">+</span>
                                افزودن EP
                            </button>
                        </div>

                        <div id="ep-container" class="space-y-3">
                            @if(old('_product_form') && is_array(old('eps')))
                                @foreach(old('eps') as $ep)
                                    <div class="flex items-center gap-2">
                                        <input
                                            type="text"
                                            name="eps[]"
                                            value="{{ $ep }}"
                                            placeholder="مقدار EP"
                                            class="min-w-0 flex-1 rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-sm text-[#362727] outline-none transition focus:border-[#8d6666] focus:bg-white"
                                        >
                                        <button type="button" class="remove-product-row flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-lg text-[#A18E89] transition hover:bg-red-50 hover:text-red-600" aria-label="حذف EP">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3"/>
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </section>

                    {{-- Product Goods Descriptions --}}
                    <section class="border-t border-[#F0EBE9] pt-6">
                        <div class="mb-4 flex items-center justify-between gap-3">
                            <div>
                                <h3 class="text-sm text-[#554744] kohan-bold">شرح کالا</h3>
                                <p class="mt-1 text-xs text-[#A19692]">شرح‌های مربوط به کالا را وارد کنید.</p>
                            </div>

                            <button
                                type="button"
                                id="add-goods-description"
                                class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-lg border border-[#DCCBC9] bg-white px-3 py-2 text-xs text-[#674040] transition hover:bg-[#F8F1F0] kohan-bold"
                            >
                                <span class="text-base leading-none">+</span>
                                افزودن شرح کالا
                            </button>
                        </div>

                        <div id="goods-descriptions-container" class="space-y-3">
                            @if(old('_product_form') && is_array(old('goods_descriptions')))
                                @foreach(old('goods_descriptions') as $goodsDescription)
                                    <div class="flex items-center gap-2">
                                        <input
                                            type="text"
                                            name="goods_descriptions[]"
                                            value="{{ $goodsDescription }}"
                                            placeholder="شرح کالا"
                                            class="min-w-0 flex-1 rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-sm text-[#362727] outline-none transition focus:border-[#8d6666] focus:bg-white"
                                        >
                                        <button type="button" class="remove-product-row flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-lg text-[#A18E89] transition hover:bg-red-50 hover:text-red-600" aria-label="حذف شرح کالا">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3"/>
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </section>

                    {{-- Featured Product --}}
                    <section class="border-t border-[#F0EBE9] pt-6">
                        <label class="flex cursor-pointer items-center justify-between gap-4 rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] p-4 transition hover:border-[#D3C1BE]">
                            <div>
                                <span class="block text-sm text-[#554744] kohan-bold">
                                    محصول ویژه
                                </span>
                                <span class="mt-1 block text-xs leading-6 text-[#A19692]">
                                    با فعال‌کردن این گزینه، محصول در اسلایدر محصولات ویژه نمایش داده می‌شود.
                                </span>
                            </div>

                            <span class="relative inline-flex shrink-0 items-center">
                                <input
                                    type="checkbox"
                                    name="is_featured"
                                    value="1"
                                    class="peer sr-only"
                                    {{ old('_product_form') && old('is_featured') ? 'checked' : '' }}
                                >
                                <span class="h-6 w-11 rounded-full bg-[#D9CECB] transition peer-checked:bg-[#674040]"></span>
                                <span class="absolute right-1 h-4 w-4 rounded-full bg-white shadow-sm transition peer-checked:translate-x-[-20px]"></span>
                            </span>
                        </label>
                    </section>

                </div>

                {{-- Modal Footer --}}
                <div class="flex flex-col-reverse gap-3 border-t border-[#F0EBE9] bg-[#FAF8F7] px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-7">
                    <button
                        type="button"
                        id="cancel-product-modal"
                        class="cursor-pointer rounded-xl border border-[#E5DCDA] bg-white px-5 py-3 text-sm text-[#796B67] transition hover:border-[#D3C1BE] hover:bg-[#F5EFED] kohan-bold"
                    >
                        انصراف
                    </button>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <button
                            type="submit"
                            name="status"
                            value="draft"
                            class="cursor-pointer rounded-xl border border-[#DCCBC9] bg-white px-5 py-3 text-sm text-[#674040] transition hover:border-[#BFA4A1] hover:bg-[#F8F1F0] kohan-bold"
                        >
                            ذخیره پیش‌نویس
                        </button>

                        <button
                            type="submit"
                            name="status"
                            value="published"
                            class="cursor-pointer rounded-xl bg-[#542b2e] px-5 py-3 text-sm text-white shadow-md shadow-[#542b2e]/10 transition hover:-translate-y-0.5 hover:bg-[#674040] kohan-bold"
                        >
                            انتشار محصول
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Blog Post Modal --}}
    <div
        id="blog-post-modal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-[#24191A]/60 p-4 backdrop-blur-sm"
        aria-hidden="true"
    >
        <div
            class="my-auto w-full max-w-3xl overflow-hidden rounded-2xl border border-[#EAE3E0] bg-white shadow-[0_25px_80px_rgba(36,25,26,0.25)]"
            role="dialog"
            aria-modal="true"
            aria-labelledby="blog-post-modal-title"
        >
            {{-- Modal Header --}}
            <div class="flex items-center justify-between border-b border-[#F0EBE9] bg-[#FAF8F7] px-5 py-4 sm:px-7">
                <div>
                    <div class="mb-2 flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-[#8d6666]"></span>
                        <span class="text-xs text-[#A18E89] kohan-bold">
                            مدیریت مقالات
                        </span>
                    </div>

                    <h2 id="blog-post-modal-title" class="text-lg text-[#362727] sm:text-xl kohan-bold">
                        افزودن مقاله جدید
                    </h2>

                    <p id="blog-post-modal-subtitle" class="mt-1 text-xs text-[#948784]">
                        اطلاعات مقاله را وارد کنید.
                    </p>
                </div>

                <button
                    type="button"
                    id="close-blog-post-modal"
                    class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl text-[#948784] transition hover:bg-[#F0E8E6] hover:text-[#542b2e]"
                    aria-label="بستن پنجره"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m18 6-12 12M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Modal Form --}}
            <form
                id="blog-post-form"
                action="{{ route('admin.blog-posts.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <input type="hidden" name="_blog_form" value="1">
                <input type="hidden" id="blog-post-method" name="_method" value="POST">

                <div class="max-h-[70vh] space-y-6 overflow-y-auto px-5 py-6 sm:px-7">

                    {{-- Blog Title --}}
                    <div>
                        <label for="blog-post-title" class="mb-2 block text-sm text-[#554744] kohan-bold">
                            عنوان مقاله <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="blog-post-title"
                            name="title"
                            required
                            maxlength="255"
                            value="{{ old('_blog_form') ? old('title') : '' }}"
                            placeholder="عنوان مقاله را وارد کنید"
                            class="w-full rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-sm text-[#362727] outline-none transition placeholder:text-[#B4A9A5] focus:border-[#8d6666] focus:bg-white focus:ring-2 focus:ring-[#8d6666]/10"
                        >
                    </div>

                    {{-- Blog Summary --}}
                    <div>
                        <label for="blog-post-summary" class="mb-2 block text-sm text-[#554744] kohan-bold">
                            خلاصه مقاله
                        </label>

                        <textarea
                            id="blog-post-summary"
                            name="summary"
                            rows="3"
                            placeholder="خلاصه کوتاهی از مقاله بنویسید..."
                            class="w-full resize-y rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-sm leading-7 text-[#362727] outline-none transition placeholder:text-[#B4A9A5] focus:border-[#8d6666] focus:bg-white focus:ring-2 focus:ring-[#8d6666]/10"
                        >{{ old('_blog_form') ? old('summary') : '' }}</textarea>
                    </div>

                    {{-- Blog Image --}}
                    <div>
                        <label for="blog-post-image" class="mb-2 block text-sm text-[#554744] kohan-bold">
                            تصویر مقاله
                        </label>

                        <div class="rounded-xl border border-dashed border-[#DCCBC9] bg-[#FAF8F7] p-3 transition hover:border-[#B99B98]">
                            <input
                                type="file"
                                id="blog-post-image"
                                name="image"
                                accept=".jpg,.jpeg,.png,.webp"
                                class="block w-full cursor-pointer text-sm text-[#796B67] file:ml-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-[#F0E5E3] file:px-4 file:py-2.5 file:text-xs file:text-[#542b2e] hover:file:bg-[#E8D9D7] kohan-bold"
                            >
                        </div>

                        <p class="mt-2 text-xs leading-6 text-[#A19692]">
                            فرمت‌های مجاز: JPG، PNG و WebP؛ حداکثر حجم ۵ مگابایت.
                        </p>

                        <p id="blog-post-image-hint" class="mt-1 hidden text-xs text-[#8d6666]">
                            اگر تصویر جدید انتخاب نکنید، تصویر فعلی حفظ می‌شود.
                        </p>
                    </div>

                    {{-- Blog Body --}}
                    <div>
                        <label for="blog-post-body" class="mb-2 block text-sm text-[#554744] kohan-bold">
                            متن کامل مقاله <span class="text-red-500">*</span>
                        </label>

                        <textarea
                            id="blog-post-body"
                            name="body"
                            rows="10"
                            required
                            placeholder="متن کامل مقاله را وارد کنید..."
                            class="w-full resize-y rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-sm leading-7 text-[#362727] outline-none transition placeholder:text-[#B4A9A5] focus:border-[#8d6666] focus:bg-white focus:ring-2 focus:ring-[#8d6666]/10"
                        >{{ old('_blog_form') ? old('body') : '' }}</textarea>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="flex flex-col-reverse gap-3 border-t border-[#F0EBE9] bg-[#FAF8F7] px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-7">
                    <button
                        type="button"
                        id="cancel-blog-post-modal"
                        class="cursor-pointer rounded-xl border border-[#E5DCDA] bg-white px-5 py-3 text-sm text-[#796B67] transition hover:border-[#D3C1BE] hover:bg-[#F5EFED] kohan-bold"
                    >
                        انصراف
                    </button>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <button
                            type="submit"
                            name="status"
                            value="draft"
                            class="cursor-pointer rounded-xl border border-[#DCCBC9] bg-white px-5 py-3 text-sm text-[#674040] transition hover:border-[#BFA4A1] hover:bg-[#F8F1F0] kohan-bold"
                        >
                            ذخیره پیش‌نویس
                        </button>

                        <button
                            type="submit"
                            name="status"
                            value="published"
                            class="cursor-pointer rounded-xl bg-[#542b2e] px-5 py-3 text-sm text-white shadow-md shadow-[#542b2e]/10 transition hover:-translate-y-0.5 hover:bg-[#674040] kohan-bold"
                        >
                            انتشار مقاله
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    {{-- Delete Product Modal --}}
    <div
        id="delete-product-modal"
        class="fixed inset-0 z-[110] hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
        aria-hidden="true"
    >
        <div
            class="w-full max-w-md overflow-hidden rounded-2xl border border-white/10 bg-[#222222] shadow-2xl"
            role="dialog"
            aria-modal="true"
            aria-labelledby="delete-product-modal-title"
        >
            <div class="p-6 sm:p-7">
                <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl border border-red-400/20 bg-red-500/10 text-red-300">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9 1.9 18a2 2 0 0 0 1.7 3h16.8a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
                    </svg>
                </div>

                <h2
                    id="delete-product-modal-title"
                    class="text-lg font-extrabold text-white kohan-bold"
                >
                    حذف محصول
                </h2>

                <p class="mt-3 text-sm leading-7 text-white/60">
                    آیا از حذف محصول
                    <span id="delete-product-name" class="font-bold text-white kohan-bold"></span>
                    مطمئن هستید؟ این عملیات قابل بازگشت نیست.
                </p>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-white/10 px-6 py-4 sm:flex-row sm:justify-end sm:px-7">
                <button
                    type="button"
                    id="cancel-delete-product"
                    class="cursor-pointer rounded-xl border border-white/10 px-5 py-3 text-sm font-bold text-white/70 transition hover:bg-white/[0.06] hover:text-white kohan-bold"
                >
                    انصراف
                </button>

                <form id="delete-product-form" method="POST" action="">
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="w-full cursor-pointer rounded-xl bg-red-600 px-5 py-3 text-sm font-extrabold text-white transition hover:bg-red-700 kohan-bold"
                    >
                        بله، حذف شود
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Delete Blog Post Modal --}}
    <div
        id="delete-blog-post-modal"
        class="fixed inset-0 z-[110] hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
        aria-hidden="true"
    >
        <div
            class="w-full max-w-md overflow-hidden rounded-2xl border border-white/10 bg-[#222222] shadow-2xl"
            role="dialog"
            aria-modal="true"
            aria-labelledby="delete-blog-post-title"
        >
            <div class="p-6">
                <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-red-500/10 text-red-400">
                    <svg
                        class="h-6 w-6"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        aria-hidden="true"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 9v4m0 4h.01M10.3 3.9 1.9 18a2 2 0 0 0 1.7 3h16.8a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"
                        />
                    </svg>
                </div>

                <h2
                    id="delete-blog-post-title"
                    class="text-lg font-extrabold text-white kohan-bold"
                >
                    حذف مقاله
                </h2>

                <p class="mt-3 text-sm leading-7 text-white/60">
                    آیا از حذف مقاله
                    <span
                        id="delete-blog-post-name"
                        class="font-bold text-white"
                    ></span>
                    مطمئن هستید؟ این عملیات قابل بازگشت نیست.
                </p>
            </div>

            <form
                id="delete-blog-post-form"
                action=""
                method="POST"
                class="flex items-center justify-end gap-3 border-t border-white/10 px-6 py-4"
            >
                @csrf
                @method('DELETE')

                <button
                    type="button"
                    id="cancel-delete-blog-post"
                    class="cursor-pointer rounded-xl border border-white/10 px-4 py-2.5 text-sm font-bold text-white/70 transition hover:bg-white/[0.06] hover:text-white kohan-bold"
                >
                    انصراف
                </button>

                <button
                    type="submit"
                    class="cursor-pointer rounded-xl bg-red-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-red-700 kohan-bold"
                >
                    بله، حذف شود
                </button>
            </form>
        </div>
    </div>
@endsection

@push('styles')
    <!-- <style>
        #site-content-manager .content-tab {
            color: rgba(255, 255, 255, 0.5);
            background: transparent;
            border: 1px solid transparent;
        }

        #site-content-manager .content-tab:hover {
            color: rgba(255, 255, 255, 0.85);
            background: rgba(255, 255, 255, 0.035);
        }

        #site-content-manager .content-tab.is-active {
            color: #fff;
            background: rgba(104, 27, 33, 0.25);
            border-color: rgba(166, 75, 82, 0.28);
            box-shadow: inset 0 0 0 1px rgba(104, 27, 33, 0.12);
        }
    </style> -->
@endpush

@push('scripts')
    <script>
        (() => {
            const container = document.getElementById('site-content-manager');

            if (!container) return;

            const tabs = Array.from(container.querySelectorAll('[data-tab]'));
            const panels = Array.from(container.querySelectorAll('[data-panel]'));

            if (!tabs.length || !panels.length) return;

            const activateTab = (tabName) => {
                tabs.forEach((tab) => {
                    const isActive = tab.dataset.tab === tabName;

                    tab.classList.toggle('is-active', isActive);
                    tab.setAttribute('aria-selected', String(isActive));
                    tab.tabIndex = isActive ? 0 : -1;
                });

                panels.forEach((panel) => {
                    const isActive = panel.dataset.panel === tabName;

                    panel.hidden = !isActive;
                    panel.classList.toggle('hidden', !isActive);
                });
            };

            tabs.forEach((tab, index) => {
                tab.addEventListener('click', () => {
                    activateTab(tab.dataset.tab);
                });

                tab.addEventListener('keydown', (event) => {
                    let nextIndex = index;

                    if (event.key === 'ArrowLeft') {
                        nextIndex = (index + 1) % tabs.length;
                    } else if (event.key === 'ArrowRight') {
                        nextIndex = (index - 1 + tabs.length) % tabs.length;
                    } else if (event.key === 'Home') {
                        nextIndex = 0;
                    } else if (event.key === 'End') {
                        nextIndex = tabs.length - 1;
                    } else {
                        return;
                    }

                    event.preventDefault();

                    tabs[nextIndex].focus();
                    activateTab(tabs[nextIndex].dataset.tab);
                });
            });

            const requestedTab = @json(
                session('active_tab')
                ?? (
                    $errors->any() && old('_blog_form')
                        ? 'blog'
                        : (
                            $errors->any() && old('_product_form')
                                ? 'products'
                                : request('tab', 'main')
                        )
                )
            );

            const validTabs = tabs.map((tab) => tab.dataset.tab);

            activateTab(
                validTabs.includes(requestedTab)
                    ? requestedTab
                    : 'main'
            );
        })();
    </script>

    <script>
        (() => {
            const containers = {
                activity_areas: document.getElementById('activity-areas-container'),
                phones: document.getElementById('phones-container'),
            };

            const createField = (type) => {
                const row = document.createElement('div');
                row.className = 'dynamic-field-row flex items-center gap-3';

                const input = document.createElement('input');
                input.type = 'text';
                input.name = type === 'phones' ? 'phones[]' : 'activity_areas[]';
                input.className = type === 'phones'
                    ? 'min-w-0 flex-1 rounded-xl border border-white/10 bg-black/20 px-4 py-3 text-left text-sm text-white outline-none transition placeholder:text-white/25 focus:border-[#681b21] focus:ring-2 focus:ring-[#681b21]/20'
                    : 'min-w-0 flex-1 rounded-xl border border-white/10 bg-black/20 px-4 py-3 text-sm text-white outline-none transition placeholder:text-white/25 focus:border-[#681b21] focus:ring-2 focus:ring-[#681b21]/20';

                input.maxLength = type === 'phones' ? 30 : 255;
                input.placeholder = type === 'phones'
                    ? '02612345678'
                    : 'حوزه فعالیت را وارد کنید';

                if (type === 'phones') {
                    input.inputMode = 'tel';
                    input.dir = 'ltr';
                }

                const removeButton = document.createElement('button');
                removeButton.type = 'button';
                removeButton.dataset.removeField = '';
                removeButton.className = 'inline-flex h-11 w-11 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-red-400/20 text-red-300 transition hover:bg-red-500/10';
                removeButton.setAttribute(
                    'aria-label',
                    type === 'phones' ? 'حذف شماره تلفن' : 'حذف حوزه فعالیت'
                );
                removeButton.textContent = '×';

                row.append(input, removeButton);

                return row;
            };

            document.querySelectorAll('[data-add-field]').forEach((button) => {
                button.addEventListener('click', () => {
                    const type = button.dataset.addField;
                    const container = containers[type];

                    if (!container || container.children.length >= 30) {
                        return;
                    }

                    const row = createField(type);
                    container.appendChild(row);
                    row.querySelector('input')?.focus();
                });
            });

            Object.entries(containers).forEach(([type, container]) => {
                if (!container) {
                    return;
                }

                container.addEventListener('click', (event) => {
                    const button = event.target.closest('[data-remove-field]');

                    if (!button) {
                        return;
                    }

                    const row = button.closest('.dynamic-field-row');

                    if (!row) {
                        return;
                    }

                    if (container.children.length > 1) {
                        row.remove();
                        return;
                    }

                    const input = row.querySelector('input');

                    if (input) {
                        input.value = '';
                        input.focus();
                    }
                });
            });
        })();
    </script>

    <!-- Product-modal -->
    <!-- <script>
        (() => {
            const modal = document.getElementById('product-modal');
            const openButton = document.getElementById('add-product-button');
            const closeButton = document.getElementById('close-product-modal');
            const cancelButton = document.getElementById('cancel-product-modal');

            const form = document.getElementById('product-form');
            const methodInput = document.getElementById('product-method');
            const nameInput = document.getElementById('product-name');
            const descriptionInput = document.getElementById('product-description');
            const title = document.getElementById('product-modal-title');
            const subtitle = document.getElementById('product-modal-subtitle');
            const imageHint = document.getElementById('product-image-hint');
            const imageInput = document.getElementById('product-image');

            const propertiesContainer = document.getElementById('properties-container');
            const sizesContainer = document.getElementById('sizes-container');
            const epContainer = document.getElementById('ep-container');
            const goodsDescriptionsContainer = document.getElementById('goods-descriptions-container');

            const addPropertyButton = document.getElementById('add-property');
            const addSizeButton = document.getElementById('add-size');
            const addEpButton = document.getElementById('add-ep');
            const addGoodsDescriptionButton = document.getElementById('add-goods-description');

            const featuredInput = form?.querySelector('input[name="is_featured"]');

            if (
                !modal ||
                !openButton ||
                !closeButton ||
                !cancelButton ||
                !form ||
                !methodInput ||
                !nameInput ||
                !descriptionInput ||
                !title ||
                !propertiesContainer ||
                !sizesContainer ||
                !epContainer ||
                !goodsDescriptionsContainer
            ) {
                return;
            }

            const storeUrl = @json(route('admin.products.store'));
            const updateUrlTemplate = @json(route('admin.products.update', ['product' => '__PRODUCT_ID__']));

            const removeButtonHtml = `
                <button
                    type="button"
                    class="remove-product-row flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-lg text-[#A18E89] transition hover:bg-red-50 hover:text-red-600"
                    aria-label="حذف مورد"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3"/>
                    </svg>
                </button>
            `;

            // Create a text row
            const createTextRow = (container, name, placeholder, value = '') => {
                const row = document.createElement('div');
                row.className = 'flex items-center gap-2';

                const input = document.createElement('input');
                input.type = 'text';
                input.name = name;
                input.value = value ?? '';
                input.placeholder = placeholder;
                input.className = 'min-w-0 flex-1 rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-sm text-[#362727] outline-none transition focus:border-[#8d6666] focus:bg-white';

                row.appendChild(input);
                row.insertAdjacentHTML('beforeend', removeButtonHtml);
                container.appendChild(row);

                return row;
            };

            let sizeIndex = 0;

            // Create a size row
            const createSizeRow = (container, thickness = '', width = '') => {
                const index = sizeIndex++;

                const row = document.createElement('div');
                row.className = 'grid grid-cols-1 items-end gap-3 sm:grid-cols-[1fr_1fr_auto]';

                row.innerHTML = `
                    <div>
                        <label class="mb-2 block text-xs text-[#796B67]">
                            ضخامت (میلی‌متر)
                        </label>
                        <input
                            type="number"
                            step="any"
                            min="0"
                            name="sizes[${index}][thickness]"
                            value="${thickness ?? ''}"
                            placeholder="مثلاً 0.5"
                            class="w-full rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-sm text-[#362727] outline-none transition focus:border-[#8d6666] focus:bg-white"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-xs text-[#796B67]">
                            عرض (سانتی‌متر)
                        </label>
                        <input
                            type="number"
                            step="any"
                            min="0"
                            name="sizes[${index}][width]"
                            value="${width ?? ''}"
                            placeholder="مثلاً 120"
                            class="w-full rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-sm text-[#362727] outline-none transition focus:border-[#8d6666] focus:bg-white"
                        >
                    </div>

                    ${removeButtonHtml}
                `;

                container.appendChild(row);

                return row;
            };

            // Clear all dynamic rows
            const clearDynamicRows = () => {
                propertiesContainer.innerHTML = '';
                sizesContainer.innerHTML = '';
                epContainer.innerHTML = '';
                goodsDescriptionsContainer.innerHTML = '';

                sizeIndex = 0;
            };

            // Load text rows
            const loadTextRows = (container, name, placeholder, values) => {
                if (!Array.isArray(values)) {
                    return;
                }

                values.forEach((value) => {
                    createTextRow(container, name, placeholder, value);
                });
            };

            // Reset modal for creating a product
            const resetToCreateMode = () => {
                form.action = storeUrl;
                methodInput.value = 'POST';

                nameInput.value = '';
                descriptionInput.value = '';

                if (imageInput) {
                    imageInput.value = '';
                }

                clearDynamicRows();

                if (featuredInput) {
                    featuredInput.checked = false;
                }

                title.textContent = 'افزودن محصول جدید';
                subtitle.textContent = 'اطلاعات محصول را وارد کنید.';

                if (imageHint) {
                    imageHint.classList.add('hidden');
                }

                form.querySelectorAll('button[type="submit"]').forEach((button) => {
                    button.classList.remove('hidden');
                });
            };

            // Open modal
            const openModal = () => {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.setAttribute('aria-hidden', 'false');

                document.body.classList.add('overflow-hidden');

                window.requestAnimationFrame(() => {
                    nameInput.focus();
                });
            };

            // Close modal
            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.setAttribute('aria-hidden', 'true');

                document.body.classList.remove('overflow-hidden');

                openButton.focus();
            };

            // Add property row
            addPropertyButton?.addEventListener('click', () => {
                const row = createTextRow(
                    propertiesContainer,
                    'properties[]',
                    'خاصیت محصول'
                );

                row.querySelector('input')?.focus();
            });

            // Add size row
            addSizeButton?.addEventListener('click', () => {
                const row = createSizeRow(sizesContainer);

                row.querySelector('input')?.focus();
            });

            // Add EP row
            addEpButton?.addEventListener('click', () => {
                const row = createTextRow(
                    epContainer,
                    'eps[]',
                    'مقدار EP'
                );

                row.querySelector('input')?.focus();
            });

            // Add goods description row
            addGoodsDescriptionButton?.addEventListener('click', () => {
                const row = createTextRow(
                    goodsDescriptionsContainer,
                    'goods_descriptions[]',
                    'شرح کالا'
                );

                row.querySelector('input')?.focus();
            });

            // Remove the entire dynamic row
            form.addEventListener('click', (event) => {
                const removeButton = event.target.closest('.remove-product-row');

                if (!removeButton || !form.contains(removeButton)) {
                    return;
                }

                const row = removeButton.parentElement;

                if (row) {
                    row.remove();
                }
            });

            // Open create modal
            openButton.addEventListener('click', () => {
                resetToCreateMode();
                openModal();
            });

            // Edit product modal
            document.querySelectorAll('.edit-product-button').forEach((button) => {
                button.addEventListener('click', () => {
                    const productId = button.dataset.id;

                    if (!productId) {
                        return;
                    }

                    clearDynamicRows();

                    form.action = updateUrlTemplate.replace(
                        '__PRODUCT_ID__',
                        encodeURIComponent(productId)
                    );

                    methodInput.value = 'PUT';

                    nameInput.value = button.dataset.name || '';
                    descriptionInput.value = button.dataset.description || '';

                    // Load properties
                    try {
                        const properties = JSON.parse(button.dataset.properties || '[]');

                        loadTextRows(
                            propertiesContainer,
                            'properties[]',
                            'خاصیت محصول',
                            properties
                        );
                    } catch (error) {
                        console.error('Unable to load product properties:', error);
                    }

                    // Load sizes
                    try {
                        const sizes = JSON.parse(button.dataset.sizes || '[]');

                        if (Array.isArray(sizes)) {
                            sizes.forEach((size) => {
                                createSizeRow(
                                    sizesContainer,
                                    size.thickness ?? '',
                                    size.width ?? ''
                                );
                            });
                        }
                    } catch (error) {
                        console.error('Unable to load product sizes:', error);
                    }

                    // Load EP values
                    try {
                        const eps = JSON.parse(button.dataset.eps || '[]');

                        loadTextRows(
                            epContainer,
                            'eps[]',
                            'مقدار EP',
                            eps
                        );
                    } catch (error) {
                        console.error('Unable to load product EP values:', error);
                    }

                    // Load goods descriptions
                    try {
                        const descriptions = JSON.parse(
                            button.dataset.goodsDescriptions || '[]'
                        );

                        loadTextRows(
                            goodsDescriptionsContainer,
                            'goods_descriptions[]',
                            'شرح کالا',
                            descriptions
                        );
                    } catch (error) {
                        console.error('Unable to load product descriptions:', error);
                    }

                    // Load featured status
                    if (featuredInput) {
                        featuredInput.checked = button.dataset.featured === '1';
                    }

                    title.textContent = 'ویرایش محصول';
                    subtitle.textContent = 'اطلاعات محصول را ویرایش کنید.';

                    if (imageInput) {
                        imageInput.value = '';
                    }

                    if (imageHint) {
                        imageHint.classList.remove('hidden');
                    }

                    form.querySelectorAll('button[type="submit"]').forEach((submitButton) => {
                        submitButton.classList.remove('hidden');
                    });

                    openModal();
                });
            });

            // Close modal buttons
            closeButton.addEventListener('click', closeModal);
            cancelButton.addEventListener('click', closeModal);

            // Close modal when clicking outside
            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    closeModal();
                }
            });

            // Close modal with Escape key
            document.addEventListener('keydown', (event) => {
                if (
                    event.key === 'Escape' &&
                    !modal.classList.contains('hidden')
                ) {
                    closeModal();
                }
            });

            // Reopen modal after validation errors
            const shouldReopenModal = @json(
                $errors->any() && old('_product_form')
            );

            if (shouldReopenModal) {
                openModal();
            }
        })();
    </script> -->
    <!-- Product-modal -->
    @php
        $productModalData = $products->getCollection()->mapWithKeys(function ($product) {
            $details = $product->details->groupBy('type');

            return [
                $product->id => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'is_featured' => (bool) $product->is_featured,

                    'properties' => $details->get('property', collect())
                        ->pluck('value')
                        ->values(),

                    'sizes' => $details->get('size', collect())
                        ->map(fn ($detail) => [
                            'thickness' => $detail->thickness,
                            'width' => $detail->width,
                        ])
                        ->values(),

                    'eps' => $details->get('ep', collect())
                        ->pluck('value')
                        ->values(),

                    'goods_descriptions' => $details->get('goods_description', collect())
                        ->pluck('value')
                        ->values(),
                ],
            ];
        });
    @endphp

    <script>
        (() => {
            const modal = document.getElementById('product-modal');
            const openButton = document.getElementById('add-product-button');
            const closeButton = document.getElementById('close-product-modal');
            const cancelButton = document.getElementById('cancel-product-modal');

            const form = document.getElementById('product-form');
            const methodInput = document.getElementById('product-method');
            const nameInput = document.getElementById('product-name');
            const descriptionInput = document.getElementById('product-description');
            const title = document.getElementById('product-modal-title');
            const subtitle = document.getElementById('product-modal-subtitle');
            const imageHint = document.getElementById('product-image-hint');
            const imageInput = document.getElementById('product-image');

            const propertiesContainer = document.getElementById('properties-container');
            const sizesContainer = document.getElementById('sizes-container');
            const epContainer = document.getElementById('ep-container');
            const goodsDescriptionsContainer = document.getElementById('goods-descriptions-container');

            const addPropertyButton = document.getElementById('add-property');
            const addSizeButton = document.getElementById('add-size');
            const addEpButton = document.getElementById('add-ep');
            const addGoodsDescriptionButton = document.getElementById('add-goods-description');

            const featuredInput = form?.querySelector('input[name="is_featured"]');

            if (
                !modal ||
                !openButton ||
                !closeButton ||
                !cancelButton ||
                !form ||
                !methodInput ||
                !nameInput ||
                !descriptionInput ||
                !title ||
                !propertiesContainer ||
                !sizesContainer ||
                !epContainer ||
                !goodsDescriptionsContainer
            ) {
                return;
            }

            const storeUrl = @json(route('admin.products.store'));

            const updateUrlTemplate = @json(
                route('admin.products.update', ['product' => '__PRODUCT_ID__'])
            );

            // Product data loaded from the database
            const productsData = @json($productModalData);

            const removeButtonHtml = `
                <button
                    type="button"
                    class="remove-product-row flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-lg text-[#A18E89] transition hover:bg-red-50 hover:text-red-600"
                    aria-label="حذف مورد"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3"/>
                    </svg>
                </button>
            `;

            // Create a text row
            const createTextRow = (container, name, placeholder, value = '') => {
                const row = document.createElement('div');
                row.className = 'flex items-center gap-2';

                const input = document.createElement('input');
                input.type = 'text';
                input.name = name;
                input.value = value ?? '';
                input.placeholder = placeholder;
                input.className = 'min-w-0 flex-1 rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-sm text-[#362727] outline-none transition focus:border-[#8d6666] focus:bg-white';

                row.appendChild(input);
                row.insertAdjacentHTML('beforeend', removeButtonHtml);
                container.appendChild(row);

                return row;
            };

            let sizeIndex = 0;

            // Create a size row
            const createSizeRow = (container, thickness = '', width = '') => {
                const index = sizeIndex++;

                const row = document.createElement('div');
                row.className = 'grid grid-cols-1 items-end gap-3 sm:grid-cols-[1fr_1fr_auto]';

                row.innerHTML = `
                    <div>
                        <label class="mb-2 block text-xs text-[#796B67]">
                            ضخامت (میلی‌متر)
                        </label>
                        <input
                            type="number"
                            step="any"
                            min="0"
                            name="sizes[${index}][thickness]"
                            value="${thickness ?? ''}"
                            placeholder="مثلاً 0.5"
                            class="w-full rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-sm text-[#362727] outline-none transition focus:border-[#8d6666] focus:bg-white"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-xs text-[#796B67]">
                            عرض (سانتی‌متر)
                        </label>
                        <input
                            type="number"
                            step="any"
                            min="0"
                            name="sizes[${index}][width]"
                            value="${width ?? ''}"
                            placeholder="مثلاً 120"
                            class="w-full rounded-xl border border-[#E5DCDA] bg-[#FAF8F7] px-4 py-3 text-sm text-[#362727] outline-none transition focus:border-[#8d6666] focus:bg-white"
                        >
                    </div>

                    ${removeButtonHtml}
                `;

                container.appendChild(row);

                return row;
            };

            // Clear all dynamic rows
            const clearDynamicRows = () => {
                propertiesContainer.innerHTML = '';
                sizesContainer.innerHTML = '';
                epContainer.innerHTML = '';
                goodsDescriptionsContainer.innerHTML = '';

                sizeIndex = 0;
            };

            // Load text rows
            const loadTextRows = (container, name, placeholder, values) => {
                if (!Array.isArray(values)) {
                    return;
                }

                values.forEach((value) => {
                    createTextRow(container, name, placeholder, value);
                });
            };

            // Reset modal for creating a product
            const resetToCreateMode = () => {
                form.action = storeUrl;
                methodInput.value = 'POST';

                nameInput.value = '';
                descriptionInput.value = '';

                if (imageInput) {
                    imageInput.value = '';
                }

                clearDynamicRows();

                if (featuredInput) {
                    featuredInput.checked = false;
                }

                title.textContent = 'افزودن محصول جدید';
                subtitle.textContent = 'اطلاعات محصول را وارد کنید.';

                if (imageHint) {
                    imageHint.classList.add('hidden');
                }

                form.querySelectorAll('button[type="submit"]').forEach((button) => {
                    button.classList.remove('hidden');
                });
            };

            // Open modal
            const openModal = () => {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.setAttribute('aria-hidden', 'false');

                document.body.classList.add('overflow-hidden');

                window.requestAnimationFrame(() => {
                    nameInput.focus();
                });
            };

            // Close modal
            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.setAttribute('aria-hidden', 'true');

                document.body.classList.remove('overflow-hidden');

                openButton.focus();
            };

            // Add property row
            addPropertyButton?.addEventListener('click', () => {
                const row = createTextRow(
                    propertiesContainer,
                    'properties[]',
                    'خاصیت محصول'
                );

                row.querySelector('input')?.focus();
            });

            // Add size row
            addSizeButton?.addEventListener('click', () => {
                const row = createSizeRow(sizesContainer);

                row.querySelector('input')?.focus();
            });

            // Add EP row
            addEpButton?.addEventListener('click', () => {
                const row = createTextRow(
                    epContainer,
                    'eps[]',
                    'مقدار EP'
                );

                row.querySelector('input')?.focus();
            });

            // Add goods description row
            addGoodsDescriptionButton?.addEventListener('click', () => {
                const row = createTextRow(
                    goodsDescriptionsContainer,
                    'goods_descriptions[]',
                    'شرح کالا'
                );

                row.querySelector('input')?.focus();
            });

            // Remove dynamic rows
            form.addEventListener('click', (event) => {
                const removeButton = event.target.closest('.remove-product-row');

                if (!removeButton || !form.contains(removeButton)) {
                    return;
                }

                const row = removeButton.parentElement;

                if (row) {
                    row.remove();
                }
            });

            // Open create modal
            openButton.addEventListener('click', () => {
                resetToCreateMode();
                openModal();
            });

            // Edit product modal
            document.querySelectorAll('.edit-product-button').forEach((button) => {
                button.addEventListener('click', () => {
                    const productId = button.dataset.id;

                    if (!productId) {
                        console.error('Product ID is missing from the edit button.');
                        return;
                    }

                    const product = productsData[String(productId)];

                    if (!product) {
                        console.error('Product data was not found:', productId);
                        return;
                    }

                    clearDynamicRows();

                    form.action = updateUrlTemplate.replace(
                        '__PRODUCT_ID__',
                        encodeURIComponent(productId)
                    );

                    methodInput.value = 'PUT';

                    // Load basic information
                    nameInput.value = product.name ?? '';
                    descriptionInput.value = product.description ?? '';

                    // Load properties
                    loadTextRows(
                        propertiesContainer,
                        'properties[]',
                        'خاصیت محصول',
                        product.properties ?? []
                    );

                    // Load sizes
                    if (Array.isArray(product.sizes)) {
                        product.sizes.forEach((size) => {
                            createSizeRow(
                                sizesContainer,
                                size.thickness ?? '',
                                size.width ?? ''
                            );
                        });
                    }

                    // Load EP values
                    loadTextRows(
                        epContainer,
                        'eps[]',
                        'مقدار EP',
                        product.eps ?? []
                    );

                    // Load goods descriptions
                    loadTextRows(
                        goodsDescriptionsContainer,
                        'goods_descriptions[]',
                        'شرح کالا',
                        product.goods_descriptions ?? []
                    );

                    // Load featured status
                    if (featuredInput) {
                        featuredInput.checked = Boolean(product.is_featured);
                    }

                    title.textContent = 'ویرایش محصول';
                    subtitle.textContent = 'اطلاعات محصول را ویرایش کنید.';

                    if (imageInput) {
                        imageInput.value = '';
                    }

                    if (imageHint) {
                        imageHint.classList.remove('hidden');
                    }

                    form.querySelectorAll('button[type="submit"]').forEach((submitButton) => {
                        submitButton.classList.remove('hidden');
                    });

                    openModal();
                });
            });

            // Close modal buttons
            closeButton.addEventListener('click', closeModal);
            cancelButton.addEventListener('click', closeModal);

            // Close modal when clicking outside
            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    closeModal();
                }
            });

            // Close modal with Escape key
            document.addEventListener('keydown', (event) => {
                if (
                    event.key === 'Escape' &&
                    !modal.classList.contains('hidden')
                ) {
                    closeModal();
                }
            });

            // Reopen modal after validation errors
            const shouldReopenModal = @json(
                $errors->any() && old('_product_form')
            );

            if (shouldReopenModal) {
                openModal();
            }
        })();
    </script>

    <!-- Blog-post-modal -->
    <script>
        (() => {
            const modal = document.getElementById('blog-post-modal');
            const openButton = document.getElementById('add-blog-post-button');
            const closeButton = document.getElementById('close-blog-post-modal');
            const cancelButton = document.getElementById('cancel-blog-post-modal');
            const form = document.getElementById('blog-post-form');
            const methodInput = document.getElementById('blog-post-method');
            const titleInput = document.getElementById('blog-post-title');
            const summaryInput = document.getElementById('blog-post-summary');
            const bodyInput = document.getElementById('blog-post-body');
            const imageInput = document.getElementById('blog-post-image');
            const modalTitle = document.getElementById('blog-post-modal-title');
            const modalSubtitle = document.getElementById('blog-post-modal-subtitle');
            const imageHint = document.getElementById('blog-post-image-hint');

            if (
                !modal ||
                !openButton ||
                !closeButton ||
                !cancelButton ||
                !form ||
                !methodInput ||
                !titleInput ||
                !summaryInput ||
                !bodyInput ||
                !imageInput ||
                !modalTitle
            ) {
                return;
            }

            const storeUrl = @json(route('admin.blog-posts.store'));

            const updateUrlTemplate = @json(
                route('admin.blog-posts.update', ['blogPost' => '__BLOG_POST_ID__'])
            );

            const openModal = () => {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');

                window.requestAnimationFrame(() => titleInput.focus());
            };

            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');
                openButton.focus();
            };

            const resetToCreateMode = () => {
                form.action = storeUrl;
                methodInput.value = 'POST';

                titleInput.value = '';
                summaryInput.value = '';
                bodyInput.value = '';
                imageInput.value = '';

                modalTitle.textContent = 'افزودن مقاله جدید';
                modalSubtitle.textContent = 'اطلاعات مقاله را وارد کنید.';

                if (imageHint) {
                    imageHint.classList.add('hidden');
                }
            };

            openButton.addEventListener('click', () => {
                resetToCreateMode();
                openModal();
            });

            document.querySelectorAll('.edit-blog-post-button').forEach((button) => {
                button.addEventListener('click', () => {
                    const postId = button.dataset.id;

                    if (!postId) {
                        return;
                    }

                    form.action = updateUrlTemplate.replace(
                        '__BLOG_POST_ID__',
                        encodeURIComponent(postId)
                    );

                    methodInput.value = 'PUT';

                    titleInput.value = button.dataset.title || '';
                    summaryInput.value = button.dataset.summary || '';
                    bodyInput.value = button.dataset.body || '';
                    imageInput.value = '';

                    modalTitle.textContent = 'ویرایش مقاله';
                    modalSubtitle.textContent = 'اطلاعات مقاله را ویرایش کنید.';

                    if (imageHint) {
                        imageHint.classList.remove('hidden');
                    }

                    openModal();
                });
            });

            closeButton.addEventListener('click', closeModal);
            cancelButton.addEventListener('click', closeModal);

            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (
                    event.key === 'Escape' &&
                    !modal.classList.contains('hidden')
                ) {
                    closeModal();
                }
            });

            const shouldReopenModal = @json(
                $errors->any() && old('_blog_form')
            );

            if (shouldReopenModal) {
                openModal();
            }
        })();
    </script>

    <!-- Delete-product-modal -->
    <script>
        (() => {
            const modal = document.getElementById('delete-product-modal');
            const nameElement = document.getElementById('delete-product-name');
            const deleteForm = document.getElementById('delete-product-form');
            const cancelButton = document.getElementById('cancel-delete-product');

            if (!modal || !nameElement || !deleteForm || !cancelButton) {
                return;
            }

            const deleteUrlTemplate = @json(
                route('admin.products.destroy', ['product' => '__PRODUCT_ID__'])
            );

            let lastFocusedElement = null;

            const openModal = (button) => {
                const productId = button.dataset.id;
                const productName = button.dataset.name || 'این محصول';

                if (!productId) {
                    return;
                }

                lastFocusedElement = button;

                nameElement.textContent = productName;

                deleteForm.action = deleteUrlTemplate.replace(
                    '__PRODUCT_ID__',
                    encodeURIComponent(productId)
                );

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');

                cancelButton.focus();
            };

            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');

                lastFocusedElement?.focus();
            };

            document.querySelectorAll('.delete-product-button').forEach((button) => {
                button.addEventListener('click', () => {
                    openModal(button);
                });
            });

            cancelButton.addEventListener('click', closeModal);

            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (
                    event.key === 'Escape' &&
                    !modal.classList.contains('hidden')
                ) {
                    closeModal();
                }
            });
        })();
    </script>

    <!-- Delete-blog-modal -->
    <script>
        (() => {
            const modal = document.getElementById('delete-blog-post-modal');
            const form = document.getElementById('delete-blog-post-form');
            const postName = document.getElementById('delete-blog-post-name');
            const cancelButton = document.getElementById('cancel-delete-blog-post');

            if (!modal || !form || !postName || !cancelButton) {
                return;
            }

            const deleteUrlTemplate = @json(
                route('admin.blog-posts.destroy', ['blogPost' => '__BLOG_POST_ID__'])
            );

            let activeButton = null;

            const openModal = (button) => {
                const postId = button.dataset.id;

                if (!postId) {
                    return;
                }

                activeButton = button;
                form.action = deleteUrlTemplate.replace(
                    '__BLOG_POST_ID__',
                    encodeURIComponent(postId)
                );

                postName.textContent = button.dataset.title || 'این مقاله';

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');

                cancelButton.focus();
            };

            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');

                if (activeButton) {
                    activeButton.focus();
                    activeButton = null;
                }
            };

            document.querySelectorAll('.delete-blog-post-button').forEach((button) => {
                button.addEventListener('click', () => openModal(button));
            });

            cancelButton.addEventListener('click', closeModal);

            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (
                    event.key === 'Escape' &&
                    !modal.classList.contains('hidden')
                ) {
                    closeModal();
                }
            });
        })();
    </script>
@endpush