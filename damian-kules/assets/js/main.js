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

/* ---------- hero: the D.K. logo fills the frame; smoke from a small fluid simulation (WebGL2)
   rises up its side on its own, curls and thins out, and the cursor pushes it around ---------- */
(function(){
 var fr=$(".hx-frame");if(!fr)return;
 var lg=$(".hx-logo",fr);
 // the big type: as wide as the page allows, two lines, and never taller than about half the screen
 function fit(){lg.style.fontSize="100px";lg.style.maxWidth="none";var w=lg.getBoundingClientRect().width,av=lg.parentElement.clientWidth-parseFloat(getComputedStyle(lg.parentElement).paddingLeft)-parseFloat(getComputedStyle(lg.parentElement).paddingRight),h=fr.clientHeight;
  lg.style.maxWidth="";if(w&&av)lg.style.fontSize=Math.min(100*av/w*.97,h*(innerWidth<640?.2:.235))+"px"}
 fit();addEventListener("resize",fit);fr.addEventListener("hxfit",fit);if(document.fonts&&document.fonts.ready)document.fonts.ready.then(fit);

 var cv=$(".hx-cv",fr),gl=null;
 try{gl=cv.getContext("webgl2",{alpha:false,depth:false,stencil:false,antialias:false})}catch(e){}
 if(!gl||!gl.getExtension("EXT_color_buffer_float"))return;   // no smoke: the frame stays plain black
 var CURL=30,UP=260,WIND=30,VDIS=.25,DDIS=.62,ITER=20,phone=innerWidth<640;
 var VS="#version 300 es\nin vec2 a;out vec2 u,uL,uR,uT,uB;uniform vec2 tx;void main(){u=a*.5+.5;uL=u-vec2(tx.x,0.);uR=u+vec2(tx.x,0.);uT=u+vec2(0.,tx.y);uB=u-vec2(0.,tx.y);gl_Position=vec4(a,0.,1.);}";
 var HEAD="#version 300 es\nprecision highp float;precision highp sampler2D;in vec2 u,uL,uR,uT,uB;out vec4 o;\n";
 var SRC={
  splat:"uniform sampler2D T;uniform float ar,rad;uniform vec2 pt;uniform vec3 col;void main(){vec2 p=u-pt;p.x*=ar;o=vec4(texture(T,u).xyz+exp(-dot(p,p)/rad)*col,1.);}",
  adv:"uniform sampler2D V,S;uniform vec2 tx;uniform float dt,dis;void main(){vec2 c=u-dt*texture(V,u).xy*tx;o=texture(S,c)/(1.+dis*dt);}",
  div:"uniform sampler2D V;void main(){float L=texture(V,uL).x,R=texture(V,uR).x,Tp=texture(V,uT).y,B=texture(V,uB).y;vec2 C=texture(V,u).xy;if(uL.x<0.)L=-C.x;if(uR.x>1.)R=-C.x;if(uT.y>1.)Tp=-C.y;if(uB.y<0.)B=-C.y;o=vec4(.5*(R-L+Tp-B),0.,0.,1.);}",
  curl:"uniform sampler2D V;void main(){o=vec4(.5*(texture(V,uR).y-texture(V,uL).y-texture(V,uT).x+texture(V,uB).x),0.,0.,1.);}",
  vort:"uniform sampler2D V,C;uniform float k,dt;void main(){float L=texture(C,uL).x,R=texture(C,uR).x,Tp=texture(C,uT).x,B=texture(C,uB).x,c=texture(C,u).x;vec2 f=.5*vec2(abs(Tp)-abs(B),abs(R)-abs(L));f/=length(f)+1e-4;f*=k*c;f.y*=-1.;o=vec4(clamp(texture(V,u).xy+f*dt,-1000.,1000.),0.,1.);}",
  buoy:"uniform sampler2D V,D;uniform float dt,up,wind;void main(){float d=min(dot(texture(D,u).rgb,vec3(.333)),1.5);o=vec4(texture(V,u).xy+dt*d*vec2(-wind,up),0.,1.);}",
  pres:"uniform sampler2D P,Dv;void main(){o=vec4((texture(P,uL).x+texture(P,uR).x+texture(P,uB).x+texture(P,uT).x-texture(Dv,u).x)*.25,0.,0.,1.);}",
  grad:"uniform sampler2D P,V;void main(){o=vec4(texture(V,u).xy-vec2(texture(P,uR).x-texture(P,uL).x,texture(P,uT).x-texture(P,uB).x),0.,1.);}",
  clr:"uniform sampler2D T;uniform float k;void main(){o=k*texture(T,u);}",
  show:"uniform sampler2D D;void main(){vec3 c=texture(D,u).rgb;c=c/(1.+c*.5);o=vec4(c*1.5,1.);}"   // soft roll-off so thick smoke never turns flat white
 };
 function sh(k,src){var o=gl.createShader(k);gl.shaderSource(o,src);gl.compileShader(o);if(!gl.getShaderParameter(o,gl.COMPILE_STATUS))throw new Error(gl.getShaderInfoLog(o));return o}
 var P={};
 try{var vs=sh(gl.VERTEX_SHADER,VS);
  Object.keys(SRC).forEach(function(n){var q=gl.createProgram();gl.attachShader(q,vs);gl.attachShader(q,sh(gl.FRAGMENT_SHADER,HEAD+SRC[n]));gl.bindAttribLocation(q,0,"a");gl.linkProgram(q);
   if(!gl.getProgramParameter(q,gl.LINK_STATUS))throw new Error(gl.getProgramInfoLog(q));
   var U={},nu=gl.getProgramParameter(q,gl.ACTIVE_UNIFORMS);for(var i=0;i<nu;i++){var nm=gl.getActiveUniform(q,i).name;U[nm]=gl.getUniformLocation(q,nm)}P[n]={p:q,u:U}})}
 catch(e){return}
 gl.bindBuffer(gl.ARRAY_BUFFER,gl.createBuffer());gl.bufferData(gl.ARRAY_BUFFER,new Float32Array([-1,-1,3,-1,-1,3]),gl.STATIC_DRAW);
 gl.enableVertexAttribArray(0);gl.vertexAttribPointer(0,2,gl.FLOAT,false,0,0);

 function fbo(w,h,ifmt,fmt,filt){var t=gl.createTexture();gl.activeTexture(gl.TEXTURE0);gl.bindTexture(gl.TEXTURE_2D,t);
  gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MIN_FILTER,filt);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MAG_FILTER,filt);
  gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_WRAP_S,gl.CLAMP_TO_EDGE);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_WRAP_T,gl.CLAMP_TO_EDGE);
  gl.texImage2D(gl.TEXTURE_2D,0,ifmt,w,h,0,fmt,gl.HALF_FLOAT,null);
  var f=gl.createFramebuffer();gl.bindFramebuffer(gl.FRAMEBUFFER,f);gl.framebufferTexture2D(gl.FRAMEBUFFER,gl.COLOR_ATTACHMENT0,gl.TEXTURE_2D,t,0);
  gl.viewport(0,0,w,h);gl.clearColor(0,0,0,1);gl.clear(gl.COLOR_BUFFER_BIT);
  return {t:t,f:f,w:w,h:h,tx:[1/w,1/h]}}
 function dbl(w,h,i,f,fl){return {r:fbo(w,h,i,f,fl),w:fbo(w,h,i,f,fl),swap:function(){var x=this.r;this.r=this.w;this.w=x}}}
 function grid(n){var ar=cv.width/cv.height;return ar>1?[Math.round(n*ar),n]:[n,Math.round(n/ar)]}
 var vel,dye,dv,cu,pr,ok=false;
 function init(){
  var r=fr.getBoundingClientRect(),q=Math.min(window.devicePixelRatio||1,1.5);
  cv.width=Math.max(2,Math.round(r.width*q));cv.height=Math.max(2,Math.round(r.height*q));
  var s=grid(128),d=grid(phone?384:640);
  vel=dbl(s[0],s[1],gl.RG16F,gl.RG,gl.LINEAR);dye=dbl(d[0],d[1],gl.RGBA16F,gl.RGBA,gl.LINEAR);
  pr=dbl(s[0],s[1],gl.R16F,gl.RED,gl.NEAREST);dv=fbo(s[0],s[1],gl.R16F,gl.RED,gl.NEAREST);cu=fbo(s[0],s[1],gl.R16F,gl.RED,gl.NEAREST);
  ok=gl.checkFramebufferStatus(gl.FRAMEBUFFER)===gl.FRAMEBUFFER_COMPLETE}
 function blit(t){if(t){gl.bindFramebuffer(gl.FRAMEBUFFER,t.f);gl.viewport(0,0,t.w,t.h)}else{gl.bindFramebuffer(gl.FRAMEBUFFER,null);gl.viewport(0,0,cv.width,cv.height)}gl.drawArrays(gl.TRIANGLES,0,3)}
 function use(n){gl.useProgram(P[n].p);return P[n].u}
 function tex(loc,unit,t){gl.activeTexture(gl.TEXTURE0+unit);gl.bindTexture(gl.TEXTURE_2D,t.t);gl.uniform1i(loc,unit)}
 function splat(x,y,dx,dy,c,rad){var u=use("splat");gl.uniform1f(u.ar,cv.width/cv.height);gl.uniform2f(u.pt,x,y);gl.uniform1f(u.rad,rad);
  tex(u.T,0,vel.r);gl.uniform3f(u.col,dx,dy,0);blit(vel.w);vel.swap();
  if(c){tex(u.T,0,dye.r);gl.uniform3f(u.col,c[0],c[1],c[2]);blit(dye.w);dye.swap()}}
 function step(dt){var tx=vel.r.tx,u;
  u=use("curl");gl.uniform2fv(u.tx,tx);tex(u.V,0,vel.r);blit(cu);
  u=use("vort");gl.uniform2fv(u.tx,tx);tex(u.V,0,vel.r);tex(u.C,1,cu);gl.uniform1f(u.k,CURL);gl.uniform1f(u.dt,dt);blit(vel.w);vel.swap();
  u=use("buoy");tex(u.V,0,vel.r);tex(u.D,1,dye.r);gl.uniform1f(u.dt,dt);gl.uniform1f(u.up,UP);gl.uniform1f(u.wind,WIND);blit(vel.w);vel.swap();
  u=use("div");gl.uniform2fv(u.tx,tx);tex(u.V,0,vel.r);blit(dv);
  u=use("clr");tex(u.T,0,pr.r);gl.uniform1f(u.k,.8);blit(pr.w);pr.swap();
  u=use("pres");gl.uniform2fv(u.tx,tx);tex(u.Dv,1,dv);for(var i=0;i<ITER;i++){tex(u.P,0,pr.r);blit(pr.w);pr.swap()}
  u=use("grad");gl.uniform2fv(u.tx,tx);tex(u.P,0,pr.r);tex(u.V,1,vel.r);blit(vel.w);vel.swap();
  u=use("adv");gl.uniform2fv(u.tx,tx);gl.uniform1f(u.dt,dt);
  tex(u.V,0,vel.r);tex(u.S,1,vel.r);gl.uniform1f(u.dis,VDIS);blit(vel.w);vel.swap();
  tex(u.V,0,vel.r);tex(u.S,1,dye.r);gl.uniform1f(u.dis,DDIS);blit(dye.w);dye.swap()}
 function show(){var u=use("show");tex(u.D,0,dye.r);blit(null)}
 // three sources, each puffing on its own rhythm: below the lower right corner, the right edge, and a weaker one lower left
 // (x, y, push x, push y, strength, phase); x and y are shares of the frame from its lower left corner
 var t=0,SRC=[[phone?.8:.84,-.01,-20,420,1,0],[1.01,phone?.42:.5,-380,90,.75,2.1],[phone?.1:.06,-.01,40,380,.55,4.2]];
 function emit(dt){SRC.forEach(function(e){var ph=t+e[5],puff=e[4]*(.6+.4*Math.sin(ph*1.7)*Math.sin(ph*.6+1)),sw=.02*Math.sin(ph*.7);
  splat(e[0]+(e[1]<0?sw:0),e[1]+(e[1]<0?0:sw),(e[2]+50*Math.sin(ph*1.3))*dt*8*puff,(e[3]+40*Math.sin(ph*1.1))*dt*8*puff,[1.9*dt*puff,1.82*dt*puff,1.68*dt*puff],.0008)})}
 var queue=[];
 function run(dt){t+=dt;emit(dt);while(queue.length){var m=queue.shift();splat(m[0],m[1],m[2],m[3],[.08,.08,.075],.0013)}step(dt)}

 init();if(!ok)return;
 for(var i=0;i<(reduce?240:30);i++)run(1/60);   // with the intro, the smoke builds up behind it while the page is drawn
 show();fr.classList.add("gl");
 var rt;addEventListener("resize",function(){clearTimeout(rt);rt=setTimeout(function(){init();for(var i=0;i<90;i++)run(1/60);show()},200)});
 if(reduce)return;
 var vis=true;if("IntersectionObserver" in window)new IntersectionObserver(function(es){vis=es[0].isIntersecting}).observe(fr);
 // the cursor (or a finger) pushes the smoke the way it moves
 var px=-1,py=-1;
 fr.addEventListener("pointermove",function(e){var r=fr.getBoundingClientRect(),x=(e.clientX-r.left)/r.width,y=1-(e.clientY-r.top)/r.height;
  if(px>=0&&(x!==px||y!==py)&&queue.length<8)queue.push([x,y,(x-px)*5200*(r.width/r.height),(y-py)*5200]);px=x;py=y});
 fr.addEventListener("pointerleave",function(){px=-1});
 var last=performance.now();
 function frame(now){var dt=Math.min((now-last)/1000,1/30);last=now;
  if(vis&&!document.hidden&&dt>0&&!fr.classList.contains("off")){run(dt);show()}
  requestAnimationFrame(frame)}
 requestAnimationFrame(frame);
})();

