/* Construit le pipe de vente en vrai fichier Excel : couleurs, menus déroulants, cases d'action, tableau de bord */
async function construirePipeExcel(L, STATUTS){
  const C = {bleu:"FF0038FF", rose:"FFFF008F", jaune:"FFFFED00", orange:"FFF72900", parme:"FFE8D4FF", creme:"FFFFF5E3", gris:"FFD9D6CF", blanc:"FFFFFFFF"};
  const ST = {"À contacter":[C.parme,C.bleu],"Contacté":[C.jaune,C.bleu],"En conversation":[C.orange,C.creme],"RDV planifié":[C.bleu,C.creme],"Signé":[C.rose,C.creme],"Pas intéressé":[C.gris,"FF333333"]};
  const SOURCES = ["Bouche-à-oreille","Instagram","Facebook","LinkedIn","Site internet","Fiche Google","Ancien client","Recommandation","Réseau ou événement","Autre"];
  const ACTIONS = ["Envoyer un message","Relancer","Appeler","Fixer un RDV","Envoyer le devis","Attendre sa réponse","Rien pour l'instant"];
  const FAIT = ["✓ Fait","À faire"];
  const liste = a=>['"'+a.join(",")+'"'];
  const plein = c=>({type:"pattern",pattern:"solid",fgColor:{argb:c},bgColor:{argb:c}});
  const fond = c=>({type:"pattern",pattern:"solid",bgColor:{argb:c},fgColor:{argb:c}});
  const trait = {style:"thin",color:{argb:"FFB8C4F5"}};
  const bord = {top:trait,left:trait,bottom:trait,right:trait};

  const wb = new ExcelJS.Workbook(); wb.creator = "QG des indép'";
  /* ---------- Feuille 1 : le pipe ---------- */
  const ws = wb.addWorksheet("Mon pipe",{views:[{state:"frozen",xSplit:1,ySplit:4,showGridLines:false}],properties:{tabColor:{argb:C.rose}}});
  const cols = [
    ["Prénom / profil",24],["Contact (tél, mail, Insta)",26],["Source",20],["1er contact",13],["Montant possible",15],["Étape",19],
    ["1er message",13],["Relance 1",12],["Relance 2",12],["RDV ou appel",13],["Devis envoyé",13],
    ["Prochaine action",21],["Date de relance",14],["Alerte",13],["Notes",40]];
  ws.columns = cols.map(([,w])=>({width:w}));
  ws.pageSetup = {orientation:"landscape",fitToPage:true,fitToWidth:1,fitToHeight:0,paperSize:9};
  const NB = cols.length, DER = String.fromCharCode(64+NB);
  ws.mergeCells(`A1:${DER}1`); ws.mergeCells(`A2:${DER}2`);
  Object.assign(ws.getCell("A1"),{value:"Mon pipe de vente 2027"});
  ws.getCell("A1").font = {name:"Arial",size:20,bold:true,color:{argb:C.creme}};
  ws.getCell("A1").fill = plein(C.bleu); ws.getCell("A1").alignment = {vertical:"middle",indent:1};
  ws.getRow(1).height = 38;
  ws.getCell("A2").value = "QG des indép'  ·  vendre · briller · avancer  ·  Choisis dans les menus déroulants : les cases changent de couleur toutes seules.";
  ws.getCell("A2").font = {name:"Arial",size:10,italic:true,color:{argb:C.rose}};
  ws.getCell("A2").alignment = {vertical:"middle",indent:1}; ws.getRow(2).height = 22;
  // bandeau des groupes de colonnes
  ws.mergeCells("A3:F3"); ws.mergeCells("G3:K3"); ws.mergeCells(`L3:${DER}3`);
  [["A3","LE CONTACT",C.parme,C.bleu],["G3","LES ACTIONS MENÉES",C.rose,C.creme],["L3","LA SUITE",C.jaune,C.bleu]].forEach(([r,t,bg,fg])=>{
    const c = ws.getCell(r); c.value = t; c.fill = plein(bg); c.font = {name:"Arial",size:10,bold:true,color:{argb:fg}}; c.alignment = {horizontal:"center",vertical:"middle"}; });
  ws.getRow(3).height = 20;
  const tete = ws.getRow(4); tete.height = 32;
  cols.forEach(([t],i)=>{ const c = tete.getCell(i+1); c.value = t; c.fill = plein(C.bleu);
    c.font = {name:"Arial",size:10,bold:true,color:{argb:C.creme}}; c.alignment = {vertical:"middle",horizontal:"center",wrapText:true}; c.border = bord; });
  ws.autoFilter = {from:"A4",to:`${DER}4`};

  const N1 = 5, NL = Math.max(L.length+120, 150), N2 = N1+NL-1;
  const iso = r=>{ if(!r) return null; const [y,m,d] = r.split("-").map(Number); return new Date(Date.UTC(y,m-1,d)); };
  for(let r=N1;r<=N2;r++){
    const p = L[r-N1], row = ws.getRow(r); row.height = 22;
    if(p){ row.getCell(1).value = p.n; row.getCell(5).value = p.m||null; row.getCell(6).value = p.s;
      row.getCell(4).value = iso(p.d); row.getCell(13).value = p.s==="Signé"||p.s==="Pas intéressé" ? null : iso(p.r);
      const k = STATUTS.indexOf(p.s);
      if(k>=1) row.getCell(7).value = "✓ Fait";
      if(k>=3 && k<=4) row.getCell(10).value = "✓ Fait";
      row.getCell(12).value = {0:"Envoyer un message",1:"Relancer",2:"Fixer un RDV",3:"Envoyer le devis"}[k] || null;
    } else row.getCell(6).value = null;
    row.getCell(14).value = {formula:`IF(AND(M${r}<>"",M${r}<=TODAY(),F${r}<>"Signé",F${r}<>"Pas intéressé"),"À relancer","")`};
    for(let c=1;c<=NB;c++){ const cell = row.getCell(c); cell.border = bord;
      cell.font = {name:"Arial",size:10,bold:c===1||c===5,color:{argb:c===1?C.bleu:c===5?C.rose:"FF222222"}};
      cell.alignment = {vertical:"middle",horizontal:c>=6&&c<=14&&c!==12?"center":"left",wrapText:c===15};
      if(r%2===0) cell.fill = plein("FFFFFBF2"); }
    row.getCell(4).numFmt = "dd/mm/yyyy"; row.getCell(13).numFmt = "dd/mm/yyyy"; row.getCell(5).numFmt = '#,##0 "€"';
  }
  const dv = (ref,vals,msg)=>ws.dataValidations.add(ref,{type:"list",allowBlank:true,formulae:liste(vals),showErrorMessage:false,promptTitle:"",showInputMessage:!!msg,prompt:msg||""});
  dv(`C${N1}:C${N2}`,SOURCES);
  dv(`F${N1}:F${N2}`,STATUTS,"Fais avancer ton prospect d'une étape à l'autre");
  dv(`G${N1}:K${N2}`,FAIT,"Choisis « ✓ Fait » quand l'action est faite");
  dv(`L${N1}:L${N2}`,ACTIONS);
  ws.dataValidations.add(`D${N1}:D${N2}`,{type:"date",operator:"greaterThan",allowBlank:true,formulae:[new Date(Date.UTC(2020,0,1))]});
  ws.dataValidations.add(`M${N1}:M${N2}`,{type:"date",operator:"greaterThan",allowBlank:true,formulae:[new Date(Date.UTC(2020,0,1))]});
  ws.dataValidations.add(`E${N1}:E${N2}`,{type:"decimal",operator:"greaterThanOrEqual",allowBlank:true,formulae:[0]});
  // couleurs automatiques
  ws.addConditionalFormatting({ref:`F${N1}:F${N2}`,rules:STATUTS.map((s,i)=>({type:"expression",priority:i+1,formulae:[`$F${N1}="${s}"`],style:{fill:fond(ST[s][0]),font:{bold:true,color:{argb:ST[s][1]}}}}))});
  ws.addConditionalFormatting({ref:`G${N1}:K${N2}`,rules:[
    {type:"expression",priority:1,formulae:[`G${N1}="✓ Fait"`],style:{fill:fond(C.rose),font:{bold:true,color:{argb:C.creme}}}},
    {type:"expression",priority:2,formulae:[`G${N1}="À faire"`],style:{fill:fond(C.jaune),font:{bold:true,color:{argb:C.bleu}}}}]});
  ws.addConditionalFormatting({ref:`N${N1}:N${N2}`,rules:[{type:"expression",priority:1,formulae:[`N${N1}="À relancer"`],style:{fill:fond(C.orange),font:{bold:true,color:{argb:C.creme}}}}]});
  ws.addConditionalFormatting({ref:`M${N1}:M${N2}`,rules:[{type:"expression",priority:1,formulae:[`$N${N1}="À relancer"`],style:{font:{bold:true,color:{argb:C.orange}}}}]});
  ws.addConditionalFormatting({ref:`A${N1}:A${N2}`,rules:[{type:"expression",priority:1,formulae:[`$F${N1}="Pas intéressé"`],style:{font:{strike:true,color:{argb:"FF888888"}}}}]});

  /* ---------- Feuille 2 : tableau de bord ---------- */
  const tb = wb.addWorksheet("Tableau de bord",{views:[{showGridLines:false}],properties:{tabColor:{argb:C.bleu}}});
  tb.pageSetup = {fitToPage:true,fitToWidth:1,fitToHeight:1,paperSize:9};
  tb.columns = [{width:3},{width:22},{width:12},{width:18},{width:34}];
  tb.mergeCells("B1:E1"); const t1 = tb.getCell("B1"); t1.value = "Mon tableau de bord"; t1.font = {name:"Arial",size:20,bold:true,color:{argb:C.creme}}; t1.fill = plein(C.rose); t1.alignment = {vertical:"middle",indent:1}; tb.getRow(1).height = 38;
  tb.mergeCells("B2:E2"); tb.getCell("B2").value = "Il se met à jour tout seul à partir de la feuille « Mon pipe »."; tb.getCell("B2").font = {name:"Arial",size:10,italic:true,color:{argb:C.bleu}};
  const P = `'Mon pipe'!`, rg = (c)=>`${P}$${c}$${N1}:$${c}$${N2}`;
  const gros = (r,lab,f,fmt,col)=>{ tb.getCell(`B${r}`).value = lab; tb.getCell(`B${r}`).font = {name:"Arial",size:11,bold:true,color:{argb:C.bleu}};
    tb.mergeCells(`C${r}:D${r}`); const c = tb.getCell(`C${r}`); c.value = {formula:f}; c.numFmt = fmt; c.font = {name:"Arial",size:18,bold:true,color:{argb:col}}; c.alignment = {horizontal:"left",vertical:"middle"}; tb.getRow(r).height = 30; };
  gros(4,"En jeu",`SUMPRODUCT((${rg("F")}<>"Signé")*(${rg("F")}<>"Pas intéressé")*(${rg("F")}<>"")*N(+${rg("E")}))`,'#,##0 "€"',C.rose);
  gros(5,"Déjà signé",`SUMIF(${rg("F")},"Signé",${rg("E")})`,'#,##0 "€"',C.rose);
  gros(6,"Taux de signature",`IFERROR(COUNTIF(${rg("F")},"Signé")/COUNTA(${rg("A")}),0)`,"0%",C.bleu);
  gros(7,"À relancer aujourd'hui",`COUNTIF(${rg("N")},"À relancer")`,'0" personne(s)"',C.orange);
  const h = tb.getRow(9); ["Étape","Contacts","Montant","Poids dans le pipe"].forEach((t,i)=>{ const c = h.getCell(i+2); c.value = t; c.fill = plein(C.bleu); c.font = {name:"Arial",size:10,bold:true,color:{argb:C.creme}}; c.alignment = {horizontal:"center",vertical:"middle"}; c.border = bord; }); h.height = 24;
  STATUTS.forEach((s,i)=>{ const r = 10+i, row = tb.getRow(r); row.height = 24;
    const a = row.getCell(2); a.value = s; a.fill = plein(ST[s][0]); a.font = {name:"Arial",size:10,bold:true,color:{argb:ST[s][1]}}; a.alignment = {vertical:"middle",indent:1};
    row.getCell(3).value = {formula:`COUNTIF(${rg("F")},B${r})`}; row.getCell(4).value = {formula:`SUMIF(${rg("F")},B${r},${rg("E")})`}; row.getCell(4).numFmt = '#,##0 "€"';
    row.getCell(5).value = {formula:`D${r}`}; row.getCell(5).numFmt = ';;;';
    [2,3,4,5].forEach(c=>{ row.getCell(c).border = bord; if(c>2) row.getCell(c).font = {name:"Arial",size:11,bold:true,color:{argb:C.bleu}}; if(c===3||c===4) row.getCell(c).alignment = {horizontal:"center",vertical:"middle"}; }); });
  tb.addConditionalFormatting({ref:"E10:E15",rules:[{type:"dataBar",priority:1,minLength:0,maxLength:100,gradient:false,border:false,color:{argb:C.rose},cfvo:[{type:"num",value:0},{type:"max"}]}]});
  tb.mergeCells("B17:E17"); tb.getCell("B17").value = "Imagine ce chiffre avec toutes les personnes que tu croises dans l'année. C'est ça, ton pipe 2027.";
  tb.getCell("B17").font = {name:"Arial",size:12,bold:true,color:{argb:C.rose}}; tb.getCell("B17").alignment = {wrapText:true,vertical:"middle"}; tb.getRow(17).height = 36;

  /* ---------- Feuille 3 : mode d'emploi ---------- */
  const me = wb.addWorksheet("Mode d'emploi",{views:[{showGridLines:false}],properties:{tabColor:{argb:C.jaune}}});
  me.columns = [{width:3},{width:90}];
  const lignes = [["Mode d'emploi",1],
    ["1. Une ligne par personne : un client possible, un ancien client, quelqu'un qui s'est renseigné.",0],
    ["2. « Étape » : choisis dans le menu où vous en êtes. La case prend la couleur de l'étape.",0],
    ["3. « Les actions menées » : passe chaque case à « ✓ Fait » (rose) dès que l'action est faite. « À faire » s'affiche en jaune.",0],
    ["4. « Prochaine action » et « Date de relance » : note ce que tu fais ensuite, et quand.",0],
    ["5. La colonne « Alerte » passe en orange le jour où il faut relancer.",0],
    ["6. Le « Tableau de bord » calcule tout seul ce qui est en jeu, ce qui est signé et qui relancer.",0],
    ["Le fichier marche dans Excel et Google Sheets (Fichier > Importer). Sur Numbers, les menus marchent, certaines couleurs automatiques peuvent manquer.",2]];
  lignes.forEach(([t,k],i)=>{ const c = me.getCell(`B${i+1}`); c.value = t; c.alignment = {wrapText:true,vertical:"middle"};
    c.font = k===1 ? {name:"Arial",size:18,bold:true,color:{argb:C.bleu}} : {name:"Arial",size:11,italic:k===2,color:{argb:k===2?C.rose:"FF222222"}}; me.getRow(i+1).height = k===1?34:30; });
  const buf = await wb.xlsx.writeBuffer();
  return new Blob([buf],{type:"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"});
}
