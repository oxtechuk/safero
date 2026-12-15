<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Certificate {{ $certificate->certificate_serial }} - Safero</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }
        body {
            font-family: 'DejaVu Sans', 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #0f172a;
            margin: 0;
            padding: 26px 66px 20px 66px;
            background-color: #ffffff;
            position: relative;
            box-sizing: border-box;
        }

        /* Subtle Executive Inner Frame */
        .certificate-frame {
            position: fixed;
            top: 16px;
            left: 20px;
            right: 20px;
            bottom: 16px;
            border: 1px solid #e2e8f0;
            z-index: 0;
        }

        /* Top Right Corner Wave */
        .corner-top-right {
            position: fixed;
            top: 0;
            right: 0;
            width: 245px;
            height: 140px;
            z-index: 1;
        }

        /* Bottom Left Corner Wave */
        .corner-bottom-left {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 235px;
            height: 145px;
            z-index: 1;
        }

        /* Bottom Right Corner Wave */
        .corner-bottom-right {
            position: fixed;
            bottom: 0;
            right: 0;
            width: 235px;
            height: 110px;
            z-index: 1;
        }

        .content {
            position: relative;
            z-index: 10;
        }

        /* Header: Official Logo Only (No Repeated Company Text) */
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .logo-img {
            height: 74px;
            width: auto;
            vertical-align: middle;
        }

        /* Main Certificate Title */
        .main-title {
            text-align: center;
            font-size: 52px;
            font-weight: 900;
            color: #006837;
            letter-spacing: 8px;
            margin-top: 2px;
            margin-bottom: 6px;
            line-height: 1.05;
            text-transform: uppercase;
            font-family: Georgia, 'Times New Roman', serif;
        }

        .subtitle-bar {
            text-align: center;
            margin: 4px auto 14px auto;
        }
        .subtitle-line {
            display: inline-block;
            width: 68px;
            height: 2px;
            background-color: #006837;
            vertical-align: middle;
        }
        .subtitle-text {
            display: inline-block;
            font-size: 15.5px;
            font-weight: bold;
            color: #006837;
            margin: 0 14px;
            letter-spacing: 0.6px;
            vertical-align: middle;
        }

        /* Trainee Name */
        .trainee-wrapper {
            text-align: center;
            margin: 2px auto 14px auto;
            width: 68%;
            border-bottom: 2.5px solid #0f172a;
            padding-bottom: 6px;
        }
        .trainee-name {
            font-size: 35px;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: 0.4px;
            line-height: 1.18;
            margin: 0;
        }

        /* Course Statement & Title */
        .course-label {
            text-align: center;
            font-size: 15px;
            color: #334155;
            font-weight: 600;
            margin: 0 0 6px 0;
        }
        .course-title {
            text-align: center;
            font-size: 30px;
            font-weight: 900;
            color: #006837;
            margin: 0 0 14px 0;
            line-height: 1.2;
            letter-spacing: 0.4px;
        }

        /* Compact Centered Dates Strip */
        .dates-bar {
            text-align: center;
            margin: 0 auto 18px auto;
        }
        .dates-pill {
            display: inline-block;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 6px 22px;
            font-size: 14px;
            color: #1e293b;
        }
        .date-label {
            font-weight: bold;
            color: #475569;
        }
        .date-val {
            font-weight: 900;
            color: #0f172a;
            font-family: 'DejaVu Sans Mono', 'Courier New', monospace;
        }
        .date-sep {
            display: inline-block;
            margin: 0 18px;
            color: #94a3b8;
            font-weight: bold;
        }

        /* Bottom Section: 3 Balanced Columns Brought Inward */
        .bottom-table {
            width: 84%;
            margin: 6px auto 0 auto;
            border-collapse: collapse;
        }
        .col-instructor {
            width: 31%;
            vertical-align: bottom;
            text-align: center;
        }
        .col-qr {
            width: 38%;
            vertical-align: bottom;
            text-align: center;
        }
        .col-manager {
            width: 31%;
            vertical-align: bottom;
            text-align: center;
        }

        .sign-visual-area {
            height: 68px;
            text-align: center;
        }
        .sign-script-name {
            font-size: 22px;
            font-style: italic;
            font-family: Georgia, 'Times New Roman', serif;
            color: #1e293b;
            padding-top: 28px;
        }
        .sign-line {
            width: 185px;
            margin: 0 auto;
            border-top: 1.5px solid #1e293b;
            padding-top: 5px;
            text-align: center;
        }
        .sign-title {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
            display: block;
        }
        .sign-person {
            font-size: 11px;
            color: #475569;
            font-weight: bold;
            margin-top: 2px;
            display: block;
        }

        .qr-box {
            display: inline-block;
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            padding: 5px;
            border-radius: 6px;
        }
        .qr-img {
            width: 92px;
            height: 92px;
            display: block;
        }
        .cert-serial-text {
            font-size: 12.5px;
            font-weight: 900;
            color: #0f172a;
            margin-top: 5px;
            font-family: 'DejaVu Sans Mono', 'Courier New', monospace;
        }
        .cert-url-text {
            font-size: 9px;
            color: #006837;
            margin-top: 2px;
        }

        .stamp-box {
            display: inline-block;
            border: 2px solid #0E4DA4;
            color: #0E4DA4;
            padding: 5px 12px;
            border-radius: 6px;
            text-align: center;
            font-size: 9.5px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        /* Centered Accreditation Footer (Safe Zone Between Corner Waves) */
        .accreditation-footer {
            width: 66%;
            margin: 12px auto 0 auto;
            padding-top: 7px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 9.5px;
            color: #475569;
            line-height: 1.4;
        }
        .accreditation-title {
            font-weight: bold;
            color: #1e293b;
        }
        .accreditation-code {
            font-weight: 900;
            color: #006837;
            font-size: 10px;
        }
    </style>
</head>
<body>

    @if(!empty($trainingBgDataUri))
        <img src="{{ $trainingBgDataUri }}" alt="Training Certificate Background"
             style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 1;">
    @else
        <div class="certificate-frame"></div>

        <!-- Top Right Corner -->
        <div class="corner-top-right">
            <svg viewBox="0 0 200 130" width="245" height="140">
                <path d="M 40 0 C 110 20, 140 60, 200 50 L 200 0 Z" fill="#FBB03B"/>
                <path d="M 80 0 C 130 25, 150 70, 200 80 L 200 0 Z" fill="#006837"/>
            </svg>
        </div>

        <!-- Bottom Left Corner -->
        <div class="corner-bottom-left">
            <svg viewBox="0 0 220 150" width="235" height="145">
                <path d="M 0 55 C 50 95, 120 115, 220 150 L 0 150 Z" fill="#FBB03B"/>
                <path d="M 0 85 C 50 115, 110 130, 170 150 L 0 150 Z" fill="#006837"/>
            </svg>
        </div>

        <!-- Bottom Right Corner -->
        <div class="corner-bottom-right">
            <svg viewBox="0 0 200 100" width="235" height="110">
                <path d="M 0 100 C 60 70, 120 90, 200 70 L 200 100 Z" fill="#006837"/>
                <path d="M 30 100 C 90 80, 140 95, 200 85 L 200 100 Z" fill="#FBB03B"/>
            </svg>
        </div>
    @endif

    <div class="content">

        <!-- Top Header: Official Logo Only (No Duplicate Company Name) -->
        <table class="header-table">
            <tr>
                <td style="text-align: left;">
                    @if(!empty($logoDataUri))
                        <img src="{{ $logoDataUri }}" alt="Company Logo" class="logo-img">
                    @elseif(!empty($logoBase64))
                        <img src="data:image/jpeg;base64,{{ $logoBase64 }}" alt="Company Logo" class="logo-img">
                    @endif
                </td>
            </tr>
        </table>

        <!-- Certificate Heading -->
        <div class="main-title">CERTIFICATE</div>

        <div class="subtitle-bar">
            <span class="subtitle-line"></span>
            <span class="subtitle-text">This Certificate is Proudly Presented to</span>
            <span class="subtitle-line"></span>
        </div>

        <!-- Trainee Name -->
        <div class="trainee-wrapper">
            <div class="trainee-name">{{ arabic_pdf($certificate->trainee_name) }}</div>
        </div>

        <!-- Course Statement & Program Title -->
        <div class="course-label">Who has successfully completed the accredited training course</div>
        <div class="course-title">{{ arabic_pdf($certificate->program_title) }}</div>

        <!-- Dates Bar -->
        <div class="dates-bar">
            <div class="dates-pill">
                <span class="date-label">Issue Date:</span>
                <span class="date-val">{{ $certificate->issue_date->format('d/m/Y') }}</span>
                @if($certificate->expiry_date)
                    <span class="date-sep">&bull;</span>
                    <span class="date-label">Valid Until:</span>
                    <span class="date-val">{{ $certificate->expiry_date->format('d/m/Y') }}</span>
                @endif
            </div>
        </div>

        <!-- Bottom Signatures, QR Code & Official Stamp -->
        <table class="bottom-table">
            <tr>
                <!-- Left: Instructor Signature -->
                <td class="col-instructor">
                    <div class="sign-visual-area">
                        @if(!empty($engSignDataUri))
                            <div style="padding-top: 16px;">
                                <img src="{{ $engSignDataUri }}" style="max-height: 46px; max-width: 155px;" alt="Signature">
                            </div>
                        @elseif(!empty($engSignBase64))
                            <div style="padding-top: 16px;">
                                <img src="data:{{ $engSignMime ?? 'image/jpeg' }};base64,{{ $engSignBase64 }}" style="max-height: 46px; max-width: 155px;" alt="Signature">
                            </div>
                        @else
                            <div class="sign-script-name">{{ arabic_pdf($certificate->instructor_name) }}</div>
                        @endif
                    </div>
                    <div class="sign-line">
                        <span class="sign-title">Instructor Signature</span>
                        @if(!empty($engSignDataUri) || !empty($engSignBase64))
                            <span class="sign-person">{{ arabic_pdf($certificate->instructor_name) }}</span>
                        @else
                            <span class="sign-person">Certified Instructor</span>
                        @endif
                    </div>
                </td>

                <!-- Center: Dynamic QR Code & Serial -->
                <td class="col-qr">
                    <div class="qr-box">
                        <img src="data:image/svg+xml;base64,{{ $qrCodeSvg }}" alt="QR Code" class="qr-img">
                    </div>
                    <div class="cert-serial-text">Certificate # {{ $certificate->certificate_serial }}</div>
                    <div class="cert-url-text">safero-eg.com/certificate-verification</div>
                </td>

                <!-- Right: Official Stamp & Training Manager -->
                <td class="col-manager">
                    <div class="sign-visual-area">
                        @if(!empty($managerSignDataUri))
                            <img src="{{ $managerSignDataUri }}" style="max-height: 44px; max-width: 120px; display: inline-block; vertical-align: middle;" alt="Manager Signature">
                        @elseif(!empty($managerSignBase64))
                            <img src="data:{{ $managerSignMime ?? 'image/png' }};base64,{{ $managerSignBase64 }}" style="max-height: 44px; max-width: 120px; display: inline-block; vertical-align: middle;" alt="Manager Signature">
                        @else
                            <span class="sign-script-name" style="font-size: 14px; display: inline-block; vertical-align: middle; margin-right: 6px;">{{ arabic_pdf($certificate->training_manager_name) }}</span>
                        @endif
                        @if(!empty($stampDataUri))
                            <img src="{{ $stampDataUri }}" style="max-height: 60px; max-width: 80px; display: inline-block; vertical-align: middle;" alt="Stamp">
                        @elseif(!empty($stampBase64))
                            <img src="data:{{ $stampMime ?? 'image/jpeg' }};base64,{{ $stampBase64 }}" style="max-height: 60px; max-width: 80px; display: inline-block; vertical-align: middle;" alt="Stamp">
                        @elseif(empty($managerSignDataUri) && empty($managerSignBase64))
                            <div class="stamp-box">
                                <div style="font-style: italic; font-size: 10px;">{{ arabic_pdf($certificate->training_manager_name) }}</div>
                                <div style="border-top: 1px solid #0E4DA4; margin: 2px 0;"></div>
                                <div>SAFERO</div>
                                <div style="font-size: 7.5px;">Training Manager</div>
                            </div>
                        @endif
                    </div>
                    <div class="sign-line">
                        <span class="sign-title">Training Manager</span>
                        <span class="sign-person">{{ arabic_pdf($certificate->training_manager_name) }}</span>
                    </div>
                </td>
            </tr>
        </table>

        <!-- Centered Accreditation Footer (Only shown when accreditation_text is not empty) -->
        @if(filled($certificate->accreditation_text))
            <div class="accreditation-footer">
                {!! nl2br(e(arabic_pdf($certificate->accreditation_text))) !!}
            </div>
        @endif

    </div>

</body>
</html>