/* ---------- hero intro: an empty design canvas; a cursor draws the page frame and places each part of the
   first screen, then the canvas tools leave and the smoke comes in. Any scroll, key or tap finishes it at once. ---------- */
(function(){
 var fr=$(".hx-frame");if(!fr)return;
 var ui=$(".hx-ui",fr),cur=$(".hx-cur",ui),fbox=$(".hx-fbox",ui),sel=$(".hx-sel",ui),tools=$$(".hx-tools i",ui),
  fdim=$(".hx-dim",fbox),sdim=$(".hx-dim",sel),inn=$(".hx-in",fr),lg=$(".hx-logo",fr),cap=$(".hx-cap",fr),
  h1=$(".hx-h1",fr),pp=$(".hx-txt p",fr),btns=$$(".hero-cta .btn",fr),pill=$(".hx-pill",fr),bot=$(".hx-bot",fr),timers=[],dead=false,cx=0,cy=0;
 function finish(){if(dead)return;dead=true;timers.forEach(clearTimeout);
  $$(".hx-logo .c",fr).concat([cap,h1,pp,pill]).forEach(function(e){e.classList.add("in")});btns.forEach(function(b){b.classList.add("drawn","filled")});
  fbox.style.opacity=0;sel.style.opacity=0;fr.classList.remove("building")}
 if(reduce){finish();return}
 function at(ms,fn){timers.push(setTimeout(function(){if(!dead)fn()},ms))}
 function R(el){var a=el.getBoundingClientRect(),b=fr.getBoundingClientRect();return {x:a.left-b.left,y:a.top-b.top,w:a.width,h:a.height}}
 function tool(k){tools.forEach(function(t){t.classList.toggle("on",t.dataset.t===k)})}
 function put(x,y){cx=x;cy=y;cur.style.transform="translate("+x+"px,"+y+"px)"}
 function tween(ms,fn,done){var t0=performance.now();(function f(now){if(dead)return;var q=Math.min(1,Math.max(0,(now-t0)/ms)),e=q<.5?2*q*q:1-Math.pow(-2*q+2,2)/2;fn(e);if(q<1)requestAnimationFrame(f);else if(done)done()})(t0)}
 function move(x,y,ms,done){var x0=cx,y0=cy;tween(ms,function(e){put(x0+(x-x0)*e,y0+(y-y0)*e)},done)}
 function box(el,r){el.style.left=r.x+"px";el.style.top=r.y+"px";el.style.width=r.w+"px";el.style.height=r.h+"px"}
 function dim(el,w,h){el.textContent=Math.round(w)+" × "+Math.round(h)}
 function click(){cur.classList.add("click");at(160,function(){cur.classList.remove("click")})}
 function selOn(r){box(sel,r);dim(sdim,r.w,r.h);sel.style.opacity=1}
 ["wheel","touchstart","keydown","pointerdown"].forEach(function(ev){addEventListener(ev,finish,{passive:true,once:true})});
 addEventListener("scroll",function(){if(scrollY>40)finish()},{passive:true});
 // starts after the language and the logo size are set
 setTimeout(function(){if(dead)return;
  var W=fr.clientWidth,H=fr.clientHeight,ps=getComputedStyle(inn),pl=parseFloat(ps.paddingLeft),ir=R(inn),rl=R(lg),rb=R(bot);
  var fx=ir.x+pl-12,fy=rl.y-16,fx2=ir.x+ir.w-parseFloat(ps.paddingRight)+12,fy2=rb.y+rb.h+12;
  put(W*.55,H*.62);tool("f");cur.classList.add("on");
  // on a phone the tools sit in the empty space between the line and the headline, clear of the buttons
  if(W<640){var tb=$(".hx-tools",ui),rc=R(cap),y=(rc.y+rc.h+rb.y)/2;tb.style.bottom="auto";tb.style.top=(y-tb.offsetHeight/2)+"px"}
  // 1. the page frame (frame tool)
  at(300,function(){move(fx,fy,600,function(){click();fbox.style.opacity=1;
   tween(900,function(e){var w=(fx2-fx)*e,h=(fy2-fy)*e;box(fbox,{x:fx,y:fy,w:w,h:h});dim(fdim,w,h);put(fx+w,fy+h)},function(){fdim.textContent=""})})});
  // 2. the logo, letter by letter (text tool)
  // 2. the big type, letter by letter (text tool); the selection grows around what is typed
  at(1900,function(){tool("t");var r=R(lg),letters=$$(".hx-logo .c",fr),st=Math.min(80,880/letters.length);move(r.x+4,r.y+r.h*.2,420,function(){click();var a=R(letters[0]),mx=0,my=0;
   letters.forEach(function(l,i){at(i*st,function(){l.classList.add("in");var z=R(l);mx=Math.max(mx,z.x+z.w);my=Math.max(my,z.y+z.h);selOn({x:a.x,y:r.y,w:mx-a.x,h:my-r.y});put(z.x+z.w,z.y+z.h*.55)})})})});
  // 3. the line under it (pen)
  at(2950,function(){tool("p");sel.style.opacity=0;var r=R(cap);move(r.x,r.y,320,function(){click();cap.classList.add("in");move(r.x+r.w,r.y,600)})});
  // 4. the headline, then the text under it (text tool)
  at(3950,function(){tool("t");var r=R(h1);move(r.x,r.y+6,380,function(){click();h1.classList.add("in");selOn(r);move(r.x+r.w*.9,r.y+r.h-8,850);at(550,function(){pp.classList.add("in")})})});
  // 5. the buttons and the status (rectangle tool)
  at(5250,function(){tool("r");sel.style.opacity=0;var b0=R(btns[0]);move(b0.x,b0.y,320,function(){click();
   btns.forEach(function(b,i){at(i*280,function(){var z=R(b);b.classList.add("drawn");move(z.x+z.w,z.y+z.h,240);at(320,function(){b.classList.add("filled")})})});
   at(650,function(){pill.classList.add("in")})})});
  // 6. select tool, a click on the empty canvas: the tools leave, the smoke comes in
  at(6450,function(){tool("v");move(W*.7,H*.34,420,function(){click();at(180,finish)})});
 },120);
})();

