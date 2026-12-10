function initRecruitMarquee() {
    const viewport = document.querySelector(".recruit-marquee-viewport");
    const track = viewport?.querySelector(".recruit-marquee-track");
    const group = track?.querySelector(".recruit-marquee-group");

    if (!viewport || !track || !group) return;

    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
    );
    let animation;

    const fillTrack = () => {
        animation?.kill();
        track.replaceChildren(group);
        gsap.set(track, { x: 0 });

        const groupWidth = group.getBoundingClientRect().width;

        if (!groupWidth) return;

        const cloneCount = Math.ceil(viewport.clientWidth / groupWidth);

        for (let index = 0; index < cloneCount; index += 1) {
            const clone = group.cloneNode(true);

            clone.setAttribute("aria-hidden", "true");
            track.append(clone);
        }

        if (reducedMotion.matches) return;

        animation = gsap.to(track, {
            x: -groupWidth,
            duration: groupWidth / 12,
            ease: "none",
            repeat: -1,
        });
    };

    fillTrack();

    const resizeObserver = new ResizeObserver(fillTrack);

    resizeObserver.observe(viewport);
    resizeObserver.observe(group);
    reducedMotion.addEventListener("change", fillTrack);
}

document.addEventListener("DOMContentLoaded", initRecruitMarquee);