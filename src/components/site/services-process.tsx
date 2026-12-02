"use client";

import { ArrowUpRight } from "lucide-react";
import { SiteIcon } from "./icon-map";
import type { ServicesContent, ProcessContent } from "@/lib/site-content";

export function Services({ content }: { content: ServicesContent }) {
  return (
    <section id="services" className="relative py-4 lg:py-5">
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
          <p className="mt-2.5 text-[13px] leading-relaxed text-agency-dim">{content.subtitle}</p>
        </div>

        {/* Reference: 6 compact cards in a single row */}
        <div className="mt-6 grid grid-cols-2 gap-3 lg:grid-cols-6">
          {content.cards.map((card) => (
            <article
              key={card.title}
              className="group relative rounded-xl border border-agency-border bg-agency-panel/70 p-4 transition-all duration-300 hover:border-agency-green/40 hover:bg-agency-panel hover:shadow-[0_0_24px_rgba(82,222,79,0.08)]"
            >
              <div className="flex h-9 w-9 items-center justify-center rounded-lg border border-agency-green/30 bg-agency-green/10 shadow-[0_0_14px_rgba(82,222,79,0.14)]">
                <SiteIcon name={card.icon} className="h-[17px] w-[17px] text-agency-green" />
              </div>
              <h3 className="mt-3 font-heading text-[13px] font-bold leading-snug text-white">
                {card.title}
              </h3>
              <p className="mt-1.5 text-[11px] leading-snug text-agency-dim">{card.description}</p>
              <ArrowUpRight
                className="absolute right-3.5 top-3.5 h-3.5 w-3.5 text-agency-green/40 transition-all duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-agency-green"
                aria-hidden="true"
              />
            </article>
          ))}
        </div>
      </div>
    </section>
  );
}

export function Process({ content }: { content: ProcessContent }) {
  return (
    <section id="about" className="relative py-4 lg:py-5">
      {/* subtle divider glow */}
      <div
        className="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-agency-green/25 to-transparent"
        aria-hidden="true"
      />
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
            <span
              className="cursor-blink ml-1 inline-block h-[0.95em] w-[0.55em] translate-y-[0.15em] bg-agency-green"
              aria-hidden="true"
            />
          </h2>
        </div>

        {/* Reference: 5 compact step cards with arrow connectors */}
        <ol className="mt-6 grid grid-cols-2 gap-2.5 sm:grid-cols-3 lg:grid-cols-5">
          {content.steps.map((step, i) => (
            <li
              key={step.title}
              className="relative flex flex-col rounded-xl border border-agency-border bg-gradient-to-b from-agency-panel to-agency-bg/60 p-4 transition-colors hover:border-agency-green/40"
            >
              <div className="flex items-center gap-1.5">
                {step.icons.map((ic) => (
                  <span
                    key={ic}
                    className="flex h-7 w-7 items-center justify-center rounded-md border border-agency-green/30 bg-agency-green/10"
                  >
                    <SiteIcon name={ic} className="h-3.5 w-3.5 text-agency-green" />
                  </span>
                ))}
              </div>
              <h3 className="mt-3 font-heading text-[12.5px] font-bold text-white">
                {step.title}
              </h3>
              <p className="mt-1.5 text-[10.5px] leading-snug text-agency-dim">
                {step.description}
              </p>
              {/* connector arrow (desktop) */}
              {i < content.steps.length - 1 && (
                <span
                  className="absolute -right-[11px] top-1/2 z-10 hidden h-[16px] w-[16px] -translate-y-1/2 items-center justify-center rounded-full border border-agency-green/70 bg-agency-panel text-agency-green shadow-[0_0_14px_rgba(82,222,79,0.45)] lg:flex"
                  aria-hidden="true"
                >
                  <svg width="10" height="10" viewBox="0 0 16 16" fill="none">
                    <path
                      d="M2 8h11M9 4l4 4-4 4"
                      stroke="currentColor"
                      strokeWidth="2"
                      strokeLinecap="round"
                      strokeLinejoin="round"
                    />
                  </svg>
                </span>
              )}
            </li>
          ))}
        </ol>
      </div>
    </section>
  );
}
