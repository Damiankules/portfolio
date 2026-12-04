/* Damian Kules: page behaviour (animations, demo, gallery, menu, copy buttons, contact form).
   Texts come from lang/*.php through the #dk-data block; example sites from demo-data.js. */
(function(){
"use strict";
var reduce=!!window.__DK_STATIC;try{if(localStorage.getItem("dk-motion")==="off")reduce=true}catch(e){}
if(reduce)document.documentElement.classList.add("no-motion");
var finePointer=matchMedia("(pointer: fine)").matches;
function $(s,r){return (r||document).querySelector(s)}
function $$(s,r){return Array.prototype.slice.call((r||document).querySelectorAll(s))}
function clamp(v,a,b){return Math.max(a,Math.min(b,v))}

/* ---------- settings and texts, filled in by PHP (see templates/layout.php) ---------- */
var CFG={};try{CFG=JSON.parse($("#dk-data").textContent)}catch(e){}
var lang=CFG.lang||"en",IMG=CFG.img||"assets/img/",T={};T[lang]=CFG.t||{};

/* ---------- first screen: on the first visit my orange cursor takes two example sites from the stack beside
   "Start a project", drops them into the empty places in the headline, then presses the button and stays beside it
   (about 4 s). Later visits, reduced motion and any scroll, key or tap go straight to the finished screen. After that
   the two windows in the headline show my example sites one after another. ---------- */
(function(){
 var fr=$(".hx-frame");if(!fr)return;
 var box=$(".hx-in",fr),cur=$(".hx-cur",fr),drag=$(".hx-drag",fr),b1=$(".hx-c1 .btn",fr),stack=$(".hx-stack",fr),
  timers=[],dead=false,rolling=false,cx=0,cy=0,tx=0,ty=0;
 var S=.9,seen=false;try{seen=localStorage.getItem("dk-intro")==="1"}catch(e){}
 var still=reduce||matchMedia("(prefers-reduced-motion: reduce)").matches;
 // looked up each time: the single-file preview rebuilds the headline when the language changes
 function tiles(){return $$(".hx-tile",fr)}
 // the windows show the next example site, first one window, then the other
 function roll(){if(rolling||still)return;rolling=true;var k=0;
  setInterval(function(){if(document.hidden||scrollY>innerHeight)return;
   var t=tiles()[k++%2];if(!t)return;var im=$$(".hx-img",t),i=-1;
   im.forEach(function(x,j){if(x.classList.contains("on"))i=j});
   if(i>=0){var o=im[i];o.classList.remove("on");o.classList.add("out");
    // back below, without being seen, ready for its next turn
    setTimeout(function(){o.style.transition="none";o.classList.remove("out");void o.offsetWidth;o.style.transition=""},900)}
   im[(i+1)%im.length].classList.add("on")},1800)}
 function finish(){if(dead)return;dead=true;timers.forEach(clearTimeout);try{localStorage.setItem("dk-intro","1")}catch(e){}
  tiles().forEach(function(t){t.classList.add("in")});$$(".hx-th",fr).forEach(function(x){x.style.opacity=""});
  if(drag)drag.classList.remove("on");if(cur){cur.style.transform="";cur.classList.remove("flip")}if(b1)b1.classList.remove("press");fr.classList.remove("building");roll()}
 if(!box||!cur||!drag||!b1||!stack||seen||still){finish();return}
 function at(ms,fn){timers.push(setTimeout(function(){if(!dead)fn()},ms*S))}
 // places are measured from the top left corner of the first screen's content
 function R(el){var a=el.getBoundingClientRect(),f=box.getBoundingClientRect();return {x:a.left-f.left,y:a.top-f.top,w:a.width,h:a.height}}
 // the arrow rests beside the button (stylesheet); its tip is (tx, ty) there, and it is moved by the difference
 function put(x,y){cx=x;cy=y;cur.style.transform="translate("+(x-tx).toFixed(1)+"px,"+(y-ty).toFixed(1)+"px)";cur.classList.toggle("flip",x>box.clientWidth-96)}
 function tween(ms,fn,done){var t0=performance.now();(function f(now){if(dead)return;var q=Math.min(1,Math.max(0,(now-t0)/(ms*S))),e=q<.5?2*q*q:1-Math.pow(-2*q+2,2)/2;fn(e);if(q<1)requestAnimationFrame(f);else if(done)done()})(t0)}
 function move(x,y,ms,done){var x0=cx,y0=cy;tween(ms,function(e){put(x0+(x-x0)*e,y0+(y-y0)*e)},done)}
 function click(){cur.classList.add("click");setTimeout(function(){cur.classList.remove("click")},160)}
 function card(x,y,w,h,r,b){var s=drag.style;s.width=w.toFixed(1)+"px";s.height=h.toFixed(1)+"px";s.borderRadius=r.toFixed(1)+"px";s.borderWidth=b.toFixed(1)+"px";
  s.transform="translate("+x.toFixed(1)+"px,"+y.toFixed(1)+"px)"}
 ["wheel","touchstart","keydown","pointerdown"].forEach(function(ev){addEventListener(ev,finish,{passive:true,once:true})});
 addEventListener("scroll",function(){if(scrollY>40)finish()},{passive:true});
 var w0=innerWidth;addEventListener("resize",function(){if(innerWidth!==w0)finish()});
 function start(){if(dead)return;
  var c=R(cur);tx=c.x+3;ty=c.y+2;
  var th=$$(".hx-th",stack),T=tiles(),st=R(stack);if(th.length<2||T.length<2){finish();return}
  put(st.x+st.w+34,st.y+st.h+40);cur.classList.add("on");
  // takes site k from the stack and drops it into window k: the site hangs under the arrow on the way
  // and grows into the exact place
  function carry(k,next){var from=th[k],t=T[k],a=R(from),gx=a.x+a.w*.55,gy=a.y+a.h*.6;
   move(gx,gy,k?620:460,function(){click();
    $("img",drag).src=from.currentSrc||from.src;drag.style.borderColor=k?"#1B1B19":"#fff";
    from.style.opacity="0";card(a.x,a.y,a.w,a.h,7,2);drag.classList.add("on");
    var b=R(t),fs=parseFloat(getComputedStyle(t).fontSize),ex=b.x+b.w*.55,ey=b.y+b.h*.6,x0=cx,y0=cy;
    tween(780,function(e){put(x0+(ex-x0)*e,y0+(ey-y0)*e);var w=a.w+(b.w-a.w)*e,h=a.h+(b.h-a.h)*e;
     card(cx-w*.55,cy-h*.6,w,h,7+(fs*.2-7)*e,2+(fs*.045-2)*e)},
     function(){click();drag.classList.remove("on");t.classList.add("in","drop");from.style.opacity="";at(260,next)})})}
  // then goes to "Start a project", presses it and stays beside it
  function last(){move(tx,ty,700,function(){b1.classList.add("press");at(180,function(){b1.classList.remove("press");at(320,finish)})})}
  carry(0,function(){carry(1,last)});
 }
 // after the headline has come up
 setTimeout(start,1300);
})();

/* ---------- leaving the first screen: it stays in place (sticky) while the gallery page slides up over it like a
   sheet; the screen underneath steps back and darkens a little. A first screen taller than the window (phones)
   first scrolls to its end, then stays. ---------- */
(function(){var hero=$(".hg>.hero"),fr=$(".hx-frame"),gal=$("#gallery"),gs=gal&&$(".g-sticky",gal);if(!hero||!fr||!gs)return;
 var inn=$(".hx-in",fr),tk=false;
 function fit(){hero.style.top=Math.min(0,innerHeight-hero.offsetHeight)+"px"}
 function upd(){tk=false;var t=gal.getBoundingClientRect().top,H=innerHeight,q=Math.min(1,Math.max(0,1-t/H));
  gs.classList.toggle("flat",t<=0);
  gs.classList.toggle("lift",t>0&&t<H);
  if(reduce)return;
  var mid=q>0&&q<1;
  inn.style.transform=mid?"translate3d(0,"+(-56*q).toFixed(1)+"px,0) scale("+(1-.035*q).toFixed(4)+")":"";
  fr.style.setProperty("--dim",mid?(.24*q).toFixed(3):"0")}
 function req(){if(!tk){tk=true;requestAnimationFrame(upd)}}
 fit();upd();addEventListener("scroll",req,{passive:true});addEventListener("resize",function(){fit();req()})})();

/* ---------- word / char splitting ---------- */
function splitWords(el,html){el.innerHTML="";var n=0;html.split(" ").filter(Boolean).forEach(function(w,wi){if(wi)el.appendChild(document.createTextNode(" "));var o=document.createElement("span");o.className="fx-w";var i=document.createElement("span");i.textContent=w;i.style.setProperty("--i",n++);o.appendChild(i);el.appendChild(o)})}
var rChars=[],lastLit=-1;
function splitReveal(l){var el=$("#revealText");el.textContent="";rChars=[];
 T[l].reveal.split(" ").forEach(function(w,wi){if(wi)el.appendChild(document.createTextNode(" "));var wd=document.createElement("span");wd.className="fx-wd";Array.from(w).forEach(function(ch){var c=document.createElement("span");c.className="rc";c.textContent=ch;wd.appendChild(c);rChars.push(c)});el.appendChild(wd)});
 if(reduce)rChars.forEach(function(c){c.classList.add("on")});lastLit=-1}

/* ---------- process ---------- */
function renderSteps(l){var ol=$("#steps");ol.innerHTML="";
 T[l].steps.forEach(function(s,i){var li=document.createElement("li");li.className="step rv";
  li.innerHTML='<span class="n"></span><h3></h3><p></p><div class="tags"></div>';
  li.querySelector(".n").textContent=String(i+1).padStart(2,"0");li.querySelector("h3").textContent=s[0];li.querySelector("p").textContent=s[1];
  s[2].forEach(function(t){var sp=document.createElement("span");sp.textContent=t;li.querySelector(".tags").appendChild(sp)});ol.appendChild(li)})}


/* ---------- language ---------- */
var motionBtn=$("#motionBtn");
function setLang(l){
 lang=l;document.documentElement.lang=l;
 $$("[data-i]").forEach(function(e){var v=T[l][e.dataset.i];if(typeof v!=="string")return;if(e.hasAttribute("data-html"))e.innerHTML=v;else e.textContent=v});
 $$('[data-fx="words"]').forEach(function(el){splitWords(el,T[l][el.dataset.i])});
renderSteps(l);splitReveal(l);galleryCaptions(l);
 $$("a[data-demo]").forEach(function(a){a.href=a.href.replace(/\?l=[a-z]+/,"?l="+l)});
 motionBtn.textContent=reduce?T[l].mot_off:T[l].mot_on;
 observeReveal();
}
motionBtn.addEventListener("click",function(){try{localStorage.setItem("dk-motion",reduce?"on":"off")}catch(e){}location.reload()});
/* ---------- copy + contact arrows (work inside sandboxed frames too) ---------- */
var toastEl=$("#toast"),toastT;
function track(name){try{if(window.dkTrack)window.dkTrack(name)}catch(e){}}
$$("a[data-demo]").forEach(function(a){a.addEventListener("click",function(){track("demo_open_"+a.dataset.demo)})});
function toast(msg,warn){$("span",toastEl).textContent=msg;toastEl.classList.toggle("warn",!!warn);toastEl.classList.add("on");clearTimeout(toastT);toastT=setTimeout(function(){toastEl.classList.remove("on")},3200)}
function legacyCopy(v){var ta=document.createElement("textarea"),ok=false,act=document.activeElement;ta.value=v;ta.setAttribute("readonly","");ta.style.cssText="position:fixed;left:0;top:0;width:1px;height:1px;opacity:0;pointer-events:none";document.body.appendChild(ta);ta.select();try{ta.setSelectionRange(0,v.length)}catch(e){}try{ok=document.execCommand("copy")}catch(e){}ta.remove();try{act&&act.focus({preventScroll:true})}catch(e){}return ok}
function copyText(v,done){if(legacyCopy(v)){done(true);return}try{navigator.clipboard.writeText(v).then(function(){done(true)},function(){done(false)})}catch(e){done(false)}}
function selectVal(row){try{var r=document.createRange();r.selectNodeContents($(".val",row));var sel=getSelection();sel.removeAllRanges();sel.addRange(r)}catch(e){}}
$$(".cp").forEach(function(b){b.addEventListener("click",function(){var v=b.dataset.copy,row=b.closest(".way");
 copyText(v,function(ok){if(ok){var tl=$(".cp-t",b)||b;tl.textContent=T[lang].copied;b.classList.add("ok");setTimeout(function(){tl.textContent=T[lang].copy;b.classList.remove("ok")},1600);toast(T[lang].cp_ok+v)}else{selectVal(row);toast(T[lang].cp_fail,true)}})})});
$$(".go").forEach(function(a){a.addEventListener("click",function(){var row=a.closest(".way"),v=$(".cp",row).dataset.copy,mail=a.getAttribute("href").indexOf("mailto:")===0;
 track(mail?"contact_email_click":"contact_phone_click");copyText(v,function(ok){if(ok)toast(mail?T[lang].go_mail:T[lang].go_tel);else{selectVal(row);toast(T[lang].cp_fail,true)}})})});

/* ---------- reveal on scroll + counters ---------- */
var io=("IntersectionObserver" in window&&!reduce)?new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.remove("pre");io.unobserve(e.target);var b=e.target.querySelector("b[data-n]");if(b)countUp(b)}})},{threshold:.15}):null;
function observeReveal(){if(!io)return;$$('[data-fx="words"],.rv').forEach(function(el,k){if(el.dataset.seen)return;el.dataset.seen="1";if(el.getBoundingClientRect().top>innerHeight){el.classList.add("pre");if(el.classList.contains("rv"))el.style.transitionDelay=((k%4)*70)+"ms";io.observe(el)}})}
function countUp(b){var n=+b.dataset.n,t0=performance.now();(function f(t){var p=Math.min(1,(t-t0)/1200),e=1-Math.pow(1-p,3);b.textContent=Math.round(n*e);if(p<1)requestAnimationFrame(f)})(t0)}

