<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>{{ $submission->submission_number }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #0f172a; line-height: 1.5; }
        .header { border-bottom: 2px solid #0E4DA4; padding-bottom: 8px; margin-bottom: 12px; }
        .title { font-size: 13px; font-weight: bold; color: #0E4DA4; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: right; vertical-align: top; }
        th { background: #f1f5f9; color: #0E4DA4; width: 28%; }
        .sub-table th { width: auto; font-size: 9px; }
        .sub-table td { font-size: 9px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">{{ arabic_pdf($submission->template?->title ?? 'ISO Form') }}</div>
        <div>Ref: {{ $submission->submission_number }} | Date: {{ $submission->submission_date?->format('Y-m-d') }}</div>
    </div>

    <table>
        @if($submission->customer)
            <tr><th>{{ arabic_pdf('العميل') }}</th><td>{{ arabic_pdf($submission->customer->name) }}</td></tr>
        @endif
        @if($submission->certificate)
            <tr><th>{{ arabic_pdf('الشهادة المرتبطة') }}</th><td>{{ $submission->certificate->certificate_number }}</td></tr>
        @endif
        @foreach(($submission->template?->fields ?? []) as $f)
            @php $val = $submission->data[$f['key']] ?? null; @endphp
            <tr>
                <th>{{ arabic_pdf($f['label'] ?? $f['key']) }}</th>
                <td>
                    @if(($f['type'] ?? '') === 'table' && is_array($val))
                        <table class="sub-table" style="margin-bottom: 0;">
                            <thead>
                                <tr>
                                    @foreach($f['columns'] ?? [] as $col)
                                        <th>{{ arabic_pdf($col['label'] ?? $col['key']) }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($val as $row)
                                    <tr>
                                        @foreach($f['columns'] ?? [] as $col)
                                            <td>{{ arabic_pdf((string) ($row[$col['key']] ?? '—')) }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @elseif(is_array($val))
                        {{ arabic_pdf(implode(' ، ', $val)) }}
                    @else
                        {{ arabic_pdf((string) ($val ?? '—')) }}
                    @endif
                </td>
            </tr>
        @endforeach
    </table>

    @if(!empty($submission->signature_data) && str_starts_with($submission->signature_data, 'data:image/'))
        <div style="margin-top: 14px;">
            <strong>{{ arabic_pdf('التوقيع الرقمي:') }}</strong><br>
            <img src="{{ $submission->signature_data }}" style="max-height: 70px; border: 1px solid #e2e8f0; margin-top: 4px;" alt="Signature">
        </div>
    @endif
</body>
</html>
