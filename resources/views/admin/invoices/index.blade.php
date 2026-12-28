@extends('layouts.admin')

@section('content')
<div class="space-y-6" dir="rtl">

    {{-- Page Header --}}
    <div class="hero-animated-bg relative overflow-hidden rounded-3xl border border-white/10 p-6 shadow-2xl sm:p-8">
        <div class="hero-orb hero-orb-one"></div>
        <div class="hero-orb hero-orb-two"></div>
        <div class="hero-orb hero-orb-three"></div>
        <div class="hero-wave"></div>
        <div class="hero-ring hero-ring-one"></div>
        <div class="hero-ring hero-ring-two"></div>
        <div class="hero-grid"></div>
        <div class="hero-shine"></div>

        <div class="relative z-10 flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="mb-3 inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs text-[#f67608]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#f67608]"></span>
                    مدیریت اسناد مالی
                </span>

                <h1 class="text-2xl text-white kohan-bold sm:text-3xl">
                    فاکتورها و پیش‌فاکتورها
                </h1>

                <p class="mt-3 text-sm leading-7 text-white/60">
                    مدیریت اسناد فروش و پیش‌فاکتورهای مشتریان
                </p>
            </div>

            <a
                href="{{ route('admin.invoices.create') }}"
                class="inline-flex shrink-0 cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#1c7c84] px-5 py-3 text-sm text-white transition duration-300 hover:bg-[#2a9da6] hover:shadow-lg hover:shadow-black/20 kohan-bold"
            >
                <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.8">
                    <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
                </svg>
                ثبت سند جدید
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Search and Filters --}}
    <div class="rounded-2xl border border-[#E8E1DE] bg-white p-4 shadow-sm sm:p-5">
        <form
            method="GET"
            action="{{ route('admin.invoices.index') }}"
            class="grid grid-cols-1 gap-3 md:grid-cols-[minmax(0,1fr)_200px_auto_auto]"
        >

            {{-- Search --}}
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="جست‌وجوی نام مشتری یا شماره سند..."
                class="w-full rounded-xl border border-[#E8E1DE] bg-[#FAF8F7] px-4 py-3 text-sm text-[#020c0f] outline-none transition placeholder:text-[#B0A5A0] focus:border-[#053a41] focus:bg-white"
            >

            {{-- Document Type --}}
            <select
                name="type"
                class="w-full cursor-pointer rounded-xl border border-[#E8E1DE] bg-[#FAF8F7] px-4 py-3 text-sm text-[#5F514D] outline-none transition focus:border-[#053a41]"
            >
                <option value="">همه اسناد</option>
                <option value="invoice" @selected(request('type') === 'invoice')>فاکتور</option>
                <option value="proforma" @selected(request('type') === 'proforma')>پیش‌فاکتور</option>
            </select>

            {{-- Search Button --}}
            <button
                type="submit"
                class="cursor-pointer rounded-xl bg-[#053a41] px-5 py-3 text-sm text-white transition hover:bg-[#044f58] kohan-bold"
            >
                جست‌وجو
            </button>

            {{-- Clear Filters --}}
            <a
                href="{{ route('admin.invoices.index') }}"
                class="flex cursor-pointer items-center justify-center rounded-xl border border-[#E8E1DE] px-5 py-3 text-sm text-[#827875] transition hover:border-[#053a41] hover:bg-[#053a41]/10 hover:text-[#053a41]"
            >
                پاک کردن
            </a>

        </form>
    </div>

    {{-- Invoices Table --}}
    <div class="overflow-hidden rounded-2xl border border-[#E8E1DE] bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[950px] text-right text-sm">

                {{-- Table Header --}}
                <thead class="border-b border-[#EEE8E5] bg-[#FAF8F7] text-[#827875]">
                    <tr>
                        <th class="px-5 py-4 font-medium">ردیف</th>
                        <th class="px-5 py-4 font-medium">شماره سند</th>
                        <th class="px-5 py-4 font-medium">مشتری</th>
                        <th class="px-5 py-4 font-medium">نوع سند</th>
                        <th class="px-5 py-4 font-medium">تاریخ صدور</th>
                        <th class="px-5 py-4 font-medium">وضعیت</th>
                        <th class="px-5 py-4 font-medium">عملیات</th>
                    </tr>
                </thead>

                {{-- Table Body --}}
                <tbody class="divide-y divide-[#F0EBE8] text-[#5F514D]">
                    @forelse ($invoices as $invoice)
                        <tr class="transition hover:bg-[#053a41]/10">

                            {{-- Row Number --}}
                            <td class="px-5 py-4 text-[#A99D98]">
                                {{ $invoices->firstItem() + $loop->index }}
                            </td>

                            {{-- Document Number --}}
                            <td class="px-5 py-4 text-[#020c0f] kohan-bold" dir="ltr">
                                {{ $invoice->document_number }}
                            </td>

                            {{-- Customer --}}
                            <td class="px-5 py-4">
                                {{ $invoice->customer->name }}
                            </td>

                            {{-- Document Type --}}
                            <td class="px-5 py-4">
                                {{ $invoice->type === 'invoice' ? 'فاکتور' : 'پیش‌فاکتور' }}
                                {{ $invoice->is_formal ? 'رسمی' : 'غیر رسمی' }}
                            </td>

                            {{-- Issue Date --}}
                            <td class="px-5 py-4">
                                {{ $invoice->issue_date ? \App\Support\NumberHelper::toPersian(\App\Support\DateHelper::toPersian($invoice->issue_date, 'Y/m/d')) : '—' }}
                            </td>

                            {{-- Status --}}
                            <td class="px-5 py-4">
                                @if ($invoice->status === 'voided')
                                    <span class="inline-flex rounded-lg bg-rose-50 px-3 py-1.5 text-xs text-rose-700">
                                        باطل شده
                                    </span>
                                @elseif ($invoice->isExpired())
                                    <span class="inline-flex rounded-lg bg-amber-50 px-3 py-1.5 text-xs text-amber-700">
                                        منقضی
                                    </span>
                                @else
                                    <span class="inline-flex rounded-lg bg-emerald-50 px-3 py-1.5 text-xs text-emerald-700">
                                        معتبر
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3 whitespace-nowrap">

                                    {{-- View --}}
                                    <a
                                        href="{{ route('admin.invoices.show', $invoice) }}"
                                        class="cursor-pointer text-sm text-[#044f58] transition hover:text-[#053a41] kohan-bold"
                                    >
                                        مشاهده جزئیات
                                    </a>

                                    @if (auth()->user()?->role === 'super_admin')

                                        {{-- Edit --}}
                                        @if ($invoice->status !== 'voided')
                                            <a
                                                href="{{ route('admin.invoices.edit', $invoice) }}"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-[#E8E1DE] px-3 py-2 text-xs text-[#044f58] transition hover:border-[#053a41] hover:bg-[#053a41]/10"
                                            >
                                                <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8">
                                                    <path d="M12 20h9" stroke-linecap="round"/>
                                                    <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                ویرایش
                                            </a>
                                        @endif

                                        {{-- Delete --}}
                                        @if ($invoice->status === 'voided')
                                            <form
                                                action="{{ route('admin.invoices.destroy', $invoice) }}"
                                                method="POST"
                                                onsubmit="return confirm('آیا از حذف این سند باطل‌شده اطمینان دارید؟ این عملیات قابل بازگشت نیست.');"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-rose-200 px-3 py-2 text-xs text-rose-600 transition hover:border-rose-300 hover:bg-rose-50"
                                                >
                                                    <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8">
                                                        <path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                    حذف
                                                </button>
                                            </form>
                                        @endif

                                    @endif

                                </div>
                            </td>

                        </tr>
                    @empty
                        {{-- Empty State --}}
                        <tr>
                            <td colspan="7" class="px-5 py-16 text-center">
                                <div class="text-3xl text-[#C4B9B4]">—</div>

                                <p class="mt-3 text-[#5F514D] kohan-bold">
                                    هنوز سندی ثبت نشده است
                                </p>

                                <p class="mt-2 text-xs text-[#A99D98]">
                                    برای شروع، سند جدید ثبت کنید.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if ($invoices->hasPages())
            <div class="border-t border-[#EEE8E5] px-5 py-4">
                {{ $invoices->links('vendor.pagination.kohan') }}
            </div>
        @endif

    </div>

</div>
@endsection