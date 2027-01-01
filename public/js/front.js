/*
 * front.js
 *
 * This script file contains client‑side logic for the user‑facing part
 * of the restaurant website. You can add interactive behaviours here,
 * such as updating the cart, handling language toggles, or loading
 * recommended products via AJAX. For now it simply logs a message to
 * confirm that the file is loaded.
 */

document.addEventListener('DOMContentLoaded', function () {
    console.log('front.js loaded');

    /*
      زر واتساب العائم: قابل للسحب لأي مكان (النقر العادي يفتح المحادثة)،
      ويُثبَّت عند الحافة الأقرب أفقيًّا بعد السحب ويُحفظ مكانه.
    */
    const waButton = document.getElementById('waFloat');
    if (waButton) {
        const WA_POS_KEY = 'waFloatPos';

        function clampWa(value, max) {
            return Math.min(Math.max(value, 6), Math.max(max, 6));
        }

        function applyWaPos(pos) {
            if (!pos || typeof pos.x !== 'number' || typeof pos.y !== 'number') return;
            if (pos.x > window.innerWidth - 70 || pos.y > window.innerHeight - 70) return;
            waButton.style.insetInlineEnd = 'auto';
            waButton.style.bottom = 'auto';
            waButton.style.left = pos.x + 'px';
            waButton.style.top = pos.y + 'px';
        }

        try {
            applyWaPos(JSON.parse(localStorage.getItem(WA_POS_KEY) || 'null'));
        } catch (e) { /* تجاهل */ }

        let waDragging = false;
        let waMoved = false;
        let waStartX = 0, waStartY = 0, waOrigX = 0, waOrigY = 0;

        waButton.addEventListener('pointerdown', function (event) {
            const rect = waButton.getBoundingClientRect();
            waDragging = true;
            waMoved = false;
            waStartX = event.clientX;
            waStartY = event.clientY;
            waOrigX = rect.left;
            waOrigY = rect.top;
            waButton.style.insetInlineEnd = 'auto';
            waButton.style.bottom = 'auto';
            waButton.style.left = rect.left + 'px';
            waButton.style.top = rect.top + 'px';
            try { waButton.setPointerCapture(event.pointerId); } catch (e) { /* تجاهل */ }
        });

        waButton.addEventListener('pointermove', function (event) {
            if (!waDragging) return;
            const dx = event.clientX - waStartX;
            const dy = event.clientY - waStartY;
            if (Math.abs(dx) + Math.abs(dy) > 6) waMoved = true;
            if (!waMoved) return;
            const maxX = window.innerWidth - waButton.offsetWidth - 6;
            const maxY = window.innerHeight - waButton.offsetHeight - 6;
            waButton.style.left = clampWa(waOrigX + dx, maxX) + 'px';
            waButton.style.top = clampWa(waOrigY + dy, maxY) + 'px';
        });

        function endWaDrag() {
            if (!waDragging) return;
            waDragging = false;
            if (!waMoved) return;
            const rect = waButton.getBoundingClientRect();
            const snapLeft = rect.left + rect.width / 2 < window.innerWidth / 2;
            const snappedX = snapLeft ? 14 : window.innerWidth - rect.width - 14;
            waButton.style.left = snappedX + 'px';
            try {
                localStorage.setItem(WA_POS_KEY, JSON.stringify({ x: snappedX, y: rect.top }));
            } catch (e) { /* تجاهل */ }
            waButton.addEventListener('click', function suppressWaClick(event) {
                event.preventDefault();
                waButton.removeEventListener('click', suppressWaClick);
            }, { once: true });
        }

        waButton.addEventListener('pointerup', endWaDrag);
        waButton.addEventListener('pointercancel', endWaDrag);
    }
});
/*
  Promo Slider (3 cards)
  - يتقلب تلقائيا كل 4 ثواني
  - أزرار السابق/التالي
  - نقاط (dots)
*/

// Slider auto-play
const slides = document.querySelectorAll('#heroSlider .slide');
let currentSlide = 0;

// function showNextSlide() {
//     slides[currentSlide].classList.remove('active');
//     currentSlide = (currentSlide + 1) % slides.length;
//     slides[currentSlide].classList.add('active');
// }

// // كل 4 ثواني
// setInterval(showNextSlide, 4000);