/* ---------- leaving the first screen: it stays in place (sticky) while the light gallery page slides up over it;
   the screen underneath steps back a little. Only cheap properties change per frame (phones scroll it smoothly):
   the smoke freezes as soon as the sheet comes in, and its rounded corners only flatten once it is pinned ---------- */
(function(){var fr=$(".hx-frame"),gal=$("#gallery"),gs=gal&&$(".g-sticky",gal);if(!fr||!gs)return;
 // phones and tablets freeze the smoke as soon as the sheet comes in (smooth scrolling there); computers keep it moving until covered
 var inn=$(".hx-in",fr),tk=false,touch=matchMedia("(pointer:coarse)").matches||innerWidth<900;
 function upd(){tk=false;var t=gal.getBoundingClientRect().top,H=innerHeight,q=Math.min(1,Math.max(0,1-t/H));
  fr.classList.toggle("off",touch?t<H*.92:t<=0);
  gs.classList.toggle("flat",t<=0);
  if(reduce)return;
  inn.style.transform=q>0&&q<1?"translate3d(0,"+(-70*q).toFixed(1)+"px,0)":"";
  inn.style.opacity=q>0&&q<1?(1-.8*q).toFixed(3):""}
 function req(){if(!tk){tk=true;requestAnimationFrame(upd)}}
 upd();addEventListener("scroll",req,{passive:true});addEventListener("resize",req)})();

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
// the chips keep the icon and colour PHP gave them (by position), only the words follow the language
function renderMarquee(l){[T[l].mq1,T[l].mq2].forEach(function(list,k){var r=mqRows[k],el=r.el;
 if(!r.tpl)r.tpl=$$(".mq-c",el).slice(0,list.length).map(function(c){var b=c.querySelector("b");return {ic:b?b.innerHTML:"",st:c.getAttribute("style")||""}});
 el.innerHTML="";
 for(var rep=0;rep<6;rep++)list.forEach(function(w,i){var t=r.tpl[i]||{ic:"",st:""},s=document.createElement("span");s.className="mq-c";if(t.st)s.setAttribute("style",t.st);
  s.innerHTML="<b>"+t.ic+"</b>";s.appendChild(document.createTextNode(w));el.appendChild(s)});
 r.half=el.scrollWidth/2;r.x=0})}

