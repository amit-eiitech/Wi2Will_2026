gsap.registerPlugin(ScrollTrigger);

document.addEventListener("DOMContentLoaded", () => {
    const stage = document.querySelector(".philosophy");
    const section = document.querySelector(".philosophy-section");
    const rows = gsap.utils.toArray(".philosophy-row");
    if (!stage || !section || !rows.length) return;

    const mm = gsap.matchMedia();

    mm.add("(min-width: 768px)", () => {
        const contents = rows.map((r) =>
            r.querySelector(".philosophy-content"),
        );
        const medias = rows.map((r) => r.querySelector(".philosophy-media"));

        rows.forEach((_, i) => {
            if (i === 0) return;
            gsap.set(contents[i], { y: 80, opacity: 0 });
            gsap.set(medias[i], { opacity: 0 });
        });

        const tl = gsap.timeline({
            defaults: { ease: "none" },
            scrollTrigger: {
                trigger: stage,
                start: "top top",
                end: () => "+=" + window.innerHeight * rows.length,
                pin: true,
                scrub: 0.8,
                anticipatePin: 1,
                invalidateOnRefresh: true,
            },
        });

        const T = 0.5;

        for (let i = 1; i < rows.length; i++) {
            const at = i - 1 + 0.5;

            tl.to(
                contents[i - 1],
                { y: -80, opacity: 0, duration: T, ease: "power2.in" },
                at,
            )
                .to(medias[i - 1], { opacity: 0, duration: T }, at)
                .to(
                    contents[i],
                    { y: 0, opacity: 1, duration: T, ease: "power2.out" },
                    at + 0.15,
                )
                .to(medias[i], { opacity: 1, duration: T }, at);
        }

        tl.to({}, { duration: 0.5 });
    });
});
