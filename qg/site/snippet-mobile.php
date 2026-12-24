<?php
// QG : affichage téléphone (menu + corrections de mise en page)
add_action('wp_footer', function () { ?>
<style id="qg-mobile">
.qg-burger{display:none}
.qg .nav .qg-menu{display:none}
@media (max-width:1100px){
  .qg .nav nav a.lk{display:none}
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
  .qg .nav .btn{white-space:nowrap}
}
@media (min-width:701px) and (max-width:1100px){.qg .nav.open .qg-menu{left:auto;width:360px}}
.qg .btn.qg-tex{background-size:cover;background-position:center}
.qg .btn.qg-tex.b-bleu{background:var(--bleu) url(https://lucileaime.github.io/calendrier-qg/qg/grain-bleu.jpg) center/cover}
.qg .btn.qg-tex.b-rose{background:var(--rose) url(https://lucileaime.github.io/calendrier-qg/qg/grain-rose.jpg) center/cover}
.qg .btn.qg-tex.b-jaune{background:var(--jaune) url(https://lucileaime.github.io/calendrier-qg/qg/grain-creme.jpg) center/cover;background-blend-mode:multiply}
.qg .btn.qg-tex.b-bleu:hover{background:var(--rose) url(https://lucileaime.github.io/calendrier-qg/qg/grain-rose.jpg) center/cover}
.qg .btn.qg-tex.b-rose:hover{background:var(--bleu) url(https://lucileaime.github.io/calendrier-qg/qg/grain-bleu.jpg) center/cover}
.qg .btn.qg-tex.b-jaune:hover{background:var(--creme) url(https://lucileaime.github.io/calendrier-qg/qg/grain-creme.jpg) center/cover;background-blend-mode:normal}
html,body{overflow-x:clip}
.qg .fan .hint2{left:0;right:0;margin-left:auto;margin-right:auto;width:max-content;max-width:calc(100% - 32px)}
#qgf fieldset{min-width:0}
#qgf input[type=file]{width:100%}
#qgf input,#qgf textarea,#qgf select{max-width:100%;box-sizing:border-box}
@media (max-width:900px){
  /* Général : les colonnes ne débordent plus */
  .qg .wrap>*{min-width:0}
  .qg .phero .stage{text-align:left}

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

  .qg .plans.plans{grid-template-columns:minmax(0,1fr)}
  .qg .plan{min-width:0}
  .qg .final .d1,.qg .final .d2{display:none}
  /* L'atelier */
  .qg .fan .hint2.hint2{position:absolute;left:16px;right:16px;bottom:0;margin:0 auto;width:auto;max-width:330px;display:block;transform:none;animation:none;white-space:normal;text-align:center}
  .qg a[href="/cap-2027/"][style*="grid-template-columns"]{grid-template-columns:1fr!important;gap:14px!important;padding:26px 24px!important;border-radius:26px!important}
  .qg a[href="/cap-2027/"][style*="grid-template-columns"] .btn{justify-self:start}
}
@media (max-width:700px){
  .qg .avis .wrap>.grid,.qg .guides.guides{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;gap:14px;margin-left:-28px;margin-right:-28px;padding:6px 28px 18px;scroll-padding:0 28px;scrollbar-width:none;align-items:stretch}
  .qg .avis .wrap>.grid::-webkit-scrollbar,.qg .guides::-webkit-scrollbar{display:none}
  .qg .avis .wrap>.grid>*{flex:0 0 84%;scroll-snap-align:start}
  .qg .guides>.guide{flex:0 0 82%;scroll-snap-align:start}
  .qg .guide .btn{white-space:nowrap;padding:13px 16px;font-size:15px}
}
@media (max-width:600px){
  .qg .an .search{flex-wrap:wrap;border-radius:28px;padding:18px 20px;gap:8px 12px;height:auto}
  .qg .an .search .f{flex:1 1 100%;min-width:0;white-space:normal}
  .qg .an .search .sep{display:none}
  .qg .an .search .btn{flex:1 1 100%;justify-content:center;margin-top:6px}
  .qg .an .cards .mc{width:270px;max-width:88%}
  .qg .an .cards .mc:nth-child(2){left:auto!important;right:0}
  .qg .magcards.magcards{height:auto;display:grid;gap:14px}
  .qg .magcards .mgc{position:relative!important;left:auto!important;right:auto!important;top:auto!important;bottom:auto!important;width:auto!important;transform:none!important;animation:none!important}
  .qg .tickets.tickets{height:auto!important;display:grid;gap:14px;width:auto!important;margin:10px 0 0!important;max-width:100%}
  .qg .tickets .tk{position:relative!important;left:auto!important;right:auto!important;top:auto!important;bottom:auto!important;width:auto!important;transform:none!important;animation:none!important;flex-direction:column;align-items:stretch}
  .qg .tickets .tk-l,.qg .tickets .tk-r{width:auto!important;flex:none!important;border:0!important}
  .qg .tickets .tk-r{padding-top:0!important}
  .qg .tickets .tk:before,.qg .tickets .tk:after{display:none}
  .qg .qgt .s1{width:70px!important;top:14px!important;right:14px!important}
}
@media (max-width:560px){
  .qg .year .steps{grid-template-columns:1fr}
  .qg .nav .btn{padding:12px 16px;font-size:14px}
  .qg .nav .logo{width:76px}
}
@media (max-width:480px){
  .qg .plan .amount{font-size:46px;white-space:nowrap}
}
@media (max-width:380px){
  .qg .nav .btn .ar{display:none}
}
@media (max-width:900px){
  .qg input:not([type=checkbox]):not([type=radio]),.qg textarea,.qg select,#qgf input,#qgf textarea{font-size:16px!important}
}
@media (max-width:700px){
  .qg .dhero .d1,.qg .dhero .d2{width:54px!important}
  .qg .dhero .d1{left:8px!important;top:auto!important;bottom:20px!important;right:auto!important}
  .qg .dhero .d2{right:10px!important;left:auto!important;top:-18px!important;bottom:auto!important;width:46px!important}
  .qg .dhero .dsearch{width:auto!important;margin-left:20px!important;margin-right:20px!important;max-width:calc(100% - 40px)}
  .qg .dhero .dsearch button{justify-content:center;text-align:center}
  .qg .mhero .d1{width:56px!important;top:4px!important;right:12px!important;left:auto!important}
}
@media (max-width:600px){
  .qg .fform.fform{grid-template-columns:1fr!important}
  .qg .fform>*{grid-column:1/-1!important}
  .qg .fform input[type=checkbox]{width:18px;height:18px;flex:none;margin-top:2px}
}
</style>
<?php });

add_action('wp_footer', function () { ?>
<script id="qg-mobile-js">
(function(){
  document.querySelectorAll('.qg .btn').forEach(function(b){
    var t=(b.textContent||'').toLowerCase();
    if(t.indexOf('rejoin')>-1){b.classList.add('qg-tex')}
    else if(t.indexOf('je prends ma place')>-1){b.classList.add('qg-tex')}
  });
})();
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
