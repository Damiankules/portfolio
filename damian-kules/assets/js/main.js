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
var STAR='<svg class="star" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true"><path d="M12 3v18M3 12h18M5.6 5.6l12.8 12.8M18.4 5.6L5.6 18.4"/></svg>';

/* ---------- settings and texts, filled in by PHP (see templates/layout.php) ---------- */
var CFG={};try{CFG=JSON.parse($("#dk-data").textContent)}catch(e){}
var lang=CFG.lang||"en",IMG=CFG.img||"assets/img/",T={};T[lang]=CFG.t||{};
var DEMO=window.DKDemo||{sites:{},themes:[]},V=DEMO.sites,THEMES=DEMO.themes;
var PHOTO=["photo-cafe.webp","photo-barber.webp","photo-salon.webp","photo-restaurant.webp"].map(function(f){return IMG+f});

var vi=0,stage=$("#stage"),frame=$("#frame"),outer=$("#stageOuter");
function setF(k,v){var e=$('[data-f="'+k+'"]',frame);if(e)e.textContent=v}
function fit(){stage.style.transform="scale("+(outer.clientWidth/720)+")"}
fit();if(window.ResizeObserver)new ResizeObserver(fit).observe(outer);else addEventListener("resize",fit);
function applyTheme(i){var t=THEMES[i];["bg","ink","accent","on","card","img"].forEach(function(k){frame.style.setProperty("--site-"+k,t[k])})}
var PARTS={
 nav:function(d){setF("brand",d.brand);setF("n1",d.n[0]);setF("n2",d.n[1]);setF("n3",d.n[2]);setF("nb",d.nb)},
 h1:function(d){setF("h1",d.h1)},sub:function(d){setF("sub",d.sub)},btn:function(d){setF("btn",d.btn)},rate:function(d){setF("rate",d.rate)},
 img:function(d,i){$(".s-img",frame).style.backgroundImage="url("+PHOTO[i]+")"},
 c1:function(d){setF("c1t",d.cards[0][0]);setF("c1d",d.cards[0][1]);setF("c1p",d.cards[0][2])},
 c2:function(d){setF("c2t",d.cards[1][0]);setF("c2d",d.cards[1][1]);setF("c2p",d.cards[1][2])},
 c3:function(d){setF("c3t",d.cards[2][0]);setF("c3d",d.cards[2][1]);setF("c3p",d.cards[2][2])},
 foot:function(d){setF("f1",d.f[0]);setF("f2",d.f[1])}};
function frameName(d){$("#frameName").textContent=d.frame+" · 1440"}
function applyAll(i){var d=V[lang][i];applyTheme(i);for(var k in PARTS)PARTS[k](d,i);frameName(d)}
var CUR=[{name:'<span data-i="who">Client</span>',col:"var(--c-damian)",x:600,y:400},{name:"Claude",col:"var(--c-claude)",x:300,y:40,star:true},{name:"SEO",col:"var(--c-seo)",x:80,y:440},{name:"Design",col:"var(--c-design)",x:660,y:120}];
function arrow(col){return '<svg width="18" height="22" viewBox="0 0 18 22"><path d="M1 1l15 9.5-6.6 1.4L13 20l-3 1.3-3.7-8.2L1 17z" fill="'+col+'" stroke="#fff" stroke-width="1.4" stroke-linejoin="round"/></svg>'}
CUR.forEach(function(c){var el=document.createElement("div");el.className="cursor";el.innerHTML=arrow(c.col)+'<span class="tag" style="background:'+c.col+'">'+(c.star?"✳︎ ":"")+c.name+'<small></small></span>';stage.appendChild(el);c.el=el;c.tag=el.querySelector("small");move(c,c.x,c.y,true)});
function move(c,x,y,now){c.x=x;c.y=y;if(now){c.el.style.transition="none";c.el.style.transform="translate("+x+"px,"+y+"px)";void c.el.offsetWidth;c.el.style.transition=""}else c.el.style.transform="translate("+x+"px,"+y+"px)"}
function center(k){var e=$('[data-k="'+k+'"]',frame);return {x:e.offsetLeft+Math.min(e.offsetWidth*.55,160),y:e.offsetTop+e.offsetHeight*.5,el:e}}
var timers=[];function later(fn,ms){timers.push(setTimeout(fn,ms))}
function clearT(){timers.forEach(clearTimeout);timers=[];$$(".el.sel",frame).forEach(function(e){e.classList.remove("sel")});$$(".caret",frame).forEach(function(c){c.remove()})}
function typeH1(text,cb){var span=$('[data-f="h1"]',frame);span.textContent="";var caret=document.createElement("span");caret.className="caret";span.parentNode.insertBefore(caret,span.nextSibling);var i=0;
 (function step(){span.textContent=text.slice(0,++i);if(i<text.length)later(step,38);else later(function(){caret.remove();cb&&cb()},500)})()}
