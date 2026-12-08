/*
 * 홈페이지 제작 랜딩(/lp/website) 동작 — 빌드 없는 정적 파일 (2026-12-08)
 * 1) 구성 상세 창 열기·탭 전환·「이 구성으로 견적 문의」
 * 2) 구성 카드 버튼 → 문의 폼의 「생각하는 구성」 미리 선택
 * 3) 접수 완료·입력 오류가 있으면 폼 위치로 이동
 * 4) 오른쪽 빠른 상담 메뉴는 첫 화면을 지난 뒤에 나타남
 * 5) 버튼 클릭을 GTM dataLayer 로 보냄(개인정보 없음 — 버튼 이름만)
 */
(function () {
    'use strict';

    var root = document.querySelector('.jc-web');
    if (!root) return;

    var planSelect = document.getElementById('lp-plan');
    var dialog = document.getElementById('lp-plan-dialog');

    function setPlan(key) {
        if (!planSelect || !key) return;
        for (var i = 0; i < planSelect.options.length; i++) {
            if (planSelect.options[i].value === key) { planSelect.value = key; return; }
        }
    }

    function goToForm() {
        var box = document.getElementById('lp-contact');
        if (!box) return;
        box.scrollIntoView({ block: 'start' });
        var first = document.getElementById('lp-name');
        if (first) { try { first.focus({ preventScroll: true }); } catch (e) { first.focus(); } }
    }

    // ── 1) 구성 상세 창
    if (dialog) {
        var tabs = dialog.querySelectorAll('[data-lp-plan-tab]');
        var panels = dialog.querySelectorAll('[data-lp-plan-panel]');
        var current = dialog.querySelector('[data-lp-plan-current]');
        var applyBtn = dialog.querySelector('[data-lp-plan-apply]');
        var activeKey = '';

        var show = function (key) {
            activeKey = key;
            for (var i = 0; i < tabs.length; i++) {
                tabs[i].setAttribute('aria-selected', tabs[i].getAttribute('data-lp-plan-tab') === key ? 'true' : 'false');
            }
            for (var j = 0; j < panels.length; j++) {
                var on = panels[j].getAttribute('data-lp-plan-panel') === key;
                panels[j].hidden = !on;
                if (on && current) current.textContent = panels[j].getAttribute('data-lp-plan-name') || '';
            }
            var body = dialog.querySelector('.jc-web-dialog__body');
            if (body) body.scrollTop = 0;
        };

        var close = function () {
            if (typeof dialog.close === 'function') dialog.close(); else dialog.removeAttribute('open');
        };

        root.addEventListener('click', function (e) {
            var opener = e.target.closest('[data-lp-plan-open]');
            if (opener) {
                show(opener.getAttribute('data-lp-plan-open'));
                if (typeof dialog.showModal === 'function') dialog.showModal(); else dialog.setAttribute('open', '');
                return;
            }
            var tab = e.target.closest('[data-lp-plan-tab]');
            if (tab) { show(tab.getAttribute('data-lp-plan-tab')); return; }
            if (e.target.closest('[data-lp-dialog-close]')) { close(); return; }
            if (e.target === dialog) { close(); } // 창 바깥(어두운 배경) 누르면 닫기
        });

        if (applyBtn) {
            applyBtn.addEventListener('click', function (e) {
                e.preventDefault();
                setPlan(activeKey);
                close();
                goToForm();
            });
        }
    }

    // ── 2) 구성 카드 버튼 → 폼 미리 선택
    root.addEventListener('click', function (e) {
        var pick = e.target.closest('a[data-lp-plan]');
        if (pick) setPlan(pick.getAttribute('data-lp-plan'));
    });

    // ── 3) 접수 완료·입력 오류 → 폼 위치로
    var done = document.getElementById('lp-done');
    var err = document.getElementById('lp-form-error') || root.querySelector('.jc-web-form [role="alert"]');
    if (done || err) {
        // 안내 문구 자체를 화면 가운데로 — 폼 상자는 휴대폰 화면보다 길어서 상자를 기준으로 맞추면 안내가 화면 밖에 걸린다
        var target = done || err;
        requestAnimationFrame(function () {
            target.scrollIntoView({ block: 'center' });
            if (done) done.focus({ preventScroll: true });
        });
    }

    // ── 4) 빠른 상담 메뉴: 첫 화면을 지나면 보이고, 문의 폼이 보이면 숨김
    var quick = root.querySelector('.jc-web-quick');
    var hero = root.querySelector('.jc-web-hero');
    var contact = document.getElementById('lp-contact');
    if (quick && hero && 'IntersectionObserver' in window) {
        var heroIn = true, contactIn = false;
        var sync = function () { quick.classList.toggle('is-on', !heroIn && !contactIn); };
        new IntersectionObserver(function (en) { heroIn = en[0].isIntersecting; sync(); }, { threshold: 0.15 }).observe(hero);
        if (contact) new IntersectionObserver(function (en) { contactIn = en[0].isIntersecting; sync(); }, { threshold: 0.2 }).observe(contact);
    } else if (quick) {
        quick.classList.add('is-on');
    }

    // ── 5) 버튼 클릭 기록(GTM)
    root.addEventListener('click', function (e) {
        var el = e.target.closest('[data-lp-cta]');
        if (!el) return;
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({ event: 'lp_cta_click', lp: 'website', cta: el.getAttribute('data-lp-cta') });
    });
})();
