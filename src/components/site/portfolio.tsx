"use client";

import { useRef } from "react";
import { ChevronLeft, ChevronRight } from "lucide-react";
import type { PortfolioContent } from "@/lib/site-content";

export function Portfolio({ content }: { content: PortfolioContent }) {
  const trackRef = useRef<HTMLDivElement>(null);

  const scrollBy = (dir: 1 | -1) => {
    const track = trackRef.current;
    if (!track) return;
    const card = track.querySelector<HTMLElement>("[data-card]");
    const step = card ? card.offsetWidth + 12 : 220;
    track.scrollBy({ left: dir * step, behavior: "smooth" });
  };

  return (
    <section id="portfolio" className="relative py-4 lg:py-5">
      <div className="mx-auto max-w-[1210px] px-4 sm:px-6 lg:px-8">
        <div className="mx-auto max-w-2xl text-center">
          <p className="font-heading text-xs font-bold tracking-wider text-agency-green [text-shadow:0_0_14px_rgba(82,222,79,0.4)]">
            {content.eyebrow}
          </p>
          <h2 className="mt-2.5 font-heading text-[23px] font-extrabold leading-tight tracking-tight sm:text-[26px]">
            {content.titleParts.map((p, i) => (
              <span
                key={i}
                className={p.color === "green" ? "text-agency-green text-glow" : "text-white"}
              >
                {p.text}
              </span>
            ))}
          </h2>
        </div>

        <div className="relative mt-6">
          {/* Circular carousel arrows at the edges, like the reference */}
          <button
            type="button"
            onClick={() => scrollBy(-1)}
            aria-label="Previous projects"
            className="absolute -left-3 top-1/2 z-10 hidden h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full border border-agency-green/40 bg-agency-bg/90 text-agency-green backdrop-blur transition-all hover:bg-agency-green hover:text-agency-bg md:flex lg:-left-5"
          >
            <ChevronLeft className="h-4 w-4" aria-hidden="true" />
          </button>
          <button
            type="button"
            onClick={() => scrollBy(1)}
            aria-label="Next projects"
            className="absolute -right-3 top-1/2 z-10 hidden h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full border border-agency-green/40 bg-agency-bg/90 text-agency-green backdrop-blur transition-all hover:bg-agency-green hover:text-agency-bg md:flex lg:-right-5"
          >
            <ChevronRight className="h-4 w-4" aria-hidden="true" />
          </button>

          {/* Scrollable track — 5 compact cards visible on desktop, like the reference */}
          <div
            ref={trackRef}
            className="custom-scrollbar flex snap-x snap-mandatory gap-3 overflow-x-auto pb-3"
            role="region"
            aria-label="Portfolio projects carousel"
          >
            {content.items.map((item) => (
              <article
                key={item.title}
                data-card
                className="w-[78%] shrink-0 snap-start overflow-hidden rounded-xl border border-agency-border bg-agency-panel/70 transition-colors hover:border-agency-green/40 sm:w-[46%] lg:w-[23.2%]"
              >
                {/* Browser chrome bar */}
                <div
                  className="flex h-6 items-center gap-1.5 border-b border-agency-border bg-agency-bg/80 px-3"
                  aria-hidden="true"
                >
                  <span className="h-1.5 w-1.5 rounded-full bg-agency-green/50" />
                  <span className="h-1.5 w-1.5 rounded-full bg-agency-green/30" />
                  <span className="h-1.5 w-1.5 rounded-full bg-agency-green/20" />
                </div>
                <div className="relative h-[112px] overflow-hidden">
                  <img
                    src={item.image}
                    alt={`${item.title} — ${item.tag.toLowerCase()} website project`}
                    className="h-full w-full object-cover transition-transform duration-500 hover:scale-105"
                    loading="lazy"
                  />
                </div>
                <div className="p-3">
                  <p className="font-heading text-[9.5px] font-bold tracking-[0.18em] text-agency-green/80">
                    {item.tag}
                  </p>
                  <h3 className="mt-1 font-heading text-[12.5px] font-bold text-white">
                    {item.title}
                  </h3>
                  <p className="mt-1 font-heading text-[16px] font-extrabold leading-none text-agency-green [text-shadow:0_0_18px_rgba(82,222,79,0.65)]">
                    {item.stat}
                  </p>
                  <p className="mt-1 text-[10px] leading-snug text-agency-dim">{item.caption}</p>
                </div>
              </article>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
}
