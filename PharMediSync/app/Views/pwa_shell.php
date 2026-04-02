<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
<meta name="theme-color" content="#E8284B">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="PharMediSync">
<title>PharMediSync – Robin Rose Trading</title>
<link rel="manifest" href="manifest.json">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Sora:wght@400;600;700&display=swap" rel="stylesheet">
<script src="https://unpkg.com/@zxing/library@0.20.0/umd/index.min.js"></script>
<style>
/* ═══ TOKENS ══════════════════════════════════════════════════ */
:root {
  --red:#E8284B; --red2:#c0162e; --pink:#FFE5EA;
  --dark:#1A1A2E; --grey:#F5F6FA; --muted:#8892A4;
  --white:#FFFFFF; --green:#22C55E; --amber:#F59E0B;
  --blue:#3B82F6; --purple:#7C3AED;
  --shadow:0 4px 24px rgba(232,40,75,.10); --r:16px;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent}
html,body{height:100%;overflow:hidden}
body{font-family:'Nunito',sans-serif;background:#ECEEF3;display:flex;justify-content:center;align-items:flex-start;min-height:100vh;padding:0}
.phone{width:100%;max-width:430px;height:100vh;background:var(--white);position:relative;display:flex;flex-direction:column;overflow:hidden;padding-bottom:env(safe-area-inset-bottom)}
@media(min-width:440px){body{padding:20px 12px;align-items:flex-start;overflow:auto}.phone{height:min(900px,100vh);border-radius:40px;box-shadow:0 24px 80px rgba(0,0,0,.18),0 0 0 6px var(--dark)}}

/* ═══ STATUS BAR ══════════════════════════════════════════════ */
.status-bar{background:var(--dark);padding:10px 20px 6px;display:flex;justify-content:space-between;align-items:center;flex-shrink:0}
.status-bar span{color:#fff;font-size:11px;font-weight:700}

/* ═══ SCREENS ════════════════════════════════════════════════ */
.screen{display:none;flex-direction:column;flex:1;overflow:hidden}
.screen.active{display:flex}
.scroll-area{flex:1;overflow-y:auto;-webkit-overflow-scrolling:touch}
.scroll-area::-webkit-scrollbar{display:none}

/* ═══ SPLASH ═════════════════════════════════════════════════ */
#splash{background:linear-gradient(160deg,var(--dark) 0%,#2d1b3d 100%);justify-content:center;align-items:center;gap:0;padding:32px 28px}
.splash-logo-wrap{position:relative;margin-bottom:20px}
.splash-logo-img{width:100px;height:100px;border-radius:28px;object-fit:cover;box-shadow:0 8px 32px rgba(232,40,75,.5)}
.splash-logo-fallback{width:100px;height:100px;background:var(--red);border-radius:28px;display:flex;align-items:center;justify-content:center;font-size:42px;box-shadow:0 8px 32px rgba(232,40,75,.5);animation:pulse 2s infinite;display:none}
@keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.06)}}
.splash-title{color:#fff;font-family:'Sora',sans-serif;font-size:26px;font-weight:700;text-align:center;margin-bottom:4px}
.splash-sub{color:rgba(255,255,255,.6);font-size:12px;text-align:center;line-height:1.6;margin-bottom:28px}
.role-label{color:rgba(255,255,255,.4);font-size:10px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:12px}
.role-cards{display:flex;flex-direction:column;gap:12px;width:100%}
.role-card{background:rgba(255,255,255,.06);border:1.5px solid rgba(255,255,255,.12);border-radius:20px;padding:18px 20px;display:flex;align-items:center;gap:16px;cursor:pointer;transition:all .2s}
.role-card:active,.role-card:hover{background:rgba(232,40,75,.18);border-color:var(--red)}
.role-card-icon{width:52px;height:52px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:26px;flex-shrink:0}
.role-card-icon.customer{background:linear-gradient(135deg,var(--red),#FF6B8A)}
.role-card-icon.staff{background:linear-gradient(135deg,#1e3a5f,var(--blue))}
.role-card-title{color:#fff;font-family:'Sora',sans-serif;font-size:16px;font-weight:700}
.role-card-sub{color:rgba(255,255,255,.5);font-size:12px;margin-top:2px}
.role-card-arrow{color:rgba(255,255,255,.3);font-size:20px;margin-left:auto}
.splash-version{color:rgba(255,255,255,.2);font-size:10px;text-align:center;margin-top:20px}

/* ═══ STAFF LOGIN ════════════════════════════════════════════ */
#staff-login{background:linear-gradient(160deg,#1e3a5f 0%,var(--dark) 100%);justify-content:center;align-items:center;gap:16px;padding:32px 24px}
.login-logo{width:64px;height:64px;border-radius:18px;background:var(--blue);display:flex;align-items:center;justify-content:center;font-size:28px}
.login-title{color:#fff;font-family:'Sora',sans-serif;font-size:20px;font-weight:700}
.login-sub{color:rgba(255,255,255,.5);font-size:12px}
.login-form{width:100%;display:flex;flex-direction:column;gap:10px;margin-top:8px}
.login-input{padding:13px 16px;border-radius:12px;background:rgba(255,255,255,.08);border:1.5px solid rgba(255,255,255,.12);color:#fff;font-size:14px;font-family:'Nunito',sans-serif;outline:none;width:100%}
.login-input::placeholder{color:rgba(255,255,255,.3)}
.login-btn{padding:14px;border-radius:50px;background:var(--blue);border:none;color:#fff;font-size:15px;font-weight:800;cursor:pointer;font-family:'Nunito',sans-serif;margin-top:4px}
.login-btn:active{transform:scale(.97)}
.login-back{background:none;border:none;color:rgba(255,255,255,.4);font-size:13px;cursor:pointer;margin-top:8px;font-family:'Nunito',sans-serif}

/* ═══ TOP BAR ════════════════════════════════════════════════ */
.top-bar{background:var(--white);padding:13px 18px 11px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #F0F1F5;flex-shrink:0}
.top-brand{font-family:'Sora',sans-serif;font-weight:700;font-size:16px;color:var(--red)}
.top-brand span{color:var(--dark)}
.top-brand.staff-brand{color:var(--blue)}
.top-logo{height:30px;width:auto;border-radius:8px;object-fit:contain}
.top-icons{display:flex;gap:8px}
.icon-btn{width:34px;height:34px;border-radius:50%;background:var(--grey);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:15px;position:relative}
.icon-btn:active{background:var(--pink)}
.badge{position:absolute;top:-2px;right:-2px;width:14px;height:14px;background:var(--red);border-radius:50%;color:#fff;font-size:8px;font-weight:800;display:flex;align-items:center;justify-content:center;border:1.5px solid var(--white)}
.back-btn{background:none;border:none;cursor:pointer;font-size:19px;color:var(--dark);padding:4px}

/* ═══ BOTTOM NAV ═════════════════════════════════════════════ */
.bottom-nav{background:var(--white);border-top:1px solid #F0F1F5;display:flex;padding:5px 0 10px;flex-shrink:0}
.nav-item{flex:1;display:flex;flex-direction:column;align-items:center;gap:2px;cursor:pointer;padding:4px}
.nav-item .nav-ico{font-size:19px}
.nav-item .nav-lbl{font-size:8px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px}
.nav-item.active .nav-lbl{color:var(--red)}
.nav-item.active-staff .nav-lbl{color:var(--blue)}
.nav-scan{width:50px;height:50px;background:var(--red);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:20px;margin-top:-18px;box-shadow:var(--shadow);cursor:pointer;border:3px solid var(--white);flex-shrink:0}
.nav-scan.staff-scan{background:var(--blue)}

/* ═══ HOME ═══════════════════════════════════════════════════ */
.greet-band{background:linear-gradient(120deg,var(--dark) 0%,var(--red2) 100%);padding:18px 18px 24px;position:relative;overflow:hidden}
.greet-band::after{content:'';position:absolute;right:-30px;top:-30px;width:140px;height:140px;background:rgba(255,255,255,.04);border-radius:50%}
.greet-hello{color:rgba(255,255,255,.7);font-size:12px}
.greet-name{color:#fff;font-family:'Sora',sans-serif;font-size:18px;font-weight:700}
.greet-store{color:rgba(255,255,255,.55);font-size:10px;margin-top:2px;display:flex;align-items:center;gap:4px}
.online-dot{display:inline-block;width:6px;height:6px;border-radius:50%;background:var(--green);flex-shrink:0}
.quick-cards{display:grid;grid-template-columns:1fr 1fr;gap:10px;padding:14px}
.qcard{background:var(--white);border-radius:var(--r);padding:14px;box-shadow:0 2px 12px rgba(0,0,0,.06);cursor:pointer;transition:transform .15s;border:1.5px solid transparent}
.qcard:active{transform:scale(.97)}
.qcard.rent{border-color:var(--red);background:var(--pink)}
.qcard-ico{font-size:26px;margin-bottom:6px}
.qcard-title{font-weight:800;font-size:12px;color:var(--dark)}
.qcard-sub{font-size:10px;color:var(--muted);margin-top:1px}
.section-label{padding:14px 14px 7px;font-family:'Sora',sans-serif;font-size:13px;font-weight:700;color:var(--dark);display:flex;justify-content:space-between;align-items:center}
.section-label a{font-size:11px;color:var(--red);font-weight:700;cursor:pointer}
.product-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;padding:0 14px 14px}
.prod-card{background:var(--white);border-radius:var(--r);box-shadow:0 2px 12px rgba(0,0,0,.06);cursor:pointer;transition:transform .15s;overflow:hidden}
.prod-card:active{transform:scale(.97)}
.prod-img-wrap{width:100%;height:90px;background:var(--grey);display:flex;align-items:center;justify-content:center;font-size:36px;position:relative}
.prod-img-wrap img{width:100%;height:100%;object-fit:cover}
.prod-rent-badge{position:absolute;top:6px;right:6px;background:var(--pink);color:var(--red);font-size:8px;font-weight:800;padding:2px 6px;border-radius:10px}
.prod-body{padding:10px 10px 12px}
.prod-name{font-size:11px;font-weight:800;color:var(--dark);line-height:1.3}
.prod-price{font-size:12px;font-weight:800;color:var(--red);margin-top:4px}
.prod-stars{display:flex;align-items:center;gap:3px;margin-top:3px}
.prod-star{font-size:9px;color:var(--amber)}
.prod-rating-txt{font-size:9px;color:var(--muted)}
.ad-banner{margin:0 14px 14px;background:linear-gradient(120deg,var(--red),#FF6B8A);border-radius:var(--r);padding:14px;display:flex;align-items:center;gap:10px;cursor:pointer}
.ad-ico{font-size:28px}
.ad-title{color:#fff;font-weight:800;font-size:13px}
.ad-sub{color:rgba(255,255,255,.8);font-size:10px;margin-top:1px}
.store-rating-banner{margin:0 14px 14px;background:var(--grey);border-radius:var(--r);padding:14px;display:flex;align-items:center;gap:12px;cursor:pointer}
.store-stars{display:flex;gap:2px;font-size:18px}
.store-rating-info .sr-val{font-size:20px;font-weight:900;color:var(--dark);font-family:'Sora',sans-serif}
.store-rating-info .sr-count{font-size:11px;color:var(--muted)}
.store-rating-info .sr-label{font-size:12px;font-weight:700;color:var(--dark)}

/* ═══ SCAN SCREEN ════════════════════════════════════════════ */
.scan-wrapper{background:var(--dark);flex:1;display:flex;flex-direction:column;align-items:center;padding:18px 14px}
.scan-title{color:#fff;font-family:'Sora',sans-serif;font-size:17px;font-weight:700;margin-bottom:3px}
.scan-sub{color:rgba(255,255,255,.5);font-size:11px;text-align:center;margin-bottom:14px}
.scan-box{width:230px;height:230px;border-radius:20px;background:rgba(255,255,255,.04);border:2px solid var(--red);position:relative;overflow:hidden;display:flex;align-items:center;justify-content:center;flex-shrink:0}
#scan-video{width:100%;height:100%;object-fit:cover;border-radius:18px}
.scan-line{position:absolute;width:80%;height:2px;background:linear-gradient(90deg,transparent,var(--red),transparent);animation:scan-anim 2s linear infinite;z-index:2}
@keyframes scan-anim{0%{top:10%}50%{top:85%}100%{top:10%}}
.scan-corner{position:absolute;width:18px;height:18px;border-color:var(--red);border-style:solid;z-index:3}
.scan-corner.tl{top:5px;left:5px;border-width:3px 0 0 3px}
.scan-corner.tr{top:5px;right:5px;border-width:3px 3px 0 0}
.scan-corner.bl{bottom:5px;left:5px;border-width:0 0 3px 3px}
.scan-corner.br{bottom:5px;right:5px;border-width:0 3px 3px 0}
.scan-placeholder-ico{font-size:44px;opacity:.3;position:absolute}
.cam-btn{margin-top:10px;padding:9px 22px;border-radius:50px;background:var(--red);border:none;color:#fff;font-size:12px;font-weight:800;cursor:pointer;font-family:'Nunito',sans-serif}
.cam-btn.stop{background:rgba(255,255,255,.12)}

/* ── Scan Mode Tabs ── */
.scan-modes{display:flex;gap:6px;margin-top:12px;flex-wrap:wrap;justify-content:center}
.mode-btn{padding:7px 14px;border-radius:50px;border:1.5px solid rgba(255,255,255,.15);background:transparent;color:rgba(255,255,255,.6);font-size:11px;font-weight:700;cursor:pointer;font-family:'Nunito',sans-serif}
.mode-btn.active{background:var(--red);border-color:var(--red);color:#fff}

/* ── Image Scan Upload ── */
.img-scan-row{display:flex;gap:7px;margin-top:8px;width:100%}
.img-scan-label{flex:1;padding:10px 14px;border-radius:50px;background:rgba(255,255,255,.08);border:1.5px solid rgba(255,255,255,.15);color:rgba(255,255,255,.7);font-size:11px;font-weight:700;cursor:pointer;font-family:'Nunito',sans-serif;text-align:center;display:flex;align-items:center;justify-content:center;gap:6px}
.img-scan-label:active{background:rgba(255,255,255,.15)}
#img-scan-file{display:none}
.img-preview-box{width:100%;border-radius:12px;overflow:hidden;background:rgba(255,255,255,.06);display:none;flex-direction:column;align-items:center;margin-top:8px}
.img-preview-box.show{display:flex}
.img-preview-box img{width:100%;max-height:120px;object-fit:contain}
.img-scan-status{font-size:11px;color:rgba(255,255,255,.6);padding:6px 10px;text-align:center;font-weight:700}

/* ── Manual input ── */
.manual-input-row{display:flex;gap:8px;margin-top:8px;width:100%}
.manual-input{flex:1;padding:11px 14px;border-radius:50px;background:rgba(255,255,255,.08);border:1.5px solid rgba(255,255,255,.1);color:#fff;font-size:12px;font-family:'Nunito',sans-serif;outline:none}
.manual-input::placeholder{color:rgba(255,255,255,.3)}
.scan-go-btn{padding:11px 18px;border-radius:50px;background:var(--red);border:none;color:#fff;font-weight:800;cursor:pointer;font-size:12px;font-family:'Nunito',sans-serif}
.demo-chips{display:flex;gap:5px;flex-wrap:wrap;justify-content:center;margin-top:7px}
.demo-chip{background:rgba(255,255,255,.07);color:rgba(255,255,255,.55);border:none;padding:4px 10px;border-radius:16px;font-size:9px;cursor:pointer;font-family:'Nunito',sans-serif}

/* ─────────────────────────────────────────────────────────────
   SCAN RESULT CARD — Full Product Info
───────────────────────────────────────────────────────────── */
.scan-result{background:var(--white);border-radius:18px;width:100%;margin-top:12px;padding:0;display:none;overflow:hidden}
.scan-result.show{display:block}

/* Found / not-found header */
.sr-found-bar{display:flex;align-items:center;gap:6px;padding:9px 14px;background:#F0FFF4;border-bottom:1px solid #D1FAE5}
.sr-found-dot{width:7px;height:7px;border-radius:50%;background:var(--green);flex-shrink:0}
.sr-found-txt{font-size:10px;font-weight:800;color:var(--green);text-transform:uppercase;letter-spacing:.5px;flex:1}
.sr-mode-tag{font-size:10px;font-weight:700;background:var(--red);color:#fff;padding:2px 9px;border-radius:10px}

/* Product hero image */
.sr-hero{width:100%;height:170px;background:var(--grey);display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden;flex-shrink:0}
.sr-hero img{width:100%;height:100%;object-fit:cover;display:block}
.sr-hero-emoji{font-size:68px;line-height:1}
.sr-hero-overlay{position:absolute;bottom:0;left:0;right:0;padding:8px 12px;background:linear-gradient(transparent,rgba(0,0,0,.6));display:flex;align-items:flex-end;justify-content:space-between}
.sr-stock-pill{font-size:11px;font-weight:800;padding:3px 10px;border-radius:20px}
.sr-stock-ok{background:var(--green);color:#fff}
.sr-stock-low{background:var(--amber);color:#fff}
.sr-stock-out{background:#EF4444;color:#fff}
.sr-rent-hero-tag{font-size:10px;font-weight:800;background:var(--red);color:#fff;padding:3px 9px;border-radius:20px}

/* Body */
.sr-body{padding:14px;display:flex;flex-direction:column;gap:11px}

/* Category + SKU */
.sr-cat-row{display:flex;align-items:center;gap:6px}
.sr-cat-badge{font-size:11px;font-weight:800;color:var(--red);background:var(--pink);padding:2px 9px;border-radius:20px;text-transform:uppercase;letter-spacing:.4px}
.sr-sku{font-size:11px;color:var(--muted)}

/* Product name */
.sr-name{font-family:'Sora',sans-serif;font-size:18px;font-weight:700;color:var(--dark);line-height:1.25}

/* Price row */
.sr-price-row{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.sr-buy-price{font-size:22px;font-weight:900;color:var(--dark)}
.sr-rent-tag{font-size:12px;font-weight:800;color:var(--red);background:var(--pink);padding:3px 12px;border-radius:20px}

/* Divider */
.sr-divider{border:none;border-top:1px solid #F0F1F5}

/* Info grid — brand / manufacturer / barcode */
.sr-info-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px}
.sr-info-cell{background:var(--grey);border-radius:10px;padding:10px 12px}
.sr-info-label{font-size:10px;font-weight:800;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px}
.sr-info-value{font-size:13px;font-weight:700;color:var(--dark);line-height:1.3;word-break:break-word}

/* Text sections */
.sr-section-label{font-size:11px;font-weight:800;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px}
.sr-section-text{font-size:13px;color:var(--dark);line-height:1.65}

/* ── YouTube video ── */
.sr-yt-wrap{width:100%}
.sr-yt-header{display:flex;align-items:center;gap:7px;margin-bottom:8px}
.sr-yt-icon{width:22px;height:22px;border-radius:4px;background:#FF0000;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.sr-yt-icon svg{width:14px;height:10px}
.sr-yt-label{font-size:11px;font-weight:800;color:var(--muted);text-transform:uppercase;letter-spacing:.5px}
.sr-yt-player{position:relative;width:100%;padding-bottom:56.25%;border-radius:12px;overflow:hidden;background:#000;cursor:pointer}
.sr-yt-player iframe,.sr-yt-player img.yt-thumb{position:absolute;top:0;left:0;width:100%;height:100%;border:none;object-fit:cover}
.sr-yt-overlay{position:absolute;top:0;left:0;width:100%;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px}
.sr-yt-play{width:54px;height:54px;border-radius:50%;background:rgba(255,255,255,.92);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center}
.sr-yt-play svg{margin-left:3px}
.sr-yt-play-lbl{font-size:12px;font-weight:700;color:#fff;text-shadow:0 1px 6px rgba(0,0,0,.7)}
.sr-no-video{background:var(--grey);border-radius:12px;padding:14px;text-align:center;font-size:12px;color:var(--muted)}

/* Action row */
.sr-actions{display:flex;gap:8px}
.sr-btn-buy{flex:1;padding:12px;border-radius:50px;border:none;background:var(--dark);color:#fff;font-size:13px;font-weight:800;cursor:pointer;font-family:'Nunito',sans-serif}
.sr-btn-rent{flex:1;padding:12px;border-radius:50px;border:none;background:var(--red);color:#fff;font-size:13px;font-weight:800;cursor:pointer;font-family:'Nunito',sans-serif;display:none}

/* Not found */
.sr-not-found{text-align:center;padding:20px}
.sr-nf-ico{font-size:36px}
.sr-nf-title{font-weight:800;color:var(--dark);margin-top:8px;font-size:14px}
.sr-nf-sub{font-size:11px;color:var(--muted);margin-top:4px;line-height:1.5}

/* ═══ iRENT ══════════════════════════════════════════════════ */
.irent-header{background:linear-gradient(135deg,var(--dark) 0%,#3d1020 100%);padding:18px;display:flex;align-items:center;gap:10px}
.irent-header-ico{font-size:30px}
.irent-header-title{color:#fff;font-family:'Sora',sans-serif;font-size:17px;font-weight:700}
.irent-header-sub{color:rgba(255,255,255,.5);font-size:11px}
.rent-item-card{margin:10px 14px 0;background:var(--white);border-radius:var(--r);overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.06)}
.ric-top{padding:13px 14px;display:flex;gap:12px;align-items:center;cursor:pointer}
.ric-img{width:52px;height:52px;background:var(--grey);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0}
.ric-name{font-weight:800;font-size:13px;color:var(--dark)}
.ric-cat{font-size:10px;color:var(--muted);margin-top:1px}
.ric-price{font-size:12px;font-weight:800;color:var(--red);margin-top:3px}
.ric-detail{border-top:1px solid var(--grey);padding:0 14px;max-height:0;overflow:hidden;transition:max-height .3s ease,padding .3s}
.ric-detail.open{max-height:600px;padding:12px 14px}
.tier-row{display:flex;gap:7px;margin-bottom:10px}
.tier-btn{flex:1;padding:9px 4px;border-radius:11px;border:1.5px solid var(--grey);background:var(--grey);cursor:pointer;text-align:center}
.tier-btn.sel{border-color:var(--red);background:var(--pink)}
.tier-btn .t-label{font-size:10px;font-weight:700;color:var(--muted)}
.tier-btn .t-price{font-size:12px;font-weight:800;color:var(--dark)}
.tier-btn.sel .t-label,.tier-btn.sel .t-price{color:var(--red)}
.compare-table{width:100%;border-collapse:collapse;font-size:11px;margin-bottom:10px}
.compare-table th{background:var(--grey);padding:7px;font-weight:800;font-size:10px;text-align:left}
.compare-table td{padding:7px;border-bottom:1px solid var(--grey)}
.compare-table .hl{color:var(--red);font-weight:800}
.terms-box{background:var(--grey);border-radius:9px;padding:9px 11px;font-size:10px;color:var(--muted);line-height:1.6;margin-bottom:10px}
.terms-box strong{color:var(--dark)}
.rent-cta{width:100%;padding:12px;border-radius:50px;background:var(--red);color:#fff;border:none;font-size:13px;font-weight:800;cursor:pointer;font-family:'Nunito',sans-serif;box-shadow:var(--shadow);margin-bottom:4px}
.rent-cta:disabled{background:var(--muted);box-shadow:none;cursor:not-allowed}

/* ═══ ARTICLES ═══════════════════════════════════════════════ */
.article-card{margin:0 14px 10px;background:var(--white);border-radius:var(--r);overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.06);cursor:pointer}
.article-img{height:76px;background:linear-gradient(135deg,var(--dark),var(--red2));display:flex;align-items:center;justify-content:center;font-size:30px}
.article-body{padding:11px}
.article-title{font-size:12px;font-weight:800;color:var(--dark)}
.article-meta{font-size:10px;color:var(--muted);margin-top:2px}
.chip{display:inline-block;background:var(--pink);color:var(--red);font-size:9px;font-weight:800;padding:2px 8px;border-radius:20px;margin-bottom:3px}

/* ═══ PROFILE ════════════════════════════════════════════════ */
.profile-band{background:linear-gradient(135deg,var(--dark),#1e3a5f);padding:24px 18px 20px;display:flex;align-items:center;gap:12px}
.avatar{width:60px;height:60px;border-radius:50%;background:var(--red);display:flex;align-items:center;justify-content:center;font-size:26px;color:#fff;font-weight:800;border:3px solid rgba(255,255,255,.3);flex-shrink:0;overflow:hidden}
.profile-name{color:#fff;font-family:'Sora',sans-serif;font-size:16px;font-weight:700}
.profile-email{color:rgba(255,255,255,.5);font-size:11px;margin-top:2px}
.profile-badge{display:inline-block;background:var(--green);color:#fff;font-size:9px;font-weight:800;padding:2px 9px;border-radius:20px;margin-top:5px}
.menu-list{padding:14px;display:flex;flex-direction:column;gap:3px}
.menu-item{display:flex;align-items:center;gap:10px;padding:13px 11px;border-radius:11px;background:var(--white);cursor:pointer}
.menu-item:active{background:var(--grey)}
.menu-item .mi-ico{font-size:18px;width:28px;text-align:center}
.menu-item .mi-label{font-size:13px;font-weight:700;color:var(--dark);flex:1}
.menu-item .mi-arrow{color:var(--muted);font-size:13px}
.menu-section-label{font-size:10px;font-weight:800;color:var(--muted);text-transform:uppercase;letter-spacing:.8px;padding:10px 11px 3px}

/* ═══ PRODUCT DETAIL ═════════════════════════════════════════ */
.detail-img-wrap{width:100%;height:180px;background:var(--grey);display:flex;align-items:center;justify-content:center;font-size:72px;overflow:hidden}
.detail-img-wrap img{width:100%;height:100%;object-fit:cover}
.detail-body{padding:18px 16px;padding-bottom:88px}
.detail-cat{font-size:10px;font-weight:700;color:var(--red);text-transform:uppercase;letter-spacing:.5px}
.detail-name{font-family:'Sora',sans-serif;font-size:19px;font-weight:700;color:var(--dark);margin-top:3px}
.detail-price-row{display:flex;gap:12px;align-items:center;margin:10px 0}
.detail-buy-price{font-size:19px;font-weight:800;color:var(--dark)}
.detail-rent-tag{font-size:13px;font-weight:700;color:var(--red);background:var(--pink);padding:3px 10px;border-radius:20px}
.detail-stock-row{display:flex;align-items:center;gap:6px;padding:9px 12px;background:var(--grey);border-radius:10px;margin-bottom:12px}
.stock-dot{width:8px;height:8px;border-radius:50%;background:var(--green);flex-shrink:0}
.stock-dot.low{background:var(--amber)} .stock-dot.out{background:#ef4444}
.detail-info-label{font-size:12px;font-weight:800;color:var(--dark);margin-bottom:4px}
.detail-info-text{font-size:12px;color:var(--muted);line-height:1.6;margin-bottom:12px}
.detail-action-row{display:flex;gap:10px;position:fixed;bottom:0;left:50%;transform:translateX(-50%);width:100%;max-width:430px;padding:10px 16px;background:var(--white);border-top:1px solid var(--grey);z-index:50}
.detail-btn{flex:1;padding:13px;border-radius:50px;font-size:13px;font-weight:800;border:none;cursor:pointer;font-family:'Nunito',sans-serif}
.detail-btn.buy{background:var(--dark);color:#fff}
.detail-btn.rent{background:var(--red);color:#fff}
/* Detail YouTube */
.detail-yt-player{position:relative;width:100%;padding-bottom:56.25%;border-radius:12px;overflow:hidden;background:#000;cursor:pointer;margin-bottom:12px}
.detail-yt-player iframe,.detail-yt-player img{position:absolute;top:0;left:0;width:100%;height:100%;border:none;object-fit:cover}
.detail-yt-overlay{position:absolute;top:0;left:0;width:100%;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px}
.detail-yt-btn{width:48px;height:48px;border-radius:50%;background:rgba(255,255,255,.92);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center}
.detail-yt-lbl{font-size:11px;font-weight:700;color:#fff;text-shadow:0 1px 5px rgba(0,0,0,.7)}

/* ═══ STAFF SCREENS ══════════════════════════════════════════ */
.staff-band{background:linear-gradient(120deg,#1e3a5f 0%,var(--blue) 100%);padding:18px 18px 24px;position:relative;overflow:hidden}
.staff-greet{color:rgba(255,255,255,.7);font-size:12px}
.staff-name{color:#fff;font-family:'Sora',sans-serif;font-size:18px;font-weight:700}
.staff-role{color:rgba(255,255,255,.55);font-size:10px;margin-top:2px}
.staff-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;padding:14px}
.stat-card{background:var(--white);border-radius:14px;padding:14px;text-align:center;box-shadow:0 2px 12px rgba(0,0,0,.06)}
.stat-val{font-size:22px;font-weight:900;color:var(--dark);font-family:'Sora',sans-serif}
.stat-lbl{font-size:10px;color:var(--muted);font-weight:700;margin-top:2px}
.stat-ico{font-size:20px;margin-bottom:4px}
.staff-quick{display:grid;grid-template-columns:1fr 1fr;gap:10px;padding:0 14px 14px}
.sqcard{background:var(--white);border-radius:14px;padding:14px;box-shadow:0 2px 12px rgba(0,0,0,.06);cursor:pointer;transition:transform .15s;border-left:4px solid transparent}
.sqcard:active{transform:scale(.97)}
.sqcard.inbound{border-color:var(--green)} .sqcard.outbound{border-color:var(--red)}
.sqcard.receipt{border-color:var(--amber)} .sqcard.tasks{border-color:var(--purple)}
.sqcard.docs{border-color:var(--blue)}     .sqcard.alerts{border-color:#ef4444}
.sqcard-ico{font-size:24px;margin-bottom:6px}
.sqcard-title{font-size:12px;font-weight:800;color:var(--dark)}
.sqcard-sub{font-size:10px;color:var(--muted);margin-top:1px}
.task-card{margin:0 14px 8px;background:var(--white);border-radius:14px;padding:13px;box-shadow:0 2px 10px rgba(0,0,0,.05);border-left:4px solid var(--grey)}
.task-card.urgent{border-color:#ef4444}.task-card.high{border-color:var(--amber)}.task-card.medium{border-color:var(--blue)}.task-card.low{border-color:var(--green)}
.task-title{font-size:13px;font-weight:800;color:var(--dark)}
.task-meta{font-size:10px;color:var(--muted);margin-top:3px}
.task-actions{display:flex;gap:6px;margin-top:8px}
.task-btn{padding:5px 12px;border-radius:20px;border:none;font-size:10px;font-weight:800;cursor:pointer;font-family:'Nunito',sans-serif}
.task-btn.done{background:#dcfce7;color:#16a34a}.task-btn.progress{background:#dbeafe;color:#1d4ed8}
.priority-badge{display:inline-block;padding:2px 8px;border-radius:20px;font-size:9px;font-weight:800;margin-left:6px}
.priority-badge.urgent{background:#fee2e2;color:#ef4444}.priority-badge.high{background:#fef3c7;color:#d97706}
.priority-badge.medium{background:#dbeafe;color:#1d4ed8}.priority-badge.low{background:#dcfce7;color:#16a34a}
.alert-card{margin:0 14px 8px;background:var(--white);border-radius:14px;padding:13px;display:flex;gap:10px;align-items:flex-start;box-shadow:0 2px 10px rgba(0,0,0,.05);cursor:pointer}
.alert-card.unread{background:#fff8f8;border:1px solid #ffe0e0}
.alert-ico{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0}
.alert-ico.low_stock{background:#dcfce7}.alert-ico.expiry{background:#fef3c7}.alert-ico.task{background:#dbeafe}.alert-ico.rental{background:var(--pink)}.alert-ico.system{background:var(--grey)}
.alert-title{font-size:12px;font-weight:800;color:var(--dark)}
.alert-msg{font-size:11px;color:var(--muted);margin-top:2px;line-height:1.4}
.alert-time{font-size:9px;color:var(--muted);margin-top:4px}
.unread-dot{width:7px;height:7px;border-radius:50%;background:var(--red);margin-top:4px;flex-shrink:0}
.doc-card{margin:0 14px 8px;background:var(--white);border-radius:14px;padding:13px;display:flex;gap:10px;align-items:center;box-shadow:0 2px 10px rgba(0,0,0,.05)}
.doc-img{width:52px;height:52px;border-radius:10px;background:var(--grey);flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:22px;overflow:hidden}
.doc-img img{width:100%;height:100%;object-fit:cover}
.doc-name{font-size:13px;font-weight:800;color:var(--dark)}
.doc-meta{font-size:10px;color:var(--muted);margin-top:2px}
.doc-type-badge{display:inline-block;background:var(--pink);color:var(--red);font-size:9px;font-weight:800;padding:1px 7px;border-radius:10px;margin-top:3px}

/* Staff scan */
.scan-wrapper.staff-scan-bg{background:#1e3a5f}

/* ═══ MODALS ═════════════════════════════════════════════════ */
.modal-overlay{position:absolute;inset:0;background:rgba(0,0,0,.5);z-index:400;display:none;align-items:flex-end}
.modal-overlay.open{display:flex}
.modal-sheet{background:var(--white);border-radius:24px 24px 0 0;padding:20px 20px 24px;width:100%;max-height:80%}
.modal-handle{width:36px;height:4px;background:var(--grey);border-radius:2px;margin:0 auto 16px}
.modal-title{font-family:'Sora',sans-serif;font-weight:700;font-size:16px;color:var(--dark);margin-bottom:12px}
.modal-input{width:100%;padding:12px;border-radius:12px;border:1.5px solid var(--grey);font-family:'Nunito',sans-serif;font-size:13px;outline:none;resize:none;margin-bottom:10px}
.modal-star-row{display:flex;gap:8px;justify-content:center;margin-bottom:14px}
.modal-star{font-size:32px;cursor:pointer;filter:grayscale(1);opacity:.4}
.modal-star.lit{filter:none;opacity:1;transform:scale(1.1)}
.modal-submit{width:100%;padding:13px;border-radius:50px;background:var(--red);color:#fff;border:none;font-size:14px;font-weight:800;cursor:pointer;font-family:'Nunito',sans-serif}
.modal-cancel{width:100%;padding:10px;background:none;border:none;color:var(--muted);font-size:13px;cursor:pointer;margin-top:4px;font-family:'Nunito',sans-serif}
.selfie-preview{width:100%;height:200px;border-radius:16px;background:var(--grey);display:flex;align-items:center;justify-content:center;overflow:hidden;margin-bottom:10px;position:relative}
#selfie-video{width:100%;height:100%;object-fit:cover;border-radius:16px;display:none}
#selfie-canvas{display:none}
.selfie-captured{width:100%;height:200px;border-radius:16px;object-fit:cover;margin-bottom:10px;display:none}
.selfie-btn-row{display:flex;gap:8px;margin-bottom:10px}
.selfie-btn{flex:1;padding:10px;border-radius:50px;border:none;font-size:12px;font-weight:800;cursor:pointer;font-family:'Nunito',sans-serif}
.selfie-btn.primary{background:var(--red);color:#fff}
.selfie-btn.secondary{background:var(--grey);color:var(--dark)}
.selfie-btn.success{background:var(--green);color:#fff}

/* ═══ CHATBOT ════════════════════════════════════════════════ */
.chat-bubble{position:absolute;bottom:70px;right:12px;width:52px;height:52px;border-radius:50%;border:none;cursor:pointer;box-shadow:0 4px 16px rgba(232,40,75,.4);z-index:100;overflow:hidden;display:none;animation:bob 3s ease-in-out infinite}
.chat-bubble img{width:100%;height:100%;object-fit:cover}
@keyframes bob{0%,100%{transform:translateY(0)}50%{transform:translateY(-4px)}}
.chat-panel{position:absolute;bottom:0;left:0;right:0;background:var(--white);border-radius:22px 22px 0 0;padding:14px 14px 6px;transform:translateY(100%);transition:transform .3s ease;z-index:200;max-height:72%;display:flex;flex-direction:column;box-shadow:0 -8px 32px rgba(0,0,0,.12)}
.chat-panel.open{transform:translateY(0)}
.chat-handle{width:36px;height:4px;background:var(--grey);border-radius:2px;margin:0 auto 10px}
.chat-title{font-family:'Sora',sans-serif;font-weight:700;font-size:14px;color:var(--dark);margin-bottom:8px}
.chat-messages{flex:1;overflow-y:auto;display:flex;flex-direction:column;gap:7px;max-height:200px}
.msg{max-width:85%;padding:9px 13px;border-radius:15px;font-size:12px;line-height:1.5}
.msg.bot{background:var(--grey);color:var(--dark);align-self:flex-start;border-bottom-left-radius:3px}
.msg.user{background:var(--red);color:#fff;align-self:flex-end;border-bottom-right-radius:3px}
.chat-input-row{display:flex;gap:7px;margin-top:8px;padding-bottom:4px}
.chat-input{flex:1;padding:9px 13px;border-radius:50px;border:1.5px solid var(--grey);font-family:'Nunito',sans-serif;font-size:12px;outline:none}
.chat-send{width:36px;height:36px;border-radius:50%;background:var(--red);color:#fff;border:none;cursor:pointer;font-size:14px;flex-shrink:0}

/* ═══ UTILS ══════════════════════════════════════════════════ */
.toast{position:absolute;bottom:78px;left:50%;transform:translateX(-50%);background:var(--dark);color:#fff;padding:9px 22px;border-radius:50px;font-size:12px;font-weight:700;opacity:0;transition:opacity .3s;z-index:999;white-space:nowrap;pointer-events:none}
.toast.show{opacity:1}
.net-badge{position:absolute;top:38px;left:50%;transform:translateX(-50%);background:#ef4444;color:#fff;font-size:10px;font-weight:700;padding:3px 14px;border-radius:0 0 9px 9px;z-index:300;display:none;white-space:nowrap}
.net-badge.show{display:block}
.spinner{width:30px;height:30px;border:3px solid var(--grey);border-top-color:var(--red);border-radius:50%;animation:spin .7s linear infinite;margin:20px auto}
@keyframes spin{to{transform:rotate(360deg)}}
.hint-box{margin:10px 14px;background:var(--pink);border-radius:12px;padding:10px 12px;display:flex;gap:8px;align-items:flex-start}
.hint-box span{font-size:11px;color:var(--red);font-weight:600;line-height:1.5}
</style>
</head>
<body>
<div class="phone" id="app">
  <div class="net-badge" id="net-badge">📡 Offline — cached data</div>

  <!-- ═══ SPLASH ════════════════════════════════════════════ -->
  <div id="splash" class="screen active">
    <div class="splash-logo-wrap">
      <img src="images/robinrose.png" class="splash-logo-img"
        onerror="this.style.display='none';document.getElementById('logo-fallback').style.display='flex'" alt="Robin Rose">
      <div class="splash-logo-fallback" id="logo-fallback">💊</div>
    </div>
    <div class="splash-title">PharMediSync</div>
    <div class="splash-sub">Robin Rose Trading · Iriga City, Bicol Region</div>
    <div class="role-label">Choose your role</div>
    <div class="role-cards">
      <div class="role-card" onclick="startCustomer()">
        <div class="role-card-icon customer">🛍️</div>
        <div>
          <div class="role-card-title">Customer / Walk-In</div>
          <div class="role-card-sub">Browse products · iScan · iRent · Feedback</div>
        </div>
        <div class="role-card-arrow">›</div>
      </div>
      <div class="role-card" onclick="showScreen('staff-login')">
        <div class="role-card-icon staff">🏥</div>
        <div>
          <div class="role-card-title">Staff / Admin</div>
          <div class="role-card-sub">Scan inbound · Tasks · Customer docs · Alerts</div>
        </div>
        <div class="role-card-arrow">›</div>
      </div>
    </div>
    <div class="splash-version">v3.1 · PWA · CI4 + MySQL</div>
  </div>

  <!-- ═══ STAFF LOGIN ════════════════════════════════════════ -->
  <div id="staff-login" class="screen">
    <div class="status-bar" style="background:#1e3a5f">
      <span id="sl-time">9:41</span><span>Staff Access</span><span></span>
    </div>
    <div style="flex:1;background:linear-gradient(160deg,#1e3a5f 0%,var(--dark) 100%);display:flex;flex-direction:column;justify-content:center;align-items:center;gap:14px;padding:32px 24px">
      <div class="login-logo">🏥</div>
      <div class="login-title">Staff Login</div>
      <div class="login-sub">Robin Rose Trading · Secure Access</div>
      <div class="login-form">
        <input class="login-input" id="staff-email" type="email" placeholder="Email address" value="staff@robinrose.com">
        <input class="login-input" id="staff-pass" type="password" placeholder="Password" value="staff123">
        <button class="login-btn" onclick="staffLogin()">🔐 Login as Staff</button>
        <button class="login-back" onclick="showScreen('splash')">← Back to role select</button>
      </div>
    </div>
  </div>

  <!-- ═══ HOME — CUSTOMER ════════════════════════════════════ -->
  <div id="home" class="screen">
    <div class="top-bar">
      <img src="images/robinrose.png" class="top-logo"
        onerror="this.outerHTML='<div class=\'top-brand\'>Phar<span>Medi</span>Sync</div>'" alt="Robin Rose">
      <div class="top-icons">
        <button class="icon-btn" onclick="showToast('🔔 No new notifications')">🔔</button>
        <button class="icon-btn" onclick="showScreen('profile')">👤</button>
      </div>
    </div>
    <div class="scroll-area">
      <div class="greet-band">
        <div class="greet-hello">Welcome back,</div>
        <div class="greet-name" id="home-greet">Hi there! 👋</div>
        <div class="greet-store"><span class="online-dot" id="conn-dot"></span><span id="conn-label">Robin Rose Trading · Iriga City</span></div>
      </div>
      <div class="quick-cards">
        <div class="qcard rent" onclick="showScreen('irent')"><div class="qcard-ico">🏥</div><div class="qcard-title">iRent</div><div class="qcard-sub">Scan · Compare · Rent</div></div>
        <div class="qcard" onclick="showScreen('scan')"><div class="qcard-ico">📷</div><div class="qcard-title">iScan</div><div class="qcard-sub">Product Lookup</div></div>
        <div class="qcard" onclick="showScreen('articles')"><div class="qcard-ico">📰</div><div class="qcard-title">Health Tips</div><div class="qcard-sub">Articles &amp; guides</div></div>
        <div class="qcard" onclick="openStoreRating()"><div class="qcard-ico">⭐</div><div class="qcard-title">Rate Store</div><div class="qcard-sub">Share your experience</div></div>
      </div>
      <div class="ad-banner" onclick="showScreen('irent')">
        <div class="ad-ico">🦽</div>
        <div><div class="ad-title">Rent a Wheelchair today</div><div class="ad-sub">Starting ₱150/day — Monthly deals available!</div></div>
      </div>
      <div class="store-rating-banner" onclick="openStoreRating()">
        <div class="store-stars" id="store-stars-display">⭐⭐⭐⭐⭐</div>
        <div class="store-rating-info">
          <div class="sr-label">Robin Rose Trading</div>
          <div><span class="sr-val" id="store-avg-val">4.7</span> <span class="sr-count" id="store-rating-count">(3 reviews)</span></div>
        </div>
        <div style="margin-left:auto;color:var(--red);font-size:12px;font-weight:700">Rate Us →</div>
      </div>
      <div class="section-label">Featured Products <a onclick="showScreen('showcase')">See all →</a></div>
      <div class="product-grid" id="home-products"><div style="grid-column:span 2"><div class="spinner"></div></div></div>
    </div>
    <div class="bottom-nav">
      <div class="nav-item active" onclick="showScreen('home')"><div class="nav-ico">🏠</div><div class="nav-lbl">Home</div></div>
      <div class="nav-item" onclick="showScreen('showcase')"><div class="nav-ico">🛍️</div><div class="nav-lbl">Products</div></div>
      <div class="nav-scan" onclick="showScreen('scan')">📷</div>
      <div class="nav-item" onclick="showScreen('articles')"><div class="nav-ico">📰</div><div class="nav-lbl">Articles</div></div>
      <div class="nav-item" onclick="showScreen('profile')"><div class="nav-ico">👤</div><div class="nav-lbl">Profile</div></div>
    </div>
  </div>

  <!-- ═══ PRODUCT SHOWCASE ════════════════════════════════════ -->
  <div id="showcase" class="screen">
    <div class="top-bar">
      <button class="back-btn" onclick="showScreen('home')">←</button>
      <div class="top-brand">Products</div>
      <div style="width:36px"></div>
    </div>
    <div class="scroll-area" style="padding:12px 0">
      <div class="product-grid" id="showcase-products"><div style="grid-column:span 2"><div class="spinner"></div></div></div>
    </div>
  </div>

  <!-- ═══ ISCAN ═════════════════════════════════════════════ -->
  <div id="scan" class="screen">
    <div class="top-bar">
      <button class="back-btn" onclick="stopCamera();showScreen('home')">←</button>
      <div class="top-brand">iScan</div>
      <div style="width:36px"></div>
    </div>
    <div class="scan-wrapper scroll-area">
      <div class="scan-title">Scan Product Barcode</div>
      <div class="scan-sub">Camera · Image · Manual entry</div>

      <!-- Camera viewfinder -->
      <div class="scan-box">
        <video id="scan-video" autoplay muted playsinline style="display:none"></video>
        <div class="scan-line" id="scan-line" style="display:none"></div>
        <div class="scan-corner tl"></div><div class="scan-corner tr"></div>
        <div class="scan-corner bl"></div><div class="scan-corner br"></div>
        <div class="scan-placeholder-ico" id="scan-placeholder">📷</div>
      </div>
      <button class="cam-btn" id="cam-toggle-btn" onclick="toggleCamera()">📷 Start Camera Scan</button>

      <!-- Scan mode tabs -->
      <div class="scan-modes">
        <button class="mode-btn active" onclick="setMode('lookup',this)">Customer Lookup</button>
      </div>

      <!-- ── Image upload scan ── -->
      <div class="img-scan-row">
        <label class="img-scan-label" for="img-scan-file">
          🖼️ Scan from Image
        </label>
        <input type="file" id="img-scan-file" accept="image/*" onchange="scanFromImage(this)">
      </div>
      <div class="img-preview-box" id="img-preview-box">
        <img id="img-preview" src="" alt="barcode image">
        <div class="img-scan-status" id="img-scan-status">🔍 Detecting barcode…</div>
      </div>

      <!-- Manual input -->
      <div class="manual-input-row">
        <input class="manual-input" id="barcode-input" placeholder="Enter SKU / barcode…"
          onkeydown="if(event.key==='Enter')doScan()">
        <button class="scan-go-btn" onclick="doScan()">Search</button>
      </div>

      <!-- Demo chips -->
      <div class="demo-chips">
        <button class="demo-chip" onclick="quickDemo('MR-001')">MR-001 Wheelchair</button>
        <button class="demo-chip" onclick="quickDemo('RE-003')">RE-003 Nebulizer</button>
        <button class="demo-chip" onclick="quickDemo('DD-001')">DD-001 Oximeter</button>
        <button class="demo-chip" onclick="quickDemo('MF-002')">MF-002 Cetirizine</button>
        <button class="demo-chip" onclick="quickDemo('ER-001')">ER-001 Life Vest</button>
      </div>

      <!-- Result card -->
      <div class="scan-result" id="scan-result"></div>
    </div>
    <div class="bottom-nav">
      <div class="nav-item" onclick="stopCamera();showScreen('home')"><div class="nav-ico">🏠</div><div class="nav-lbl">Home</div></div>
      <div class="nav-item" onclick="showScreen('showcase')"><div class="nav-ico">🛍️</div><div class="nav-lbl">Products</div></div>
      <div class="nav-scan" onclick="showScreen('scan')">📷</div>
      <div class="nav-item" onclick="showScreen('articles')"><div class="nav-ico">📰</div><div class="nav-lbl">Articles</div></div>
      <div class="nav-item" onclick="showScreen('profile')"><div class="nav-ico">👤</div><div class="nav-lbl">Profile</div></div>
    </div>
  </div>

  <!-- ═══ iRENT ════════════════════════════════════════════ -->
  <div id="irent" class="screen">
    <div class="irent-header">
      <div class="irent-header-ico">🏥</div>
      <div><div class="irent-header-title">iRent Self-Service</div><div class="irent-header-sub">Compare Rent vs Buy · Reserve Online</div></div>
    </div>
    <div class="scroll-area" style="padding-bottom:14px">
      <div class="hint-box"><span style="font-size:16px">💡</span><span>Scan any rentable item's barcode to view rates, compare, and reserve instantly.</span></div>
      <div id="rent-list"><div class="spinner" style="margin-top:20px"></div></div>
    </div>
    <div class="bottom-nav">
      <div class="nav-item" onclick="showScreen('home')"><div class="nav-ico">🏠</div><div class="nav-lbl">Home</div></div>
      <div class="nav-item active"><div class="nav-ico">🏥</div><div class="nav-lbl">iRent</div></div>
      <div class="nav-scan" onclick="showScreen('scan')">📷</div>
      <div class="nav-item" onclick="showScreen('articles')"><div class="nav-ico">📰</div><div class="nav-lbl">Articles</div></div>
      <div class="nav-item" onclick="showScreen('profile')"><div class="nav-ico">👤</div><div class="nav-lbl">Profile</div></div>
    </div>
  </div>

  <!-- ═══ ARTICLES ══════════════════════════════════════════ -->
  <div id="articles" class="screen">
    <div class="top-bar"><div class="top-brand">Health Tips &amp; Articles</div></div>
    <div class="scroll-area" id="articles-list" style="padding:12px 0"><div class="spinner"></div></div>
    <div class="bottom-nav">
      <div class="nav-item" onclick="showScreen('home')"><div class="nav-ico">🏠</div><div class="nav-lbl">Home</div></div>
      <div class="nav-item" onclick="showScreen('showcase')"><div class="nav-ico">🛍️</div><div class="nav-lbl">Products</div></div>
      <div class="nav-scan" onclick="showScreen('scan')">📷</div>
      <div class="nav-item active"><div class="nav-ico">📰</div><div class="nav-lbl">Articles</div></div>
      <div class="nav-item" onclick="showScreen('profile')"><div class="nav-ico">👤</div><div class="nav-lbl">Profile</div></div>
    </div>
  </div>

  <!-- ═══ PROFILE — CUSTOMER ═══════════════════════════════ -->
  <div id="profile" class="screen">
    <div class="profile-band">
      <div class="avatar" id="profile-avatar">👤</div>
      <div>
        <div class="profile-name" id="profile-name">Walk-In Customer</div>
        <div class="profile-email" id="profile-email">Guest Access</div>
        <div class="profile-badge">✓ Verified</div>
      </div>
    </div>
    <div class="scroll-area">
      <div class="menu-list">
        <div class="menu-section-label">My Activity</div>
        <div class="menu-item" onclick="showToast('📦 Loading rentals...')"><div class="mi-ico">📦</div><div class="mi-label">My Rentals</div><div class="mi-arrow">›</div></div>
        <div class="menu-item" onclick="showToast('🛒 Loading orders...')"><div class="mi-ico">🛒</div><div class="mi-label">My Orders</div><div class="mi-arrow">›</div></div>
        <div class="menu-item" onclick="showScreen('showcase')"><div class="mi-ico">🛍️</div><div class="mi-label">Browse All Products</div><div class="mi-arrow">›</div></div>
        <div class="menu-section-label">Feedback &amp; Suggestions</div>
        <div class="menu-item" onclick="openSuggestion()"><div class="mi-ico">💡</div><div class="mi-label">Suggest a Product</div><div class="mi-arrow">›</div></div>
        <div class="menu-item" onclick="openFeedbackModal()"><div class="mi-ico">📝</div><div class="mi-label">Send Feedback</div><div class="mi-arrow">›</div></div>
        <div class="menu-item" onclick="openStoreRating()"><div class="mi-ico">⭐</div><div class="mi-label">Rate Robin Rose Trading</div><div class="mi-arrow">›</div></div>
        <div class="menu-section-label">Account</div>
        <div class="menu-item" onclick="logout()"><div class="mi-ico">🚪</div><div class="mi-label" style="color:var(--red)">Log Out</div><div class="mi-arrow">›</div></div>
      </div>
    </div>
    <div class="bottom-nav">
      <div class="nav-item" onclick="showScreen('home')"><div class="nav-ico">🏠</div><div class="nav-lbl">Home</div></div>
      <div class="nav-item" onclick="showScreen('showcase')"><div class="nav-ico">🛍️</div><div class="nav-lbl">Products</div></div>
      <div class="nav-scan" onclick="showScreen('scan')">📷</div>
      <div class="nav-item" onclick="showScreen('articles')"><div class="nav-ico">📰</div><div class="nav-lbl">Articles</div></div>
      <div class="nav-item active"><div class="nav-ico">👤</div><div class="nav-lbl">Profile</div></div>
    </div>
  </div>

  <!-- ═══ PRODUCT DETAIL ════════════════════════════════════ -->
  <div id="product-detail" class="screen">
    <div class="top-bar">
      <button class="back-btn" id="detail-back">←</button>
      <div class="top-brand" id="detail-top-title">Product</div>
      <button class="icon-btn" onclick="showToast('🔗 Link copied!')">🔗</button>
    </div>
    <div class="scroll-area">
      <div class="detail-img-wrap" id="detail-img-wrap"><span id="detail-emoji">🦽</span></div>
      <div class="detail-body">
        <div class="detail-cat" id="detail-cat">—</div>
        <div class="detail-name" id="detail-name">—</div>
        <div class="detail-price-row">
          <div class="detail-buy-price" id="detail-buy-price">—</div>
          <div class="detail-rent-tag" id="detail-rent-tag" style="display:none">—</div>
        </div>
        <div class="detail-stock-row"><div class="stock-dot" id="detail-stock-dot"></div><span style="font-size:12px;font-weight:700" id="detail-stock-text">—</span></div>
        <div class="detail-info-label">Description</div>
        <div class="detail-info-text" id="detail-info-text">—</div>
        <div class="detail-info-label">Usage / Purpose</div>
        <div class="detail-info-text" id="detail-usage-text">—</div>
        <div class="detail-info-label">Instructions</div>
        <div class="detail-info-text" id="detail-instr-text">—</div>
        <div class="detail-info-label">Healthcare Tip</div>
        <div class="detail-info-text" id="detail-health-tip">—</div>
        <div class="detail-info-label">Batch Information</div>
        <div class="detail-info-text" id="detail-batch">—</div>
        <!-- YouTube Video -->
        <div id="detail-yt-wrap" style="display:none;margin-bottom:12px">
          <div class="detail-info-label">▶ Demo Video</div>
          <div class="detail-yt-player" id="detail-yt-player">
            <img id="detail-yt-thumb" src="" alt="video">
            <div class="detail-yt-overlay" id="detail-yt-overlay">
              <button class="detail-yt-btn" onclick="loadDetailVideo()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="#E8284B"><path d="M8 5v14l11-7z"/></svg>
              </button>
              <span class="detail-yt-lbl">Watch Demo</span>
            </div>
          </div>
        </div>
        <!-- Ratings -->
        <div class="detail-info-label">Customer Ratings</div>
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
          <div style="font-size:36px;font-weight:900;color:var(--dark);font-family:'Sora',sans-serif" id="detail-rating-val">—</div>
          <div>
            <div id="detail-stars-row" style="font-size:16px">☆☆☆☆☆</div>
            <div style="font-size:11px;color:var(--muted)" id="detail-rating-count">0 reviews</div>
          </div>
        </div>
        <button style="padding:10px 24px;background:var(--pink);color:var(--red);border:none;border-radius:50px;font-size:12px;font-weight:800;cursor:pointer;font-family:'Nunito',sans-serif;margin-bottom:12px" onclick="openProductRating()">⭐ Rate this product</button>
      </div>
    </div>
    <div class="detail-action-row">
      <button class="detail-btn buy" id="detail-buy-btn">Add to Cart</button>
      <button class="detail-btn rent" id="detail-rent-btn" style="display:none">🏥 Rent This</button>
    </div>
  </div>

  <!-- ═══ STAFF HOME ════════════════════════════════════════ -->
  <div id="staff-home" class="screen">
    <div class="top-bar">
      <img src="images/robinrose.png" class="top-logo"
        onerror="this.outerHTML='<div class=\'top-brand staff-brand\'>Staff<span>Panel</span></div>'" alt="RR">
      <div class="top-icons">
        <button class="icon-btn" id="alert-btn" onclick="showScreen('staff-alerts')">🔔<span class="badge" id="alert-badge" style="display:none">0</span></button>
        <button class="icon-btn" onclick="showScreen('staff-profile')">👤</button>
      </div>
    </div>
    <div class="scroll-area">
      <div class="staff-band">
        <div class="staff-greet">Welcome back,</div>
        <div class="staff-name" id="staff-greet-name">Staff</div>
        <div class="staff-role" id="staff-role-label">Robin Rose Trading · Staff</div>
      </div>
      <div class="staff-stats">
        <div class="stat-card"><div class="stat-ico">📦</div><div class="stat-val" id="stat-scans">—</div><div class="stat-lbl">Scans Today</div></div>
        <div class="stat-card"><div class="stat-ico">✅</div><div class="stat-val" id="stat-tasks">—</div><div class="stat-lbl">Open Tasks</div></div>
        <div class="stat-card"><div class="stat-ico">🔔</div><div class="stat-val" id="stat-alerts">—</div><div class="stat-lbl">Alerts</div></div>
      </div>
      <div class="section-label">Quick Actions</div>
      <div class="staff-quick">
        <div class="sqcard inbound" onclick="showStaffScan('inbound')"><div class="sqcard-ico">📥</div><div class="sqcard-title">Inbound Scan</div><div class="sqcard-sub">Receive stock</div></div>
        <div class="sqcard outbound" onclick="showStaffScan('outbound')"><div class="sqcard-ico">📤</div><div class="sqcard-title">Outbound Scan</div><div class="sqcard-sub">Dispatch items</div></div>
        <div class="sqcard receipt" onclick="showStaffScan('goodreceipt')"><div class="sqcard-ico">🧾</div><div class="sqcard-title">Good Receipt</div><div class="sqcard-sub">Verify delivery</div></div>
        <div class="sqcard tasks" onclick="showScreen('staff-tasks')"><div class="sqcard-ico">📋</div><div class="sqcard-title">Task Manager</div><div class="sqcard-sub">View &amp; update tasks</div></div>
        <div class="sqcard docs" onclick="showScreen('staff-docs')"><div class="sqcard-ico">📸</div><div class="sqcard-title">Customer Docs</div><div class="sqcard-sub">Selfie &amp; ID capture</div></div>
        <div class="sqcard alerts" onclick="showScreen('staff-alerts')"><div class="sqcard-ico">🚨</div><div class="sqcard-title">Alerts</div><div class="sqcard-sub">Unread notifications</div></div>
      </div>
    </div>
    <div class="bottom-nav">
      <div class="nav-item active-staff" onclick="showScreen('staff-home')"><div class="nav-ico">🏠</div><div class="nav-lbl">Home</div></div>
      <div class="nav-item" onclick="showScreen('staff-tasks')"><div class="nav-ico">📋</div><div class="nav-lbl">Tasks</div></div>
      <div class="nav-scan staff-scan" onclick="showStaffScan('inbound')">📷</div>
      <div class="nav-item" onclick="showScreen('staff-docs')"><div class="nav-ico">📸</div><div class="nav-lbl">Docs</div></div>
      <div class="nav-item" onclick="showScreen('staff-profile')"><div class="nav-ico">👤</div><div class="nav-lbl">Profile</div></div>
    </div>
  </div>

  <!-- ═══ STAFF SCAN ════════════════════════════════════════ -->
  <div id="staff-scan" class="screen">
    <div class="top-bar">
      <button class="back-btn" onclick="stopCamera();showScreen('staff-home')">←</button>
      <div class="top-brand staff-brand" id="staff-scan-title">Inbound Scan</div>
      <div style="width:36px"></div>
    </div>
    <div class="scan-wrapper staff-scan-bg scroll-area">
      <div class="scan-title">Staff Barcode Scanner</div>
      <div class="scan-sub" id="staff-scan-sub">Scan to receive new stock</div>
      <div class="scan-box" style="border-color:var(--blue)">
        <video id="staff-scan-video" autoplay muted playsinline style="display:none"></video>
        <div class="scan-line" id="staff-scan-line" style="display:none;background:linear-gradient(90deg,transparent,var(--blue),transparent)"></div>
        <div class="scan-corner tl" style="border-color:var(--blue)"></div><div class="scan-corner tr" style="border-color:var(--blue)"></div>
        <div class="scan-corner bl" style="border-color:var(--blue)"></div><div class="scan-corner br" style="border-color:var(--blue)"></div>
        <div class="scan-placeholder-ico" id="staff-placeholder">🔍</div>
      </div>
      <button class="cam-btn" id="staff-cam-btn" style="background:var(--blue)" onclick="toggleStaffCamera()">📷 Start Camera</button>
      <div class="manual-input-row">
        <input class="manual-input" id="staff-barcode-input" placeholder="Enter SKU / barcode…">
        <button class="scan-go-btn" style="background:var(--blue)" onclick="doStaffScan()">Scan</button>
      </div>
      <div id="staff-qty-row" style="display:none;width:100%;margin-top:8px">
        <div style="color:rgba(255,255,255,.6);font-size:11px;margin-bottom:4px;font-weight:700">Quantity</div>
        <div style="display:flex;gap:8px;align-items:center">
          <button onclick="adjustQty(-1)" style="width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,.1);border:none;color:#fff;font-size:18px;cursor:pointer">−</button>
          <input id="staff-qty" type="number" min="1" value="1" style="flex:1;padding:10px;border-radius:12px;background:rgba(255,255,255,.08);border:1.5px solid rgba(255,255,255,.1);color:#fff;font-size:16px;font-weight:800;text-align:center;font-family:'Nunito',sans-serif;outline:none">
          <button onclick="adjustQty(1)" style="width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,.1);border:none;color:#fff;font-size:18px;cursor:pointer">+</button>
        </div>
      </div>
      <div class="scan-result" id="staff-scan-result"></div>
    </div>
  </div>

  <!-- ═══ STAFF TASKS / ALERTS / DOCS / PROFILE (unchanged structure) ═ -->
  <div id="staff-tasks" class="screen">
    <div class="top-bar"><button class="back-btn" onclick="showScreen('staff-home')">←</button><div class="top-brand staff-brand">Task Manager</div><button class="icon-btn" onclick="openNewTask()">➕</button></div>
    <div class="scroll-area" id="task-list" style="padding:12px 0"><div class="spinner"></div></div>
    <div class="bottom-nav">
      <div class="nav-item" onclick="showScreen('staff-home')"><div class="nav-ico">🏠</div><div class="nav-lbl">Home</div></div>
      <div class="nav-item active-staff"><div class="nav-ico">📋</div><div class="nav-lbl">Tasks</div></div>
      <div class="nav-scan staff-scan" onclick="showStaffScan('inbound')">📷</div>
      <div class="nav-item" onclick="showScreen('staff-docs')"><div class="nav-ico">📸</div><div class="nav-lbl">Docs</div></div>
      <div class="nav-item" onclick="showScreen('staff-profile')"><div class="nav-ico">👤</div><div class="nav-lbl">Profile</div></div>
    </div>
  </div>
  <div id="staff-alerts" class="screen">
    <div class="top-bar"><button class="back-btn" onclick="showScreen('staff-home')">←</button><div class="top-brand staff-brand">Alerts</div><button class="icon-btn" onclick="markAllRead()">✓</button></div>
    <div class="scroll-area" id="alert-list" style="padding:12px 0"><div class="spinner"></div></div>
    <div class="bottom-nav">
      <div class="nav-item" onclick="showScreen('staff-home')"><div class="nav-ico">🏠</div><div class="nav-lbl">Home</div></div>
      <div class="nav-item" onclick="showScreen('staff-tasks')"><div class="nav-ico">📋</div><div class="nav-lbl">Tasks</div></div>
      <div class="nav-scan staff-scan" onclick="showStaffScan('inbound')">📷</div>
      <div class="nav-item active-staff"><div class="nav-ico">🔔</div><div class="nav-lbl">Alerts</div></div>
      <div class="nav-item" onclick="showScreen('staff-profile')"><div class="nav-ico">👤</div><div class="nav-lbl">Profile</div></div>
    </div>
  </div>
  <div id="staff-docs" class="screen">
    <div class="top-bar"><button class="back-btn" onclick="showScreen('staff-home')">←</button><div class="top-brand staff-brand">Customer Docs</div><button class="icon-btn" onclick="openSelfieCapture()">📸</button></div>
    <div class="scroll-area" style="padding:12px 0">
      <div class="hint-box"><span style="font-size:16px">📸</span><span>Capture customer selfies and ID photos saved with timestamp.</span></div>
      <div id="doc-list"><div class="spinner"></div></div>
    </div>
    <div class="bottom-nav">
      <div class="nav-item" onclick="showScreen('staff-home')"><div class="nav-ico">🏠</div><div class="nav-lbl">Home</div></div>
      <div class="nav-item" onclick="showScreen('staff-tasks')"><div class="nav-ico">📋</div><div class="nav-lbl">Tasks</div></div>
      <div class="nav-scan staff-scan" onclick="showStaffScan('inbound')">📷</div>
      <div class="nav-item active-staff"><div class="nav-ico">📸</div><div class="nav-lbl">Docs</div></div>
      <div class="nav-item" onclick="showScreen('staff-profile')"><div class="nav-ico">👤</div><div class="nav-lbl">Profile</div></div>
    </div>
  </div>
  <div id="staff-profile" class="screen">
    <div class="profile-band" style="background:linear-gradient(135deg,#1e3a5f,var(--blue))">
      <div class="avatar">🏥</div>
      <div>
        <div class="profile-name" id="staff-profile-name">Staff</div>
        <div class="profile-email" id="staff-profile-email">staff@robinrose.com</div>
        <div class="profile-badge" style="background:var(--blue)">✓ Staff Access</div>
      </div>
    </div>
    <div class="scroll-area">
      <div class="menu-list">
        <div class="menu-section-label">Staff Tools</div>
        <div class="menu-item" onclick="showStaffScan('inbound')"><div class="mi-ico">📥</div><div class="mi-label">Inbound Stock-In</div><div class="mi-arrow">›</div></div>
        <div class="menu-item" onclick="showStaffScan('outbound')"><div class="mi-ico">📤</div><div class="mi-label">Outbound Verify</div><div class="mi-arrow">›</div></div>
        <div class="menu-item" onclick="showStaffScan('goodreceipt')"><div class="mi-ico">🧾</div><div class="mi-label">Good Receipt Scan</div><div class="mi-arrow">›</div></div>
        <div class="menu-item" onclick="showScreen('staff-tasks')"><div class="mi-ico">📋</div><div class="mi-label">Task Manager</div><div class="mi-arrow">›</div></div>
        <div class="menu-item" onclick="showScreen('staff-alerts')"><div class="mi-ico">🔔</div><div class="mi-label">Alerts</div><div class="mi-arrow">›</div></div>
        <div class="menu-item" onclick="showScreen('staff-docs')"><div class="mi-ico">📸</div><div class="mi-label">Customer Documentation</div><div class="mi-arrow">›</div></div>
        <div class="menu-section-label">Account</div>
        <div class="menu-item" onclick="logout()"><div class="mi-ico">🚪</div><div class="mi-label" style="color:var(--red)">Log Out</div><div class="mi-arrow">›</div></div>
      </div>
    </div>
    <div class="bottom-nav">
      <div class="nav-item" onclick="showScreen('staff-home')"><div class="nav-ico">🏠</div><div class="nav-lbl">Home</div></div>
      <div class="nav-item" onclick="showScreen('staff-tasks')"><div class="nav-ico">📋</div><div class="nav-lbl">Tasks</div></div>
      <div class="nav-scan staff-scan" onclick="showStaffScan('inbound')">📷</div>
      <div class="nav-item" onclick="showScreen('staff-docs')"><div class="nav-ico">📸</div><div class="nav-lbl">Docs</div></div>
      <div class="nav-item active-staff"><div class="nav-ico">👤</div><div class="nav-lbl">Profile</div></div>
    </div>
  </div>

  <!-- ═══ MODALS ════════════════════════════════════════════ -->
  <div class="modal-overlay" id="feedback-modal">
    <div class="modal-sheet">
      <div class="modal-handle"></div>
      <div class="modal-title">📝 Send Feedback</div>
      <textarea class="modal-input" id="feedback-text" rows="4" placeholder="Share your experience..."></textarea>
      <button class="modal-submit" onclick="submitFeedback()">Send Feedback</button>
      <button class="modal-cancel" onclick="closeModal('feedback-modal')">Cancel</button>
    </div>
  </div>
  <div class="modal-overlay" id="suggestion-modal">
    <div class="modal-sheet">
      <div class="modal-handle"></div>
      <div class="modal-title">💡 Suggest a Product</div>
      <input class="modal-input" id="suggest-name" type="text" placeholder="Product name / brand">
      <textarea class="modal-input" id="suggest-desc" rows="3" placeholder="Description (optional)"></textarea>
      <textarea class="modal-input" id="suggest-reason" rows="2" placeholder="Why should we stock it?"></textarea>
      <button class="modal-submit" onclick="submitSuggestion()">Submit Suggestion</button>
      <button class="modal-cancel" onclick="closeModal('suggestion-modal')">Cancel</button>
    </div>
  </div>
  <div class="modal-overlay" id="store-rating-modal">
    <div class="modal-sheet">
      <div class="modal-handle"></div>
      <div class="modal-title">⭐ Rate Robin Rose Trading</div>
      <div class="modal-star-row" id="store-star-row">
        <span class="modal-star" onclick="selectStar('store',1,this)">⭐</span>
        <span class="modal-star" onclick="selectStar('store',2,this)">⭐</span>
        <span class="modal-star" onclick="selectStar('store',3,this)">⭐</span>
        <span class="modal-star" onclick="selectStar('store',4,this)">⭐</span>
        <span class="modal-star" onclick="selectStar('store',5,this)">⭐</span>
      </div>
      <textarea class="modal-input" id="store-rating-comment" rows="3" placeholder="Share your experience (optional)..."></textarea>
      <button class="modal-submit" onclick="submitStoreRating()">Submit Rating</button>
      <button class="modal-cancel" onclick="closeModal('store-rating-modal')">Cancel</button>
    </div>
  </div>
  <div class="modal-overlay" id="product-rating-modal">
    <div class="modal-sheet">
      <div class="modal-handle"></div>
      <div class="modal-title">⭐ Rate this Product</div>
      <div class="modal-star-row" id="product-star-row">
        <span class="modal-star" onclick="selectStar('product',1,this)">⭐</span>
        <span class="modal-star" onclick="selectStar('product',2,this)">⭐</span>
        <span class="modal-star" onclick="selectStar('product',3,this)">⭐</span>
        <span class="modal-star" onclick="selectStar('product',4,this)">⭐</span>
        <span class="modal-star" onclick="selectStar('product',5,this)">⭐</span>
      </div>
      <textarea class="modal-input" id="product-rating-comment" rows="3" placeholder="Your review (optional)..."></textarea>
      <button class="modal-submit" onclick="submitProductRating()">Submit Review</button>
      <button class="modal-cancel" onclick="closeModal('product-rating-modal')">Cancel</button>
    </div>
  </div>
  <div class="modal-overlay" id="selfie-modal">
    <div class="modal-sheet">
      <div class="modal-handle"></div>
      <div class="modal-title">📸 Capture Customer Photo</div>
      <div class="selfie-preview" id="selfie-preview">
        <video id="selfie-video" autoplay muted playsinline></video>
        <span id="selfie-placeholder-ico" style="font-size:40px;color:var(--muted)">👤</span>
      </div>
      <img id="selfie-captured" class="selfie-captured" alt="Captured">
      <canvas id="selfie-canvas"></canvas>
      <div style="margin-bottom:8px"><input class="modal-input" id="selfie-customer-id" type="number" placeholder="Customer User ID (required)"></div>
      <div class="selfie-btn-row">
        <button class="selfie-btn secondary" id="selfie-cam-btn" onclick="startSelfieCamera()">📷 Open Camera</button>
        <button class="selfie-btn primary" id="selfie-capture-btn" onclick="captureSelfie()" style="display:none">📸 Capture</button>
        <button class="selfie-btn secondary" id="selfie-retake-btn" onclick="retakeSelfie()" style="display:none">🔄 Retake</button>
      </div>
      <button class="selfie-btn success" id="selfie-save-btn" onclick="saveSelfie()" style="display:none;width:100%">✅ Save to Database</button>
      <button class="modal-cancel" onclick="closeSelfieModal()">Cancel</button>
    </div>
  </div>
  <div class="modal-overlay" id="task-modal">
    <div class="modal-sheet">
      <div class="modal-handle"></div>
      <div class="modal-title">➕ New Task</div>
      <input class="modal-input" id="task-title-input" type="text" placeholder="Task title">
      <textarea class="modal-input" id="task-desc-input" rows="2" placeholder="Description (optional)"></textarea>
      <select class="modal-input" id="task-priority-input" style="cursor:pointer">
        <option value="low">🟢 Low Priority</option>
        <option value="medium" selected>🔵 Medium Priority</option>
        <option value="high">🟡 High Priority</option>
        <option value="urgent">🔴 Urgent</option>
      </select>
      <input class="modal-input" id="task-due-input" type="date">
      <button class="modal-submit" onclick="submitTask()">Create Task</button>
      <button class="modal-cancel" onclick="closeModal('task-modal')">Cancel</button>
    </div>
  </div>

  <!-- Chatbot -->
  <button class="chat-bubble" id="chat-bubble" onclick="toggleChat()">
    <img src="images/chatbot.png" onerror="this.parentElement.innerHTML='🤖'" alt="Chat">
  </button>
  <div class="chat-panel" id="chat-panel">
    <div class="chat-handle"></div>
    <div class="chat-title">💬 PharMedi Assistant</div>
    <div class="chat-messages" id="chat-messages">
      <div class="msg bot">Hi! Ask me about Robin Rose Trading. Iriga's Medical and Supply Business!</div>
    </div>
    <div class="chat-input-row">
      <input class="chat-input" id="chat-input" placeholder="Ask anything…" onkeydown="if(event.key==='Enter')sendChat()">
      <button class="chat-send" onclick="sendChat()">➤</button>
    </div>
  </div>

  <div class="toast" id="toast"></div>
</div>

<script>
/* ════════════════════════════════════════════════════════════
   CONFIG
════════════════════════════════════════════════════════════ */
const BASE_URL = '<?= rtrim(base_url(), '/') ?>';
const API      = BASE_URL + '/api/v1';

let currentUser = null, authToken = null;
let currentMode = 'lookup', cameraActive = false;
let codeReader = null, staffCodeReader = null, staffCameraActive = false;
let rentProducts = [], selectedTiers = {};
let selectedStoreRating = 0, selectedProductRating = 0, currentDetailProductId = null;
let selfieStream = null, selfieDataUrl = null;
let isStaff = false;
let currentDetailYtEmbed = null;

/* ════════════════════════════════════════════════════════════
   NAVIGATION
════════════════════════════════════════════════════════════ */
const allScreens = [
  'splash','staff-login','home','showcase','scan','irent','articles','profile','product-detail',
  'staff-home','staff-scan','staff-tasks','staff-alerts','staff-docs','staff-profile'
];

function showScreen(id) {
  allScreens.forEach(s => document.getElementById(s)?.classList.remove('active'));
  document.getElementById(id)?.classList.add('active');
  const cb = document.getElementById('chat-bubble');
  if (cb) cb.style.display = ['home','irent','scan','showcase'].includes(id) ? 'flex' : 'none';
  document.getElementById('chat-panel').classList.remove('open');
  if (id !== 'scan' && cameraActive) stopCamera();
  if (!['staff-scan'].includes(id) && staffCameraActive) stopStaffCamera();
  if (id === 'articles')    loadArticles();
  if (id === 'showcase')    loadShowcase();
  if (id === 'irent')       loadRentPage();
  if (id === 'staff-tasks') loadTasks();
  if (id === 'staff-alerts')loadAlerts();
  if (id === 'staff-docs')  loadDocs();
  if (id === 'staff-home')  loadStaffStats();
}

/* ── Clock ── */
function tick() {
  const t = new Date().toLocaleTimeString('en-PH',{hour:'2-digit',minute:'2-digit',hour12:false});
  document.querySelectorAll('#status-time,#sl-time').forEach(el=>{if(el)el.textContent=t;});
}
setInterval(tick,1000); tick();

/* ── Network ── */
function updateNet() {
  const badge = document.getElementById('net-badge');
  const dot   = document.getElementById('conn-dot');
  const lbl   = document.getElementById('conn-label');
  const on    = navigator.onLine;
  badge.classList.toggle('show', !on);
  if (dot) dot.style.background = on ? 'var(--green)' : 'var(--amber)';
  if (lbl) lbl.textContent = on ? 'Robin Rose Trading · Iriga City' : 'Offline mode';
}
window.addEventListener('online',  () => { updateNet(); showToast('✅ Back online!'); });
window.addEventListener('offline', () => { updateNet(); showToast('📡 Offline mode'); });
updateNet();

/* ── Toast ── */
let toastT;
function showToast(m) {
  const t = document.getElementById('toast');
  t.textContent = m; t.classList.add('show');
  clearTimeout(toastT); toastT = setTimeout(()=>t.classList.remove('show'), 2800);
}

/* ── API ── */
async function apiFetch(path, opts={}) {
  const headers = {'Content-Type':'application/json',...(opts.headers||{})};
  if (authToken) headers['Authorization'] = `Bearer ${authToken}`;
  try {
    const r = await fetch(API+path, {...opts,headers});
    return await r.json();
  } catch(e) { return {success:false,message:'Network error'}; }
}

/* ════════════════════════════════════════════════════════════
   AUTH
════════════════════════════════════════════════════════════ */
async function startCustomer() {
  isStaff = false;
  const saved = localStorage.getItem('pms_cu');
  if (saved) {
    const d = JSON.parse(saved);
    authToken = d.token; currentUser = d.user;
    updateCustomerUI(currentUser);
  } else {
    const res = await apiFetch('/auth/login',{method:'POST',body:JSON.stringify({email:'walkin@pharmedisync.app',password:'guest123'})});
    if (res.success) {
      authToken = res.data.token; currentUser = res.data.user;
      localStorage.setItem('pms_cu', JSON.stringify({token:authToken,user:currentUser}));
      updateCustomerUI(currentUser);
    }
  }
  showScreen('home');
  loadHomeProducts();
  loadStoreRatings();
}

async function staffLogin() {
  const email = document.getElementById('staff-email').value;
  const pass  = document.getElementById('staff-pass').value;
  const res   = await apiFetch('/auth/login',{method:'POST',body:JSON.stringify({email,password:pass})});
  if (!res.success)                              { showToast('❌ '+res.message); return; }
  if (!['staff','admin'].includes(res.data.user.role)) { showToast('❌ Staff access only'); return; }
  authToken = res.data.token; currentUser = res.data.user; isStaff = true;
  localStorage.setItem('pms_su', JSON.stringify({token:authToken,user:currentUser}));
  updateStaffUI(currentUser);
  showScreen('staff-home');
  loadStaffStats(); loadAlerts();
}

function updateCustomerUI(u) {
  if (!u) return;
  document.getElementById('home-greet').textContent     = `Hi, ${u.name}! 👋`;
  document.getElementById('profile-name').textContent   = u.name;
  document.getElementById('profile-email').textContent  = u.email;
  document.getElementById('profile-avatar').textContent = u.name.charAt(0).toUpperCase();
}
function updateStaffUI(u) {
  if (!u) return;
  document.getElementById('staff-greet-name').textContent   = `Hi, ${u.name}! 👋`;
  document.getElementById('staff-role-label').textContent   = `Robin Rose Trading · ${u.role.charAt(0).toUpperCase()+u.role.slice(1)}`;
  document.getElementById('staff-profile-name').textContent  = u.name;
  document.getElementById('staff-profile-email').textContent = u.email;
}
function logout() {
  authToken = null; currentUser = null;
  localStorage.removeItem('pms_cu'); localStorage.removeItem('pms_su');
  showToast('👋 Logged out');
  showScreen('splash');
}

/* ════════════════════════════════════════════════════════════
   HOME PRODUCTS
════════════════════════════════════════════════════════════ */
async function loadHomeProducts() {
  const el   = document.getElementById('home-products');
  const data = await apiFetch('/products');
  if (!data.success) { el.innerHTML = '<div style="grid-column:span 2;color:var(--muted);font-size:13px;padding:12px">Could not load products.</div>'; return; }
  el.innerHTML = data.data.slice(0,6).map(p=>prodCardHTML(p)).join('');
}
async function loadShowcase() {
  const el   = document.getElementById('showcase-products');
  el.innerHTML = '<div style="grid-column:span 2"><div class="spinner"></div></div>';
  const data = await apiFetch('/products');
  if (!data.success) { el.innerHTML = '<div style="grid-column:span 2;padding:24px;text-align:center;color:var(--muted)">Failed to load.</div>'; return; }
  el.innerHTML = data.data.map(p=>prodCardHTML(p)).join('');
}
function prodCardHTML(p) {
  const stars     = starsHTML(p.avg_rating||0, 9);
  const rentBadge = p.is_rentable ? `<div class="prod-rent-badge">Rent ${p.rent?.daily?.fmt||'₱—'}/day</div>` : '';
  return `<div class="prod-card" onclick="openProductDetail(${p.id})">
    <div class="prod-img-wrap"><span style="font-size:36px">${p.emoji}</span>${rentBadge}</div>
    <div class="prod-body">
      <div class="prod-name">${p.name}</div>
      <div class="prod-price">${p.buy_price_fmt}</div>
      <div class="prod-stars">${stars}<span class="prod-rating-txt">(${p.rating_count||0})</span></div>
    </div>
  </div>`;
}
function starsHTML(avg, size=12) {
  const full = Math.round(avg);
  return Array.from({length:5},(_,i)=>`<span style="font-size:${size}px;color:${i<full?'var(--amber)':'#ddd'}">${i<full?'★':'☆'}</span>`).join('');
}

/* ════════════════════════════════════════════════════════════
   STORE RATINGS
════════════════════════════════════════════════════════════ */
async function loadStoreRatings() {
  const data = await apiFetch('/ratings?type=store');
  if (data.success && data.data) {
    const avg = data.data.avg || 4.7;
    const cnt = data.data.count || 0;
    document.getElementById('store-avg-val').textContent      = avg.toFixed(1);
    document.getElementById('store-rating-count').textContent = `(${cnt} review${cnt!==1?'s':''})`;
    document.getElementById('store-stars-display').textContent= '⭐'.repeat(Math.round(avg));
  }
}

/* ════════════════════════════════════════════════════════════
   PRODUCT DETAIL
════════════════════════════════════════════════════════════ */
async function openProductDetail(id, from='home') {
  currentDetailProductId = id;
  document.getElementById('detail-emoji').textContent = '⏳';
  document.getElementById('detail-name').textContent  = 'Loading...';
  document.getElementById('detail-back').onclick = () => showScreen(from);
  showScreen('product-detail');
  const data = await apiFetch('/products/'+id);
  if (!data.success) { showToast('❌ Failed to load'); return; }
  const p = data.data;
  // Image
  const imgWrap = document.getElementById('detail-img-wrap');
  if (p.image_url) {
    imgWrap.innerHTML = `<img src="${BASE_URL}/${p.image_url}" alt="${p.name}" onerror="this.outerHTML='<span style=font-size:72px>${p.emoji}</span>'">`;
  } else {
    imgWrap.innerHTML = `<span id="detail-emoji" style="font-size:72px">${p.emoji}</span>`;
  }
  document.getElementById('detail-cat').textContent        = p.category;
  document.getElementById('detail-name').textContent       = p.name;
  document.getElementById('detail-buy-price').textContent  = p.buy_price_fmt;
  document.getElementById('detail-info-text').textContent  = p.description  || '—';
  document.getElementById('detail-usage-text').textContent = p.usage_info   || '—';
  document.getElementById('detail-instr-text').textContent = p.instructions || '—';
  document.getElementById('detail-health-tip').textContent = p.health_tip   || '—';
  document.getElementById('detail-batch').textContent      =
    `SKU: ${p.sku} · Brand: ${p.brand_name||'—'} · Mfg: ${p.manufacturer||'—'} · Exp: ${p.exp_date||'N/A'}`;
  const dot = document.getElementById('detail-stock-dot');
  dot.className = 'stock-dot'+(p.stock.status==='low'?' low':p.stock.status==='out'?' out':'');
  document.getElementById('detail-stock-text').textContent = p.stock.label;
  const rt = document.getElementById('detail-rent-tag'), rb = document.getElementById('detail-rent-btn');
  if (p.is_rentable) {
    rt.textContent = `Rent ${p.rent?.daily?.fmt}/day`; rt.style.display='block';
    rb.style.display='block'; rb.onclick=()=>showScreen('irent');
  } else { rt.style.display='none'; rb.style.display='none'; }
  document.getElementById('detail-buy-btn').onclick = () => quickBuy(p.id, p.name);
  // YouTube
  const ytWrap = document.getElementById('detail-yt-wrap');
  if (p.youtube_id) {
    currentDetailYtEmbed = p.youtube_embed;
    document.getElementById('detail-yt-thumb').src = p.youtube_thumb;
    document.getElementById('detail-yt-overlay').style.display = 'flex';
    const iframe = document.getElementById('detail-yt-player').querySelector('iframe');
    if (iframe) iframe.remove();
    ytWrap.style.display = 'block';
  } else {
    ytWrap.style.display = 'none';
  }
  // Ratings
  const avg = parseFloat(p.avg_rating)||0, cnt = parseInt(p.rating_count)||0;
  document.getElementById('detail-rating-val').textContent   = avg.toFixed(1);
  document.getElementById('detail-stars-row').innerHTML      = starsHTML(avg,18);
  document.getElementById('detail-rating-count').textContent = `${cnt} review${cnt!==1?'s':''}`;
}

function loadDetailVideo() {
  if (!currentDetailYtEmbed) return;
  const player = document.getElementById('detail-yt-player');
  const iframe  = document.createElement('iframe');
  iframe.src = currentDetailYtEmbed + '&autoplay=1';
  iframe.allow = 'autoplay; encrypted-media; picture-in-picture';
  iframe.allowFullscreen = true;
  iframe.style.cssText = 'position:absolute;top:0;left:0;width:100%;height:100%;border:none;';
  document.getElementById('detail-yt-thumb').style.display  = 'none';
  document.getElementById('detail-yt-overlay').style.display= 'none';
  player.appendChild(iframe);
}

async function quickBuy(productId, name) {
  if (!currentUser) { showToast('⚠️ Please log in'); return; }
  const res = await apiFetch('/orders',{method:'POST',body:JSON.stringify({user_id:currentUser.id,product_id:productId,qty:1})});
  showToast(res.success ? `🛒 ${name} added to cart!` : '❌ '+(res.message||'Failed'));
}

/* ════════════════════════════════════════════════════════════
   ISCAN — SCAN RESULT CARD (Full Product Info + YouTube)
════════════════════════════════════════════════════════════ */
function setMode(m, btn) {
  currentMode = m;
  document.querySelectorAll('.mode-btn').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('scan-result').className = 'scan-result';
}
function quickDemo(v) { document.getElementById('barcode-input').value = v; doScan(); }
async function doScan() {
  const v = document.getElementById('barcode-input').value.trim();
  if (!v) { showToast('Enter a barcode or SKU'); return; }
  await performScan(v);
}

async function performScan(code) {
  const res = document.getElementById('scan-result');
  res.className = 'scan-result show';
  res.innerHTML = '<div style="padding:16px;text-align:center"><div class="spinner" style="border-top-color:var(--red)"></div><div style="color:var(--muted);font-size:11px;margin-top:4px">Searching product…</div></div>';

  const data = await apiFetch(`/scan/${encodeURIComponent(code.toUpperCase())}?mode=${currentMode}`);

  if (!data.success || !data.data) {
    res.innerHTML = `
      <div style="padding:20px">
        <div class="sr-not-found">
          <div class="sr-nf-ico">❌</div>
          <div class="sr-nf-title">Product Not Found</div>
          <div class="sr-nf-sub">SKU / Barcode <strong>${code.toUpperCase()}</strong> is not registered in the system.</div>
        </div>
      </div>`;
    return;
  }

  const p  = data.data;
  const st = p.stock;
  const stockClass = st.status==='ok' ? 'sr-stock-ok' : st.status==='low' ? 'sr-stock-low' : 'sr-stock-out';
  const modeLabel  = currentMode.charAt(0).toUpperCase() + currentMode.slice(1);

  // ── Hero image ──
  const heroContent = p.image_url
    ? `<img src="${BASE_URL}/${p.image_url}" alt="${p.name}" onerror="this.outerHTML='<div class=sr-hero-emoji>${p.emoji}</div>'">`
    : `<div class="sr-hero-emoji">${p.emoji}</div>`;

  // ── Rent tag in hero ──
  const rentHeroTag = p.is_rentable
    ? `<span class="sr-rent-hero-tag">Rent ${p.rent?.daily?.fmt}/day</span>` : '';

  // ── Rent price tag ──
  const rentTag = p.is_rentable
    ? `<div class="sr-rent-tag">Rent from ${p.rent?.daily?.fmt}/day</div>` : '';

  // ── YouTube video block ──
  let ytBlock = '';
  if (p.youtube_id) {
    ytBlock = `
      <div class="sr-yt-wrap">
        <div class="sr-yt-header">
          <div class="sr-yt-icon">
            <svg viewBox="0 0 24 17" fill="white" xmlns="http://www.w3.org/2000/svg" style="width:14px;height:10px">
              <path d="M23.5 2.5s-.3-2-1.2-2.8c-1.1-1.2-2.4-1.2-3-1.3C16.6 0 12 0 12 0s-4.6 0-7.3.4c-.6 0-1.9.1-3 1.3C.8.5.5 2.5.5 2.5S.2 4.8.2 7.1v2.2c0 2.3.3 4.6.3 4.6s.3 2 1.2 2.8c1.1 1.2 2.6 1.1 3.3 1.2C7.2 18 12 18 12 18s4.6 0 7.3-.4c.6-.1 1.9-.1 3-1.3.9-.8 1.2-2.8 1.2-2.8s.3-2.3.3-4.6V7.1c0-2.3-.3-4.6-.3-4.6zM9.7 12.4V5.1l8.1 3.7-8.1 3.6z"/>
            </svg>
          </div>
          <div class="sr-yt-label">Demo Video</div>
        </div>
        <div class="sr-yt-player" id="sr-yt-${p.id}" data-embed="${p.youtube_embed}&autoplay=1">
          <img class="yt-thumb" src="${p.youtube_thumb}" alt="video thumbnail">
          <div class="sr-yt-overlay" id="sr-yt-overlay-${p.id}">
            <button class="sr-yt-play" onclick="loadScanVideo('${p.id}')">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="#E8284B"><path d="M8 5v14l11-7z"/></svg>
            </button>
            <span class="sr-yt-play-lbl">Watch Product Demo</span>
          </div>
        </div>
      </div>`;
  } else {
    ytBlock = `<div class="sr-no-video">No demo video available for this product.</div>`;
  }

  // ── Rent action button ──
  const rentBtn = p.is_rentable
    ? `<button class="sr-btn-rent" style="display:block" onclick="showScreen('irent')">🏥 Rent This</button>` : '';

  res.innerHTML = `
    <div class="sr-found-bar">
      <div class="sr-found-dot"></div>
      <span class="sr-found-txt">Product Found</span>
      <span class="sr-mode-tag">${modeLabel}</span>
    </div>

    <div class="sr-hero">
      ${heroContent}
      <div class="sr-hero-overlay">
        <span class="sr-stock-pill ${stockClass}">${st.label}</span>
        ${rentHeroTag}
      </div>
    </div>

    <div class="sr-body">

      <div class="sr-cat-row">
        <span class="sr-cat-badge">${p.category}</span>
        <span class="sr-sku">SKU: ${p.sku}</span>
      </div>

      <div class="sr-name">${p.name}</div>

      <div class="sr-price-row">
        <div class="sr-buy-price">${p.buy_price_fmt}</div>
        ${rentTag}
      </div>

      <hr class="sr-divider">

      <div class="sr-info-grid">
        <div class="sr-info-cell">
          <div class="sr-info-label">Brand</div>
          <div class="sr-info-value">${p.brand_name || '—'}</div>
        </div>
        <div class="sr-info-cell">
          <div class="sr-info-label">Manufacturer</div>
          <div class="sr-info-value">${p.manufacturer || '—'}</div>
        </div>
        <div class="sr-info-cell">
          <div class="sr-info-label">Category</div>
          <div class="sr-info-value">${p.category_icon} ${p.category}</div>
        </div>
        <div class="sr-info-cell">
          <div class="sr-info-label">Barcode</div>
          <div class="sr-info-value" style="font-size:11px">${p.barcode || p.sku}</div>
        </div>
      </div>

      <hr class="sr-divider">

      <div>
        <div class="sr-section-label">Description</div>
        <div class="sr-section-text">${p.description || '—'}</div>
      </div>

      <div>
        <div class="sr-section-label">Usage / Purpose</div>
        <div class="sr-section-text">${p.usage_info || '—'}</div>
      </div>

      <div>
        <div class="sr-section-label">Instructions</div>
        <div class="sr-section-text">${p.instructions || '—'}</div>
      </div>

      <div>
        <div class="sr-section-label">Health Tip</div>
        <div class="sr-section-text">${p.health_tip || '—'}</div>
      </div>

      <hr class="sr-divider">

      ${ytBlock}

      <hr class="sr-divider">

      <div class="sr-actions">
        <button class="sr-btn-buy" onclick="openProductDetail(${p.id},'scan')">View Full Detail</button>
        ${rentBtn}
        ${!p.is_rentable ? `<button class="sr-btn-rent" style="display:block;background:var(--dark)" onclick="quickBuy(${p.id},'${p.name.replace(/'/g,"\\'")}')">🛒 Add to Cart</button>` : ''}
      </div>

    </div>`;
}

function loadScanVideo(productId) {
  const player  = document.getElementById(`sr-yt-${productId}`);
  const overlay = document.getElementById(`sr-yt-overlay-${productId}`);
  const embed   = player.dataset.embed;
  if (!embed) return;
  const iframe = document.createElement('iframe');
  iframe.src = embed;
  iframe.allow = 'autoplay; encrypted-media; picture-in-picture';
  iframe.allowFullscreen = true;
  iframe.style.cssText = 'position:absolute;top:0;left:0;width:100%;height:100%;border:none;';
  player.querySelector('.yt-thumb').style.display = 'none';
  overlay.style.display = 'none';
  player.appendChild(iframe);
}

/* ════════════════════════════════════════════════════════════
   IMAGE BARCODE SCANNING
════════════════════════════════════════════════════════════ */
function scanFromImage(input) {
  const file = input.files[0];
  if (!file) return;

  const previewBox = document.getElementById('img-preview-box');
  const previewImg = document.getElementById('img-preview');
  const statusEl   = document.getElementById('img-scan-status');

  const reader = new FileReader();
  reader.onload = function(e) {
    previewImg.src = e.target.result;
    previewBox.classList.add('show');
    statusEl.textContent = '🔍 Detecting barcode…';

    // Try ZXing first (browser multi-format)
    const img = new Image();
    img.onload = async function() {
      try {
        const canvas  = document.createElement('canvas');
        canvas.width  = img.width;
        canvas.height = img.height;
        canvas.getContext('2d').drawImage(img, 0, 0);

        // ZXing decode from canvas
        const hints = new Map();
        const formats = [
          ZXing.BarcodeFormat.CODE_128,
          ZXing.BarcodeFormat.EAN_13,
          ZXing.BarcodeFormat.EAN_8,
          ZXing.BarcodeFormat.QR_CODE,
          ZXing.BarcodeFormat.CODE_39,
          ZXing.BarcodeFormat.DATA_MATRIX,
        ];
        hints.set(ZXing.DecodeHintType.POSSIBLE_FORMATS, formats);

        const reader2 = new ZXing.MultiFormatReader();
        reader2.setHints(hints);

        const luminance = new ZXing.HTMLCanvasElementLuminanceSource(canvas);
        const binaryBitmap = new ZXing.BinaryBitmap(new ZXing.HybridBinarizer(luminance));
        const result = reader2.decode(binaryBitmap);

        const code = result.getText();
        statusEl.textContent = `✅ Detected: ${code}`;
        document.getElementById('barcode-input').value = code;
        setTimeout(async () => { await performScan(code); }, 400);

      } catch(zErr) {
        // Fallback: Quagga2 for 1D barcodes
        if (typeof Quagga !== 'undefined') {
          Quagga.decodeSingle({
            decoder: { readers: ['code_128_reader','ean_reader','ean_8_reader','code_39_reader','upc_reader'] },
            locate: true,
            src: e.target.result,
          }, function(result) {
            if (result && result.codeResult) {
              const code = result.codeResult.code;
              statusEl.textContent = `✅ Detected: ${code}`;
              document.getElementById('barcode-input').value = code;
              setTimeout(async () => { await performScan(code); }, 400);
            } else {
              statusEl.textContent = '⚠️ Could not detect barcode. Try manual entry.';
              showToast('⚠️ No barcode detected in image');
            }
          });
        } else {
          statusEl.textContent = '⚠️ Could not detect barcode. Try manual entry.';
          showToast('⚠️ No barcode detected. Try manual entry.');
        }
      }
    };
    img.src = e.target.result;
  };
  reader.readAsDataURL(file);
  // Reset input so same file can be re-selected
  input.value = '';
}

/* ════════════════════════════════════════════════════════════
   CAMERA SCAN
════════════════════════════════════════════════════════════ */
async function toggleCamera() {
  if (cameraActive) { stopCamera(); return; }
  const btn = document.getElementById('cam-toggle-btn');
  const vid = document.getElementById('scan-video');
  const ph  = document.getElementById('scan-placeholder');
  const sl  = document.getElementById('scan-line');
  btn.textContent = '⏳ Starting…'; btn.disabled = true;
  try {
    if (typeof ZXing === 'undefined') throw new Error('ZXing not loaded');
    codeReader = new ZXing.BrowserMultiFormatReader();
    const devs = await codeReader.listVideoInputDevices();
    if (!devs.length) throw new Error('No camera');
    const did = devs.find(d=>/back|rear|environment/i.test(d.label))?.deviceId || devs[0].deviceId;
    vid.style.display='block'; ph.style.display='none'; sl.style.display='block';
    cameraActive=true; btn.textContent='⏹ Stop Camera'; btn.classList.add('stop'); btn.disabled=false;
    await codeReader.decodeFromVideoDevice(did,'scan-video',async(r)=>{
      if(r){const c=r.getText();document.getElementById('barcode-input').value=c;stopCamera();await performScan(c);}
    });
  } catch(e) { showToast('❌ Camera unavailable'); resetCameraUI(); }
}
function stopCamera() {
  if (codeReader){try{codeReader.reset();}catch(e){}codeReader=null;}
  cameraActive=false; resetCameraUI();
}
function resetCameraUI() {
  const btn=document.getElementById('cam-toggle-btn');
  const vid=document.getElementById('scan-video');
  const ph=document.getElementById('scan-placeholder');
  const sl=document.getElementById('scan-line');
  if(btn){btn.textContent='📷 Start Camera Scan';btn.classList.remove('stop');btn.disabled=false;}
  if(vid){vid.style.display='none';vid.srcObject=null;}
  if(ph) ph.style.display='block';
  if(sl) sl.style.display='none';
}

/* ════════════════════════════════════════════════════════════
   STAFF SCAN
════════════════════════════════════════════════════════════ */
let staffScanMode = 'inbound';
function showStaffScan(mode) {
  staffScanMode = mode;
  const titles = {inbound:'📥 Inbound Scan',outbound:'📤 Outbound Scan',goodreceipt:'🧾 Good Receipt'};
  const subs   = {inbound:'Scan to receive new stock',outbound:'Scan to dispatch items',goodreceipt:'Scan to verify delivery'};
  document.getElementById('staff-scan-title').textContent = titles[mode];
  document.getElementById('staff-scan-sub').textContent   = subs[mode];
  document.getElementById('staff-qty-row').style.display  = ['inbound','goodreceipt'].includes(mode)?'block':'none';
  document.getElementById('staff-scan-result').className  = 'scan-result';
  document.getElementById('staff-barcode-input').value    = '';
  showScreen('staff-scan');
}
async function toggleStaffCamera() {
  if (staffCameraActive){stopStaffCamera();return;}
  const btn=document.getElementById('staff-cam-btn');
  const vid=document.getElementById('staff-scan-video');
  const ph=document.getElementById('staff-placeholder');
  const sl=document.getElementById('staff-scan-line');
  btn.textContent='⏳ Starting…'; btn.disabled=true;
  try {
    if (typeof ZXing==='undefined') throw new Error('ZXing not loaded');
    staffCodeReader = new ZXing.BrowserMultiFormatReader();
    const devs = await staffCodeReader.listVideoInputDevices();
    if (!devs.length) throw new Error('No camera');
    const did = devs.find(d=>/back|rear|environment/i.test(d.label))?.deviceId||devs[0].deviceId;
    vid.style.display='block'; ph.style.display='none'; sl.style.display='block';
    staffCameraActive=true; btn.textContent='⏹ Stop Camera'; btn.disabled=false;
    await staffCodeReader.decodeFromVideoDevice(did,'staff-scan-video',async(r)=>{
      if(r){const c=r.getText();document.getElementById('staff-barcode-input').value=c;stopStaffCamera();await doStaffScan();}
    });
  } catch(e){showToast('❌ Camera unavailable');btn.textContent='📷 Start Camera';btn.disabled=false;}
}
function stopStaffCamera(){
  if(staffCodeReader){try{staffCodeReader.reset();}catch(e){}staffCodeReader=null;}
  staffCameraActive=false;
  const btn=document.getElementById('staff-cam-btn');
  const vid=document.getElementById('staff-scan-video');
  const ph=document.getElementById('staff-placeholder');
  const sl=document.getElementById('staff-scan-line');
  if(btn){btn.textContent='📷 Start Camera';btn.disabled=false;}
  if(vid){vid.style.display='none';vid.srcObject=null;}
  if(ph) ph.style.display='block';
  if(sl) sl.style.display='none';
}
function adjustQty(delta){const inp=document.getElementById('staff-qty');inp.value=Math.max(1,(parseInt(inp.value)||1)+delta);}

async function doStaffScan(){
  const code=document.getElementById('staff-barcode-input').value.trim();
  const qty=parseInt(document.getElementById('staff-qty')?.value||1);
  if(!code){showToast('Enter a barcode or SKU');return;}
  const res=document.getElementById('staff-scan-result');
  res.className='scan-result show';
  res.innerHTML='<div style="padding:16px;text-align:center"><div class="spinner"></div></div>';
  const data=await apiFetch(`/scan/${encodeURIComponent(code.toUpperCase())}?mode=${staffScanMode}`);
  if(!data.success||!data.data){
    res.innerHTML=`<div style="padding:20px"><div class="sr-not-found"><div class="sr-nf-ico">❌</div><div class="sr-nf-title">Not Found</div><div class="sr-nf-sub">SKU <strong>${code.toUpperCase()}</strong> is not registered.</div></div></div>`;
    return;
  }
  const p=data.data,st=p.stock;
  const sc=st.status==='ok'?'stock-ok':st.status==='low'?'stock-low':'stock-out';
  const qtyInfo=['inbound','goodreceipt'].includes(staffScanMode)
    ?`<div class="result-row"><span class="result-label">Qty to Add</span><span class="result-val" style="color:var(--green)">+${qty} units</span></div>`
    :staffScanMode==='outbound'?`<div class="result-row"><span class="result-label">Qty to Dispatch</span><span class="result-val" style="color:var(--red)">-1 unit</span></div>`:'';
  res.innerHTML=`
    <div class="sr-found-bar">
      <div class="sr-found-dot"></div>
      <span class="sr-found-txt">Found · ${staffScanMode.toUpperCase()}</span>
    </div>
    <div style="padding:14px">
      <div class="sr-name" style="font-size:15px;margin-bottom:8px">${p.emoji} ${p.name}</div>
      <div style="display:flex;flex-direction:column;gap:5px;font-size:12px">
        <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">SKU</span><strong>${p.sku}</strong></div>
        <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Brand</span><strong>${p.brand_name||'—'}</strong></div>
        <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Current Stock</span><strong class="${sc}">${st.label}</strong></div>
        ${qtyInfo?`<div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Adjustment</span><strong>${qtyInfo.match(/>(.*?)<\/span>/s)?.[1]||''}</strong></div>`:''}
      </div>
      <div style="display:flex;gap:7px;margin-top:12px">
        <button class="sr-btn-buy" style="font-size:11px;padding:9px" onclick="confirmStaffScan('${code}',${qty})">✅ Confirm</button>
        <button class="sr-btn-buy" style="font-size:11px;padding:9px;background:var(--grey);color:var(--dark)" onclick="document.getElementById('staff-scan-result').className='scan-result'">✕ Cancel</button>
      </div>
    </div>`;
}

async function confirmStaffScan(code, qty){
  const endpoint=staffScanMode==='inbound'?'/scan/inbound':staffScanMode==='outbound'?'/scan/outbound':'/scan/goodreceipt';
  const res=await apiFetch(endpoint,{method:'POST',body:JSON.stringify({sku:code.toUpperCase(),qty,user_id:currentUser?.id,notes:''})});
  showToast(res.success?`✅ ${staffScanMode} confirmed for ${code}`:'❌ '+(res.message||'Failed'));
  if(res.success){document.getElementById('staff-scan-result').className='scan-result';document.getElementById('staff-barcode-input').value='';loadStaffStats();}
}

/* ════════════════════════════════════════════════════════════
   STAFF STATS / TASKS / ALERTS / DOCS
════════════════════════════════════════════════════════════ */
async function loadStaffStats(){
  const [tasks,alerts]=await Promise.all([apiFetch('/tasks'),apiFetch(`/alerts?user_id=${currentUser?.id||2}`)]);
  const openTasks=tasks.success?tasks.data.filter(t=>t.status!=='done'&&t.status!=='cancelled').length:'—';
  const unread=alerts.success?alerts.data.filter(a=>!parseInt(a.is_read)).length:'—';
  document.getElementById('stat-tasks').textContent=openTasks;
  document.getElementById('stat-alerts').textContent=unread;
  document.getElementById('stat-scans').textContent='—';
  const badge=document.getElementById('alert-badge');
  if(typeof unread==='number'&&unread>0){badge.textContent=unread;badge.style.display='flex';}else badge.style.display='none';
}

async function loadTasks(){
  const el=document.getElementById('task-list');el.innerHTML='<div class="spinner"></div>';
  const data=await apiFetch('/tasks');
  if(!data.success||!data.data.length){el.innerHTML='<div style="padding:24px;text-align:center;color:var(--muted)">No tasks found.</div>';return;}
  const icons={urgent:'🔴',high:'🟡',medium:'🔵',low:'🟢'};
  el.innerHTML=data.data.map(t=>`
    <div class="task-card ${t.priority}">
      <div class="task-title">${t.title}<span class="priority-badge ${t.priority}">${icons[t.priority]||''} ${t.priority}</span></div>
      <div class="task-meta">${t.description||''} ${t.due_date?'· Due: '+t.due_date:''} · ${t.status}</div>
      <div class="task-actions">
        ${t.status!=='done'?`<button class="task-btn done" onclick="updateTask(${t.id},'done')">✓ Done</button>`:'<span style="font-size:10px;color:var(--green);font-weight:700">✓ Completed</span>'}
        ${t.status==='pending'?`<button class="task-btn progress" onclick="updateTask(${t.id},'in_progress')">▶ Start</button>`:''}
      </div>
    </div>`).join('');
}
async function updateTask(id,status){await apiFetch('/tasks/'+id,{method:'PUT',body:JSON.stringify({status})});loadTasks();showToast('✅ Task updated');}
function openNewTask(){document.getElementById('task-modal').classList.add('open');}
async function submitTask(){
  const title=document.getElementById('task-title-input').value.trim();
  if(!title){showToast('Title required');return;}
  const res=await apiFetch('/tasks',{method:'POST',body:JSON.stringify({title,description:document.getElementById('task-desc-input').value,priority:document.getElementById('task-priority-input').value,due_date:document.getElementById('task-due-input').value||null,created_by:currentUser?.id})});
  if(res.success){closeModal('task-modal');loadTasks();showToast('✅ Task created');}else showToast('❌ '+(res.message||'Failed'));
}

async function loadAlerts(){
  const el=document.getElementById('alert-list');el.innerHTML='<div class="spinner"></div>';
  const data=await apiFetch(`/alerts?user_id=${currentUser?.id||2}`);
  if(!data.success||!data.data.length){el.innerHTML='<div style="padding:24px;text-align:center;color:var(--muted)">No alerts.</div>';return;}
  const typeIcons={low_stock:'📦',expiry:'⚠️',task:'📋',rental:'🏥',system:'⚙️'};
  el.innerHTML=data.data.map(a=>`
    <div class="alert-card ${!parseInt(a.is_read)?'unread':''}" onclick="markAlertRead(${a.id},this)">
      <div class="alert-ico ${a.type}">${typeIcons[a.type]||'🔔'}</div>
      <div style="flex:1"><div class="alert-title">${a.title}</div><div class="alert-msg">${a.message||''}</div><div class="alert-time">${a.created_at}</div></div>
      ${!parseInt(a.is_read)?'<div class="unread-dot"></div>':''}
    </div>`).join('');
}
async function markAlertRead(id,el){await apiFetch('/alerts/'+id+'/read',{method:'PUT'});el.classList.remove('unread');el.querySelector('.unread-dot')?.remove();loadStaffStats();}
async function markAllRead(){
  const data=await apiFetch(`/alerts?user_id=${currentUser?.id||2}`);
  if(data.success){for(const a of data.data){if(!parseInt(a.is_read))await apiFetch('/alerts/'+a.id+'/read',{method:'PUT'});}}
  loadAlerts();loadStaffStats();showToast('✅ All alerts marked read');
}

async function loadDocs(){
  const el=document.getElementById('doc-list');el.innerHTML='<div class="spinner"></div>';
  const data=await apiFetch('/customer-docs');
  if(!data.success||!data.data.length){el.innerHTML='<div style="padding:24px;text-align:center;color:var(--muted)">No documents yet. Tap 📸 to capture.</div>';return;}
  el.innerHTML=data.data.map(d=>`
    <div class="doc-card">
      <div class="doc-img">${d.file_path?`<img src="${BASE_URL}/${d.file_path}" onerror="this.outerHTML='📸'" alt="photo">`:'📸'}</div>
      <div style="flex:1">
        <div class="doc-name">${d.customer_name||'Customer #'+d.user_id}</div>
        <div class="doc-meta">${d.customer_email||''}</div>
        <div class="doc-meta">Captured: ${d.captured_at}</div>
        <div class="doc-meta">Staff: ${d.staff_name||'—'}</div>
        <span class="doc-type-badge">${d.doc_type||'selfie'}</span>
      </div>
    </div>`).join('');
}

/* ── Selfie capture ── */
function openSelfieCapture(){
  selfieDataUrl=null;
  document.getElementById('selfie-modal').classList.add('open');
  document.getElementById('selfie-captured').style.display='none';
  document.getElementById('selfie-video').style.display='none';
  document.getElementById('selfie-placeholder-ico').style.display='block';
  document.getElementById('selfie-cam-btn').style.display='block';
  document.getElementById('selfie-capture-btn').style.display='none';
  document.getElementById('selfie-retake-btn').style.display='none';
  document.getElementById('selfie-save-btn').style.display='none';
}
async function startSelfieCamera(){
  try{selfieStream=await navigator.mediaDevices.getUserMedia({video:{facingMode:'user'},audio:false});const vid=document.getElementById('selfie-video');vid.srcObject=selfieStream;vid.style.display='block';document.getElementById('selfie-placeholder-ico').style.display='none';document.getElementById('selfie-cam-btn').style.display='none';document.getElementById('selfie-capture-btn').style.display='block';}catch(e){showToast('❌ Camera access denied');}
}
function captureSelfie(){
  const vid=document.getElementById('selfie-video'),canvas=document.getElementById('selfie-canvas');
  canvas.width=vid.videoWidth;canvas.height=vid.videoHeight;canvas.getContext('2d').drawImage(vid,0,0);
  selfieDataUrl=canvas.toDataURL('image/jpeg',.8);
  const img=document.getElementById('selfie-captured');img.src=selfieDataUrl;img.style.display='block';vid.style.display='none';
  if(selfieStream)selfieStream.getTracks().forEach(t=>t.stop());
  document.getElementById('selfie-capture-btn').style.display='none';document.getElementById('selfie-retake-btn').style.display='block';document.getElementById('selfie-save-btn').style.display='block';
}
function retakeSelfie(){selfieDataUrl=null;document.getElementById('selfie-captured').style.display='none';document.getElementById('selfie-retake-btn').style.display='none';document.getElementById('selfie-save-btn').style.display='none';document.getElementById('selfie-cam-btn').style.display='block';document.getElementById('selfie-placeholder-ico').style.display='block';}
async function saveSelfie(){
  if(!selfieDataUrl){showToast('No photo captured');return;}
  const uid=document.getElementById('selfie-customer-id').value.trim();
  if(!uid){showToast('Enter Customer User ID');return;}
  const btn=document.getElementById('selfie-save-btn');btn.textContent='⏳ Saving…';btn.disabled=true;
  const res=await apiFetch('/customer-docs',{method:'POST',body:JSON.stringify({user_id:parseInt(uid),doc_type:'selfie',image_base64:selfieDataUrl,captured_by:currentUser?.id,notes:`Captured via PWA on ${new Date().toLocaleString('en-PH')}`})});
  if(res.success){showToast(`✅ Selfie saved! Doc #${res.data.doc_id}`);closeSelfieModal();loadDocs();}else{showToast('❌ '+(res.message||'Save failed'));btn.textContent='✅ Save to Database';btn.disabled=false;}
}
function closeSelfieModal(){if(selfieStream)selfieStream.getTracks().forEach(t=>t.stop());selfieStream=null;selfieDataUrl=null;document.getElementById('selfie-modal').classList.remove('open');}

/* ════════════════════════════════════════════════════════════
   iRENT
════════════════════════════════════════════════════════════ */
async function loadRentPage(){
  const el=document.getElementById('rent-list');
  const data=await apiFetch('/products?rentable=1');
  if(!data.success||!data.data.length){el.innerHTML='<div style="padding:24px;text-align:center;color:var(--muted)">No rentable products.</div>';return;}
  rentProducts=data.data;
  el.innerHTML=data.data.map(p=>{
    const sc=p.stock.status==='ok'?'var(--green)':p.stock.status==='low'?'var(--amber)':'#ef4444';
    const be=p.rent?.breakeven_days;
    return `<div class="rent-item-card">
      <div class="ric-top" onclick="toggleRent('ritem-${p.id}','rarr-${p.id}')">
        <div class="ric-img">${p.emoji}</div>
        <div style="flex:1"><div class="ric-name">${p.name}</div><div class="ric-cat">${p.category} · ${p.sku}</div><div class="ric-price">From ${p.rent?.daily?.fmt}/day</div></div>
        <div id="rarr-${p.id}" style="color:var(--muted);transition:transform .2s">▼</div>
      </div>
      <div class="ric-detail" id="ritem-${p.id}">
        <div class="tier-row" id="tiers-${p.id}">
          <div class="tier-btn sel" onclick="selTier('${p.id}',0,this)"><div class="t-label">Daily</div><div class="t-price">${p.rent?.daily?.fmt}</div></div>
          <div class="tier-btn" onclick="selTier('${p.id}',1,this)"><div class="t-label">Weekly</div><div class="t-price">${p.rent?.weekly?.fmt}</div></div>
          <div class="tier-btn" onclick="selTier('${p.id}',2,this)"><div class="t-label">Monthly</div><div class="t-price">${p.rent?.monthly?.fmt}</div></div>
        </div>
        <div style="font-size:11px;font-weight:800;color:var(--dark);margin-bottom:5px">📊 Rent vs Buy</div>
        <table class="compare-table"><tr><th>Option</th><th>Cost</th><th>Best For</th></tr>
          <tr><td class="hl">Rent (1 mo)</td><td class="hl">${p.rent?.monthly?.fmt}</td><td>Short-term</td></tr>
          <tr><td>Buy</td><td>${p.buy_price_fmt}</td><td>Long-term</td></tr>
          ${be?`<tr><td colspan="3" style="font-size:10px;color:var(--muted)">💡 Break-even at ${be} days (~${Math.ceil(be/30)} mo)</td></tr>`:''}
        </table>
        <div class="terms-box"><strong>Deposit required</strong> upon rental. <strong>Late fee</strong> per day overdue. Return in original condition.</div>
        <div style="display:flex;align-items:center;gap:5px;margin-bottom:8px">
          <div style="width:7px;height:7px;border-radius:50%;background:${sc};flex-shrink:0"></div>
          <span style="font-size:11px;font-weight:700;color:${sc}">${p.stock.label}</span>
        </div>
        <button class="rent-cta" id="rent-cta-${p.id}" ${p.stock.status==='out'?'disabled':''} onclick="submitRental(${p.id},'${p.name.replace(/'/g,"\\'")}')">
          ${p.stock.status==='out'?'Out of Stock':'Reserve Now'}
        </button>
      </div>
    </div>`;
  }).join('');
}
function toggleRent(id,arrId){
  const el=document.getElementById(id),arr=document.getElementById(arrId);
  const was=el.classList.contains('open');
  document.querySelectorAll('.ric-detail').forEach(d=>d.classList.remove('open'));
  document.querySelectorAll('[id^="rarr-"]').forEach(a=>a.style.transform='');
  if(!was){el.classList.add('open');if(arr)arr.style.transform='rotate(180deg)';}
}
function selTier(pid,idx,btn){document.getElementById('tiers-'+pid).querySelectorAll('.tier-btn').forEach(b=>b.classList.remove('sel'));btn.classList.add('sel');selectedTiers[pid]=idx;}
async function submitRental(productId,name){
  if(!currentUser){showToast('⚠️ Log in to reserve');return;}
  const tiers=['daily','weekly','monthly'],idx=selectedTiers[productId]??0;
  const btn=document.getElementById('rent-cta-'+productId);
  btn.disabled=true;btn.textContent='⏳ Processing…';
  const res=await apiFetch('/rentals',{method:'POST',body:JSON.stringify({user_id:currentUser.id,product_id:productId,tier:tiers[idx],start_date:new Date().toISOString().split('T')[0]})});
  if(res.success){showToast(`✅ ${name} reserved!`);btn.textContent='✅ Reserved!';setTimeout(()=>{btn.disabled=false;btn.textContent='Reserve Now';loadRentPage();},3000);}
  else{showToast('❌ '+(res.message||'Failed'));btn.disabled=false;btn.textContent='Reserve Now';}
}

/* ════════════════════════════════════════════════════════════
   ARTICLES
════════════════════════════════════════════════════════════ */
async function loadArticles(){
  const el=document.getElementById('articles-list');el.innerHTML='<div class="spinner"></div>';
  const data=await apiFetch('/articles');
  if(!data.success){el.innerHTML='<div style="padding:24px;text-align:center;color:var(--muted)">Failed.</div>';return;}
  el.innerHTML=data.data.map(a=>`
    <div class="article-card" onclick="showToast('📰 Opening: ${a.title.substring(0,30)}…')">
      <div class="article-img" style="font-size:38px">${a.emoji}</div>
      <div class="article-body"><div class="chip">${a.category}</div><div class="article-title">${a.title}</div><div class="article-meta">${a.read_time} min read</div></div>
    </div>`).join('');
}

/* ════════════════════════════════════════════════════════════
   MODALS — FEEDBACK / RATING
════════════════════════════════════════════════════════════ */
function openFeedbackModal(){document.getElementById('feedback-modal').classList.add('open');}
function openSuggestion(){document.getElementById('suggestion-modal').classList.add('open');}
function openStoreRating(){document.getElementById('store-rating-modal').classList.add('open');}
function openProductRating(){document.getElementById('product-rating-modal').classList.add('open');}
function closeModal(id){document.getElementById(id).classList.remove('open');}
function selectStar(ctx,val,el){
  if(ctx==='store')selectedStoreRating=val;else selectedProductRating=val;
  const rowId=ctx==='store'?'store-star-row':'product-star-row';
  document.getElementById(rowId).querySelectorAll('.modal-star').forEach((s,i)=>s.classList.toggle('lit',i<val));
}
async function submitFeedback(){
  const msg=document.getElementById('feedback-text').value.trim();
  if(!msg){showToast('Please write a message');return;}
  const res=await apiFetch('/feedback',{method:'POST',body:JSON.stringify({user_id:currentUser?.id,type:'feedback',message:msg})});
  showToast(res.success?'✅ Feedback sent! Thank you.':'❌ Failed');
  if(res.success){document.getElementById('feedback-text').value='';closeModal('feedback-modal');}
}
async function submitSuggestion(){
  const name=document.getElementById('suggest-name').value.trim();
  if(!name){showToast('Product name required');return;}
  const res=await apiFetch('/suggestions',{method:'POST',body:JSON.stringify({user_id:currentUser?.id,product_name:name,description:document.getElementById('suggest-desc').value,reason:document.getElementById('suggest-reason').value})});
  showToast(res.success?'✅ Suggestion submitted!':'❌ Failed');
  if(res.success)closeModal('suggestion-modal');
}
async function submitStoreRating(){
  if(!selectedStoreRating){showToast('Please select a star rating');return;}
  const res=await apiFetch('/ratings',{method:'POST',body:JSON.stringify({user_id:currentUser?.id,type:'store',rating:selectedStoreRating,comment:document.getElementById('store-rating-comment').value})});
  showToast(res.success?`✅ Thank you for your ${selectedStoreRating}⭐ rating!`:'❌ Failed');
  if(res.success){closeModal('store-rating-modal');selectedStoreRating=0;loadStoreRatings();}
}
async function submitProductRating(){
  if(!selectedProductRating){showToast('Please select a star rating');return;}
  if(!currentDetailProductId){showToast('No product selected');return;}
  const res=await apiFetch('/ratings',{method:'POST',body:JSON.stringify({user_id:currentUser?.id,type:'product',product_id:currentDetailProductId,rating:selectedProductRating,comment:document.getElementById('product-rating-comment').value})});
  showToast(res.success?`✅ Review submitted! ${selectedProductRating}⭐`:'❌ Failed');
  if(res.success){closeModal('product-rating-modal');selectedProductRating=0;openProductDetail(currentDetailProductId);}
}

/* ════════════════════════════════════════════════════════════
   CHATBOT
════════════════════════════════════════════════════════════ */
function toggleChat(){document.getElementById('chat-panel').classList.toggle('open');}
async function sendChat(){
  const inp=document.getElementById('chat-input'),msgs=document.getElementById('chat-messages');
  const text=inp.value.trim();if(!text)return;
  const uEl=document.createElement('div');uEl.className='msg user';uEl.textContent=text;msgs.appendChild(uEl);
  inp.value='';
  const tyEl=document.createElement('div');tyEl.className='msg bot';tyEl.textContent='…';msgs.appendChild(tyEl);
  msgs.scrollTop=msgs.scrollHeight;
  const skuM=text.toUpperCase().match(/[A-Z]{2,4}-\d{3}/);
  let reply;
  if(skuM){
    const d=await apiFetch(`/scan/${skuM[0]}?mode=lookup`);
    reply=d.success&&d.data
      ?`${d.data.emoji} ${d.data.name}\n💰 Buy: ${d.data.buy_price_fmt}${d.data.is_rentable?`\n🏥 Rent: ${d.data.rent?.daily?.fmt}/day`:''}\n📦 Stock: ${d.data.stock.label}${d.data.youtube_id?'\n▶ Demo video available!':''}`
      :`❓ SKU ${skuM[0]} not found.`;
  } else {
    const l=text.toLowerCase();
    const canned={'wheelchair':'🦽 Wheelchair — Rent ₱150/day, buy ₱5,000.','nebulizer':'🫁 Nebulizer — Rent ₱100/day, buy ₱2,500.','oximeter':'🩺 Oximeter — ₱800, for sale only.','cetirizine':'💊 Cetirizine — ₱120/pack.','rent':'🏥 Use the iRent tab to browse, compare, and reserve!','hi':'👋 Hello! How can I help you?','hello':'👋 Hi there! Ask me about products or SKUs.','help':'🤖 Ask: product names, SKUs, prices, or stock info.'};
    reply='🤖 Not sure. Try a product name, SKU, or type "help".';
    for(const[k,v] of Object.entries(canned)){if(l.includes(k)){reply=v;break;}}
  }
  tyEl.remove();
  const bEl=document.createElement('div');bEl.className='msg bot';bEl.style.whiteSpace='pre-line';bEl.textContent=reply;msgs.appendChild(bEl);
  msgs.scrollTop=msgs.scrollHeight;
}

/* ════════════════════════════════════════════════════════════
   SERVICE WORKER
════════════════════════════════════════════════════════════ */
if('serviceWorker' in navigator){
  window.addEventListener('load',()=>{
    navigator.serviceWorker.register(BASE_URL+'/sw.js')
      .then(r=>console.log('✅ SW:',r.scope)).catch(e=>console.warn('SW fail',e));
  });
}

/* ════════════════════════════════════════════════════════════
   INIT
════════════════════════════════════════════════════════════ */
(function init(){
  const su=localStorage.getItem('pms_su');
  const cu=localStorage.getItem('pms_cu');
  if(su){const d=JSON.parse(su);authToken=d.token;currentUser=d.user;isStaff=true;updateStaffUI(currentUser);}
  else if(cu){const d=JSON.parse(cu);authToken=d.token;currentUser=d.user;updateCustomerUI(currentUser);}
})();
</script>
<!-- Quagga2 loaded async as fallback for image barcode decoding -->
<script src="https://cdn.jsdelivr.net/npm/@ericblade/quagga2@1.8.4/dist/quagga.min.js" async></script>
</body>
</html>