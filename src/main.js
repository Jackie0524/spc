import gsap from 'gsap';
import { ScrollTrigger } from "gsap/ScrollTrigger";
gsap.registerPlugin(ScrollTrigger);
import Swiper from 'swiper';
import { Autoplay, EffectFade } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/effect-fade';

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
function initTopMenuToggle() {
    const btn = document.getElementById('top-menu');
    const nav = document.getElementById('top-nav');
    if (!btn || !nav) return;
    function checkWidth() {
        if (window.innerWidth >= 768) {
            nav.setAttribute('data-active', 'true');
            btn.setAttribute('data-active', 'false');
        } else {
            // 768以下は状態を揃える
            const state = btn.getAttribute('data-active') || 'false';
            btn.setAttribute('data-active', state);
            nav.setAttribute('data-active', state);
        }
    }
    btn.addEventListener('click', () => {
        if (window.innerWidth >= 768) return;
        const isActive = btn.getAttribute('data-active') === 'true';
        const newState = isActive ? 'false' : 'true';
        btn.setAttribute('data-active', newState);
        nav.setAttribute('data-active', newState);
    });
    checkWidth();
    window.addEventListener('resize', checkWidth);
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
function initTopSlider() {
    const slider = document.getElementById('top-hero');
    if (!slider) return;
    new Swiper('#top-hero', {
        modules: [Autoplay, EffectFade],
        effect: 'fade',
        fadeEffect: {
            crossFade: true
        },
        autoplay: {
            delay: 10000,
            disableOnInteraction: false
        },
        loop: true,
        speed: 1000
    });
}
function initHeaderMenuToggle() {
    const btn = document.getElementById('header-menu');

    if (!btn) return;

    btn.addEventListener('click', () => {
        const targets = document.querySelectorAll('[data-active]');

        targets.forEach(el => {
            const state = el.getAttribute('data-active') === 'true';
            el.setAttribute('data-active', !state);
        });
    });
}
function splitTextAnimation(selector, delay = 0.05) {
    const el = document.querySelector(selector);
    if (!el) return;
    const words = el.textContent.trim().split(" ");
    el.textContent = "";
    let index = 0;
    words.forEach((word, w) => {
        const wordSpan = document.createElement("span");
        wordSpan.className = "word";
        [...word].forEach(char => {
            const span = document.createElement("span");
            span.textContent = char;
            span.style.animationDelay = `${index * delay}s`;
            wordSpan.appendChild(span);
            index++;
        });
        el.appendChild(wordSpan);
        if (w < words.length - 1) {
            el.appendChild(document.createTextNode(" "));
        }
    });
}
function smoothScroll(headerSelector = null) {
    document.addEventListener('click', (e) => {
        const link = e.target.closest('a[href^="#"]');
        if (!link) return;
        const id = link.getAttribute('href');
        if (id === '#') return;
        const target = document.querySelector(id);
        if (!target) return;
        e.preventDefault();
        let offset = 0;
        if (headerSelector) {
            const header = document.querySelector(headerSelector);
            if (header) offset = header.offsetHeight;
        }
        const position =
            target.getBoundingClientRect().top +
            window.scrollY -
            offset;
        window.scrollTo({
            top: position,
            behavior: 'smooth'
        });
    });
}
function validateCheckboxGroup({ form, name, otherValue = null, otherInput = null }) {
    const checkboxes = form.querySelectorAll(`input[name="${name}"]`);
    const checked = [...checkboxes].filter(el => el.checked);

    // checkbox error reset
    checkboxes.forEach(el => el.setCustomValidity(''));

    if (checked.length === 0) {
        checkboxes[0].setCustomValidity('Please select at least one language.');
        checkboxes[0].reportValidity();
        return false;
    }

    if (otherValue && otherInput) {
        const otherCheck = [...checkboxes].find(el => el.value === otherValue);
        const otherField = form.querySelector(otherInput);

        otherField.setCustomValidity('');

        if (otherCheck?.checked && otherField.value.trim() === '') {
            otherField.setCustomValidity('Please specify the "Other" language.');
            otherField.reportValidity();
            return false;
        }
    }

    return true;
}

function initFormValidation() {
    const form = document.querySelector('form');
    if (!form) return;

    const checkboxes = form.querySelectorAll('input[name="form02[]"]');

    // change時にエラー解除
    checkboxes.forEach(cb => {
        cb.addEventListener('change', () => {
            checkboxes.forEach(el => el.setCustomValidity(''));
        });
    });

    form.addEventListener('submit', e => {
        if (!validateCheckboxGroup({
            form,
            name: 'form02[]',
            otherValue: 'Other',
            otherInput: 'input[name="form02_other"]'
        })) {
            e.preventDefault();
        }
    });
}

initFormValidation();
document.addEventListener('DOMContentLoaded', () => {
    fadeIn();
    fadeUp();
    initHeroTitleTop();
    initTopSlider();
    initTopMenuToggle();
    initHeaderMenuToggle();
    splitTextAnimation("#hero-title");
    smoothScroll('#header');
    initFormValidation();
});