/* ---------- angled gallery ---------- */
var G=[
 {src:IMG+"show-cafe.webp",w:900,h:593,v:"v0",x:-30,d:0,z:-120},
 {src:IMG+"show-gym.webp",w:900,h:593,v:"v4",x:27,d:.07,z:90},
 {src:IMG+"show-barber.webp",w:900,h:593,v:"v1",x:-6,d:.16,z:-340},
 {src:IMG+"show-dental.webp",w:900,h:593,v:"v5",x:34,d:.24,z:-40},
 {src:IMG+"show-restaurant.webp",w:900,h:593,v:"v3",x:-35,d:.32,z:130},
 {src:IMG+"show-auto.webp",w:900,h:593,v:"v6",x:16,d:.41,z:-220},
 {src:IMG+"show-salon.webp",w:900,h:593,v:"v2",x:-18,d:.5,z:40},
 {src:IMG+"show-arch.webp",w:900,h:593,v:"v7",x:30,d:.58,z:-160}
];
var gWrap=$("#gCards"),gallerySec=$("#gallery"),gp=0;
G.forEach(function(g){var f=document.createElement("figure");f.className="g-card";f.innerHTML='<img alt="" decoding="async" width="'+g.w+'" height="'+g.h+'" src="'+g.src+'"><figcaption></figcaption>';g.el=f;g.cap=f.querySelector("figcaption");gWrap.appendChild(f)});
function galleryCaptions(l){G.forEach(function(g){g.cap.textContent=T[l].ex+" · "+T[l][g.v]})}
function galleryFrame(){
 var r=gallerySec.getBoundingClientRect();if(r.top>innerHeight||r.bottom<0)return;
 var p=clamp(-r.top/(r.height-innerHeight),0,1);gp+=(p-gp)*.12;if(Math.abs(p-gp)<.0004)gp=p;
 var vw=innerWidth/100,vh=innerHeight/100,narrow=innerWidth<760,cw=gWrap.clientWidth/2,ch=gWrap.clientHeight/2;
 /* the stage arrives as a clean screen with the title only; the first card enters from the bottom edge as soon as
    the stage pins, and the last one is still leaving when the section ends (phones use the first 6 cards) */
 var last=narrow?5:G.length-1,k=.8/G[last].d;
 G.forEach(function(g,gi){
  if(gi>last){g.el.style.visibility="hidden";return}
  var t=gp-g.d*k;if(t<-.2||t>.6){g.el.style.visibility="hidden";return}
  g.el.style.visibility="visible";
  var s=g.x<0?1:-1,x=g.x*(narrow?.55:1)*vw,y=(62-340*t)*vh,w=g.el.offsetWidth,h=g.el.offsetHeight;
  g.el.style.transform=narrow?"translate3d("+(cw+x-w/2)+"px,"+(ch+y-h/2)+"px,0) rotate("+(-s*5)+"deg)":"translate3d("+(cw+x-w/2)+"px,"+(ch+y-h/2)+"px,"+g.z+"px) rotateX(16deg) rotateY("+(s*24)+"deg) rotateZ("+(-s*6)+"deg)";
 });
}
if(reduce){gallerySec.style.height="auto";gallerySec.querySelector(".g-sticky").style.height="auto";gallerySec.querySelector(".g-sticky").style.padding="80px 16px";gWrap.style.display="none"}

