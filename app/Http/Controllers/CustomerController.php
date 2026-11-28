<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Customer::withCount('certificates');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('tax_id', 'like', "%{$search}%");
            });
        }

        $customers = $query->latest('id')->paginate(10)->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create(): View
    {
        return view('customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'tax_id' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $customer = Customer::create($validated);

        return redirect()->route('customers.show', $customer)
            ->with('success', 'تمت إضافة العميل بنجاح.');
    }

    public function show(Customer $customer): View
    {
        $customer->load(['portalUser', 'certificates' => function ($query) {
            $query->latest('thorough_examination_date');
        }]);

        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'tax_id' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $customer->update($validated);

        return redirect()->route('customers.show', $customer)
            ->with('success', 'تم تحديث بيانات العميل بنجاح.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'تم حذف العميل بنجاح.');
    }

    /**
     * Create or update portal access user for customer.
     */
    public function syncPortalAccount(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($customer->portalUser?->id),
            ],
            'password' => 'nullable|string|min:6',
            'is_active' => 'nullable|boolean',
        ]);

        $portalUser = $customer->portalUser;

        if ($portalUser) {
            $data = [
                'email' => $validated['email'],
                'is_active' => $request->has('is_active'),
            ];
            if (! empty($validated['password'])) {
                $data['password'] = Hash::make($validated['password']);
            }
            $portalUser->update($data);

            return back()->with('success', __('تم تحديث حساب بوابة العميل بنجاح.'));
        }

        if (empty($validated['password'])) {
            return back()->withErrors(['password' => __('يرجى إدخال كلمة مرور لحساب العميل الجديد.')]);
        }

        User::create([
            'customer_id' => $customer->id,
            'name' => $customer->contact_person ?: $customer->name,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
            'phone' => $customer->phone,
            'job_title_ar' => 'حساب بوابة العميل',
            'job_title_en' => 'Customer Portal Account',
            'is_active' => true,
        ]);

        return back()->with('success', __('تم إنشاء حساب الدخول لبوابة العميل بنجاح. يمكن للعميل الآن تسجيل الدخول.'));
    }
}
