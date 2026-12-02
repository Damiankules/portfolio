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

/* ---------- hero: the D.K. logo fills the frame; smoke drifts up its side and swirls after the cursor (WebGL, drawn here) ---------- */
(function(){
 var fr=$(".hx-frame");if(!fr)return;
 var lg=$(".hx-logo",fr);
 function fit(){lg.style.fontSize="100px";var w=lg.getBoundingClientRect().width,av=lg.parentElement.clientWidth,h=fr.clientHeight;
  if(w&&av)lg.style.fontSize=Math.min(100*av/w*.95,h*(innerWidth<640?.34:.6))+"px"}
 fit();addEventListener("resize",fit);if(document.fonts&&document.fonts.ready)document.fonts.ready.then(fit);
 var cv=$(".hx-cv",fr),gl=null;try{gl=cv.getContext("webgl",{alpha:false,antialias:false,depth:false})}catch(e){}if(!gl)return;
 var FS=[
  "precision mediump float;uniform vec2 r;uniform float t;uniform vec3 mp[12];",
  "float h(vec2 p){return fract(sin(dot(p,vec2(127.1,311.7)))*43758.5453);}",
  "float n(vec2 p){vec2 i=floor(p),f=fract(p);f=f*f*(3.-2.*f);return mix(mix(h(i),h(i+vec2(1.,0.)),f.x),mix(h(i+vec2(0.,1.)),h(i+vec2(1.,1.)),f.x),f.y);}",
  "float fbm(vec2 p){float v=0.,a=.5;for(int i=0;i<5;i++){v+=a*n(p);p=mat2(1.6,1.2,-1.2,1.6)*p;a*=.5;}return v;}",
  "void main(){",
  " vec2 uv=gl_FragCoord.xy/r;float asp=r.x/r.y;vec2 P=vec2(uv.x*asp,uv.y);float add=0.;",
  " for(int i=0;i<12;i++){vec3 m=mp[i];vec2 dv=P-m.xy;float g=m.z*exp(-dot(dv,dv)/.012);",   // each point of the cursor's path twists the smoke around it
  "  float a=g*2.1;dv=mat2(cos(a),-sin(a),sin(a),cos(a))*dv;P=m.xy+dv;add+=g;}",
  " vec2 p=P*2.3;",
  " float T=t*.075;vec2 fl=vec2(T*.4,-T*2.);",                       // features rise and lean left
  " vec2 q=vec2(fbm(p+fl),fbm(p+vec2(5.2,1.3)+fl*1.1));",
  " vec2 s=vec2(fbm(p+3.2*q+vec2(1.7,9.2)+fl*1.3),fbm(p+3.2*q+vec2(8.3,2.8)+fl*.9));",
  " float f=fbm(p+3.4*s+fl*.5);",
  " float y=uv.y,side=asp>1.?.8:.72;",                               // one plume, low on the right, leaning left as it climbs
  " float x0=mix(side,side-.24,y)+.04*sin(y*4.-t*.2)+.09*(s.x-.5);",
  " float w=.045+.17*y;",
  " float m=exp(-pow((uv.x-x0)/w,2.))*smoothstep(-.05,.25,y)*(1.-.6*smoothstep(.75,1.05,y));",
  " float pres=smoothstep(.35,.7,fbm(p*.7+vec2(3.1,7.7)+fl*.6));",     // breaks it into drifting patches
  " float rg=1.-abs(f*2.-1.);",
  " float d=mix(pow(rg,9.),smoothstep(.45,.9,f)*.6,smoothstep(.2,.9,y))*m*(.35+.65*pres);",  // thin strands low, soft haze higher up
  " d+=min(add,1.)*(pow(rg,5.)*.6+smoothstep(.4,.9,f)*.3);",              // and stirs up a trail of smoke behind it
  " d=clamp(d*(asp>1.?1.7:2.6),0.,.85);",
  " vec3 c=mix(vec3(.62,.62,.6),vec3(1.,.98,.95),smoothstep(.55,1.,f));",
  " c=mix(c,vec3(1.,.48,.2),pow(1.-y,5.)*.55);",                       // a faint warm glow where it starts
  " gl_FragColor=vec4(c*d,1.);}"
 ].join("\n");
 function sh(k,src){var o=gl.createShader(k);gl.shaderSource(o,src);gl.compileShader(o);return o}
 var pr=gl.createProgram();gl.attachShader(pr,sh(gl.VERTEX_SHADER,"attribute vec2 a;void main(){gl_Position=vec4(a,0.,1.);}"));gl.attachShader(pr,sh(gl.FRAGMENT_SHADER,FS));gl.linkProgram(pr);
 if(!gl.getProgramParameter(pr,gl.LINK_STATUS))return;
 gl.useProgram(pr);gl.bindBuffer(gl.ARRAY_BUFFER,gl.createBuffer());gl.bufferData(gl.ARRAY_BUFFER,new Float32Array([-1,-1,3,-1,-1,3]),gl.STATIC_DRAW);
 var al=gl.getAttribLocation(pr,"a");gl.enableVertexAttribArray(al);gl.vertexAttribPointer(al,2,gl.FLOAT,false,0,0);
 var ur=gl.getUniformLocation(pr,"r"),ut=gl.getUniformLocation(pr,"t"),Q=Math.min(window.devicePixelRatio||1,2)*.5,tt=14,vis=true;
 function size(){var r=fr.getBoundingClientRect();cv.width=Math.max(2,Math.round(r.width*Q));cv.height=Math.max(2,Math.round(r.height*Q));gl.viewport(0,0,cv.width,cv.height)}
 function draw(){gl.uniform2f(ur,cv.width,cv.height);gl.uniform1f(ut,tt);gl.drawArrays(gl.TRIANGLES,0,3)}
 size();draw();fr.classList.add("gl");addEventListener("resize",function(){size();draw()});
 if(reduce)return;
 if("IntersectionObserver" in window)new IntersectionObserver(function(es){vis=es[0].isIntersecting}).observe(fr);
 // the cursor's path: the last 12 points (x, y in frame heights from the bottom left, strength)
 var N=12,pts=[],MP=new Float32Array(N*3),ump=gl.getUniformLocation(pr,"mp"),pk=0,lx=-9,ly=-9;
 for(var i=0;i<N;i++)pts.push({x:-9,y:-9,s:0});
 fr.addEventListener("pointermove",function(e){var r=fr.getBoundingClientRect(),x=(e.clientX-r.left)/r.height,y=1-(e.clientY-r.top)/r.height;
  if(Math.abs(x-lx)+Math.abs(y-ly)<.03)return;lx=x;ly=y;var o=pts[pk];o.x=x;o.y=y;o.s=1;pk=(pk+1)%N});
 var last=performance.now();
 function loop(now){var dt=Math.min(.1,(now-last)/1000);last=now;
  if(vis&&!document.hidden){tt+=dt;
   for(var i=0;i<N;i++){var o=pts[i];o.s*=Math.exp(-dt*.8);o.y+=dt*.05;MP[i*3]=o.x;MP[i*3+1]=o.y;MP[i*3+2]=o.s}  // fades and rises like the rest
   gl.uniform3fv(ump,MP);draw()}
  requestAnimationFrame(loop)}
 requestAnimationFrame(loop);
})();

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
 for(var rep=0;rep<6;rep++)list.forEach(function(w){var s=document.createElement("span");s.textContent=w;el.appendChild(s);el.appendChild(document.createElement("i"))});
 mqRows[k].half=el.scrollWidth/2;mqRows[k].x=0})}

/* ---------- language ---------- */
var motionBtn=$("#motionBtn");
function setLang(l){
 lang=l;document.documentElement.lang=l;
 $$("[data-i]").forEach(function(e){var v=T[l][e.dataset.i];if(typeof v!=="string")return;if(e.hasAttribute("data-html"))e.innerHTML=v;else e.textContent=v});
 $$('[data-fx="words"]').forEach(function(el){splitWords(el,T[l][el.dataset.i])});
 renderSteps(l);renderMarquee(l);splitReveal(l);galleryCaptions(l);
 motionBtn.textContent=reduce?T[l].mot_off:T[l].mot_on;
 observeReveal();
}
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

/* ---------- header: light on dark while over the black first screen ---------- */
(function(){var hf=$(".hx-frame");if(!hf)return;
 function topDark(){document.documentElement.classList.toggle("top-dark",hf.getBoundingClientRect().bottom>40)}
 topDark();addEventListener("scroll",topDark,{passive:true});addEventListener("resize",topDark)})();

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
})();

setLang(lang);
})();