var ORDER=["theme","nav","h1","img","sub","btn","rate","c1","c2","c3","foot"],WHO={theme:3,nav:0,h1:1,img:3,sub:1,btn:0,rate:2,c1:0,c2:3,c3:0,foot:2};
function markVariant(i){$$(".variants button").forEach(function(b){b.setAttribute("aria-pressed",String(+b.dataset.v===i))})}
function build(i){
 clearT();vi=i;markVariant(i);var d=V[lang][i],t=0;
 ORDER.forEach(function(k){var c=CUR[WHO[k]];
  later(function(){var p=k==="theme"?{x:690,y:20,el:null}:center(k);move(c,p.x,p.y);c.tag.textContent=" · "+T[lang].act[k];
   later(function(){c.el.classList.remove("click");void c.el.offsetWidth;c.el.classList.add("click");
    if(k==="theme"){applyTheme(i);frameName(d);return}
    p.el.classList.add("sel");
    if(k==="h1"){typeH1(d.h1,function(){p.el.classList.remove("sel")})}
    else{PARTS[k](d,i);p.el.classList.remove("pop");void p.el.offsetWidth;p.el.classList.add("pop");later(function(){p.el.classList.remove("sel")},900)}
   },820)},t);
  t+=k==="h1"?650:520});
 later(function(){CUR.forEach(function(c,j){c.tag.textContent="";move(c,[600,120,90,640][j],[400,60,440,250][j])})},t+2600);
 later(function(){build([0,3,1,2][([0,3,1,2].indexOf(i)+1)%4])},t+5200);
}
if(reduce)CUR.forEach(function(c){c.el.hidden=true});

/* ---------- hero: cursors select words like in a design tool ---------- */
var heroStage=$("#heroStage"),heroH1=$("#heroH1"),selbox=$("#selbox"),hcurs=[];
function wrapWords(){var txt=T[lang].h1;heroH1.innerHTML="";txt.split(" ").forEach(function(w,i){if(i)heroH1.appendChild(document.createTextNode(" "));var s=document.createElement("span");s.className="w";s.textContent=w;heroH1.appendChild(s)});fitHero()}
function fitHero(){heroH1.style.fontSize="";var room=heroStage.clientWidth,max=0;$$(".w",heroH1).forEach(function(w){max=Math.max(max,w.getBoundingClientRect().width)});if(max>room&&room>0)heroH1.style.fontSize=(parseFloat(getComputedStyle(heroH1).fontSize)*room/max*.97)+"px"}
addEventListener("resize",function(){if(heroH1.firstChild)fitHero()});
[['<span data-i="who">Client</span>',"#3366FF"],["Claude","#C2512C"]].forEach(function(n,i){var el=document.createElement("div");el.className="hcur";el.innerHTML=arrow(n[1])+'<span class="tag" style="background:'+n[1]+'">'+(i?"✳︎ ":"")+n[0]+'</span>';heroStage.appendChild(el);hcurs.push({el:el,x:0,y:0});el.style.transform="translate("+(i?60:300)+"px,"+(i?-20:240)+"px)"});
var heroTick=0;
function heroStep(){
 var words=$$(".w",heroH1);if(!words.length)return;
 var w=words[(heroTick*3+1)%words.length],c=hcurs[heroTick%2],r=w.getBoundingClientRect(),hr=heroStage.getBoundingClientRect();
 var x=r.left-hr.left,y=r.top-hr.top;
 c.el.style.transform="translate("+(x+r.width*.7)+"px,"+(y+r.height*.65)+"px)";
 setTimeout(function(){var cs=getComputedStyle(heroH1);
  selbox.style.left=(x-6)+"px";selbox.style.top=(y-2)+"px";selbox.style.width=(r.width+12)+"px";selbox.style.height=(r.height+4)+"px";
  selbox.querySelector("span").textContent="H1 · Mona Sans · "+cs.fontWeight+" · "+Math.round(parseFloat(cs.fontSize))+"px";
  selbox.classList.add("on")},900);
 setTimeout(function(){selbox.classList.remove("on")},3300);
 heroTick++;
}
if(!reduce){setTimeout(heroStep,900);setInterval(heroStep,3800)}else hcurs.forEach(function(c){c.el.hidden=true});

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

