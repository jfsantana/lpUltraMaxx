<?php
/**
 * Plantilla compartida – Tarjeta NFC UltraMaxx
 * Cada carpeta (jose/, yohander/, yenny/) define $persona y hace require de este archivo.
 * Un solo diseño = un solo lugar donde corregir.
 */
if (!isset($persona)) { header('Location: https://quimicosultramaxx.com.ve/', true, 302); exit; }

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$base = '../media/um/';
$empresa = [
    'nombre'   => 'UltraMaxx',
    'razon'    => 'Químicos UltraMaxx',
    'lema'     => 'De la química a tu hogar y empresa',
    'web'      => 'https://quimicosultramaxx.com.ve/',
    'web_txt'  => 'quimicosultramaxx.com.ve',
    'wa_gral'  => '584241653991',
    'ig'       => 'https://www.instagram.com/quimicosultramaxx',
    'ig_txt'   => '@quimicosultramaxx',
];

$sedes = [
    ['Plantas', [
        ['Planta Caricuao (sede principal)', 'Caricuao UD1, Av. Carrasquel, local N.º 11, Caracas'],
        ['Planta Cagua', 'Cagua, Av. Bermúdez, galpón N.º 104 (38-37), Aragua'],
    ]],
    ['Tiendas propias', [
        ['Caricuao UD1', 'Caricuao UD1, Caracas'],
        ['Carapita', 'Mercado de Techos Rojos, pasillo del medio, Caracas'],
        ['Antímano (La Bomba)', 'Al lado del Seguro Social, antigua bomba, Parate Bueno, Caracas'],
        ['Ruiz Pineda', 'Ruiz Pineda, Caracas'],
        ['Las Adjuntas', 'Frente al Metro de Las Adjuntas, Caracas'],
    ]],
    ['Franquicias', [
        ['Catia', 'Calle Colombia, Caracas'],
        ['Las Tejerías', 'Calle Ayacucho, local n.º 1, casco central de Las Tejerías, Aragua'],
    ]],
];

$productos = [
    ['desinfectante-lavanda.webp', 'Desinfectante lavanda'],
    ['desinfectante-verde.webp', 'Desinfectante verde'],
    ['suavizante.webp', 'Suavizante'],
    ['desinfectante-cherry.webp', 'Desinfectante cherry'],
    ['refrigerante-rojo.webp', 'Refrigerante rojo'],
    ['detergente-con-suavizante.webp', 'Detergente con suavizante'],
    ['jabon-liquido-multiuso.webp', 'Jabón líquido multiuso'],
    ['desengrasante.webp', 'Desengrasante'],
    ['ambientador-car.webp', 'Ambientador automotriz'],
];

