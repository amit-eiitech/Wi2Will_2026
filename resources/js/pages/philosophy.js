gsap.registerPlugin(ScrollTrigger);

document.addEventListener("DOMContentLoaded", () => {
    const section = document.querySelector(".card-stack-section");
    const cards = gsap.utils.toArray(".card-stack-card");

    if (!section || cards.length !== 5) return;

    gsap.matchMedia().add("(prefers-reduced-motion: no-preference)", () => {
        cards.forEach((card, index) => {
            if (index === 0) {
                gsap.set(card, {
                    y: 0,
                    scale: 1,
                    opacity: 1,
                    zIndex: cards.length,
                });
            } else {
                gsap.set(card, {
                    y: 160,
                    scale: 1,
                    opacity: 0,
                    zIndex: cards.length - index,
                });
            }
        });

        const timeline = gsap.timeline({
            defaults: { ease: "power2.inOut" },
            scrollTrigger: {
                trigger: section,
                start: "top top",
                end: "bottom bottom",
                scrub: 1,
                invalidateOnRefresh: true,
            },
        });

        cards.slice(1).forEach((card, index) => {
            const previousCard = cards[index];
            const position = index + 1;

            timeline
                .to(
                    previousCard,
                    {
                        y: -36,
                        scale: 0.82,
                        opacity: 0.35,
                        zIndex: 1,
                        duration: 1,
                    },
                    position - 1,
                )
                .to(
                    card,
                    {
                        y: 0,
                        scale: 1,
                        opacity: 1,
                        zIndex: cards.length,
                        duration: 1,
                    },
                    position - 1,
                );
        });
    });
});
