<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Captcha;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AccountSettingsController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        $commissions = null;
        $totalCommission = 0;
        $paidCommission = 0;
        $unpaidCommission = 0;

        if ($user->role === 'admin') {
            $baseCommissionQuery = $user->invoiceCommissions()
                ->where('recipient_type', 'user');

            $totalCommission = (clone $baseCommissionQuery)->sum('amount');

            $paidCommission = (clone $baseCommissionQuery)
                ->whereNotNull('paid_at')
                ->sum('amount');

            $unpaidCommission = (clone $baseCommissionQuery)
                ->whereNull('paid_at')
                ->sum('amount');

            $filters = $request->validate([
                'commission_search' => ['nullable', 'string', 'max:100'],
                'commission_date_from' => ['nullable', 'date'],
                'commission_date_to' => [
                    'nullable',
                    'date',
                    'after_or_equal:commission_date_from',
                ],
                'commission_status' => [
                    'nullable',
                    Rule::in(['paid', 'unpaid']),
                ],
            ]);

            $commissionQuery = (clone $baseCommissionQuery)
                ->with(['invoice', 'paidBy']);

            if (!empty($filters['commission_search'])) {
                $search = trim($filters['commission_search']);

                $commissionQuery->whereHas('invoice', function ($query) use ($search) {
                    $query->where('document_number', 'like', '%' . $search . '%');
                });
            }

            if (
                !empty($filters['commission_date_from']) ||
                !empty($filters['commission_date_to'])
            ) {
                $commissionQuery->whereHas('invoice', function ($query) use ($filters) {
                    if (!empty($filters['commission_date_from'])) {
                        $query->whereDate(
                            'created_at',
                            '>=',
                            $filters['commission_date_from']
                        );
                    }

                    if (!empty($filters['commission_date_to'])) {
                        $query->whereDate(
                            'created_at',
                            '<=',
                            $filters['commission_date_to']
                        );
                    }
                });
            }

            if (($filters['commission_status'] ?? '') === 'paid') {
                $commissionQuery->whereNotNull('paid_at');
            } elseif (($filters['commission_status'] ?? '') === 'unpaid') {
                $commissionQuery->whereNull('paid_at');
            }

            $commissions = $commissionQuery
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }

        return view('admin.settings', compact(
            'user',
            'commissions',
            'totalCommission',
            'paidCommission',
            'unpaidCommission'
        ));
    }

    public function updatePassword(Request $request)
    {
        if (!Captcha::validate('password', $request->input('captcha'))) {
            throw ValidationException::withMessages([
                'captcha' => 'کد امنیتی واردشده صحیح نیست یا اعتبار آن به پایان رسیده است.',
            ]);
        }

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'وارد کردن رمز عبور فعلی الزامی است.',
            'current_password.current_password' => 'رمز عبور فعلی صحیح نیست.',
            'password.required' => 'وارد کردن رمز عبور جدید الزامی است.',
            'password.min' => 'رمز عبور جدید باید حداقل ۸ کاراکتر باشد.',
            'password.confirmed' => 'تکرار رمز عبور با رمز جدید مطابقت ندارد.',
        ]);

        $user = $request->user();

        $user->password = $request->password;
        $user->save();

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'رمز عبور شما با موفقیت تغییر کرد.');
    }
}