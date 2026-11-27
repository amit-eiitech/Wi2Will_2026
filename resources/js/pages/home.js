gsap.registerPlugin(ScrollTrigger);

const marqueeDistance = 33.333;

function initConceptMarquees() {
    gsap.fromTo(
        ".concept-marquee-top",
        { xPercent: -50 },
        {
            xPercent: -50 - marqueeDistance,
            duration: 18,
            ease: "none",
            repeat: -1,
        },
    );

    gsap.fromTo(
        ".concept-marquee-bottom",
        { xPercent: -50 - marqueeDistance },
        {
            xPercent: -50,
            duration: 20,
            ease: "none",
            repeat: -1,
        },
    );
}

function animateAboutOrbit() {
    const orbit = document.querySelector(".about-orbit");

    if (!orbit) return;

    gsap.to(orbit, {
        rotation: 360,
        duration: 18,
        ease: "none",
        repeat: -1,
    });
}

function animateHeroArrows() {
    const hero = document.querySelector(".hero-section");
    const topArrow = hero?.querySelector(".hero-arrow-top");
    const bottomArrow = hero?.querySelector(".hero-arrow-bottom");

    if (!hero || !topArrow || !bottomArrow) return;

    gsap.fromTo(
        topArrow,
        { x: -200 },
        {
            x: 80,
            ease: "none",
            scrollTrigger: {
                trigger: hero,
                start: "top 85%",
                end: "bottom 15%",
                scrub: 1,
                invalidateOnRefresh: true,
            },
        },
    );

    gsap.fromTo(
        bottomArrow,
        { x: () => -window.innerWidth * 0.3 },
        {
            x: 700,
            ease: "none",
            scrollTrigger: {
                trigger: hero,
                start: "top 85%",
                end: "bottom 15%",
                scrub: 1,
                invalidateOnRefresh: true,
            },
        },
    );
}

function initCultureVideo() {
    const cultureSection = document.querySelector(".culture-video-section");
    const iframe = cultureSection?.querySelector("iframe");

    if (!cultureSection || !iframe || !window.Vimeo?.Player) return;

    const player = new window.Vimeo.Player(iframe);
    let hasEntered = false;
    let isVisible = false;

    const handlePlaybackError = (error) => {
        console.error("Unable to play the culture video.", error);
    };

    const observer = new IntersectionObserver(([entry]) => {
        isVisible = entry.isIntersecting;

        if (isVisible) {
            hasEntered = true;
            player
                .setMuted(true)
                .then(() => (isVisible ? player.play() : Promise.resolve()))
                .catch(handlePlaybackError);

            return;
        }

        if (hasEntered) {
            player.pause().catch(handlePlaybackError);
        }
    }, { threshold: 0.25 });

    observer.observe(iframe);
}

function initBusinessMarquees() {
    const rows = gsap.utils.toArray(".business-row");

    const marquees = [];

    rows.forEach((row) => {
        const track = row.querySelector(".business-track");
        const originalContent = row.querySelector(".business-images");

        if (!track || !originalContent) return;

        const template = originalContent.cloneNode(true);
        const direction = row.dataset.direction || "left";
        const duration = Number(row.dataset.speed) || 60;
        let tween;

        function createMarquee() {
            if (tween) {
                tween.kill();
            }

            const content = template.cloneNode(true);

            track.replaceChildren(content);

            const originalImages = Array.from(content.children);

            while (content.scrollWidth < window.innerWidth * 1.5) {
                originalImages.forEach((img) => {
                    content.appendChild(img.cloneNode(true));
                });
            }

            const secondContent = content.cloneNode(true);

            secondContent.setAttribute("aria-hidden", "true");
            secondContent.querySelectorAll("img").forEach((img) => {
                img.alt = "";
            });

            track.appendChild(secondContent);

            const distance = content.offsetWidth;

            if (direction === "right") {
                tween = gsap.fromTo(
                    track,
                    { x: -distance },
                    {
                        x: 0,
                        duration,
                        ease: "none",
                        repeat: -1,
                    },
                );
            } else {
                tween = gsap.to(track, {
                    x: -distance,
                    duration,
                    ease: "none",
                    repeat: -1,
                });
            }
        }

        marquees.push(createMarquee);
        row._rebuildMarquee = createMarquee;
    });

    const images = Array.from(document.querySelectorAll(".business-images img"));

    Promise.all(
        images.map((img) => {
            if (img.complete) {
                return Promise.resolve();
            }

            return new Promise((resolve) => {
                img.addEventListener("load", resolve, { once: true });
                img.addEventListener("error", resolve, { once: true });
            });
        }),
    ).then(() => {
        marquees.forEach((init) => init());
    });

    let resizeTimer;

    window.addEventListener("resize", () => {
        clearTimeout(resizeTimer);

        resizeTimer = setTimeout(() => {
            rows.forEach((row) => {
                row._rebuildMarquee?.();
            });
        }, 250);
    });
}

document.addEventListener("DOMContentLoaded", () => {
    initConceptMarquees();
    animateAboutOrbit();
    animateHeroArrows();
    initCultureVideo();
    initBusinessMarquees();
});
