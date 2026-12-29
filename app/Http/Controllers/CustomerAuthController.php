<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\WebsiteOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerAuthController extends Controller
{
    /**
     * Normalize Bangladeshi phone numbers to a clean digits string (e.g. 017XXXXXXXX).
     */
    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($digits, '880') && strlen($digits) === 13) {
            $digits = '0' . substr($digits, 3);
        } elseif (strlen($digits) === 10 && str_starts_with($digits, '1')) {
            $digits = '0' . $digits;
        }
        return $digits;
    }

    /**
     * Find a non-walk-in customer by phone number (normalized match) or email.
     */
    private function findCustomerByIdentifier(string $identifier): ?Customer
    {
        $trimmed = trim($identifier);
        if ($trimmed === '') {
            return null;
        }

        $query = Customer::query()
            ->where(function ($q) {
                $q->whereNull('name')
                    ->orWhereRaw('LOWER(TRIM(name)) NOT IN (?, ?, ?)', ['walk-in customer', 'walk-in-customer', 'walking customer']);
            })
            ->where('phone', '!=', '01700000000');

        if (filter_var($trimmed, FILTER_VALIDATE_EMAIL)) {
            return (clone $query)
                ->whereRaw('LOWER(TRIM(email)) = ?', [strtolower($trimmed)])
                ->orderByRaw('CASE WHEN password IS NOT NULL THEN 0 ELSE 1 END')
                ->orderByDesc('id')
                ->first();
        }

        $digits = $this->normalizePhone($trimmed);
        if (strlen($digits) < 10) {
            return null;
        }

        $suffix = substr($digits, -10);

        return (clone $query)
            ->where(function ($q) use ($trimmed, $digits, $suffix) {
                $q->where('phone', $trimmed)
                    ->orWhere('phone', $digits)
                    ->orWhere('phone', 'like', '%' . $suffix);
            })
            ->orderByRaw('CASE WHEN password IS NOT NULL THEN 0 ELSE 1 END')
            ->orderByDesc('id')
            ->first();
    }

    public function showLogin()
    {
        return view('frontend.customer.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'login' => ['required', 'string', 'max:191'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'মোবাইল নাম্বার অথবা ইমেইল দিন।',
            'password.required' => 'পাসওয়ার্ড দিন।',
        ]);

        $customer = $this->findCustomerByIdentifier($validated['login']);

        if (!$customer || Customer::isWalkIn($customer)) {
            return back()
                ->withInput($request->only('login', 'remember'))
                ->withErrors(['login' => 'এই মোবাইল নাম্বার বা ইমেইল দিয়ে কোনো কাস্টমার একাউন্ট পাওয়া যায়নি।']);
        }

        if (empty($customer->password)) {
            return back()
                ->withInput($request->only('login', 'remember'))
                ->withErrors(['login' => 'আপনার নাম্বারে গেস্ট অর্ডার আছে, কিন্তু এখনো পাসওয়ার্ড সেট করা হয়নি। দয়া করে "একাউন্ট তৈরি করুন" থেকে পাসওয়ার্ড সেট করে নিন।']);
        }

        if ((string) $customer->status === '0') {
            return back()
                ->withInput($request->only('login', 'remember'))
                ->withErrors(['login' => 'আপনার একাউন্টটি সাময়িকভাবে নিষ্ক্রিয় করা আছে। অনুগ্রহ করে সাপোর্টে যোগাযোগ করুন।']);
        }

        if (!Hash::check($validated['password'], $customer->password)) {
            return back()
                ->withInput($request->only('login', 'remember'))
                ->withErrors(['password' => 'পাসওয়ার্ডটি সঠিক নয়।']);
        }

        Auth::guard('customer')->login($customer, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('customer.account'))
            ->with('success', 'সফলভাবে লগইন হয়েছে! স্বাগতম, ' . ($customer->name ?: 'Customer') . '।');
    }

    public function showRegister()
    {
        return view('frontend.customer.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:191'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'আপনার সম্পূর্ণ নাম লিখুন।',
            'phone.required' => 'মোবাইল নাম্বার লিখুন।',
            'email.email' => 'সঠিক ইমেইল এড্রেস লিখুন।',
            'password.required' => 'পাসওয়ার্ড দিন।',
            'password.min' => 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।',
            'password.confirmed' => 'পাসওয়ার্ড দুটি মিলছে না।',
        ]);

        $normalizedPhone = $this->normalizePhone($validated['phone']);
        if (!preg_match('/^01[3-9]\d{8}$/', $normalizedPhone)) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['phone' => 'সঠিক ১১ ডিজিটের মোবাইল নাম্বার দিন (যেমন: 017XXXXXXXX)।']);
        }

        if ($normalizedPhone === '01700000000') {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['phone' => 'এই মোবাইল নাম্বারটি রেজিস্ট্রেশনের জন্য ব্যবহার করা যাবে না।']);
        }

        $existingByPhone = $this->findCustomerByIdentifier($normalizedPhone);
        if ($existingByPhone && !empty($existingByPhone->password)) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['phone' => 'এই মোবাইল নাম্বারে আগেই একটি একাউন্ট আছে। অনুগ্রহ করে লগইন করুন।']);
        }

        if (!empty($validated['email'])) {
            $emailTaken = Customer::whereRaw('LOWER(TRIM(email)) = ?', [strtolower(trim($validated['email']))])
                ->whereNotNull('password')
                ->when($existingByPhone, fn ($q) => $q->where('id', '!=', $existingByPhone->id))
                ->exists();

            if ($emailTaken) {
                return back()
                    ->withInput($request->except('password', 'password_confirmation'))
                    ->withErrors(['email' => 'এই ইমেইল দিয়ে আগেই একটি একাউন্ট আছে।']);
            }
        }

        if ($existingByPhone) {
            // Upgrade existing guest-checkout or POS customer record so they keep their past orders
            $existingByPhone->name = trim($validated['name']);
            $existingByPhone->phone = $normalizedPhone;
            if (!empty($validated['email'])) {
                $existingByPhone->email = trim($validated['email']);
            }
            if (!empty($validated['address'])) {
                $existingByPhone->address = trim($validated['address']);
            }
            $existingByPhone->password = Hash::make($validated['password']);
            $existingByPhone->status = 1;
            if (empty($existingByPhone->customer_type)) {
                $existingByPhone->customer_type = 'Online';
            }
            $existingByPhone->save();
            $customer = $existingByPhone;
        } else {
            $defaultBranch = Branch::where('status', 1)->where('id', '!=', 1)->first() ?? Branch::first();
            $customer = Customer::create([
                'date' => date('Y-m-d'),
                'branch_id' => $defaultBranch?->id ?? 2,
                'name' => trim($validated['name']),
                'phone' => $normalizedPhone,
                'email' => !empty($validated['email']) ? trim($validated['email']) : null,
                'address' => !empty($validated['address']) ? trim($validated['address']) : null,
                'password' => Hash::make($validated['password']),
                'customer_type' => 'Online',
                'status' => 1,
            ]);
        }

        Auth::guard('customer')->login($customer, true);
        $request->session()->regenerate();

        return redirect()->route('customer.account')
            ->with('success', 'আপনার একাউন্ট সফলভাবে তৈরি হয়েছে!');
    }

    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'আপনি সফলভাবে লগআউট হয়েছেন।');
    }

    public function account()
    {
        /** @var Customer $customer */
        $customer = Auth::guard('customer')->user();
        $normalizedPhone = $this->normalizePhone((string) ($customer->phone ?? ''));
        $phoneSuffix = strlen($normalizedPhone) >= 10 ? substr($normalizedPhone, -10) : '';

        $orders = WebsiteOrder::with('items')
            ->where(function ($q) use ($customer, $normalizedPhone, $phoneSuffix) {
                $q->where('customer_id', $customer->id);
                if ($phoneSuffix !== '') {
                    $q->orWhere('phone', $normalizedPhone)
                        ->orWhere('phone', 'like', '%' . $phoneSuffix)
                        ->orWhere('customer_phone', 'like', '%' . $phoneSuffix);
                }
            })
            ->latest('id')
            ->get();

        $totalOrders = $orders->count();
        $pendingOrders = $orders->filter(fn ($o) => in_array(strtolower((string) ($o->status ?: $o->order_status)), ['pending', 'processing', 'confirmed', 'approved', 'in_courier', 'shipped'], true))->count();
        $deliveredOrders = $orders->filter(fn ($o) => strtolower((string) ($o->status ?: $o->order_status)) === 'delivered')->count();
        $totalSpent = $orders
            ->reject(fn ($o) => in_array(strtolower((string) ($o->status ?: $o->order_status)), ['cancelled', 'cancel'], true))
            ->sum(fn ($o) => (float) ($o->total_amount ?? 0));

        return view('frontend.customer.account', compact(
            'customer',
            'orders',
            'totalOrders',
            'pendingOrders',
            'deliveredOrders',
            'totalSpent'
        ));
    }

    public function updateProfile(Request $request)
    {
        /** @var Customer $customer */
        $customer = Auth::guard('customer')->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:191'],
            'address' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'আপনার নাম লিখুন।',
            'email.email' => 'সঠিক ইমেইল এড্রেস লিখুন।',
        ]);

        if (!empty($validated['email'])) {
            $emailTaken = Customer::whereRaw('LOWER(TRIM(email)) = ?', [strtolower(trim($validated['email']))])
                ->whereNotNull('password')
                ->where('id', '!=', $customer->id)
                ->exists();

            if ($emailTaken) {
                return back()
                    ->withInput()
                    ->withErrors(['email' => 'এই ইমেইলটি অন্য একাউন্টে ব্যবহৃত হচ্ছে।']);
            }
        }

        $customer->name = trim($validated['name']);
        $customer->email = !empty($validated['email']) ? trim($validated['email']) : null;
        $customer->address = !empty($validated['address']) ? trim($validated['address']) : null;
        $customer->save();

        return back()->with('success', 'প্রোফাইল সফলভাবে আপডেট হয়েছে।');
    }

    public function updatePassword(Request $request)
    {
        /** @var Customer $customer */
        $customer = Auth::guard('customer')->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'বর্তমান পাসওয়ার্ড দিন।',
            'password.required' => 'নতুন পাসওয়ার্ড দিন।',
            'password.min' => 'নতুন পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।',
            'password.confirmed' => 'নতুন পাসওয়ার্ড দুটি মিলছে না।',
        ]);

        if (!Hash::check($validated['current_password'], $customer->password)) {
            return back()->withErrors(['current_password' => 'বর্তমান পাসওয়ার্ডটি সঠিক নয়।']);
        }

        $customer->password = Hash::make($validated['password']);
        $customer->save();

        return back()->with('success', 'পাসওয়ার্ড সফলভাবে পরিবর্তন হয়েছে।');
    }
}
