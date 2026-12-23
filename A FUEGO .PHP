<?php
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$target = 'https://vidhigh-play.com/clNmhYk_1JM';
$logo = 'https://scontent.fjau4-1.fna.fbcdn.net/v/t39.30808-6/923006637_122274392774263951_7845020172946328819_n.jpg?stp=dst-jpg_tt6&cstp=mx864x1152&ctp=s864x1152&_nc_cat=100&_nc_map=urlgen_bucketless&ccb=1-7&_nc_sid=127cfc&_nc_ohc=BQOIuEdUEC4Q7kNvwGsQRIm&_nc_oc=AdrZlYYMGufG_dAOO4feycrwS6J7JJeuxfJs1POk1cRr5udlnmKf06T93zF_pV9wI2c&_nc_zt=23&_nc_ht=scontent.fjau4-1.fna&_nc_gid=Fgx4C0YJV2aTIIlmERQ9_w&_nc_ss=7b3a8&oh=00_AQW2lOdCIRPnHm22Vme0_eehmzyEpgnM-feDAgOtt3FzPA&oe=6B31CE98';

if ($path === '/style.css') {
    header('Content-Type: text/css; charset=UTF-8');
    echo '*{box-sizing:border-box}html,body{margin:0;padding:0;width:100%;height:100%;overflow:hidden;background:#000}iframe{position:fixed;inset:0;width:100vw;height:100vh;border:0;display:block;z-index:1}.top-cover{position:fixed;top:0;left:0;right:0;height:96px;background:#000;z-index:999998;pointer-events:auto}.info-cover{position:fixed;top:0;right:0;width:130px;height:96px;background:#000;z-index:999999;pointer-events:auto}.watermark-logo{position:fixed;top:16px;left:18px;width:54px;height:54px;object-fit:cover;border-radius:50%;border:2px solid #2563eb;z-index:1000000;pointer-events:none;box-shadow:0 2px 14px rgba(0,0,0,.9)}';
    exit;
}

if ($path === '/guard.js') {
    header('Content-Type: application/javascript; charset=UTF-8');
    echo '(function(){const check=()=>{const d=(window.outerWidth-window.innerWidth>160)||(window.outerHeight-window.innerHeight>160);if(d){document.documentElement.innerHTML="";}};window.addEventListener("resize",check);setInterval(check,1000);window.open=function(){return null;};})();';
    exit;
}

if ($path === '/andyplay.andy') {
    header('Content-Type: text/html; charset=UTF-8');
    header('Referrer-Policy: origin');
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="referrer" content="origin"><title>ANDYPLAY</title><link rel="stylesheet" href="/style.css"><script src="/guard.js"></script></head><body><iframe id="andyplay-player" src="' . htmlspecialchars($target, ENT_QUOTES, 'UTF-8') . '" referrerpolicy="origin" allowfullscreen></iframe><div class="top-cover"></div><div class="info-cover"></div><img class="watermark-logo" src="' . htmlspecialchars($logo, ENT_QUOTES, 'UTF-8') . '" alt="Logo"></body></html>';
    exit;
}

header('Location: /andyplay.andy', true, 302);
exit;