/*
  إضافة مباشرة للسلة من قوائم المنتجات (أزرار "إضافة +" للمنتجات
  التي لا تحتوي على خيارات إجبارية) عبر AJAX دون مغادرة الصفحة.
  عند فشل الشبكة نرجع للإرسال العادي للفورم.
*/
document.addEventListener('DOMContentLoaded', function () {
    function showCartToast(message, isError) {
        let toast = document.getElementById('flashMessage');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'flashMessage';
            document.body.appendChild(toast);
        }
        toast.className = 'flash-success';
        toast.style.background = isError ? '#e74c3c' : '';
        toast.textContent = message;
        toast.style.display = 'block';
        toast.style.opacity = '1';
        clearTimeout(toast._timer);
        toast._timer = setTimeout(function () {
            toast.style.transition = 'opacity .4s ease';
            toast.style.opacity = '0';
            setTimeout(function () { toast.style.display = 'none'; }, 400);
        }, 3000);
    }

    function updateCartBadge(count) {
        const link = document.querySelector('.cart-link');
        if (!link || typeof count !== 'number') return;
        let badge = link.querySelector('.cart-badge');
        if (!badge) {
            badge = document.createElement('span');
            badge.className = 'cart-badge';
            link.appendChild(badge);
        }
        badge.textContent = count;
    }

    /*
      ScrollSpy المنيو: عند التمرير يتغير القسم النشط في شريط التصنيفات
      (الثابت أعلى الشاشة) حسب قسم المنتجات الظاهر حاليًا، ويُمرَّر
      القسم النشط أفقيًّا ليبقى ظاهرًا.
    */
    const menuCatsBar = document.querySelector('.menu-cats');
    const menuSections = document.querySelectorAll('.menu-section[data-cat-slug]');

    if (menuCatsBar && menuSections.length) {
        const menuCatLinks = menuCatsBar.querySelectorAll('.menu-cat[data-cat-slug]');

        function setActiveMenuCat(slug) {
            menuCatLinks.forEach(function (link) {
                const isActive = link.dataset.catSlug === slug;
                link.classList.toggle('is-active', isActive);
                if (isActive) {
                    link.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
                }
            });
        }

        const menuObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    setActiveMenuCat(entry.target.dataset.catSlug);
                }
            });
        }, { rootMargin: '-40% 0px -55% 0px', threshold: 0 });

        menuSections.forEach(function (section) {
            menuObserver.observe(section);
        });

        if (!window.location.hash) {
            const initialCat = menuCatsBar.querySelector('.menu-cat.is-active');
            if (initialCat) {
                const initialSection = document.getElementById('cat-' + initialCat.dataset.catSlug);
                if (initialSection) {
                    setTimeout(function () {
                        initialSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }, 120);
                }
            }
        }
    }

    document.querySelectorAll('form.js-direct-add').forEach(function (form) {
        form.addEventListener('submit', async function (event) {
            event.preventDefault();

            const button = form.querySelector('button[type="submit"]');
            const originalHtml = button ? button.innerHTML : '';
            if (button) {
                button.disabled = true;
            }

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                });

                const data = await response.json().catch(function () { return {}; });

                if (response.ok && data.success) {
                    showCartToast(data.message || 'تمت الإضافة إلى السلة', false);
                    updateCartBadge(data.cart_count);
                    window.dispatchEvent(new CustomEvent('marib:cart-updated', { detail: { count: data.cart_count, totalLabel: data.cart_total_label } }));
                    if (button) {
                        button.innerHTML = '✓ تمت الإضافة';
                        setTimeout(function () { button.innerHTML = originalHtml; }, 1600);
                    }
                } else {
                    showCartToast(data.message || 'حدث خطأ أثناء الإضافة', true);
                    if (button) {
                        button.innerHTML = originalHtml;
                    }
                }
            } catch (error) {
                form.submit();
                return;
            } finally {
                if (button) {
                    button.disabled = false;
                }
            }
        });
    });
});

