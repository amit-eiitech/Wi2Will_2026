gsap.registerPlugin(ScrollTrigger);

const marqueeDistance = 33.333;
const minimumLoaderDuration = 1000;

function waitForHeroVideo(video) {
    if (!video || video.readyState >= HTMLMediaElement.HAVE_CURRENT_DATA) {
        return Promise.resolve();
    }

    return new Promise((resolve) => {
        const handleLoadedData = () => {
            video.removeEventListener("error", handleError);
            resolve();
        };

        const handleError = () => {
            video.removeEventListener("loadeddata", handleLoadedData);
            console.error("The home hero video failed to load.", video.error);
            resolve();
        };

        video.addEventListener("loadeddata", handleLoadedData, { once: true });
        video.addEventListener("error", handleError, { once: true });
    });
}

function initHomeLoader() {
    const loader = document.querySelector(".home-loader");
    const countdown = loader?.querySelector("[data-home-loader-count]");

    if (!loader || !countdown) return;

    const heroVideo = document.querySelector(".hero-section video");
    const startTime = performance.now();

    let videoLoaded =
        !heroVideo ||
        heroVideo.readyState >= HTMLMediaElement.HAVE_CURRENT_DATA;
    const videoPromise = waitForHeroVideo(heroVideo).then(() => {
        videoLoaded = true;
    });

    const minimumDuration = new Promise((resolve) => {
        const updateCountdown = () => {
            const elapsed = performance.now() - startTime;
            const progress = Math.min(1, elapsed / minimumLoaderDuration);
            const maxPercentage = videoLoaded ? 100 : 99;
            const percentage = Math.min(
                maxPercentage,
                Math.floor(progress * 100),
            );

            countdown.textContent = `${percentage}%`;

            if (elapsed >= minimumLoaderDuration) {
                resolve();
                return;
            }

            window.requestAnimationFrame(updateCountdown);
        };

        window.requestAnimationFrame(updateCountdown);
    });

    Promise.all([minimumDuration, videoPromise]).then(() => {
        countdown.textContent = "100%";
        loader.classList.add("is-complete");

        if (heroVideo) {
            heroVideo.play().catch(() => {});
        }

        window.setTimeout(() => {
            loader.hidden = true;
            window.dispatchEvent(new CustomEvent("home:loader-complete"));
        }, 500);
    });
}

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

function animateAboutCollage() {
    const collage = document.querySelector(".about-collage");
    const revealGroup = document.querySelector("#about [data-reveal-group]");

    if (!collage || !revealGroup) return;

    const motion = gsap.matchMedia();

    motion.add({
        desktop: "(min-width: 1024px)",
        mobile: "(max-width: 1023px)",
        animate: "(prefers-reduced-motion: no-preference)",
    }, (context) => {
        if (!context.conditions.animate) return;

        gsap.from(collage.children, {
            scale: 0.15,
            opacity: 0,
            duration: 1.1,
            stagger: 0.12,
            ease: "elastic.out(1, 0.35)",
            scrollTrigger: {
                trigger: context.conditions.desktop ? revealGroup : collage,
                start: "top 85%",
                once: true,
            },
        });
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

    const observer = new IntersectionObserver(
        ([entry]) => {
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
        },
        { threshold: 0.25 },
    );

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

    const images = Array.from(
        document.querySelectorAll(".business-images img"),
    );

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
    initHomeLoader();
    initConceptMarquees();
    animateAboutOrbit();
    const homeLoader = document.querySelector(".home-loader");

    if (homeLoader && !homeLoader.hidden) {
        window.addEventListener("home:loader-complete", animateAboutCollage, { once: true });
    } else {
        animateAboutCollage();
    }

    animateHeroArrows();
    initCultureVideo();
    initBusinessMarquees();
});
