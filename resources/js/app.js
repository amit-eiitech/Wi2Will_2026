gsap.registerPlugin(ScrollTrigger);

function animateLetterReveal() {
    const headings = document.querySelectorAll(".letter-reveal");

    headings.forEach((heading) => {
        const revealGroup = heading.closest("[data-reveal-group]");
        const walker = document.createTreeWalker(heading, NodeFilter.SHOW_TEXT);
        const textNodes = [];

        while (walker.nextNode()) {
            textNodes.push(walker.currentNode);
        }

        const letters = [];

        textNodes.forEach((textNode) => {
            const text = textNode.textContent;
            const fragment = document.createDocumentFragment();

            [...text].forEach((char) => {
                const span = document.createElement("span");

                span.textContent = char === " " ? "\u00A0" : char;
                span.style.display = "inline-block";

                fragment.appendChild(span);
                letters.push(span);
            });

            textNode.parentNode.replaceChild(fragment, textNode);
        });

        gsap.set(letters, {
            opacity: 0,
            y: 30,
        });

        gsap.to(letters, {
            scrollTrigger: {
                trigger: revealGroup || heading,
                start: revealGroup ? "top 85%" : "top 80%",
                toggleActions: "play none none reverse",
            },
            opacity: 1,
            y: 0,
            duration: 0.5,
            stagger: 0.06,
            ease: "back.out(1.7)",
        });
    });
}

function animateRevealText() {
    const elements = gsap.utils.toArray(".reveal-up");

    if (!elements.length) return;

    gsap.set(elements, {
        opacity: 0,
        y: 24,
    });

    elements.forEach((element) => {
        const revealGroup = element.closest("[data-reveal-group]");
        const delay = Number.parseFloat(element.dataset.revealDelay) || 0;

        gsap.to(element, {
            scrollTrigger: {
                trigger: revealGroup || element,
                start: revealGroup ? "top 85%" : "top 88%",
                toggleActions: "play none none reverse",
            },
            opacity: 1,
            y: 0,
            duration: 0.7,
            delay,
            ease: "back.out(2.5)",
        });
    });
}

function animateStaggeredRevealText() {
    const containers = gsap.utils.toArray(".reveal-up-stagger");

    if (!containers.length) return;

    containers.forEach((container) => {
        const revealGroup = container.closest("[data-reveal-group]");
        const children = Array.from(container.children);

        if (!children.length) return;

        const delay = Number.parseFloat(container.dataset.revealDelay) || 0;

        gsap.set(children, {
            opacity: 0,
            y: 24,
        });

        gsap.to(children, {
            scrollTrigger: {
                trigger: revealGroup || container,
                start: revealGroup ? "top 85%" : "top 88%",
                toggleActions: "play none none reverse",
            },
            opacity: 1,
            y: 0,
            duration: 0.6,
            delay,
            stagger: 0.1,
            ease: "back.out(2.5)",
        });
    });
}

function animateOpacityReveal() {
    const elements = gsap.utils.toArray(".reveal-opacity");

    if (!elements.length) return;

    gsap.set(elements, {
        opacity: 0,
    });

    elements.forEach((element) => {
        const delay = Number.parseFloat(element.dataset.revealDelay) || 0;

        gsap.to(element, {
            scrollTrigger: {
                trigger: element,
                start: "top 88%",
                toggleActions: "play none none reverse",
            },
            opacity: 1,
            duration: 0.8,
            delay,
            ease: "power1.out",
        });
    });
}

function initNavbarScrollEffect() {
    const header = document.getElementById("site-header");

    if (!header) return;

    const handleScroll = () => {
        if (window.scrollY > 40) {
            header.classList.add("scrolled");
        } else {
            header.classList.remove("scrolled");
        }
    };

    window.addEventListener("scroll", handleScroll, {
        passive: true,
    });

    handleScroll();
}

function initScrollToTopButton() {
    const button = document.getElementById("scroll-to-top");

    if (!button) return;

    const toggleButton = () => {
        const isVisible = window.scrollY > 300;

        button.classList.toggle("is-visible", isVisible);
        button.setAttribute("aria-hidden", String(!isVisible));
        button.tabIndex = isVisible ? 0 : -1;
    };

    button.addEventListener("click", () => {
        window.scrollTo({
            top: 0,
            behavior: "smooth",
        });
    });

    window.addEventListener("scroll", toggleButton, {
        passive: true,
    });

    toggleButton();
}

document.addEventListener("DOMContentLoaded", () => {
    if (typeof lucide !== "undefined") {
        lucide.createIcons();
    }

    initNavbarScrollEffect();
    initScrollToTopButton();

    const initPageRevealAnimations = () => {
        animateLetterReveal();
        animateRevealText();
        animateStaggeredRevealText();
        animateOpacityReveal();

        requestAnimationFrame(() => {
            ScrollTrigger.refresh();
        });
    };

    const homeLoader = document.querySelector(".home-loader");

    if (homeLoader && !homeLoader.hidden) {
        window.addEventListener(
            "home:loader-complete",
            initPageRevealAnimations,
            { once: true },
        );
    } else {
        initPageRevealAnimations();
    }
});
