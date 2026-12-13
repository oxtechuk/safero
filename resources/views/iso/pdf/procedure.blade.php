<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>{{ $procedure->code }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #0f172a; line-height: 1.5; }
        .header { border-bottom: 2px solid #0E4DA4; padding-bottom: 8px; margin-bottom: 12px; }
        .title { font-size: 14px; font-weight: bold; color: #0E4DA4; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: right; }
        th { background: #f1f5f9; color: #0E4DA4; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">{{ arabic_pdf($procedure->title) }} ({{ $procedure->code }})</div>
        <div>Version: {{ $procedure->version }} | Review Date: {{ $procedure->review_date?->format('Y-m-d') }}</div>
    </div>

    <table>
        <tr>
            <th style="width: 22%;">{{ arabic_pdf('المالك / المسؤول') }}</th>
            <td>{{ arabic_pdf($procedure->ownerUser?->name ?? $procedure->owner_role) }}</td>
            <th style="width: 22%;">{{ arabic_pdf('المواصفات') }}</th>
            <td>{{ implode(', ', $procedure->standards ?? []) }}</td>
        </tr>
        <tr>
            <th>{{ arabic_pdf('الغرض') }}</th>
            <td colspan="3">{{ arabic_pdf($procedure->purpose) }}</td>
        </tr>
        <tr>
            <th>{{ arabic_pdf('النطاق') }}</th>
            <td colspan="3">{{ arabic_pdf($procedure->scope) }}</td>
        </tr>
    </table>

    @if(!empty($procedure->steps))
        <table>
            <thead>
                <tr><th style="width: 8%;">#</th><th>{{ arabic_pdf('خطوات التنفيذ') }}</th></tr>
            </thead>
            <tbody>
                @foreach($procedure->steps as $idx => $step)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>{{ arabic_pdf($step) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
