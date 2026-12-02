"use client";

import { ShieldCheck } from "lucide-react";
import { SiteIcon } from "./icon-map";
import type { SecurityContent, ResultsContent } from "@/lib/site-content";

export function Security({ content }: { content: SecurityContent }) {
  return (
    <section className="relative py-4 lg:py-5">
      <div
        className="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-agency-green/25 to-transparent"
        aria-hidden="true"
      />
      <div className="mx-auto max-w-[1210px] px-4 sm:px-6 lg:px-8">
        {/* Reference: shield icon left of the heading */}
        <div className="mx-auto flex max-w-3xl flex-col items-center gap-3 sm:flex-row sm:justify-center sm:gap-4">
          <div className="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-agency-green/40 bg-agency-green/10 shadow-[0_0_28px_rgba(82,222,79,0.2)]">
            <ShieldCheck className="h-6 w-6 text-agency-green" aria-hidden="true" />
          </div>
          <div className="text-center sm:text-left">
            <p className="font-heading text-xs font-bold tracking-wider text-agency-green [text-shadow:0_0_14px_rgba(82,222,79,0.4)]">
              {content.eyebrow}
            </p>
            <h2 className="mt-1 font-heading text-[23px] font-extrabold leading-tight tracking-tight sm:text-[26px]">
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
        </div>
        <p className="mx-auto mt-3 max-w-2xl text-center text-[12.5px] leading-relaxed text-agency-dim">
          {content.subtitle}
        </p>

        {/* Reference: 6 tiles inside one bordered container */}
        <div className="mt-6 rounded-2xl border border-agency-green/25 bg-[#0a140e]/70 p-4 shadow-[inset_0_0_60px_rgba(82,222,79,0.04)] lg:p-5">
          <div className="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
            {content.tiles.map((tile) => (
              <div
                key={tile.title}
                className="flex flex-col items-center rounded-xl border border-agency-border bg-agency-bg/70 px-3 py-4 text-center transition-colors hover:border-agency-green/40"
              >
                <div className="flex h-9 w-9 items-center justify-center rounded-lg border border-agency-green/30 bg-agency-green/10 shadow-[0_0_16px_rgba(82,222,79,0.14)]">
                  <SiteIcon name={tile.icon} className="h-[17px] w-[17px] text-agency-green" />
                </div>
                <h3 className="mt-2.5 font-heading text-[11.5px] font-bold text-white">
                  {tile.title}
                </h3>
                <p className="mt-1 text-[10px] leading-snug text-agency-dim">{tile.description}</p>
              </div>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
}

export function Results({ content }: { content: ResultsContent }) {
  return (
    <section id="blog" className="relative py-4 lg:py-5">
      <div className="mx-auto max-w-[1210px] px-4 sm:px-6 lg:px-8">
        <div className="grid items-center gap-8 lg:grid-cols-[1.05fr_0.95fr] lg:gap-12">
          {/* Left: copy */}
          <div>
            <p className="font-heading text-xs font-bold tracking-wider text-agency-green [text-shadow:0_0_14px_rgba(82,222,79,0.4)]">
              {content.eyebrow}
            </p>
            <h2 className="mt-2.5 font-heading text-[21px] font-extrabold leading-snug tracking-tight sm:text-[24px]">
              {content.titleParts.map((p, i) => (
                <span
                  key={i}
                  className={
                    p.color === "green"
                      ? "text-agency-green text-glow"
                      : p.color === "blue"
                        ? "text-agency-blue"
                        : "text-white"
                  }
                >
                  {p.text}
                </span>
              ))}
              <span aria-hidden="true" className="text-agency-green">
                {" "}
                ↗
              </span>
            </h2>
            <p className="mt-4 text-[13.5px] leading-relaxed text-agency-dim">
              {content.paragraph}{" "}
              <span className="font-semibold text-agency-green">{content.highlight}</span>
            </p>
            <div className="mt-5 flex flex-wrap gap-2">
              {content.pills.map((pill, i) => (
                <span
                  key={i}
                  className="inline-flex items-center gap-1.5 rounded-full border border-agency-border bg-agency-green/5 px-3 py-1.5 font-heading text-[10.5px] font-semibold text-agency-text/90"
                >
                  <SiteIcon name={pill.icon} className="h-3 w-3 text-agency-green" />
                  {pill.text}
                </span>
              ))}
            </div>
          </div>

          {/* Right: 2x2 stat grid — icon top-right corner, like the reference */}
          <div className="grid grid-cols-2 gap-3">
            {content.stats.map((s) => (
              <div
                key={s.caption}
                className="glow-card relative rounded-xl border border-agency-green/40 bg-agency-panel/70 px-4 py-5 text-center transition-colors hover:border-agency-green/60"
              >
                <SiteIcon
                  name={s.icon}
                  className="absolute right-3 top-3 h-4 w-4 text-agency-green/70"
                />
                <p
                  className={`font-heading text-[1.95rem] font-extrabold leading-none ${
                    s.tone === "green"
                      ? "text-agency-green text-glow"
                      : "text-white [text-shadow:0_0_22px_rgba(255,255,255,0.18)]"
                  }`}
                >
                  {s.value}
                </p>
                <p className="mt-2 font-heading text-[9.5px] font-semibold uppercase tracking-[0.14em] text-agency-dim">
                  {s.caption}
                </p>
              </div>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
}
