(function(){
if(window.__snapticInit)return;window.__snapticInit=true;
const s=document.createElement('style');
s.textContent=`html.lenis,html.lenis body{height:auto}.lenis.lenis-smooth{scroll-behavior:auto!important}.snaptic-wmask{display:inline-block;overflow:hidden;vertical-align:bottom;padding-bottom:.08em;margin-bottom:-.08em}.snaptic-w{display:inline-block;will-change:transform,opacity}.snaptic-ripple{position:fixed;width:24px;height:24px;margin:-12px 0 0 -12px;border-radius:9999px;border:1.5px solid rgba(78,19,29,.55);background:radial-gradient(circle,rgba(254,215,184,.4) 0%,transparent 70%);pointer-events:none;z-index:9999}.snaptic-mag{position:relative;overflow:hidden;will-change:transform}.snaptic-mag::after{content:'';position:absolute;inset:0;background:linear-gradient(115deg,transparent 25%,rgba(255,255,255,.26) 50%,transparent 75%);transform:translate3d(-120%,0,0);transition:transform .55s cubic-bezier(.22,1,.36,1);pointer-events:none}.snaptic-mag:hover::after{transform:translate3d(120%,0,0)}.snaptic-mag svg{transition:transform .3s cubic-bezier(.34,1.56,.64,1)}.snaptic-mag:hover svg:first-child{transform:rotate(90deg) scale(1.1)}.snaptic-mag:hover svg:last-child:not(:first-child){transform:translate3d(4px,0,0)}#framesGrid,#katalog .grid{position:relative;z-index:1}`;
document.head.appendChild(s);

let lenis=null;
function splitWords(el){
    if(el.dataset.ws||el.closest('#snaptic-splash'))return;el.dataset.ws='1';
    const walk=n=>{
        if(n.nodeType===3&&n.nodeValue.trim()){
            const f=document.createDocumentFragment();
            n.nodeValue.split(/(\s+)/).forEach(p=>{
                if(!p)return;
                if(/^\s+$/.test(p))f.appendChild(document.createTextNode(p));
                else{const m=document.createElement('span');m.className='snaptic-wmask';const w=document.createElement('span');w.className='snaptic-w';w.textContent=p;m.appendChild(w);f.appendChild(m);}
            });
            n.parentNode.replaceChild(f,n);
        }else if(n.nodeType===1&&n.tagName!=='BR')Array.from(n.childNodes).forEach(walk);
    };walk(el);
}

function run(root=document){
    if(window.matchMedia('(prefers-reduced-motion: reduce)').matches)return;
    const isHome = location.pathname === '/' || location.pathname === '' || !!document.getElementById('beranda');

    // 1. Lenis Smooth Scroll (Semua Halaman)
    if(window.Lenis&&!lenis){
        lenis=new Lenis({lerp:0.088,smoothWheel:true,wheelMultiplier:0.95});
        document.querySelectorAll('a[href*="#"]').forEach(a=>a.addEventListener('click',e=>{
            const u=new URL(a.href,location.origin);
            if(u.pathname===location.pathname&&u.hash){const t=document.querySelector(u.hash);if(t){e.preventDefault();lenis.scrollTo(t,{offset:-88,duration:1});}}
        }));
    }

    // 2. GSAP + ScrollTrigger (Semua Halaman untuk Scroll & Parallax; Per-Kata & 1-per-1 khusus Beranda)
    if(window.gsap&&window.ScrollTrigger){
        gsap.registerPlugin(ScrollTrigger);
        if(lenis&&!window.__lenisBound){
            window.__lenisBound=true;
            lenis.on('scroll',ScrollTrigger.update);
            gsap.ticker.add(t=>lenis.raf(t*1000));
            gsap.ticker.lagSmoothing(0);
        }

        if(isHome){
            root.querySelectorAll('h1,h2').forEach(h=>{
                if(h.dataset.gh||h.closest('#snaptic-splash')||h.closest('header'))return;h.dataset.gh='1';
                splitWords(h);
                const w=h.querySelectorAll('.snaptic-w');if(!w.length)return;
                const vis=h.getBoundingClientRect().top<window.innerHeight*0.95;
                gsap.fromTo(w,{yPercent:112,opacity:0},Object.assign({yPercent:0,opacity:1,duration:0.65,stagger:0.045,ease:'power3.out',clearProps:'transform'},vis?{}:{scrollTrigger:{trigger:h,start:'top 92%',once:true}}));
            });
            ['main section','.max-w-7xl'].forEach(sel=>{
                root.querySelectorAll(sel).forEach(box=>{
                    if(box.dataset.gs||box.closest('#snaptic-splash'))return;
                    const items=Array.from(box.querySelectorAll(':scope>div>.inline-flex.rounded-full,:scope>.inline-flex.rounded-full,:scope>p,:scope>div>p,:scope>div>div>p,:scope>.space-y-3>details,:scope>div>.flex-wrap')).filter(e=>!e.closest('#snaptic-splash')&&e.offsetHeight>0);
                    if(!items.length)return;box.dataset.gs='1';
                    const vis=box.getBoundingClientRect().top<window.innerHeight*0.94;
                    gsap.fromTo(items,{y:18,opacity:0},Object.assign({y:0,opacity:1,duration:0.55,stagger:0.065,ease:'power2.out',clearProps:'transform'},vis?{}:{scrollTrigger:{trigger:box,start:'top 92%',once:true}}));
                });
            });
        }

        // Scroll Parallax halus di semua halaman
        root.querySelectorAll('main section .lg\\:col-span-5, .animate-float, #katalog .grid > div:nth-child(2), #framesGrid > div:nth-child(3n+2), #strip-preview').forEach((el,idx)=>{
            if(el.dataset.gp)return;el.dataset.gp='1';
            const off=idx%2===0?-14:12;
            gsap.fromTo(el,{y:-off},{y:off,ease:'none',force3D:true,scrollTrigger:{trigger:el.closest('section')||el.parentElement||el,start:'top bottom',end:'bottom top',scrub:0.55}});
        });

        ScrollTrigger.refresh();
    }

    // 3. Motion: Animasi masuk card & hover layout pindah dengan halus (Semua Halaman)
    const mA=window.Motion&&window.Motion.animate, mV=window.Motion&&window.Motion.inView;
    if(mA){
        Array.from(new Set(root.querySelectorAll('.luxury-card,.frame-card,#katalog .grid>div,#pengalaman .grid>div,.grid>.group,.rounded-3xl.bg-\\[\\#FFFFFF\\],.rounded-2xl.bg-\\[\\#FFFFFF\\]'))).filter(c=>!c.closest('header')&&!c.closest('#snaptic-splash')).forEach((card,i)=>{
            if(card.dataset.mc)return;card.dataset.mc='1';
            const vis=card.getBoundingClientRect().top<window.innerHeight*0.95;
            const enter=()=>mA(card,{opacity:[0,1],transform:['translate3d(0,20px,0) scale(.975)','translate3d(0,0,0) scale(1)']},{duration:0.48,delay:(i%4)*0.06,easing:[0.22,1,0.36,1]});
            if(vis||!mV)enter();else{card.style.opacity='0';mV(card,enter,{amount:0.1});}
            card.addEventListener('mouseenter',()=>mA(card,{transform:'translate3d(0,-4px,0) scale(1.008)'},{duration:0.24,easing:[0.22,1,0.36,1]}));
            card.addEventListener('mouseleave',()=>mA(card,{transform:'translate3d(0,0,0) scale(1)'},{duration:0.28,easing:[0.22,1,0.36,1]}));
        });

        const nl=document.getElementById('snaptic-nav-list'), ng=document.getElementById('snaptic-nav-glide');
        if(nl&&ng&&!nl.dataset.gb){
            nl.dataset.gb='1';
            nl.querySelectorAll('[data-nav-item]').forEach(it=>it.addEventListener('mouseenter',()=>mA(ng,{opacity:1,transform:`translate3d(${it.offsetLeft}px,0,0)`,width:`${it.offsetWidth}px`},{duration:0.24,easing:[0.22,1,0.36,1]})));
            nl.addEventListener('mouseleave',()=>mA(ng,{opacity:0},{duration:0.18}));
        }

        root.querySelectorAll('main .grid').forEach(g=>{
            const kids=Array.from(g.children).filter(e=>e.offsetHeight>40);
            if(kids.length<2||g.dataset.gg)return;g.dataset.gg='1';g.classList.add('relative');
            const pill=document.createElement('div');
            pill.className='pointer-events-none absolute top-0 left-0 rounded-3xl bg-[#4E131D]/[0.05] ring-1 ring-[#4E131D]/15 opacity-0 -z-10';
            g.appendChild(pill);
            kids.forEach(c=>c.addEventListener('mouseenter',()=>mA(pill,{opacity:1,transform:`translate3d(${c.offsetLeft-6}px,${c.offsetTop-6}px,0)`,width:`${c.offsetWidth+12}px`,height:`${c.offsetHeight+12}px`},{duration:0.28,easing:[0.22,1,0.36,1]})));
            g.addEventListener('mouseleave',()=>mA(pill,{opacity:0},{duration:0.18}));
        });

        root.querySelectorAll('a.rounded-full,button.rounded-full,a.btn-burgundy,button[type="submit"],.slot-pill').forEach(b=>{
            if(b.dataset.mb||b.closest('#snaptic-splash'))return;b.dataset.mb='1';b.classList.add('snaptic-mag');
            b.addEventListener('mousemove',e=>{const r=b.getBoundingClientRect();b.style.transform=`translate3d(${((e.clientX-(r.left+r.width/2))*0.14).toFixed(1)}px,${((e.clientY-(r.top+r.height/2))*0.18-2).toFixed(1)}px,0) scale(1.025)`;},{passive:true});
            b.addEventListener('mouseleave',()=>mA(b,{transform:'translate3d(0,0,0) scale(1)'},{duration:0.34,easing:[0.34,1.56,0.64,1]}));
        });
    }

    root.querySelectorAll('main button').forEach(b=>{
        if((b.textContent||'').includes('Semua Tata Letak')||b.hasAttribute('aria-expanded')){
            const w=b.closest('.relative');if(w){w.style.position='relative';w.style.zIndex='45';}
        }
    });
}

if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',()=>run(document),{once:true});else run(document);
window.addEventListener('pageshow',()=>run(document));
new MutationObserver(()=>{clearTimeout(window.__st);window.__st=setTimeout(()=>run(document),60);}).observe(document.documentElement,{childList:true,subtree:true});
document.addEventListener('pointerdown',e=>{
    const mA=window.Motion&&window.Motion.animate, r=document.createElement('span');
    r.className='snaptic-ripple';r.style.left=e.clientX+'px';r.style.top=e.clientY+'px';document.body.appendChild(r);
    if(mA)mA(r,{transform:['scale(.35)','scale(2.5)'],opacity:[.88,0]},{duration:0.45}).finished.then(()=>r.remove());else setTimeout(()=>r.remove(),400);
},{passive:true});
})();