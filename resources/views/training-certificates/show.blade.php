@extends('layouts.app')

@section('title', 'شهادة تدريب - '.$trainingCertificate->certificate_serial)

@section('content')
<div class="space-y-6">

    <!-- IsoOx Form View Header & Action Bar -->
    <div class="bg-white border-b border-slate-200 px-4 sm:px-6 py-2.5 -mx-4 sm:-mx-6 lg:-mx-8 -mt-6 mb-4 sticky top-14 z-40 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-3">
        <!-- Left: Breadcrumbs & Action Buttons -->
        <div class="flex items-center gap-3">
            <a href="{{ route('training-certificates.index') }}" 
               class="p-1.5 rounded hover:bg-slate-100 text-slate-500 hover:text-slate-800 transition" 
               title="{{ __('الرجوع للقائمة') }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>

            <a href="{{ route('training-certificates.create') }}" 
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-[#006837] hover:bg-[#00522c] text-white font-bold text-xs shadow-xs transition">
                <span class="font-en font-black">New</span>
            </a>

            <!-- Breadcrumbs -->
            <div class="flex items-center gap-1.5 text-xs text-slate-500">
                <a href="{{ route('training-certificates.index') }}" class="hover:underline">{{ __('شهادات التدريب') }}</a>
                <span>/</span>
                <span class="font-bold text-slate-900 font-mono">{{ $trainingCertificate->certificate_serial }}</span>
            </div>
        </div>

        <!-- Right: Smart Actions & Pipeline Stage Indicator -->
        <div class="flex items-center gap-2 sm:gap-3 flex-wrap justify-end">
            <!-- Smart Action: Print PDF -->
            <a href="{{ route('training-certificates.pdf', $trainingCertificate) }}" 
               target="_blank"
               class="px-3 py-1.5 rounded-md bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 text-xs font-bold transition flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>{{ __('طباعة PDF') }}</span>
            </a>

            <!-- Edit Button -->
            <a href="{{ route('training-certificates.edit', $trainingCertificate) }}" 
               class="px-3 py-1.5 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                <span>{{ __('تعديل') }}</span>
            </a>

            <!-- Delete Button -->
            <form action="{{ route('training-certificates.destroy', $trainingCertificate) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('هل أنت متأكد من حذف هذه الشهادة التدريبية نهائياً؟') }}');">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="px-3 py-1.5 rounded-md border border-red-200 bg-red-50 hover:bg-red-600 text-red-600 hover:text-white text-xs font-bold transition flex items-center gap-1"
                        title="{{ __('حذف الشهادة') }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>{{ __('حذف') }}</span>
                </button>
            </form>

            <!-- IsoOx Status Pipeline Arrow Badges -->
            <div class="inline-flex items-center rounded border border-slate-300 overflow-hidden text-[11px] font-bold select-none bg-white">
                <span class="px-2.5 py-1 {{ $trainingCertificate->status === 'draft' ? 'bg-sky-50 text-sky-700 font-extrabold border-r border-slate-200' : 'text-slate-400 border-r border-slate-200' }}">
                    Draft
                </span>
                <span class="px-2.5 py-1 {{ $trainingCertificate->status === 'issued' ? 'bg-[#ECFDF5] text-[#006837] font-extrabold' : 'text-slate-400' }}">
                    ✓ In Progress
                </span>
                @if($trainingCertificate->status === 'revoked')
                    <span class="px-2.5 py-1 bg-rose-50 text-rose-700 font-extrabold border-l border-slate-200">
                        Revoked
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- WordPress Integration & Shortcode Box -->
    <div class="bg-gradient-to-r from-blue-50 to-blue-50 border border-blue-200 rounded-2xl p-4 sm:p-5">
        <div class="flex items-start justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-[#0E4DA4] text-white text-[11px] font-black tracking-wide">WordPress / Iframe Integration</span>
                    <span class="text-xs font-bold text-slate-700">{{ __('شورت كود التضمين في موقع الشركة الأساسي') }}</span>
                </div>
                <p class="text-xs text-slate-600">
                    عندما يقوم أي شخص بمسح رمز الـ QR يدخل على صفحة التحقق في موقع الشركة. يتم تضمين الشهادة مباشرة عبر الشورت كود أو رابط الـ iframe التالي:
                </p>
            </div>
            <a href="{{ $embedUrl }}" target="_blank" class="shrink-0 text-xs text-[#0E4DA4] hover:underline font-bold flex items-center gap-1">
                <span>{{ __('فتح الفريم المباشر') }}</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-3">
            <!-- Iframe Code -->
            <div class="bg-white p-3 rounded-xl border border-blue-200">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-[11px] font-bold text-slate-500 font-mono">{{ __('كود الـ Iframe المباشر:') }}</span>
                    <button type="button" 
                            onclick="navigator.clipboard.writeText('<iframe src=\'{{ $embedUrl }}\' width=\'100%\' height=\'680\' frameborder=\'0\' style=\'border:none; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.08);\'></iframe>'); alert('تم نسخ كود الـ iframe بنجاح!');"
                            class="text-[11px] font-bold text-[#0E4DA4] hover:underline">
                        نسخ الكود
                    </button>
                </div>
                <code class="text-[11px] font-mono text-slate-700 bg-slate-50 p-2 rounded block overflow-x-auto select-all" dir="ltr">
                    &lt;iframe src="{{ $embedUrl }}" width="100%" height="680" frameborder="0"&gt;&lt;/iframe&gt;
                </code>
            </div>

            <!-- Verification URL / Shortcode -->
            <div class="bg-white p-3 rounded-xl border border-blue-200">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-[11px] font-bold text-slate-500 font-mono">{{ __('رابط التحقق الخاص بالـ QR:') }}</span>
                    <button type="button" 
                            onclick="navigator.clipboard.writeText('{{ $verifyUrl }}'); alert('تم نسخ رابط التحقق بنجاح!');"
                            class="text-[11px] font-bold text-[#0E4DA4] hover:underline">
                        نسخ الرابط
                    </button>
                </div>
                <code class="text-[11px] font-mono text-[#0E4DA4] bg-slate-50 p-2 rounded block overflow-x-auto select-all" dir="ltr">
                    {{ $verifyUrl }}
                </code>
            </div>
        </div>
    </div>

    @php
        $certLogoPath = ltrim((string) setting('logo_path', 'branding/safero_logo.jpg'), '/\\');
        $certStampPath = ltrim((string) (setting('training_stamp_path') ?: setting('stamp_path', 'branding/stamp.svg')), '/\\');
        $hasStampFile = $certStampPath !== '' && file_exists(public_path($certStampPath));

        $rawEngSign = ltrim((string) ($trainingCertificate->instructor?->signature_path ?: setting('training_instructor_signature_path', '')), '/\\');
        $showEngSignImg = $rawEngSign !== '' && file_exists(public_path($rawEngSign));

        $rawManagerSign = ltrim((string) setting('training_manager_signature_path', ''), '/\\');
        $showManagerSignImg = $rawManagerSign !== '' && file_exists(public_path($rawManagerSign));
    @endphp

    <style>
        .tc-sheet {
            position: relative;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 20px;
            box-shadow: 0 18px 40px -15px rgba(15, 23, 42, 0.14);
            overflow: hidden;
            max-width: 1040px;
            margin: 0 auto;
            padding: 34px 72px 28px 72px;
            color: #0f172a;
        }
        .tc-inner-frame {
            position: absolute;
            inset: 16px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            pointer-events: none;
            z-index: 1;
        }
        .tc-title {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: clamp(34px, 5vw, 54px);
            font-weight: 900;
            color: #006837;
            letter-spacing: 0.16em;
            line-height: 1.05;
            text-transform: uppercase;
            margin: 4px 0 8px 0;
        }
        .tc-subtitle-line {
            display: inline-block;
            width: 68px;
            height: 2px;
            background-color: #006837;
            vertical-align: middle;
        }
        .tc-trainee-box {
            max-width: 680px;
            margin: 6px auto 16px auto;
            padding-bottom: 8px;
            border-bottom: 2.5px solid #0f172a;
        }
        .tc-trainee-name {
            font-size: clamp(24px, 3.4vw, 38px);
            font-weight: 900;
            color: #0f172a;
            letter-spacing: 0.02em;
            line-height: 1.2;
            margin: 0;
        }
        .tc-course-title {
            font-size: clamp(20px, 2.8vw, 32px);
            font-weight: 900;
            color: #006837;
            line-height: 1.25;
            margin: 6px 0 14px 0;
        }
        .tc-dates-pill {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 14px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 7px 24px;
            font-size: 14.5px;
            color: #1e293b;
        }
        .tc-bottom-grid {
            width: 88%;
            margin: 22px auto 0 auto;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            align-items: end;
            gap: 16px;
        }
        .tc-sign-rule {
            width: 190px;
            max-width: 100%;
            margin: 0 auto;
            border-top: 1.5px solid #1e293b;
            padding-top: 6px;
            text-align: center;
        }
        .tc-accreditation {
            width: 72%;
            margin: 16px auto 0 auto;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 11px;
            color: #475569;
            line-height: 1.45;
        }
        @media (max-width: 768px) {
            .tc-sheet {
                padding: 24px 20px;
            }
            .tc-bottom-grid {
                width: 100%;
                grid-template-columns: 1fr;
                gap: 20px;
            }
            .tc-accreditation {
                width: 100%;
            }
        }
    </style>

    <!-- Official Certificate Canvas Preview -->
    <div class="tc-sheet" dir="ltr">
        
        @if(setting('training_bg_path'))
            <img src="{{ asset(setting('training_bg_path')) }}" alt="Training Certificate Background"
                 class="absolute inset-0 w-full h-full object-fill pointer-events-none z-0">
        @else
            <div class="tc-inner-frame"></div>

            <!-- Background Shield Watermark Pattern -->
            <div class="absolute inset-0 opacity-[0.035] pointer-events-none flex items-center justify-center">
                <svg class="w-[440px] h-[440px]" viewBox="0 0 24 24" fill="#006837">
                    <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 2.18l7 3.12v4.7c0 4.54-3.14 8.78-7 9.87-3.86-1.09-7-5.33-7-9.87V6.3l7-3.12z"/>
                </svg>
            </div>

            <!-- Decorative Green/Gold Top Right Wave Accent -->
            <div class="absolute -top-1 -right-1 w-60 h-40 pointer-events-none overflow-hidden z-0">
                <svg viewBox="0 0 200 150" class="w-full h-full" preserveAspectRatio="none">
                    <path d="M 50 0 C 120 20, 150 70, 200 60 L 200 0 Z" fill="#FBB03B" opacity="0.9"/>
                    <path d="M 90 0 C 140 30, 160 80, 200 90 L 200 0 Z" fill="#006837"/>
                </svg>
            </div>

            <!-- Decorative Green/Gold Bottom Left Wave Accent -->
            <div class="absolute -bottom-1 -left-1 w-60 h-40 pointer-events-none overflow-hidden z-0">
                <svg viewBox="0 0 220 160" class="w-full h-full" preserveAspectRatio="none">
                    <path d="M 0 60 C 50 110, 130 120, 220 160 L 0 160 Z" fill="#FBB03B" opacity="0.85"/>
                    <path d="M 0 90 C 60 120, 120 135, 180 160 L 0 160 Z" fill="#006837"/>
                </svg>
            </div>

            <!-- Decorative Bottom Right Wave Accent -->
            <div class="absolute -bottom-1 -right-1 w-56 h-32 pointer-events-none overflow-hidden z-0">
                <svg viewBox="0 0 200 120" class="w-full h-full" preserveAspectRatio="none">
                    <path d="M 0 120 C 70 80, 130 110, 200 90 L 200 120 Z" fill="#006837"/>
                    <path d="M 40 120 C 100 95, 150 115, 200 105 L 200 120 Z" fill="#FBB03B"/>
                </svg>
            </div>
        @endif

        <!-- Content Container -->
        <div class="relative z-10">

            <!-- Top Header: Official Logo Only (No Repeated Company Text) -->
            <div class="flex items-center justify-between">
                <img src="{{ asset($certLogoPath) }}" alt="Company Logo" class="h-20 w-auto object-contain">
            </div>

            <!-- Certificate Main Body -->
            <div class="text-center mt-1">
                <h1 class="tc-title">CERTIFICATE</h1>
                
                <!-- Subtitle with horizontal rules -->
                <div class="flex items-center justify-center gap-3 my-2">
                    <span class="tc-subtitle-line"></span>
                    <span class="text-sm sm:text-base font-bold text-[#006837] tracking-wide font-en">This Certificate is Proudly Presented to</span>
                    <span class="tc-subtitle-line"></span>
                </div>

                <!-- Certificate Holder Name -->
                <div class="tc-trainee-box">
                    <h2 class="tc-trainee-name font-en">
                        {{ $trainingCertificate->trainee_name }}
                    </h2>
                </div>

                <!-- Course Description -->
                <p class="text-sm sm:text-base text-slate-700 font-semibold font-en">
                    Who has successfully completed the accredited training course
                </p>

                <!-- Program Title -->
                <h3 class="tc-course-title font-en">
                    {{ $trainingCertificate->program_title }}
                </h3>

                @if($trainingCertificate->training_scope && $trainingCertificate->training_scope !== $trainingCertificate->program_title)
                    <p class="text-xs text-slate-600 mb-3 font-en">
                        Scope: <span class="font-bold text-slate-800">{{ $trainingCertificate->training_scope }}</span> ({{ $trainingCertificate->hours }} Hours)
                    </p>
                @endif

                <!-- Dates Pill -->
                <div class="mt-2">
                    <div class="tc-dates-pill font-en">
                        <span>
                            <strong class="text-slate-600">Issue Date:</strong>
                            <strong class="font-mono text-slate-900">{{ $trainingCertificate->issue_date->format('d/m/Y') }}</strong>
                        </span>
                        @if($trainingCertificate->expiry_date)
                            <span class="text-slate-300 font-bold">&bull;</span>
                            <span>
                                <strong class="text-slate-600">Valid Until:</strong>
                                <strong class="font-mono text-slate-900">{{ $trainingCertificate->expiry_date->format('d/m/Y') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Bottom Section: Balanced 3 Columns -->
            <div class="tc-bottom-grid font-en">

                <!-- Left: Instructor Signature -->
                <div class="text-center">
                    <div class="h-16 flex items-end justify-center pb-1.5">
                        @if($showEngSignImg)
                            <img src="{{ asset($rawEngSign) }}" alt="Instructor Signature" class="h-12 object-contain">
                        @else
                            <span class="font-serif italic text-2xl text-slate-800">{{ $trainingCertificate->instructor_name }}</span>
                        @endif
                    </div>
                    <div class="tc-sign-rule">
                        <span class="block text-xs sm:text-sm font-bold text-slate-900">Instructor Signature</span>
                        <span class="block text-[11px] font-semibold text-slate-500 mt-0.5">
                            {{ $showEngSignImg ? $trainingCertificate->instructor_name : 'Certified Instructor' }}
                        </span>
                    </div>
                </div>

                <!-- Center: QR Code & Serial -->
                <div class="text-center">
                    <div class="inline-block p-1.5 bg-white border border-slate-300 rounded-lg shadow-xs">
                        <img src="data:image/svg+xml;base64,{{ $qrCodeSvg }}" alt="QR Code" class="w-24 h-24 mx-auto">
                    </div>
                    <div class="mt-1.5">
                        <span class="block text-xs sm:text-sm font-black text-slate-900 font-mono tracking-wider">
                            Certificate # {{ $trainingCertificate->certificate_serial }}
                        </span>
                        <a href="{{ $verifyUrl }}" target="_blank" class="text-[10px] text-[#006837] hover:underline font-mono block mt-0.5">
                            safero-eg.com/certificate-verification
                        </a>
                    </div>
                </div>

                <!-- Right: Official Stamp & Training Manager -->
                <div class="text-center">
                    <div class="h-16 flex items-end justify-center gap-2.5 pb-1">
                        @if($showManagerSignImg)
                            <img src="{{ asset($rawManagerSign) }}" alt="Training Manager Signature" class="h-12 max-w-[130px] object-contain">
                        @else
                            <span class="font-serif italic text-xl text-slate-800">{{ $trainingCertificate->training_manager_name }}</span>
                        @endif
                        @if($hasStampFile)
                            <img src="{{ asset($certStampPath) }}" alt="Official Stamp" class="h-14 w-14 object-contain">
                        @elseif(! $showManagerSignImg)
                            <div class="border-2 border-[#0E4DA4] text-[#0E4DA4] rounded-lg px-2.5 py-1 text-center text-[10px] font-black uppercase tracking-wider bg-white shadow-2xs inline-block">
                                <div>SAFERO</div>
                                <div class="text-[8px]">Official Seal</div>
                            </div>
                        @endif
                    </div>
                    <div class="tc-sign-rule">
                        <span class="block text-xs sm:text-sm font-bold text-slate-900">Training Manager</span>
                        <span class="block text-[11px] font-semibold text-slate-500 mt-0.5">{{ $trainingCertificate->training_manager_name }}</span>
                    </div>
                </div>

            </div>

            <!-- Centered Accreditation Footer (Only shown when accreditation_text is not empty) -->
            @if(filled($trainingCertificate->accreditation_text))
                <div class="tc-accreditation font-en">
                    {!! nl2br(e($trainingCertificate->accreditation_text)) !!}
                </div>
            @endif

        </div>

    </div>

</div>
@endsection

