<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Captcha;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AccountSettingsController extends Controller
{
    public function edit()
    {
        $user = auth()->user();

        return view('admin.settings', compact('user'));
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