<?php

namespace App\Http\Controllers;

use App\Models\CertificateTemplate;
use App\Models\Customer;
use App\Models\CustomerRequest;
use App\Models\InspectionTask;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Quotation;
use App\Models\QuotationItem;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuotationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Quotation::with(['customer', 'customerRequest', 'items', 'creator'])->latest('quotation_date');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('quotation_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('customerRequest', fn ($r) => $r->where('request_number', 'like', "%{$search}%")->orWhere('subject', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($customerId = $request->input('customer_id')) {
            $query->where('customer_id', $customerId);
        }

        $quotations = $query->paginate(15)->withQueryString();

        $stats = [
            'total_value' => (float) Quotation::sum('total_amount'),
            'accepted_value' => (float) Quotation::whereIn('status', ['accepted', 'converted'])->sum('total_amount'),
            'count' => Quotation::count(),
            'draft' => Quotation::where('status', 'draft')->count(),
            'sent' => Quotation::where('status', 'sent')->count(),
            'accepted' => Quotation::where('status', 'accepted')->count(),
            'converted' => Quotation::where('status', 'converted')->count(),
        ];

        $customers = Customer::orderBy('name')->get();

        return view('quotations.index', compact('quotations', 'stats', 'customers'));
    }

    public function create(Request $request): View
    {
        $customers = Customer::orderBy('name')->get();
        $selectedCustomerId = $request->input('customer_id');
        $customerRequest = null;

        if ($requestId = $request->input('customer_request_id')) {
            $customerRequest = CustomerRequest::find($requestId);
            if ($customerRequest) {
                $selectedCustomerId = $customerRequest->customer_id;
            }
        }

        $nextQuotationNumber = Quotation::generateNextNumber();
        $templates = CertificateTemplate::active()
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'equipment_type', 'equipment_description', 'reference_standard', 'swl']);

        return view('quotations.create', compact('customers', 'selectedCustomerId', 'customerRequest', 'nextQuotationNumber', 'templates'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'customer_request_id' => ['nullable', 'exists:customer_requests,id'],
            'quotation_date' => ['required', 'date'],
            'valid_until' => ['required', 'date', 'after_or_equal:quotation_date'],
            'status' => ['required', 'string', 'in:draft,sent,accepted,rejected,converted'],
            'discount_type' => ['required', 'in:fixed,percentage'],
            'discount_value' => ['nullable', 'numeric', 'min:0'],
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'currency' => ['required', 'string', 'max:10'],
            'payment_terms' => ['nullable', 'string', 'max:255'],
            'terms_conditions' => ['nullable', 'string'],
            'scope_of_work' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_name' => ['required', 'string', 'max:255'],
            'items.*.description' => ['nullable', 'string'],
            'items.*.equipment_type' => ['nullable', 'string'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        $quotation = DB::transaction(function () use ($validated) {
            $subtotal = 0;
            foreach ($validated['items'] as $item) {
                $subtotal += ((int) $item['quantity']) * ((float) $item['unit_price']);
            }

            $discountVal = (float) ($validated['discount_value'] ?? 0);
            if ($validated['discount_type'] === 'percentage') {
                $discountAmount = round(($subtotal * ($discountVal / 100)), 2);
            } else {
                $discountAmount = min($subtotal, $discountVal);
            }

            $afterDiscount = max(0, $subtotal - $discountAmount);
            $taxRate = (float) ($validated['tax_rate'] ?? 0);
            $taxAmount = round(($afterDiscount * ($taxRate / 100)), 2);
            $totalAmount = $afterDiscount + $taxAmount;

            $quotation = Quotation::create([
                'quotation_number' => Quotation::generateNextNumber(),
                'customer_id' => $validated['customer_id'],
                'customer_request_id' => $validated['customer_request_id'] ?? null,
                'quotation_date' => $validated['quotation_date'],
                'valid_until' => $validated['valid_until'],
                'status' => $validated['status'],
                'subtotal' => $subtotal,
                'discount_type' => $validated['discount_type'],
                'discount_value' => $discountVal,
                'discount_amount' => $discountAmount,
                'tax_rate' => $taxRate,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'currency' => $validated['currency'] ?? 'EGP',
                'payment_terms' => $validated['payment_terms'] ?? 'سداد 50% مقدم و 50% فور إنهاء الفحص والتقارير',
                'terms_conditions' => $validated['terms_conditions'] ?? null,
                'scope_of_work' => $validated['scope_of_work'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);

            $sort = 1;
            foreach ($validated['items'] as $item) {
                $qty = (int) $item['quantity'];
                $price = (float) $item['unit_price'];
                QuotationItem::create([
                    'quotation_id' => $quotation->id,
                    'item_name' => $item['item_name'],
                    'description' => $item['description'] ?? null,
                    'equipment_type' => $item['equipment_type'] ?? 'crane',
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'total_price' => round($qty * $price, 2),
                    'sort_order' => $sort++,
                ]);
            }

            // If created from request, update request status
            if ($quotation->customer_request_id) {
                CustomerRequest::where('id', $quotation->customer_request_id)->update(['status' => 'quoted']);
            }

            return $quotation;
        });

        return redirect()->route('quotations.show', $quotation)
            ->with('success', 'تم إنشاء عرض السعر بنجاح برقم: '.$quotation->quotation_number);
    }

    public function show(Quotation $quotation): View
    {
        $quotation->load(['customer', 'customerRequest', 'items', 'inspectionTasks', 'invoices', 'certificates', 'creator']);

        return view('quotations.show', compact('quotation'));
    }

    public function edit(Quotation $quotation): View
    {
        $quotation->load(['customer', 'customerRequest', 'items']);
        $customers = Customer::orderBy('name')->get();
        $templates = CertificateTemplate::active()
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'equipment_type', 'equipment_description', 'reference_standard', 'swl']);

        return view('quotations.edit', compact('quotation', 'customers', 'templates'));
    }

    public function update(Request $request, Quotation $quotation): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'customer_request_id' => ['nullable', 'exists:customer_requests,id'],
            'quotation_date' => ['required', 'date'],
            'valid_until' => ['required', 'date'],
            'status' => ['required', 'string', 'in:draft,sent,accepted,rejected,converted'],
            'discount_type' => ['required', 'in:fixed,percentage'],
            'discount_value' => ['nullable', 'numeric', 'min:0'],
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'currency' => ['required', 'string', 'max:10'],
            'payment_terms' => ['nullable', 'string', 'max:255'],
            'terms_conditions' => ['nullable', 'string'],
            'scope_of_work' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_name' => ['required', 'string', 'max:255'],
            'items.*.description' => ['nullable', 'string'],
            'items.*.equipment_type' => ['nullable', 'string'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($quotation, $validated) {
            $subtotal = 0;
            foreach ($validated['items'] as $item) {
                $subtotal += ((int) $item['quantity']) * ((float) $item['unit_price']);
            }

            $discountVal = (float) ($validated['discount_value'] ?? 0);
            if ($validated['discount_type'] === 'percentage') {
                $discountAmount = round(($subtotal * ($discountVal / 100)), 2);
            } else {
                $discountAmount = min($subtotal, $discountVal);
            }

            $afterDiscount = max(0, $subtotal - $discountAmount);
            $taxRate = (float) ($validated['tax_rate'] ?? 0);
            $taxAmount = round(($afterDiscount * ($taxRate / 100)), 2);
            $totalAmount = $afterDiscount + $taxAmount;

            $quotation->update([
                'customer_id' => $validated['customer_id'],
                'customer_request_id' => $validated['customer_request_id'] ?? null,
                'quotation_date' => $validated['quotation_date'],
                'valid_until' => $validated['valid_until'],
                'status' => $validated['status'],
                'subtotal' => $subtotal,
                'discount_type' => $validated['discount_type'],
                'discount_value' => $discountVal,
                'discount_amount' => $discountAmount,
                'tax_rate' => $taxRate,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'currency' => $validated['currency'] ?? 'EGP',
                'payment_terms' => $validated['payment_terms'] ?? null,
                'terms_conditions' => $validated['terms_conditions'] ?? null,
                'scope_of_work' => $validated['scope_of_work'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            // Re-sync items
            $quotation->items()->delete();
            $sort = 1;
            foreach ($validated['items'] as $item) {
                $qty = (int) $item['quantity'];
                $price = (float) $item['unit_price'];
                QuotationItem::create([
                    'quotation_id' => $quotation->id,
                    'item_name' => $item['item_name'],
                    'description' => $item['description'] ?? null,
                    'equipment_type' => $item['equipment_type'] ?? 'crane',
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'total_price' => round($qty * $price, 2),
                    'sort_order' => $sort++,
                ]);
            }
        });

        return redirect()->route('quotations.show', $quotation)
            ->with('success', 'تم تحديث عرض السعر بنجاح: '.$quotation->quotation_number);
    }

    public function destroy(Quotation $quotation): RedirectResponse
    {
        $num = $quotation->quotation_number;
        $quotation->delete();

        return redirect()->route('quotations.index')
            ->with('success', 'تم حذف عرض السعر: '.$num);
    }

    /**
     * PIPELINE CONVERTER 1: Convert Quotation into Inspection Work Orders (Inspection Tasks)
     */
    public function convertToWorkOrder(Quotation $quotation): RedirectResponse
    {
        $customer = $quotation->customer;
        $createdTasks = [];

        DB::transaction(function () use ($quotation, $customer, &$createdTasks) {
            foreach ($quotation->items as $item) {
                $eqType = in_array($item->equipment_type, ['crane', 'accessory', 'general']) ? $item->equipment_type : 'crane';

                // Create a task for this item or for quantity
                $task = InspectionTask::create([
                    'task_number' => InspectionTask::generateNextTaskNumber(),
                    'title_ar' => 'فحص هندسي: '.$item->item_name,
                    'title_en' => 'Inspection of '.$item->item_name,
                    'customer_id' => $customer->id,
                    'quotation_id' => $quotation->id,
                    'customer_request_id' => $quotation->customer_request_id,
                    'equipment_type' => $eqType,
                    'equipment_description' => $item->description ?: $item->item_name,
                    'equipment_identifier' => null,
                    'assigned_inspector_id' => null,
                    'scheduled_date' => Carbon::now()->addDays(1),
                    'due_date' => Carbon::now()->addDays(5),
                    'status' => 'scheduled',
                    'priority' => 'normal',
                    'examination_location' => $customer->address ?: 'موقع العميل',
                    'checklist_items' => InspectionTask::defaultChecklist($eqType),
                    'notes' => 'تم إنشاء أمر الشغل آلياً بموجب عرض السعر رقم: '.$quotation->quotation_number,
                ]);

                $createdTasks[] = $task;
            }

            $quotation->update(['status' => 'converted']);
            if ($quotation->customer_request_id) {
                CustomerRequest::where('id', $quotation->customer_request_id)->update(['status' => 'approved']);
            }
        });

        $count = count($createdTasks);

        return redirect()->route('tasks.index', ['quotation_id' => $quotation->id])
            ->with('success', "تم تحويل عرض السعر بنجاح إلى {$count} أمر شغل وفحص ميداني مربوط آلياً.");
    }

    /**
     * PIPELINE CONVERTER 2: Convert Quotation directly into Invoice
     */
    public function convertToInvoice(Quotation $quotation): RedirectResponse
    {
        $customer = $quotation->customer;

        $invoice = DB::transaction(function () use ($quotation, $customer) {
            $year = date('Y');
            $prefix = "INV-{$year}-";
            $latest = Invoice::where('invoice_number', 'like', "{$prefix}%")->orderByDesc('id')->value('invoice_number');
            $seq = 1;
            if ($latest && preg_match('/INV-\d{4}-(\d+)/', $latest, $m)) {
                $seq = intval($m[1]) + 1;
            }
            $invNumber = sprintf('%s%04d', $prefix, $seq);

            $invoice = Invoice::create([
                'invoice_number' => $invNumber,
                'customer_id' => $customer->id,
                'quotation_id' => $quotation->id,
                'customer_request_id' => $quotation->customer_request_id,
                'invoice_date' => Carbon::now(),
                'due_date' => Carbon::now()->addDays(15),
                'subtotal' => $quotation->subtotal,
                'discount_type' => $quotation->discount_type,
                'discount_value' => $quotation->discount_value,
                'discount_amount' => $quotation->discount_amount,
                'tax_rate' => $quotation->tax_rate,
                'tax_amount' => $quotation->tax_amount,
                'total_amount' => $quotation->total_amount,
                'paid_amount' => 0,
                'remaining_balance' => $quotation->total_amount,
                'payment_status' => 'unpaid',
                'notes' => 'فاتورة صادرة بموجب عرض السعر رقم: '.$quotation->quotation_number,
                'terms' => $quotation->payment_terms ?: 'شروط سداد الفاتورة خلال 15 يوماً من تاريخ الإصدار',
                'created_by' => Auth::id(),
            ]);

            foreach ($quotation->items as $item) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'certificate_id' => null,
                    'description' => $item->item_name.($item->description ? ' - '.$item->description : ''),
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'total_price' => $item->total_price,
                ]);
            }

            return $invoice;
        });

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'تم إنشاء الفاتورة الضريبية المعتمدة تلقائياً من عرض السعر برقم: '.$invoice->invoice_number);
    }
}
