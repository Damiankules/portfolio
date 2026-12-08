/* Concept demo sites: the concept bar, menu tabs, live opening hours and a booking form that works
   (it checks the input and confirms, but nothing is sent: these businesses are fictional). */
(function(){
"use strict";
var C=JSON.parse(document.getElementById("cfg").textContent);
function $(s,r){return (r||document).querySelector(s)}
function $$(s,r){return Array.prototype.slice.call((r||document).querySelectorAll(s))}

/* ---- concept bar, in the language the visitor came from ---- */
var L={pl:{t:"Koncepcja",s:"fikcyjna firma, przykładowy projekt Damiana Kulesa",b:"Wróć do portfolio",g:"Chcę taką stronę"},
 en:{t:"Concept",s:"a fictional business, a sample design by Damian Kules",b:"Back to portfolio",g:"I want a site like this"},
 lt:{t:"Koncepcija",s:"išgalvota įmonė, pavyzdinis Damiano Kuleso dizainas",b:"Grįžti į portfolio",g:"Noriu tokios svetainės"}};
var H=document.documentElement,q=H.getAttribute("data-l")||(location.search.match(/[?&]l=(pl|en|lt)\b/)||[])[1];
if(!L[q]){var n=(navigator.language||"en").slice(0,2).toLowerCase();q=L[n]?n:"en"}
var l=L[q],home=H.getAttribute("data-home")||"../"+q;
$(".cb-t b").textContent=l.t;$(".cb-t span").textContent="· "+l.s;
var bk=$(".cb-back");$("span",bk).textContent=l.b;bk.href=home;
var go=$(".cb-go");$("span",go).textContent=l.g;go.href=home+"#contact";

/* ---- the whole page in Polish or Lithuanian: every text node, placeholder, alt and chip value has its
   translation in #i18n (written by tools/build_demos.py from tools/demo_i18n.py); prices are reformatted here ---- */
var J={en:{dn:["Mon","Tue","Wed","Thu","Fri","Sat","Sun"],mn:["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],
  td:"Today",tm:"Tomorrow",on:"Open now",off:"Closed now",ch:"Please choose: ",fi:"Please fill in: "},
 pl:{dn:["Pon","Wt","Śr","Czw","Pt","Sob","Nd"],mn:["sty","lut","mar","kwi","maj","cze","lip","sie","wrz","paź","lis","gru"],
  td:"Dziś",tm:"Jutro",on:"Teraz otwarte",off:"Teraz zamknięte",ch:"Wybierz: ",fi:"Uzupełnij: "},
 lt:{dn:["Pr","An","Tr","Kt","Pn","Št","Sk"],mn:["sau","vas","kov","bal","geg","bir","lie","rgp","rgs","spa","lap","grd"],
  td:"Šiandien",tm:"Rytoj",on:"Dabar atidaryta",off:"Dabar uždaryta",ch:"Pasirinkite: ",fi:"Užpildykite: "}}[q];
function guests(n){n=+n;if(q==="pl")return n+(n===1?" gość":n<5?" goście":" gości");
 if(q==="lt")return n+(n===1?" svečias":n<10?" svečiai":" svečių");return n+(n===1?" guest":" guests")}
var TR=null;try{if(q!=="en")TR=JSON.parse(document.getElementById("i18n").textContent)[q]}catch(e){}
function price(k){var m=k.match(/^(from )?€([\d,.]+)(\/mo)?$/);if(!m)return null;
 return (m[1]?(q==="pl"?"od ":"nuo "):"")+m[2].replace(",","")+" €"+(m[3]?(q==="pl"?"/mies.":"/mėn."):"")}
function tr(s){if(!TR||!s)return s;var k=s.trim();if(!k)return s;var v=TR.hasOwnProperty(k)?TR[k]:price(k);
 return v==null?s:s.match(/^\s*/)[0]+v+s.match(/\s*$/)[0]}
if(TR){document.documentElement.lang=q;
 document.title=document.title.replace(": concept website by Damian Kules",q==="pl"?": przykładowa strona, Damian Kules":": svetainės pavyzdys, Damian Kules");
 var w=document.createTreeWalker(document.body,NodeFilter.SHOW_TEXT,{acceptNode:function(n){var p=n.parentNode;
  return p.closest("script,style,.cbar")?NodeFilter.FILTER_REJECT:NodeFilter.FILTER_ACCEPT}}),tn=[];
 while(w.nextNode())tn.push(w.currentNode);
 tn.forEach(function(n){var v=tr(n.nodeValue);if(v!==n.nodeValue)n.nodeValue=v});
 ["placeholder","alt","aria-label","title","data-v","data-n"].forEach(function(a){
  $$("["+a+"]").forEach(function(e){if(!e.closest(".cbar"))e.setAttribute(a,tr(e.getAttribute(a)))})});
 Object.keys(C.names||{}).forEach(function(k){C.names[k]=tr(C.names[k])});C.doneTitle=tr(C.doneTitle||"Thank you")}

/* ---- tabs ---- */
$$(".tabs").forEach(function(tl){var tabs=$$(".tab",tl);
 tabs.forEach(function(t){t.addEventListener("click",function(){tabs.forEach(function(x){var on=x===t;x.setAttribute("aria-selected",on?"true":"false");
  var p=document.getElementById(x.getAttribute("aria-controls"));p.hidden=!on;if(on){p.style.animation="none";void p.offsetWidth;p.style.animation=""}})})})});

/* ---- dates and opening hours ---- */
var now=new Date(),DN=J.dn,MN=J.mn;
function wd(d){return (d.getDay()+6)%7}
function mins(s){var p=s.split(":");return (+p[0])*60+(+p[1])}
function isOpen(d){var h=C.hours[wd(d)];if(!h)return false;var p=h.split("-"),m=d.getHours()*60+d.getMinutes();return m>=mins(p[0])&&m<mins(p[1])}
$$(".hrs div").forEach(function(r,i){if(i===wd(now))r.classList.add("today")});
$$(".now").forEach(function(e){var o=isOpen(now);e.classList.toggle("open",o);$("span",e).textContent=o?J.on:J.off});
$$("[data-year]").forEach(function(e){e.textContent=now.getFullYear()});

/* free slots: a day is bookable when the place is open; some slots are already taken (always the same ones for
   a given day) and the ones that have passed today are gone */
function hash(s){var h=7;for(var i=0;i<s.length;i++)h=(h*31+s.charCodeAt(i))|0;return Math.abs(h)}
function key(d){return d.getFullYear()+"-"+(d.getMonth()+1)+"-"+d.getDate()}
function days(){var out=[];for(var i=0;out.length<8&&i<14;i++){var d=new Date(now.getFullYear(),now.getMonth(),now.getDate()+i);out.push({d:d,off:!C.hours[wd(d)]||(i===0&&!slots(d).some(function(s){return !s.off}))})}return out}
function slots(d){var today=key(d)===key(now),m=now.getHours()*60+now.getMinutes();
 return (C.slots||[]).map(function(s){return {t:s,off:(today&&mins(s)<=m+30)||hash(C.id+key(d)+s)%4===0}})}
function dayLabel(d,i){return i===0?J.td:i===1?J.tm:DN[wd(d)]+" "+d.getDate()}

/* ---- booking form ---- */
var bw=$(".bw");
if(bw){var f=$("form",bw),st={},err=$(".err",bw),dayBox=$('[data-k="day"]',f),timeBox=$('[data-k="time"]',f);
 function press(box,b){$$(".chip",box).forEach(function(c){c.setAttribute("aria-pressed",c===b?"true":"false")})}
 function bindStatic(box){var k=box.getAttribute("data-k");
  $$(".chip",box).forEach(function(b){b.addEventListener("click",function(){press(box,b);st[k]=b.getAttribute("data-v");err.textContent=""})})}
 $$(".chips[data-k]",f).forEach(function(box){if(box!==dayBox&&box!==timeBox)bindStatic(box)});
 function chip(html,off){var b=document.createElement("button");b.type="button";b.className="chip";b.setAttribute("aria-pressed","false");b.innerHTML=html;b.disabled=!!off;return b}
 function fillTimes(d,pre){timeBox.innerHTML="";delete st.time;
  slots(d).forEach(function(s){var b=chip(s.t,s.off);b.addEventListener("click",function(){press(timeBox,b);st.time=s.t;err.textContent=""});timeBox.appendChild(b);if(pre===s.t&&!s.off){press(timeBox,b);st.time=s.t}})}
 var DAYS=days();
 function pickDay(i,pre){var b=dayBox.children[i];if(!b||b.disabled)return;press(dayBox,b);st.day=dayLabel(DAYS[i].d,i)+(i<2?", "+DN[wd(DAYS[i].d)]+" "+DAYS[i].d.getDate():"")+" "+MN[DAYS[i].d.getMonth()];st.di=i;if(timeBox)fillTimes(DAYS[i].d,pre)}
 if(dayBox){DAYS.forEach(function(x,i){var b=chip(dayLabel(x.d,i).replace(/ \d+$/,"")+"<small>"+x.d.getDate()+" "+MN[x.d.getMonth()]+"</small>",x.off);
   b.addEventListener("click",function(){pickDay(i);err.textContent=""});dayBox.appendChild(b)});
  var first=DAYS.findIndex(function(x){return !x.off});pickDay(first)}
 // the first screen can show the next free times and preselect one
 window.dkBook=function(di,t){pickDay(di,t);$("#book").scrollIntoView({behavior:"smooth"})};
 f.addEventListener("submit",function(e){e.preventDefault();
  var miss=(C.need||[]).filter(function(k){return !st[k]});
  if(miss.length){err.textContent=J.ch+miss.map(function(k){return C.names[k]||k}).join(", ")+".";return}
  var bad=$$("[required]",f).filter(function(i){return !i.value.trim()||!i.checkValidity()});
  if(bad.length){err.textContent=J.fi+bad.map(function(i){return i.getAttribute("data-n")}).join(", ")+".";bad[0].focus();return}
  var nm=($('[name="name"]',f)||{value:""}).value.trim().split(" ")[0];
  var parts=(C.sum||[]).map(function(k){if(k==="plate"){var p=$('[name="plate"]',f);return p&&p.value.trim()?p.value.trim().toUpperCase():""}
   if(k==="guests")return st.guests?guests(st.guests):"";return st[k]||""}).filter(Boolean);
  $(".done h3",bw).textContent=(C.doneTitle||"Thank you")+(nm?", "+nm:"")+"!";
  $(".done .sum",bw).textContent=parts.join(" · ");
  bw.classList.add("ok");bw.scrollIntoView({behavior:"smooth",block:"center"})});
 $(".done button",bw).addEventListener("click",function(){f.reset();Object.keys(st).forEach(function(k){delete st[k]});
  $$('.chip[aria-pressed="true"]',f).forEach(function(c){c.setAttribute("aria-pressed","false")});if(dayBox)pickDay(DAYS.findIndex(function(x){return !x.off}));bw.classList.remove("ok")});

 // next free time on the first screen
 var nx=$("[data-next]"),hs=$("[data-slots]");
 if(nx||hs){for(var i=0;i<DAYS.length;i++){if(DAYS[i].off)continue;var free=slots(DAYS[i].d);if(!free.some(function(s){return !s.off}))continue;
   if(nx){var s0=free.filter(function(s){return !s.off})[0];nx.textContent=dayLabel(DAYS[i].d,i)+" · "+s0.t}
   if(hs){var lab=$("[data-slots-day]");if(lab)lab.textContent=dayLabel(DAYS[i].d,i);
    free.slice(0,5).forEach(function(s){var b=chip(s.t,s.off);(function(di,t){b.addEventListener("click",function(){window.dkBook(di,t)})})(i,s.t);hs.appendChild(b)})}
   break}}
}

/* hero inputs that hand over to the form (e.g. a plate number) */
$$("[data-hand]").forEach(function(fm){fm.addEventListener("submit",function(e){e.preventDefault();var v=$("input",fm).value,t=$('[name="'+fm.getAttribute("data-hand")+'"]',f);if(t)t.value=v;$("#book").scrollIntoView({behavior:"smooth"})})});

/* ---- reveal on scroll ---- */
if("IntersectionObserver" in window&&!matchMedia("(prefers-reduced-motion: reduce)").matches){
 var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add("in");io.unobserve(e.target)}})},{rootMargin:"0px 0px -8% 0px"});
 $$(".rv").forEach(function(e){io.observe(e)})}
else $$(".rv").forEach(function(e){e.classList.add("in")});
})();
