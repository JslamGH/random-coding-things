<?php
// ---- EDIT THESE ----
$name = "Calista";           // her name, shown in the title
$subtitle = "I put a few things in a box for you";
// 'photo' = path to an image (e.g. "photos/trip.jpg"). Leave it "" to show the emoji instead.
$notes = [
  ["emoji" => "📸", "photo" => "", "title" => "The day we met",          "msg" => "I didn’t know it yet, but my whole year was about to get better."],
  ["emoji" => "🍜", "photo" => "", "title" => "Our favorite food spot",  "msg" => "Anywhere is the best restaurant if you’re sitting across from me."],
  ["emoji" => "🌅", "photo" => "", "title" => "That one trip",           "msg" => "I’d take a hundred more adventures with you."],
  ["emoji" => "😂", "photo" => "", "title" => "Your laugh",              "msg" => "Still my favorite sound. Never stop."],
  ["emoji" => "🎁", "photo" => "", "title" => "Things I love about you", "msg" => "Your kindness, your smile, and how you make everything feel easier."],
  ["emoji" => "💌", "photo" => "", "title" => "Happy birthday!",         "msg" => "Thank you for being you. I love you, today and always."],
];
function e($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <title>Happy Birthday Calista!</title>
        <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;700&family=Fraunces:ital,wght@1,600&display=swap" rel="stylesheet">
        <style>
            :root{--bg:#fbeee9;--ink:#3b2a33;--kraft:#c99a6b;--kraft2:#b3834f;--ribbon:#d6455d;--paper:#fffdf8;--tape:#f3c9d1;--shadow:rgba(59,42,51,.22);
            box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
            @media (prefers-color-scheme:dark){:root:not([data-theme="light"]){--bg:#2a1d27;--ink:#f6e6ea;--kraft:#b98757;--kraft2:#9c6d40;--ribbon:#e0566d;--paper:#fff6ea;--tape:#e9b3be;--shadow:rgba(0,0,0,.5)}}
            :root[data-theme="dark"]{--bg:#2a1d27;--ink:#f6e6ea;--kraft:#b98757;--kraft2:#9c6d40;--ribbon:#e0566d;--paper:#fff6ea;--tape:#e9b3be;--shadow:rgba(0,0,0,.5)}
            *{box-sizing:border-box}
            html{scroll-padding-top:env(safe-area-inset-top,0px)}
            body{margin:0;min-height:100vh;min-height:100dvh;background:var(--bg);color:var(--ink);font-family:'Caveat',cursive;text-align:center;padding:28px 16px 60px;overflow-x:hidden}
            h1{font-family:'Fraunces',Georgia,serif;font-style:italic;font-weight:600;font-size:clamp(30px,7vw,52px);margin:8px 0 4px}
            .sub{font-size:24px;margin:0 0 26px;opacity:.85}
            .boxwrap{position:relative;width:240px;height:190px;margin:0 auto;cursor:pointer;-webkit-tap-highlight-color:transparent;background:none;border:0;display:block;color:inherit;font:inherit}
            .boxwrap:focus-visible{outline:3px solid var(--ribbon);outline-offset:10px;border-radius:12px}
            .base{position:absolute;left:0;right:0;bottom:0;height:130px;background:linear-gradient(var(--kraft),var(--kraft2));border-radius:6px 6px 12px 12px;box-shadow:0 14px 24px var(--shadow)}
            .base::after{content:"";position:absolute;left:50%;top:0;bottom:0;width:34px;margin-left:-17px;background:var(--ribbon)}
            .lid{position:absolute;left:-10px;right:-10px;top:22px;height:56px;background:linear-gradient(var(--kraft),var(--kraft2));border-radius:8px;box-shadow:0 6px 12px var(--shadow);transform-origin:left bottom;transition:transform .7s cubic-bezier(.3,1.4,.5,1)}
            .lid::after{content:"";position:absolute;left:50%;top:0;bottom:0;width:34px;margin-left:-17px;background:var(--ribbon)}
            .lid::before{content:"♥";position:absolute;left:50%;top:-22px;margin-left:-18px;font-size:40px;line-height:1;color:var(--ribbon);z-index:2}
            .open .lid{transform:translate(-46px,-34px) rotate(-38deg)}
            .hint{margin-top:18px;font-size:26px;font-weight:700}
            .board{display:flex;flex-wrap:wrap;justify-content:center;gap:26px 22px;max-width:980px;margin:0 auto;max-height:0;overflow:hidden;transition:max-height .8s ease}
            .open+.hint+.board,.board.show{max-height:4000px;padding:36px 8px 8px;overflow:visible}
            .note{width:210px;background:var(--paper);color:#3b2a33;padding:12px 12px 16px;box-shadow:0 8px 18px var(--shadow);position:relative;opacity:0;transform:translateY(-200px) scale(.2) rotate(0deg);transition:transform .7s cubic-bezier(.3,1.3,.5,1),opacity .4s;transition-delay:calc(var(--i)*90ms);cursor:pointer;text-align:left}
            .show .note{opacity:1;transform:rotate(var(--r))}
            .show .note:focus-visible{transform:rotate(0deg) scale(1.06);z-index:3;transition-delay:0s;outline:none}
            @media (hover:hover){.show .note:hover{transform:rotate(0deg) scale(1.06);z-index:3;transition-delay:0s}}
            .note::before{content:"";position:absolute;top:-12px;left:50%;width:70px;height:24px;margin-left:-35px;background:var(--tape);opacity:.85;transform:rotate(-3deg)}
            .pic{height:150px;background:#f2dfd6;display:grid;place-items:center;font-size:56px;overflow:hidden;position:relative}
            .pic img{width:100%;height:100%;object-fit:cover;display:block}
            .txt{font-size:25px;line-height:1.1;margin:10px 2px 0;font-weight:500}
            .txt b{font-weight:700;display:block;font-size:28px}
            .close{margin-top:34px;font:700 24px 'Caveat',cursive;color:var(--ink);background:none;border:2px dashed var(--ink);border-radius:30px;padding:6px 22px;cursor:pointer;display:none}
            .show~.close{display:inline-block}
            .big{position:fixed;inset:0;background:rgba(30,15,25,.7);display:none;place-items:center;z-index:9;padding:24px 16px;overflow:auto;-webkit-overflow-scrolling:touch}
            .big small{display:block;text-align:center;color:#fff;font-size:22px;margin-top:22px;opacity:.9}
            .big .wrap{margin:auto}
            .big.on{display:grid}
            .big .note{opacity:1;transform:rotate(-2deg);cursor:default;transition:none;width:min(340px,86vw)}
            .big .pic{height:min(250px,60vw);font-size:80px}
            .big .txt{font-size:28px}
            .big .txt b{font-size:32px}
            @media (min-width:900px){body{padding-top:48px}.board{gap:34px 30px}.note{width:230px}.pic{height:170px}.txt{font-size:27px}.txt b{font-size:30px}}
            @media (max-width:560px){
            body{padding:20px 12px 48px}
            .sub{font-size:22px;margin-bottom:20px}
            .board{gap:26px 12px}
            .open+.hint+.board,.board.show{padding:30px 0 4px}
            .note{width:calc(50% - 6px);padding:8px 8px 12px}
            .pic{height:34vw;font-size:44px}
            .txt{font-size:20px;margin:8px 0 0}
            .txt b{font-size:22px}
            .close{font-size:22px}
            }
            @media (max-width:340px){.note{width:100%}.pic{height:55vw}}
            @media (prefers-reduced-motion:reduce){*{transition-duration:.01ms!important;transition-delay:0s!important}}
        </style>
    </head>
    <body>
        <h1>Happy Birthday, <?= e($name) ?></h1>
        <p class="sub"><?= e($subtitle) ?></p>

        <button class="boxwrap" id="box" aria-expanded="false" aria-label="Open the box">
        <span class="base"></span><span class="lid"></span>
        </button>
        <div class="hint" id="hint">tap the box to open it</div>

        <div class="board" id="board">
        <?php foreach ($notes as $n):
        $pic = $n["photo"] ? '<img alt="" src="' . e($n["photo"]) . '">' : e($n["emoji"]);
        ?>
        <div class="note" tabindex="0">
            <div class="pic"><?= $pic ?></div>
            <div class="txt"><b><?= e($n["title"]) ?></b><?= e($n["msg"]) ?></div>
        </div>
        <?php endforeach; ?>
        </div>
        <button class="close" id="close">put them back in the box</button>

        <div class="big" id="big" role="dialog" aria-label="Note"></div>

        <script>
        var board=document.getElementById('board'),box=document.getElementById('box'),hint=document.getElementById('hint'),big=document.getElementById('big');
        document.querySelectorAll('.note').forEach(function(d,i){
        d.style.setProperty('--i',i);d.style.setProperty('--r',((i%2?1:-1)*(1+Math.random()*3.5)).toFixed(1)+'deg');
        function openBig(){big.innerHTML='<div class="wrap"><div class="note">'+d.innerHTML+'</div><small>tap anywhere to close</small></div>';big.classList.add('on')}
        d.addEventListener('click',openBig);
        d.addEventListener('keydown',function(e){if(e.key==='Enter')openBig()});
        });
        big.addEventListener('click',function(){big.classList.remove('on')});
        document.addEventListener('keydown',function(e){if(e.key==='Escape')big.classList.remove('on')});
        function toggle(open){
        box.classList.toggle('open',open);board.classList.toggle('show',open);
        box.setAttribute('aria-expanded',open);
        hint.textContent=open?'tap a note to read it bigger':'tap the box to open it';
        if(open)setTimeout(function(){board.scrollIntoView({behavior:'smooth',block:'start'})},350)}
        box.addEventListener('click',function(){toggle(!box.classList.contains('open'))});
        document.getElementById('close').addEventListener('click',function(){toggle(false);window.scrollTo({top:0,behavior:'smooth'})});
        </script>
    </body>
</html>