/* ---------- marquee ---------- */
var mqRows=[{el:$("#mq1"),x:0,dir:1},{el:$("#mq2"),x:0,dir:-1}];
function renderMarquee(l){[T[l].mq1,T[l].mq2].forEach(function(list,k){var el=mqRows[k].el;el.innerHTML="";
 for(var rep=0;rep<6;rep++)list.forEach(function(w){var s=document.createElement("span");s.textContent=w;el.appendChild(s);var d=document.createElement("i");d.innerHTML=STAR;el.appendChild(d)});
 mqRows[k].half=el.scrollWidth/2;mqRows[k].x=0})}

/* ---------- language ---------- */
var motionBtn=$("#motionBtn");
function setLang(l){
 lang=l;document.documentElement.lang=l;
 $$("[data-i]").forEach(function(e){var v=T[l][e.dataset.i];if(typeof v!=="string")return;if(e.hasAttribute("data-html"))e.innerHTML=v;else e.textContent=v});
 $$('[data-fx="words"]').forEach(function(el){splitWords(el,T[l][el.dataset.i])});
 wrapWords();renderSteps(l);renderMarquee(l);splitReveal(l);galleryCaptions(l);
 motionBtn.textContent=reduce?T[l].mot_off:T[l].mot_on;
 applyAll(vi);if(!reduce){clearT();build(vi)}
 observeReveal();
}
$$(".variants button").forEach(function(b){b.addEventListener("click",function(){var i=+b.dataset.v;if(reduce){vi=i;applyAll(i);markVariant(i)}else build(i)})});
motionBtn.addEventListener("click",function(){try{localStorage.setItem("dk-motion",reduce?"on":"off")}catch(e){}location.reload()});
/* ---------- copy + contact arrows (work inside sandboxed frames too) ---------- */
var toastEl=$("#toast"),toastT;
function track(name){try{if(window.dkTrack)window.dkTrack(name)}catch(e){}}
function toast(msg,warn){$("span",toastEl).textContent=msg;toastEl.classList.toggle("warn",!!warn);toastEl.classList.add("on");clearTimeout(toastT);toastT=setTimeout(function(){toastEl.classList.remove("on")},3200)}
function legacyCopy(v){var ta=document.createElement("textarea"),ok=false,act=document.activeElement;ta.value=v;ta.setAttribute("readonly","");ta.style.cssText="position:fixed;left:0;top:0;width:1px;height:1px;opacity:0;pointer-events:none";document.body.appendChild(ta);ta.select();try{ta.setSelectionRange(0,v.length)}catch(e){}try{ok=document.execCommand("copy")}catch(e){}ta.remove();try{act&&act.focus({preventScroll:true})}catch(e){}return ok}
function copyText(v,done){if(legacyCopy(v)){done(true);return}try{navigator.clipboard.writeText(v).then(function(){done(true)},function(){done(false)})}catch(e){done(false)}}
function selectVal(row){try{var r=document.createRange();r.selectNodeContents($(".val",row));var sel=getSelection();sel.removeAllRanges();sel.addRange(r)}catch(e){}}
$$(".cp").forEach(function(b){b.addEventListener("click",function(){var v=b.dataset.copy,row=b.closest(".way");
 copyText(v,function(ok){if(ok){b.textContent=T[lang].copied;setTimeout(function(){b.textContent=T[lang].copy},1600);toast(T[lang].cp_ok+v)}else{selectVal(row);toast(T[lang].cp_fail,true)}})})});
