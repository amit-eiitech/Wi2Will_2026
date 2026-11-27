gsap.registerPlugin(ScrollTrigger);

function animateLetterReveal() {
    const headings = document.querySelectorAll(".letter-reveal");

    headings.forEach((heading) => {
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
                trigger: heading,
                start: "top 80%",
                toggleActions: "play none none reverse",
            },
            opacity: 1,
            y: 0,
            duration: 0.5,
            stagger: 0.05,
            ease: "power3.out",
        });
    });
}

function animateRevealText() {
    const elements = gsap.utils.toArray(".reveal-up");

    if (!elements.length) return;

    gsap.set(elements, {
        opacity: 0,
        y: 28,
    });

    elements.forEach((element) => {
        gsap.to(element, {
            scrollTrigger: {
                trigger: element,
                start: "top 88%",
                toggleActions: "play none none reverse",
            },
            opacity: 1,
            y: 0,
            duration: 0.8,
            ease: "power3.out",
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

document.addEventListener("DOMContentLoaded", () => {
    if (typeof lucide !== "undefined") {
        lucide.createIcons();
    }

    initNavbarScrollEffect();
    animateLetterReveal();
    animateRevealText();
});
