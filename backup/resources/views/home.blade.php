<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#073f3b">
<title>VioraCare Clinic | A New Standard of Care</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap');
:root{--deep:#073f3b;--green:#0c756b;--mint:#dff4ec;--lime:#c8ef8b;--cream:#fbfaf5;--ink:#183b37;--muted:#6c827d;--line:#e1ebe5;--white:#fff;--gold:#d7ad64;--shadow:0 22px 65px #063f3b16}
*{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:var(--cream);color:var(--ink);font-family:'DM Sans',sans-serif;overflow-x:hidden}a{text-decoration:none;color:inherit}button,input,select,textarea{font:inherit}.wrap{width:min(1160px,91%);margin:auto}
.top{background:var(--deep);color:#d9eee7;font-size:12px;padding:9px 0;letter-spacing:.2px}.top .wrap{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}
header{position:sticky;top:0;z-index:50;background:#fbfaf5ed;backdrop-filter:blur(16px);border-bottom:1px solid #e5eee8}.nav{height:78px;display:flex;align-items:center;justify-content:space-between;gap:20px}.brand{display:flex;align-items:center;gap:11px;font:800 21px Manrope,sans-serif;letter-spacing:-1px}.brandmark{width:42px;height:42px;background:var(--deep);border-radius:15px;display:grid;place-items:center;color:var(--lime);box-shadow:0 7px 18px #073f3b30}.brand small{display:block;font:700 9px 'DM Sans';letter-spacing:2px;color:var(--muted);text-transform:uppercase;margin-top:1px}.links{display:flex;gap:25px;align-items:center;font-size:13px;font-weight:700;color:#54716a}.links a:hover{color:var(--green)}.nav-actions{display:flex;align-items:center;gap:10px}.lang{background:white;border:1px solid var(--line);border-radius:10px;padding:10px;color:var(--ink)}.btn{border:0;background:var(--green);color:white;padding:13px 19px;border-radius:12px;font-weight:800;font-size:13px;display:inline-flex;align-items:center;justify-content:center;gap:9px;cursor:pointer;transition:.25s;box-shadow:0 7px 18px #0c756b20}.btn:hover{background:var(--deep);transform:translateY(-3px);box-shadow:0 12px 24px #0c756b30}.btn.light{background:white;color:var(--deep);border:1px solid var(--line);box-shadow:none}.btn.lime{background:var(--lime);color:var(--deep);box-shadow:none}.hamb{display:none;background:white;border:1px solid var(--line);padding:9px 12px;border-radius:10px}
.hero{position:relative;padding:82px 0 78px;overflow:hidden;background:radial-gradient(ellipse at 82% 10%,#d9f0e3 0,transparent 35%),linear-gradient(120deg,#f9faf3,#eaf6ef)}.hero:before{content:"";position:absolute;width:480px;height:480px;border:1px solid #b8d9c8;border-radius:50%;right:-160px;top:-240px;box-shadow:0 0 0 35px #c5e5d233,0 0 0 75px #c5e5d21c;animation:orbit 24s linear infinite}.hero-grid{position:relative;display:grid;grid-template-columns:1.04fr .96fr;align-items:center;gap:50px}.kicker{display:inline-flex;align-items:center;gap:8px;color:var(--green);font-size:11px;font-weight:800;letter-spacing:2px;text-transform:uppercase}.kicker:before{content:"";height:2px;width:25px;background:var(--gold)}h1,h2,h3{font-family:Manrope,sans-serif}h1{font-size:clamp(42px,5.6vw,68px);line-height:1.04;letter-spacing:-3.4px;margin:19px 0}.hero h1 em{font-style:normal;color:var(--green);position:relative}.hero h1 em:after{content:"";position:absolute;left:0;bottom:2px;width:100%;height:8px;background:var(--lime);z-index:-1;border-radius:10px}.lead{font-size:16px;line-height:1.8;color:var(--muted);max-width:530px}.actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:28px}.proof{display:flex;gap:20px;flex-wrap:wrap;margin-top:31px;font-size:12px;color:#55736b;font-weight:700}.proof span{display:flex;align-items:center;gap:7px}.check{color:var(--green);font-weight:900}
.visual{height:440px;position:relative;display:grid;place-items:center}.photo-main{width:76%;height:370px;object-fit:cover;border-radius:46% 46% 22px 22px;box-shadow:var(--shadow);animation:float 6s ease-in-out infinite}.photo-chip{position:absolute;right:0;bottom:32px;background:white;padding:15px 18px;border-radius:16px;box-shadow:var(--shadow);display:flex;gap:11px;align-items:center;animation:float 5s ease-in-out infinite reverse}.chip-icon{width:38px;height:38px;border-radius:12px;background:var(--mint);display:grid;place-items:center;color:var(--green)}.photo-chip b{display:block;font-size:12px}.photo-chip small{font-size:10px;color:var(--muted)}.round-stamp{position:absolute;left:0;top:52px;width:95px;height:95px;border-radius:50%;background:var(--lime);display:grid;place-items:center;text-align:center;font:800 10px Manrope;letter-spacing:1px;transform:rotate(-13deg);box-shadow:0 10px 25px #9ac66b50;animation:pulse 3s infinite}.round-stamp strong{font-size:24px;display:block}
.stats{background:var(--deep);color:white;padding:27px 0}.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:15px}.stat{text-align:center;border-right:1px solid #ffffff22}.stat:last-child{border:0}.stat b{display:block;font:800 27px Manrope;color:var(--lime)}.stat span{font-size:11px;color:#c2ded5;letter-spacing:.5px}
section.content{padding:83px 0}.section-top{display:flex;justify-content:space-between;align-items:end;gap:25px;margin-bottom:32px}.section-top h2{font-size:clamp(30px,3.6vw,43px);letter-spacing:-1.8px;line-height:1.1;margin:12px 0 9px}.section-top p{color:var(--muted);max-width:540px;line-height:1.7;margin:0;font-size:14px}.center{text-align:center;display:block}.center p{margin:auto}
.services{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}.service{padding:26px;background:white;border:1px solid var(--line);border-radius:19px;transition:.3s;position:relative;overflow:hidden}.service:hover{transform:translateY(-7px);box-shadow:var(--shadow);border-color:#b8d9c8}.service:after{content:"";position:absolute;width:90px;height:90px;border:1px solid #d5ebe0;border-radius:50%;right:-35px;bottom:-35px}.iconbox{height:51px;width:51px;border-radius:16px;background:#e9f6ed;display:grid;place-items:center;color:var(--green);margin-bottom:18px}.iconbox svg{width:27px;height:27px}.service h3{font-size:17px;margin:0 0 8px}.service p{font-size:13px;line-height:1.7;color:var(--muted);margin:0}
.doctor-section{background:#edf6ef}.doctor-grid{display:grid;grid-template-columns:.85fr 1.15fr;gap:55px;align-items:center}.doctor-photo-wrap{position:relative}.doctor-photo{width:100%;height:420px;object-fit:cover;border-radius:22px 110px 22px 22px;box-shadow:var(--shadow)}.doctor-seal{position:absolute;bottom:24px;right:-20px;background:var(--lime);border-radius:16px;padding:16px 20px;font-size:12px;font-weight:800;box-shadow:var(--shadow)}.doctor-copy h2{font-size:clamp(32px,4vw,46px);line-height:1.12;letter-spacing:-2px;margin:13px 0}.doctor-copy p{color:var(--muted);font-size:14px;line-height:1.8}.credentials{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin:22px 0}.credential{background:#fff;border:1px solid var(--line);padding:13px;border-radius:12px;font-size:12px}.credential b{display:block;font-size:13px;margin-bottom:3px}.credential span{color:var(--muted)}
.fees{background:#fff}.fee-panel{background:#f5faf5;border:1px solid var(--line);border-radius:22px;padding:25px}.fee-head{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin-bottom:18px}.search{display:flex;gap:9px;flex-wrap:wrap}.search input,.search select{border:1px solid var(--line);border-radius:10px;padding:11px 13px;background:white;color:var(--ink)}table{width:100%;border-collapse:collapse;background:white;border-radius:14px;overflow:hidden}th,td{text-align:left;padding:15px 17px;border-bottom:1px solid #edf2ed;font-size:13px}th{background:#eaf5ed;color:#4d6b61;text-transform:uppercase;letter-spacing:1px;font-size:10px}tr:last-child td{border:0}.amount{font-weight:800;color:var(--green)}.fee-foot{font-size:11px;color:var(--muted);margin:13px 2px 0}
.patient-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}.info-card{background:white;border:1px solid var(--line);padding:25px;border-radius:18px}.info-card h3{margin:0 0 12px}.info-card p,.info-card li{font-size:13px;color:var(--muted);line-height:1.8}.info-card ul{padding-left:19px}.pill{display:inline-block;background:var(--mint);color:var(--green);font-size:10px;font-weight:800;padding:6px 10px;border-radius:30px}
.visit{background:var(--deep);color:white}.visit .section-top p{color:#c1d9d0}.visit .section-top .kicker{color:var(--lime)}.visit-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:15px}.visit-card{background:#ffffff0d;border:1px solid #ffffff24;padding:22px;border-radius:17px}.visit-card .iconbox{background:#ffffff17;color:var(--lime)}.visit-card h3{font-size:16px;margin:0 0 7px}.visit-card p{color:#c1d9d0;font-size:12px;line-height:1.8;margin:0}
.forms{display:grid;grid-template-columns:1fr 1fr;gap:20px}.form-card{background:white;border:1px solid var(--line);padding:25px;border-radius:18px;box-shadow:0 10px 30px #073f3b08}.form-card h3{margin:0 0 5px}.form-card>p{font-size:12px;color:var(--muted);margin:0 0 18px}.formgrid{display:grid;grid-template-columns:1fr 1fr;gap:12px}.field.full{grid-column:1/-1}label{display:block;font-size:11px;font-weight:800;margin-bottom:6px}input,textarea,select{width:100%;padding:11px 12px;border:1px solid var(--line);border-radius:10px;background:#fff;outline-color:var(--green);color:var(--ink);font-size:12px}textarea{min-height:90px;resize:vertical}.status{font-size:11px;color:var(--green);min-height:18px;margin-top:8px;line-height:1.5}
.contact{background:#edf6ef}.contact-grid{display:grid;grid-template-columns:.8fr 1.2fr;gap:25px}.contact-info{display:grid;gap:12px}.contact-line{background:white;border:1px solid var(--line);border-radius:13px;padding:15px;display:flex;gap:12px;align-items:center}.contact-line .iconbox{margin:0;width:40px;height:40px;flex:none}.contact-line b{display:block;font-size:12px}.contact-line span{font-size:11px;color:var(--muted)}.map{border-radius:18px;overflow:hidden;min-height:270px;background:#dceee3;position:relative}.map iframe{width:100%;height:100%;min-height:270px;border:0;filter:saturate(.7)}.map-note{font-size:10px;color:var(--muted);margin-top:7px}
footer{background:#052f2c;color:#d8eee5;padding:48px 0 20px}.footgrid{display:grid;grid-template-columns:1.4fr 1fr 1fr;gap:30px}.footgrid p,.footgrid a{font-size:12px;color:#a9c9be;line-height:1.8}.footgrid h4{color:white;margin:0 0 12px}.footlinks{display:grid;gap:5px}.copyright{border-top:1px solid #ffffff22;margin-top:30px;padding-top:16px;font-size:10px;color:#94b7ac;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}
.reveal{opacity:0;transform:translateY(28px);transition:opacity .7s ease,transform .7s ease}.reveal.visible{opacity:1;transform:none}.delay1{transition-delay:.12s}.delay2{transition-delay:.24s}.delay3{transition-delay:.36s}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-13px)}}@keyframes pulse{0%,100%{box-shadow:0 10px 25px #9ac66b50}50%{box-shadow:0 10px 35px #9ac66b99;transform:rotate(-13deg) scale(1.05)}}@keyframes orbit{to{transform:rotate(360deg)}}@media(prefers-reduced-motion:reduce){*,*:before,*:after{animation:none!important;scroll-behavior:auto!important;transition:none!important}.reveal{opacity:1;transform:none}}
@media(max-width:900px){.links{display:none;position:absolute;left:0;right:0;top:78px;background:var(--cream);padding:22px 5%;border-bottom:1px solid var(--line);flex-direction:column;align-items:flex-start}.links.open{display:flex}.hamb{display:block}.nav-actions>.btn{display:none}.hero-grid{grid-template-columns:1fr;gap:20px}.visual{height:390px}.photo-main{height:330px}.doctor-grid{gap:30px}.stats-grid{grid-template-columns:repeat(2,1fr);row-gap:20px}.stat:nth-child(2){border:0}.services{grid-template-columns:repeat(2,1fr)}}
@media(max-width:620px){.top .wrap{justify-content:center;text-align:center}.nav{height:70px}.links{top:70px}.brand{font-size:18px}h1{letter-spacing:-2px}.hero{padding:58px 0 45px}.visual{height:330px}.photo-main{height:290px;width:80%}.round-stamp{width:75px;height:75px;font-size:8px}.round-stamp strong{font-size:19px}.photo-chip{right:-3px;bottom:5px;padding:10px}.stats-grid{grid-template-columns:1fr 1fr}.stat{border:0}.stat b{font-size:23px}section.content{padding:60px 0}.section-top{display:block}.services,.patient-grid,.visit-grid,.forms,.contact-grid,.footgrid,.doctor-grid{grid-template-columns:1fr}.doctor-photo{height:340px}.doctor-seal{right:8px}.credentials{grid-template-columns:1fr 1fr}.fee-panel{padding:13px}.search input{min-width:100%}.search select{width:100%}.formgrid{grid-template-columns:1fr}.field.full{grid-column:auto}th,td{padding:12px 10px;font-size:11px}}

/* ===== VIORACARE PREMIUM VISUAL UPGRADE ===== */

:root {
    --deep: #073f3b;
    --green: #087f70;
    --gold: #d5ad68;
    --cream: #fbfaf5;
}

::selection {
    background: #c8ef8b;
    color: #073f3b;
}

header {
    box-shadow: 0 5px 25px rgba(7, 63, 59, .06);
}

.btn {
    position: relative;
    overflow: hidden;
    transition: all .35s ease;
}

.btn:hover {
    transform: translateY(-4px) scale(1.02);
}

.service,
.info-card,
.form-card,
.visit-card {
    transition: transform .35s ease, box-shadow .35s ease;
}

.service:hover,
.info-card:hover,
.form-card:hover,
.visit-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 45px rgba(7, 63, 59, .12);
}

.photo-main,
.doctor-photo {
    transition: transform .7s ease, filter .7s ease;
}

.photo-main:hover,
.doctor-photo:hover {
    transform: scale(1.035);
    filter: saturate(1.12);
}

.iconbox {
    transition: transform .3s ease, background .3s ease;
}

.service:hover .iconbox {
    transform: rotate(-8deg) scale(1.1);
    background: #dff4ec;
}

section.content {
    scroll-margin-top: 85px;
}

input:focus,
textarea:focus,
select:focus {
    border-color: #087f70;
    box-shadow: 0 0 0 4px rgba(8, 127, 112, .09);
}

@media (max-width: 620px) {
    .hero h1 {
        font-size: 43px;
    }

    .photo-main {
        border-radius: 40% 40% 20px 20px;
    }
}

/* Premium image effects */

.photo-main,
.doctor-photo {
    transition: transform .6s ease, box-shadow .6s ease;
    will-change: transform;
}

.photo-main:hover,
.doctor-photo:hover {
    transform: scale(1.04);
    box-shadow: 0 25px 65px rgba(7,63,59,.22);
}

.visual {
    perspective: 1000px;
}

.photo-chip {
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,.8);
}

.doctor-photo {
    object-position: center top;
}

/* Dynamic animations */

.reveal {
    opacity: 0;
    transform: translateY(28px);
    transition: opacity .7s ease, transform .7s ease;
}

.reveal.active {
    opacity: 1;
    transform: translateY(0);
}

#backToTop {
    position: fixed;
    right: 24px;
    bottom: 90px;
    z-index: 999;
    width: 46px;
    height: 46px;
    border: 0;
    border-radius: 50%;
    background: #087f70;
    color: white;
    font-size: 22px;
    cursor: pointer;
    opacity: 0;
    visibility: hidden;
    transition: .3s ease;
}

#backToTop.show {
    opacity: 1;
    visibility: visible;
}

#backToTop:hover {
    background: #073f3b;
    transform: translateY(-5px);
}

.whatsapp-float {
    position: fixed;
    right: 22px;
    bottom: 22px;
    z-index: 1000;
    width: 56px;
    height: 56px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #25D366;
    color: white;
    font-size: 27px;
    text-decoration: none;
    box-shadow: 0 8px 25px rgba(0,0,0,.18);
    transition: .3s ease;
}

.whatsapp-float:hover {
    transform: scale(1.12);
}

@media (prefers-reduced-motion: reduce) {
    .reveal {
        opacity: 1;
        transform: none;
        transition: none;
    }
}

</style>

</head>
<body>
<div class="top"><div class="wrap"><span>✦ Thoughtful healthcare, designed around you</span><span>Emergency assistance: <b>+91 98765 43210</b> (demo number — replace before launch)</span></div></div>
<header><div class="wrap nav">
<a class="brand" href="#home"><span class="brandmark"><svg viewBox="0 0 40 40" width="27" height="27" fill="none" aria-hidden="true"><path d="M17 5h6v12h12v6H23v12h-6V23H5v-6h12V5Z" fill="currentColor"/></svg></span><span>VioraCare<small>CLINIC · WELLNESS · TRUST</small></span></a>
<nav class="links" id="links"><a href="#services">Services</a><a href="#doctor">Our doctor</a><a href="#fees">Fees</a><a href="#patients">Patient care</a><a href="#contact">Contact</a></nav>
<div class="nav-actions"><select class="lang" id="lang" aria-label="Language"><option value="en">EN</option><option value="hi">हिन्दी</option><option value="mr">मराठी</option></select><a class="btn" href="#appointment">Book a visit <span>↗</span></a><button class="hamb" id="hamb" aria-label="Open navigation">☰</button></div>
</div></header>
<main>
<section class="hero" id="home"><div class="wrap hero-grid">
<div class="reveal"><span class="kicker">A calmer kind of healthcare</span><h1>Care that feels <em>closer.</em><br>Health that moves you forward.</h1><p class="lead">A welcoming clinic experience with clear information, thoughtful consultations and transparent service pricing — all in one place.</p><div class="actions"><a class="btn" href="#appointment">Schedule a consultation <span>→</span></a><a class="btn light" href="#fees">Explore our fees</a></div><div class="proof"><span><b class="check">✓</b> Patient-first approach</span><span><b class="check">✓</b> Clear pricing</span><span><b class="check">✓</b> Easy access</span></div></div>
<div class="visual reveal delay2">
<img
    class="photo-main"
    src="https://images.unsplash.com/photo-1622902046580-2b47f47f5471?auto=format&fit=crop&w=1200&q=90"
    alt="Modern healthcare consultation and medical care"
    loading="eager"
    fetchpriority="high">
<div class="round-stamp"><div><strong>♥</strong>CARE WITH<br>CONFIDENCE</div></div><div class="photo-chip"><span class="chip-icon">✚</span><div><b>Here for your health</b><small>Every step of the way</small></div></div></div>
</div></section>
<div class="stats"><div class="wrap stats-grid"><div class="stat"><b>01</b><span>PERSON-CENTRED CARE</span></div><div class="stat"><b>03</b><span>LANGUAGE OPTIONS</span></div><div class="stat"><b>100%</b><span>PRICE TRANSPARENCY GOAL</span></div><div class="stat"><b>24/7</b><span>ONLINE INFORMATION ACCESS</span></div></div></div>
<section class="content" id="services"><div class="wrap"><div class="section-top reveal"><div><span class="kicker">What we offer</span><h2>Care for everyday<br>health needs.</h2></div><p>Use this section to show the clinic's real services. The sample service descriptions below should be edited to match the facilities actually available.</p></div>
<div class="services">
<article class="service reveal"><div class="iconbox"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 27s-11-6.4-11-14a6 6 0 0 1 11-3 6 6 0 0 1 11 3c0 7.6-11 14-11 14Z"/><path d="M10 16h4l2-4 3 8 2-4h2"/></svg></div><h3>General consultation</h3><p>Routine doctor consultation, health discussions and follow-up visits.</p></article>
<article class="service reveal delay1"><div class="iconbox"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M11 4h10M13 4v9l-7 12a2 2 0 0 0 2 3h16a2 2 0 0 0 2-3l-7-12V4"/><path d="M9 22h14M13 18h6"/></svg></div><h3>Pathology & diagnostics</h3><p>List blood tests and diagnostic services only if offered at the clinic.</p></article>
<article class="service reveal delay2"><div class="iconbox"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="5" y="5" width="22" height="22" rx="3"/><path d="M16 9v14M9 16h14"/></svg></div><h3>Preventive health</h3><p>Preventive care information and routine health screening services.</p></article>
<article class="service reveal"><div class="iconbox"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M7 6h18v20H7zM11 11h10M11 16h10M11 21h6"/></svg></div><h3>Reports & records</h3><p>Information about requesting copies of prescriptions, reports and bills.</p></article>
<article class="service reveal delay1"><div class="iconbox"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="16" cy="16" r="11"/><path d="M16 9v7l5 3"/></svg></div><h3>Follow-up support</h3><p>Clinic timings, follow-up information and patient assistance contacts.</p></article>
<article class="service reveal delay2"><div class="iconbox"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 27s9-5 9-13a9 9 0 1 0-18 0c0 8 9 13 9 13Z"/><circle cx="16" cy="14" r="3"/></svg></div><h3>Referral information</h3><p>Clearly show emergency arrangements and referral hospital details.</p></article>
</div></div></section>
<section class="content doctor-section" id="doctor"><div class="wrap doctor-grid"><div class="doctor-photo-wrap reveal">
<img
    class="doctor-photo"
    src="https://images.unsplash.com/photo-1594824476967-48c8b964273f?auto=format&fit=crop&w=1000&q=90"
    alt="Healthcare professional portrait"
    loading="lazy">
<div class="doctor-seal">✦ VERIFIED DETAILS<br><small>Update with official credentials</small></div></div><div class="doctor-copy reveal delay1"><span class="kicker">Meet your care team</span><h2>Experience matters.<br>So does listening.</h2><p>Introduce your clinic's doctor here with accurate qualifications, specialty and consultation schedule. Never publish unverified credentials or registration details.</p><h3 style="margin:20px 0 0">Dr. Aditi Sharma</h3><span class="pill">General Physician · Demo profile</span><div class="credentials"><div class="credential"><b>Qualification</b><span>MBBS — sample; verify before use</span></div><div class="credential"><b>Registration no.</b><span>[Enter verified council number]</span></div><div class="credential"><b>Consultation</b><span>Mon–Sat · 9 AM–1 PM</span></div><div class="credential"><b>Verification</b><span>[Official council KYD link]</span></div></div><a class="btn" href="#appointment">Request a consultation →</a></div></div></section>
<section class="content fees" id="fees"><div class="wrap"><div class="section-top reveal"><div><span class="kicker">No surprises</span><h2>Simple, transparent<br>service fees.</h2></div><p>Search by service or filter by category. These are illustrative demo prices in INR, not verified clinic tariffs. Replace them with the clinic's approved rate list before going live.</p></div>
<div class="fee-panel reveal"><div class="fee-head"><b>Clinic rate card</b><div class="search"><input id="feeSearch" type="search" placeholder="Search a service…"><select id="feeCategory"><option value="all">All categories</option><option>Consultation</option><option>Procedure</option><option>Diagnostic</option><option>Imaging</option></select></div></div>
<div style="overflow:auto"><table><thead><tr><th>Service / test</th><th>Category</th><th>Demo fee</th></tr></thead><tbody id="feeRows"></tbody></table></div><p class="fee-foot">* Illustrative sample rates only. Actual charges, inclusions and availability must be confirmed by the clinic. Downloadable Marathi, Hindi and English rate cards can be prepared from the final approved tariff.</p></div></div></section>
<section class="content" id="patients"><div class="wrap"><div class="section-top reveal"><div><span class="kicker">Your voice matters</span><h2>Patient rights &<br>support desk.</h2></div><p>Make essential patient information easy to find. Confirm the final wording with the applicable Maharashtra rules and the clinic's legal/compliance adviser.</p></div>
<div class="patient-grid"><div class="info-card reveal"><span class="pill">PATIENT RIGHTS</span><h3 style="margin-top:13px">Know what to expect.</h3><ul><li>Information about diagnosis and estimated costs.</li><li>Request an itemized bill.</li><li>Ask about access to prescriptions and medical records.</li><li>Understand consent and privacy practices.</li><li>Know how to contact the clinic with a concern.</li></ul></div><div class="info-card reveal delay1"><span class="pill">GRIEVANCE REDRESSAL</span><h3 style="margin-top:13px">We're here to listen.</h3><p><b>Grievance officer:</b> [Enter name]</p><p><b>Phone:</b> [Enter verified phone]</p><p><b>Email:</b> [Enter official email]</p><p>Use the request form below. For urgent medical needs, call local emergency services or attend the nearest emergency department.</p><a class="btn" href="#helpdesk">Contact helpdesk →</a></div></div></div></section>
<section class="content visit"><div class="wrap"><div class="section-top reveal"><div><span class="kicker">Plan your visit</span><h2>Good to know<br>before you arrive.</h2></div><p>Keep opening hours, emergency arrangements and location information current. Only publish facilities and referral arrangements that are confirmed.</p></div><div class="visit-grid">
<div class="visit-card reveal"><div class="iconbox">◷</div><h3>OPD hours</h3><p>Monday–Saturday<br>9:00 AM–1:00 PM<br>5:00 PM–8:00 PM<br>Sunday: By appointment (demo)</p></div>
<div class="visit-card reveal delay1"><div class="iconbox">✚</div><h3>Emergency information</h3><p>Emergency stabilization: [Confirm availability]<br>Ambulance: [Verified number]<br>Referral hospital: [Hospital name]</p></div>
<div class="visit-card reveal delay2"><div class="iconbox">⌖</div><h3>Find the clinic</h3><p>[Enter full clinic address], Maharashtra, India<br><br><a href="#contact" style="color:var(--lime);font-weight:800">View location ↓</a></p></div>
</div></div></section>
<section class="content" id="appointment"><div class="wrap"><div class="section-top reveal"><div><span class="kicker">Let's get you started</span><h2>Request an appointment.</h2></div><p>Share basic contact details and a preferred date. Your request is submitted securely and the clinic team can review it. Please do not include sensitive medical details.</p></div>
<div class="forms">
@if(session('success'))<div class="form-card" style="grid-column:1/-1;color:#0c756b">{{ session('success') }}</div>@endif
@if($errors->any())<div class="form-card" style="grid-column:1/-1;color:#b42318"><strong>Please check the form:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="form-card reveal"><h3>Book a clinic visit</h3><p>Appointment request form</p><form id="appointmentForm" class="formgrid" method="POST" action="{{ route('appointments.store') }}">
@csrf<div class="field"><label for="pname">Your name</label><input id="pname" name="name" required maxlength="120" value="{{ old('name') }}" placeholder="Full name"></div><div class="field"><label for="pphone">Phone number</label><input id="pphone" name="phone" type="tel" required maxlength="20" value="{{ old('phone') }}" placeholder="+91"></div><div class="field"><label for="pdate">Preferred date</label><input id="pdate" name="preferred_date" type="date" min="{{ now()->toDateString() }}" value="{{ old('preferred_date') }}"></div><div class="field"><label for="ptype">Visit type</label><select id="ptype" name="visit_type"><option>General consultation</option><option>Follow-up</option><option>Other enquiry</option></select></div><div class="field full"><label for="pnote">Message (no sensitive medical details)</label><textarea id="pnote" name="message" maxlength="1000" placeholder="Preferred time or general request">{{ old('message') }}</textarea></div><div class="field full"><button class="btn" type="submit">Send appointment request →</button><div class="status" id="appointmentStatus" role="status"></div></div></form></div>
<div class="form-card reveal delay1" id="helpdesk"><h3>Patient helpdesk</h3><p>Grievance, bill or record-copy enquiry</p><form id="helpForm" class="formgrid" method="POST" action="{{ route('helpdesk.store') }}">
@csrf<div class="field"><label for="hname">Your name</label><input id="hname" name="name" required maxlength="120" value="{{ old('name') }}"></div><div class="field"><label for="hcontact">Phone or email</label><input id="hcontact" name="contact" required maxlength="120" value="{{ old('contact') }}"></div><div class="field full"><label for="htype">Request type</label><select id="htype" name="request_type"><option>Grievance / complaint</option><option>Itemized bill copy</option><option>Prescription / report copy</option><option>General enquiry</option></select></div><div class="field full"><label for="hmessage">Brief description</label><textarea id="hmessage" name="description" required maxlength="2000" placeholder="Please avoid detailed medical information.">{{ old('description') }}</textarea></div><div class="field full"><button class="btn light" type="submit">Submit helpdesk request →</button><div class="status" id="helpStatus" role="status"></div></div></form></div></div></div></section>
<section class="content contact" id="contact"><div class="wrap"><div class="section-top reveal"><div><span class="kicker">Find us</span><h2>Come say hello.</h2></div><p>Replace the sample address and map location with the clinic's real verified details.</p></div><div class="contact-grid"><div class="contact-info reveal"><div class="contact-line"><div class="iconbox">⌖</div><div><b>Clinic address</b><span>[Clinic address], Maharashtra, India</span></div></div><div class="contact-line"><div class="iconbox">☎</div><div><b>Call us</b><span>+91 98765 43210 (demo)</span></div></div><div class="contact-line"><div class="iconbox">✉</div><div><b>Email</b><span>hello@vioracare.example (demo)</span></div></div><div class="contact-line"><div class="iconbox">◷</div><div><b>Working hours</b><span>Mon–Sat · 9 AM–1 PM, 5 PM–8 PM (demo)</span></div></div><div class="contact-line"><div class="iconbox">▣</div><div><b>Clinic registration</b><span>[Registration number] · Valid until [date]</span></div></div></div><div class="reveal delay1"><div class="map"><iframe title="Map showing Mumbai, Maharashtra (placeholder location)" loading="lazy" src="https://www.google.com/maps?q=Mumbai%2C%20Maharashtra&output=embed"></iframe></div><p class="map-note">Map currently shows Mumbai as a placeholder only. Replace it with the exact clinic location before launch.</p></div></div></div></section>
</main>
<footer><div class="wrap"><div class="footgrid"><div><a class="brand" href="#home" style="color:white"><span class="brandmark">✚</span><span>VioraCare<small style="color:#a9c9be">CLINIC · WELLNESS · TRUST</small></span></a><p>A sample clinic website concept built around clear information and a welcoming patient experience.</p></div><div><h4>Explore</h4><div class="footlinks"><a href="#services">Services</a><a href="#doctor">Doctor profile</a><a href="#fees">Fees & rates</a><a href="#patients">Patient rights</a></div></div><div><h4>Important note</h4><p>Registration: [Clinic registration number]<br>Validity: [Validity date]</p><p>All sample clinic details, fees and credentials must be replaced with verified information before publication.</p></div></div><div class="copyright"><span>© <span id="year"></span> VioraCare Clinic · Demo website</span><span>Designed for a thoughtful patient experience.</span></div></div></footer>
<script>
const feeData = @json($fees->map(fn($fee) => [$fee->service_name, $fee->category, (float) $fee->price])->values());
const feeRows=document.getElementById('feeRows');
function drawFees(){const q=document.getElementById('feeSearch').value.trim().toLowerCase(),c=document.getElementById('feeCategory').value;const filtered=feeData.filter(x=>(c==='all'||x[1]===c)&&x[0].toLowerCase().includes(q));const lang=document.getElementById('lang')?.value||'en';const names=window.feeNames?.[lang]||{};const cats=window.feeCats?.[lang]||{};const empty=({en:'No matching service found.',hi:'कोई मिलती-जुलती सेवा नहीं मिली।',mr:'जुळणारी सेवा सापडली नाही.'})[lang];feeRows.innerHTML=filtered.length?filtered.map(x=>`<tr><td>${names[x[0]]||x[0]}</td><td>${cats[x[1]]||x[1]}</td><td class="amount">₹${x[2].toLocaleString('en-IN')}</td></tr>`).join(''):`<tr><td colspan="3">${empty}</td></tr>`}
document.getElementById('feeSearch').addEventListener('input',drawFees);document.getElementById('feeCategory').addEventListener('change',drawFees);drawFees();
document.getElementById('year').textContent=new Date().getFullYear();
document.getElementById('hamb').addEventListener('click',()=>document.getElementById('links').classList.toggle('open'));
document.querySelectorAll('.links a').forEach(a=>a.addEventListener('click',()=>document.getElementById('links').classList.remove('open')));
const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('visible');observer.unobserve(entry.target)}}),{threshold:.12});
document.querySelectorAll('.reveal').forEach(el=>observer.observe(el));

// Complete page translations: visible copy, navigation, cards, tables,
// form labels/placeholders, accessibility labels and footer.
const translations = {
  en: {
    "Thoughtful healthcare, designed around you":"Thoughtful healthcare, designed around you",
    "Emergency assistance:":"Emergency assistance:",
    "CLINIC · WELLNESS · TRUST":"CLINIC · WELLNESS · TRUST",
    "Services":"Services","Our doctor":"Our doctor","Fees":"Fees","Patient care":"Patient care","Contact":"Contact",
    "Book a visit":"Book a visit","A calmer kind of healthcare":"A calmer kind of healthcare",
    "Care that feels":"Care that feels","closer.":"closer.","Health that moves you forward.":"Health that moves you forward.",
    "A welcoming clinic experience with clear information, thoughtful consultations and transparent service pricing — all in one place.":"A welcoming clinic experience with clear information, thoughtful consultations and transparent service pricing — all in one place.",
    "Schedule a consultation":"Schedule a consultation","Explore our fees":"Explore our fees",
    "Patient-first approach":"Patient-first approach","Clear pricing":"Clear pricing","Easy access":"Easy access",
    "CARE WITH":"CARE WITH","CONFIDENCE":"CONFIDENCE","Here for your health":"Here for your health","Every step of the way":"Every step of the way",
    "PERSON-CENTRED CARE":"PERSON-CENTRED CARE","LANGUAGE OPTIONS":"LANGUAGE OPTIONS","PRICE TRANSPARENCY GOAL":"PRICE TRANSPARENCY GOAL","ONLINE INFORMATION ACCESS":"ONLINE INFORMATION ACCESS",
    "What we offer":"What we offer","Care for everyday":"Care for everyday","health needs.":"health needs.",
    "Use this section to show the clinic's real services. The sample service descriptions below should be edited to match the facilities actually available.":"Use this section to show the clinic's real services. The sample service descriptions below should be edited to match the facilities actually available.",
    "General consultation":"General consultation","Routine doctor consultation, health discussions and follow-up visits.":"Routine doctor consultation, health discussions and follow-up visits.",
    "Pathology & diagnostics":"Pathology & diagnostics","List blood tests and diagnostic services only if offered at the clinic.":"List blood tests and diagnostic services only if offered at the clinic.",
    "Preventive health":"Preventive health","Preventive care information and routine health screening services.":"Preventive care information and routine health screening services.",
    "Reports & records":"Reports & records","Information about requesting copies of prescriptions, reports and bills.":"Information about requesting copies of prescriptions, reports and bills.",
    "Follow-up support":"Follow-up support","Clinic timings, follow-up information and patient assistance contacts.":"Clinic timings, follow-up information and patient assistance contacts.",
    "Referral information":"Referral information","Clearly show emergency arrangements and referral hospital details.":"Clearly show emergency arrangements and referral hospital details.",
    "Meet your care team":"Meet your care team","Experience matters.":"Experience matters.","So does listening.":"So does listening.",
    "Introduce your clinic's doctor here with accurate qualifications, specialty and consultation schedule. Never publish unverified credentials or registration details.":"Introduce your clinic's doctor here with accurate qualifications, specialty and consultation schedule. Never publish unverified credentials or registration details.",
    "Dr. Aditi Sharma":"Dr. Aditi Sharma","General Physician · Demo profile":"General Physician · Demo profile",
    "Qualification":"Qualification","MBBS — sample; verify before use":"MBBS — sample; verify before use","Registration no.":"Registration no.","[Enter verified council number]":"[Enter verified council number]",
    "Consultation":"Consultation","Mon–Sat · 9 AM–1 PM":"Mon–Sat · 9 AM–1 PM","Verification":"Verification","[Official council KYD link]":"[Official council KYD link]",
    "VERIFIED DETAILS":"VERIFIED DETAILS","Update with official credentials":"Update with official credentials","Request a consultation":"Request a consultation",
    "No surprises":"No surprises","Simple, transparent":"Simple, transparent","service fees.":"service fees.",
    "Search by service or filter by category. These are illustrative demo prices in INR, not verified clinic tariffs. Replace them with the clinic's approved rate list before going live.":"Search by service or filter by category. These are illustrative demo prices in INR, not verified clinic tariffs. Replace them with the clinic's approved rate list before going live.",
    "Clinic rate card":"Clinic rate card","Search a service…":"Search a service…","All categories":"All categories",
    "Service / test":"Service / test","Category":"Category","Demo fee":"Demo fee",
    "Procedure":"Procedure","Diagnostic":"Diagnostic","Imaging":"Imaging",
    "* Illustrative sample rates only. Actual charges, inclusions and availability must be confirmed by the clinic. Downloadable Marathi, Hindi and English rate cards can be prepared from the final approved tariff.":"* Illustrative sample rates only. Actual charges, inclusions and availability must be confirmed by the clinic. Downloadable Marathi, Hindi and English rate cards can be prepared from the final approved tariff.",
    "Your voice matters":"Your voice matters","Patient rights &":"Patient rights &","support desk.":"support desk.",
    "Make essential patient information easy to find. Confirm the final wording with the applicable Maharashtra rules and the clinic's legal/compliance adviser.":"Make essential patient information easy to find. Confirm the final wording with the applicable Maharashtra rules and the clinic's legal/compliance adviser.",
    "PATIENT RIGHTS":"PATIENT RIGHTS","Know what to expect.":"Know what to expect.",
    "Information about diagnosis and estimated costs.":"Information about diagnosis and estimated costs.","Request an itemized bill.":"Request an itemized bill.",
    "Ask about access to prescriptions and medical records.":"Ask about access to prescriptions and medical records.",
    "Understand consent and privacy practices.":"Understand consent and privacy practices.","Know how to contact the clinic with a concern.":"Know how to contact the clinic with a concern.",
    "GRIEVANCE REDRESSAL":"GRIEVANCE REDRESSAL","We're here to listen.":"We're here to listen.",
    "Grievance officer:":"Grievance officer:","[Enter name]":"[Enter name]","Phone:":"Phone:","[Enter verified phone]":"[Enter verified phone]",
    "Email:":"Email:","[Enter official email]":"[Enter official email]",
    "Use the request form below. For urgent medical needs, call local emergency services or attend the nearest emergency department.":"Use the request form below. For urgent medical needs, call local emergency services or attend the nearest emergency department.",
    "Contact helpdesk":"Contact helpdesk","Plan your visit":"Plan your visit","Good to know":"Good to know","before you arrive.":"before you arrive.",
    "Keep opening hours, emergency arrangements and location information current. Only publish facilities and referral arrangements that are confirmed.":"Keep opening hours, emergency arrangements and location information current. Only publish facilities and referral arrangements that are confirmed.",
    "OPD hours":"OPD hours","Monday–Saturday":"Monday–Saturday","Sunday: By appointment (demo)":"Sunday: By appointment (demo)",
    "Emergency information":"Emergency information","Emergency stabilization: [Confirm availability]":"Emergency stabilization: [Confirm availability]","Ambulance: [Verified number]":"Ambulance: [Verified number]","Referral hospital: [Hospital name]":"Referral hospital: [Hospital name]",
    "Find the clinic":"Find the clinic","[Enter full clinic address], Maharashtra, India":"[Enter full clinic address], Maharashtra, India","View location ↓":"View location ↓",
    "Let's get you started":"Let's get you started","Request an appointment.":"Request an appointment.",
    "Share basic contact details and a preferred date. Your request is submitted securely and the clinic team can review it. Please do not include sensitive medical details.":"Share basic contact details and a preferred date. Your request is submitted securely and the clinic team can review it. Please do not include sensitive medical details.",
    "Book a clinic visit":"Book a clinic visit","Appointment request form":"Appointment request form","Your name":"Your name","Phone number":"Phone number",
    "Preferred date":"Preferred date","Visit type":"Visit type","Follow-up":"Follow-up","Other enquiry":"Other enquiry",
    "Message (no sensitive medical details)":"Message (no sensitive medical details)","Preferred time or general request":"Preferred time or general request","Send demo request →":"Send demo request →",
    "Patient helpdesk":"Patient helpdesk","Grievance, bill or record-copy enquiry":"Grievance, bill or record-copy enquiry","Phone or email":"Phone or email",
    "Request type":"Request type","Grievance / complaint":"Grievance / complaint","Itemized bill copy":"Itemized bill copy",
    "Prescription / report copy":"Prescription / report copy","General enquiry":"General enquiry","Brief description":"Brief description",
    "Please avoid detailed medical information.":"Please avoid detailed medical information.","Submit demo request →":"Submit demo request →",
    "Find us":"Find us","Come say hello.":"Come say hello.","Replace the sample address and map location with the clinic's real verified details.":"Replace the sample address and map location with the clinic's real verified details.",
    "Clinic address":"Clinic address","[Clinic address], Maharashtra, India":"[Clinic address], Maharashtra, India",
    "Call us":"Call us","+91 98765 43210 (demo)":"+91 98765 43210 (demo)","hello@vioracare.example (demo)":"hello@vioracare.example (demo)",
    "Working hours":"Working hours","Mon–Sat · 9 AM–1 PM, 5 PM–8 PM (demo)":"Mon–Sat · 9 AM–1 PM, 5 PM–8 PM (demo)",
    "Clinic registration":"Clinic registration","[Registration number] · Valid until [date]":"[Registration number] · Valid until [date]",
    "Map currently shows Mumbai as a placeholder only. Replace it with the exact clinic location before launch.":"Map currently shows Mumbai as a placeholder only. Replace it with the exact clinic location before launch.",
    "Explore":"Explore","Fees & rates":"Fees & rates","Important note":"Important note",
    "A sample clinic website concept built around clear information and a welcoming patient experience.":"A sample clinic website concept built around clear information and a welcoming patient experience.",
    "All sample clinic details, fees and credentials must be replaced with verified information before publication.":"All sample clinic details, fees and credentials must be replaced with verified information before publication.",
    "Designed for a thoughtful patient experience.":"Designed for a thoughtful patient experience.",
    "No matching service found.":"No matching service found.",
    "Demo mode: nothing was sent or stored. Connect a secure backend and clinic email/CRM to receive real submissions.":"Demo mode: nothing was sent or stored. Connect a secure backend and clinic email/CRM to receive real submissions."
  },
  hi: {
    "Thoughtful healthcare, designed around you":"आपके लिए सोच-समझकर बनाई गई स्वास्थ्य सेवा",
    "Emergency assistance:":"आपातकालीन सहायता:",
    "CLINIC · WELLNESS · TRUST":"क्लिनिक · स्वास्थ्य · विश्वास",
    "Services":"सेवाएँ","Our doctor":"हमारे डॉक्टर","Fees":"शुल्क","Patient care":"मरीज़ों की देखभाल","Contact":"संपर्क",
    "Book a visit":"अपॉइंटमेंट लें","A calmer kind of healthcare":"स्वास्थ्य सेवा का एक सुकूनभरा अनुभव",
    "Care that feels":"अपनापन देने वाली","closer.":"देखभाल।","Health that moves you forward.":"स्वास्थ्य जो आपको आगे बढ़ाए।",
    "A welcoming clinic experience with clear information, thoughtful consultations and transparent service pricing — all in one place.":"क्लिनिक की स्पष्ट जानकारी, परामर्श और सेवाओं की पारदर्शी कीमतें — सब कुछ एक ही जगह।",
    "Schedule a consultation":"परामर्श बुक करें","Explore our fees":"हमारे शुल्क देखें",
    "Patient-first approach":"मरीज़ पहले","Clear pricing":"स्पष्ट शुल्क","Easy access":"आसान पहुँच",
    "CARE WITH":"देखभाल और","CONFIDENCE":"विश्वास","Here for your health":"आपकी सेहत के लिए","Every step of the way":"हर कदम पर आपका साथ",
    "PERSON-CENTRED CARE":"मरीज़-केंद्रित देखभाल","LANGUAGE OPTIONS":"भाषा विकल्प","PRICE TRANSPARENCY GOAL":"पारदर्शी शुल्क","ONLINE INFORMATION ACCESS":"ऑनलाइन जानकारी",
    "What we offer":"हमारी सेवाएँ","Care for everyday":"रोज़मर्रा की सेहत के लिए","health needs.":"देखभाल।",
    "Use this section to show the clinic's real services. The sample service descriptions below should be edited to match the facilities actually available.":"यहाँ क्लिनिक की वास्तविक सेवाएँ दिखाएँ। नीचे दिए नमूना विवरण को उपलब्ध सुविधाओं के अनुसार बदलें।",
    "General consultation":"सामान्य परामर्श","Routine doctor consultation, health discussions and follow-up visits.":"डॉक्टर से सामान्य परामर्श, स्वास्थ्य चर्चा और फॉलो-अप विज़िट।",
    "Pathology & diagnostics":"पैथोलॉजी और जाँच","List blood tests and diagnostic services only if offered at the clinic.":"केवल क्लिनिक में उपलब्ध रक्त जाँच और डायग्नोस्टिक सेवाएँ लिखें।",
    "Preventive health":"निवारक स्वास्थ्य सेवा","Preventive care information and routine health screening services.":"निवारक देखभाल और नियमित स्वास्थ्य जाँच की जानकारी।",
    "Reports & records":"रिपोर्ट और रिकॉर्ड","Information about requesting copies of prescriptions, reports and bills.":"पर्चे, रिपोर्ट और बिल की प्रतियाँ प्राप्त करने की जानकारी।",
    "Follow-up support":"फॉलो-अप सहायता","Clinic timings, follow-up information and patient assistance contacts.":"क्लिनिक का समय, फॉलो-अप और मरीज़ सहायता संपर्क।",
    "Referral information":"रेफरल जानकारी","Clearly show emergency arrangements and referral hospital details.":"आपातकालीन व्यवस्था और रेफरल अस्पताल की जानकारी स्पष्ट दिखाएँ।",
    "Meet your care team":"अपनी चिकित्सा टीम से मिलें","Experience matters.":"अनुभव मायने रखता है।","So does listening.":"आपकी बात सुनना भी।",
    "Introduce your clinic's doctor here with accurate qualifications, specialty and consultation schedule. Never publish unverified credentials or registration details.":"यहाँ डॉक्टर की सही योग्यता, विशेषज्ञता और परामर्श समय दें। बिना सत्यापन की जानकारी प्रकाशित न करें।",
    "Dr. Aditi Sharma":"डॉ. अदिति शर्मा","General Physician · Demo profile":"जनरल फिज़िशियन · नमूना प्रोफ़ाइल",
    "Qualification":"योग्यता","MBBS — sample; verify before use":"MBBS — नमूना; उपयोग से पहले सत्यापित करें","Registration no.":"पंजीकरण संख्या","[Enter verified council number]":"[सत्यापित काउंसिल नंबर दर्ज करें]",
    "Consultation":"परामर्श","Mon–Sat · 9 AM–1 PM":"सोम–शनि · सुबह 9–दोपहर 1","Verification":"सत्यापन","[Official council KYD link]":"[आधिकारिक काउंसिल KYD लिंक]",
    "VERIFIED DETAILS":"सत्यापित विवरण","Update with official credentials":"आधिकारिक योग्यता से अपडेट करें","Request a consultation":"परामर्श का अनुरोध करें",
    "No surprises":"कोई छिपा शुल्क नहीं","Simple, transparent":"सरल और पारदर्शी","service fees.":"सेवा शुल्क।",
    "Search by service or filter by category. These are illustrative demo prices in INR, not verified clinic tariffs. Replace them with the clinic's approved rate list before going live.":"सेवा खोजें या श्रेणी चुनें। ये केवल उदाहरण के लिए रुपये में नमूना कीमतें हैं, वास्तविक क्लिनिक शुल्क नहीं। लाइव करने से पहले स्वीकृत दरें डालें।",
    "Clinic rate card":"क्लिनिक दर सूची · नमूना","Search a service…":"सेवा खोजें…","All categories":"सभी श्रेणियाँ",
    "Service / test":"सेवा / जाँच","Category":"श्रेणी","Demo fee":"नमूना शुल्क",
    "Procedure":"प्रक्रिया","Diagnostic":"डायग्नोस्टिक","Imaging":"इमेजिंग",
    "* Illustrative sample rates only. Actual charges, inclusions and availability must be confirmed by the clinic. Downloadable Marathi, Hindi and English rate cards can be prepared from the final approved tariff.":"* ये केवल उदाहरण दरें हैं। वास्तविक शुल्क, शामिल सेवाएँ और उपलब्धता क्लिनिक से सत्यापित करें। स्वीकृत दरों से मराठी, हिंदी और अंग्रेज़ी रेट कार्ड बनाए जा सकते हैं।",
    "Your voice matters":"आपकी बात महत्वपूर्ण है","Patient rights &":"मरीज़ों के अधिकार और","support desk.":"सहायता केंद्र।",
    "Make essential patient information easy to find. Confirm the final wording with the applicable Maharashtra rules and the clinic's legal/compliance adviser.":"मरीज़ों की ज़रूरी जानकारी आसानी से उपलब्ध रखें। अंतिम भाषा महाराष्ट्र के लागू नियमों और क्लिनिक के अनुपालन सलाहकार से सत्यापित करें।",
    "PATIENT RIGHTS":"मरीज़ों के अधिकार","Know what to expect.":"अपने अधिकार जानें।",
    "Information about diagnosis and estimated costs.":"निदान और अनुमानित खर्च की जानकारी।","Request an itemized bill.":"विस्तृत बिल माँगें।",
    "Ask about access to prescriptions and medical records.":"पर्चे और मेडिकल रिकॉर्ड प्राप्त करने की प्रक्रिया पूछें।",
    "Understand consent and privacy practices.":"सहमति और गोपनीयता की प्रक्रिया समझें।","Know how to contact the clinic with a concern.":"शिकायत के लिए क्लिनिक से संपर्क जानें।",
    "GRIEVANCE REDRESSAL":"शिकायत निवारण","We're here to listen.":"हम आपकी बात सुनने के लिए हैं।",
    "Grievance officer:":"शिकायत अधिकारी:","[Enter name]":"[नाम दर्ज करें]","Phone:":"फ़ोन:","[Enter verified phone]":"[सत्यापित फ़ोन नंबर दर्ज करें]",
    "Email:":"ईमेल:","[Enter official email]":"[आधिकारिक ईमेल दर्ज करें]",
    "Use the request form below. For urgent medical needs, call local emergency services or attend the nearest emergency department.":"नीचे दिया फ़ॉर्म इस्तेमाल करें। तत्काल चिकित्सा सहायता के लिए स्थानीय आपातकालीन सेवा या नज़दीकी इमरजेंसी विभाग जाएँ।",
    "Contact helpdesk":"हेल्पडेस्क से संपर्क करें","Plan your visit":"अपनी विज़िट की योजना बनाएँ","Good to know":"जानना उपयोगी है","before you arrive.":"आने से पहले।",
    "Keep opening hours, emergency arrangements and location information current. Only publish facilities and referral arrangements that are confirmed.":"समय, आपातकालीन व्यवस्था और पता अपडेट रखें। केवल सत्यापित सुविधाएँ और रेफरल जानकारी प्रकाशित करें।",
    "OPD hours":"ओपीडी का समय","Monday–Saturday":"सोमवार–शनिवार","Sunday: By appointment (demo)":"रविवार: अपॉइंटमेंट से (नमूना)",
    "Emergency information":"आपातकालीन जानकारी","Emergency stabilization: [Confirm availability]":"आपातकालीन प्राथमिक सहायता: [उपलब्धता की पुष्टि करें]","Ambulance: [Verified number]":"एम्बुलेंस: [सत्यापित नंबर]","Referral hospital: [Hospital name]":"रेफरल अस्पताल: [अस्पताल का नाम]",
    "Find the clinic":"क्लिनिक का पता","[Enter full clinic address], Maharashtra, India":"[पूरा क्लिनिक पता दर्ज करें], महाराष्ट्र, भारत","View location ↓":"लोकेशन देखें ↓",
    "Let's get you started":"शुरुआत करें","Request an appointment.":"अपॉइंटमेंट का अनुरोध करें।",
    "Share basic contact details and a preferred date. Your request is submitted securely and the clinic team can review it. Please do not include sensitive medical details.":"अपनी संपर्क जानकारी और पसंदीदा तारीख दें। यह डेमो फ़ॉर्म जानकारी भेजता या सेव नहीं करता। वास्तविक अनुरोध लेने से पहले सुरक्षित बैकएंड जोड़ें।",
    "Book a clinic visit":"क्लिनिक विज़िट बुक करें","Appointment request form":"अपॉइंटमेंट अनुरोध फ़ॉर्म","Your name":"आपका नाम","Phone number":"फ़ोन नंबर",
    "Preferred date":"पसंदीदा तारीख","Visit type":"विज़िट का प्रकार","Follow-up":"फॉलो-अप","Other enquiry":"अन्य पूछताछ",
    "Message (no sensitive medical details)":"संदेश (संवेदनशील मेडिकल जानकारी न दें)","Preferred time or general request":"पसंदीदा समय या सामान्य अनुरोध","Send demo request →":"नमूना अनुरोध भेजें →",
    "Patient helpdesk":"मरीज़ सहायता केंद्र","Grievance, bill or record-copy enquiry":"शिकायत, बिल या रिकॉर्ड कॉपी संबंधी पूछताछ","Phone or email":"फ़ोन या ईमेल",
    "Request type":"अनुरोध का प्रकार","Grievance / complaint":"शिकायत","Itemized bill copy":"विस्तृत बिल की कॉपी",
    "Prescription / report copy":"पर्चे / रिपोर्ट की कॉपी","General enquiry":"सामान्य पूछताछ","Brief description":"संक्षिप्त विवरण",
    "Please avoid detailed medical information.":"कृपया विस्तृत मेडिकल जानकारी न दें।","Submit demo request →":"नमूना अनुरोध जमा करें →",
    "Find us":"हमसे मिलें","Come say hello.":"आइए, हमसे मिलें।","Replace the sample address and map location with the clinic's real verified details.":"नमूना पते और मैप को क्लिनिक की वास्तविक सत्यापित जानकारी से बदलें।",
    "Clinic address":"क्लिनिक का पता","[Clinic address], Maharashtra, India":"[क्लिनिक का पता], महाराष्ट्र, भारत",
    "Call us":"हमें कॉल करें","+91 98765 43210 (demo)":"+91 98765 43210 (नमूना)","hello@vioracare.example (demo)":"hello@vioracare.example (नमूना)",
    "Working hours":"कामकाज का समय","Mon–Sat · 9 AM–1 PM, 5 PM–8 PM (demo)":"सोम–शनि · सुबह 9–दोपहर 1, शाम 5–8 (नमूना)",
    "Clinic registration":"क्लिनिक पंजीकरण","[Registration number] · Valid until [date]":"[पंजीकरण संख्या] · [तारीख] तक मान्य",
    "Map currently shows Mumbai as a placeholder only. Replace it with the exact clinic location before launch.":"मैप में अभी केवल नमूने के लिए मुंबई दिखाया गया है। लाइव करने से पहले सही क्लिनिक लोकेशन डालें।",
    "Explore":"जानकारी","Fees & rates":"शुल्क और दरें","Important note":"महत्वपूर्ण सूचना",
    "A sample clinic website concept built around clear information and a welcoming patient experience.":"स्पष्ट जानकारी और बेहतर मरीज़ अनुभव के लिए बनाई गई नमूना क्लिनिक वेबसाइट।",
    "All sample clinic details, fees and credentials must be replaced with verified information before publication.":"प्रकाशित करने से पहले सभी नमूना विवरण, शुल्क और योग्यताएँ सत्यापित जानकारी से बदलें।",
    "Designed for a thoughtful patient experience.":"मरीज़ों के बेहतर अनुभव के लिए डिज़ाइन की गई।",
    "No matching service found.":"कोई मिलती-जुलती सेवा नहीं मिली।",
    "Demo mode: nothing was sent or stored. Connect a secure backend and clinic email/CRM to receive real submissions.":"डेमो मोड: कोई जानकारी भेजी या सेव नहीं हुई। वास्तविक अनुरोध पाने के लिए सुरक्षित बैकएंड और क्लिनिक ईमेल/CRM जोड़ें।"
  },
  mr: {
    "Thoughtful healthcare, designed around you":"तुमच्यासाठी विचारपूर्वक तयार केलेली आरोग्यसेवा",
    "Emergency assistance:":"आपत्कालीन मदत:",
    "CLINIC · WELLNESS · TRUST":"क्लिनिक · आरोग्य · विश्वास",
    "Services":"सेवा","Our doctor":"आमचे डॉक्टर","Fees":"शुल्क","Patient care":"रुग्णसेवा","Contact":"संपर्क",
    "Book a visit":"भेटीची वेळ ठरवा","A calmer kind of healthcare":"आरोग्यसेवेचा अधिक आपुलकीचा अनुभव",
    "Care that feels":"आपुलकीची काळजी","closer.":"अधिक जवळची.","Health that moves you forward.":"तुम्हाला पुढे नेणारे आरोग्य.",
    "A welcoming clinic experience with clear information, thoughtful consultations and transparent service pricing — all in one place.":"क्लिनिकची स्पष्ट माहिती, विचारपूर्वक सल्लामसलत आणि सेवांचे पारदर्शक दर — सर्व काही एकाच ठिकाणी.",
    "Schedule a consultation":"सल्लामसलतीची वेळ ठरवा","Explore our fees":"आमचे शुल्क पाहा",
    "Patient-first approach":"रुग्णांना प्राधान्य","Clear pricing":"स्पष्ट दर","Easy access":"सुलभ माहिती",
    "CARE WITH":"काळजी आणि","CONFIDENCE":"विश्वास","Here for your health":"तुमच्या आरोग्यासाठी","Every step of the way":"प्रत्येक टप्प्यावर",
    "PERSON-CENTRED CARE":"रुग्णकेंद्रित सेवा","LANGUAGE OPTIONS":"भाषेचे पर्याय","PRICE TRANSPARENCY GOAL":"शुल्कातील पारदर्शकता","ONLINE INFORMATION ACCESS":"ऑनलाइन माहिती",
    "What we offer":"आमच्या सेवा","Care for everyday":"दैनंदिन आरोग्याची","health needs.":"काळजी.",
    "Use this section to show the clinic's real services. The sample service descriptions below should be edited to match the facilities actually available.":"या विभागात क्लिनिकच्या प्रत्यक्ष सेवा दाखवा. खालील नमुना मजकूर उपलब्ध सुविधांनुसार बदला.",
    "General consultation":"सामान्य सल्लामसलत","Routine doctor consultation, health discussions and follow-up visits.":"डॉक्टरांचा नियमित सल्ला, आरोग्यविषयक चर्चा आणि पुढील भेटी.",
    "Pathology & diagnostics":"पॅथॉलॉजी आणि निदान चाचण्या","List blood tests and diagnostic services only if offered at the clinic.":"क्लिनिकमध्ये उपलब्ध असलेल्या रक्तचाचण्या आणि निदान सेवा नमूद करा.",
    "Preventive health":"प्रतिबंधात्मक आरोग्यसेवा","Preventive care information and routine health screening services.":"प्रतिबंधात्मक काळजी आणि नियमित आरोग्य तपासणीची माहिती.",
    "Reports & records":"अहवाल आणि नोंदी","Information about requesting copies of prescriptions, reports and bills.":"प्रिस्क्रिप्शन, अहवाल आणि बिलांच्या प्रती मिळवण्याची माहिती.",
    "Follow-up support":"पुढील भेटीसाठी मदत","Clinic timings, follow-up information and patient assistance contacts.":"क्लिनिकची वेळ, पुढील भेटीची माहिती आणि रुग्ण सहाय्य संपर्क.",
    "Referral information":"रेफरल माहिती","Clearly show emergency arrangements and referral hospital details.":"आपत्कालीन व्यवस्था आणि रेफरल रुग्णालयाची माहिती स्पष्ट दाखवा.",
    "Meet your care team":"तुमच्या वैद्यकीय पथकाशी परिचय","Experience matters.":"अनुभव महत्त्वाचा आहे.","So does listening.":"तुमचे म्हणणे ऐकणेही महत्त्वाचे आहे.",
    "Introduce your clinic's doctor here with accurate qualifications, specialty and consultation schedule. Never publish unverified credentials or registration details.":"येथे डॉक्टरांची अचूक पात्रता, विशेषता आणि सल्लामसलतीची वेळ द्या. अप्रमाणित माहिती प्रकाशित करू नका.",
    "Dr. Aditi Sharma":"डॉ. अदिती शर्मा","General Physician · Demo profile":"सामान्य चिकित्सक · नमुना प्रोफाइल",
    "Qualification":"शैक्षणिक पात्रता","MBBS — sample; verify before use":"MBBS — नमुना; वापरण्यापूर्वी पडताळा","Registration no.":"नोंदणी क्रमांक","[Enter verified council number]":"[पडताळलेला वैद्यकीय परिषद क्रमांक भरा]",
    "Consultation":"सल्लामसलत","Mon–Sat · 9 AM–1 PM":"सोम–शनि · सकाळी ९ ते दुपारी १","Verification":"पडताळणी","[Official council KYD link]":"[अधिकृत वैद्यकीय परिषद KYD लिंक]",
    "VERIFIED DETAILS":"पडताळलेली माहिती","Update with official credentials":"अधिकृत पात्रतेनुसार अद्ययावत करा","Request a consultation":"सल्लामसलतीची विनंती करा",
    "No surprises":"लपविलेले शुल्क नाही","Simple, transparent":"सोपे आणि पारदर्शक","service fees.":"सेवा शुल्क.",
    "Search by service or filter by category. These are illustrative demo prices in INR, not verified clinic tariffs. Replace them with the clinic's approved rate list before going live.":"सेवेचे नाव शोधा किंवा प्रकारानुसार निवडा. हे फक्त उदाहरणासाठीचे रुपये दर आहेत; क्लिनिकचे अधिकृत दर नाहीत. वेबसाइट सुरू करण्यापूर्वी मंजूर दर भरा.",
    "Clinic rate card":"क्लिनिक दरपत्रक · नमुना","Search a service…":"सेवा शोधा…","All categories":"सर्व प्रकार",
    "Service / test":"सेवा / चाचणी","Category":"प्रकार","Demo fee":"नमुना शुल्क",
    "Procedure":"प्रक्रिया","Diagnostic":"निदान चाचणी","Imaging":"इमेजिंग",
    "* Illustrative sample rates only. Actual charges, inclusions and availability must be confirmed by the clinic. Downloadable Marathi, Hindi and English rate cards can be prepared from the final approved tariff.":"* हे केवळ उदाहरणार्थ दर आहेत. प्रत्यक्ष शुल्क, समाविष्ट सेवा आणि उपलब्धता क्लिनिककडून निश्चित करून घ्या. मंजूर दरांनुसार मराठी, हिंदी आणि इंग्रजी दरपत्रके तयार करता येतील.",
    "Your voice matters":"तुमचे मत महत्त्वाचे आहे","Patient rights &":"रुग्णांचे हक्क आणि","support desk.":"सहाय्य कक्ष.",
    "Make essential patient information easy to find. Confirm the final wording with the applicable Maharashtra rules and the clinic's legal/compliance adviser.":"रुग्णांसाठी आवश्यक माहिती सहज उपलब्ध ठेवा. अंतिम मजकूर महाराष्ट्रातील लागू नियम आणि क्लिनिकच्या अनुपालन सल्लागाराकडून तपासून घ्या.",
    "PATIENT RIGHTS":"रुग्णांचे हक्क","Know what to expect.":"तुमचे हक्क जाणून घ्या.",
    "Information about diagnosis and estimated costs.":"निदान आणि अंदाजित खर्चाची माहिती.","Request an itemized bill.":"तपशीलवार बिल मागवा.",
    "Ask about access to prescriptions and medical records.":"प्रिस्क्रिप्शन आणि वैद्यकीय नोंदी मिळवण्याची प्रक्रिया विचारा.",
    "Understand consent and privacy practices.":"संमती आणि गोपनीयतेची प्रक्रिया समजून घ्या.","Know how to contact the clinic with a concern.":"तक्रारीसाठी क्लिनिकशी संपर्क कसा साधायचा ते जाणून घ्या.",
    "GRIEVANCE REDRESSAL":"तक्रार निवारण","We're here to listen.":"आम्ही तुमचे म्हणणे ऐकण्यासाठी आहोत.",
    "Grievance officer:":"तक्रार निवारण अधिकारी:","[Enter name]":"[नाव भरा]","Phone:":"फोन:","[Enter verified phone]":"[पडताळलेला फोन क्रमांक भरा]",
    "Email:":"ईमेल:","[Enter official email]":"[अधिकृत ईमेल भरा]",
    "Use the request form below. For urgent medical needs, call local emergency services or attend the nearest emergency department.":"खालील विनंती फॉर्म वापरा. तातडीच्या वैद्यकीय मदतीसाठी स्थानिक आपत्कालीन सेवांशी संपर्क साधा किंवा जवळच्या आपत्कालीन विभागात जा.",
    "Contact helpdesk":"सहाय्य कक्षाशी संपर्क करा","Plan your visit":"तुमच्या भेटीचे नियोजन करा","Good to know":"उपयुक्त माहिती","before you arrive.":"येण्यापूर्वी.",
    "Keep opening hours, emergency arrangements and location information current. Only publish facilities and referral arrangements that are confirmed.":"कामकाजाची वेळ, आपत्कालीन व्यवस्था आणि पत्ता अद्ययावत ठेवा. फक्त खात्रीशीर सुविधा आणि रेफरल माहितीच प्रकाशित करा.",
    "OPD hours":"ओपीडीची वेळ","Monday–Saturday":"सोमवार–शनिवार","Sunday: By appointment (demo)":"रविवार: पूर्वनियोजित भेटीनुसार (नमुना)",
    "Emergency information":"आपत्कालीन माहिती","Emergency stabilization: [Confirm availability]":"आपत्कालीन प्राथमिक उपचार: [उपलब्धतेची खात्री करा]","Ambulance: [Verified number]":"रुग्णवाहिका: [पडताळलेला क्रमांक]","Referral hospital: [Hospital name]":"रेफरल रुग्णालय: [रुग्णालयाचे नाव]",
    "Find the clinic":"क्लिनिकचा पत्ता","[Enter full clinic address], Maharashtra, India":"[क्लिनिकचा संपूर्ण पत्ता भरा], महाराष्ट्र, भारत","View location ↓":"ठिकाण पाहा ↓",
    "Let's get you started":"चला, सुरुवात करूया","Request an appointment.":"भेटीची विनंती करा.",
    "Share basic contact details and a preferred date. Your request is submitted securely and the clinic team can review it. Please do not include sensitive medical details.":"तुमची संपर्क माहिती आणि पसंतीची तारीख द्या. हा डेमो फॉर्म माहिती पाठवत किंवा साठवत नाही. प्रत्यक्ष विनंत्या स्वीकारण्यापूर्वी सुरक्षित बॅकएंड जोडा.",
    "Book a clinic visit":"क्लिनिक भेटीची वेळ ठरवा","Appointment request form":"भेटीच्या विनंतीचा फॉर्म","Your name":"तुमचे नाव","Phone number":"फोन क्रमांक",
    "Preferred date":"पसंतीची तारीख","Visit type":"भेटीचा प्रकार","Follow-up":"पुढील भेट","Other enquiry":"इतर चौकशी",
    "Message (no sensitive medical details)":"संदेश (संवेदनशील वैद्यकीय माहिती देऊ नका)","Preferred time or general request":"पसंतीची वेळ किंवा सर्वसाधारण विनंती","Send demo request →":"नमुना विनंती पाठवा →",
    "Patient helpdesk":"रुग्ण सहाय्य कक्ष","Grievance, bill or record-copy enquiry":"तक्रार, बिल किंवा नोंदींच्या प्रतींबाबत चौकशी","Phone or email":"फोन किंवा ईमेल",
    "Request type":"विनंतीचा प्रकार","Grievance / complaint":"तक्रार","Itemized bill copy":"तपशीलवार बिलाची प्रत",
    "Prescription / report copy":"प्रिस्क्रिप्शन / अहवालाची प्रत","General enquiry":"सर्वसाधारण चौकशी","Brief description":"थोडक्यात माहिती",
    "Please avoid detailed medical information.":"कृपया सविस्तर वैद्यकीय माहिती देऊ नका.","Submit demo request →":"नमुना विनंती सादर करा →",
    "Find us":"आमचा पत्ता","Come say hello.":"आम्हाला भेट द्या.","Replace the sample address and map location with the clinic's real verified details.":"नमुना पत्ता आणि नकाशाऐवजी क्लिनिकचा खरा पडताळलेला पत्ता भरा.",
    "Clinic address":"क्लिनिकचा पत्ता","[Clinic address], Maharashtra, India":"[क्लिनिकचा पत्ता], महाराष्ट्र, भारत",
    "Call us":"आम्हाला फोन करा","+91 98765 43210 (demo)":"+91 98765 43210 (नमुना)","hello@vioracare.example (demo)":"hello@vioracare.example (नमुना)",
    "Working hours":"कामकाजाची वेळ","Mon–Sat · 9 AM–1 PM, 5 PM–8 PM (demo)":"सोम–शनि · सकाळी ९–दुपारी १, संध्याकाळी ५–८ (नमुना)",
    "Clinic registration":"क्लिनिक नोंदणी","[Registration number] · Valid until [date]":"[नोंदणी क्रमांक] · [तारखेपर्यंत] वैध",
    "Map currently shows Mumbai as a placeholder only. Replace it with the exact clinic location before launch.":"नकाशावर सध्या फक्त नमुन्यासाठी मुंबई दाखवली आहे. वेबसाइट सुरू करण्यापूर्वी क्लिनिकचे अचूक ठिकाण भरा.",
    "Explore":"माहिती","Fees & rates":"शुल्क आणि दर","Important note":"महत्त्वाची सूचना",
    "A sample clinic website concept built around clear information and a welcoming patient experience.":"स्पष्ट माहिती आणि आपुलकीच्या रुग्णसेवेवर आधारित नमुना क्लिनिक वेबसाइट.",
    "All sample clinic details, fees and credentials must be replaced with verified information before publication.":"प्रकाशित करण्यापूर्वी सर्व नमुना माहिती, शुल्क आणि पात्रता पडताळलेल्या तपशीलांनी बदला.",
    "Designed for a thoughtful patient experience.":"रुग्णांना चांगला अनुभव देण्यासाठी तयार केलेली.",
    "No matching service found.":"जुळणारी सेवा सापडली नाही.",
    "Demo mode: nothing was sent or stored. Connect a secure backend and clinic email/CRM to receive real submissions.":"डेमो मोड: कोणतीही माहिती पाठवली किंवा साठवली नाही. प्रत्यक्ष विनंत्या मिळवण्यासाठी सुरक्षित बॅकएंड आणि क्लिनिक ईमेल/CRM जोडा."
  }
};


window.feeNames = {
  en:{}, 
  hi:{"General consultation":"सामान्य परामर्श","Follow-up consultation":"फॉलो-अप परामर्श","Specialist consultation":"विशेषज्ञ परामर्श","Basic dressing":"साधारण ड्रेसिंग","Injection administration":"इंजेक्शन लगाना","Complete blood count (CBC)":"कम्प्लीट ब्लड काउंट (CBC)","Blood glucose (Fasting)":"ब्लड शुगर (फास्टिंग)","Lipid profile":"लिपिड प्रोफ़ाइल","Thyroid profile (T3/T4/TSH)":"थायरॉइड प्रोफ़ाइल (T3/T4/TSH)","Urine routine":"पेशाब की सामान्य जाँच","Chest X-Ray":"छाती का एक्स-रे","Ultrasound (USG)":"अल्ट्रासाउंड (USG)"},
  mr:{"General consultation":"सामान्य सल्लामसलत","Follow-up consultation":"पुढील भेटीची सल्लामसलत","Specialist consultation":"तज्ज्ञ सल्लामसलत","Basic dressing":"प्राथमिक ड्रेसिंग","Injection administration":"इंजेक्शन देणे","Complete blood count (CBC)":"संपूर्ण रक्त पेशी मोजणी (CBC)","Blood glucose (Fasting)":"रक्तातील साखर (उपाशीपोटी)","Lipid profile":"लिपिड प्रोफाइल","Thyroid profile (T3/T4/TSH)":"थायरॉईड प्रोफाइल (T3/T4/TSH)","Urine routine":"लघवीची नियमित तपासणी","Chest X-Ray":"छातीचा एक्स-रे","Ultrasound (USG)":"अल्ट्रासाऊंड (USG)"}
};
window.feeCats = {
  en:{Consultation:"Consultation",Procedure:"Procedure",Diagnostic:"Diagnostic",Imaging:"Imaging"},
  hi:{Consultation:"परामर्श",Procedure:"प्रक्रिया",Diagnostic:"डायग्नोस्टिक",Imaging:"इमेजिंग"},
  mr:{Consultation:"सल्लामसलत",Procedure:"प्रक्रिया",Diagnostic:"निदान चाचणी",Imaging:"इमेजिंग"}
};

const languageLabels = {
  en:{ "All categories":"All categories", "Consultation":"Consultation", "Procedure":"Procedure", "Diagnostic":"Diagnostic", "Imaging":"Imaging" },
  hi:{ "All categories":"सभी श्रेणियाँ", "Consultation":"परामर्श", "Procedure":"प्रक्रिया", "Diagnostic":"डायग्नोस्टिक", "Imaging":"इमेजिंग" },
  mr:{ "All categories":"सर्व प्रकार", "Consultation":"सल्लामसलत", "Procedure":"प्रक्रिया", "Diagnostic":"निदान चाचणी", "Imaging":"इमेजिंग" }
};
const originalText = new WeakMap();
const originalAttrs = new WeakMap();
function translatePage(lang){
  const dict=translations[lang]||translations.en;
  const walker=document.createTreeWalker(document.body,NodeFilter.SHOW_TEXT);
  const nodes=[]; while(walker.nextNode()) nodes.push(walker.currentNode);
  nodes.forEach(node=>{
    if(!originalText.has(node)) originalText.set(node,node.nodeValue);
    const original=originalText.get(node);
    const key=original.trim();
    if(!key) return;
    const translated=dict[key];
    if(translated){
      const leading=original.match(/^\s*/)?.[0]||'';
      const trailing=original.match(/\s*$/)?.[0]||'';
      node.nodeValue=leading+translated+trailing;
    } else node.nodeValue=original;
  });
  document.querySelectorAll('input,textarea,select,button,img,iframe').forEach(el=>{
    if(!originalAttrs.has(el)) originalAttrs.set(el,{placeholder:el.getAttribute('placeholder'),aria:el.getAttribute('aria-label'),alt:el.getAttribute('alt'),title:el.getAttribute('title')});
    const a=originalAttrs.get(el);
    for(const [attr,val] of Object.entries({placeholder:a.placeholder, 'aria-label':a.aria, alt:a.alt, title:a.title})){
      if(val===null) continue;
      el.setAttribute(attr,dict[val]||val);
    }
  });
  const cat=document.getElementById('feeCategory');
  [...cat.options].forEach((o,i)=>{
    if(i===0){o.textContent=languageLabels[lang]['All categories'];return;}
    const english=['','Consultation','Procedure','Diagnostic','Imaging'][i];
    o.textContent=languageLabels[lang][english]||english;
  });
  document.documentElement.lang=lang==='mr'?'mr-IN':lang==='hi'?'hi-IN':'en';
  if(typeof drawFees==='function') drawFees();
  document.title=lang==='mr'?'VioraCare Clinic | रुग्णसेवा':lang==='hi'?'VioraCare Clinic | स्वास्थ्य सेवा':'VioraCare Clinic | A New Standard of Care';
}
document.getElementById('lang').addEventListener('change',e=>translatePage(e.target.value));
translatePage('en');
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // Scroll reveal animation
    const revealElements = document.querySelectorAll(
        ".service, .info-card, .form-card, .visit-card, .doctor-photo, .photo-main"
    );

    revealElements.forEach(el => el.classList.add("reveal"));

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add("active");
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    revealElements.forEach(el => observer.observe(el));

    // Animated counters
    document.querySelectorAll("[data-counter]").forEach(counter => {
        const target = Number(counter.dataset.counter);
        let started = false;

        const counterObserver = new IntersectionObserver(entries => {
            if (entries[0].isIntersecting && !started) {
                started = true;
                let current = 0;
                const step = Math.max(1, Math.ceil(target / 60));

                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    counter.textContent = current.toLocaleString("en-IN");
                }, 25);

                counterObserver.disconnect();
            }
        });

        counterObserver.observe(counter);
    });

    // Back to top
    const topButton = document.querySelector("#backToTop");

    if (topButton) {
        window.addEventListener("scroll", () => {
            topButton.classList.toggle("show", window.scrollY > 400);
        });

        topButton.addEventListener("click", () => {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    }
});
</script>
</body>
</html>

<a
    class="whatsapp-float"
    href="https://wa.me/919910867098"
    target="_blank"
    rel="noopener"
    aria-label="Contact us on WhatsApp">
    ☎
</a>

<button id="backToTop" aria-label="Back to top">
    ↑
</button>

</body></html>