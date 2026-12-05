<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quotation extends Model
{
    use HasFactory;

    protected $fillable = [
        'quotation_number',
        'customer_id',
        'customer_request_id',
        'quotation_date',
        'valid_until',
        'status',
        'subtotal',
        'discount_type',
        'discount_value',
        'discount_amount',
        'tax_rate',
        'tax_amount',
        'total_amount',
        'currency',
        'payment_terms',
        'terms_conditions',
        'scope_of_work',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'quotation_date' => 'date',
            'valid_until' => 'date',
            'subtotal' => 'decimal:2',
            'discount_value' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function customerRequest(): BelongsTo
    {
        return $this->belongsTo(CustomerRequest::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class)->orderBy('sort_order')->orderBy('id');
    }

    public function inspectionTasks(): HasMany
    {
        return $this->hasMany(InspectionTask::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public static function generateNextNumber(): string
    {
        $year = date('Y');
        $rawPrefix = trim((string) setting('quotation_prefix', 'QUO'), " \t\n\r\0\x0B-_/");
        $codePrefix = $rawPrefix !== '' ? $rawPrefix : 'QUO';
        $prefix = "{$codePrefix}-{$year}-";
        $latest = static::where('quotation_number', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->value('quotation_number');

        $escaped = preg_quote($codePrefix, '/');
        if ($latest && preg_match('/'.$escaped.'-\d{4}-(\d+)/', $latest, $m)) {
            $seq = intval($m[1]) + 1;
        } else {
            $seq = 1;
        }

        return sprintf('%s%04d', $prefix, $seq);
    }

    public function recalculateTotals(): void
    {
        $subtotal = $this->items()->sum('total_price');
        $discountAmount = 0;

        if ($this->discount_type === 'percentage') {
            $discountAmount = round(($subtotal * ($this->discount_value / 100)), 2);
        } else {
            $discountAmount = min($subtotal, (float) $this->discount_value);
        }

        $afterDiscount = max(0, $subtotal - $discountAmount);
        $taxAmount = round(($afterDiscount * ($this->tax_rate / 100)), 2);
        $total = $afterDiscount + $taxAmount;

        $this->update([
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'tax_amount' => $taxAmount,
            'total_amount' => $total,
        ]);
    }

    /**
     * Resolve and normalize the customer phone number for WhatsApp (wa.me).
     */
    public function resolveWhatsAppPhone(?string $overridePhone = null): string
    {
        $raw = $overridePhone
            ?: ($this->customer?->phone ?: ($this->customerRequest?->contact_phone ?: ''));

        $digits = preg_replace('/\D+/', '', (string) $raw) ?? '';

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '0') && strlen($digits) === 11) {
            $digits = '2'.$digits;
        }

        return $digits;
    }

    /**
     * Build an invoice-style Arabic WhatsApp message for this quotation.
     */
    public function formattedWhatsAppMessage(): string
    {
        $this->loadMissing(['customer', 'items']);

        $companyName = setting('company_name_ar', 'شركة سافيرو للخدمات والاستشارات الهندسية');
        $lines = [
            "*{$companyName}*",
            "📄 *عرض سعر / فاتورة مبدئية رقم:* `{$this->quotation_number}`",
            '👤 *العميل:* '.($this->customer?->name ?? '-'),
            '📅 *التاريخ:* '.($this->quotation_date?->format('Y-m-d') ?? '-'),
            '⏳ *صالح حتى:* '.($this->valid_until?->format('Y-m-d') ?? '-'),
            '',
            '*بنود الفحص والخدمات:*',
        ];

        foreach ($this->items as $idx => $item) {
            $num = $idx + 1;
            $unit = number_format((float) $item->unit_price, 2);
            $rowTotal = number_format((float) $item->total_price, 2);
            $lines[] = "{$num}. {$item->item_name} ({$item->quantity} × {$unit}) = *{$rowTotal} {$this->currency}*";
        }

        $lines[] = '';
        $lines[] = '▫️ *المجموع الفرعي:* '.number_format((float) $this->subtotal, 2)." {$this->currency}";

        if ((float) $this->discount_amount > 0) {
            $lines[] = '🏷️ *الخصم:* -'.number_format((float) $this->discount_amount, 2)." {$this->currency}";
        }

        if ((float) $this->tax_amount > 0) {
            $lines[] = "🧾 *ضريبة القيمة المضافة ({$this->tax_rate}%):* +".number_format((float) $this->tax_amount, 2)." {$this->currency}";
        }

        $lines[] = '💰 *الإجمالي النهائي:* *'.number_format((float) $this->total_amount, 2)." {$this->currency}*";

        if (! empty($this->payment_terms)) {
            $lines[] = '';
            $lines[] = "💳 *شروط السداد:* {$this->payment_terms}";
        }

        if (setting('show_bank_details_on_quotation', false)) {
            $bankName = setting('bank_name', 'البنك الأهلي المصري (NBE)');
            $bankIban = setting('bank_iban', 'EG940003000000000123456789001');
            $bankAcc = setting('bank_account_number');
            $instapay = setting('instapay_address');
            if ($bankName || $bankIban || $bankAcc || $instapay) {
                $lines[] = '';
                $lines[] = '*بيانات التحويل البنكي:*';
                if ($bankName) {
                    $lines[] = "• البنك: {$bankName}";
                }
                if ($bankAcc) {
                    $lines[] = "• رقم الحساب: `{$bankAcc}`";
                }
                if ($bankIban) {
                    $lines[] = "• IBAN: `{$bankIban}`";
                }
                if ($instapay) {
                    $lines[] = "• InstaPay: `{$instapay}`";
                }
            }
        }

        $lines[] = '';
        $lines[] = 'شكراً لتعاملكم معنا.';

        return implode("\n", $lines);
    }

    /**
     * Build the full wa.me URL for sending this quotation as an invoice via WhatsApp.
     */
    public function whatsappUrl(?string $overridePhone = null): string
    {
        $phone = $this->resolveWhatsAppPhone($overridePhone);
        $text = urlencode($this->formattedWhatsAppMessage());

        return $phone !== ''
            ? "https://wa.me/{$phone}?text={$text}"
            : "https://wa.me/?text={$text}";
    }
}
