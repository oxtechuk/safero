<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Training Certificate {{ $certificate->certificate_serial }} - Safero</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Poppins:wght@400;500;600;700;800&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Poppins', 'Cairo', system-ui, sans-serif;
            background-color: #f8fafc;
            margin: 0;
            padding: 12px;
        }
        .tc-embed-sheet {
            position: relative;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 18px;
            box-shadow: 0 12px 30px -12px rgba(15, 23, 42, 0.14);
            overflow: hidden;
            max-width: 940px;
            margin: 0 auto;
            padding: 28px 56px 22px 56px;
            color: #0f172a;
        }
        .tc-embed-frame {
            position: absolute;
            inset: 14px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            pointer-events: none;
            z-index: 1;
        }
        .tc-embed-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(30px, 4.6vw, 48px);
            font-weight: 900;
            color: #006837;
            letter-spacing: 0.16em;
            line-height: 1.05;
            text-transform: uppercase;
            margin: 2px 0 6px 0;
        }
        .tc-embed-subline {
            display: inline-block;
            width: 58px;
            height: 2px;
            background-color: #006837;
            vertical-align: middle;
        }
        .tc-embed-trainee {
            max-width: 620px;
            margin: 4px auto 14px auto;
            padding-bottom: 6px;
            border-bottom: 2px solid #0f172a;
        }
        .tc-embed-trainee h2 {
            font-size: clamp(22px, 3.2vw, 34px);
            font-weight: 800;
            color: #0f172a;
            margin: 0;
            line-height: 1.2;
        }
        .tc-embed-course {
            font-size: clamp(19px, 2.5vw, 28px);
            font-weight: 800;
            color: #006837;
            margin: 5px 0 12px 0;
            line-height: 1.25;
        }
        .tc-embed-dates {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 12px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 6px 20px;
            font-size: 13.5px;
            color: #1e293b;
        }
        .tc-embed-bottom {
            width: 88%;
            margin: 18px auto 0 auto;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            align-items: end;
            gap: 14px;
        }
        .tc-embed-rule {
            width: 175px;
            max-width: 100%;
            margin: 0 auto;
            border-top: 1.5px solid #1e293b;
            padding-top: 5px;
            text-align: center;
        }
        .tc-embed-accreditation {
            width: 74%;
            margin: 14px auto 0 auto;
            padding-top: 8px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 10.5px;
            color: #475569;
            line-height: 1.4;
        }
        @media (max-width: 700px) {
            .tc-embed-sheet {
                padding: 20px 16px;
            }
            .tc-embed-bottom {
                width: 100%;
                grid-template-columns: 1fr;
                gap: 18px;
            }
            .tc-embed-accreditation {
                width: 100%;
            }
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #ffffff;
                padding: 0;
            }
            .tc-embed-sheet {
                box-shadow: none;
                border: none;
            }
        }
    </style>