$tel_e164 = $persona['tel'];                       // +58XXXXXXXXXX
$tel_wa   = ltrim($tel_e164, '+');
$wa_texto = rawurlencode('Hola ' . $persona['nombre'] . ', te escribo desde tu tarjeta UltraMaxx.');
$wa_link  = 'https://wa.me/' . $tel_wa . '?text=' . $wa_texto;
$wa_gral  = 'https://wa.me/' . $empresa['wa_gral'] . '?text=' . rawurlencode('Hola UltraMaxx, quisiera información.');
$nombre_completo = $persona['nombre'] . ' ' . $persona['apellido'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= h($nombre_completo) ?> · UltraMaxx</title>
<meta name="description" content="<?= h($nombre_completo) ?> — UltraMaxx. De la química a tu hogar y empresa. Contáctame por WhatsApp, llamada o correo.">
<meta name="theme-color" content="#0a3a99">
<link rel="icon" type="image/png" href="<?= $base ?>favicon-192.png">
<link rel="apple-touch-icon" href="<?= $base ?>apple-touch-icon.png">
<meta property="og:title" content="<?= h($nombre_completo) ?> · UltraMaxx">
<meta property="og:description" content="De la química a tu hogar y empresa. Escríbeme por WhatsApp.">
<meta property="og:image" content="<?= $base ?>portada.jpg">
<meta property="og:type" content="website">
<meta name="robots" content="noindex">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
:root{
  --blue:#0a3a99; --blue-2:#0d47b8; --navy:#00205b; --navy-2:#001540;
  --yellow:#f4c414; --yellow-2:#ffd94a; --sky:#9cd4e4; --white:#fff;
  --muted:#b9cdf0; --glass:rgba(255,255,255,.08); --glass-b:rgba(255,255,255,.16);
  --r:18px; --ease:cubic-bezier(.2,.8,.2,1);
}
*{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent}
html{background:var(--navy)}
body{font-family:'Outfit',system-ui,sans-serif;color:var(--white);min-height:100vh;display:flex;justify-content:center;overflow-x:hidden;
  background:
    radial-gradient(120% 60% at 50% -10%,var(--blue-2) 0%,transparent 60%),
    linear-gradient(180deg,var(--blue) 0%,#08307f 45%,var(--navy) 100%);
  background-attachment:fixed}
svg{display:block}
a{color:inherit;text-decoration:none}

/* ---------- capas de fondo ---------- */
#bubbles{position:fixed;inset:0;width:100%;height:100%;pointer-events:none;z-index:0}
.caustics{position:fixed;inset:-20%;z-index:0;pointer-events:none;opacity:.5;
  background:
   radial-gradient(40% 30% at 20% 20%,rgba(156,212,228,.22),transparent 70%),
   radial-gradient(35% 28% at 80% 35%,rgba(244,196,20,.10),transparent 70%),
   radial-gradient(45% 30% at 40% 80%,rgba(156,212,228,.14),transparent 70%);
  animation:drift 22s ease-in-out infinite alternate}
@keyframes drift{to{transform:translate3d(4%,3%,0) scale(1.08)}}

.card{position:relative;z-index:2;width:100%;max-width:480px;padding:calc(26px + env(safe-area-inset-top)) 18px calc(40px + env(safe-area-inset-bottom));display:flex;flex-direction:column}

/* ---------- cabecera ---------- */
.hero{text-align:center;position:relative;z-index:3}
.logo{display:inline-block;width:170px;position:relative;animation:logoIn 1s var(--ease) both}
.logo img{width:100%;height:auto;filter:drop-shadow(0 6px 18px rgba(0,10,40,.55))}
.logo::after{ /* destello: máscara fija con la forma del logo; solo la luz se desplaza por dentro */
  content:"";position:absolute;inset:0;pointer-events:none;
  background:linear-gradient(105deg,transparent 42%,rgba(255,255,255,.9) 50%,transparent 58%) no-repeat;
  background-size:300% 100%;background-position:130% 0;
  -webkit-mask:url(<?= $base ?>logo.png) center/contain no-repeat;mask:url(<?= $base ?>logo.png) center/contain no-repeat;
  animation:sheen 5.5s 1.6s infinite}
@keyframes sheen{0%{background-position:130% 0}35%,100%{background-position:-30% 0}}
@keyframes logoIn{from{opacity:0;transform:translateY(-14px) scale(.92)}}

.nombre{margin-top:22px;line-height:.92;font-weight:900;letter-spacing:-.03em;font-size:clamp(3.4rem,17vw,5.2rem);position:relative}
/* nombre con "líquido" amarillo que sube y ondea dentro de las letras */
.liquid{display:block;position:relative;color:transparent;
  background:
    url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 20' preserveAspectRatio='none'%3E%3Cpath d='M0 10 Q25 0 50 10 T100 10 T150 10 T200 10 V20 H0Z' fill='%23f4c414'/%3E%3C/svg%3E") 0 100%/200px 22px repeat-x,
    linear-gradient(var(--yellow),var(--yellow)) 0 100%/100% 0 no-repeat,
    rgba(255,255,255,.14);
  -webkit-background-clip:text;background-clip:text;
  animation:wave 3.2s linear infinite, fill 2.4s .5s var(--ease) forwards;
  -webkit-text-stroke:1px rgba(255,255,255,.18)}
.liquid.is-full{background:linear-gradient(135deg,var(--yellow-2),var(--yellow) 60%,#e5a800);-webkit-background-clip:text;background-clip:text;animation:none}
@keyframes wave{to{background-position:200px 100%,0 100%,0 0}}
@keyframes fill{from{background-size:200px 22px,100% 0,auto}to{background-size:200px 22px,100% 100%,auto}}
.apellido{display:block;color:var(--white);opacity:0;animation:up .9s .55s var(--ease) forwards;text-shadow:0 8px 30px rgba(0,15,60,.5)}
.cargo{margin-top:14px;font-size:.8rem;font-weight:600;letter-spacing:.26em;text-transform:uppercase;color:var(--sky);opacity:0;animation:up .8s .8s var(--ease) forwards}
.cargo span{color:var(--yellow)}
.lema{margin:16px auto 0;max-width:300px;font-size:.98rem;color:var(--muted);font-weight:400;opacity:0;animation:up .8s .8s var(--ease) forwards}
.lema b{color:var(--yellow);font-weight:600}
@keyframes up{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:none}}

/* ---------- escaparate de productos ---------- */

/* ---------- franja amarilla con cifras ---------- */
.stats{margin:14px -18px 0;background:var(--yellow);color:var(--navy);display:grid;grid-template-columns:repeat(3,1fr);position:relative;
  box-shadow:0 10px 30px rgba(0,10,40,.35);opacity:0;animation:up .8s 1.15s var(--ease) forwards}
.stats div{padding:14px 8px 12px;text-align:center}
.stats div+div{border-left:1px solid rgba(0,32,91,.18)}
.stats strong{display:block;font-size:1.8rem;font-weight:900;line-height:1;letter-spacing:-.02em}
.stats span{font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;opacity:.8}

/* ---------- secciones ---------- */
.sec{display:flex;align-items:center;gap:10px;margin:26px 2px 12px}
.sec h2{font-size:.72rem;font-weight:700;letter-spacing:.24em;text-transform:uppercase;color:var(--yellow)}
.sec i{flex:1;height:1px;background:linear-gradient(90deg,rgba(244,196,20,.55),transparent)}

.reveal{opacity:0;transform:translateY(22px);transition:opacity .7s var(--ease),transform .7s var(--ease);transition-delay:var(--d,0s)}
.reveal.in{opacity:1;transform:none}

/* botones principales */
.actions{display:flex;flex-direction:column;gap:11px}
.btn{--mx:50%;--my:50%;position:relative;overflow:hidden;display:flex;align-items:center;gap:14px;padding:14px 16px;border-radius:var(--r);
  background:var(--glass);border:1px solid var(--glass-b);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);
  transition:transform .3s var(--ease),border-color .3s,background .3s,box-shadow .3s;box-shadow:0 10px 26px -12px rgba(0,10,40,.6)}
.btn::before{content:"";position:absolute;inset:0;pointer-events:none;opacity:0;transition:opacity .3s;
  background:radial-gradient(180px circle at var(--mx) var(--my),rgba(255,255,255,.22),transparent 70%)}
.btn:hover::before,.btn:active::before{opacity:1}
.btn:hover{border-color:rgba(244,196,20,.6)}
.btn:active{transform:scale(.985)}
.ic{width:46px;height:46px;border-radius:14px;flex:none;display:grid;place-items:center;background:rgba(244,196,20,.14);color:var(--yellow);border:1px solid rgba(244,196,20,.28)}
.tx{display:flex;flex-direction:column;min-width:0;flex:1}
.tx b{font-size:1rem;font-weight:700;line-height:1.2}
.tx small{font-size:.76rem;color:var(--muted);margin-top:2px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.chev{opacity:.6;transition:transform .3s var(--ease),opacity .3s}
.btn:hover .chev{transform:translateX(4px);opacity:1}

.btn.primary{background:linear-gradient(135deg,var(--yellow-2),var(--yellow) 55%,#e5a800);color:var(--navy);border-color:rgba(255,255,255,.5);
  box-shadow:0 14px 34px -10px rgba(244,196,20,.55)}
.btn.primary .ic{background:rgba(0,32,91,.14);border-color:rgba(0,32,91,.2);color:var(--navy)}
.btn.primary .tx small{color:rgba(0,32,91,.75)}
.btn.primary::after{content:"";position:absolute;top:0;bottom:0;width:40%;left:-60%;background:linear-gradient(105deg,transparent,rgba(255,255,255,.55),transparent);animation:shine 4.5s 2s infinite}
@keyframes shine{0%,55%{left:-60%}100%{left:130%}}
.btn.primary .ic{position:relative}
.btn.primary .ic::before{content:"";position:absolute;inset:-4px;border-radius:17px;border:2px solid rgba(0,32,91,.35);animation:ring 2.4s infinite}
@keyframes ring{0%{transform:scale(.85);opacity:.9}100%{transform:scale(1.35);opacity:0}}

.duo{display:grid;grid-template-columns:1fr;gap:11px}
.duo .tx small{white-space:normal;overflow-wrap:anywhere}

/* carrusel de productos */
.ver-todos{text-align:center;margin:12px 0 16px}
.ver-todos a{font-size:.82rem;font-weight:600;color:var(--yellow)}
.marquee{margin:0 -18px;overflow:hidden;-webkit-mask:linear-gradient(90deg,transparent,#000 12%,#000 88%,transparent);mask:linear-gradient(90deg,transparent,#000 12%,#000 88%,transparent)}
.track{display:flex;gap:12px;width:max-content;animation:slide 40s linear infinite;padding:4px 0}
.marquee:hover .track,.marquee:active .track{animation-play-state:paused}
.prod{display:block;transition:transform .3s var(--ease),border-color .3s;width:112px;flex:none;padding:12px 10px 10px;border-radius:var(--r);background:var(--glass);border:1px solid var(--glass-b);text-align:center}
.prod:hover,.prod:active{transform:translateY(-4px);border-color:rgba(244,196,20,.6)}
.prod img{height:112px;width:auto;margin:0 auto;filter:drop-shadow(0 8px 8px rgba(0,10,40,.4))}
.prod span{display:block;margin-top:6px;font-size:.68rem;font-weight:600;color:var(--muted);line-height:1.2}
@keyframes slide{to{transform:translateX(-50%)}}

/* sedes */
details{border-radius:var(--r);background:var(--glass);border:1px solid var(--glass-b);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);overflow:hidden}
summary{list-style:none;cursor:pointer;display:flex;align-items:center;gap:14px;padding:14px 16px}
summary::-webkit-details-marker{display:none}
summary .chev{transition:transform .35s var(--ease)}
details[open] summary .chev{transform:rotate(90deg)}
.sedes{padding:0 16px 14px}
.sedes h3{font-size:.68rem;letter-spacing:.2em;text-transform:uppercase;color:var(--yellow);margin:12px 0 4px}
.sede{display:flex;justify-content:space-between;gap:10px;align-items:center;padding:10px 0;border-top:1px solid rgba(255,255,255,.1)}
.sede b{display:block;font-size:.9rem;font-weight:600}
.sede small{font-size:.74rem;color:var(--muted);line-height:1.3;display:block}
.sede a{flex:none;display:inline-flex;align-items:center;gap:6px;padding:8px 12px;border-radius:999px;font-size:.74rem;font-weight:700;white-space:nowrap;background:var(--yellow);color:var(--navy);box-shadow:0 6px 14px -6px rgba(244,196,20,.6);transition:transform .25s var(--ease),box-shadow .25s}
.sede a:hover,.sede a:active{transform:scale(1.05)}
.horario{margin-top:12px;font-size:.76rem;color:var(--muted);line-height:1.5;padding:10px 12px;border-radius:12px;background:rgba(0,0,0,.18)}

.ig .ic{background:radial-gradient(circle at 30% 107%,#fdf497 0,#fdf497 5%,#fd5949 45%,#d6249f 60%,#285AEB 90%);color:#fff;border:0}

/* guardar contacto: relleno líquido al tocar */
.save{position:relative;overflow:hidden;display:flex;width:100%;margin:22px 0 14px;padding:16px;border-radius:var(--r);border:1.5px dashed var(--yellow);color:var(--yellow);font:600 .95rem 'Outfit',sans-serif;
  display:flex;align-items:center;justify-content:center;gap:10px;cursor:pointer;transition:color .4s,border-color .4s;isolation:isolate}
.save::before{content:"";position:absolute;left:-10%;width:120%;height:140%;top:100%;z-index:-1;background:var(--yellow);border-radius:45% 55% 0 0/18% 18% 0 0;transition:top .6s var(--ease)}
.save:hover,.save:active,.save.done{color:var(--navy);border-style:solid}
.save:hover::before,.save:active::before,.save.done::before{top:-20%}

.foot{margin-top:30px;text-align:center;padding-top:20px;border-top:1px solid rgba(255,255,255,.1)}
.foot img{width:92px;margin:0 auto 8px;opacity:.9}
.foot p{font-size:.72rem;color:var(--muted);line-height:1.6}
.foot a.nfc{display:inline-flex;align-items:center;gap:6px;margin-top:10px;padding:5px 12px;border-radius:20px;border:1px solid var(--glass-b);background:var(--glass);font-size:.7rem;color:var(--sky)}
.foot a.nfc b{color:var(--yellow);font-weight:600}
.nfc-wave{display:inline-block;width:14px;height:14px;position:relative}
.nfc-wave::before,.nfc-wave::after{content:"";position:absolute;inset:0;border:2px solid var(--yellow);border-radius:50%;animation:ring 2s infinite}
.nfc-wave::after{animation-delay:1s}

/* botón flotante fijo de Instagram */
.ig-fab{position:fixed;z-index:50;right:calc(16px + env(safe-area-inset-right));bottom:calc(18px + env(safe-area-inset-bottom));
  width:58px;height:58px;border-radius:50%;display:grid;place-items:center;color:#fff;
  background:radial-gradient(circle at 30% 107%,#fdf497 0,#fdf497 5%,#fd5949 45%,#d6249f 60%,#285AEB 90%);
  box-shadow:0 10px 28px -4px rgba(214,36,159,.6),0 0 0 2px rgba(255,255,255,.35);
  transition:transform .3s var(--ease);animation:fabIn .8s 1.6s var(--ease) both}
.ig-fab:hover,.ig-fab:active{transform:scale(1.1) rotate(-6deg)}
.ig-fab::before{content:"";position:absolute;inset:0;border-radius:50%;border:2px solid rgba(253,89,73,.8);animation:ring 2.4s infinite}
@keyframes fabIn{from{opacity:0;transform:scale(.4) translateY(30px)}}

/* invitación animada en Sucursales: un carro llega a la ubicación */
details{position:relative}
summary{padding-bottom:40px}
details[open] summary{padding-bottom:14px}
details[open] .road{display:none}
.tx small.tap{color:var(--yellow);font-weight:600}
.road{position:absolute;left:16px;right:16px;bottom:10px;height:24px;pointer-events:none;overflow:hidden}
.road::before{content:"";position:absolute;left:0;right:0;bottom:3px;border-top:2px dashed rgba(255,255,255,.28)}
.car{position:absolute;bottom:4px;left:-46px;width:40px;animation:drive 7s var(--ease) infinite}
.car svg{width:100%;height:auto;overflow:visible}
.car .wheel{transform-box:fill-box;transform-origin:center;animation:spin .5s linear infinite}
@keyframes drive{0%{left:-46px}38%{left:calc(100% - 92px)}86%{left:calc(100% - 92px);opacity:1}100%{left:calc(100% - 92px);opacity:0}}
@keyframes spin{to{transform:rotate(360deg)}}
.pin{position:absolute;right:22px;bottom:4px;width:16px;color:var(--yellow);transform-origin:50% 100%;animation:pinDrop 7s infinite}
@keyframes pinDrop{0%,32%{opacity:0;transform:translateY(-14px) scale(.6)}40%{opacity:1;transform:translateY(0) scale(1.15)}46%,86%{opacity:1;transform:scale(1)}100%{opacity:0}}
.visit{position:absolute;left:0;bottom:6px;font-size:.66rem;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--yellow);animation:visit 7s infinite;opacity:0}
@keyframes visit{0%,40%{opacity:0;transform:translateY(4px)}48%,86%{opacity:1;transform:none}100%{opacity:0}}
summary .chev{width:30px;height:30px;padding:6px;border-radius:50%;background:var(--yellow);color:var(--navy);opacity:1;position:relative;flex:none}
summary .chev::after{content:"";position:absolute;inset:0;border-radius:50%;border:2px solid var(--yellow);animation:ring 2.2s infinite}
details[open] summary .chev::after{display:none}

@media (prefers-reduced-motion:reduce){
  .car{animation:none;left:calc(100% - 92px)}.pin,.visit{animation:none;opacity:1}
  *,*::before,*::after{animation-duration:.001s!important;animation-iteration-count:1!important;transition-duration:.001s!important}
  .marquee{overflow-x:auto}.track{animation:none}
}
</style>
</head>
<body>
<div class="caustics" aria-hidden="true"></div>
<canvas id="bubbles" aria-hidden="true"></canvas>

<main class="card" id="card">

  <header class="hero">
    <a class="logo" href="<?= h($empresa['web']) ?>" target="_blank" rel="noopener">
      <img src="<?= $base ?>logo.png" alt="UltraMaxx" width="170">
    </a>
    <h1 class="nombre">
      <span class="liquid" id="liquid"><?= h($persona['nombre']) ?></span>
      <span class="apellido"><?= h($persona['apellido']) ?></span>
    </h1>
    <p class="cargo"><span><?= h($persona['cargo']) ?></span> · UltraMaxx</p>
  </header>

  <!-- 1. GUARDAR CONTACTO -->
  <a class="save reveal" id="save" href="contacto.vcf" download="<?= h($persona['archivo']) ?>.vcf">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M16 11h6"/></svg>
    Guardar contacto en el teléfono
  </a>

  <!-- 2. WHATSAPP · LLAMAR · CORREO -->
  <section class="actions">
    <a class="btn primary reveal" href="<?= h($wa_link) ?>" target="_blank" rel="noopener" style="--d:.05s">
      <span class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2a9.9 9.9 0 0 0-8.5 14.9L2 22l5.25-1.38A9.9 9.9 0 1 0 12.04 2Zm0 18.1a8.2 8.2 0 0 1-4.18-1.14l-.3-.18-3.12.82.83-3.04-.2-.31a8.2 8.2 0 1 1 6.97 3.85Zm4.5-6.14c-.25-.12-1.46-.72-1.69-.8-.23-.09-.39-.12-.56.12-.16.25-.64.8-.78.97-.14.16-.29.18-.54.06a6.7 6.7 0 0 1-3.3-2.88c-.25-.43.25-.4.72-1.33.08-.16.04-.3-.02-.42-.06-.12-.56-1.35-.76-1.85-.2-.48-.41-.42-.56-.43h-.48c-.16 0-.43.06-.66.31-.23.25-.87.85-.87 2.07s.9 2.4 1.01 2.57c.12.16 1.75 2.67 4.24 3.75 1.58.68 2.2.74 3 .62.49-.07 1.46-.6 1.67-1.18.2-.58.2-1.08.14-1.18-.06-.1-.23-.16-.48-.28Z"/></svg></span>
      <span class="tx"><b>Escríbeme por WhatsApp</b><small><?= h($persona['tel_txt']) ?></small></span>
      <svg class="chev" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
    </a>

    <div class="duo">
      <a class="btn reveal" href="tel:<?= h($tel_e164) ?>" style="--d:.12s">
        <span class="ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/></svg></span>
        <span class="tx"><b>Llamar</b><small><?= h($persona['tel_txt']) ?></small></span>
      </a>
      <a class="btn reveal" href="mailto:<?= h($persona['correo']) ?>" style="--d:.18s">
        <span class="ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m22 7-10 6L2 7"/></svg></span>
        <span class="tx"><b>Correo</b><small><?= h($persona['correo']) ?></small></span>
      </a>
    </div>
  </section>

  <!-- 3. SITIO WEB -->
  <div class="actions" style="margin-top:11px">
    <a class="btn reveal" href="<?= h($empresa['web']) ?>" target="_blank" rel="noopener" style="--d:.24s">
      <span class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10Z"/></svg></span>
      <span class="tx"><b>Sitio web y catálogo</b><small><?= h($empresa['web_txt']) ?></small></span>
      <svg class="chev" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
    </a>
  </div>

  <!-- 4. LO QUE FABRICAMOS -->
  <div class="sec reveal"><h2>Lo que fabricamos</h2><i></i></div>
  <div class="marquee reveal" aria-label="Productos UltraMaxx">
    <div class="track">
      <?php for ($k = 0; $k < 2; $k++): foreach ($productos as $p): ?>
        <a class="prod" href="<?= h($empresa['web']) ?>" target="_blank" rel="noopener" <?= $k ? 'aria-hidden="true" tabindex="-1"' : '' ?>>
          <img src="<?= $base . h($p[0]) ?>" alt="<?= $k ? '' : h($p[1]) ?>" loading="lazy"><span><?= h($p[1]) ?></span>
        </a>
      <?php endforeach; endfor; ?>
    </div>
  </div>
  <p class="ver-todos reveal"><a href="<?= h($empresa['web']) ?>" target="_blank" rel="noopener">Ver todos los productos →</a></p>

  <div class="stats" aria-label="UltraMaxx en cifras">
    <div><strong data-count="2018" data-plain="1">2018</strong><span>Desde</span></div>
    <div><strong data-count="7">7</strong><span>Tiendas</span></div>
    <div><strong data-count="150" data-plus="1">150</strong><span>Insumos</span></div>
  </div>

  <!-- 5. SUCURSALES -->
  <div class="sec reveal"><h2>Hay una UltraMaxx cerca de ti</h2><i></i></div>
  <details class="reveal">
    <summary>
      <span class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0Z"/><circle cx="12" cy="10" r="3"/></svg></span>
      <span class="tx"><b>Visítanos</b><small class="tap">Llega rápido con el mapa</small></span>
      <svg class="chev" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
    <span class="road" aria-hidden="true">
      <span class="car"><svg viewBox="0 0 60 30"><path d="M4 20v-5l6-1 6-8h20l8 8h10a4 4 0 0 1 4 4v2H4Z" fill="#f4c414"/><path d="M18 8h8v6h-12l4-6Zm11 0h6l6 6H29V8Z" fill="#00205b" opacity=".75"/><circle class="wheel" cx="17" cy="22" r="5" fill="#00205b" stroke="#fff" stroke-width="1.5"/><circle class="wheel" cx="47" cy="22" r="5" fill="#00205b" stroke="#fff" stroke-width="1.5"/></svg></span>
      <span class="visit">¡Te esperamos!</span>
      <svg class="pin" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>
    </span>
    </summary>
    <div class="sedes">
      <?php foreach ($sedes as $grupo): ?>
        <h3><?= h($grupo[0]) ?></h3>
        <?php foreach ($grupo[1] as $s): ?>
          <div class="sede">
            <div><b><?= h($s[0]) ?></b><small><?= h($s[1]) ?></small></div>
            <a href="https://www.google.com/maps/search/?api=1&query=<?= rawurlencode('UltraMaxx ' . $s[0] . ', ' . $s[1]) ?>" target="_blank" rel="noopener" aria-label="Cómo llegar a <?= h($s[0]) ?> en Google Maps">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0Z"/><circle cx="12" cy="10" r="3"/></svg>
              Cómo llegar
            </a>
          </div>
        <?php endforeach; ?>
      <?php endforeach; ?>
      <p class="horario"><svg style="display:inline;vertical-align:-2px" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg> <b>Tiendas:</b> lunes a viernes, 8:00 a. m. a 5:00 p. m., y sábados hasta la 1:00 p. m.<br><b>Planta:</b> lunes a viernes, 8:00 a. m. a 4:00 p. m.</p>
    </div>
  </details>

  <footer class="foot">
    <img src="<?= $base ?>logo.png" alt="UltraMaxx" width="92">
    <p>De la química a tu hogar y empresa.<br>&copy; <?= date('Y') ?> UltraMaxx. Todos los derechos reservados.</p>
    <a class="nfc" href="https://nfcvzla.venecode.com/" target="_blank" rel="noopener"><span class="nfc-wave"></span>Diseñado por <b>venecode.com</b></a>
  </footer>
</main>

<a class="ig-fab" href="<?= h($empresa['ig']) ?>" target="_blank" rel="noopener" aria-label="Abrir Instagram de UltraMaxx">
  <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/></svg>
</a>

<script>
(() => {
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* 1. Burbujas que suben (identidad de la marca) */
  const cv = document.getElementById('bubbles'), cx = cv.getContext('2d');
  let W, H, bubbles = [], dpr = Math.min(devicePixelRatio || 1, 2), running = !reduce;
  function size(){ W = cv.width = innerWidth*dpr; H = cv.height = innerHeight*dpr; }
  function mk(initial){
    const r = (Math.random()*7+2)*dpr;
    return {x:Math.random()*W, y: initial ? Math.random()*H : H+r*2, r, v:(Math.random()*.5+.25)*dpr, ph:Math.random()*6.28, sw:Math.random()*.6+.2};
  }
  size(); addEventListener('resize', size);
  const N = innerWidth < 600 ? 26 : 44;
  for (let i=0;i<N;i++) bubbles.push(mk(true));
  function frame(t){
    if (!running) return;
    cx.clearRect(0,0,W,H);
    for (const b of bubbles){
      b.y -= b.v; b.x += Math.sin(t/1400 + b.ph)*b.sw*dpr;
      if (b.y < -b.r*2) Object.assign(b, mk(false));
      cx.beginPath(); cx.arc(b.x,b.y,b.r,0,6.283);
      cx.fillStyle='rgba(156,212,228,.07)'; cx.fill();
      cx.lineWidth=dpr; cx.strokeStyle='rgba(190,230,245,.45)'; cx.stroke();
      cx.beginPath(); cx.arc(b.x-b.r*.35,b.y-b.r*.35,b.r*.22,0,6.283);
      cx.fillStyle='rgba(255,255,255,.7)'; cx.fill();
    }
    requestAnimationFrame(frame);
  }
  if (!reduce) requestAnimationFrame(frame);
  document.addEventListener('visibilitychange', () => {
    running = !document.hidden && !reduce; if (running) requestAnimationFrame(frame);
  });

  /* 2. El nombre se llena de "líquido" y queda dorado */
  const liq = document.getElementById('liquid');
  if (reduce) liq.classList.add('is-full');
  else setTimeout(() => liq.classList.add('is-full'), 3300);

  /* 4. Contadores */
  const counters = document.querySelectorAll('[data-count]');
  function count(el){
    const to = +el.dataset.count, plain = el.dataset.plain, plus = el.dataset.plus;
    if (reduce){ el.textContent = to + (plus?'+':''); return; }
    const t0 = performance.now(), d = 1400, from = plain ? to-40 : 0;
    (function s(t){
      const p = Math.min((t-t0)/d,1), e = 1-Math.pow(1-p,3);
      el.textContent = Math.round(from+(to-from)*e) + (p===1 && plus ? '+' : '');
      if (p<1) requestAnimationFrame(s);
    })(t0);
  }
  setTimeout(() => counters.forEach(count), 1200);

  /* 5. Revelado al hacer scroll */
  const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target);} }), {threshold:.12});
  document.querySelectorAll('.reveal').forEach(el => io.observe(el));

  /* 6. Brillo que sigue al dedo en los botones */
  document.querySelectorAll('.btn').forEach(b => {
    const mv = e => { const r = b.getBoundingClientRect(); b.style.setProperty('--mx',(e.clientX-r.left)+'px'); b.style.setProperty('--my',(e.clientY-r.top)+'px'); };
    b.addEventListener('pointermove', mv); b.addEventListener('pointerdown', mv);
  });

  /* 7. Guardar contacto: confirmación visual */
  const save = document.getElementById('save');
  save.addEventListener('click', () => {
    save.classList.add('done');
    if (navigator.vibrate) navigator.vibrate(30);
    setTimeout(() => save.classList.remove('done'), 2500);
  });
})();
</script>
</body>
</html>
