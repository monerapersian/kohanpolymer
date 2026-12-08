@extends('layouts.admin')

@section('content')

@php
    $roleLabels = [
        'super_admin' => 'مدیر کل',
        'admin' => 'مدیر',
    ];

    $joinedAt = $user->created_at
        ? \App\Support\NumberHelper::toPersian(
            \App\Support\DateHelper::toPersian($user->created_at, 'Y/m/d')
        )
        : 'ثبت نشده';
@endphp

<div class="space-y-6" dir="rtl">

    {{-- Page Header --}}
    <div>
        <h1 class="kohan-bold text-xl text-[#362727]">تنظیمات حساب کاربری</h1>
        <p class="mt-2 text-sm text-[#8B827E]">
            مشاهده مشخصات حساب، گزارش پورسانت‌ها و تغییر رمز عبور
        </p>
    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Account Information --}}
    <div class="rounded-2xl border border-[#E8E1DE] bg-white p-5 shadow-sm sm:p-6">

        <div class="mb-6">
            <h2 class="kohan-bold text-base text-[#362727]">مشخصات حساب</h2>
            <p class="mt-1 text-xs text-[#8B827E]">
                اطلاعات حساب کاربری شما
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div>
                <label class="mb-2 block text-xs text-[#8B827E]">نام مدیر</label>
                <div class="rounded-xl border border-[#E8E1DE] bg-[#FAF8F7] px-4 py-3 text-sm text-[#362727]">
                    {{ $user->name }}
                </div>
            </div>

            <div>
                <label class="mb-2 block text-xs text-[#8B827E]">ایمیل</label>
                <div class="rounded-xl border border-[#E8E1DE] bg-[#FAF8F7] px-4 py-3 text-sm text-[#362727]">
                    {{ $user->email }}
                </div>
            </div>

            <div>
                <label class="mb-2 block text-xs text-[#8B827E]">نقش کاربری</label>
                <div class="rounded-xl border border-[#E8E1DE] bg-[#FAF8F7] px-4 py-3 text-sm text-[#362727]">
                    {{ $roleLabels[$user->role] ?? 'مدیر' }}
                </div>
            </div>

            <div>
                <label class="mb-2 block text-xs text-[#8B827E]">تاریخ عضویت</label>
                <div class="rounded-xl border border-[#E8E1DE] bg-[#FAF8F7] px-4 py-3 text-sm text-[#362727]">
                    {{ $joinedAt }}
                </div>
            </div>

        </div>
    </div>

    {{-- Manager Commissions --}}
    @if($user->role === 'admin')

        <section class="overflow-hidden rounded-2xl border border-[#E8E1DE] bg-white shadow-sm">

            <div class="border-b border-[#EEE8E5] px-5 py-5 sm:px-6">
                <div>
                    <h2 class="kohan-bold text-base text-[#362727]">
                        گزارش پورسانت‌های من
                    </h2>
                    <p class="mt-1 text-xs text-[#9A8E89]">
                        مشاهده پورسانت‌های ثبت‌شده، دریافتی‌ها و مبالغ پرداخت‌نشده
                    </p>
                </div>
            </div>

            {{-- Commission Statistics --}}
            <div class="grid grid-cols-1 gap-3 p-5 sm:grid-cols-3 sm:px-6">

                <div class="rounded-xl border border-[#E8E1DE] bg-[#FAF8F7] p-4">
                    <p class="text-xs text-[#827875]">مجموع کل پورسانت‌ها</p>
                    <p class="mt-2 text-lg text-[#362727] kohan-bold">
                        {{ \App\Support\NumberHelper::toPersian(number_format((float) $totalCommission)) }}
                    </p>
                    <p class="mt-1 text-xs text-[#9A8E89]">تومان</p>
                </div>

                <div class="rounded-xl border border-emerald-100 bg-emerald-50/60 p-4">
                    <p class="text-xs text-emerald-700">مجموع دریافتی</p>
                    <p class="mt-2 text-lg text-emerald-800 kohan-bold">
                        {{ \App\Support\NumberHelper::toPersian(number_format((float) $paidCommission)) }}
                    </p>
                    <p class="mt-1 text-xs text-emerald-600">تومان</p>
                </div>

                <div class="rounded-xl border border-amber-100 bg-amber-50/60 p-4">
                    <p class="text-xs text-amber-700">مجموع پرداخت‌نشده</p>
                    <p class="mt-2 text-lg text-amber-800 kohan-bold">
                        {{ \App\Support\NumberHelper::toPersian(number_format((float) $unpaidCommission)) }}
                    </p>
                    <p class="mt-1 text-xs text-amber-600">تومان</p>
                </div>

            </div>

            {{-- Commission Filters --}}
            <div class="border-t border-[#EEE8E5] bg-[#FCFAF9] p-5 sm:px-6">

                <form
                    method="GET"
                    action="{{ route('admin.settings.edit') }}"
                    class="space-y-4"
                >

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                        {{-- Search --}}
                        <div>
                            <label for="commission-search" class="mb-2 block text-sm text-[#5F514D] kohan-bold">
                                جست‌وجو
                            </label>

                            <div class="relative">
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    class="absolute right-3 top-1/2 h-5 w-5 -translate-y-1/2 text-[#9A8E89]"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                >
                                    <circle cx="11" cy="11" r="7"/>
                                    <path d="m16 16 4 4" stroke-linecap="round"/>
                                </svg>

                                <input
                                    type="text"
                                    name="commission_search"
                                    id="commission-search"
                                    value="{{ request('commission_search') }}"
                                    placeholder="جست‌وجو بر اساس شماره سند..."
                                    class="w-full rounded-xl border border-[#E8E1DE] bg-white py-3 pr-10 pl-4 text-sm text-[#362727] outline-none transition placeholder:text-[#B5AAA6] focus:border-[#8d6666] focus:ring-2 focus:ring-[#baadad]/30"
                                >
                            </div>

                            @error('commission_search')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Settlement Status --}}
                        <div>
                            <label for="commission-status" class="mb-2 block text-sm text-[#5F514D] kohan-bold">
                                وضعیت تسویه
                            </label>

                            <select
                                name="commission_status"
                                id="commission-status"
                                class="w-full cursor-pointer rounded-xl border border-[#E8E1DE] bg-white px-4 py-3 text-sm text-[#362727] outline-none transition focus:border-[#8d6666] focus:ring-2 focus:ring-[#baadad]/30"
                            >
                                <option value="">همه وضعیت‌ها</option>
                                <option value="paid" @selected(request('commission_status') === 'paid')>
                                    تسویه‌شده
                                </option>
                                <option value="unpaid" @selected(request('commission_status') === 'unpaid')>
                                    پرداخت‌نشده
                                </option>
                            </select>

                            @error('commission_status')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Date From --}}
                        <div>
                            <label for="commission-date-from" class="mb-2 block text-sm text-[#5F514D] kohan-bold">
                                از تاریخ سند
                            </label>

                            <x-admin.jalali-date-picker
                                name="commission_date_from"
                                id="commission-date-from"
                                :value="request('commission_date_from')"
                                class="w-full rounded-xl border border-[#E8E1DE] bg-white px-4 py-3 text-sm text-[#362727] outline-none transition focus:border-[#8d6666] focus:ring-2 focus:ring-[#baadad]/30"
                            />

                            @error('commission_date_from')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Date To --}}
                        <div>
                            <label for="commission-date-to" class="mb-2 block text-sm text-[#5F514D] kohan-bold">
                                تا تاریخ سند
                            </label>

                            <x-admin.jalali-date-picker
                                name="commission_date_to"
                                id="commission-date-to"
                                :value="request('commission_date_to')"
                                class="w-full rounded-xl border border-[#E8E1DE] bg-white px-4 py-3 text-sm text-[#362727] outline-none transition focus:border-[#8d6666] focus:ring-2 focus:ring-[#baadad]/30"
                            />

                            @error('commission_date_to')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">

                        <a
                            href="{{ route('admin.settings.edit') }}"
                            class="inline-flex cursor-pointer items-center justify-center rounded-xl border border-[#E8E1DE] bg-white px-5 py-3 text-sm text-[#674040] transition hover:bg-[#F3E9E9]"
                        >
                            پاک کردن فیلترها
                        </a>

                        <button
                            type="submit"
                            class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#674040] px-6 py-3 text-sm text-white transition hover:bg-[#8d6666] kohan-bold"
                        >
                            <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m16 16 4 4" stroke-linecap="round"/>
                            </svg>
                            اعمال فیلتر
                        </button>

                    </div>

                </form>

            </div>

            {{-- Commission List --}}
            @if($commissions && $commissions->isNotEmpty())

                <div class="overflow-x-auto border-t border-[#EEE8E5]">

                    <table class="w-full min-w-[850px] text-right">

                        <thead class="bg-[#FAF8F7]">
                            <tr class="text-xs text-[#827875]">
                                <th class="px-5 py-4 font-medium sm:px-6">سند مربوطه</th>
                                <th class="px-5 py-4 font-medium">تاریخ سند</th>
                                <th class="px-5 py-4 font-medium">مبلغ پورسانت</th>
                                <th class="px-5 py-4 font-medium">وضعیت تسویه</th>
                                <th class="px-5 py-4 font-medium">تاریخ تسویه</th>
                                <th class="px-5 py-4 font-medium">ثبت‌کننده تسویه</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#F0EBE8]">

                            @foreach($commissions as $commission)

                                @php
                                    $commissionInvoice = $commission->invoice;
                                    $commissionPaidAt = $commission->paid_at;

                                    $documentType = $commissionInvoice
                                        ? (($commissionInvoice->type ?? 'invoice') === 'invoice' ? 'فاکتور' : 'پیش‌فاکتور')
                                        : 'سند حذف‌شده';

                                    $documentFormality = $commissionInvoice
                                        ? (($commissionInvoice->is_formal ?? false) ? 'رسمی' : 'غیررسمی')
                                        : '';
                                @endphp

                                <tr class="text-sm transition hover:bg-[#FCFAF9]">

                                    {{-- Document --}}
                                    <td class="px-5 py-4 sm:px-6">
                                        @if($commissionInvoice)
                                            <div class="text-[#362727] kohan-bold">
                                                {{ $documentType }} {{ $documentFormality }}
                                            </div>

                                            <div class="mt-1 text-xs text-[#9A8E89]">
                                                شماره سند:
                                                {{ \App\Support\NumberHelper::toPersian($commissionInvoice->document_number ?? '—') }}
                                            </div>
                                        @else
                                            <span class="text-xs text-[#9A8E89]">
                                                سند مربوطه در دسترس نیست
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Document Date --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-[#5F514D]">
                                        {{ $commissionInvoice?->created_at
                                            ? \App\Support\NumberHelper::toPersian(
                                                \App\Support\DateHelper::toPersian($commissionInvoice->created_at, 'Y/m/d')
                                            )
                                            : '—'
                                        }}
                                    </td>

                                    {{-- Amount --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-[#362727] kohan-bold">
                                        {{ \App\Support\NumberHelper::toPersian(number_format((float) $commission->amount)) }}
                                    </td>

                                    {{-- Settlement Status --}}
                                    <td class="px-5 py-4">
                                        @if($commissionPaidAt)
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs text-emerald-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                تسویه‌شده
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs text-amber-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                پرداخت‌نشده
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Settlement Date --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-xs text-[#827875]">
                                        @if($commissionPaidAt)
                                            {{ \App\Support\NumberHelper::toPersian(
                                                \App\Support\DateHelper::toPersian($commissionPaidAt, 'Y/m/d')
                                            ) }}
                                        @else
                                            —
                                        @endif
                                    </td>

                                    {{-- Paid By --}}
                                    <td class="px-5 py-4 text-xs text-[#827875]">
                                        {{ $commission->paidBy?->name ?? '—' }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- Commission Pagination --}}
                @if($commissions->hasPages())
                    <div class="border-t border-[#EEE8E5] bg-[#FAF8F7] px-5 py-4 sm:px-6">

                        <div class="mb-4 flex flex-wrap items-center justify-between gap-2 text-xs text-[#827875]">

                            <span>
                                نمایش
                                {{ \App\Support\NumberHelper::toPersian(number_format($commissions->firstItem())) }}
                                تا
                                {{ \App\Support\NumberHelper::toPersian(number_format($commissions->lastItem())) }}
                                از
                                {{ \App\Support\NumberHelper::toPersian(number_format($commissions->total())) }}
                                پورسانت
                            </span>

                            <span>
                                صفحه
                                {{ \App\Support\NumberHelper::toPersian(number_format($commissions->currentPage())) }}
                                از
                                {{ \App\Support\NumberHelper::toPersian(number_format($commissions->lastPage())) }}
                            </span>

                        </div>

                        <div class="overflow-x-auto">
                            {{ $commissions->onEachSide(1)->links('vendor.pagination.kohan') }}
                        </div>

                    </div>
                @endif

            @else

                <div class="border-t border-[#EEE8E5] px-5 py-8 text-center sm:px-6">

                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#F3E9E9] text-[#8d6666]">
                        <svg viewBox="0 0 24 24" fill="none" class="h-6 w-6" stroke="currentColor" stroke-width="1.6">
                            <path d="M8 7h8M8 11h8M8 15h5" stroke-linecap="round"/>
                            <path d="M6 3h9l4 4v14H6V3Z" stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <p class="mt-4 text-sm text-[#362727] kohan-bold">
                        @if(
                            request()->filled('commission_search') ||
                            request()->filled('commission_date_from') ||
                            request()->filled('commission_date_to') ||
                            request()->filled('commission_status')
                        )
                            پورسانتی با فیلترهای انتخاب‌شده پیدا نشد
                        @else
                            هنوز پورسانتی برای شما ثبت نشده است
                        @endif
                    </p>

                    <p class="mt-2 text-xs text-[#9A8E89]">
                        @if(
                            request()->filled('commission_search') ||
                            request()->filled('commission_date_from') ||
                            request()->filled('commission_date_to') ||
                            request()->filled('commission_status')
                        )
                            فیلترها را تغییر دهید یا پاک کنید تا سایر پورسانت‌ها نمایش داده شوند.
                        @else
                            پس از ثبت پورسانت برای شما، اطلاعات آن در این قسمت نمایش داده می‌شود.
                        @endif
                    </p>

                </div>

            @endif

        </section>

    @endif

    {{-- Change Password --}}
    <div class="rounded-2xl border border-[#E8E1DE] bg-white p-5 shadow-sm sm:p-6">

        <div class="mb-6">
            <h2 class="kohan-bold text-base text-[#362727]">تغییر رمز عبور</h2>
            <p class="mt-1 text-xs text-[#8B827E]">
                برای تغییر رمز عبور، ابتدا رمز فعلی خود را وارد کنید.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.settings.password.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="mb-2 block text-sm text-[#362727]">
                    رمز عبور فعلی
                </label>

                <input
                    type="password"
                    name="current_password"
                    id="current_password"
                    autocomplete="current-password"
                    required
                    class="w-full rounded-xl border border-[#E8E1DE] bg-white px-4 py-3 text-sm text-[#362727] outline-none transition focus:border-[#8d6666] focus:ring-2 focus:ring-[#8d6666]/10"
                >

                @error('current_password')
                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm text-[#362727]">
                    رمز عبور جدید
                </label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    autocomplete="new-password"
                    required
                    class="w-full rounded-xl border border-[#E8E1DE] bg-white px-4 py-3 text-sm text-[#362727] outline-none transition focus:border-[#8d6666] focus:ring-2 focus:ring-[#8d6666]/10"
                >

                @error('password')
                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-2 block text-sm text-[#362727]">
                    تکرار رمز عبور جدید
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    autocomplete="new-password"
                    required
                    class="w-full rounded-xl border border-[#E8E1DE] bg-white px-4 py-3 text-sm text-[#362727] outline-none transition focus:border-[#8d6666] focus:ring-2 focus:ring-[#8d6666]/10"
                >
            </div>

            {{-- Numeric Captcha --}}
            <div class="border-t border-[#EEE8E5] pt-5">
                <x-numeric-captcha
                    purpose="password"
                    label="کد امنیتی تصویر"
                />
            </div>

            <div class="flex justify-start border-t border-[#EEE8E5] pt-5">
                <button
                    type="submit"
                    class="inline-flex min-h-[46px] cursor-pointer items-center justify-center rounded-xl bg-[#674040] px-6 text-sm text-white transition hover:bg-[#362727] active:scale-[0.98] kohan-bold"
                >
                    تغییر رمز عبور
                </button>
            </div>

        </form>
    </div>

</div>

@endsection