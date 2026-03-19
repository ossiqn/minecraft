(function(){
'use strict';
const $ = id => document.getElementById(id);
const $$ = s => [...document.querySelectorAll(s)];
const ease = 'cubic-bezier(.22,1,.36,1)';

let _sy=0, _raf=false;
const nav = $('nav');
window.addEventListener('scroll',()=>{
    _sy=window.scrollY;
    if(!_raf){requestAnimationFrame(()=>{nav?.classList.toggle('scrolled',_sy>50);_raf=false;});_raf=true;}
},{passive:true});

const hbg=$('hbg');
hbg?.addEventListener('click',function(){
    const nl=$('navLinks');
    const open=nl?.classList.toggle('open');
    const sp=this.querySelectorAll('span');
    sp[0].style.transform=open?'rotate(45deg) translate(5.5px,5.5px)':'';
    sp[1].style.opacity=open?'0':'';
    sp[1].style.transform=open?'scaleX(0)':'';
    sp[2].style.transform=open?'rotate(-45deg) translate(5.5px,-5.5px)':'';
    document.body.style.overflow=open&&window.innerWidth<768?'hidden':'';
});
document.addEventListener('click',e=>{
    const nl=$('navLinks');
    if(nl?.classList.contains('open')&&!e.target.closest('#nav')){
        nl.classList.remove('open');
        document.body.style.overflow='';
        const sp=hbg?.querySelectorAll('span');
        if(sp){sp[0].style.transform='';sp[1].style.opacity='';sp[1].style.transform='';sp[2].style.transform='';}
    }
});

window.copyIP=ip=>{
    navigator.clipboard.writeText(ip)
        .then(()=>toast('✅ Kopyalandi: '+ip,'success'))
        .catch(()=>toast('IP: '+ip,'info'));
};

window.toast=function(msg,type){
    const el=$('toast');
    if(!el) return;
    const cols={success:'#4caf50',error:'#e53935',warn:'#ffb74d',info:'#00bcd4',default:'#4a5568'};
    el.style.borderLeftColor=cols[type]||cols.default;
    el.style.boxShadow=`0 20px 64px rgba(0,0,0,.8),0 0 0 1px ${cols[type]||cols.default}18`;
    $('toast-msg').textContent=msg;
    el.classList.remove('show');
    void el.offsetWidth;
    el.classList.add('show');
    clearTimeout(el._t);
    el._t=setTimeout(()=>el.classList.remove('show'),3800);
};

window.openModal=function(id){
    const el=$(id);
    if(!el) return;
    el.style.display='flex';
    document.body.style.overflow='hidden';
    requestAnimationFrame(()=>requestAnimationFrame(()=>el.classList.add('open')));
};
window.closeModal=function(id){
    const el=$(id);
    if(!el) return;
    el.classList.remove('open');
    setTimeout(()=>{if(!el.classList.contains('open')){el.style.display='';document.body.style.overflow='';}},400);
};
$$('.overlay').forEach(ov=>ov.addEventListener('click',e=>{if(e.target===ov)closeModal(ov.id);}));
document.addEventListener('keydown',e=>{if(e.key==='Escape')$$('.overlay.open').forEach(o=>closeModal(o.id));});

(function aosInit(){
    const obs=new IntersectionObserver(entries=>{
        entries.forEach(en=>{
            if(!en.isIntersecting) return;
            const el=en.target;
            setTimeout(()=>el.classList.add('in'),parseInt(el.dataset.d||'0'));
            obs.unobserve(el);
        });
    },{threshold:0.055,rootMargin:'0px 0px -24px 0px'});
    $$('.aos,.aos-r,.aos-l,.aos-s,.aos-blur').forEach((el,i)=>{
        if(!el.dataset.d) el.dataset.d=String((i%7)*55);
        obs.observe(el);
    });
})();

(function counters(){
    const obs=new IntersectionObserver(entries=>{
        entries.forEach(en=>{
            if(!en.isIntersecting) return;
            const el=en.target;
            const target=parseInt(el.dataset.count||'0');
            const dur=2200;
            const start=performance.now();
            const easeOut=t=>1-Math.pow(1-t,4);
            const tick=now=>{
                const p=Math.min((now-start)/dur,1);
                el.textContent=Math.round(easeOut(p)*target).toLocaleString('tr');
                if(p<1)requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
            obs.unobserve(el);
        });
    },{threshold:0.5});
    $$('[data-count]').forEach(el=>obs.observe(el));
})();

(function heroBlocks(){
    const c=$('heroBlocks');
    if(!c) return;
    const palette=['#1b5e20','#2e7d32','#33691e','#37474f','#4e342e','#8b5a2b','#006064','#1565c0','#4a148c','#bf360c','#1a237e'];
    const count=window.innerWidth<768?9:18;
    for(let i=0;i<count;i++){
        const b=document.createElement('div');
        b.className='hblock';
        const sz=12+Math.random()*26;
        b.style.cssText=`left:${Math.random()*100}%;width:${sz}px;height:${sz}px;background:${palette[i%palette.length]};box-shadow:2px 2px 0 rgba(0,0,0,.6),inset -1px -2px 0 rgba(0,0,0,.35),0 0 0 1px rgba(255,255,255,.04);animation-duration:${12+Math.random()*16}s;animation-delay:${-Math.random()*24}s`;
        c.appendChild(b);
    }
})();

(function parallax(){
    const bg=document.querySelector('.hero-bg');
    if(!bg||window.matchMedia('(prefers-reduced-motion:reduce)').matches) return;
    let ticking=false;
    window.addEventListener('scroll',()=>{
        if(!ticking){
            requestAnimationFrame(()=>{
                if(window.scrollY<window.innerHeight){
                    bg.style.transform=`translateY(${window.scrollY*.24}px)`;
                }
                ticking=false;
            });
            ticking=true;
        }
    },{passive:true});
})();

window.Cart={
    _k:'mcs_c',
    get(){try{return JSON.parse(localStorage.getItem(this._k)||'[]');}catch{return[];}},
    save(c){localStorage.setItem(this._k,JSON.stringify(c));this.badge();},
    add(id,name,price){
        const c=this.get(),i=c.findIndex(x=>x.id==id);
        if(i>=0)c[i].qty++;else c.push({id:+id,name:String(name).slice(0,100),price:+price,qty:1});
        this.save(c);toast('🛒 Eklendi: '+name,'success');
    },
    remove(id){this.save(this.get().filter(x=>x.id!=id));},
    clear(){localStorage.removeItem(this._k);this.badge();},
    total(){return this.get().reduce((s,x)=>s+x.price*x.qty,0);},
    count(){return this.get().reduce((s,x)=>s+x.qty,0);},
    badge(){const b=$('cart-badge');if(b)b.textContent=this.count()||'';},
};
Cart.badge();

window.filterTbl=function(q,tbId){
    const ql=q.toLowerCase();
    $$('#'+tbId+' tr').forEach(r=>{r.style.display=r.textContent.toLowerCase().includes(ql)?'':'none';});
};

window.adminConfirm=function(opts){
    let el=$('_acm');
    if(!el){
        el=document.createElement('div');
        el.id='_acm';el.className='overlay';el.style.display='none';
        el.innerHTML=`<div class="modal" style="max-width:400px"><div class="mhd"><h3 id="_acmt"></h3><button class="mhd-x" onclick="closeModal('_acm')">✕</button></div><div class="mbd"><p id="_acmm" style="font-size:.87rem;color:var(--text-2);line-height:1.78"></p></div><div class="mft"><button class="btn btn-ghost" onclick="closeModal('_acm')">Vazgec</button><button id="_acmb" class="btn btn-danger"></button></div></div>`;
        document.body.appendChild(el);
    }
    $('_acmt').textContent=opts.title||'Emin misiniz?';
    $('_acmm').textContent=opts.msg||'';
    const btn=$('_acmb');
    btn.textContent=opts.btnLabel||'Onayla';
    btn.className='btn '+(opts.btnClass||'btn-danger');
    btn.onclick=()=>{closeModal('_acm');opts.onConfirm?.();};
    openModal('_acm');
};

document.addEventListener('click',e=>{
    const btn=e.target.closest('.btn');
    if(!btn) return;
    const r=document.createElement('span');
    const rect=btn.getBoundingClientRect();
    const sz=Math.max(rect.width,rect.height)*2.2;
    r.style.cssText=`position:absolute;border-radius:50%;width:${sz}px;height:${sz}px;left:${e.clientX-rect.left-sz/2}px;top:${e.clientY-rect.top-sz/2}px;background:rgba(255,255,255,.14);transform:scale(0);animation:ripple .58s ease-out forwards;pointer-events:none;z-index:0`;
    if(getComputedStyle(btn).position==='static')btn.style.position='relative';
    btn.appendChild(r);
    setTimeout(()=>r.remove(),620);
});

if(window.innerWidth>768){
    $$('.hstat,.kpi').forEach(el=>{
        el.addEventListener('mousemove',e=>{
            const r=el.getBoundingClientRect();
            const x=(e.clientX-r.left)/r.width-.5;
            const y=(e.clientY-r.top)/r.height-.5;
            el.style.transform=`translateY(-4px) perspective(700px) rotateX(${-y*9}deg) rotateY(${x*9}deg) scale(1.02)`;
        });
        el.addEventListener('mouseleave',()=>{el.style.transform='';});
    });
}

(function typewriter(){
    const el=document.querySelector('[data-typewrite]');
    if(!el) return;
    let words;
    try{words=JSON.parse(el.dataset.typewrite);}catch{return;}
    let wi=0,ci=0,del=false;
    const cursor=document.createElement('span');
    cursor.style.cssText='display:inline-block;width:2px;height:.9em;background:var(--cim-l);margin-left:2px;animation:blink .75s ease-in-out infinite;vertical-align:middle;border-radius:1px';
    el.after(cursor);
    const tick=()=>{
        const w=words[wi];
        if(!del){el.textContent=w.slice(0,++ci);if(ci===w.length){del=true;setTimeout(tick,1900);return;}}
        else{el.textContent=w.slice(0,--ci);if(ci===0){del=false;wi=(wi+1)%words.length;}}
        setTimeout(tick,del?55:115);
    };
    tick();
})();

(function smoothLinks(){
    $$('a[href^="#"]').forEach(a=>{
        a.addEventListener('click',e=>{
            const t=document.querySelector(a.getAttribute('href'));
            if(t){e.preventDefault();t.scrollIntoView({behavior:'smooth',block:'start'});}
        });
    });
})();

})();