/* ---------- scroll loop: header, stacking cards, reveal text ---------- */
var header=$("header.top"),lastY=scrollY,scards=$$(".scard"),sTops=[];
function stackTops(){sTops=scards.map(function(c){return parseFloat(getComputedStyle(c).top)||0})}
stackTops();addEventListener("resize",stackTops);
var revealSec=$(".statement");
function loop(){
 var y=scrollY;
 if(y>lastY+3&&y>240)header.classList.add("hide");else if(y<lastY-3)header.classList.remove("hide");
 header.classList.toggle("clear",y<12);
 lastY=y;
 for(var i=0;i<scards.length;i++){var c=scards[i],r=c.getBoundingClientRect();if(r.bottom<-200||r.top>innerHeight+200)continue;
  if(i<scards.length-1){var nr=scards[i+1].getBoundingClientRect(),tt=clamp(1-(nr.top-sTops[i+1])/c.offsetHeight,0,1);c.style.transform="scale("+(1-.06*tt)+")";c.style.filter="brightness("+(1-.12*tt)+")"}
  var img=c.querySelector(".scard-r img");if(img)img.style.transform="translate3d(0,"+(clamp(r.top/innerHeight,-1,1)*-36)+"px,0) scale(1.06)"}
 var rr=revealSec.getBoundingClientRect();
 if(rr.top<innerHeight&&rr.bottom>0&&rChars.length){var p=clamp((innerHeight*.85-rr.top)/(rr.height+innerHeight*.35),0,1),lit=Math.round(p*rChars.length);
  if(lit!==lastLit){for(var j=0;j<rChars.length;j++)rChars[j].classList.toggle("on",j<lit);lastLit=lit}}
 galleryFrame();
 requestAnimationFrame(loop);
}
if(!reduce)requestAnimationFrame(loop);

