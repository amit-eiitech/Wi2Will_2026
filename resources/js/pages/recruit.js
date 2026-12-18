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

function initJobDepartmentTabs() {
    const tabContainer = document.querySelector("[data-job-tabs]");

    if (!tabContainer) return;

    const tabs = Array.from(tabContainer.querySelectorAll("[data-job-tab]"));
    const panels = Array.from(tabContainer.querySelectorAll("[data-job-panel]"));

    const activateTab = (selectedTab) => {
        tabs.forEach((tab) => {
            const isSelected = tab === selectedTab;
            tab.setAttribute("aria-selected", String(isSelected));
            tab.tabIndex = isSelected ? 0 : -1;
        });

        panels.forEach((panel) => {
            panel.hidden = panel.id !== selectedTab.getAttribute("aria-controls");
        });
    };

    tabs.forEach((tab, index) => {
        tab.addEventListener("click", () => activateTab(tab));

        tab.addEventListener("keydown", (event) => {
            if (!["ArrowRight", "ArrowDown", "ArrowLeft", "ArrowUp"].includes(event.key)) return;

            event.preventDefault();
            const direction = ["ArrowRight", "ArrowDown"].includes(event.key) ? 1 : -1;
            const nextIndex = (index + direction + tabs.length) % tabs.length;
            tabs[nextIndex].focus();
            activateTab(tabs[nextIndex]);
        });
    });
}

function initChartReveal() {
    const charts = gsap.utils.toArray(".recruit-chart-reveal > div");

    if (!charts.length) return;

    gsap.matchMedia().add("(prefers-reduced-motion: no-preference)", () => {
        const revealed = new WeakSet();

        gsap.set(charts, { opacity: 0, scale: 0.6 });

        const reveal = (batch) => {
            const pending = batch.filter((chart) => !revealed.has(chart));

            if (!pending.length) return;

            pending.forEach((chart) => revealed.add(chart));

            gsap.to(pending, {
                opacity: 1,
                scale: 1,
                duration: 0.8,
                stagger: 0.12,
                ease: "elastic.out(1, 0.45)",
            });
        };

        ScrollTrigger.batch(charts, {
            start: "top 90%",
            onEnter: reveal,
            onEnterBack: reveal,
        });
    });
}

document.addEventListener("DOMContentLoaded", () => {
    initRecruitMarquee();
    initJobDepartmentTabs();
    initChartReveal();
});