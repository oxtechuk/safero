<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Invoice;
use App\Models\TrainingCertificate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerPortalController extends Controller
{
    /**
     * Customer Portal Dashboard.
     */
    public function dashboard(Request $request): View
    {
        $customer = $request->user()->customer;
        $customerId = $customer->id;

        // KPI Counts
        $totalCertificates = Certificate::where('customer_id', $customerId)->count();
        $safeCertificates = Certificate::where('customer_id', $customerId)->where('is_safe_to_operate', true)->count();
        $defectCertificates = Certificate::where('customer_id', $customerId)->where('is_safe_to_operate', false)->count();

        // Expiring within 30 days & expired
        $now = now();
        $expiringSoon = Certificate::where('customer_id', $customerId)
            ->whereNotNull('next_examination_due_date')
            ->whereBetween('next_examination_due_date', [$now->toDateString(), $now->copy()->addDays(30)->toDateString()])
            ->count();

        $expiredCount = Certificate::where('customer_id', $customerId)
            ->whereNotNull('next_examination_due_date')
            ->where('next_examination_due_date', '<', $now->toDateString())
            ->count();

        // Training Certificates related to this customer's trainees or company
        $trainingCertificatesCount = TrainingCertificate::whereHas('trainee', function ($q) use ($customer) {
            $q->where('company', $customer->name);
        })->count();

        // Recent 5 certificates
        $recentCertificates = Certificate::where('customer_id', $customerId)
            ->latest('thorough_examination_date')
            ->take(5)
            ->get();

        // Invoices summary
        $totalInvoices = Invoice::where('customer_id', $customerId)->count();
        $totalDue = Invoice::where('customer_id', $customerId)->sum('remaining_balance');

        return view('portal.dashboard', compact(
            'customer',
            'totalCertificates',
            'safeCertificates',
            'defectCertificates',
            'expiringSoon',
            'expiredCount',
            'trainingCertificatesCount',
            'recentCertificates',
            'totalInvoices',
            'totalDue'
        ));
    }

    /**
     * List Customer Certificates with advanced filtering.
     */
    public function certificates(Request $request): View
    {
        $customer = $request->user()->customer;
        $query = Certificate::where('customer_id', $customer->id);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('certificate_number', 'like', "%{$search}%")
                    ->orWhere('equipment_description', 'like', "%{$search}%")
                    ->orWhere('chassis_no', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%")
                    ->orWhere('manufacturer', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            if ($status === 'safe') {
                $query->where('is_safe_to_operate', true);
            } elseif ($status === 'defect') {
                $query->where('is_safe_to_operate', false);
            } elseif ($status === 'expiring') {
                $query->whereBetween('next_examination_due_date', [now()->toDateString(), now()->addDays(30)->toDateString()]);
            } elseif ($status === 'expired') {
                $query->where('next_examination_due_date', '<', now()->toDateString());
            }
        }

        $certificates = $query->latest('thorough_examination_date')->paginate(12)->withQueryString();

        return view('portal.certificates', compact('customer', 'certificates'));
    }

    /**
     * Show single certificate details in portal.
     */
    public function showCertificate(Request $request, Certificate $certificate): View
    {
        $customer = $request->user()->customer;

        // Security authorization check
        if ($certificate->customer_id !== $customer->id) {
            abort(403, __('غير مصرح لك باستعراض هذه الشهادة.'));
        }

        return view('portal.certificate-show', compact('customer', 'certificate'));
    }

    /**
     * List Customer Training Certificates.
     */
    public function trainingCertificates(Request $request): View
    {
        $customer = $request->user()->customer;
        $query = TrainingCertificate::whereHas('trainee', function ($q) use ($customer) {
            $q->where('company', $customer->name);
        });

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('certificate_serial', 'like', "%{$search}%")
                    ->orWhere('trainee_name', 'like', "%{$search}%")
                    ->orWhere('program_title', 'like', "%{$search}%");
            });
        }

        $trainingCertificates = $query->latest('issue_date')->paginate(12)->withQueryString();

        return view('portal.training-certificates', compact('customer', 'trainingCertificates'));
    }

    /**
     * List Customer Invoices.
     */
    public function invoices(Request $request): View
    {
        $customer = $request->user()->customer;
        $invoices = Invoice::where('customer_id', $customer->id)
            ->latest('invoice_date')
            ->paginate(12);

        return view('portal.invoices', compact('customer', 'invoices'));
    }
}
