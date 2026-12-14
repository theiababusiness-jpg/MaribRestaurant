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
