<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class TrainingCertificate extends Model
{
    use HasFactory;

    public static function generateNextSerial(?string $date = null): string
    {
        $baseDate = $date ? Carbon::parse($date) : now();
        $yearPrefix = 'SAF-TRN-'.$baseDate->format('Y').'-';

        $serials = static::where('certificate_serial', 'like', $yearPrefix.'%')
            ->pluck('certificate_serial')
            ->map(function ($serial) use ($yearPrefix) {
                $suffix = substr($serial, strlen($yearPrefix));

                return is_numeric($suffix) ? (int) $suffix : 0;
            })
            ->filter();

        $maxSuffix = $serials->isNotEmpty() ? $serials->max() : 0;
        $nextSuffix = $maxSuffix + 1;

        $candidate = sprintf('%s%04d', $yearPrefix, $nextSuffix);

        while (static::where('certificate_serial', $candidate)->exists()) {
            $nextSuffix++;
            $candidate = sprintf('%s%04d', $yearPrefix, $nextSuffix);
        }

        return $candidate;
    }

    protected $fillable = [
        'uuid',
        'certificate_serial',
        'trainee_id',
        'trainee_name',
        'training_scope',
        'program_title',
        'hours',
        'issue_date',
        'expiry_date',
        'instructor_name',
        'instructor_id',
        'training_manager_name',
        'accreditation_text',
        'status',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'expiry_date' => 'date',
            'hours' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (TrainingCertificate $cert): void {
            if (empty($cert->uuid)) {
                $cert->uuid = (string) Str::uuid();
            }

            if (empty($cert->certificate_serial)) {
                $cert->certificate_serial = static::generateNextSerial($cert->issue_date ? $cert->issue_date->toDateString() : null);
            }

            if (! array_key_exists('accreditation_text', $cert->getAttributes())) {
                $cert->accreditation_text = (string) setting('training_accreditation_text', '');
            } elseif ($cert->accreditation_text === null) {
                $cert->accreditation_text = '';
            }
        });
    }

    /**
     * @return BelongsTo<Trainee, $this>
     */
    public function trainee(): BelongsTo
    {
        return $this->belongsTo(Trainee::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public static function defaultInstructors(): array
    {
        return [
            [
                'name' => 'Dr. Hany Nabil',
                'title_ar' => 'استشاري ورئيس قسم التدريب والاعتماد',
                'title_en' => 'Lead Technical Trainer & ISO Auditor',
            ],
            [
                'name' => 'Eng. Mohammed fathy',
                'title_ar' => 'كبير مهندسي فحص ومحاضر معتمد',
                'title_en' => 'Senior Lifting Specialist & Certified Trainer',
            ],
            [
                'name' => 'Eng. Ahmed Hassan',
                'title_ar' => 'أخصائي السلامة والصحة المهنية ومحاضر HSE',
                'title_en' => 'HSE & Defensive Driving Specialist',
            ],
            [
                'name' => 'Eng. Mahmoud Soliman',
                'title_ar' => 'مدرب تشغيل أوناش ومعدات ثقيلة',
                'title_en' => 'Heavy Equipment & Crane Operations Trainer',
            ],
            [
                'name' => 'Gehan Mahmoud',
                'title_ar' => 'مدير العمليات التدريبية والشهادات',
                'title_en' => 'Training Operations Director',
            ],
        ];
    }

    public function getVerificationUrlAttribute(): string
    {
        $wpVerifyUrl = trim((string) (setting('wordpress_verify_url') ?: config('app.wordpress_verify_url', '')));
        if ($wpVerifyUrl !== '') {
            $separator = str_contains($wpVerifyUrl, '?') ? '&' : '?';

            return $wpVerifyUrl.$separator.'cert='.urlencode($this->certificate_serial);
        }

        return route('training-certificates.verify', ['uuid' => $this->uuid]);
    }

    public function getEmbedUrlAttribute(): string
    {
        return route('training-certificates.embed', ['uuid' => $this->uuid]);
    }

    /**
     * Determine whether the stored accreditation text is empty or matches the legacy default.
     */
    public function hasCustomAccreditationText(): bool
    {
        $raw = trim((string) $this->accreditation_text);
        if ($raw === '') {
            return false;
        }

        $normalized = strtolower((string) preg_replace('/\s+/', ' ', $raw));

        return ! str_contains($normalized, 'safero services & consultation is accredited by')
            && ! str_contains($normalized, 'safero services & consultations is accredited by');
    }
}