/* ---------- custom cursor dot (desktop) ---------- */
(function(){
 if(!finePointer||reduce){$("#cring").hidden=true;return}
 var ring=$("#cring"),x=-100,y=-100,tx=-100,ty=-100;
 addEventListener("pointermove",function(e){tx=e.clientX;ty=e.clientY;ring.classList.add("on");
  ring.classList.toggle("hov",!!(e.target.closest&&e.target.closest("a,button")))});
 document.addEventListener("pointerleave",function(){ring.classList.remove("on")});
 (function f(){x+=(tx-x)*.22;y+=(ty-y)*.22;ring.style.transform="translate3d("+x+"px,"+y+"px,0)";
  requestAnimationFrame(f)})();
})();

/* ---------- footer wordmark fits the width ---------- */
(function(){var wm=$(".wordmark");function fitW(){wm.style.fontSize="100px";var w=wm.getBoundingClientRect().width,cs=getComputedStyle(wm.parentElement),avail=wm.parentElement.clientWidth-parseFloat(cs.paddingLeft)-parseFloat(cs.paddingRight);if(w)wm.style.fontSize=Math.floor(100*avail/w*.995)+"px"}
 fitW();addEventListener("resize",fitW);if(document.fonts&&document.fonts.ready)document.fonts.ready.then(fitW)})();

