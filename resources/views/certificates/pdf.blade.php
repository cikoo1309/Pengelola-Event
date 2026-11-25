<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 24px;
        }

        body {
            margin: 0;
            background: #071323;
            color: #f4f8fc;
            font-family: DejaVu Sans, sans-serif;
        }

        .certificate {
            height: 680px;
            padding: 22px;
            border: 2px solid #ef233c;
            background: #0a1a2b;
        }

        .frame {
            height: 100%;
            border: 1px solid #27445f;
            padding: 24px 34px;
        }

        .topbar,
        .details,
        .footer {
            width: 100%;
            border-collapse: collapse;
        }

        .topbar td,
        .footer td {
            vertical-align: middle;
        }

        .brand-mark {
            width: 66px;
        }

        .mark {
            width: 52px;
            height: 52px;
            border: 2px solid #29d6c3;
            color: #29d6c3;
            font-size: 19px;
            font-weight: bold;
            line-height: 52px;
            text-align: center;
        }

        .eyebrow {
            color: #29d6c3;
            font-size: 8px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .brand-name {
            margin-top: 5px;
            color: #f4f8fc;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .status {
            color: #b6c7d8;
            font-size: 8px;
            letter-spacing: 1px;
            text-align: right;
        }

        .status strong {
            color: #29d6c3;
            font-size: 9px;
        }

        .signal {
            margin: 20px 0 24px;
            border-top: 1px solid #27445f;
            border-bottom: 1px solid #152c43;
            height: 6px;
        }

        .signal-accent {
            width: 88px;
            height: 3px;
            background: #ef233c;
        }

        .main {
            text-align: center;
        }

        .title {
            margin: 13px 0 7px;
            color: #f4f8fc;
            font-size: 32px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        .title-sub {
            color: #b6c7d8;
            font-size: 10px;
            letter-spacing: 3px;
        }

        .recipient-label {
            margin-top: 24px;
            color: #90a5bb;
            font-size: 11px;
        }

        .name {
            margin: 8px 0 12px;
            color: #29d6c3;
            font-size: 29px;
            font-weight: bold;
        }

        .description {
            margin: 0 auto;
            color: #d3deea;
            font-size: 11px;
            line-height: 1.8;
        }

        .event-panel {
            margin: 20px auto 0;
            padding: 12px 18px;
            border: 1px solid #27445f;
            background: #0d2238;
            text-align: center;
        }

        .event-label {
            color: #29d6c3;
            font-size: 8px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .event-title {
            margin-top: 5px;
            color: #ffffff;
            font-size: 16px;
            font-weight: bold;
        }

        .event-meta {
            margin-top: 5px;
            color: #a9bacb;
            font-size: 9px;
        }

        .footer {
            margin-top: 24px;
            border-top: 1px solid #27445f;
        }

        .footer td {
            padding-top: 12px;
        }

        .certificate-number {
            color: #f4f8fc;
            font-family: DejaVu Sans Mono, monospace;
            font-size: 10px;
        }

        .footer-label {
            margin-bottom: 4px;
            color: #758da5;
            font-size: 7px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .issuer {
            color: #cbd7e3;
            font-size: 9px;
        }

        .verify {
            width: 92px;
            text-align: right;
        }

        .verify img {
            width: 68px;
            height: 68px;
            padding: 4px;
            background: #ffffff;
        }

        .verify-label {
            margin-top: 3px;
            color: #29d6c3;
            font-size: 7px;
            font-weight: bold;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="frame">
            <table class="topbar">
                <tr>
                    <td class="brand-mark"><div class="mark">AI</div></td>
                    <td>
                        <div class="eyebrow">NEURAL NETWORK // EVENT TECHNOLOGY</div>
                        <div class="brand-name">NEXUSAI DIGITAL EVENTS</div>
                    </td>
                    <td class="status">
                        DIGITAL RECORD<br>
                        <strong>PARTICIPANT CERTIFICATE</strong>
                    </td>
                </tr>
            </table>

            <div class="signal"><div class="signal-accent"></div></div>

            <div class="main">
                <div class="eyebrow">HUMAN KNOWLEDGE / ARTIFICIAL INTELLIGENCE</div>
                <div class="title">SERTIFIKAT</div>
                <div class="title-sub">PARTISIPASI EVENT</div>
                <div class="recipient-label">Dianugerahkan kepada</div>
                <div class="name">{{ $registration->name }}</div>
                <p class="description">
                    Sebagai apresiasi atas partisipasi dalam berbagi wawasan dan mengembangkan inovasi
                    <br>bersama <strong>NEXUSAI DIGITAL EVENTS</strong>.
                </p>

                <div class="event-panel">
                    <div class="event-label">EVENT / PROGRAM</div>
                    <div class="event-title">{{ $registration->event->title }}</div>
                    <div class="event-meta">
                        {{ $registration->event->starts_at->locale('id')->translatedFormat('d F Y') }}
                        @if ($registration->event->venue)
                            &nbsp; // &nbsp; {{ $registration->event->venue }}
                        @endif
                    </div>
                </div>
            </div>

            <table class="footer">
                <tr>
                    <td>
                        <div class="footer-label">CERTIFICATE ID</div>
                        <div class="certificate-number">{{ $registration->certificate_number }}</div>
                    </td>
                    <td>
                        <div class="footer-label">ISSUED BY</div>
                        <div class="issuer">NEXUSAI Event Team</div>
                    </td>
                    <td class="verify">
                        <img src="{{ $verifyQrDataUri }}" alt="QR verifikasi">
                        <div class="verify-label">SCAN TO VERIFY</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
