@extends('layouts.app')

@section('page_title', 'Dashboard')

@section('content')
<style>
    .dash{
        --green:#24543D;--green-dark:#193F2D;--sage:#A9BDA9;
        --text:#26323A;--muted:#829087;--line:#E8EDE6;--soft:#F5F7F3;
        display:flex;flex-direction:column;gap:15px;color:var(--text);
        font-family:Inter, sans-serif;font-size:12px;
    }
    .dash *{box-sizing:border-box}
    .dash-header{position:relative;display:flex;align-items:center;justify-content:space-between;gap:12px;overflow:hidden;padding:17px 20px;border:1px solid #E3EBE2;border-radius:12px;background:linear-gradient(105deg,#F1F6F0 0%,#FAFBF8 58%,#EAF2E9 100%);animation:welcomeIn .55s ease both}
    .dash-header:after{content:"☕";position:absolute;right:24px;top:50%;transform:translateY(-50%) rotate(-12deg);font-size:48px;opacity:.13;pointer-events:none}
    .dash-welcome-copy{position:relative;z-index:1}
    .dash-welcome-kicker{display:inline-flex;align-items:center;gap:6px;margin-bottom:6px;color:var(--green);font-size:9px;font-weight:800;letter-spacing:1.15px;text-transform:uppercase}
    .dash-welcome-kicker:before{content:"";width:16px;height:2px;border-radius:2px;background:#7D9C7F}
    .dash-header h1{font-size:21px;line-height:1.25;font-weight:800;letter-spacing:-.65px;margin:0 0 5px;color:#203D2D}
    .dash-header h1 span{color:#64866A}
    .dash-header p{font-size:11px;color:#68796D;margin:0;line-height:1.5}
    @keyframes welcomeIn{from{opacity:0;transform:translateY(7px)}to{opacity:1;transform:translateY(0)}}
    .dash-filter{display:flex;align-items:center;justify-content:flex-end;gap:7px;padding:0;background:transparent;border:0}
    .dash-filter-title,.dash-filter-sub{display:none}
    .dash-filter-fields{display:flex;align-items:center;gap:6px}
    .dash-filter label{display:flex;align-items:center;gap:5px;font-size:9px;font-weight:650;color:var(--muted)}
    .dash-filter select{height:29px;min-width:96px;padding:0 25px 0 8px;border:1px solid var(--line);border-radius:6px;background:#fff;color:var(--text);font:inherit;font-size:10px}
    .dash-filter button{height:29px;padding:0 10px;border:1px solid var(--green);border-radius:6px;background:var(--green);color:#fff;font-size:10px;font-weight:650;cursor:pointer}
    .dash-period-row{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:8px 10px;background:#fff;border:1px solid var(--line);border-radius:8px}
    .dash-period-label{font-size:10px;font-weight:750;color:var(--text);white-space:nowrap}
    .dash-section-title{display:flex;align-items:end;justify-content:space-between;margin:0 0 8px}
    .dash-section-title h2{font-size:12px;font-weight:800;margin:0}
    .dash-section-title p{font-size:9px;color:var(--muted);margin:3px 0 0}
    .dash-kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:9px}
    .dash-card{--card-accent:#347653;--card-tint:#EFF7F1;--card-glow:rgba(52,118,83,.10);position:relative;isolation:isolate;overflow:hidden;min-width:0;padding:10px 12px 9px;background:linear-gradient(145deg,#fff 0%,var(--card-tint) 150%);border:1px solid color-mix(in srgb,var(--card-accent) 17%,#fff);border-radius:11px;box-shadow:0 2px 7px rgba(35,57,43,.035);transition:transform .22s ease,box-shadow .22s ease,border-color .22s ease}
    .dash-card:before{content:"";position:absolute;z-index:-1;width:105px;height:105px;right:-38px;bottom:-48px;border-radius:50%;background:var(--card-glow);transition:transform .3s ease}
    .dash-card:after{content:"";position:absolute;left:0;top:0;width:100%;height:2px;background:linear-gradient(90deg,var(--card-accent),color-mix(in srgb,var(--card-accent) 15%,white));opacity:.9}
    .dash-card:hover{transform:translateY(-3px);border-color:color-mix(in srgb,var(--card-accent) 38%,#fff);box-shadow:0 9px 20px rgba(35,57,43,.09)}
    .dash-card:hover:before{transform:scale(1.35)}
    .dash-card.sales{--card-accent:#28734D;--card-tint:#F0F8F1;--card-glow:rgba(40,115,77,.13)}
    .dash-card.expense{--card-accent:#C17A28;--card-tint:#FFF8EE;--card-glow:rgba(193,122,40,.14)}
    .dash-card.cash{--card-accent:#397FA0;--card-tint:#F0F7FB;--card-glow:rgba(57,127,160,.13)}
    .dash-card.qris{--card-accent:#7562B5;--card-tint:#F6F3FC;--card-glow:rgba(117,98,181,.14)}
    .dash-card-top{display:flex;align-items:center;justify-content:space-between;gap:6px;margin-bottom:6px}
    .dash-card-label{font-size:8px;letter-spacing:.55px;font-weight:800;color:color-mix(in srgb,var(--card-accent) 78%,#536158)}
    .dash-icon{width:26px;height:26px;border-radius:8px;display:grid;place-items:center;background:color-mix(in srgb,var(--card-accent) 12%,white);color:var(--card-accent);flex:none;transition:transform .22s ease,background .22s ease}
    .dash-card:hover .dash-icon{transform:translateY(-2px) rotate(-5deg);background:color-mix(in srgb,var(--card-accent) 18%,white)}
    .dash-icon.orange{background:#FFF0D9;color:#B87523}
    .dash-icon.blue{background:#E5F1F8;color:#397FA0}
    .dash-card.qris .dash-icon{background:#EEE9FA;color:#7562B5}
    .dash-icon svg{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
    .dash-value{font-size:clamp(15px,1.5vw,19px);font-weight:850;letter-spacing:-.55px;white-space:nowrap;color:#263A30}
    .dash-description{font-size:9px;color:#78867C;margin-top:3px}
    .dash-period{display:inline-flex;align-items:center;font-size:8px;font-weight:700;letter-spacing:.15px;color:var(--card-accent);background:color-mix(in srgb,var(--card-accent) 8%,white);border-radius:20px;padding:2px 6px;margin-top:5px}
    .dash-chart-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
    .dash-panel{min-width:0;position:relative;overflow:hidden;background:linear-gradient(145deg,#172B35 0%,#203C43 58%,#18332F 100%);border:1px solid rgba(125,190,166,.20);border-radius:11px;padding:13px 14px 12px;box-shadow:0 5px 16px rgba(23,43,53,.10);transition:transform .22s ease,box-shadow .22s ease}
    .dash-panel:before{content:"";position:absolute;right:-42px;top:-55px;width:145px;height:145px;border-radius:50%;background:rgba(91,208,164,.08);filter:blur(2px);pointer-events:none}
    .dash-panel:hover{transform:translateY(-2px);box-shadow:0 10px 24px rgba(23,43,53,.16)}
    .dash-panel.wide{grid-column:1/-1}
    .dash-panel h3{position:relative;color:#F2FAF6;font-size:11px;font-weight:800;margin:0 0 3px;letter-spacing:.1px}
    .dash-panel p{position:relative;color:#A8BDB7;font-size:9px;margin:0 0 9px}
    .dash-chart{height:158px;position:relative}
    .dash-panel.wide .dash-chart{height:170px}
    .dash-panel canvas{position:relative;z-index:1}
    .dash-menu-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
    .dash-menu-panel{min-width:0;position:relative;overflow:hidden;background:linear-gradient(150deg,#FFFFFF 0%,#F8FBF8 100%);border:1px solid #E3ECE5;border-radius:11px;padding:13px 14px 12px;box-shadow:0 4px 14px rgba(35,74,53,.055);transition:transform .2s ease,box-shadow .2s ease}
    .dash-menu-panel:hover{transform:translateY(-2px);box-shadow:0 9px 22px rgba(35,74,53,.11)}
    .dash-menu-panel.top{border-top:3px solid #31B77A}
    .dash-menu-panel.low{border-top:3px solid #E6A04D}
    .dash-menu-head{display:flex;align-items:flex-start;justify-content:space-between;gap:8px;margin-bottom:10px}
    .dash-menu-head h3{font-size:11px;font-weight:800;color:#263B31;margin:0 0 3px}
    .dash-menu-head p{font-size:9px;color:#849188;margin:0}
    .dash-menu-tag{flex:none;padding:4px 7px;border-radius:20px;font-size:8px;font-weight:800;letter-spacing:.35px}
    .dash-menu-panel.top .dash-menu-tag{background:#E3F7EC;color:#198451}
    .dash-menu-panel.low .dash-menu-tag{background:#FFF1DF;color:#B66A1E}
    .dash-menu-list{display:flex;flex-direction:column;gap:7px}
    .dash-menu-item{display:grid;grid-template-columns:22px minmax(0,1fr) auto;align-items:center;gap:8px;padding:7px 8px;border-radius:7px;background:#F4F7F4;transition:background .18s ease,transform .18s ease}
    .dash-menu-item:hover{background:#EAF4ED;transform:translateX(2px)}
    .dash-menu-panel.low .dash-menu-item:hover{background:#FFF4E8}
    .dash-menu-rank{display:flex;align-items:center;justify-content:center;width:21px;height:21px;border-radius:6px;background:#E4F4EA;color:#278454;font-size:9px;font-weight:800}
    .dash-menu-panel.low .dash-menu-rank{background:#FFF0DD;color:#B8732C}
    .dash-menu-item:first-child .dash-menu-rank{background:#D7F3E3;color:#087B47}
    .dash-menu-info{min-width:0}
    .dash-menu-name{display:block;font-size:10px;font-weight:750;color:#304238;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .dash-menu-track{height:4px;margin-top:5px;border-radius:10px;background:#E2EAE4;overflow:hidden}
    .dash-menu-fill{height:100%;width:var(--menu-progress,0%);border-radius:10px;background:linear-gradient(90deg,#37C783,#78DDAA);transition:width .65s ease}
    .dash-menu-panel.low .dash-menu-fill{background:linear-gradient(90deg,#F0B45D,#E9894F)}
    .dash-menu-count{font-size:9px;font-weight:800;color:#4F6658;white-space:nowrap;padding:4px 6px;border-radius:5px;background:#E8F3EB}
    .dash-menu-panel.low .dash-menu-count{background:#FFF0DF;color:#A96A2D}
    .dash-empty{padding:12px;text-align:center;background:#F4F7F4;border-radius:7px;color:#849188;font-size:10px}
    .dash-footer{text-align:right;color:#9AA49C;font-size:9px;padding-top:1px}
    @media(max-width:900px){.dash-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}}
    @media(max-width:650px){
        .dash-menu-grid{grid-template-columns:1fr}
        .dash{gap:12px}.dash-header{align-items:flex-start;padding:14px 15px}.dash-header h1{font-size:17px}.dash-header:after{right:12px;font-size:38px}
        .dash-filter{align-items:flex-start;flex-direction:column}
        .dash-period-row{padding:7px 8px}.dash-period-label{font-size:9px}
        .dash-filter-fields{width:auto}.dash-filter label{flex:0}
        .dash-filter select{width:auto;min-width:86px}.dash-chart-grid,.dash-menu-grid{grid-template-columns:1fr}
        .dash-panel.wide{grid-column:auto}.dash-chart{height:145px}
    }
    @media(max-width:390px){.dash-kpis{grid-template-columns:1fr 1fr}.dash-value{font-size:14px}}

    /* Unified PSC Coffee investor dashboard theme */
    .dash{
        --green:#24543D;--green-dark:#193F2D;--sage:#A9BDA9;
        --text:#26323A;--muted:#829087;--line:#E2EAE2;--soft:#F5F7F3;
    }
    .dash-section-title h2{color:#234B36;letter-spacing:-.2px}
    .dash-section-title p{color:#7C8B80}

    /* KPI cards: one cohesive forest-green palette, differentiated by subtle green tones */
    .dash-card{
        --card-accent:#A7E6C2;
        --card-tint:#24543D;
        --card-glow:rgba(167,230,194,.16);
        padding:12px 13px 11px;
        color:#F5FBF7;
        background:linear-gradient(145deg,#193F2D 0%,#24543D 58%,#2D6549 100%);
        border:1px solid rgba(176,225,192,.22);
        border-radius:12px;
        box-shadow:0 5px 15px rgba(25,63,45,.12);
    }
    .dash-card:before{background:var(--card-glow);width:125px;height:125px;right:-44px;bottom:-60px}
    .dash-card:after{height:3px;background:linear-gradient(90deg,#8BE0B0,#D2F4DE);opacity:.95}
    .dash-card:hover{border-color:rgba(190,241,207,.58);box-shadow:0 11px 24px rgba(25,63,45,.19)}
    .dash-card.sales{--card-accent:#B8F2CE;--card-glow:rgba(134,231,174,.18)}
    .dash-card.expense{--card-accent:#E5D6A6;--card-glow:rgba(229,214,166,.15)}
    .dash-card.cash{--card-accent:#A9DCC5;--card-glow:rgba(169,220,197,.16)}
    .dash-card.qris{--card-accent:#C5E8D2;--card-glow:rgba(197,232,210,.17)}
    .dash-card-top{margin-bottom:9px}
    .dash-card-label{color:var(--card-accent);font-size:8px;letter-spacing:.75px}
    .dash-icon,.dash-icon.orange,.dash-icon.blue,.dash-card.qris .dash-icon{
        width:29px;height:29px;border:1px solid rgba(218,245,226,.20);
        background:rgba(230,250,237,.12);color:#E4F8EA;border-radius:9px;
    }
    .dash-icon svg{width:17px;height:17px}
    .dash-value{color:#FFFFFF;font-size:clamp(17px,1.65vw,21px);font-weight:850;letter-spacing:-.6px}
    .dash-description{color:#C1D8C9;font-size:9px;margin-top:4px}
    .dash-period{
        color:#D9F5E2;background:rgba(221,248,229,.12);
        border:1px solid rgba(221,248,229,.12);padding:3px 8px;margin-top:7px;
    }

    /* Chart panels share the same forest-green surface and investor-style contrast */
    .dash-panel{
        background:linear-gradient(145deg,#193F2D 0%,#24543D 62%,#1D4934 100%);
        border:1px solid rgba(173,220,188,.22);
        box-shadow:0 5px 16px rgba(25,63,45,.12);
    }
    .dash-panel:before{background:rgba(137,220,164,.09)}
    .dash-panel:hover{box-shadow:0 10px 24px rgba(25,63,45,.18)}
    .dash-panel h3{color:#F2FAF4}
    .dash-panel p{color:#B5CEBC}

    /* Menu performance: clear ranking, progress and consistent green palette */
    .dash-menu-panel{
        background:linear-gradient(145deg,#193F2D 0%,#24543D 62%,#1D4934 100%);
        border:1px solid rgba(173,220,188,.22);
        border-radius:12px;padding:14px 14px 13px;
        box-shadow:0 5px 16px rgba(25,63,45,.11);
    }
    .dash-menu-panel:hover{box-shadow:0 10px 24px rgba(25,63,45,.18)}
    .dash-menu-panel.top,.dash-menu-panel.low{border-top:3px solid #9BE2B5}
    .dash-menu-head h3{color:#F2FAF4}
    .dash-menu-head p{color:#B5CEBC}
    .dash-menu-tag,.dash-menu-panel.top .dash-menu-tag,.dash-menu-panel.low .dash-menu-tag{
        color:#DDF8E5;background:rgba(221,248,229,.13);
        border:1px solid rgba(221,248,229,.16);
    }
    .dash-menu-item,.dash-menu-panel.low .dash-menu-item{
        background:rgba(238,249,241,.08);
        border:1px solid rgba(221,248,229,.07);
    }
    .dash-menu-item:hover,.dash-menu-panel.low .dash-menu-item:hover{
        background:rgba(221,248,229,.15);
    }
    .dash-menu-rank,.dash-menu-panel.low .dash-menu-rank,
    .dash-menu-item:first-child .dash-menu-rank{
        color:#E7F9EC;background:rgba(161,225,181,.18);
        border:1px solid rgba(190,239,202,.16);
    }
    .dash-menu-name{color:#F0F8F2}
    .dash-menu-track{background:rgba(225,245,230,.16)}
    .dash-menu-fill,.dash-menu-panel.low .dash-menu-fill{
        background:linear-gradient(90deg,#78D9A0,#C1F0CF);
        box-shadow:0 0 9px rgba(137,226,164,.18);
    }
    .dash-menu-count,.dash-menu-panel.low .dash-menu-count{
        color:#E5F8EA;background:rgba(221,248,229,.13);
        border:1px solid rgba(221,248,229,.10);
    }
    .dash-empty{color:#C2D9C9;background:rgba(238,249,241,.08)}
    .dash-footer{color:#8B9A8F}
    @media(max-width:650px){
        .dash-card{padding:10px 11px}
        .dash-value{font-size:16px}
        .dash-menu-panel{padding:12px}
    }


    /* Welcome banner: executive/investor overview surface */
    .dash-header{
        min-height:112px;
        padding:20px 23px;
        border:1px solid rgba(173,220,188,.24);
        border-radius:12px;
        background:
            radial-gradient(circle at 88% 18%,rgba(139,224,176,.16),transparent 25%),
            linear-gradient(112deg,#193F2D 0%,#24543D 58%,#1D4934 100%);
        box-shadow:0 6px 18px rgba(25,63,45,.13);
    }
    .dash-header:before{
        content:"";position:absolute;left:0;top:0;bottom:0;width:4px;
        background:linear-gradient(180deg,#D2F4DE,#78C99A);
    }
    .dash-header:after{
        content:"PSC";right:24px;top:50%;transform:translateY(-50%);
        color:rgba(221,248,229,.12);font-size:54px;font-weight:900;
        font-style:italic;letter-spacing:-4px;opacity:1;
    }
    .dash-welcome-kicker{
        gap:8px;margin-bottom:8px;color:#BCEBCC;
        font-size:9px;letter-spacing:1.35px;
    }
    .dash-welcome-kicker:before{width:19px;height:2px;background:#91D9A9}
    .dash-header h1{
        margin:0 0 6px;color:#F5FBF7;font-size:22px;
        line-height:1.22;font-weight:800;letter-spacing:-.7px;
    }
    .dash-header h1 span{color:#A9E3BA}
    .dash-header p{max-width:560px;color:#C1D8C9;font-size:11px;line-height:1.55}
    @media(max-width:650px){
        .dash-header{min-height:100px;padding:16px 17px}
        .dash-header h1{font-size:18px}
        .dash-header:after{right:13px;font-size:39px}
        .dash-header p{max-width:85%}
    }


    /* KPI: distinguish each metric with its own semantic accent while retaining the investor-green surface */
    .dash-card.sales{--metric:#78E6A9;--metric-soft:rgba(120,230,169,.17);--metric-value:#B8F5D0}
    .dash-card.expense{--metric:#FFAA82;--metric-soft:rgba(255,170,130,.17);--metric-value:#FFC0A3}
    .dash-card.cash{--metric:#66D8EA;--metric-soft:rgba(102,216,234,.17);--metric-value:#A7F0F7}
    .dash-card.qris{--metric:#FFD078;--metric-soft:rgba(255,208,120,.17);--metric-value:#FFE0A5}
    .dash-card-label{color:var(--metric)!important}
    .dash-card .dash-value{color:var(--metric-value)!important;text-shadow:0 1px 12px var(--metric-soft)}
    .dash-card .dash-icon,.dash-card .dash-icon.orange,.dash-card .dash-icon.blue,
    .dash-card.qris .dash-icon{
        color:var(--metric)!important;
        background:var(--metric-soft)!important;
        border:1px solid color-mix(in srgb,var(--metric) 38%,transparent)!important;
        box-shadow:0 3px 10px var(--metric-soft);
    }
    .dash-card .dash-period{color:var(--metric)!important;background:var(--metric-soft)!important;border-color:color-mix(in srgb,var(--metric) 22%,transparent)}
    .dash-card.sales:after{background:linear-gradient(90deg,#69E6A4,#C5F8D9)}
    .dash-card.expense:after{background:linear-gradient(90deg,#E98662,#FFC0A3)}
    .dash-card.cash:after{background:linear-gradient(90deg,#42BFD4,#A7F0F7)}
    .dash-card.qris:after{background:linear-gradient(90deg,#E7AD4F,#FFE0A5)}

    /* Menu performance: winner and attention-needed lists have visibly different identities */
    .dash-menu-panel.top{border-top-color:#67DFA0}
    .dash-menu-panel.low{border-top-color:#F09A78}
    .dash-menu-panel.top .dash-menu-tag{color:#A9F0C4;background:rgba(103,223,160,.15);border-color:rgba(103,223,160,.27)}
    .dash-menu-panel.low .dash-menu-tag{color:#FFC0A3;background:rgba(240,154,120,.15);border-color:rgba(240,154,120,.27)}
    .dash-menu-panel.top .dash-menu-rank{color:#B9F5D0;background:rgba(103,223,160,.16);border-color:rgba(103,223,160,.2)}
    .dash-menu-panel.low .dash-menu-rank{color:#FFC0A3;background:rgba(240,154,120,.15);border-color:rgba(240,154,120,.2)}
    .dash-menu-panel.top .dash-menu-item:first-child .dash-menu-rank{color:#173F2C;background:linear-gradient(145deg,#FFE39A,#F4C85F);border-color:#FFE7A8;box-shadow:0 2px 8px rgba(244,200,95,.2)}
    .dash-menu-panel.low .dash-menu-item:first-child .dash-menu-rank{color:#FFF0E9;background:linear-gradient(145deg,#D9785E,#B94E43);border-color:#E9977E}
    .dash-menu-panel.top .dash-menu-fill{background:linear-gradient(90deg,#42C982,#A9F0C5);box-shadow:0 0 10px rgba(103,223,160,.22)}
    .dash-menu-panel.low .dash-menu-fill{background:linear-gradient(90deg,#D9785E,#FFC09E);box-shadow:0 0 10px rgba(240,154,120,.16)}
    .dash-menu-panel.top .dash-menu-count{color:#B9F5D0;background:rgba(103,223,160,.14);border:1px solid rgba(103,223,160,.16)}
    .dash-menu-panel.low .dash-menu-count{color:#FFC0A3;background:rgba(240,154,120,.14);border:1px solid rgba(240,154,120,.16)}
    .dash-menu-panel.low .dash-menu-item:hover{background:rgba(240,154,120,.13)}
    .dash-menu-panel.top .dash-menu-item:hover{background:rgba(103,223,160,.13)}
    .dash-menu-panel .dash-menu-head h3{display:flex;align-items:center;gap:6px}
    .dash-menu-panel.top .dash-menu-head h3:before{content:"🏆";font-size:13px}
    .dash-menu-panel.low .dash-menu-head h3:before{content:"⚡";font-size:13px}
    .dash-menu-panel.top .dash-menu-item:first-child .dash-menu-rank:after{content:"";position:absolute}
    @media(max-width:650px){
        .dash-card .dash-value{font-size:16px}
    }

</style>

<div class="dash">
    <header class="dash-header">
        <div class="dash-welcome-copy">
            <div class="dash-welcome-kicker">PSC Coffee · Business Overview</div>
            <h1>Senang melihatmu kembali di <span>SIKAP!</span></h1>
            <p>Semua aktivitas PSC Coffee, kini lebih mudah dipantau dalam satu tempat.</p>
        </div>
    </header>

    <div class="dash-period-row">
        <span class="dash-period-label">Ringkasan Periode</span>
        <form method="GET" action="{{ route('dashboard') }}" class="dash-filter">
            <div class="dash-filter-fields">
                <label>
                    <select name="bulan" aria-label="Pilih bulan">
                        @foreach($namaBulan as $nomor => $nama)
                            <option value="{{ $nomor }}" @selected((int) $bulan === (int) $nomor)>{{ $nama }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    <select name="tahun" aria-label="Pilih tahun">
                        @for($y = now()->year - 3; $y <= now()->year + 1; $y++)
                            <option value="{{ $y }}" @selected((int) $tahun === $y)>{{ $y }}</option>
                        @endfor
                    </select>
                </label>
                <button type="submit">Terapkan</button>
            </div>
        </form>
    </div>

    @php
        $totalPenjualan = $grafikPenjualan->sum();
        $totalPengeluaran = $grafikPengeluaran->sum();
        $totalCash = $grafikCash->sum();
        $totalQris = $grafikQris->sum();
        $formatRupiah = fn ($nilai) => 'Rp' . number_format((float) $nilai, 0, ',', '.');
    @endphp

    <section>
        <div class="dash-kpis">
            <article class="dash-card sales">
                <div class="dash-card-top">
                    <span class="dash-card-label">TOTAL PENJUALAN</span>
                    <span class="dash-icon"><svg viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m7 14 4-4 4 4 6-7"/></svg></span>
                </div>
                <div class="dash-value">{{ $formatRupiah($totalPenjualan) }}</div>
                <div class="dash-description">Nilai seluruh pesanan dibuat</div>
                <div class="dash-period">{{ $namaBulan[$bulan] }} {{ $tahun }}</div>
            </article>
            <article class="dash-card expense">
                <div class="dash-card-top">
                    <span class="dash-card-label">PENGELUARAN</span>
                    <span class="dash-icon orange"><svg viewBox="0 0 24 24"><path d="M12 3v18"/><path d="M17 7H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H7"/></svg></span>
                </div>
                <div class="dash-value">{{ $formatRupiah($totalPengeluaran) }}</div>
                <div class="dash-description">Pengeluaran operasional tercatat</div>
                <div class="dash-period">{{ $namaBulan[$bulan] }} {{ $tahun }}</div>
            </article>
            <article class="dash-card cash">
                <div class="dash-card-top">
                    <span class="dash-card-label">PEMBAYARAN CASH</span>
                    <span class="dash-icon blue"><svg viewBox="0 0 24 24"><rect x="2.5" y="5" width="19" height="14" rx="2"/><circle cx="12" cy="12" r="3"/></svg></span>
                </div>
                <div class="dash-value">{{ $formatRupiah($totalCash) }}</div>
                <div class="dash-description">Pembayaran cash diterima</div>
                <div class="dash-period">{{ $namaBulan[$bulan] }} {{ $tahun }}</div>
            </article>
            <article class="dash-card qris">
                <div class="dash-card-top">
                    <span class="dash-card-label">PEMBAYARAN QRIS</span>
                    <span class="dash-icon"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v2M14 20h2"/></svg></span>
                </div>
                <div class="dash-value">{{ $formatRupiah($totalQris) }}</div>
                <div class="dash-description">Pembayaran QRIS diterima</div>
                <div class="dash-period">{{ $namaBulan[$bulan] }} {{ $tahun }}</div>
            </article>
        </div>
    </section>

    <section>
        <div class="dash-section-title">
            <div>
                <h2>Analisis Operasional</h2>
                <p>Pergerakan penjualan, pengeluaran, dan pembayaran harian.</p>
            </div>
        </div>
        <div class="dash-chart-grid">
            <article class="dash-panel">
                <h3>Grafik Penjualan</h3>
                <p>Total nilai seluruh pesanan yang dibuat per hari.</p>
                <div class="dash-chart"><canvas id="salesChart"></canvas></div>
            </article>
            <article class="dash-panel">
                <h3>Grafik Pengeluaran</h3>
                <p>Total pengeluaran operasional per hari.</p>
                <div class="dash-chart"><canvas id="expenseChart"></canvas></div>
            </article>
            <article class="dash-panel wide">
                <h3>Pembayaran Cash vs QRIS</h3>
                <p>Nominal pembayaran yang benar-benar diterima, termasuk pembayaran sebagian.</p>
                <div class="dash-chart"><canvas id="paymentChart"></canvas></div>
            </article>
        </div>
    </section>

    <section>
        <div class="dash-section-title">
            <div>
                <h2>Performa Menu</h2>
                <p>Dihitung dari seluruh pesanan yang dibuat, termasuk pesanan belum lunas.</p>
            </div>
        </div>
        <div class="dash-menu-grid">
            @php
                $maxTerlaris = max(1, (int) $menuTerlaris->max('total_terjual'));
                $maxTidakTerlaris = max(1, (int) $menuTidakTerlaris->max('total_terjual'));
            @endphp
            <article class="dash-menu-panel top">
                <div class="dash-menu-head">
                    <div>
                        <h3>5 Menu Terlaris</h3>
                        <p>Menu dengan jumlah pesanan terbanyak.</p>
                    </div>
                    <span class="dash-menu-tag">TOP 5</span>
                </div>
                <div class="dash-menu-list">
                    @forelse($menuTerlaris as $index => $menu)
                        <div class="dash-menu-item">
                            <span class="dash-menu-rank">{{ $index + 1 }}</span>
                            <div class="dash-menu-info">
                                <span class="dash-menu-name" title="{{ $menu->menu_name }}">{{ $menu->menu_name }}</span>
                                <div class="dash-menu-track">
                                    <div class="dash-menu-fill" style="--menu-progress: {{ min(100, ((int) $menu->total_terjual / $maxTerlaris) * 100) }}%"></div>
                                </div>
                            </div>
                            <span class="dash-menu-count">{{ number_format($menu->total_terjual, 0, ',', '.') }}x</span>
                        </div>
                    @empty
                        <div class="dash-empty">Belum ada pesanan pada periode ini.</div>
                    @endforelse
                </div>
            </article>
            <article class="dash-menu-panel low">
                <div class="dash-menu-head">
                    <div>
                        <h3>5 Menu Paling Sedikit Terjual</h3>
                        <p>Menu yang perlu diperhatikan performanya.</p>
                    </div>
                    <span class="dash-menu-tag">LOW 5</span>
                </div>
                <div class="dash-menu-list">
                    @forelse($menuTidakTerlaris as $index => $menu)
                        <div class="dash-menu-item">
                            <span class="dash-menu-rank">{{ $index + 1 }}</span>
                            <div class="dash-menu-info">
                                <span class="dash-menu-name" title="{{ $menu->nama_menu }}">{{ $menu->nama_menu }}</span>
                                <div class="dash-menu-track">
                                    <div class="dash-menu-fill" style="--menu-progress: {{ min(100, ((int) $menu->total_terjual / $maxTidakTerlaris) * 100) }}%"></div>
                                </div>
                            </div>
                            <span class="dash-menu-count">{{ number_format($menu->total_terjual, 0, ',', '.') }}x</span>
                        </div>
                    @empty
                        <div class="dash-empty">Data menu belum tersedia.</div>
                    @endforelse
                </div>
            </article>
        </div>
    </section>

    <footer class="dash-footer">SIKAP PSC Coffee © {{ now()->year }}</footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rawDates = @json($tanggal->values());
    const labels = rawDates.map(date => String(date).slice(8, 10));
    const fullDates = rawDates.map(date => {
        const [year, month, day] = String(date).slice(0, 10).split('-').map(Number);
        const localDate = new Date(year, month - 1, day);
        return new Intl.DateTimeFormat('id-ID', {
            weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
        }).format(localDate);
    });

    const sales = @json($grafikPenjualan->values());
    const expenses = @json($grafikPengeluaran->values());
    const cash = @json($grafikCash->values());
    const qris = @json($grafikQris->values());

    if (typeof Chart === 'undefined') return;

    const rupiah = value => 'Rp' + Number(value || 0).toLocaleString('id-ID');
    const gradient = (ctx, top, bottom) => {
        const g = ctx.createLinearGradient(0, 0, 0, ctx.canvas.height);
        g.addColorStop(0, top);
        g.addColorStop(1, bottom);
        return g;
    };

    const baseOptions = {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        animation: { duration: 950, easing: 'easeOutQuart' },
        plugins: {
            legend: { display: false },
            tooltip: {
                displayColors: true,
                backgroundColor: 'rgba(10,27,20,.97)',
                titleColor: '#EAF8EF',
                bodyColor: '#FFFFFF',
                borderColor: 'rgba(174,229,188,.42)',
                borderWidth: 1,
                padding: 11,
                cornerRadius: 9,
                titleFont: { size: 11, weight: '700' },
                bodyFont: { size: 10, weight: '600' },
                callbacks: {
                    title: items => items.length ? fullDates[items[0].dataIndex] : '',
                    label: context => ' ' + context.dataset.label + ': ' + rupiah(context.raw)
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    maxTicksLimit: 5, color: '#C4D9CB',
                    font: { size: 9 }, callback: value => rupiah(value), padding: 7
                },
                grid: { color: 'rgba(214,239,220,.13)', drawTicks: false },
                border: { display: false }
            },
            x: {
                ticks: {
                    maxTicksLimit: 10, color: '#C4D9CB',
                    font: { size: 9 }, padding: 6
                },
                grid: { display: false },
                border: { display: false }
            }
        }
    };

    const salesCanvas = document.getElementById('salesChart');
    if (salesCanvas) {
        const ctx = salesCanvas.getContext('2d');
        new Chart(salesCanvas, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    label: 'Penjualan', data: sales,
                    borderColor: '#69E6A4',
                    backgroundColor: gradient(ctx, 'rgba(105,230,164,.34)', 'rgba(105,230,164,.015)'),
                    fill: true, tension: .38, borderWidth: 3,
                    pointRadius: 2.5, pointHoverRadius: 7,
                    pointBackgroundColor: '#E9FFF1', pointBorderColor: '#69E6A4',
                    pointBorderWidth: 2, pointHoverBorderWidth: 3,
                    cubicInterpolationMode: 'monotone'
                }]
            },
            options: baseOptions
        });
    }

    const expenseCanvas = document.getElementById('expenseChart');
    if (expenseCanvas) {
        const ctx = expenseCanvas.getContext('2d');
        new Chart(expenseCanvas, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'Pengeluaran', data: expenses,
                    backgroundColor: gradient(ctx, 'rgba(255,157,119,.98)', 'rgba(210,91,75,.72)'),
                    hoverBackgroundColor: '#FFC0A5',
                    borderColor: '#FFB08F', borderWidth: 1.2,
                    borderRadius: 5, borderSkipped: false, maxBarThickness: 16
                }]
            },
            options: baseOptions
        });
    }

    const paymentCanvas = document.getElementById('paymentChart');
    if (paymentCanvas) {
        const ctx = paymentCanvas.getContext('2d');
        new Chart(paymentCanvas, {
            type: 'line',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Cash', data: cash,
                        borderColor: '#55D6E8',
                        backgroundColor: gradient(ctx, 'rgba(85,214,232,.20)', 'rgba(85,214,232,.005)'),
                        fill: true, tension: .38, borderWidth: 2.8,
                        pointRadius: 2.2, pointHoverRadius: 6,
                        pointBackgroundColor: '#E8FCFF', pointBorderColor: '#55D6E8',
                        pointBorderWidth: 1.8
                    },
                    {
                        label: 'QRIS', data: qris,
                        borderColor: '#FFC66D',
                        backgroundColor: 'rgba(255,198,109,.07)', fill: false,
                        tension: .38, borderWidth: 2.8,
                        pointRadius: 2.2, pointHoverRadius: 6,
                        pointBackgroundColor: '#FFF5E3', pointBorderColor: '#FFC66D',
                        pointBorderWidth: 1.8
                    }
                ]
            },
            options: {
                ...baseOptions,
                plugins: {
                    ...baseOptions.plugins,
                    legend: {
                        display: true, position: 'top',
                        labels: {
                            color: '#F0F8F2', usePointStyle: true,
                            pointStyle: 'circle', boxWidth: 8, boxHeight: 8,
                            padding: 18, font: { size: 9, weight: '700' }
                        }
                    }
                }
            }
        });
    }
});
</script>
@endsection
