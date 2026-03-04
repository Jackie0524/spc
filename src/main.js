import gsap from 'gsap';
import { ScrollTrigger } from "gsap/ScrollTrigger";
gsap.registerPlugin(ScrollTrigger);

function fadeIn() {
    const fadeElement = document.querySelector('.fade-in');
    if (!fadeElement) return;

    gsap.fromTo(fadeElement,
        { autoAlpha: 0 },
        {
            autoAlpha: 1,
            duration: 2,
            scrollTrigger: {
                trigger: fadeElement,
                start: 'top bottom',
                end: 'bottom top',
                toggleActions: 'play none none reset',
            }
        }
    );
}
function fadeUp() {
    const fadeElements = document.querySelectorAll('.fade-up');
    if (!fadeElements.length) return;

    gsap.utils.toArray(fadeElements).forEach((target) => {
        gsap.timeline({
            scrollTrigger: {
                trigger: target,
                start: "top bottom",
                toggleActions: "play none none reverse"
            }
        }).from(target, {
            opacity: 0,
            y: 100,
            duration: 1,
        });
    });
}
function setupMenuToggle(btnId, drawerId, navId) {
    const btn = document.getElementById(btnId);
    const drawer = document.getElementById(drawerId);
    const nav = document.getElementById(navId);

    // ボタンをクリックでトグル
    btn.addEventListener("click", function () {
        const isActive = btn.getAttribute("data-active") === "true";
        const newState = isActive ? "false" : "true";

        btn.setAttribute("data-active", newState);
        drawer.setAttribute("data-active", newState);
    });

    // ドロワーをクリックで閉じる（ただし nav-main は除外）
    drawer.addEventListener("click", function (e) {
        if (nav.contains(e.target)) {
            return; // nav-main 内なら何もしない
        }
        btn.setAttribute("data-active", "false");
        drawer.setAttribute("data-active", "false");
    });
}
function initHeroTitleTop() {
    function setHeroTitleTop() {
        const header = document.getElementById('lp-header');
        const heroTitle = document.getElementById('lp-hero__title');

        if (!header || !heroTitle) return;

        const headerHeight = header.offsetHeight;
        const windowWidth = window.innerWidth;

        const offset = windowWidth >= 768 ? 80 : 40;

        heroTitle.style.top = `calc(${headerHeight}px + ${offset}px)`;
    }
    setHeroTitleTop();
    // リサイズ時に実行
    window.addEventListener('resize', setHeroTitleTop);
}
function adjustLpDecoMargin() {
    const adjust = () => {
        const topDeco = document.getElementById('lp-deco__top');
        const bottomDeco = document.getElementById('lp-deco__bottom');

        if (topDeco) {
            const topHeight = topDeco.offsetHeight;
            topDeco.style.marginTop = `${topHeight}px`;
        }

        if (bottomDeco) {
            const bottomHeight = bottomDeco.offsetHeight;
            bottomDeco.style.marginBottom = `${bottomHeight}px`;
        }
    };

    // 初回（画面読込時）
    adjust();

    // リサイズ時
    window.addEventListener('resize', adjust);
}

document.addEventListener('DOMContentLoaded', () => {
    fadeIn();
    fadeUp();
    initHeroTitleTop();
    // adjustLpDecoMargin();
});