/* ---------- clock ---------- */
function tick(){try{$("#clock").textContent=new Intl.DateTimeFormat("en-GB",{hour:"2-digit",minute:"2-digit",timeZone:CFG.tz||"Europe/Vilnius"}).format(new Date())}catch(e){}}
tick();setInterval(tick,15000);

/* ---------- smooth scroll ---------- */
var lenis=null;
if(window.Lenis&&!reduce){try{lenis=new window.Lenis({lerp:.09,smoothWheel:true});(function raf(t){lenis.raf(t);requestAnimationFrame(raf)})(performance.now())}catch(e){lenis=null}}
/* ---------- burger menu ---------- */
var burger=$("#burger"),menu=$("#menu"),menuOpen=false;
function setMenu(o){
 menuOpen=o;menu.classList.toggle("open",o);burger.setAttribute("aria-expanded",String(o));burger.setAttribute("aria-label",o?T[lang].close:T[lang].menu);
 if(o){menu.removeAttribute("inert");header.classList.remove("hide")}else menu.setAttribute("inert","");
 document.documentElement.style.overflow=o?"hidden":"";if(lenis){if(o)lenis.stop();else lenis.start()}
}
burger.addEventListener("click",function(){setMenu(!menuOpen)});
$$(".m-list a",menu).forEach(function(a){a.addEventListener("click",function(){setMenu(false)})});
addEventListener("keydown",function(e){if(e.key==="Escape"&&menuOpen){setMenu(false);burger.focus()}});

