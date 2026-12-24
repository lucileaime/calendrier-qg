(function(){
var C=window.QG_APP||{},$=function(i){return document.getElementById(i)};
var box=$('qgat'),LIST=null,A=null,R=null,SLUG=null,CUR=null,DEF={},saveT=null;
var CHECK='<svg viewBox="0 0 24 24" fill="none" stroke="#FFF5E3" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>';
var MOIS=['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'];
var ROUE=[['ca','Chiffre d’affaires'],['clients','Clients'],['temps','Temps de travail'],['energie','Énergie'],['perso','Vie perso et famille'],['fierte','Fierté de mon travail']];
var SEM=[['prod','Production','de production'],['vente','Vente','de vente'],['com','Com','de com'],['admin','Admin','d’admin'],['off','Off','off']];
var MC=['Janv.','Févr.','Mars','Avr.','Mai','Juin','Juil.','Août','Sept.','Oct.','Nov.','Déc.'];
var JOURS=['Lundi','Mardi','Mercredi','Jeudi','Vendredi'];
function esc(t){var d=document.createElement('div');d.textContent=t==null?'':String(t);return d.innerHTML.split('"').join('&quot;')}
function nb(v){if(v==null)return 0;var s=String(v).split(' ').join('').split(' ').join('').split(' ').join('').split(',').join('.');var n=parseFloat(s);return isNaN(n)?0:n}
function dateFr(s){var p=String(s).split('-');if(p.length<3)return s;return (+p[2])+' '+MOIS[(+p[1])-1].toLowerCase()+' '+p[0]}
function fmt(n){return Math.round(n).toLocaleString('fr-FR')}
function toast(m){var t=$('qga-toast');if(!t)return;t.textContent=m;t.classList.add('on');clearTimeout(toast.k);toast.k=setTimeout(function(){t.classList.remove('on')},1900)}
function api(path,opt){opt=opt||{};opt.credentials='same-origin';opt.headers=opt.headers||{};opt.headers['X-WP-Nonce']=C.nonce;return fetch('/wp-json/qg/v1/'+path,opt).then(function(r){return r.ok?r.json():null})}

/* ---------- Données ---------- */
function val(id){var v=R.v[id];if(v==null)return DEF[id];if(v==='')return DEF[id];return v}
function save(){try{localStorage.setItem('qgat-'+SLUG,JSON.stringify(R))}catch(e){}
  clearTimeout(saveT);saveT=setTimeout(function(){api('atelier/'+SLUG,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({reponses:R})})},600)}
function calcule(){var v={},r=R.v;
  var ca=nb(val('ca2026')),cl=nb(val('clients2026'));v.ca2026=ca?fmt(ca):'';v.clients2026=cl?fmt(cl):'';
  var panier=cl>0?ca/cl:0;v._panier=panier;v.panier=panier?fmt(panier):'';
  var taux=nb(val('taux'));if(taux>=90)taux=90;var t=1-taux/100;
  var mt=nb(val('mois_travail'));if(mt<1)mt=11;if(mt>12)mt=12;v.mois_travail=fmt(mt);v._mt=mt;
  var nm=nb(val('net_min')),nc=nb(val('net_conf')),fr=nb(val('frais')),pj=nb(val('projets'));
  var p1=(nm*12+fr*12)/t,p2=(nc*12+fr*12+pj)/t;
  var amb=nb(String(val('ambition')||'+30').split('+').join('').split('%').join(''));
  var p3=p2*(1+amb/100);v._p=[p1,p2,p3];v.p1=fmt(p1);v.p2=fmt(p2);v.p3=fmt(p3);
  var pc=String(val('palier_choisi')||'Palier 2');var ip=pc.indexOf('Palier 1')===0?0:(pc.indexOf('Palier 3')===0?2:1);
  var obj=v._p[ip];v._obj=obj;v.objectif=obj?fmt(obj):'';v.palier_choisi=pc;v._om=obj/mt;v.objectif_mois=obj?fmt(obj/mt):'';
  if(ca>0){if(obj>0){var ev=Math.round((obj/ca-1)*100);v.evolution=(ev>=0?'+':'')+ev+' %'}else{v.evolution=''}}else{v.evolution='ta première année complète'}
  var mix=R.mix||[],tot=0,ventes=0,offres=[];
  mix.forEach(function(o){var px=nb(o.prix);if(o.type==='m'){tot+=px*nb(o.cl)*nb(o.mo);ventes+=nb(o.cl)}else{tot+=px*nb(o.q);ventes+=nb(o.q)}if(o.nom)offres.push(o.nom+(px?' ('+fmt(px)+' €'+(o.type==='m'?' par mois':'')+')':''))});
  v._tot=tot;v.total_mix=fmt(tot);v._ecart=Math.max(0,obj-tot);v.ecart=fmt(v._ecart);v.offres=offres.join(', ');v.offre1=mix.length?(mix[0].nom||''):'';
  var cm=ventes>0?ventes/mt:(panier>0?v._om/panier:0);v._cm=cm;v.clients_mois=cm?(cm<10?(Math.round(cm*10)/10).toLocaleString('fr-FR'):fmt(cm)):'';
  var ts=nb(val('tx_sign'))/10,tr=nb(val('tx_rdv'))/10;if(ts<=0)ts=0.4;if(tr<=0)tr=0.3;if(ts>1)ts=1;if(tr>1)tr=1;
  var dm=Math.ceil(cm/ts),cvm=Math.ceil(dm/tr),cs=Math.ceil(cvm/4.3);v._dm=dm;v._cvm=cvm;v._cs=cs;
  v.devis_mois=cm?fmt(dm):'';v.conv_semaine=cm?fmt(cs):'';v.tx_rdv=fmt(tr*10);v.tx_sign=fmt(ts*10);v.cycle=val('cycle')||'';
  ['canaux2026','canaux2027','actions'].forEach(function(k){var x=r[k];v[k]=Array.isArray(x)?x.join(', '):''});
  v.canal_temps=r.canal_temps||'';v.energie=r.energie||'';v.creneau=r.creneau||'';v.levier=r.levier||'';
  var ob=r.objections;v.objection1=Array.isArray(ob)?((ob[0]||{}).q||''):'';
  var rg=r.regles;v.regles=Array.isArray(rg)?rg.filter(Boolean).join(' ; '):'';
  ['fiertes','lecons','recharge','vide','non','t1_marche','t1_coince'].forEach(function(k){var x=r[k];v[k]=Array.isArray(x)?x.filter(Boolean).join(' ; '):''});
  v.sentir=r.sentir||'';v.heures=fmt(nb(val('heures')));v.vacances=r.vacances==null?'':fmt(nb(r.vacances));v.decision_prix=r.decision_prix||'';
  var mx=null,mn=null;ROUE.forEach(function(d){var s=R.roue[d[0]];if(s==null)return;if(mx==null){mx=d;mn=d}if(s>R.roue[mx[0]])mx=d;if(s<R.roue[mn[0]])mn=d});v.roue_max=mx?mx[1]:'';v.roue_min=mn?mn[1]:'';
  var hf=nb(val('heures'))*mt*4.33*nb(val('facturable'))/100;v._hf=hf;v._tmin=hf>0?obj/hf:0;v.taux_min=v._tmin?fmt(v._tmin):'';
  var pp=nb(r.px_prix),ph=nb(r.px_heures);v._treel=ph>0?pp/ph:0;v.taux_reel=v._treel?fmt(v._treel):'';v.px_nom=r.px_nom||'';v.px_prix=pp?fmt(pp):'';v.px_heures=ph?(Math.round(ph*10)/10).toLocaleString('fr-FR'):'';
  v._ventes=ventes;
  var cnt={};Object.keys(R.semaine).forEach(function(k){var x=R.semaine[k];cnt[x]=(cnt[x]||0)+1});v._sem=cnt;
  v.semaine_resume=SEM.filter(function(s){return cnt[s[0]]}).map(function(s){return cnt[s[0]]+' demi-journée'+(cnt[s[0]]+0>1?'s':'')+' '+s[2]}).join(', ');
  var t1=0;for(var q=0;q<3;q++){var sm=R.suivi[q];if(sm)t1+=nb(sm.ca)}v._t1=t1;v.ca_t1=fmt(t1);
  return v}
function remplir(s,v){Object.keys(v).forEach(function(k){if(k.charAt(0)!=='_'){var x=v[k];s=s.split('{'+k+'}').join(x===''?'…':x)}});return s}

/* ---------- Liste des ateliers ---------- */
function liste(){A=null;SLUG=null;box.innerHTML='<div class="at-load">Chargement de tes ateliers…</div>';
  api('ateliers').then(function(j){LIST=j;if(!j){box.innerHTML='<div class="locked"><div class="l1">Connexion perdue</div><div class="l2">Recharge la page pour retrouver tes ateliers.</div></div>';return}
    var h='<div class="theme"><div class="k">Mes ateliers et formations</div><div class="t">Tout au même endroit</div></div>';
    j.ateliers.forEach(function(a){var pct=Math.round(a.fait/a.etapes*100);
      if(a.acces){h+='<button type="button" class="at-card" data-open="'+a.slug+'"><span class="at-tag">Atelier</span><b>'+esc(a.titre)+'</b><small>'+esc(a.resume)+'</small><span class="at-bar"><i style="width:'+pct+'%"></i></span><span class="at-go">'+(a.fait?(a.fait>=a.etapes?'Terminé · revoir mon plan':'Reprendre · '+a.fait+'/'+a.etapes+' étapes'):'Commencer')+' →</span></button>'}
      else if(a.en_vente){h+='<div class="at-card lock"><span class="at-tag">Atelier</span><b>'+esc(a.titre)+'</b><small>'+esc(a.resume)+'</small>'
        +'<div class="at-prix"><b>'+a.prix+' €</b>'+(j.membre?'<s>'+a.prix_public+' €</s><span>Tarif membre</span>':'')+'</div>'
        +'<a class="btn" href="'+esc(a.achat)+'">Débloquer l’atelier</a><a class="at-more" href="'+esc(a.page)+'">Voir le programme</a></div>'}});
    if(!j.membre){h+='<div class="at-qg"><b>Et si tu rejoignais le QG ?</b><p>3 conseils par semaine, ton pipe de vente, l’annuaire, le Mag, un live par mois, et tes ateliers à tarif membre.</p><a class="btn alt" href="/le-qg/">Découvrir le QG</a></div>'}
    box.innerHTML=h})}

/* ---------- Ouvrir un atelier ---------- */
var CACHE={};
function ouvrir(slug,etapeId){if(CACHE[slug]){SLUG=slug;A=CACHE[slug].A;R=CACHE[slug].R;if(etapeId){etape(etapeId)}else{accueil()}return}SLUG=slug;box.innerHTML='<div class="at-load">Ouverture de l’atelier…</div>';
  api('atelier/'+slug).then(function(j){if(!j){box.innerHTML='<div class="locked"><div class="l1">Accès impossible</div><div class="l2">Cet atelier n’est pas encore débloqué sur ton compte.</div></div>';return}
    A=j.contenu;R=j.reponses||null;
    if(!R){try{R=JSON.parse(localStorage.getItem('qgat-'+slug)||'null')}catch(e){}}
    if(!R)R={};['v','fait','saison','roue','semaine','cal','suivi'].forEach(function(k){if(Array.isArray(R[k]))R[k]={}});if(Array.isArray(R.mix)===false)R.mix=[];if(!R.v)R.v={};if(!R.fait)R.fait={};if(!R.mix)R.mix=[];if(!R.saison)R.saison={};if(!R.roue)R.roue={};if(!R.semaine)R.semaine={};if(!R.cal)R.cal={};if(!R.suivi)R.suivi={};if(R.rappels==null)R.rappels=true;
    DEF={};A.etapes.concat(A.outils||[]).forEach(function(e){e.blocs.forEach(function(b){if(b.t==='champ'){if(b.d!=null)DEF[b.id]=b.d}})});
    CACHE[slug]={A:A,R:R};if(etapeId){etape(etapeId)}else{accueil()}})}
function nbFait(){var n=0;A.etapes.forEach(function(e){if(R.fait[e.id])n++});return n}
function accueil(){CUR=null;var n=nbFait(),tot=A.etapes.length,pct=Math.round(n/tot*100),next=null;
  A.etapes.forEach(function(e){if(!next){if(!R.fait[e.id])next=e}});
  var h='<button type="button" class="at-back" data-act="liste">← Mes ateliers</button>'
   +'<div class="at-hero"><div class="k">Atelier</div><div class="t">'+esc(A.titre)+'</div><p>'+esc(A.sous_titre)+'</p>'
   +'<div class="at-bar big"><i style="width:'+pct+'%"></i></div><div class="at-pc">'+n+' étape'+(n>1?'s':'')+' sur '+tot+(n===tot?' · bravo, tu es allée au bout !':'')+'</div>'
   +(next?'<button type="button" class="btn" data-go="'+next.id+'">'+(n?'Reprendre : ':'Commencer : ')+esc(next.titre)+'</button>':'<button type="button" class="btn" data-act="plan">Voir mon plan 2027</button>')+'</div>';
  A.etapes.forEach(function(e,i){var d=!!R.fait[e.id];h+='<button type="button" class="card at-step'+(d?' done':'')+'" data-go="'+e.id+'"><span class="hd"><span class="chk">'+(d?CHECK:'<em>'+(i?i:'•')+'</em>')+'</span><span class="ct"><span class="tt" style="display:block">'+esc(e.titre)+'</span><span class="du" style="display:block">'+esc(e.duree)+(d?' · faite':'')+'</span></span></span></button>'});
  if(n){h+='<button type="button" class="btn alt" style="margin-top:8px" data-act="plan">'+(n===tot?'Mon plan 2027':'Voir mon plan (en cours)')+'</button>'}
  h+='<div class="sec" style="margin-top:26px">Ton suivi 2027</div><button type="button" class="at-card at-suivi" data-go="suivi"><span class="at-tag">Tous les mois</span><b>Ton CA réel face à ton objectif</b><small>Chaque mois, note tes chiffres : l’atelier te dit si tu es dans les clous et quoi faire le mois suivant.</small><span class="at-go">Ouvrir mon suivi →</span></button>';
  if(A.outils){h+='<div class="sec" style="margin-top:22px">Ta boîte à outils<span>'+A.outils.length+'</span></div>';
    A.outils.forEach(function(o){var lk=ferme(o);h+='<button type="button" class="at-card at-tool'+(lk?' lk':'')+'" data-go="'+o.id+'"><b>'+esc(o.titre)+'</b><small>'+esc(o.resume||'')+'</small><span class="at-go">'+(lk?esc(o.duree):'Ouvrir →')+'</span></button>'})}
  box.innerHTML=h;window.scrollTo(0,0)}
function qgPromo(){if(C.membre!==false)return '';var px=new Date().toISOString().slice(0,10)<'2027-02-01'?'24 € par mois au tarif fondateur, jusqu’au 31 janvier':'29 € par mois';
  return '<div class="at-qgp"><div class="k">Le QG des indép’</div><b>Et si tu n’avançais plus seule ?</b><p>Ton plan, c’est le début. Au QG, tu le fais vivre toute l’année avec d’autres indépendants :</p><ul><li>3 conseils par semaine dans ton appli, pour passer à l’action</li><li>ton pipe de vente pour suivre tes prospects</li><li>un live par mois avec moi, et son replay</li><li>l’entraide entre membres et ta fiche dans l’annuaire</li><li>tes prochains ateliers au tarif membre</li></ul><p class="px">'+px+'.</p><a class="btn" href="/le-qg/#tarifs">Je rejoins le QG</a></div>'}
function iaCle(t){var s=String(t).toLowerCase(),o='';for(var i=0;i<s.length;i++){var c=s.charAt(i);o+=('abcdefghijklmnopqrstuvwxyz0123456789'.indexOf(c)>=0)?c:'_'}return 'ia_'+o}
function iaNotes(){var L=[];A.etapes.concat(A.outils||[]).forEach(function(e){e.blocs.forEach(function(b){if(b.t==='prompt'){var v=R.v[iaCle(b.titre)];if(v)L.push([b.titre.split('Prompt IA : ').join(''),v])}})});return L}
function ferme(o){if(!o.ouvre)return false;if(C.admin)return false;return new Date().toISOString().slice(0,10)<o.ouvre}

/* ---------- Une étape ---------- */
function champ(b){var v=R.v[b.id],h='<div class="at-f"><label>'+esc(b.l||'')+'</label>';
  if(b.a)h+='<div class="at-aide">'+esc(b.a)+'</div>';
  var vv=v==null?(b.d==null?'':b.d):v;
  if(b.k==='text')h+='<input type="text" data-f="'+b.id+'" value="'+esc(vv)+'" maxlength="300">';
  else if(b.k==='textarea')h+='<textarea data-f="'+b.id+'" rows="3" maxlength="1500">'+esc(vv)+'</textarea>';
  else if(b.k==='date')h+='<input type="date" data-f="'+b.id+'" value="'+esc(vv)+'">';
  else if(b.k==='euro'||b.k==='nombre'||b.k==='pourcent'){h+='<div class="at-u"><input type="number" inputmode="decimal" min="0" step="any" data-f="'+b.id+'" value="'+esc(vv)+'"'+(b.d!=null?' placeholder="'+esc(b.d)+'"':'')+'>'+(b.k==='euro'?'<span>€</span>':(b.k==='pourcent'?'<span>%</span>':''))+'</div>'}
  else if(b.k==='choix'){var sel=Array.isArray(vv)?vv:(vv?[vv]:[]);h+='<div class="at-ch" data-ch="'+b.id+'" data-multi="'+(b.multi?1:0)+'" data-max="'+(b.max||0)+'">';b.o.forEach(function(o){h+='<button type="button" class="'+(sel.indexOf(o)>=0?'on':'')+'" data-o="'+esc(o)+'">'+esc(o)+'</button>'});h+='</div>'}
  else if(b.k==='liste'){var L=Array.isArray(v)?v:[];for(var i=0;i<b.n;i++){h+='<input type="text" data-f="'+b.id+'" data-i="'+i+'" value="'+esc(L[i]||'')+'" placeholder="'+(i+1)+'." maxlength="200">'}}
  else if(b.k==='paires'){var P=Array.isArray(v)?v:[];for(var k=0;k<b.n;k++){var p=P[k]||{};h+='<div class="at-pair"><input type="text" data-f="'+b.id+'" data-i="'+k+'" data-p="q" value="'+esc(p.q||'')+'" placeholder="'+esc(b.a1)+'" maxlength="200"><textarea data-f="'+b.id+'" data-i="'+k+'" data-p="a" rows="2" placeholder="'+esc(b.a2)+'" maxlength="600">'+esc(p.a||'')+'</textarea></div>'}}
  return h+'</div>'}
function bloc(b){
  if(b.t==='p')return '<p class="at-p">'+b.x+'</p>';
  if(b.t==='h')return '<h3 class="at-h">'+esc(b.x)+'</h3>';
  if(b.t==='liste')return '<ul class="at-ul">'+b.x.map(function(x){return '<li>'+esc(x)+'</li>'}).join('')+'</ul>';
  if(b.t==='astuce')return '<div class="at-tip"><b>Le conseil</b>'+esc(b.x)+'</div>';
  if(b.t==='champ')return champ(b);
  if(b.t==='calc')return '<div class="at-calc" data-calc="'+b.c+'"></div>';
  if(b.t==='prompt'){var ik=iaCle(b.titre),iv=R.v[ik]||'';return '<div class="at-prompt"><b>'+esc(b.titre)+'</b><div class="at-pt" data-tpl="'+esc(b.x)+'"></div><button type="button" class="btn alt" data-act="copier">Copier le prompt</button><label class="at-ia">Ce que je retiens de la réponse<span>Colle ici la réponse de l’IA, ou note seulement ce que tu gardes. Tout est enregistré et repris dans ton plan.</span><textarea data-f="'+ik+'" rows="'+(iv?6:3)+'" maxlength="6000" placeholder="Les idées que je garde…">'+esc(iv)+'</textarea></label></div>'}
  if(b.t==='retenir')return '<div class="at-ret" data-ret="'+esc(JSON.stringify(b.x))+'"></div>';
  if(b.t==='paliers_def')return '<div class="at-pal">'+b.x.map(function(p,i){return '<div class="p'+i+'"><b>'+esc(p[0])+'</b><span>'+esc(p[1])+'</span></div>'}).join('')+'</div>';
  if(b.t==='sources')return '<div class="at-src">'+b.x.map(function(p,i){return '<div><em>'+(i+1)+'</em><b>'+esc(p[0])+'</b><span>'+esc(p[1])+'</span></div>'}).join('')+'</div>';
  if(b.t==='chemin')return '<div class="at-path">'+b.x.map(function(p,i){return '<span>'+esc(p)+'</span>'+(i<b.x.length-1?'<i>→</i>':'')}).join('')+'</div>';
  if(b.t==='messages')return b.x.map(function(c,i){return '<details class="at-cat"'+(i?'':' open')+'><summary>'+esc(c[0])+'<span>'+c[1].length+'</span></summary>'+c[1].map(function(m){return '<div class="at-msg"><b>'+esc(m[0])+'</b><div class="at-pt">'+esc(m[1])+'</div><button type="button" class="btn alt" data-act="copier">Copier</button></div>'}).join('')+'</details>'}).join('');
  if(b.t==='calendrier')return '<div class="at-cal">'+b.x.map(function(m,i){var on=!!R.cal[i];return '<div class="cm'+(on?' on':'')+'"><div class="ch"><b>'+esc(m[0])+'</b><button type="button" data-cal="'+i+'">'+(on?'Temps fort ✓':'+ Temps fort')+'</button></div><ul>'+m[1].map(function(x){return '<li>'+esc(x)+'</li>'}).join('')+'</ul><p>'+esc(m[2])+'</p></div>'}).join('')+'</div>';
  if(b.t==='fin')return '<div class="at-fin"><div class="b1">Ton plan est prêt</div><p>Tu as fait le travail que la plupart des indépendants ne font jamais. Garde ton plan sous les yeux et reviens le comparer à tes vrais chiffres fin mars.</p><button type="button" class="btn" data-act="plan">Voir et imprimer mon plan 2027</button></div>'+qgPromo();
  return ''}
function etape(id){if(id==='suivi')return suivi();var idx=-1;A.etapes.forEach(function(e,i){if(e.id===id)idx=i});if(idx<0){var o=null;(A.outils||[]).forEach(function(x){if(x.id===id)o=x});return o?outil(o):accueil()}
  var e=A.etapes[idx];CUR=e;var d=!!R.fait[e.id];
  var h='<button type="button" class="at-back" data-act="accueil">← '+esc(A.titre)+'</button>'
   +'<div class="at-dots">'+A.etapes.map(function(x,i){return '<span class="'+(R.fait[x.id]?'ok':'')+(i===idx?' cur':'')+'"></span>'}).join('')+'</div>'
   +'<div class="at-eh"><div class="k">'+(idx?'Étape '+idx+' sur '+(A.etapes.length-1):'Pour démarrer')+' · '+esc(e.duree)+'</div><h2>'+esc(e.titre)+'</h2></div>';
  if(e.audio){h+='<div class="at-audio"><div class="k">Le mot de Lucile</div>'+(e.audio.src?'<audio controls preload="none" src="'+esc(e.audio.src)+'"></audio><details><summary>Lire le texte</summary><p>'+esc(e.audio.script)+'</p></details>':'<p>'+esc(e.audio.script)+'</p>')+'</div>'}
  e.blocs.forEach(function(b){h+=bloc(b)});
  h+='<div class="at-nav">'+(idx>0?'<button type="button" class="btn alt" data-go="'+A.etapes[idx-1].id+'">← Étape précédente</button>':'')
   +'<button type="button" class="btn'+(d?' alt':'')+'" data-act="fini">'+(d?(idx<A.etapes.length-1?'Étape suivante →':'Retour à l’atelier'):'J’ai terminé cette étape')+'</button></div>';
  box.innerHTML=h;maj();window.scrollTo(0,0)}

function outil(o){CUR=o;var h='<button type="button" class="at-back" data-act="accueil">← '+esc(A.titre)+'</button><div class="at-eh"><div class="k">Ta boîte à outils</div><h2>'+esc(o.titre)+'</h2></div>';
  if(ferme(o)){h+='<div class="locked"><div class="l1">Patience</div><div class="l2">Ton point d’étape s’ouvre le '+dateFr(o.ouvre)+'. D’ici là, note tes chiffres chaque mois dans ton suivi.</div></div>'}
  else{o.blocs.forEach(function(b){h+=bloc(b)})}
  h+='<div class="at-nav"><button type="button" class="btn alt" data-act="accueil">Retour à l’atelier</button></div>';box.innerHTML=h;maj();window.scrollTo(0,0)}
function suivi(){CUR={id:'suivi'};var h='<button type="button" class="at-back" data-act="accueil">← '+esc(A.titre)+'</button><div class="at-eh"><div class="k">Tous les mois</div><h2>Ton suivi 2027</h2></div>'
  +'<p class="at-p">Ton rendez-vous du début de mois : un quart d’heure pour rassembler ton CA, tes clients signés et tes conversations du mois passé. Pas besoin d’être précise à l’euro près : ce qui compte, c’est de regarder où tu en es.</p>'
  +'<div class="at-calc" data-calc="suivigraph"></div>'+qgPromo()+'<div class="at-calc" data-calc="suivitab"></div>'
  +'<label class="at-rap"><input type="checkbox" data-act="rappels"'+(R.rappels?' checked':'')+'> Recevoir un e-mail le 1er de chaque mois pour penser à mon suivi</label>'
  +'<div class="at-nav"><button type="button" class="btn alt" data-act="accueil">Retour à l’atelier</button></div>';box.innerHTML=h;maj();window.scrollTo(0,0)}
function objMois(i,v){if(i<3){var x=nb(R.v['t1_'+i+'_obj']);return x||v._om||0}var q=Math.floor(i/3),y=nb(R.v['an_'+q+'_obj']);return (y||(v._obj/4))/3}
function suiviTab(v){var h='<div class="at-sv"><div class="hd"><span>Mois</span><span>CA réel</span><span>Clients</span><span>Conv.</span></div>';
  MOIS.forEach(function(m,i){var s=R.suivi[i]||{};h+='<div class="rw"><span><b>'+MC[i]+'</b><small>obj. '+fmt(objMois(i,v))+' €</small></span><input type="number" inputmode="decimal" min="0" data-sv="'+i+'" data-k="ca" value="'+esc(s.ca||'')+'" placeholder="€"><input type="number" inputmode="numeric" min="0" data-sv="'+i+'" data-k="cl" value="'+esc(s.cl||'')+'"><input type="number" inputmode="numeric" min="0" data-sv="'+i+'" data-k="cv" value="'+esc(s.cv||'')+'"></div>'});
  return h+'</div>'}
function suiviGraph(v){var max=1,rows=[],cr=0,co=0,last=-1;
  for(var i=0;i<12;i++){var s=R.suivi[i]||{},ca=nb(s.ca),ob=objMois(i,v);rows.push([ca,ob]);if(ca>max)max=ca;if(ob>max)max=ob;if(s.ca!=null){if(s.ca!==''){last=i}}}
  for(var k=0;k<=last;k++){cr+=rows[k][0];co+=rows[k][1]}
  var W=640,H=200,bw=W/12,svg='<svg viewBox="0 0 '+W+' '+(H+24)+'" class="at-chart">';
  rows.forEach(function(r,i){var x=i*bw,ho=r[1]/max*H,hr=r[0]/max*H;svg+='<rect x="'+(x+6)+'" y="'+(H-ho)+'" width="'+(bw-12)+'" height="'+ho+'" rx="6" fill="#E8D4FF"/>';if(r[0])svg+='<rect x="'+(x+14)+'" y="'+(H-hr)+'" width="'+(bw-28)+'" height="'+hr+'" rx="5" fill="'+(r[0]>=r[1]?'#0038FF':'#FF008F')+'"/>';svg+='<text x="'+(x+bw/2)+'" y="'+(H+18)+'" text-anchor="middle" font-size="13" font-family="Lexend" fill="#16161D">'+MOIS[i].charAt(0)+'</text>'});
  svg+='</svg>';var h='<div class="at-gbox">'+svg+'<div class="at-leg"><span class="obj">Objectif</span><span class="ok2">Atteint</span><span class="ko">En dessous</span></div></div>';
  if(last<0)return h+'<div class="at-vide">Note ton premier mois pour voir où tu en es.</div>';
  var ec=co-cr,next=last<11?last+1:null;
  if(ec<=0){h+='<div class="at-note ok">Bravo : à fin '+MOIS[last].toLowerCase()+', tu as fait <b>'+fmt(cr)+' €</b>, soit '+fmt(-ec)+' € d’avance sur ton objectif. Garde ton rythme de conversations.</div>'}
  else{var px=v._panier||(v._ventes?v._tot/v._ventes:0),nbv=px?Math.ceil(ec/px):0;
    h+='<div class="at-note warn">À fin '+MOIS[last].toLowerCase()+', tu as fait <b>'+fmt(cr)+' €</b> sur '+fmt(co)+' € prévus. Il te manque <b>'+fmt(ec)+' €</b>.'+(next!=null?' Pour rattraper en '+MOIS[next].toLowerCase()+' : '+(nbv?'environ '+nbv+' vente'+(nbv>1?'s':'')+' de plus, donc ':'')+'lance '+(v._cs?v._cs+Math.ceil((nbv||1)/((nb(val('tx_sign'))||4)/10)/((nb(val('tx_rdv'))||3)/10)/4.3):'plus de')+' conversations par semaine.':'')+'</div>'}
  return h}
/* ---------- Calculs affichés ---------- */
function carte(t,n,s,cls){return '<div class="at-k'+(cls?' '+cls:'')+'"><small>'+t+'</small><b>'+n+'</b>'+(s?'<span>'+s+'</span>':'')+'</div>'}
function calcHtml(c,v){
  if(c==='panier'){return v._panier?carte('Ton panier moyen 2026',v.panier+' €','Ce que t’a rapporté un client en moyenne sur l’année.'):'<div class="at-vide">Remplis ton CA et ton nombre de clients : ton panier moyen s’affiche ici.</div>'}
  if(c==='paliers'){if(!v._p[0])return '<div class="at-vide">Remplis tes chiffres : tes 3 paliers se calculent ici.</div>';
    var n=['Je tiens','Je respire','Je décolle'];return '<div class="at-paliers">'+v._p.map(function(p,i){return carte('Palier '+(i+1)+' · '+n[i],fmt(p)+' €','soit '+fmt(p/v._mt)+' € par mois travaillé','pp'+i)}).join('')+'</div>'+(v.evolution?'<div class="at-note">Ton objectif officiel : <b>'+v.objectif+' €</b>'+(v.ca2026?', soit '+esc(v.evolution)+' par rapport à 2026.':'.')+'</div>':'')}
  if(c==='mix'){return mixHtml(v)}
  if(c==='entonnoir'){if(!v._cm)return '<div class="at-vide">Fais d’abord les étapes 2 et 3 : ton plan de conversations s’affiche ici.</div>';
    return '<div class="at-fun"><div class="f1"><b>'+v.conv_semaine+'</b><span>conversations à lancer chaque semaine</span></div><div class="f2"><b>'+v.devis_mois+'</b><span>devis ou rendez-vous par mois</span></div><div class="f3"><b>'+v.clients_mois+'</b><span>clients signés par mois</span></div></div><div class="at-note">Calcul : '+v.clients_mois+' clients par mois, avec '+v.tx_sign+' signatures sur 10 devis et '+v.tx_rdv+' devis sur 10 conversations.</div>'}
  if(c==='saison'){return saisonHtml(v)}
  if(c==='t1'){return t1Html(v)}
  if(c==='annee'){return anneeHtml(v)}
  if(c==='roue'){return roueHtml()}
  if(c==='prix'){if(!v._tmin)return '<div class="at-vide">Fais l’étape 2 (ton objectif) et note tes heures à l’étape du bilan perso : ton taux minimum s’affiche ici.</div>';
    var h='<div class="at-paliers">'+carte('Ton taux horaire minimum pour 2027',v.taux_min+' €','pour atteindre '+v.objectif+' € avec '+v.heures+' h par semaine','pp0');
    if(v._treel){h+=carte('Ton taux horaire réel sur « '+esc(v.px_nom||'ta prestation')+' »',v.taux_reel+' €',v.px_prix+' € pour '+v.px_heures+' h',v._treel>=v._tmin?'':'pp2');
      var pm=v._tmin*nb(R.v.px_heures);h+='</div>'+(v._treel>=v._tmin?'<div class="at-note ok">Ton prix couvre ton objectif. Tu peux garder ce prix, ou l’augmenter pour travailler moins.</div>':'<div class="at-note warn">Pour atteindre ton objectif, « '+esc(v.px_nom||'ta prestation')+' » devrait être au moins à <b>'+fmt(pm)+' €</b>, au lieu de '+v.px_prix+' €.</div>')}
    else{h+='</div><div class="at-vide">Remplis ta prestation phare pour comparer.</div>'}
    return h}
  if(c==='hausse'){var p=nb(String(val('hausse')||'+10').split('+').join('').split('%').join(''))/100;if(!p)return '';var perte=1-1/(1+p),base=v._obj||nb(val('ca2026'));
    var pp=nb(R.v.px_prix),np=Math.round(pp*(1+p)*100)/100,ar=Math.round(np/5)*5,nouv='';
    if(pp){var hh=nb(R.v.px_heures);nouv=carte('Ton nouveau prix pour « '+esc(R.v.px_nom||'ta prestation')+' »',fmt(np)+' €','au lieu de '+fmt(pp)+' €'+(ar!==Math.round(np)?', ou '+fmt(ar)+' € en arrondissant':'')+(hh?' · soit '+fmt(np/hh)+' € de l’heure':''),'pp0')}
    else{nouv='<div class="at-vide">Remplis le prix de ta prestation phare juste au-dessus : ton nouveau prix s’affiche ici.</div>'}
    return '<div class="at-paliers">'+nouv+carte('À clients égaux','+'+fmt(base*p)+' €','sur ton année')+carte('Tu peux perdre jusqu’à',Math.floor(perte*100)+' % de tes clients',(v._ventes?'soit '+Math.floor(v._ventes*perte)+' ventes sur '+fmt(v._ventes)+', ':'')+'sans perdre de chiffre d’affaires','pp2')+'</div>'}
  if(c==='semaine'){return semHtml()}
  if(c==='semsum'){return semSum(v)}
  if(c==='bilant1'){var ob=0;for(var i=0;i<3;i++)ob+=objMois(i,v);return '<div class="at-paliers">'+carte('Ton CA du 1er trimestre',v.ca_t1+' €','d’après ton suivi mensuel')+carte('Ton objectif du trimestre',fmt(ob)+' €',v._t1>=ob?'Objectif atteint, bravo':'Il manque '+fmt(ob-v._t1)+' €',v._t1>=ob?'':'pp2')+'</div>'+(v._t1?'':'<div class="at-vide">Remplis ton suivi de janvier à mars pour voir ton bilan.</div>')}
  if(c==='suivitab'){return suiviTab(v)}
  if(c==='suivigraph'){return suiviGraph(v)}
  return ''}
function mixHtml(v){var h='<div class="at-mix">';
  R.mix.forEach(function(o,i){h+='<div class="at-of" data-mx="'+i+'"><div class="r1"><input type="text" data-mk="nom" value="'+esc(o.nom||'')+'" placeholder="Nom de l’offre" maxlength="80"><button type="button" class="mv del" data-act="mxdel" aria-label="Retirer">×</button></div>'
    +'<div class="r2"><div class="at-u"><input type="number" inputmode="decimal" min="0" step="any" data-mk="prix" value="'+esc(o.prix||'')+'" placeholder="Prix"><span>€</span></div>'
    +'<div class="at-sw"><button type="button" class="'+(o.type==='m'?'':'on')+'" data-act="mxtype" data-t="u">À l’unité</button><button type="button" class="'+(o.type==='m'?'on':'')+'" data-act="mxtype" data-t="m">Tous les mois</button></div></div>'
    +(o.type==='m'?'<div class="r2"><label>Clients abonnés<input type="number" min="0" step="1" data-mk="cl" value="'+esc(o.cl||'')+'"></label><label>Mois en moyenne<input type="number" min="0" max="12" step="1" data-mk="mo" value="'+esc(o.mo||'')+'"></label></div>'
     :'<div class="r2"><label>Ventes prévues en 2027<input type="number" min="0" step="1" data-mk="q" value="'+esc(o.q||'')+'"></label></div>')+'</div>'});
  if(R.mix.length<6)h+='<button type="button" class="btn alt" data-act="mxadd">+ Ajouter une offre</button>';
  return h+'</div><div data-calc="mixsum"></div>'}
function mixSum(v){if(!R.mix.length)return '<div class="at-vide">Ajoute ta première offre pour voir si ton plan de ventes atteint ton objectif.</div>';
  var pct=v._obj?Math.min(100,Math.round(v._tot/v._obj*100)):0;
  var h='<div class="at-gauge"><div class="g"><i style="width:'+pct+'%"></i></div><div class="gl"><b>'+v.total_mix+' €</b><span>sur '+(v.objectif||'…')+' € d’objectif</span></div></div>';
  if(v._obj){if(v._ecart>0){var o1=R.mix[0],px=nb(o1.prix)*(o1.type==='m'?Math.max(1,nb(o1.mo)):1);h+='<div class="at-note warn">Il te manque <b>'+v.ecart+' €</b>.'+(px?' Soit environ '+Math.ceil(v._ecart/px)+' vente'+(Math.ceil(v._ecart/px)>1?'s':'')+' de plus de « '+esc(o1.nom||'ton offre 1')+' ».':'')+'</div>'}
    else{h+='<div class="at-note ok">Ton plan de ventes atteint ton objectif. Bravo.</div>'}}
  return h}
function saisonHtml(v){var h='<div class="at-ms">';MOIS.forEach(function(m,i){var s=R.saison[i]||'';h+='<button type="button" class="'+s+'" data-ms="'+i+'">'+MC[i]+'</button>'});
  h+='</div><div class="at-leg"><span class="fort">Mois fort</span><span class="calme">Mois calme</span><span>Touche un mois pour changer</span></div><div data-calc="saisonsum"></div>';return h}
function decal(){var c=String(val('cycle')||'');if(c.indexOf('Moins')===0)return 0;if(c.indexOf('1 à 4')===0)return 1;if(c.indexOf('1 à 3')===0)return 2;return 4}
function saisonSum(){var fort=[],calme=[],d=decal(),lance=[];
  for(var i=0;i<12;i++){if(R.saison[i]==='fort'){fort.push(MOIS[i]);var k=(i-d+12)%12;if(lance.indexOf(MOIS[k])<0)lance.push(MOIS[k])}if(R.saison[i]==='calme')calme.push(MOIS[i])}
  if(!fort.length){if(!calme.length)return '<div class="at-vide">Indique tes mois forts et calmes : l’atelier te dit quand lancer tes actions.</div>'}
  var h='';if(fort.length)h+='<div class="at-note">Pour remplir tes mois forts ('+fort.join(', ').toLowerCase()+'), lance tes actions commerciales dès <b>'+lance.join(', ').toLowerCase()+'</b>'+(d?', avec ton cycle de vente.':'.')+'</div>';
  if(calme.length)h+='<div class="at-note">Tes mois calmes ('+calme.join(', ').toLowerCase()+') : c’est le bon moment pour tes vacances, ton site, tes contenus et la relance de tes anciens clients.</div>';
  return h}
function t1Html(v){var h='';['Janvier','Février','Mars'].forEach(function(m,i){var k='t1_'+i;
  h+='<div class="at-mo"><div class="mh">'+m+'</div>'
   +'<label>Objectif de CA</label><div class="at-u"><input type="number" inputmode="decimal" min="0" step="any" data-f="'+k+'_obj" value="'+esc(R.v[k+'_obj']||'')+'" placeholder="'+(v._om?fmt(v._om):'')+'"><span>€</span></div>'
   +'<label>Ma priorité du mois</label><input type="text" data-f="'+k+'_prio" value="'+esc(R.v[k+'_prio']||'')+'" maxlength="200" placeholder="Une seule chose qui compte vraiment">'
   +'<label>Mes 3 actions</label>';var L=Array.isArray(R.v[k+'_a'])?R.v[k+'_a']:[];for(var j=0;j<3;j++){h+='<input type="text" data-f="'+k+'_a" data-i="'+j+'" value="'+esc(L[j]||'')+'" maxlength="200" placeholder="'+(j+1)+'.">'}
  h+='</div>'});return h}
function anneeHtml(v){var h='',T=['T1 · janvier à mars','T2 · avril à juin','T3 · juillet à septembre','T4 · octobre à décembre'];
  T.forEach(function(t,i){var k='an_'+i;h+='<div class="at-mo"><div class="mh">'+t+'</div>'
   +'<label>Objectif de CA</label><div class="at-u"><input type="number" inputmode="decimal" min="0" step="any" data-f="'+k+'_obj" value="'+esc(R.v[k+'_obj']||'')+'" placeholder="'+(v._obj?fmt(v._obj/4):'')+'"><span>€</span></div>'
   +'<label>Mon focus</label><input type="text" data-f="'+k+'_focus" value="'+esc(R.v[k+'_focus']||'')+'" maxlength="200" placeholder="Ex : lancer mon offre récurrente">'
   +'<label>Mes temps off</label><input type="text" data-f="'+k+'_off" value="'+esc(R.v[k+'_off']||'')+'" maxlength="200" placeholder="Ex : 1 semaine en avril"></div>'});return h}
function roueHtml(){var h='<div class="at-roue"><div class="rl">';ROUE.forEach(function(d){var s=R.roue[d[0]];h+='<label>'+d[1]+'<span><input type="range" min="1" max="10" step="1" data-roue="'+d[0]+'" value="'+(s||5)+'"><b>'+(s||'·')+'</b></span></label>'});
  return h+'</div><div data-calc="rouesvg"></div></div>'}
function roueSvg(){var N=ROUE.length,c=130,R0=100,pts=[],g='';
  for(var k=1;k<=5;k++){var rr=R0*k/5,pp=[];for(var i=0;i<N;i++){var a=Math.PI*2*i/N-Math.PI/2;pp.push((c+rr*Math.cos(a)).toFixed(1)+','+(c+rr*Math.sin(a)).toFixed(1))}g+='<polygon points="'+pp.join(' ')+'" fill="none" stroke="#E8D4FF" stroke-width="1.5"/>'}
  ROUE.forEach(function(d,i){var a=Math.PI*2*i/N-Math.PI/2,s=(R.roue[d[0]]||0)/10*R0;pts.push((c+s*Math.cos(a)).toFixed(1)+','+(c+s*Math.sin(a)).toFixed(1));var lx=c+(R0+18)*Math.cos(a),ly=c+(R0+18)*Math.sin(a);g+='<text x="'+lx.toFixed(1)+'" y="'+(ly+4).toFixed(1)+'" text-anchor="'+(Math.abs(Math.cos(a))<0.3?'middle':(Math.cos(a)>0?'start':'end'))+'" font-size="11" font-family="Lexend" font-weight="600" fill="#0038FF">'+d[1].split(' ')[0]+'</text>'});
  return '<svg viewBox="-60 -10 380 280" class="at-radar">'+g+'<polygon points="'+pts.join(' ')+'" fill="rgba(255,0,143,.25)" stroke="#FF008F" stroke-width="3" stroke-linejoin="round"/></svg>'}
function semHtml(){var h='<div class="at-sem"><div></div><div class="hh">Matin</div><div class="hh">Après-midi</div>';
  JOURS.forEach(function(j,d){h+='<div class="jj">'+j+'</div>';['m','a'].forEach(function(p){var k=d+p,s=R.semaine[k]||'',lab='';SEM.forEach(function(x){if(x[0]===s)lab=x[1]});h+='<button type="button" class="'+s+'" data-sem="'+k+'">'+(lab||'+')+'</button>'})});
  return h+'</div><div class="at-leg sem">'+SEM.map(function(x){return '<span class="'+x[0]+'">'+x[1]+'</span>'}).join('')+'</div><div data-calc="semsum"></div>'}
function semSum(v){var c=v._sem,n=0;Object.keys(c).forEach(function(k){n+=c[k]});if(!n)return '<div class="at-vide">Touche les demi-journées pour construire ta semaine.</div>';
  var h='<div class="at-note">'+esc(v.semaine_resume.charAt(0).toUpperCase()+v.semaine_resume.slice(1))+'.</div>';
  if((c.vente||0)<2)h+='<div class="at-note warn">La vente n’a que '+(c.vente||0)+' demi-journée. Pour lancer tes '+(v.conv_semaine||'')+' conversations par semaine et faire tes relances, prévois-en au moins 2.</div>';
  if(!c.off)h+='<div class="at-note warn">Pas de demi-journée off ? Ton énergie est ton premier outil de travail. Protège au moins un créneau.</div>';
  return h}
function maj(){if(!CUR)return;var v=calcule();
  box.querySelectorAll('[data-calc]').forEach(function(el){var c=el.getAttribute('data-calc');
    if(c==='mixsum'){el.innerHTML=mixSum(v);return}if(c==='saisonsum'){el.innerHTML=saisonSum();return}if(c==='rouesvg'){el.innerHTML=roueSvg();return}if(c==='semsum'){el.innerHTML=semSum(v);return}
    if(c==='suivitab'){if(el.getAttribute('data-done')==='1')return}
    if(el.getAttribute('data-done')==='1'){if(['mix','saison','t1','annee','roue','semaine'].indexOf(c)>=0)return}
    el.innerHTML=calcHtml(c,v);el.setAttribute('data-done','1');
    var s=el.querySelector('[data-calc]');if(s){var sc=s.getAttribute('data-calc');if(sc==='mixsum')s.innerHTML=mixSum(v);if(sc==='saisonsum')s.innerHTML=saisonSum();if(sc==='rouesvg')s.innerHTML=roueSvg();if(sc==='semsum')s.innerHTML=semSum(v)}});
  box.querySelectorAll('[data-tpl]').forEach(function(el){el.textContent=remplir(el.getAttribute('data-tpl'),v)});
  box.querySelectorAll('[data-ret]').forEach(function(el){var L=JSON.parse(el.getAttribute('data-ret'));el.innerHTML='<b>Ce que tu retiens</b>'+L.map(function(x){return '<p>'+esc(remplir(x,v))+'</p>'}).join('')})}
function placeholdersT(){var v=calcule();box.querySelectorAll('input[data-f$="_obj"]').forEach(function(el){var k=el.getAttribute('data-f');if(k.indexOf('t1_')===0)el.placeholder=v._om?fmt(v._om):'';if(k.indexOf('an_')===0)el.placeholder=v._obj?fmt(v._obj/4):''})}

/* ---------- Plan imprimable ---------- */
function plan(){var v=calcule(),r=R.v,h='';
  function li(a){return (Array.isArray(a)?a:[]).filter(Boolean).map(function(x){return '<li>'+esc(x)+'</li>'}).join('')}
  h+='<div class="pl-top noprint"><button type="button" class="btn alt" data-act="planx">← Retour</button><button type="button" class="btn" data-act="print">Imprimer ou enregistrer en PDF</button></div>';
  h+='<div class="pl"><div class="pl-h"><img src="https://qgdesindep.fr/wp-content/uploads/2026/12/logo-QG-des-indep-rose.png" alt=""><div><div class="k">Cap 2027</div><h1>Mon plan 2027'+(C.prenom?' · '+esc(C.prenom):'')+'</h1></div></div>';
  if(r.pourquoi)h+='<p class="pl-q">« '+esc(r.pourquoi)+' »</p>';
  h+='<h2>Mon objectif</h2><div class="pl-g3">'+['Je tiens','Je respire','Je décolle'].map(function(n,i){return '<div class="'+(fmt(v._p[i])===v.objectif?'on':'')+'"><small>Palier '+(i+1)+' · '+n+'</small><b>'+fmt(v._p[i])+' €</b></div>'}).join('')+'</div>';
  h+='<p>Objectif officiel : <b>'+(v.objectif||'…')+' €</b> ('+esc(v.palier_choisi)+'), soit <b>'+(v.objectif_mois||'…')+' € par mois</b> sur '+v.mois_travail+' mois.'+(v.ca2026?' Soit '+esc(v.evolution)+' par rapport à 2026.':'')+'</p>';
  h+='<h2>Mes chiffres clés</h2><div class="pl-g3"><div><small>Clients par mois</small><b>'+(v.clients_mois||'…')+'</b></div><div><small>Devis ou RDV par mois</small><b>'+(v.devis_mois||'…')+'</b></div><div><small>Conversations par semaine</small><b>'+(v.conv_semaine||'…')+'</b></div></div>';
  if(R.mix.length)h+='<h2>Mes offres</h2><ul>'+R.mix.map(function(o){return '<li><b>'+esc(o.nom||'Offre')+'</b> · '+fmt(nb(o.prix))+' €'+(o.type==='m'?' par mois · '+fmt(nb(o.cl))+' abonnés sur '+fmt(nb(o.mo))+' mois':' · '+fmt(nb(o.q))+' ventes')+'</li>'}).join('')+'</ul><p>Total prévu : <b>'+v.total_mix+' €</b>.'+(r.levier?' Mon levier : '+esc(r.levier)+'.':'')+(r.levier_detail?' '+esc(r.levier_detail):'')+'</p>';
  h+='<h2>Ma routine pour signer</h2><p><b>Canaux :</b> '+esc(v.canaux2027||'…')+'<br><b>Créneau :</b> '+esc(v.creneau||'…')+'<br><b>Chaque semaine :</b> '+esc(v.actions||'…')+'</p>';
  if(r.relance)h+='<p><b>Ma relance</b> (3 jours, 10 jours, 1 mois) : '+esc(r.relance)+'</p>';
  h+='<h2>Mon 1er trimestre</h2><div class="pl-g3">'+['Janvier','Février','Mars'].map(function(m,i){var k='t1_'+i;return '<div><small>'+m+'</small><b>'+fmt(nb(r[k+'_obj'])||v._om||0)+' €</b><p>'+esc(r[k+'_prio']||'')+'</p><ul>'+li(r[k+'_a'])+'</ul></div>'}).join('')+'</div>';
  h+='<h2>Mon année</h2><table class="pl-t"><tr><th>Trimestre</th><th>Objectif</th><th>Focus</th><th>Temps off</th></tr>'+['T1','T2','T3','T4'].map(function(t,i){var k='an_'+i;return '<tr><td>'+t+'</td><td>'+fmt(nb(r[k+'_obj'])||(v._obj/4)||0)+' €</td><td>'+esc(r[k+'_focus']||'')+'</td><td>'+esc(r[k+'_off']||'')+'</td></tr>'}).join('')+'</table>';
  var fs=0;for(var i=0;i<12;i++){if(R.saison[i]==='fort')fs++}
  if(fs){h+='<p>'+saisonSum().split('<div class="at-note">').join('').split('</div>').join(' ')+'</p>'}
  if(Object.keys(R.roue).length){h+='<h2>Mon bilan perso</h2><div class="pl-row"><div class="pl-radar">'+roueSvg()+'</div><div><p>'+(v.sentir?'En 2027, je veux me sentir : <b>'+esc(v.sentir)+'</b>.<br>':'')+(r.heures?'Temps de travail : '+v.heures+' h par semaine. ':'')+(v.vacances?'Vacances en 2026 : '+v.vacances+' semaines.':'')+'</p>'+(v.recharge?'<p><b>Ce qui me recharge :</b> '+esc(v.recharge)+'</p>':'')+(v.vide?'<p><b>Ce qui me vide :</b> '+esc(v.vide)+'</p>':'')+'</div></div>'}
  if(v._tmin){h+='<h2>Mes prix</h2><p>Taux horaire minimum pour 2027 : <b>'+v.taux_min+' €</b>.'+(v._treel?' Taux réel sur « '+esc(v.px_nom)+' » : '+v.taux_reel+' €.':'')+'</p>'+(r.decision_prix?'<p><b>Ma décision :</b> '+esc(r.decision_prix)+'</p>':'')}
  if(v.semaine_resume){h+='<h2>Ma semaine type</h2><div class="pl-sem">'+JOURS.map(function(j,d){return '<div><small>'+j+'</small>'+['m','a'].map(function(p){var s=R.semaine[d+p]||'',lab='';SEM.forEach(function(x){if(x[0]===s)lab=x[1]});return '<span class="'+s+'">'+(lab||'·')+'</span>'}).join('')+'</div>'}).join('')+'</div>'+(v.non?'<p><b>J’arrête :</b> '+esc(v.non)+'</p>':'')}
  var cal=[];(A.outils||[]).forEach(function(o){o.blocs.forEach(function(b){if(b.t==='calendrier')b.x.forEach(function(m,i){if(R.cal[i])cal.push(m)})})});
  if(cal.length)h+='<h2>Mes temps forts 2027</h2><ul>'+cal.map(function(m){return '<li><b>'+esc(m[0])+'</b> : '+esc(m[2])+'</li>'}).join('')+'</ul>';
  if(Array.isArray(r.regles))h+='<h2>Mes règles 2027</h2><ul>'+li(r.regles)+'</ul>';
  var ian=iaNotes();if(ian.length)h+='<h2>Mes pistes avec l’IA</h2>'+ian.map(function(x){return '<div class="pl-ia"><b>'+esc(x[0].charAt(0).toUpperCase()+x[0].slice(1))+'</b><p>'+esc(x[1]).split(String.fromCharCode(10)).join('<br>')+'</p></div>'}).join('');
  if(Array.isArray(r.lecons))h+='<h2>Mes leçons de 2026</h2><ul>'+li(r.lecons)+'</ul>';
  h+='<p class="pl-f">Point d’étape prévu le '+esc(dateFr(r.point_mars||'2027-03-31'))+'. Atelier Cap 2027 · Le QG des indép’ · qgdesindep.fr</p></div>';
  var o=$('qgat-plan');o.innerHTML=h;o.classList.add('on');$('qga').style.display='none';document.body.classList.add('qgat-print');window.scrollTo(0,0)}

/* ---------- Événements ---------- */
box.addEventListener('click',function(e){var t=e.target.closest('[data-open],[data-go],[data-act],[data-o],[data-ms],[data-sem],[data-cal]');if(!t)return;
  if(t.hasAttribute('data-sem')){var k=t.getAttribute('data-sem'),s0=R.semaine[k]||'',ix=-1;SEM.forEach(function(x,i){if(x[0]===s0)ix=i});var nx=ix+1<SEM.length?SEM[ix+1]:null;if(nx){R.semaine[k]=nx[0];t.className=nx[0];t.textContent=nx[1]}else{delete R.semaine[k];t.className='';t.textContent='+'}save();maj();return}
  if(t.hasAttribute('data-cal')){var ci=t.getAttribute('data-cal');if(R.cal[ci]){delete R.cal[ci]}else{R.cal[ci]=true}var on=!!R.cal[ci];t.textContent=on?'Temps fort ✓':'+ Temps fort';t.closest('.cm').classList.toggle('on',on);save();return}
  if(t.hasAttribute('data-open')){ouvrir(t.getAttribute('data-open'));return}
  if(t.hasAttribute('data-go')){etape(t.getAttribute('data-go'));return}
  if(t.hasAttribute('data-o')){var g=t.parentNode,id=g.getAttribute('data-ch'),multi=g.getAttribute('data-multi')==='1',max=+g.getAttribute('data-max'),o=t.getAttribute('data-o');
    if(multi){var cur=Array.isArray(R.v[id])?R.v[id].slice():[];var ix=cur.indexOf(o);if(ix>=0){cur.splice(ix,1)}else{if(max){if(cur.length>=max){toast(max+' choix maximum');return}}cur.push(o)}R.v[id]=cur;t.classList.toggle('on')}
    else{R.v[id]=o;g.querySelectorAll('button').forEach(function(x){x.classList.remove('on')});t.classList.add('on')}
    save();maj();return}
  if(t.hasAttribute('data-ms')){var m=+t.getAttribute('data-ms'),s=R.saison[m]||'',n=s===''?'fort':(s==='fort'?'calme':'');if(n){R.saison[m]=n}else{delete R.saison[m]}t.className=n;save();maj();return}
  var a=t.getAttribute('data-act');
  if(a==='liste'){liste();return}
  if(a==='accueil'){accueil();return}
  if(a==='plan'){plan();return}
  if(a==='fini'){if(!R.fait[CUR.id]){R.fait[CUR.id]=new Date().toISOString().slice(0,10);save();toast('Étape bouclée, bravo !')}
    var idx=A.etapes.indexOf(CUR);if(idx<A.etapes.length-1){etape(A.etapes[idx+1].id)}else{accueil()}return}
  if(a==='rappels'){R.rappels=t.checked;save();toast(t.checked?'Rappels activés':'Rappels désactivés');return}
  if(a==='copier'){var txt=t.parentNode.querySelector('.at-pt').textContent;
    if(navigator.clipboard){navigator.clipboard.writeText(txt).then(function(){toast('Prompt copié')},function(){toast('Sélectionne le texte pour le copier')})}else{toast('Sélectionne le texte pour le copier')}return}
  if(a==='mxadd'){R.mix.push({nom:'',prix:'',type:'u',q:''});save();remix();return}
  if(a==='mxdel'){var i=+t.closest('[data-mx]').getAttribute('data-mx');R.mix.splice(i,1);save();remix();return}
  if(a==='mxtype'){var j=+t.closest('[data-mx]').getAttribute('data-mx');R.mix[j].type=t.getAttribute('data-t');save();remix();return}
});
function remix(){var el=box.querySelector('[data-calc="mix"]');if(!el)return;el.innerHTML=mixHtml(calcule());maj()}
box.addEventListener('input',function(e){var t=e.target;
  if(t.hasAttribute('data-roue')){R.roue[t.getAttribute('data-roue')]=+t.value;t.nextElementSibling.textContent=t.value;save();maj();return}
  if(t.hasAttribute('data-sv')){var si=t.getAttribute('data-sv'),o=R.suivi[si]||{};o[t.getAttribute('data-k')]=t.value;R.suivi[si]=o;save();var g=box.querySelector('[data-calc="suivigraph"]');if(g)g.innerHTML=suiviGraph(calcule());return}
  if(t.hasAttribute('data-mk')){var i=+t.closest('[data-mx]').getAttribute('data-mx');R.mix[i][t.getAttribute('data-mk')]=t.value;save();maj();return}
  var id=t.getAttribute('data-f');if(!id)return;
  if(t.hasAttribute('data-i')){var i2=+t.getAttribute('data-i'),arr=Array.isArray(R.v[id])?R.v[id].slice():[];
    if(t.hasAttribute('data-p')){var p=arr[i2]||{};p[t.getAttribute('data-p')]=t.value;arr[i2]=p}else{arr[i2]=t.value}R.v[id]=arr}
  else{R.v[id]=t.value}
  save();maj();placeholdersT()});
$('qgat-plan').addEventListener('click',function(e){var t=e.target.closest('[data-act]');if(!t)return;var a=t.getAttribute('data-act');
  if(a==='print'){window.print();return}
  if(a==='planx'){$('qgat-plan').classList.remove('on');$('qga').style.display='';document.body.classList.remove('qgat-print')}});

window.QG_ATELIERS={liste:liste,ouvrir:ouvrir};
})();
