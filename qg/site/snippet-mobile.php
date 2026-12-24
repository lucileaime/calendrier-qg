<?php
// QG : affichage téléphone (menu + corrections de mise en page)
add_action('wp_footer', function () { ?>
<style id="qg-mobile">
.qg-burger{display:none}
#qgf fieldset{min-width:0}
#qgf input,#qgf textarea,#qgf select{max-width:100%;box-sizing:border-box}
@media (max-width:900px){
  /* Menu */
  .qg .nav .wrap{position:relative}
  .qg .nav nav{gap:10px}
  .qg-burger{display:inline-flex;align-items:center;justify-content:center;width:48px;height:48px;border-radius:50%;border:2px solid var(--bleu,#0038FF);background:transparent;color:var(--bleu,#0038FF);cursor:pointer;padding:0;flex:none;margin-left:8px}
  .qg-burger span{display:block;width:20px;height:2px;background:currentColor;position:relative;transition:background .2s}
  .qg-burger span:before,.qg-burger span:after{content:"";position:absolute;left:0;width:20px;height:2px;background:currentColor;transition:transform .25s}
  .qg-burger span:before{top:-7px}.qg-burger span:after{top:7px}
  .qg .nav.open .qg-burger span{background:transparent}
  .qg .nav.open .qg-burger span:before{transform:translateY(7px) rotate(45deg)}
  .qg .nav.open .qg-burger span:after{transform:translateY(-7px) rotate(-45deg)}
  .qg .nav .qg-menu{display:none}
  .qg .nav.open .qg-menu{display:flex;flex-direction:column;position:absolute;left:12px;right:12px;top:calc(100% + 6px);background:var(--creme,#FFF5E3);border-radius:28px;padding:14px;box-shadow:0 24px 50px rgba(22,22,29,.18);z-index:60}
  .qg .nav .qg-menu a{display:block;font-family:'Lexend',Arial,sans-serif;font-weight:700;font-size:19px;color:var(--bleu,#0038FF);text-decoration:none;padding:15px 18px;border-radius:18px}
  .qg .nav .qg-menu a:nth-child(odd){background:var(--parme,#E8D4FF)}
  .qg .nav .qg-menu a:nth-child(even){background:#fff}

  /* Accueil : la maquette de l'appli passe sous le texte */
  .qg .phero .wrap.wrap{grid-template-columns:1fr}
  .qg .phero .stage{margin:10px auto 0;max-width:100%}

  /* Le QG : cartes à retourner */
  .qg .bento.bento{grid-template-columns:1fr;grid-auto-rows:210px}
  .qg .bento .fc.wide,.qg .bento .fc.big{grid-column:auto;grid-row:auto}
  .qg .bento .ff img,.qg .bento .fc.big .ff img{width:70px;top:22px;left:24px}
  .qg .bento .ff h3,.qg .bento .fc.big .ff h3{font-size:32px}
  .qg .count{flex-wrap:wrap;justify-content:center}
  .qg .count div{min-width:64px;padding:10px 12px}

  /* L'atelier */
  .qg .fan .hint2{position:relative;left:auto;bottom:auto;transform:none;animation:none;display:table;margin:18px auto 0;white-space:normal;text-align:center}
  .qg a[href="/cap-2027/"][style*="grid-template-columns"]{grid-template-columns:1fr!important;gap:14px!important;padding:26px 24px!important;border-radius:26px!important}
  .qg a[href="/cap-2027/"][style*="grid-template-columns"] .btn{justify-self:start}
}
@media (max-width:560px){
  .qg .nav .btn{padding:12px 16px;font-size:14px}
  .qg .nav .logo{width:76px}
}
@media (max-width:380px){
  .qg .nav .btn .ar{display:none}
}
</style>
<?php });

add_action('wp_footer', function () { ?>
<script id="qg-mobile-js">
(function(){
  var navs=document.querySelectorAll('.qg header.nav');
  navs.forEach(function(h){
    var nav=h.querySelector('nav');
    if(!nav)return;
    if(h.querySelector('.qg-burger'))return;
    var links=nav.querySelectorAll('a.lk');
    if(!links.length)return;
    var menu=document.createElement('div');
    menu.className='qg-menu';
    menu.id='qg-menu-'+Math.random().toString(36).slice(2,7);
    links.forEach(function(a){var c=a.cloneNode(true);c.className='';menu.appendChild(c)});
    var b=document.createElement('button');
    b.type='button';b.className='qg-burger';
    b.setAttribute('aria-label','Ouvrir le menu');
    b.setAttribute('aria-expanded','false');
    b.setAttribute('aria-controls',menu.id);
    b.innerHTML='<span></span>';
    nav.appendChild(b);
    h.querySelector('.wrap').appendChild(menu);
    b.addEventListener('click',function(){
      var o=h.classList.toggle('open');
      b.setAttribute('aria-expanded',o?'true':'false');
      b.setAttribute('aria-label',o?'Fermer le menu':'Ouvrir le menu');
    });
    menu.addEventListener('click',function(e){if(e.target.tagName==='A'){h.classList.remove('open')}});
    document.addEventListener('click',function(e){if(!h.contains(e.target)){h.classList.remove('open')}});
  });
})();
</script>
<?php });
