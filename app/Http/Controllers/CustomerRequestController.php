<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerRequest;
use App\Models\Quotation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CustomerRequestController extends Controller
{
    public function index(Request $request): View
    {
        $query = CustomerRequest::with(['customer', 'quotations', 'inspectionTasks', 'creator'])->latest('request_date');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('request_number', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($customerId = $request->input('customer_id')) {
            $query->where('customer_id', $customerId);
        }

        $requests = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => CustomerRequest::count(),
            'pending' => CustomerRequest::where('status', 'pending')->count(),
            'quoted' => CustomerRequest::where('status', 'quoted')->count(),
            'approved' => CustomerRequest::where('status', 'approved')->count(),
            'cancelled' => CustomerRequest::whereIn('status', ['rejected', 'cancelled'])->count(),
        ];

        $customers = Customer::orderBy('name')->get();

        return view('customer-requests.index', compact('requests', 'stats', 'customers'));
    }

    public function create(Request $request): View
    {
        $customers = Customer::orderBy('name')->get();
        $selectedCustomerId = $request->input('customer_id');

        return view('customer-requests.create', compact('customers', 'selectedCustomerId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'subject' => ['required', 'string', 'max:255'],
            'service_type' => ['required', 'string', 'in:inspection,training,consultation'],
            'request_date' => ['required', 'date'],
            'target_date' => ['nullable', 'date', 'after_or_equal:request_date'],
            'priority' => ['required', 'string', 'in:low,normal,high,urgent'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'equipment_details' => ['nullable', 'string'],
            'scope_of_work' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['request_number'] = CustomerRequest::generateNextNumber();
        $validated['status'] = 'pending';
        $validated['created_by'] = Auth::id();

        $customerRequest = CustomerRequest::create($validated);

        return redirect()->route('customer-requests.show', $customerRequest)
            ->with('success', 'تم تسجيل طلب العميل بنجاح برقم: '.$customerRequest->request_number);
    }

    public function show(CustomerRequest $customerRequest): View
    {
        $customerRequest->load(['customer', 'quotations.items', 'inspectionTasks', 'invoices', 'creator']);

        return view('customer-requests.show', compact('customerRequest'));
    }

    public function edit(CustomerRequest $customerRequest): View
    {
        $customers = Customer::orderBy('name')->get();

        return view('customer-requests.edit', compact('customerRequest', 'customers'));
    }

    public function update(Request $request, CustomerRequest $customerRequest): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'subject' => ['required', 'string', 'max:255'],
            'service_type' => ['required', 'string', 'in:inspection,training,consultation'],
            'request_date' => ['required', 'date'],
            'target_date' => ['nullable', 'date'],
            'status' => ['required', 'string', 'in:pending,quoted,approved,rejected,cancelled'],
            'priority' => ['required', 'string', 'in:low,normal,high,urgent'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'equipment_details' => ['nullable', 'string'],
            'scope_of_work' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $customerRequest->update($validated);

        return redirect()->route('customer-requests.show', $customerRequest)
            ->with('success', 'تم تحديث بيانات طلب العميل بنجاح: '.$customerRequest->request_number);
    }

    public function destroy(CustomerRequest $customerRequest): RedirectResponse
    {
        $num = $customerRequest->request_number;
        $customerRequest->delete();

        return redirect()->route('customer-requests.index')
            ->with('success', 'تم حذف طلب العميل: '.$num);
    }

    /**
     * Rapid Action: Convert Request directly into Quotation.
     */
    public function convertToQuotation(CustomerRequest $customerRequest): RedirectResponse
    {
        return redirect()->route('quotations.create', [
            'customer_request_id' => $customerRequest->id,
            'customer_id' => $customerRequest->customer_id,
        ]);
    }
}