$$(".go").forEach(function(a){a.addEventListener("click",function(){var row=a.closest(".way"),v=$(".cp",row).dataset.copy,mail=a.getAttribute("href").indexOf("mailto:")===0;
 track(mail?"contact_email_click":"contact_phone_click");copyText(v,function(ok){if(ok)toast(mail?T[lang].go_mail:T[lang].go_tel);else{selectVal(row);toast(T[lang].cp_fail,true)}})})});

/* ---------- reveal on scroll + counters ---------- */
var io=("IntersectionObserver" in window&&!reduce)?new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.remove("pre");io.unobserve(e.target);var b=e.target.querySelector("b[data-n]");if(b)countUp(b)}})},{threshold:.15}):null;
function observeReveal(){if(!io)return;$$('[data-fx="words"],.rv').forEach(function(el,k){if(el.dataset.seen)return;el.dataset.seen="1";if(el.getBoundingClientRect().top>innerHeight){el.classList.add("pre");if(el.classList.contains("rv"))el.style.transitionDelay=((k%4)*70)+"ms";io.observe(el)}})}
function countUp(b){var n=+b.dataset.n,t0=performance.now();(function f(t){var p=Math.min(1,(t-t0)/1200),e=1-Math.pow(1-p,3);b.textContent=Math.round(n*e);if(p<1)requestAnimationFrame(f)})(t0)}

/* ---------- angled gallery ---------- */
var G=[
 {src:IMG+"mock-cafe.webp",w:900,h:588,v:"v0",x:-30,d:0,z:-120},
 {src:IMG+"crop-restaurant.webp",w:520,h:350,v:"v3",x:27,d:.07,z:90},
 {src:IMG+"mock-barber.webp",w:900,h:588,v:"v1",x:-6,d:.16,z:-340},
 {src:IMG+"crop-salon.webp",w:520,h:337,v:"v2",x:34,d:.24,z:-40},
 {src:IMG+"mock-restaurant.webp",w:900,h:588,v:"v3",x:-35,d:.32,z:130},
 {src:IMG+"crop-cafe.webp",w:520,h:350,v:"v0",x:16,d:.41,z:-220},
 {src:IMG+"mock-salon.webp",w:900,h:588,v:"v2",x:-18,d:.5,z:40},
 {src:IMG+"crop-barber.webp",w:520,h:337,v:"v1",x:30,d:.58,z:-160}
];
var gWrap=$("#gCards"),gallerySec=$("#gallery"),gp=0;
G.forEach(function(g){var f=document.createElement("figure");f.className="g-card";f.innerHTML='<img alt="" decoding="async" width="'+g.w+'" height="'+g.h+'" src="'+g.src+'"><figcaption></figcaption>';g.el=f;g.cap=f.querySelector("figcaption");gWrap.appendChild(f)});
function galleryCaptions(l){G.forEach(function(g){g.cap.textContent=T[l].ex+" · "+T[l][g.v]})}
function galleryFrame(){
 var r=gallerySec.getBoundingClientRect();if(r.top>innerHeight||r.bottom<0)return;
 var p=clamp(-r.top/(r.height-innerHeight),0,1);gp+=(p-gp)*.12;if(Math.abs(p-gp)<.0004)gp=p;
 var vw=innerWidth/100,vh=innerHeight/100,narrow=innerWidth<760,cw=gWrap.clientWidth/2,ch=gWrap.clientHeight/2;
 G.forEach(function(g,gi){
  if(narrow&&gi>5){g.el.style.visibility="hidden";return}
  var q=(gp-g.d)/.5;if(q<-.25||q>1.25){g.el.style.visibility="hidden";return}
  g.el.style.visibility="visible";
  var s=g.x<0?1:-1,x=g.x*(narrow?.55:1)*vw,y=(80-170*q)*vh,w=g.el.offsetWidth,h=g.el.offsetHeight;
  g.el.style.transform=narrow?"translate3d("+(cw+x-w/2)+"px,"+(ch+y-h/2)+"px,0) rotate("+(-s*5)+"deg)":"translate3d("+(cw+x-w/2)+"px,"+(ch+y-h/2)+"px,"+g.z+"px) rotateX(16deg) rotateY("+(s*24)+"deg) rotateZ("+(-s*6)+"deg)";
 });
}
if(reduce){gallerySec.style.height="auto";gallerySec.querySelector(".g-sticky").style.height="auto";gallerySec.querySelector(".g-sticky").style.padding="80px 16px";gWrap.style.display="none"}

