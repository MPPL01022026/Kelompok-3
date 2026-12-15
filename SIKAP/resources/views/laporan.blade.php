
@extends('layouts.app')

@section('page_title', 'Laporan')

@section('content')
<style>
    .report-page {
        width: 100%;
        color: #26323A;
    }

    /* Header Laporan */
    .report-heading {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        overflow: hidden;
        margin-bottom: 25px;
        padding: 25px 28px;
        border-radius: 13px;
        background: linear-gradient(120deg, #24543D 0%, #326B4B 60%, #477C59 100%);
        box-shadow: 0 5px 16px rgba(36, 84, 61, .13);
    }

    .report-heading::before,
    .report-heading::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(255, 255, 255, .10);
        border-radius: 50%;
        pointer-events: none;
    }

    .report-heading::before {
        width: 230px;
        height: 230px;
        right: 65px;
        top: -145px;
    }

    .report-heading::after {
        width: 180px;
        height: 180px;
        right: -55px;
        bottom: -125px;
    }

    .report-heading-content {
        position: relative;
        z-index: 1;
        max-width: 620px;
    }

    .report-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 10px;
        color: #D4E7D8;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.3px;
        text-transform: uppercase;
    }

    .report-eyebrow span {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #A9D5A9;
        box-shadow: 0 0 8px rgba(169, 213, 169, .7);
    }

    .report-heading h1 {
        margin: 0 0 8px;
        color: #FFFFFF;
        font-size: 24px;
        font-weight: 700;
        letter-spacing: -.5px;
    }

    .report-heading p {
        max-width: 590px;
        margin: 0;
        color: #E0ECE2;
        font-size: 13px;
        line-height: 1.7;
    }

    .report-heading-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 66px;
        height: 66px;
        border: 1px solid rgba(255, 255, 255, .22);
        border-radius: 16px;
        background: rgba(255, 255, 255, .12);
        color: #FFFFFF;
        backdrop-filter: blur(5px);
    }

    .report-heading-icon svg {
        width: 32px;
        height: 32px;
    }

    /* Bagian Daftar Laporan */
    .report-section {
        margin-bottom: 13px;
    }

    .report-section-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 13px;
    }

    .report-section-title h2 {
        margin: 0;
        color: #26323A;
        font-size: 15px;
        font-weight: 700;
    }

    .report-section-title p {
        margin: 4px 0 0;
        color: #89958C;
        font-size: 12px;
    }

    .report-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    /* Kartu Laporan */
    .report-card {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        overflow: hidden;
        padding: 15px 18px;
        border: 1px solid #E7ECE7;
        border-radius: 10px;
        background: #FFFFFF;
        transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
    }

    .report-card::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 3px;
        background: #6E9B78;
        opacity: .8;
        transition: background .2s ease;
    }

    .report-card:hover {
        transform: translateY(-2px);
        border-color: #C9D9CC;
        box-shadow: 0 5px 15px rgba(36, 84, 61, .07);
    }

    .report-card:hover::before {
        background: #24543D;
    }

    /* Informasi Tanggal */
    .report-info {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .report-date-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 39px;
        height: 39px;
        border-radius: 9px;
        background: #EFF5EF;
        color: #477653;
    }

    .report-date-icon svg {
        width: 19px;
        height: 19px;
    }

    .report-date {
        margin-bottom: 5px;
        color: #26323A;
        font-size: 14px;
        font-weight: 700;
    }

    .report-meta {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #89958C;
        font-size: 11px;
    }

    .report-count {
        display: inline-flex;
        align-items: center;
        padding: 4px 8px;
        border-radius: 5px;
        background: #EDF5EE;
        color: #386747;
        font-size: 11px;
        font-weight: 700;
    }

    /* Form Unduh */
    .report-action {
        flex-shrink: 0;
    }

    .report-form {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .report-form input {
        box-sizing: border-box;
        width: 225px;
        height: 36px;
        padding: 0 11px;
        border: 1px solid #E0E7E0;
        border-radius: 7px;
        outline: none;
        background: #FBFCFB;
        color: #26323A;
        font-family: inherit;
        font-size: 12px;
        transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
    }

    .report-form input::placeholder {
        color: #A0AAA2;
    }

    .report-form input:focus {
        border-color: #6D9876;
        background: #FFFFFF;
        box-shadow: 0 0 0 3px rgba(36, 84, 61, .08);
    }

    .report-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 36px;
        padding: 0 14px;
        border: 1px solid #24543D;
        border-radius: 7px;
        background: #24543D;
        color: #FFFFFF;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        cursor: pointer;
        transition: background .2s ease, box-shadow .2s ease, transform .2s ease;
    }

    .report-button:hover {
        transform: translateY(-1px);
        background: #1C4330;
        box-shadow: 0 3px 8px rgba(36, 84, 61, .18);
    }

    .report-button:active {
        transform: translateY(0);
    }

    .report-button svg {
        width: 15px;
        height: 15px;
    }

    /* Pesan Kesalahan */
    .report-error {
        margin-bottom: 14px;
        padding: 11px 13px;
        border: 1px solid #F2D5D2;
        border-radius: 8px;
        background: #FFF7F6;
        color: #B42318;
        font-size: 12px;
    }

    /* Kondisi Kosong */
    .report-empty {
        padding: 38px 20px;
        border: 1px dashed #D7E2D8;
        border-radius: 11px;
        background: #FFFFFF;
        text-align: center;
        color: #849087;
        font-size: 13px;
    }

    .report-empty svg {
        width: 32px;
        height: 32px;
        margin-bottom: 10px;
        color: #8DA994;
    }

    .report-empty p {
        margin: 0;
    }

    /* Responsif */
    @media (max-width: 760px) {
        .report-heading {
            padding: 21px;
        }

        .report-heading-icon {
            width: 52px;
            height: 52px;
        }

        .report-card {
            align-items: flex-start;
            flex-direction: column;
            gap: 13px;
            padding: 14px;
        }

        .report-action,
        .report-form {
            width: 100%;
        }

        .report-form input {
            flex: 1;
            min-width: 0;
            width: auto;
        }
    }

    @media (max-width: 480px) {
        .report-heading {
            padding: 19px;
        }

        .report-heading h1 {
            font-size: 21px;
        }

        .report-heading-icon {
            display: none;
        }

        .report-form {
            align-items: stretch;
            flex-direction: column;
        }

        .report-form input,
        .report-button {
            width: 100%;
        }

        .report-section-title {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    /* =========================================================
       SIKAP REPORT — Dashboard visual language & motion layer
       ========================================================= */
    .report-page{
        --report-green:#24543D;
        --report-deep:#193F2D;
        --report-sage:#A9BDA9;
        --report-mint:#A9E3BA;
        --report-text:#26323A;
        --report-muted:#829087;
        --report-line:#E2EAE2;
        font-family:Inter, sans-serif;
        font-size:12px;
        display:flex;
        flex-direction:column;
        gap:15px;
    }

    @keyframes reportWelcomeIn{
        from{opacity:0;transform:translateY(9px)}
        to{opacity:1;transform:translateY(0)}
    }
    @keyframes reportCardIn{
        from{opacity:0;transform:translateY(12px) scale(.992)}
        to{opacity:1;transform:translateY(0) scale(1)}
    }
    @keyframes reportIconIn{
        from{opacity:0;transform:scale(.82) rotate(-7deg)}
        to{opacity:1;transform:scale(1) rotate(0)}
    }

    .report-heading{
        min-height:112px;
        margin:0;
        padding:20px 23px;
        border:1px solid rgba(173,220,188,.24);
        border-radius:12px;
        background:
            radial-gradient(circle at 88% 18%,rgba(139,224,176,.16),transparent 25%),
            linear-gradient(112deg,#193F2D 0%,#24543D 58%,#1D4934 100%);
        box-shadow:0 6px 18px rgba(25,63,45,.13);
        animation:reportWelcomeIn .55s ease both;
    }
    .report-heading:before{
        left:0;top:0;bottom:0;width:4px;
        border:0;border-radius:0;
        background:linear-gradient(180deg,#D2F4DE,#78C99A);
    }
    .report-heading:after{
        content:"PSC";
        width:auto;height:auto;
        right:24px;top:50%;bottom:auto;
        transform:translateY(-50%);
        border:0;border-radius:0;
        color:rgba(221,248,229,.12);
        font-size:54px;font-weight:900;font-style:italic;
        letter-spacing:-4px;opacity:1;
    }
    .report-eyebrow{
        gap:8px;margin-bottom:8px;color:#BCEBCC;
        font-size:9px;letter-spacing:1.35px;
    }
    .report-eyebrow span{
        width:19px;height:2px;border-radius:2px;
        background:#91D9A9;box-shadow:0 0 9px rgba(145,217,169,.5);
    }
    .report-heading h1{
        margin:0 0 6px;color:#F5FBF7;font-size:22px;
        line-height:1.22;font-weight:800;letter-spacing:-.7px;
    }
    .report-heading p{
        max-width:560px;color:#C1D8C9;font-size:11px;line-height:1.55;
    }
    .report-heading-icon{
        width:58px;height:58px;border-radius:13px;
        border:1px solid rgba(218,245,226,.22);
        background:rgba(230,250,237,.12);
        color:#DDF8E5;
        box-shadow:0 5px 16px rgba(8,28,17,.12);
        animation:reportIconIn .65s .12s ease both;
    }
    .report-heading-icon svg{width:27px;height:27px}

    .report-section{margin:0}
    .report-section-title{
        margin:0 0 9px;
        padding:0 1px;
    }
    .report-section-title h2{
        color:#234B36;font-size:12px;font-weight:800;
        letter-spacing:-.2px;
    }
    .report-section-title p{
        margin-top:3px;color:#7C8B80;font-size:9px;
    }
    .report-section-title h2:before{
        content:"";display:inline-block;width:3px;height:12px;
        margin-right:7px;border-radius:4px;vertical-align:-2px;
        background:linear-gradient(180deg,#78D9A0,#24543D);
    }

    .report-list{gap:9px}
    .report-card{
        padding:12px 14px 12px 16px;
        border:1px solid #DFEAE1;
        border-radius:11px;
        background:linear-gradient(115deg,#FFFFFF 0%,#F8FBF8 100%);
        box-shadow:0 3px 10px rgba(35,74,53,.045);
        animation:reportCardIn .48s ease both;
        transition:transform .22s ease,box-shadow .22s ease,border-color .22s ease,background .22s ease;
    }
    .report-card:nth-child(1){animation-delay:.04s}
    .report-card:nth-child(2){animation-delay:.09s}
    .report-card:nth-child(3){animation-delay:.14s}
    .report-card:nth-child(4){animation-delay:.19s}
    .report-card:nth-child(5){animation-delay:.24s}
    .report-card:nth-child(6){animation-delay:.29s}
    .report-card:nth-child(n+7){animation-delay:.32s}
    .report-card:before{
        width:3px;opacity:1;
        background:linear-gradient(180deg,#8BE0B0,#2C8052);
    }
    .report-card:hover{
        transform:translateY(-3px);
        border-color:#BBD8C3;
        background:linear-gradient(115deg,#FFFFFF 0%,#F1F8F2 100%);
        box-shadow:0 9px 22px rgba(25,63,45,.10);
    }
    .report-card:hover:before{background:linear-gradient(180deg,#B8F2CE,#28734D)}
    .report-info{gap:11px}
    .report-date-icon{
        width:38px;height:38px;border-radius:10px;
        background:linear-gradient(145deg,#E3F5E9,#D2EBDD);
        color:#28734D;
        border:1px solid #D1E9D8;
        box-shadow:0 2px 7px rgba(40,115,77,.07);
        transition:transform .22s ease,box-shadow .22s ease;
    }
    .report-card:hover .report-date-icon{
        transform:translateY(-2px) rotate(-4deg);
        box-shadow:0 5px 11px rgba(40,115,77,.13);
    }
    .report-date-icon svg{width:18px;height:18px}
    .report-date{
        margin-bottom:4px;color:#263A30;
        font-size:12px;font-weight:800;letter-spacing:-.15px;
    }
    .report-meta{gap:6px;color:#829087;font-size:9px}
    .report-count{
        padding:4px 8px;border-radius:6px;
        color:#198451;
        background:#E3F7EC;
        border:1px solid #D1F0DD;
        font-size:9px;font-weight:800;
    }
    .report-action{min-width:0}
    .report-form{gap:7px}
    .report-form input{
        width:220px;height:34px;padding:0 10px;
        border:1px solid #DFE9E0;border-radius:7px;
        background:#F9FBF9;color:#26323A;
        font-size:10px;
        transition:border-color .2s ease,box-shadow .2s ease,background .2s ease;
    }
    .report-form input::placeholder{color:#98A69B}
    .report-form input:focus{
        border-color:#78AD87;background:#fff;
        box-shadow:0 0 0 3px rgba(36,84,61,.09);
    }
    .report-button{
        height:34px;padding:0 12px;gap:7px;
        border:1px solid #24543D;border-radius:7px;
        background:linear-gradient(135deg,#24543D 0%,#32714D 100%);
        color:#F5FBF7;font-size:10px;font-weight:750;
        box-shadow:0 3px 8px rgba(36,84,61,.12);
        transition:transform .2s ease,box-shadow .2s ease,filter .2s ease;
    }
    .report-button:hover{
        transform:translateY(-2px);
        background:linear-gradient(135deg,#193F2D 0%,#24543D 100%);
        box-shadow:0 7px 14px rgba(25,63,45,.2);
        filter:brightness(1.04);
    }
    .report-button:active{transform:translateY(0) scale(.98)}
    .report-button svg{width:14px;height:14px}

    .report-error{
        margin:0;padding:10px 12px;
        border:1px solid #F2C9C5;border-left:3px solid #D9785E;
        border-radius:8px;background:linear-gradient(110deg,#FFF3F1,#FFFAF9);
        color:#B5473B;font-size:11px;
        animation:reportWelcomeIn .35s ease both;
    }
    .report-empty{
        padding:30px 20px;border:1px dashed #BFD6C4;
        border-radius:11px;
        background:radial-gradient(circle at 50% 0%,#EFF8F1 0%,#FFFFFF 72%);
        color:#7B8C80;font-size:11px;
        animation:reportWelcomeIn .5s ease both;
    }
    .report-empty svg{
        width:30px;height:30px;margin-bottom:9px;
        color:#5B9870;
    }
    .report-empty p{margin:0}
    @media(max-width:760px){
        .report-heading{min-height:100px;padding:16px 17px}
        .report-heading h1{font-size:18px}
        .report-heading p{max-width:85%;font-size:10px}
        .report-heading-icon{width:48px;height:48px}
        .report-card{padding:12px}
        .report-date{font-size:11px}
    }
    @media(max-width:480px){
        .report-heading{padding:15px}
        .report-heading:after{right:12px;font-size:39px}
        .report-heading-icon{display:none}
        .report-heading p{max-width:100%}
        .report-form{flex-direction:column;align-items:stretch}
        .report-form input,.report-button{width:100%}
        .report-section-title{align-items:flex-start;flex-direction:column}
    }
    @media(prefers-reduced-motion:reduce){
        .report-page *, .report-page *:before, .report-page *:after{
            animation-duration:.01ms!important;animation-iteration-count:1!important;
            scroll-behavior:auto!important;transition-duration:.01ms!important;
        }
    }


    /* Penyempurnaan: kartu riwayat hijau dan tombol PDF merah */
    .report-card{
        border:1px solid #326B4B;
        background:linear-gradient(112deg,#193F2D 0%,#24543D 58%,#326B4B 100%);
        box-shadow:0 4px 13px rgba(25,63,45,.16);
    }
    .report-card:before{
        width:4px;
        background:linear-gradient(180deg,#D2F4DE 0%,#78C99A 100%);
    }
    .report-card:hover{
        border-color:#5A9870;
        background:linear-gradient(112deg,#214B35 0%,#2B6042 58%,#39734F 100%);
        box-shadow:0 9px 22px rgba(25,63,45,.22);
    }
    .report-date{color:#F5FBF7}
    .report-meta{color:#C1D8C9}
    .report-date-icon{
        background:linear-gradient(145deg,#D2EED9,#BFE2C9);
        border-color:#B9DCC2;
        color:#24543D;
    }
    .report-count{
        color:#1F6840;
        background:#D8F0DF;
        border-color:#BFE3C9;
    }
    .report-button{
        border-color:#C93636;
        background:linear-gradient(135deg,#D94343 0%,#B9232D 100%);
        color:#FFFFFF;
        box-shadow:0 3px 9px rgba(185,35,45,.16);
    }
    .report-button:hover{
        background:linear-gradient(135deg,#B9232D 0%,#991B24 100%);
        box-shadow:0 7px 15px rgba(153,27,36,.23);
        filter:brightness(1.04);
    }
    .report-button svg{
        width:16px;
        height:16px;
        flex-shrink:0;
    }

</style>

<div class="report-page">

    {{-- Header Laporan --}}
    <div class="report-heading">
        <div class="report-heading-content">
            <div class="report-eyebrow">
                <span></span>
                PUSAT LAPORAN PSC COFFEE
            </div>

            <h1>Laporan</h1>

            <p>
                Kelola dan pantau riwayat penjualan serta aktivitas operasional PSC Coffee.
                Pilih tanggal operasional untuk mengunduh laporan transaksi dan rekap keuangan
                dalam format PDF.
            </p>
        </div>

        <div class="report-heading-icon">
            <svg viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.6"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <path d="M14 2v6h6"/>
                <path d="M8 13h8"/>
                <path d="M8 17h8"/>
                <path d="M8 9h2"/>
            </svg>
        </div>
    </div>

    {{-- Validasi --}}
    @if ($errors->has('staff_names'))
        <div class="report-error">
            {{ $errors->first('staff_names') }}
        </div>
    @endif

    {{-- Judul Daftar --}}
    <div class="report-section">
        <div class="report-section-title">
            <div>
                <h2>Riwayat Laporan Operasional</h2>
                <p>Pilih periode laporan dan masukkan nama karyawan yang bertugas.</p>
            </div>
        </div>
    </div>

    {{-- Daftar Laporan --}}
    <div class="report-list">
        @forelse ($days as $day)

            <div class="report-card">

                {{-- Informasi Tanggal --}}
                <div class="report-info">
                    <div class="report-date-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path d="M16 3v4M8 3v4M3 10h18"/>
                        </svg>
                    </div>

                    <div>
                        <div class="report-date">
                            {{ $day->work_date->locale('id')->translatedFormat('l, d F Y') }}
                        </div>

                        <div class="report-meta">
                            <span class="report-count">
                                {{ $day->orders_count }} pesanan
                            </span>
                            <span>tercatat</span>
                        </div>
                    </div>
                </div>

                {{-- Form Unduh PDF --}}
                <div class="report-action">
                    <form
                        class="report-form"
                        method="POST"
                        action="{{ route('laporan.pdf', $day->id) }}"
                    >
                        @csrf

                        <input
                            type="text"
                            name="staff_names"
                            value="{{ old('staff_names') }}"
                            placeholder="Nama karyawan (pisahkan koma)"
                            aria-label="Nama karyawan yang bertugas"
                            required
                        >

                        <button type="submit" class="report-button">
                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="M6 2.8h8l4 4V21a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 6 21V2.8Z"/>
                                <path d="M14 2.8v4.5h4"/>
                                <path d="M8.2 12.2h7.6"/>
                                <text x="12" y="18.2" text-anchor="middle"
                                    fill="currentColor" stroke="none"
                                    font-size="5.2" font-weight="800"
                                    font-family="Arial, sans-serif">PDF</text>
                            </svg>
                            Unduh PDF
                        </button>
                    </form>
                </div>

            </div>

        @empty

            <div class="report-empty">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path d="M16 3v4M8 3v4M3 10h18"/>
                    <path d="M9 15h6"/>
                </svg>
                <p>Belum ada hari operasional yang tercatat.</p>
            </div>

        @endforelse
    </div>

</div>
@endsection