/* ---------- language ---------- */
var motionBtn=$("#motionBtn");
function heroBig(l){var lg=$(".hx-logo"),v=T[l]&&T[l].hx_role;if(!lg||typeof v!=="string")return;
 var words=v.trim().split(/\s+/),now=Array.from(lg.querySelectorAll(".c")).map(function(c){return c.textContent}).join("");
 if(now===words.join("")+".")return;
 lg.innerHTML="";words.forEach(function(w,wi){var sp=document.createElement("span");sp.className="w";
  Array.from(w).forEach(function(ch){var c=document.createElement("span");c.className="c in";c.textContent=ch;sp.appendChild(c)});
  if(wi===words.length-1){var d=document.createElement("i");d.className="c in";d.textContent=".";sp.appendChild(d)}
  lg.appendChild(sp);if(wi<words.length-1)lg.appendChild(document.createTextNode(" "))});
 $(".hx-frame").dispatchEvent(new Event("hxfit"))}
function setLang(l){
 lang=l;document.documentElement.lang=l;
 $$("[data-i]").forEach(function(e){var v=T[l][e.dataset.i];if(typeof v!=="string")return;if(e.hasAttribute("data-html"))e.innerHTML=v;else e.textContent=v});
 $$('[data-fx="words"]').forEach(function(el){splitWords(el,T[l][el.dataset.i])});
 heroBig(l);renderSteps(l);renderMarquee(l);splitReveal(l);galleryCaptions(l);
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

/* ---------- header: light on dark while over the black first screen ---------- */
(function(){var hf=$(".hx-frame");if(!hf)return;
 var gl2=$("#gallery");function topDark(){document.documentElement.classList.toggle("top-dark",(gl2?gl2.getBoundingClientRect().top:hf.getBoundingClientRect().bottom)>40)}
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
 var dirSign=vel<0?-1:1,speed=.55+Math.min(Math.abs(vel)*.2,8);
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
