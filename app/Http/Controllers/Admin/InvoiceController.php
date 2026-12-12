<?php

namespace App\Http\Controllers\Admin;

use App\Exports\InvoiceExport;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use App\Services\ActivityLogger;
use App\Services\DocumentNumberService;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class InvoiceController extends Controller
{
    private function authorizeSuperAdmin(): void
    {
        abort_unless(auth()->user()?->role === 'super_admin', 403);
    }

    public function index(Request $request)
    {
        $invoices = Invoice::with('customer')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->input('search'));

                $query->where(function ($query) use ($search) {
                    $query->where('document_number', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($customerQuery) use ($search) {
                            $customerQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when(
                in_array($request->input('type'), ['invoice', 'proforma'], true),
                fn ($query) => $query->where('type', $request->input('type'))
            )
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.invoices.index', compact('invoices'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();

        return view('admin.invoices.create', compact('customers'));
    }

    public function store(Request $request, DocumentNumberService $numberService)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:invoice,proforma'],
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'issue_date' => ['required', 'date'],
            'valid_until' => [
                'nullable',
                'required_if:type,proforma',
                'date',
                'after_or_equal:issue_date',
            ],
            'payment_type' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:10000'],
            'is_formal' => ['nullable', 'in:0'],
            'discount_amount' => [
                'nullable',
                'integer',
                'min:0',
                'max:9999999999999999',
            ],

            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:500'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'items.*.unit' => ['nullable', 'string', 'max:50'],
            'items.*.width' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
            'items.*.thickness' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0', 'max:9999999999999999'],
            'items.*.vat_percent' => ['required', 'numeric', 'between:0,100'],

            'notes' => ['nullable', 'array'],
            'notes.*.description' => ['required', 'string', 'max:5000'],
        ]);

        $discountAmount = (int) ($validated['discount_amount'] ?? 0);
        $grossTotal = $this->calculateGrossTotal($validated['items']);

        if ($discountAmount > $grossTotal) {
            throw ValidationException::withMessages([
                'discount_amount' => 'مبلغ تخفیف نمی‌تواند از مبلغ نهایی سند بیشتر باشد.',
            ]);
        }

        $type = $validated['type'];

        $invoice = DB::transaction(function () use (
            $validated,
            $type,
            $numberService,
            $discountAmount
        ) {
            $invoice = Invoice::create([
                'customer_id' => $validated['customer_id'],
                'document_number' => $numberService->generate($type),
                'type' => $type,
                'issue_date' => $validated['issue_date'],
                'valid_until' => $type === 'proforma'
                    ? $validated['valid_until']
                    : null,
                'payment_type' => $validated['payment_type'] ?? null,
                'description' => $validated['description'] ?? null,
                'discount_amount' => $discountAmount,
                'status' => 'valid',
                'is_formal' => !isset($validated['is_formal']),
                'qr_token' => Str::random(64),
            ]);

            $this->syncItemsAndNotes($invoice, $validated);

            app(ActivityLogger::class)->log(
                action: $type === 'invoice'
                    ? 'invoice_created'
                    : 'proforma_created',
                description: ($type === 'invoice' ? 'فاکتور' : 'پیش‌فاکتور')
                    . ' شماره «' . $invoice->document_number . '» ثبت شد.',
                subject: $invoice,
                properties: [
                    'document_number' => $invoice->document_number,
                    'type' => $invoice->type,
                    'customer_id' => $invoice->customer_id,
                    'is_formal' => (bool) $invoice->is_formal,
                    'status' => $invoice->status,
                    'items_count' => count($validated['items']),
                    'discount_amount' => $invoice->discount_amount,
                ]
            );

            return $invoice;
        }, 5);

        return redirect()
            ->route('admin.invoices.show', $invoice)
            ->with('success', 'سند با موفقیت ثبت شد.');
    }

    public function edit(Invoice $invoice)
    {
        $this->authorizeSuperAdmin();

        if ($invoice->status === 'voided') {
            return redirect()
                ->route('admin.invoices.show', $invoice)
                ->withErrors(['invoice' => 'سند باطل‌شده قابل ویرایش نیست.']);
        }

        if ($invoice->type === 'proforma' && $invoice->convertedTo()->exists()) {
            return redirect()
                ->route('admin.invoices.show', $invoice)
                ->withErrors(['invoice' => 'پیش‌فاکتور تبدیل‌شده قابل ویرایش نیست.']);
        }

        $invoice->load(['items', 'notes']);
        $customers = Customer::orderBy('name')->get();

        return view('admin.invoices.create', compact('invoice', 'customers'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $this->authorizeSuperAdmin();

        $validated = $request->validate([
            'type' => ['required', 'in:' . $invoice->type],
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'issue_date' => ['required', 'date'],
            'valid_until' => [
                'nullable',
                'required_if:type,proforma',
                'date',
                'after_or_equal:issue_date',
            ],
            'payment_type' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:10000'],
            'is_formal' => ['nullable', 'in:0'],
            'discount_amount' => [
                'nullable',
                'integer',
                'min:0',
                'max:9999999999999999',
            ],

            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:500'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'items.*.unit' => ['nullable', 'string', 'max:50'],
            'items.*.width' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
            'items.*.thickness' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0', 'max:9999999999999999'],
            'items.*.vat_percent' => ['required', 'numeric', 'between:0,100'],

            'notes' => ['nullable', 'array'],
            'notes.*.description' => ['required', 'string', 'max:5000'],
        ]);

        $discountAmount = (int) ($validated['discount_amount'] ?? 0);
        $grossTotal = $this->calculateGrossTotal($validated['items']);

        if ($discountAmount > $grossTotal) {
            throw ValidationException::withMessages([
                'discount_amount' => 'مبلغ تخفیف نمی‌تواند از مبلغ نهایی سند بیشتر باشد.',
            ]);
        }

        DB::transaction(function () use ($invoice, $validated, $discountAmount) {
            $lockedInvoice = Invoice::query()
                ->whereKey($invoice->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedInvoice->status === 'voided') {
                throw ValidationException::withMessages([
                    'invoice' => 'سند باطل‌شده قابل ویرایش نیست.',
                ]);
            }

            if (
                $lockedInvoice->type === 'proforma'
                && $lockedInvoice->convertedTo()->exists()
            ) {
                throw ValidationException::withMessages([
                    'invoice' => 'پیش‌فاکتور تبدیل‌شده قابل ویرایش نیست.',
                ]);
            }

            $oldData = [
                'customer_id' => $lockedInvoice->customer_id,
                'issue_date' => $lockedInvoice->issue_date?->format('Y-m-d'),
                'valid_until' => $lockedInvoice->valid_until?->format('Y-m-d'),
                'payment_type' => $lockedInvoice->payment_type,
                'description' => $lockedInvoice->description,
                'discount_amount' => $lockedInvoice->discount_amount,
                'is_formal' => $lockedInvoice->is_formal,
                'items' => $lockedInvoice->items()->get()->toArray(),
                'notes' => $lockedInvoice->notes()->get()->toArray(),
            ];

            $lockedInvoice->update([
                'customer_id' => $validated['customer_id'],
                'issue_date' => $validated['issue_date'],
                'valid_until' => $lockedInvoice->type === 'proforma'
                    ? $validated['valid_until']
                    : null,
                'payment_type' => $validated['payment_type'] ?? null,
                'description' => $validated['description'] ?? null,
                'discount_amount' => $discountAmount,
                'is_formal' => !isset($validated['is_formal']),
            ]);

            $this->syncItemsAndNotes($lockedInvoice, $validated);

            app(ActivityLogger::class)->log(
                action: $lockedInvoice->type === 'invoice'
                    ? 'invoice_updated'
                    : 'proforma_updated',
                description: ($lockedInvoice->type === 'invoice' ? 'فاکتور' : 'پیش‌فاکتور')
                    . ' شماره «' . $lockedInvoice->document_number . '» ویرایش شد.',
                subject: $lockedInvoice,
                properties: [
                    'document_number' => $lockedInvoice->document_number,
                    'old_data' => $oldData,
                    'new_data' => [
                        'customer_id' => $lockedInvoice->customer_id,
                        'issue_date' => $lockedInvoice->issue_date?->format('Y-m-d'),
                        'valid_until' => $lockedInvoice->valid_until?->format('Y-m-d'),
                        'payment_type' => $lockedInvoice->payment_type,
                        'description' => $lockedInvoice->description,
                        'discount_amount' => $lockedInvoice->discount_amount,
                        'is_formal' => $lockedInvoice->is_formal,
                        'items' => $lockedInvoice->items()->get()->toArray(),
                        'notes' => $lockedInvoice->notes()->get()->toArray(),
                    ],
                ]
            );
        }, 5);

        return redirect()
            ->route('admin.invoices.show', $invoice)
            ->with('success', 'سند با موفقیت ویرایش شد.');
    }

    public function destroy(Invoice $invoice)
    {
        $this->authorizeSuperAdmin();

        DB::transaction(function () use ($invoice) {
            $lockedInvoice = Invoice::query()
                ->whereKey($invoice->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedInvoice->status !== 'voided') {
                throw ValidationException::withMessages([
                    'invoice' => 'فقط اسناد باطل‌شده قابل حذف هستند.',
                ]);
            }

            if ($lockedInvoice->payments()->exists()) {
                throw ValidationException::withMessages([
                    'invoice' => 'این سند دارای سابقه پرداخت است و امکان حذف آن وجود ندارد.',
                ]);
            }

            if ($lockedInvoice->commissions()->exists()) {
                throw ValidationException::withMessages([
                    'invoice' => 'این سند دارای سوابق پورسانت است و امکان حذف آن وجود ندارد.',
                ]);
            }

            if ($lockedInvoice->convertedTo()->exists()) {
                throw ValidationException::withMessages([
                    'invoice' => 'این سند به سند دیگری تبدیل شده و قابل حذف نیست.',
                ]);
            }

            $documentType = $lockedInvoice->type === 'invoice'
                ? 'فاکتور'
                : 'پیش‌فاکتور';

            app(ActivityLogger::class)->log(
                action: $lockedInvoice->type === 'invoice'
                    ? 'invoice_deleted'
                    : 'proforma_deleted',
                description: $documentType
                    . ' شماره «' . $lockedInvoice->document_number
                    . '» حذف شد.',
                subject: $lockedInvoice,
                properties: [
                    'invoice_id' => $lockedInvoice->id,
                    'document_number' => $lockedInvoice->document_number,
                    'type' => $lockedInvoice->type,
                    'customer_id' => $lockedInvoice->customer_id,
                    'status' => $lockedInvoice->status,
                ]
            );

            $lockedInvoice->delete();
        }, 5);

        return redirect()
            ->route('admin.invoices.index')
            ->with('success', 'سند با موفقیت حذف شد.');
    }

    private function calculateGrossTotal(array $items): float
    {
        $grossTotal = 0;

        foreach ($items as $item) {
            $quantity = (float) $item['quantity'];
            $unitPrice = (float) $item['unit_price'];
            $vatPercent = (float) $item['vat_percent'];

            $totalAmount = round($quantity * $unitPrice, 2);
            $vatAmount = round($totalAmount * $vatPercent / 100, 2);

            $grossTotal += $totalAmount + $vatAmount;
        }

        return $grossTotal;
    }

    private function syncItemsAndNotes(Invoice $invoice, array $validated): void
    {
        $invoice->items()->delete();

        foreach ($validated['items'] as $index => $item) {
            $quantity = (float) $item['quantity'];
            $unitPrice = (float) $item['unit_price'];
            $vatPercent = (float) $item['vat_percent'];

            $totalAmount = round($quantity * $unitPrice, 2);
            $vatAmount = round($totalAmount * $vatPercent / 100, 2);

            $invoice->items()->create([
                'description' => $item['description'],
                'quantity' => $quantity,
                'unit' => $item['unit'] ?? null,
                'width' => $item['width'] ?? null,
                'thickness' => $item['thickness'] ?? null,
                'unit_price' => $unitPrice,
                'total_amount' => $totalAmount,
                'vat_percent' => $vatPercent,
                'vat_amount' => $vatAmount,
                'grand_total' => round($totalAmount + $vatAmount, 2),
                'sort_order' => $index,
            ]);
        }

        $invoice->notes()->delete();

        foreach ($validated['notes'] ?? [] as $index => $note) {
            $invoice->notes()->create([
                'description' => $note['description'],
                'sort_order' => $index,
            ]);
        }
    }

    public function show(Invoice $invoice)
    {
        if (!$invoice->qr_token) {
            $invoice->update([
                'qr_token' => Str::random(64),
            ]);

            $invoice->refresh();
        }

        $invoice->load([
            'customer',
            'items',
            'notes',
            'convertedFrom',
            'convertedTo',
            'payments.createdBy',
        ]);

        $verificationUrl = route('invoices.verify', $invoice->qr_token);

        $qrCode = new QrCode(
            data: $verificationUrl,
            size: 220,
            margin: 10,
        );

        $writer = new PngWriter();
        $result = $writer->write($qrCode);
        $qrCodeDataUri = $result->getDataUri();

        return view('admin.invoices.show', compact(
            'invoice',
            'verificationUrl',
            'qrCodeDataUri'
        ));
    }

    public function verify(string $token)
    {
        $invoice = Invoice::with([
            'customer',
            'items',
            'notes',
        ])
            ->where('qr_token', $token)
            ->firstOrFail();

        $verificationUrl = route('invoices.verify', $invoice->qr_token);

        $qrCode = new QrCode(
            data: $verificationUrl,
            size: 220,
            margin: 10,
        );

        $writer = new PngWriter();
        $result = $writer->write($qrCode);
        $qrCodeDataUri = $result->getDataUri();

        $siteContent = \App\Models\SiteContent::first();

        $content = $siteContent;

        return view('invoices.verify', compact(
            'invoice',
            'verificationUrl',
            'qrCodeDataUri',
            'siteContent',
            'content'
        ));
    }

    public function export(Invoice $invoice)
    {
        $invoice->load([
            'customer',
            'items',
            'notes',
        ]);

        return Excel::download(
            new InvoiceExport($invoice),
            $invoice->document_number . '.xlsx'
        );
    }

    public function void(Invoice $invoice)
    {
        DB::transaction(function () use ($invoice) {
            $lockedInvoice = Invoice::whereKey($invoice->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedInvoice->status === 'voided') {
                throw ValidationException::withMessages([
                    'invoice' => 'این سند قبلاً باطل شده است.',
                ]);
            }

            $lockedInvoice->update([
                'status' => 'voided',
            ]);

            $documentType = $lockedInvoice->type === 'invoice'
                ? 'فاکتور'
                : 'پیش‌فاکتور';

            app(ActivityLogger::class)->log(
                action: $lockedInvoice->type === 'invoice'
                    ? 'invoice_voided'
                    : 'proforma_voided',
                description: $documentType
                    . ' شماره «' . $lockedInvoice->document_number
                    . '» باطل شد.',
                subject: $lockedInvoice,
                properties: [
                    'document_number' => $lockedInvoice->document_number,
                    'type' => $lockedInvoice->type,
                    'previous_status' => 'valid',
                    'new_status' => 'voided',
                    'customer_id' => $lockedInvoice->customer_id,
                ]
            );
        }, 5);

        return redirect()
            ->route('admin.invoices.show', $invoice)
            ->with('success', 'سند با موفقیت باطل شد.');
    }

    public function convert(Invoice $invoice, DocumentNumberService $numberService)
    {
        $newInvoice = DB::transaction(function () use ($invoice, $numberService) {
            $source = Invoice::with(['items', 'notes'])
                ->whereKey($invoice->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($source->type !== 'proforma') {
                throw ValidationException::withMessages([
                    'invoice' => 'فقط پیش‌فاکتور قابل تبدیل به فاکتور است.',
                ]);
            }

            if ($source->status === 'voided') {
                throw ValidationException::withMessages([
                    'invoice' => 'پیش‌فاکتور باطل‌شده قابل تبدیل نیست.',
                ]);
            }

            if ($source->isExpired()) {
                throw ValidationException::withMessages([
                    'invoice' => 'پیش‌فاکتور منقضی‌شده قابل تبدیل نیست.',
                ]);
            }

            if ($source->convertedTo()->exists()) {
                throw ValidationException::withMessages([
                    'invoice' => 'این پیش‌فاکتور قبلاً به فاکتور تبدیل شده است.',
                ]);
            }

            $newInvoice = Invoice::create([
                'customer_id' => $source->customer_id,
                'converted_from_id' => $source->id,
                'document_number' => $numberService->generate('invoice'),
                'type' => 'invoice',
                'issue_date' => now()->toDateString(),
                'valid_until' => null,
                'payment_type' => $source->payment_type,
                'status' => 'valid',
                'is_formal' => $source->is_formal,
                'qr_token' => Str::random(64),
                'description' => $source->description,
                'discount_amount' => $source->discount_amount,
            ]);

            foreach ($source->items as $item) {
                $newInvoice->items()->create([
                    'description' => $item->description,
                    'quantity' => $item->quantity,
                    'unit' => $item->unit,
                    'width' => $item->width,
                    'thickness' => $item->thickness,
                    'unit_price' => $item->unit_price,
                    'total_amount' => $item->total_amount,
                    'vat_percent' => $item->vat_percent,
                    'vat_amount' => $item->vat_amount,
                    'grand_total' => $item->grand_total,
                    'sort_order' => $item->sort_order,
                ]);
            }

            foreach ($source->notes as $note) {
                $newInvoice->notes()->create([
                    'description' => $note->description,
                    'sort_order' => $note->sort_order,
                ]);
            }

            app(ActivityLogger::class)->log(
                action: 'proforma_converted',
                description: 'پیش‌فاکتور شماره «'
                    . $source->document_number
                    . '» به فاکتور شماره «'
                    . $newInvoice->document_number
                    . '» تبدیل شد.',
                subject: $newInvoice,
                properties: [
                    'source_proforma_id' => $source->id,
                    'source_document_number' => $source->document_number,
                    'new_invoice_id' => $newInvoice->id,
                    'new_document_number' => $newInvoice->document_number,
                    'customer_id' => $source->customer_id,
                    'is_formal' => (bool) $newInvoice->is_formal,
                    'discount_amount' => $newInvoice->discount_amount,
                ]
            );

            return $newInvoice;
        }, 5);

        return redirect()
            ->route('admin.invoices.show', $newInvoice)
            ->with('success', 'پیش‌فاکتور با موفقیت به فاکتور تبدیل شد.');
    }
}