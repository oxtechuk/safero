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
        $customer->load([
            'portalUser',
            'customerRequests' => fn ($q) => $q->latest('request_date')->latest('id'),
            'quotations' => fn ($q) => $q->with('items')->latest('quotation_date')->latest('id'),
            'tasks' => fn ($q) => $q->latest('scheduled_date')->latest('id'),
            'inspections' => fn ($q) => $q->with('inspector')->latest('inspection_date')->latest('id'),
            'certificates' => fn ($q) => $q->latest('thorough_examination_date')->latest('id'),
            'invoices' => fn ($q) => $q->latest('invoice_date')->latest('id'),
            'isoSubmissions' => fn ($q) => $q->with('template')->latest('submission_date')->latest('id'),
            'isoCapas' => fn ($q) => $q->with('assignee')->latest('id'),
            'isoAudits' => fn ($q) => $q->latest('audit_date')->latest('id'),
        ]);

        $summary = [
            'total_invoiced' => (float) $customer->invoices->sum('total_amount'),
            'total_paid' => (float) $customer->invoices->sum('paid_amount'),
            'total_due' => (float) $customer->invoices->sum(fn ($inv) => $inv->remaining_balance),
            'active_projects' => $customer->tasks->whereIn('status', ['pending', 'in_progress'])->count(),
            'total_projects' => $customer->tasks->count(),
            'inspections_count' => $customer->inspections->count(),
            'certificates_count' => $customer->certificates->count(),
            'valid_certificates' => $customer->certificates->where('status', 'issued')->where('is_safe_to_operate', true)->count(),
            'quotations_count' => $customer->quotations->count(),
            'requests_count' => $customer->customerRequests->count(),
            'invoices_count' => $customer->invoices->count(),
        ];

        $timeline = collect()
            ->merge($customer->customerRequests->map(fn ($r) => [
                'date' => $r->request_date ?? $r->created_at,
                'type' => 'request',
                'badge' => 'طلب عميل',
                'color' => 'amber',
                'ref' => $r->request_number,
                'title' => $r->subject,
                'meta' => $r->location ?: $r->service_type,
                'status' => $r->status,
                'url' => route('customer-requests.show', $r),
            ]))
            ->merge($customer->quotations->map(fn ($q) => [
                'date' => $q->quotation_date ?? $q->created_at,
                'type' => 'quotation',
                'badge' => 'عرض سعر',
                'color' => 'purple',
                'ref' => $q->quotation_number,
                'title' => 'عرض سعر بقيمة '.number_format((float) $q->total_amount, 2).' '.$q->currency,
                'meta' => $q->items->count().' بنود',
                'status' => $q->status,
                'url' => route('quotations.show', $q),
            ]))
            ->merge($customer->tasks->map(fn ($t) => [
                'date' => $t->scheduled_date ?? $t->created_at,
                'type' => 'task',
                'badge' => 'أمر شغل / مشروع',
                'color' => 'indigo',
                'ref' => $t->task_number ?? ('TASK-'.$t->id),
                'title' => $t->equipment_name ?? $t->title ?? 'مهمة فحص',
                'meta' => $t->location ?? '',
                'status' => $t->status,
                'url' => route('tasks.index'),
            ]))
            ->merge($customer->inspections->map(fn ($i) => [
                'date' => $i->inspection_date ?? $i->created_at,
                'type' => 'inspection',
                'badge' => 'فحص ميداني',
                'color' => 'teal',
                'ref' => $i->inspection_number ?? ('INSP-'.$i->id),
                'title' => $i->equipment_description ?? $i->equipment_type ?? 'فحص معدة',
                'meta' => $i->inspector?->name ?? '',
                'status' => $i->status,
                'url' => route('inspections.show', $i),
            ]))
            ->merge($customer->certificates->map(fn ($c) => [
                'date' => $c->thorough_examination_date ?? $c->created_at,
                'type' => 'certificate',
                'badge' => 'شهادة فحص',
                'color' => 'blue',
                'ref' => $c->certificate_number,
                'title' => $c->equipment_description ?: $c->equipment_type,
                'meta' => $c->next_examination_due_date ? 'صالحة حتى '.$c->next_examination_due_date->format('Y-m-d') : '',
                'status' => $c->status,
                'url' => route('certificates.show', $c),
            ]))
            ->merge($customer->invoices->map(fn ($inv) => [
                'date' => $inv->invoice_date ?? $inv->created_at,
                'type' => 'invoice',
                'badge' => 'فاتورة',
                'color' => 'emerald',
                'ref' => $inv->invoice_number,
                'title' => 'فاتورة بقيمة '.number_format((float) $inv->total_amount, 2).' ج.م',
                'meta' => 'المدفوع: '.number_format((float) $inv->paid_amount, 2).' ج.م',
                'status' => $inv->payment_status,
                'url' => route('invoices.show', $inv),
            ]))
            ->sortByDesc(fn ($item) => $item['date']?->timestamp ?? 0)
            ->values();

        return view('customers.show', compact('customer', 'summary', 'timeline'));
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
        abort_unless(auth()->user()?->hasPermissionTo('customers.delete'), 403, __('غير مصرح لك بحذف بيانات العملاء.'));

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
