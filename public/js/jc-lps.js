/*
 * 구글 상위노출 · GEO · 네이버 플레이스 광고 랜딩(/lp/seo) 동작 — 빌드 없는 정적 파일 (2026-12-10)
 * 1) 첫 화면 순위판: 탭(구글 · AI 답변 · 플레이스)이 차례로 돌고, 누르면 그 탭에 멈춘다
 * 2) 화면에 들어온 그림에 .is-in 을 붙여 한 번만 그려지게 한다(그래프 선 · 목록 · 계단)
 * 3) 「이 서비스로 상담」 버튼 → 문의 폼의 「관심 서비스」 미리 선택
 * 4) 접수 완료·입력 오류가 있으면 폼 위치로 이동
 * 5) 오른쪽 빠른 상담 메뉴는 첫 화면을 지난 뒤에 나타남
 * 6) 버튼 클릭을 GTM dataLayer 로 보냄(개인정보 없음 — 버튼 이름만)
 */
(function () {
    'use strict';

    var root = document.querySelector('.jc-lps');
    if (!root) return;

    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ── 1) 순위판 탭
    var board = root.querySelector('[data-lps-board]');
    if (board) {
        var tabs = board.querySelectorAll('[data-lps-tab]');
        var panes = board.querySelectorAll('[data-lps-pane]');
        var order = [];
        var timer = null;
        var visible = true;
        var i;
        for (i = 0; i < tabs.length; i++) order.push(tabs[i].getAttribute('data-lps-tab'));

        var show = function (key) {
            for (var a = 0; a < tabs.length; a++) {
                var on = tabs[a].getAttribute('data-lps-tab') === key;
                tabs[a].setAttribute('aria-selected', on ? 'true' : 'false');
                tabs[a].tabIndex = on ? 0 : -1;
            }
            for (var b = 0; b < panes.length; b++) {
                var match = panes[b].getAttribute('data-lps-pane') === key;
                panes[b].classList.toggle('is-on', match);
                panes[b].setAttribute('aria-hidden', match ? 'false' : 'true');
            }
            board.setAttribute('data-lps-current', key);
        };

        var next = function () {
            var cur = order.indexOf(board.getAttribute('data-lps-current') || order[0]);
            show(order[(cur + 1) % order.length]);
        };

        var stop = function () { if (timer) { clearInterval(timer); timer = null; } };
        // 한 탭의 움직임 한 바퀴(9초)가 끝나면 다음 탭으로
        var start = function () { stop(); if (!reduce && visible && order.length > 1) timer = setInterval(next, 9000); };

        board.addEventListener('click', function (e) {
            var tab = e.target.closest('[data-lps-tab]');
            if (!tab) return;
            show(tab.getAttribute('data-lps-tab'));
            stop();
            board.setAttribute('data-lps-held', '1'); // 직접 고른 뒤에는 자동으로 넘기지 않는다
        });
        board.addEventListener('keydown', function (e) {
            if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
            var cur = order.indexOf(board.getAttribute('data-lps-current') || order[0]);
            var to = order[(cur + (e.key === 'ArrowRight' ? 1 : order.length - 1)) % order.length];
            show(to);
            stop();
            board.setAttribute('data-lps-held', '1');
            var btn = board.querySelector('[data-lps-tab="' + to + '"]');
            if (btn) btn.focus();
        });

        show(order[0]);
        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (en) {
                visible = en[0].isIntersecting;
                if (visible && !board.getAttribute('data-lps-held')) start(); else stop();
            }, { threshold: 0.2 }).observe(board);
        } else {
            start();
        }
    }

    // ── 2) 화면에 들어오면 한 번 그리기
    var ins = root.querySelectorAll('[data-lps-in]');
    if (ins.length) {
        if ('IntersectionObserver' in window && !reduce) {
            var io = new IntersectionObserver(function (entries) {
                for (var k = 0; k < entries.length; k++) {
                    if (entries[k].isIntersecting) {
                        entries[k].target.classList.add('is-in');
                        io.unobserve(entries[k].target);
                    }
                }
            }, { threshold: 0.25, rootMargin: '0px 0px -8% 0px' });
            for (i = 0; i < ins.length; i++) io.observe(ins[i]);
        } else {
            for (i = 0; i < ins.length; i++) ins[i].classList.add('is-in');
        }
    }

    // ── 3) 관심 서비스 미리 선택
    var topic = document.getElementById('lp-topic');
    root.addEventListener('click', function (e) {
        var pick = e.target.closest('a[data-lps-topic]');
        if (!pick || !topic) return;
        var key = pick.getAttribute('data-lps-topic');
        for (var t = 0; t < topic.options.length; t++) {
            if (topic.options[t].value === key) { topic.value = key; return; }
        }
    });

    // ── 4) 접수 완료·입력 오류 → 폼 위치로
    var done = document.getElementById('lp-done');
    var err = document.getElementById('lp-form-error') || root.querySelector('.jc-web-form [role="alert"]');
    if (done || err) {
        var target = done || err;
        requestAnimationFrame(function () {
            target.scrollIntoView({ block: 'center' });
            if (done) { try { done.focus({ preventScroll: true }); } catch (x) { done.focus(); } }
        });
    }

    // ── 5) 빠른 상담 메뉴: 첫 화면을 지나면 보이고, 문의 폼이 보이면 숨김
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

    // ── 6) 버튼 클릭 기록(GTM)
    root.addEventListener('click', function (e) {
        var el = e.target.closest('[data-lp-cta]');
        if (!el) return;
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({ event: 'lp_cta_click', lp: 'seo', cta: el.getAttribute('data-lp-cta') });
    });
})();