/* ---------- scroll loop: header, marquee, stacking cards, reveal text ---------- */
var header=$("header.top"),lastY=scrollY,scards=$$(".scard"),sTops=[];
function stackTops(){sTops=scards.map(function(c){return parseFloat(getComputedStyle(c).top)||0})}
stackTops();addEventListener("resize",function(){stackTops();mqRows.forEach(function(r){r.half=r.el.scrollWidth/2})});
var revealSec=$(".statement");
function loop(){
 var y=scrollY,vel=y-lastY;
 if(y>lastY+3&&y>240)header.classList.add("hide");else if(y<lastY-3)header.classList.remove("hide");
 lastY=y;
 var dirSign=vel<0?-1:1,speed=.7+Math.min(Math.abs(vel)*.35,14);
 mqRows.forEach(function(r){if(!r.half)return;r.x-=speed*r.dir*dirSign;if(r.x<-r.half)r.x+=r.half;if(r.x>0)r.x-=r.half;r.el.style.transform="translate3d("+r.x+"px,0,0)"});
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

/* ---------- lens grid (ink dots on paper) ---------- */
(function(){
 var tile=$("#lensTile"),cv=$("#lens"),ctx=cv.getContext("2d"),W=0,H=0,mode="lens",inside=false,run=true,pos={x:0,y:0},tgt={x:0,y:0};
 function size(){var dpr=Math.min(2,devicePixelRatio||1);W=tile.clientWidth;H=tile.clientHeight;cv.width=W*dpr;cv.height=H*dpr;ctx.setTransform(dpr,0,0,dpr,0,0);if(!pos.x){pos.x=tgt.x=W*.35;pos.y=tgt.y=H*.5}draw()}
 function local(e){var r=tile.getBoundingClientRect();tgt.x=e.clientX-r.left;tgt.y=e.clientY-r.top}
 tile.addEventListener("pointermove",function(e){inside=true;local(e);if(reduce){pos.x=tgt.x;pos.y=tgt.y;draw()}});
 tile.addEventListener("pointerdown",function(e){inside=true;local(e)});
 tile.addEventListener("pointerleave",function(){inside=false});
 $$(".lens-ui button").forEach(function(b){b.addEventListener("click",function(){mode=b.dataset.m;$$(".lens-ui button").forEach(function(x){x.setAttribute("aria-pressed",String(x===b))});draw()})});
 function draw(){if(!W)return;ctx.clearRect(0,0,W,H);
  var gap=W<640?22:28,R=Math.max(110,Math.min(240,Math.min(W,H)*.42)),cols=Math.ceil(W/gap)+2,rows=Math.ceil(H/gap)+2,P=[],r,c;
  for(r=0;r<rows;r++){P[r]=[];for(c=0;c<cols;c++){var x=(c-.5)*gap,y=(r-.5)*gap,dx=x-pos.x,dy=y-pos.y,d=Math.sqrt(dx*dx+dy*dy),f=d<R?1-(d*d)/(R*R):0,nx=x,ny=y,s=1.2;
   if(f>0){if(mode==="lens"){var k=1+f*.6;nx=pos.x+dx*k;ny=pos.y+dy*k;s=1.2+f*f*4.2}else{var a=f*f*2.2,ca=Math.cos(a),sa=Math.sin(a);nx=pos.x+dx*ca-dy*sa;ny=pos.y+dx*sa+dy*ca;s=1.2+f*2.2}}
   P[r][c]=[nx,ny,s,f]}}
  ctx.strokeStyle="rgba(18,18,17,.08)";ctx.lineWidth=1;ctx.beginPath();
  for(r=0;r<rows;r++){ctx.moveTo(P[r][0][0],P[r][0][1]);for(c=1;c<cols;c++)ctx.lineTo(P[r][c][0],P[r][c][1])}
  for(c=0;c<cols;c++){ctx.moveTo(P[0][c][0],P[0][c][1]);for(r=1;r<rows;r++)ctx.lineTo(P[r][c][0],P[r][c][1])}
  ctx.stroke();
  ctx.fillStyle="rgba(18,18,17,.28)";ctx.beginPath();for(r=0;r<rows;r++)for(c=0;c<cols;c++){var p=P[r][c];if(p[3]>0)continue;ctx.moveTo(p[0]+p[2],p[1]);ctx.arc(p[0],p[1],p[2],0,6.2832)}ctx.fill();
  ctx.fillStyle="#FF6B2D";ctx.beginPath();for(r=0;r<rows;r++)for(c=0;c<cols;c++){var q=P[r][c];if(!(q[3]>.55))continue;ctx.moveTo(q[0]+q[2],q[1]);ctx.arc(q[0],q[1],q[2],0,6.2832)}ctx.fill();
  ctx.fillStyle="#121211";ctx.beginPath();for(r=0;r<rows;r++)for(c=0;c<cols;c++){var u=P[r][c];if(!(u[3]>0&&u[3]<=.55))continue;ctx.moveTo(u[0]+u[2],u[1]);ctx.arc(u[0],u[1],u[2],0,6.2832)}ctx.fill();
 }
 size();if(window.ResizeObserver)new ResizeObserver(size).observe(tile);
 if(reduce)return;
 function lp(t){if(!inside){tgt.x=W*(.5+.34*Math.sin(t*.00045));tgt.y=H*(.5+.25*Math.sin(t*.0007+1.3))}pos.x+=(tgt.x-pos.x)*.09;pos.y+=(tgt.y-pos.y)*.09;draw();if(run)requestAnimationFrame(lp)}
 if("IntersectionObserver" in window)new IntersectionObserver(function(es){var was=run;run=es[0].isIntersecting;if(run&&!was)requestAnimationFrame(lp)}).observe(tile);
 requestAnimationFrame(lp);
})();

/* ---------- inspect mode + cursor (desktop) ---------- */
(function(){
 if(!finePointer||reduce){$("#cring").hidden=true;return}
 var box=$("#inspBox"),tag=$("#inspTag"),ring=$("#cring"),x=-100,y=-100,tx=-100,ty=-100,cur=null;
 var SEL="h1,h2,h3,.hero-row p,.scard p,.step p,.about p,.contact .intro,.way .val,.stat b,.btn,.logo";
 addEventListener("pointermove",function(e){tx=e.clientX;ty=e.clientY;ring.classList.add("on");
  var el=e.target.closest&&e.target.closest(SEL);
  if(el&&!el.closest(".frame")){cur=el;var cs=getComputedStyle(el),fam=cs.fontFamily.split(",")[0].replace(/"/g,"");
   tag.textContent=el.tagName.replace(/^(SPAN|DIV|A|B)$/,"TEXT")+" · "+fam+" · "+cs.fontWeight+" · "+Math.round(parseFloat(cs.fontSize))+"/"+Math.round(parseFloat(cs.lineHeight)||parseFloat(cs.fontSize)*1.2);
   document.body.classList.add("insp-on")}else{cur=null;document.body.classList.remove("insp-on")}
  ring.classList.toggle("hov",!!(e.target.closest&&e.target.closest("a,button")))});
 document.addEventListener("pointerleave",function(){ring.classList.remove("on");document.body.classList.remove("insp-on")});
 (function f(){x+=(tx-x)*.22;y+=(ty-y)*.22;ring.style.transform="translate3d("+x+"px,"+y+"px,0)";
  if(cur){var r=cur.getBoundingClientRect();box.style.left=r.left+"px";box.style.top=r.top+"px";box.style.width=r.width+"px";box.style.height=r.height+"px";tag.style.left=Math.max(8,r.left)+"px";tag.style.top=Math.max(8,r.top-24)+"px"}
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
})();

applyAll(0);setLang(lang);
})();