/*
  وضع «واتساب فقط»: شريط سلة عائم زجاجي يظهر عند اختيار أول منتج،
  وورقة طلبات (Sheet) بالمنتجات المختارة وزر إرسال الطلب عبر واتساب مباشرة.
*/
document.addEventListener('DOMContentLoaded', function () {
    const bar = document.getElementById('waCartBar');
    const sheet = document.getElementById('waCartSheet');
    if (!bar || !sheet) return;

    const sheetBody = document.getElementById('waCartSheetBody');
    const sendForm = document.getElementById('waOrderForm');
    const sendBtn = document.getElementById('waOrderSend');
    const sheetTotal = document.getElementById('waCartSheetTotal');
    const sheetCount = document.getElementById('waCartSheetCount');

    function updateBar(count, totalLabel) {
        const countEl = document.getElementById('waCartBarCount');
        const totalEl = document.getElementById('waCartBarTotal');
        if (countEl) countEl.textContent = count;
        if (totalEl && totalLabel) totalEl.textContent = totalLabel;
        bar.style.display = Number(count) > 0 ? '' : 'none';
    }

    function refreshSheet() {
        return fetch('/cart/sheet', { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (d) {
                if (!d) return;
                if (sheetBody) sheetBody.innerHTML = d.html;
                if (sheetTotal) sheetTotal.textContent = d.total_label;
                if (sheetCount) sheetCount.textContent = d.count;
                updateBar(d.count, d.total_label);
            })
            .catch(function () {});
    }

    const openBtn = document.getElementById('waCartOpen');
    if (openBtn) {
        openBtn.addEventListener('click', function () {
            sheet.hidden = false;
            document.body.classList.add('no-scroll');
            refreshSheet();
        });
    }

    sheet.querySelectorAll('[data-wa-close]').forEach(function (el) {
        el.addEventListener('click', function () {
            sheet.hidden = true;
            document.body.classList.remove('no-scroll');
        });
    });

    if (sheetBody) {
        sheetBody.addEventListener('submit', function (event) {
            const form = event.target.closest('form.js-cart-action');
            if (!form) return;
            event.preventDefault();
            fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
                .then(function () { return refreshSheet(); })
                .catch(function () { window.location.reload(); });
        });
    }

    window.addEventListener('marib:cart-updated', function (event) {
        const detail = event.detail || {};
        updateBar(detail.count, detail.totalLabel);
    });

    /*
      إرسال طلب الواتساب: أولًا يُسجَّل الطلب في لوحة الإدارة وتُفرَّغ
      السلة عبر الخادم، ثم يُوجَّه التبويب الجديد (الذي فتحناه فور النقر
      لتجنب حجب النوافذ المنبثقة) إلى محادثة واتساب بنص الطلب ورقمه.
    */
    if (sendForm) {
        sendForm.addEventListener('submit', function (event) {
            event.preventDefault();
            if (sendBtn && sendBtn.disabled) return;

            const opened = window.open('', '_blank');
            const originalText = sendBtn ? sendBtn.textContent : '';

            if (sendBtn) {
                sendBtn.disabled = true;
                sendBtn.textContent = 'جارٍ تسجيل الطلب…';
            }

            fetch(sendForm.action, {
                method: 'POST',
                body: new FormData(sendForm),
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            })
                .then(function (r) {
                    return r.json().catch(function () { return {}; }).then(function (data) {
                        return { ok: r.ok, data: data };
                    });
                })
                .then(function (result) {
                    const data = result.data || {};

                    if (!result.ok || !data.success) {
                        throw new Error(data.message || 'تعذر إرسال الطلب الآن، حاول مرة أخرى.');
                    }

                    if (opened) {
                        opened.location.href = data.send_url;
                    } else {
                        window.location.href = data.send_url;
                        return;
                    }

                    const successEl = document.getElementById('waOrderSuccess');
                    if (successEl) {
                        successEl.hidden = false;
                        const codeWrap = document.getElementById('waOrderCodeWrap');
                        const codeEl = successEl.querySelector('[data-order-code]');
                        if (codeEl && data.order_code) {
                            codeEl.textContent = data.order_code;
                            if (codeWrap) codeWrap.hidden = false;
                        }
                    }

                    if (sheetBody) {
                        sheetBody.innerHTML = '<p style="text-align:center; opacity:.8; padding:14px 0;" class="dark-text">تم تفريغ السلة بعد إرسال الطلب.</p>';
                    }
                    if (sheetTotal) sheetTotal.textContent = data.cart_total_label || '0.00';
                    if (sheetCount) sheetCount.textContent = '0';
                    updateBar(0, data.cart_total_label);
                    window.dispatchEvent(new CustomEvent('marib:cart-updated', { detail: { count: 0, totalLabel: data.cart_total_label } }));

                    if (sendBtn) {
                        sendBtn.textContent = 'تم الإرسال بنجاح ✓';
                    }
                })
                .catch(function (error) {
                    if (opened) opened.close();
                    if (sendBtn) {
                        sendBtn.disabled = false;
                        sendBtn.textContent = originalText;
                    }
                    alert(error.message || 'تعذر إرسال الطلب الآن، حاول مرة أخرى.');
                });
        });
    }
});


/* Favorites (localStorage) + Most-ordered marquee */
(function(){
var KEY='maribFavorites';
function read(){try{var v=JSON.parse(localStorage.getItem(KEY)||'[]');return Array.isArray(v)?v.map(String):[];}catch(e){return[];}}
function write(a){try{localStorage.setItem(KEY,JSON.stringify(a));}catch(e){}}
function sync(){
var favs=read();
document.querySelectorAll('[data-fav-toggle]').forEach(function(b){var on=favs.indexOf(String(b.getAttribute('data-fav-toggle')))>-1;b.classList.toggle('is-fav',on);b.setAttribute('aria-pressed',on?'true':'false');});
document.querySelectorAll('[data-fav-count]').forEach(function(el){el.textContent=favs.length;el.hidden=favs.length===0;});
var grid=document.querySelector('[data-favorites-grid]');
if(grid){var visible=0;grid.querySelectorAll('[data-fav-card]').forEach(function(c){var on=favs.indexOf(String(c.getAttribute('data-fav-card')))>-1;c.style.display=on?'':'none';if(on)visible++;});var empty=document.querySelector('[data-favorites-empty]');if(empty)empty.hidden=visible>0;grid.hidden=visible===0;}
}
document.addEventListener('click',function(e){var b=e.target.closest?e.target.closest('[data-fav-toggle]'):null;if(!b)return;e.preventDefault();var id=String(b.getAttribute('data-fav-toggle'));var favs=read();var i=favs.indexOf(id);if(i>-1)favs.splice(i,1);else favs.push(id);write(favs);sync();});
window.addEventListener('storage',function(e){if(e.key===KEY)sync();});
function initMarquee(){
var vp=document.querySelector('[data-marquee]');if(!vp)return;var track=vp.querySelector('[data-marquee-track]');if(!track||!track.children.length)return;
var slides=Array.prototype.slice.call(track.children);
function setWidth(){return slides.reduce(function(s,el){return s+el.getBoundingClientRect().width;},0);}
var guard=0;while(track.scrollWidth<vp.clientWidth*2+setWidth()&&guard<6){slides.forEach(function(el){var c=el.cloneNode(true);c.setAttribute('aria-hidden','true');track.appendChild(c);});guard++;}
track.querySelectorAll('img').forEach(function(img){img.draggable=false;});
var x=-setWidth(),playing=true,hover=false,dragging=false,last=performance.now(),startX=0,startOffset=0,moved=false;
function wrap(){var w=setWidth();if(!w)return;while(x>=0)x-=w;while(x<-w)x+=w;}
function frame(now){var dt=Math.min(50,now-last);last=now;if(playing&&!hover&&!dragging){x+=dt*0.045;wrap();track.style.transform='translateX('+x+'px)';}requestAnimationFrame(frame);}
wrap();track.style.transform='translateX('+x+'px)';requestAnimationFrame(frame);
vp.addEventListener('pointerenter',function(){hover=true;});
vp.addEventListener('pointerleave',function(){hover=false;});
vp.addEventListener('pointerdown',function(e){dragging=true;moved=false;startX=e.clientX;startOffset=x;});
window.addEventListener('pointermove',function(e){if(!dragging)return;var dx=e.clientX-startX;if(Math.abs(dx)>6)moved=true;if(moved){x=startOffset+dx;wrap();track.style.transform='translateX('+x+'px)';}});
window.addEventListener('pointerup',function(){dragging=false;setTimeout(function(){moved=false;},50);});
vp.addEventListener('click',function(e){if(moved){e.preventDefault();e.stopPropagation();}},true);
var toggle=document.querySelector('[data-marquee-toggle]');
if(toggle){toggle.addEventListener('click',function(){playing=!playing;toggle.setAttribute('aria-pressed',playing?'false':'true');var ic=toggle.querySelector('[data-marquee-icon]');if(ic)ic.textContent=playing?'❚❚':'▶';});}
}
function init(){initMarquee();sync();}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();

/* Category display modes */
(function(){
var reduced=window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches;
function visible(el){return el.getBoundingClientRect().bottom>0&&el.getBoundingClientRect().top<innerHeight&&!document.hidden;}
function initMarquee(vp){
var track=vp.querySelector('[data-cat-track]');if(!track||!track.children.length)return;
var slides=[].slice.call(track.children),dir=vp.getAttribute('data-dir')==='left'?-1:1;
function setW(){return slides.reduce(function(s,el){return s+el.getBoundingClientRect().width+16;},0);}
var g=0;while(track.scrollWidth<vp.clientWidth*2+setW()&&g<8){slides.forEach(function(el){var c=el.cloneNode(true);c.setAttribute('aria-hidden','true');track.appendChild(c);});g++;}
track.querySelectorAll('img').forEach(function(i){i.draggable=false;});
var x=-setW(),playing=!reduced,hover=false,drag=false,moved=false,sx=0,so=0,last=performance.now();
function wrap(){var w=setW();if(!w)return;while(x>=0)x-=w;while(x<-w)x+=w;}
function frame(now){var dt=Math.min(50,now-last);last=now;if(playing&&!hover&&!drag&&visible(vp)){x+=dir*dt*0.045;wrap();track.style.transform='translateX('+x+'px)';}requestAnimationFrame(frame);}
wrap();track.style.transform='translateX('+x+'px)';requestAnimationFrame(frame);
vp.addEventListener('pointerenter',function(){hover=true;});vp.addEventListener('pointerleave',function(){hover=false;});
vp.addEventListener('pointerdown',function(e){drag=true;moved=false;sx=e.clientX;so=x;});
window.addEventListener('pointermove',function(e){if(!drag)return;var dx=e.clientX-sx;if(Math.abs(dx)>6)moved=true;if(moved){x=so+dx;wrap();track.style.transform='translateX('+x+'px)';}});
window.addEventListener('pointerup',function(){drag=false;setTimeout(function(){moved=false;},60);});
vp.addEventListener('click',function(e){if(moved){e.preventDefault();e.stopPropagation();}},true);
var wrapEl=vp.closest('[data-cat-display]'),tg=wrapEl?wrapEl.querySelector('[data-cat-toggle]'):null;
if(tg){tg.textContent=playing?'❚❚':'▶';tg.addEventListener('click',function(){playing=!playing;tg.textContent=playing?'❚❚':'▶';});}
}
function initCircular(root){
var stage=root.querySelector('[data-circ-stage]'),slides=[].slice.call(root.querySelectorAll('[data-circ-slide]')),bgs=[].slice.call(root.querySelectorAll('[data-circ-bg]')),count=parseInt(root.getAttribute('data-count')||slides.length,10),n=slides.length;if(!stage||!n)return;
var pos=0,playing=!reduced,drag=false,moved=false,sx=0,sp=0,vel=0,lastT=0,timer=null;
var counter=root.querySelector('[data-circ-counter]'),dots=root.querySelector('[data-circ-dots]');
for(var i=0;i<count;i++){(function(idx){var b=document.createElement('button');b.type='button';b.setAttribute('aria-label',''+(idx+1));b.addEventListener('click',function(){go(idx);restart();});dots.appendChild(b);})(i);}
function render(){
slides.forEach(function(el,i){var off=i-pos;off=((off%n)+n)%n;if(off>n/2)off-=n;var a=Math.abs(off);el.style.transform='translateX('+(off*62)+'%) translateZ('+(-a*170)+'px) rotateY('+(-off*34)+'deg) scale('+(a===0?1:Math.max(.62,1-a*.16))+')';el.style.opacity=a>2.4?'0':'1';el.style.zIndex=String(100-Math.round(a*10));el.style.pointerEvents=a<0.5?'auto':'none';});
bgs.forEach(function(el,i){var off=(i+0.5)+pos;off=((off%n)+n)%n;if(off>n/2)off-=n;var a=Math.abs(off);el.style.transform='translateX('+(off*58)+'%) translateZ('+(-260-a*150)+'px) rotateY('+(-off*30)+'deg) scale(.82)';el.style.opacity=a>2.4?'0':'.9';el.style.zIndex=String(40-Math.round(a*10));});
var cur=((Math.round(pos)%count)+count)%count;if(counter)counter.textContent=(cur+1)+' / '+count;[].slice.call(dots.children).forEach(function(d,i){d.classList.toggle('on',i===cur);});}
function go(idx){var cur=((Math.round(pos)%n)+n)%n;var d=idx-cur;if(d>n/2)d-=n;if(d<-n/2)d+=n;pos=Math.round(pos)+d;render();}
function step(d){pos=Math.round(pos)+d;render();}
function restart(){clearInterval(timer);if(playing&&!reduced)timer=setInterval(function(){if(visible(root)&&!drag)step(1);},2000);}
root.querySelector('[data-circ-next]').addEventListener('click',function(){step(1);restart();});
root.querySelector('[data-circ-prev]').addEventListener('click',function(){step(-1);restart();});
var tg=root.querySelector('[data-circ-toggle]');tg.textContent=playing?'❚❚':'▶';tg.addEventListener('click',function(){playing=!playing;tg.textContent=playing?'❚❚':'▶';restart();});
stage.addEventListener('pointerdown',function(e){drag=true;moved=false;sx=e.clientX;sp=pos;vel=0;lastT=performance.now();});
window.addEventListener('pointermove',function(e){if(!drag)return;var dx=e.clientX-sx;if(Math.abs(dx)>6)moved=true;if(moved){var now=performance.now(),np=sp-dx/180;vel=(np-pos)/Math.max(1,now-lastT)*16;pos=np;lastT=now;render();}});
window.addEventListener('pointerup',function(){if(!drag)return;drag=false;pos=Math.round(pos+vel*2);render();restart();setTimeout(function(){moved=false;},60);});
stage.addEventListener('click',function(e){if(moved){e.preventDefault();e.stopPropagation();}},true);
stage.querySelectorAll('img').forEach(function(i){i.draggable=false;});
render();restart();}
function init(){document.querySelectorAll('[data-cat-marquee]').forEach(initMarquee);document.querySelectorAll('[data-circular]').forEach(initCircular);}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();

/* True cylinder circular display */
(function(){
var reduced=window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches;
function visible(el){var r=el.getBoundingClientRect();return r.bottom>0&&r.top<innerHeight&&!document.hidden;}
function init(root){
var stage=root.querySelector('[data-circ-stage]'),slides=[].slice.call(root.querySelectorAll('[data-circ-slide]')),bgs=[].slice.call(root.querySelectorAll('[data-circ-bg]')),count=parseInt(root.getAttribute('data-count')||slides.length,10),n=slides.length;if(!stage||!n)return;
var pos=0,target=0,playing=!reduced,drag=false,moved=false,sx=0,sp=0,vel=0,lastT=0,timer=null;
var counter=root.querySelector('[data-circ-counter]'),dots=root.querySelector('[data-circ-dots]');
for(var i=0;i<count;i++){(function(idx){var b=document.createElement('button');b.type='button';b.setAttribute('aria-label',''+(idx+1));b.addEventListener('click',function(){go(idx);restart();});dots.appendChild(b);})(i);}
var M=null,lastCur=-1,lastF=0;function measure(){var S=stage.clientWidth||900,W=slides[0]?slides[0].offsetWidth:220,mob=S<600,r1=mob?56:44,r2=mob?70:62,s1=0.88,s2=0.76,h1=W/2*s1*Math.cos(r1*Math.PI/180)*0.95,h2=W/2*s2*Math.cos(r2*Math.PI/180)*0.9,g1=mob?20:Math.max(20,Math.min(30,S*0.026)),g2=mob?2:5,x1=W/2+g1+h1,x2=x1+h1+g2+h2;M={W:W,r1:r1,r2:r2,s1:s1,s2:s2,x1:x1,x2:x2};}function key(a,v0,v1,v2,v3){var t=a<=1?a:(a<=2?a-1:Math.min(1,a-2));return a<=1?v0+(v1-v0)*t:(a<=2?v1+(v2-v1)*t:v2+(v3-v2)*t);}window.addEventListener('resize',function(){measure();render();});function place(el,off,deep,scaleMul){if(!M)measure();
var a=Math.abs(off),sg=off<0?-1:1,x=sg*key(a,0,M.x1,M.x2,M.x2+M.W*0.18),z=key(a,0,-80,-160,-220)-deep,rot=-sg*key(a,0,M.r1,M.r2,76)*(deep?1.12:1),unused=Math.max(170,Math.min(270,stage.clientWidth*0.32)),a=Math.abs(off);
var sc=key(a,1,M.s1,M.s2,0.66)*scaleMul;
/* center + sides + outer edges, clear gaps, no overlap */
el.style.transform='translateX('+x+'px) translateZ('+z+'px) rotateY('+(-rot)+'deg) scale('+sc+')';
el.style.opacity=a>2.55?'0':key(a,1,0.97,0.92,0.35).toFixed(2);
var zi=String(100-Math.round(a*12)-(deep?30:0));if(el._zi!==zi){el._zi=zi;el.style.zIndex=zi;}}
function render(){
slides.forEach(function(el,i){var off=i-pos;off=((off%n)+n)%n;if(off>n/2)off-=n;place(el,off,0,1);var pe=Math.abs(off)<2.55?'auto':'none';if(el._pe!==pe){el._pe=pe;el.style.pointerEvents=pe;}el.setAttribute('data-off',off);});
bgs.forEach(function(el,i){var off=(i+0.5)+pos;off=((off%n)+n)%n;if(off>n/2)off-=n;place(el,off,85,0.88);});
var cur=((Math.round(target)%count)+count)%count;if(counter&&cur!==lastCur){lastCur=cur;counter.textContent=(cur+1)+' / '+count;}[].slice.call(dots.children).forEach(function(d,i){d.classList.toggle('on',i===cur);});}
function frame(now){var dt=lastF?Math.min(50,now-lastF):16.7;lastF=now;if(!drag&&pos!==target){pos+=(target-pos)*(1-Math.pow(0.915,dt/16.7));if(Math.abs(target-pos)<0.001)pos=target;}if(drag||pos!==target)render();requestAnimationFrame(frame);}
function go(idx){var cur=((Math.round(target)%n)+n)%n,d=idx-cur;if(d>n/2)d-=n;if(d<-n/2)d+=n;target=Math.round(target)+d;render();}
function step(d){target=Math.round(target)+d;render();}
function restart(){clearInterval(timer);if(playing&&!reduced)timer=setInterval(function(){if(visible(root)&&!drag)step(1);},2000);}
root.querySelector('[data-circ-next]').addEventListener('click',function(){step(1);restart();});
root.querySelector('[data-circ-prev]').addEventListener('click',function(){step(-1);restart();});
var tg=root.querySelector('[data-circ-toggle]');tg.textContent=playing?'❚❚':'▶';tg.addEventListener('click',function(){playing=!playing;tg.textContent=playing?'❚❚':'▶';restart();});
stage.addEventListener('pointerdown',function(e){drag=true;moved=false;sx=e.clientX;sp=pos;vel=0;lastT=performance.now();});
window.addEventListener('pointermove',function(e){if(!drag)return;var dx=e.clientX-sx;if(Math.abs(dx)>6)moved=true;if(moved){var now=performance.now(),np=sp-dx/170;vel=(np-pos)/Math.max(1,now-lastT)*16;pos=np;target=pos;lastT=now;}});
window.addEventListener('pointerup',function(){if(!drag)return;drag=false;target=Math.round(pos+vel*2.2);restart();setTimeout(function(){moved=false;},60);});
stage.addEventListener('click',function(e){if(moved){e.preventDefault();e.stopPropagation();return;}var s=e.target.closest('[data-circ-slide]');if(s){var off=parseFloat(s.getAttribute('data-off')||'0');if(Math.abs(off)>0.5){e.preventDefault();e.stopPropagation();target=Math.round(target)+Math.round(off);restart();}}},true);
stage.querySelectorAll('img').forEach(function(i){i.draggable=false;});
render();requestAnimationFrame(frame);restart();}
function initAll(){document.querySelectorAll('[data-circular2]').forEach(init);}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',initAll);else initAll();
})();
/* Drag smoothness: when the browser takes over a gesture for vertical page scroll (touch-action:pan-y) it fires pointercancel instead of pointerup; release any active card drag cleanly so it never sticks or fights page scrolling. */
(function(){function release(x,y,id){try{window.dispatchEvent(new PointerEvent('pointerup',{pointerId:id||0,clientX:x||0,clientY:y||0,bubbles:true}));}catch(e){}}
window.addEventListener('pointercancel',function(e){release(e.clientX,e.clientY,e.pointerId);},true);
window.addEventListener('blur',function(){release(0,0,0);});
document.addEventListener('visibilitychange',function(){if(document.hidden)release(0,0,0);});})();