</head>
<body class="text-slate-900 antialiased" dir="ltr">

    @php
        $certLogoPath = ltrim((string) setting('logo_path', 'branding/safero_logo.jpg'), '/\\');
        $certStampPath = ltrim((string) setting('stamp_path', 'branding/stamp.svg'), '/\\');
        $hasStampFile = $certStampPath !== '' && file_exists(public_path($certStampPath));

        $rawEngSign = ltrim((string) setting('engineer_signature_path', ''), '/\\');
        $isDefaultFathySvg = $rawEngSign === '' || str_ends_with(strtolower($rawEngSign), 'eng_signature.svg');
        $showEngSignImg = $rawEngSign !== ''
            && file_exists(public_path($rawEngSign))
            && (! $isDefaultFathySvg || stripos((string) $certificate->instructor_name, 'fathy') !== false);
    @endphp

    <!-- Top Action Bar for WordPress Iframe -->
    <div class="no-print max-w-4xl mx-auto mb-3 p-2.5 bg-white border border-slate-200 rounded-xl flex items-center justify-between gap-3 text-xs shadow-xs">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full {{ $certificate->status === 'issued' ? 'bg-[#006837]' : 'bg-amber-500' }}"></span>
            <span class="font-bold text-[#006837] font-mono">Certificate #{{ $certificate->certificate_serial }}</span>
            @if($certificate->status === 'issued')
                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#ECFDF5] text-[#006837]">
                    Officially Verified &amp; Accredited
                </span>
            @endif
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('training-certificates.pdf', $certificate) }}" 
               target="_blank"
               class="px-3 py-1.5 rounded-lg bg-[#006837] hover:bg-[#00522c] text-white font-bold transition flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Download PDF</span>
            </a>
            <button type="button" 
                    onclick="window.print()"
                    class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-100 text-slate-700 font-semibold transition flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Print</span>
            </button>
        </div>
    </div>

    <!-- Official Certificate Canvas -->
    <div class="tc-embed-sheet">
        
        @if(setting('training_bg_path'))
            <img src="{{ asset(setting('training_bg_path')) }}" alt="Training Certificate Background"
                 class="absolute inset-0 w-full h-full object-fill pointer-events-none z-0">
        @else
            <div class="tc-embed-frame"></div>

            <!-- Background Shield Watermark Pattern -->
            <div class="absolute inset-0 opacity-[0.035] pointer-events-none flex items-center justify-center">
                <svg class="w-[400px] h-[400px]" viewBox="0 0 24 24" fill="#006837">
                    <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 2.18l7 3.12v4.7c0 4.54-3.14 8.78-7 9.87-3.86-1.09-7-5.33-7-9.87V6.3l7-3.12z"/>
                </svg>
            </div>

            <!-- Decorative Green/Gold Top Right Wave Accent -->
            <div class="absolute -top-1 -right-1 w-56 h-36 pointer-events-none overflow-hidden z-0">
                <svg viewBox="0 0 200 150" class="w-full h-full" preserveAspectRatio="none">
                    <path d="M 50 0 C 120 20, 150 70, 200 60 L 200 0 Z" fill="#FBB03B" opacity="0.9"/>
                    <path d="M 90 0 C 140 30, 160 80, 200 90 L 200 0 Z" fill="#006837"/>
                </svg>
            </div>

            <!-- Decorative Green/Gold Bottom Left Wave Accent -->
            <div class="absolute -bottom-1 -left-1 w-56 h-36 pointer-events-none overflow-hidden z-0">
                <svg viewBox="0 0 220 160" class="w-full h-full" preserveAspectRatio="none">
                    <path d="M 0 60 C 50 110, 130 120, 220 160 L 0 160 Z" fill="#FBB03B" opacity="0.85"/>
                    <path d="M 0 90 C 60 120, 120 135, 180 160 L 0 160 Z" fill="#006837"/>
                </svg>
            </div>

            <!-- Decorative Bottom Right Wave Accent -->
            <div class="absolute -bottom-1 -right-1 w-52 h-28 pointer-events-none overflow-hidden z-0">
                <svg viewBox="0 0 200 120" class="w-full h-full" preserveAspectRatio="none">
                    <path d="M 0 120 C 70 80, 130 110, 200 90 L 200 120 Z" fill="#006837"/>
                    <path d="M 40 120 C 100 95, 150 115, 200 105 L 200 120 Z" fill="#FBB03B"/>
                </svg>
            </div>
        @endif

        <div class="relative z-10">

            <!-- Top Header: Official Logo Only -->
            <div class="flex items-center">
                <img src="{{ asset($certLogoPath) }}" alt="Company Logo" class="h-16 sm:h-20 w-auto object-contain">
            </div>

            <!-- Certificate Main Body -->
            <div class="text-center mt-1">
                <h1 class="tc-embed-title">CERTIFICATE</h1>
                
                <div class="flex items-center justify-center gap-3 my-1.5">
                    <span class="tc-embed-subline"></span>
                    <span class="text-xs sm:text-sm font-bold text-[#006837] tracking-wide">This Certificate is Proudly Presented to</span>
                    <span class="tc-embed-subline"></span>
                </div>

                <!-- Certificate Holder -->
                <div class="tc-embed-trainee">
                    <h2>{{ $certificate->trainee_name }}</h2>
                </div>

                <p class="text-xs sm:text-sm text-slate-700 font-semibold">
                    Who has successfully completed the accredited training course
                </p>

                <!-- Program Title -->
                <h3 class="tc-embed-course">
                    {{ $certificate->program_title }}
                </h3>

                <!-- Dates -->
                <div class="mt-1">
                    <div class="tc-embed-dates">
                        <span>
                            <strong class="text-slate-600">Issue Date:</strong>
                            <strong class="font-mono text-slate-900">{{ $certificate->issue_date->format('d/m/Y') }}</strong>
                        </span>
                        @if($certificate->expiry_date)
                            <span class="text-slate-300 font-bold">&bull;</span>
                            <span>
                                <strong class="text-slate-600">Valid Until:</strong>
                                <strong class="font-mono text-slate-900">{{ $certificate->expiry_date->format('d/m/Y') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Bottom: Balanced 3 Columns -->
            <div class="tc-embed-bottom">

                <!-- Left: Instructor -->
                <div class="text-center">
                    <div class="h-14 flex items-end justify-center pb-1">
                        @if($showEngSignImg)
                            <img src="{{ asset($rawEngSign) }}" alt="Instructor Signature" class="h-10 object-contain">
                        @else
                            <span class="font-serif italic text-xl text-slate-800">{{ $certificate->instructor_name }}</span>
                        @endif
                    </div>
                    <div class="tc-embed-rule">
                        <span class="block text-xs font-bold text-slate-900">Instructor Signature</span>
                        <span class="block text-[10.5px] font-semibold text-slate-500 mt-0.5">
                            {{ $showEngSignImg ? $certificate->instructor_name : 'Certified Instructor' }}
                        </span>
                    </div>
                </div>

                <!-- Center: QR Code -->
                <div class="text-center">
                    <div class="inline-block p-1.5 bg-white border border-slate-300 rounded-lg shadow-2xs">
                        <img src="data:image/svg+xml;base64,{{ $qrCodeSvg }}" alt="QR Code" class="w-20 h-20 mx-auto">
                    </div>
                    <div class="mt-1">
                        <span class="block text-xs font-bold text-slate-900 font-mono">
                            Certificate # {{ $certificate->certificate_serial }}
                        </span>
                        <span class="text-[9.5px] text-[#006837] font-mono block">
                            safero-eg.com/certificate-verification
                        </span>
                    </div>
                </div>

                <!-- Right: Stamp & Training Manager -->
                <div class="text-center">
                    <div class="h-14 flex items-end justify-center pb-1">
                        @if($hasStampFile)
                            <img src="{{ asset($certStampPath) }}" alt="Official Stamp" class="h-14 w-14 object-contain">
                        @else
                            <div class="border border-[#0E4DA4] text-[#0E4DA4] rounded px-2 py-1 text-center text-[9px] font-black uppercase tracking-wider bg-white inline-block">
                                <div>SAFERO</div>
                                <div class="text-[7.5px]">Official Seal</div>
                            </div>
                        @endif
                    </div>
                    <div class="tc-embed-rule">
                        <span class="block text-xs font-bold text-slate-900">Training Manager</span>
                        <span class="block text-[10.5px] font-semibold text-slate-500 mt-0.5">{{ $certificate->training_manager_name }}</span>
                    </div>
                </div>

            </div>

            <!-- Centered Accreditation Footer -->
            <div class="tc-embed-accreditation">
                @if($certificate->hasCustomAccreditationText())
                    {!! nl2br(e($certificate->accreditation_text)) !!}
                @else
                    <strong class="text-slate-800">Safero Services &amp; Consultations is Accredited by:</strong>
                    Ministry of Industry &bull; Egyptian Organization for Standardization &amp; Quality (EOS)<br>
                    National Quality Institute &mdash; <strong class="text-[#006837]">NQIT 347/686</strong>
                @endif
            </div>

        </div>

    </div>

</body>
</html>