$$('a[href^="#"]').forEach(function(a){a.addEventListener("click",function(e){var id=a.getAttribute("href"),t=id==="#top"?0:$(id);if(t===null)return;e.preventDefault();if(lenis)lenis.scrollTo(t,{offset:-70});else if(t===0)scrollTo({top:0,behavior:"smooth"});else t.scrollIntoView({behavior:reduce?"auto":"smooth"});if(t!==0){if(!t.hasAttribute("tabindex"))t.setAttribute("tabindex","-1");try{t.focus({preventScroll:true})}catch(err){}}})});
$("#toTop").addEventListener("click",function(){if(lenis)lenis.scrollTo(0);else scrollTo({top:0,behavior:reduce?"auto":"smooth"})});

/* ---------- contact form: sent to contact.php, works without JS too ---------- */
(function(){
 var form=$("#cform");if(!form||!window.fetch||!window.FormData)return;
 var st=$("#fStatus"),btn=$(".btn",form),lbl=$(".f-send",form);
 function say(msg,kind){st.textContent=msg||"";st.className="f-status"+(kind?" "+kind:"")}
 function msgFor(code){var k={ok:"f_ok",invalid:"f_invalid",wait:"f_wait",expired:"f_expired"}[code]||"f_err";return (T[lang][k]||"").replace("{email}",CFG.email||"")}
 form.addEventListener("submit",function(e){
  e.preventDefault();var bad=null;
  ["name","contact","message"].forEach(function(n){var f=form.elements[n],ok=f.value.trim().length>=(n==="message"?5:2);f.setAttribute("aria-invalid",String(!ok));if(!ok&&!bad)bad=f});
  if(bad){say(msgFor("invalid"),"err");bad.focus();return}
  btn.disabled=true;lbl.textContent=T[lang].f_sending;say("");
  fetch(form.action,{method:"POST",body:new FormData(form),headers:{"Accept":"application/json"},credentials:"same-origin"})
   .then(function(r){return r.json().catch(function(){return {ok:false,code:"error"}})})
   .then(function(j){if(j.ok){form.reset();say(msgFor("ok"),"ok");track("contact_form_sent")}else say(msgFor(j.code),"err")})
   .catch(function(){say(msgFor("error"),"err")})
   .then(function(){btn.disabled=false;lbl.textContent=T[lang].f_send});
 });
 $$("input,textarea",form).forEach(function(f){f.addEventListener("input",function(){f.removeAttribute("aria-invalid")})});
 form.addEventListener("reset",function(){$$(".cf-chip",form).forEach(function(c){c.setAttribute("aria-pressed","false")})});
})();
// topic chips: each one adds or removes its topic in "[…] " at the start of the message (works before the fetch above too)
(function(){var form=$("#cform");if(!form)return;var ta=form.elements.message,chips=$$(".cf-chip",form);
 chips.forEach(function(c){c.addEventListener("click",function(){
  c.setAttribute("aria-pressed",String(c.getAttribute("aria-pressed")!=="true"));
  var on=chips.filter(function(x){return x.getAttribute("aria-pressed")==="true"}).map(function(x){return x.textContent.trim()});
  var rest=ta.value.replace(/^\[[^\]\n]*\]\s?/,"");ta.value=(on.length?"["+on.join(", ")+"] ":"")+rest;ta.removeAttribute("aria-invalid")})})})();

setLang(lang);
})();
