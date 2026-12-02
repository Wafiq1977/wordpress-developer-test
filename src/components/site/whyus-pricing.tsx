"use client";

import { Check, ShoppingCart } from "lucide-react";
import { SiteIcon } from "./icon-map";
import type { WhyUsContent, PricingContent } from "@/lib/site-content";

export function WhyUs({ content }: { content: WhyUsContent }) {
  return (
    <section className="relative py-4 lg:py-5">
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

        {/* Reference: 6 hexagon-icon items inside one bordered container, with vertical dividers */}
        <div className="mt-6 rounded-2xl border border-agency-green/25 bg-[#0a140e]/70 p-4 shadow-[inset_0_0_60px_rgba(82,222,79,0.04)] lg:p-5">
          <div className="grid grid-cols-2 gap-x-4 gap-y-6 sm:grid-cols-3 lg:grid-cols-6 lg:divide-x lg:divide-agency-border/60">
            {content.features.map((f) => (
              <div key={f.title} className="flex flex-col items-start lg:px-4 lg:first:pl-0 lg:last:pr-0">
                {/* hexagon badge */}
                <div className="relative flex h-11 w-11 items-center justify-center">
                  <svg
                    viewBox="0 0 60 60"
                    className="absolute inset-0 h-full w-full"
                    aria-hidden="true"
                  >
                    <path
                      d="M30 3 L53 16.5 V46.5 L30 57 L7 46.5 V16.5 Z"
                      fill="rgba(82,222,79,0.07)"
                      stroke="rgba(82,222,79,0.5)"
                      strokeWidth="1.5"
                    />
                  </svg>
                  <SiteIcon name={f.icon} className="relative h-[18px] w-[18px] text-agency-green" />
                </div>
                <h3 className="mt-3 font-heading text-[12.5px] font-bold leading-snug text-white">
                  {f.title}
                </h3>
                <p className="mt-1.5 text-[11px] leading-snug text-agency-dim">{f.description}</p>
              </div>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
}

export function Pricing({ content }: { content: PricingContent }) {
  return (
    <section id="pricing" className="relative py-4 lg:py-5">
      <div
        className="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-agency-green/25 to-transparent"
        aria-hidden="true"
      />
      <div className="mx-auto max-w-[1210px] px-4 sm:px-6 lg:px-8">
        <div className="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
          <div className="max-w-2xl">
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
            <p className="mt-2.5 text-[13px] text-agency-dim">{content.subtitle}</p>
            <ul className="mt-3 space-y-1.5">
              {content.notes.map((n, i) => (
                <li
                  key={i}
                  className={`flex items-center gap-2 font-heading text-[11px] font-semibold ${
                    n.tone === "green" ? "text-agency-green" : "text-red-400"
                  }`}
                >
                  <span aria-hidden="true">{n.tone === "green" ? "\u2713" : "\u26A0"}</span>
                  {n.text}
                </li>
              ))}
            </ul>
          </div>

          {/* WhatsApp callout card */}
          <a
            href={content.contactCard.href}
            target="_blank"
            rel="noopener noreferrer"
            className="glow-card group flex max-w-sm shrink-0 items-center gap-3.5 rounded-xl border border-agency-green/35 bg-agency-panel/80 p-4 transition-all hover:border-agency-green/60"
          >
            <span className="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-agency-green/40 bg-agency-green/10">
              <SiteIcon name="whatsapp" className="h-[18px] w-[18px] text-agency-green" />
            </span>
            <div>
              <p className="text-[12px] leading-snug text-agency-dim">{content.contactCard.note}</p>
              <p className="mt-0.5 font-heading text-[13px] font-bold text-agency-green group-hover:underline">
                {content.contactCard.label}
              </p>
            </div>
          </a>
        </div>

        {/* Pricing cards — compact like the reference */}
        <div className="mt-6 grid gap-4 lg:grid-cols-2">
          {content.plans.map((plan) => (
            <article
              key={plan.name}
              className={`relative overflow-hidden rounded-2xl border p-5 sm:p-6 ${
                plan.popular
                  ? "glow-card border-agency-green/45 bg-agency-panel"
                  : "border-agency-border bg-agency-panel/70"
              }`}
            >
              {/* Angled ribbon like the reference */}
              {plan.popular && (
                <div className="absolute -right-11 top-5 w-48 rotate-[35deg] bg-agency-green/90 py-1.5 text-center font-heading text-[10px] font-extrabold tracking-[0.16em] text-agency-bg shadow-[0_0_16px_rgba(82,222,79,0.35)]">
                  MOST POPULAR
                </div>
              )}

              <div className="flex flex-col gap-5 sm:flex-row sm:items-center">
                <div className="relative flex h-32 w-32 shrink-0 items-center justify-center self-start rounded-xl border border-agency-green/35 bg-agency-bg/80 p-1.5 shadow-[0_0_28px_rgba(82,222,79,0.16)] sm:self-center">
                  <img
                    src={plan.image}
                    alt={`${plan.name} package illustration`}
                    className="h-full w-full rounded-lg object-cover brightness-125 saturate-110 [box-shadow:0_0_34px_rgba(82,222,79,0.4)]"
                  />
                </div>
                <div className="min-w-0">
                  <p className="font-heading text-[11px] font-bold uppercase tracking-[0.2em] text-agency-green">
                    {plan.name}
                  </p>
                  <p className="mt-1 font-heading text-[2.35rem] font-extrabold leading-none text-agency-green text-glow">
                    {plan.currency}
                    {plan.price}
                    <span className="ml-2 align-middle font-heading text-[11px] font-semibold tracking-wide text-agency-dim">
                      / project
                    </span>
                  </p>
                </div>
              </div>

              <ul className="mt-5 grid gap-x-4 gap-y-2 sm:grid-cols-2">
                {plan.features.map((f) => (
                  <li key={f} className="flex items-start gap-2 text-[12.5px] text-agency-text/90">
                    <span className="mt-[3px] flex h-3.5 w-3.5 shrink-0 items-center justify-center rounded-full bg-agency-green/15">
                      <Check className="h-2.5 w-2.5 text-agency-green" strokeWidth={3.5} aria-hidden="true" />
                    </span>
                    {f}
                  </li>
                ))}
              </ul>

              <a
                href={plan.ctaHref}
                className="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-md bg-agency-green px-5 py-3 font-heading text-[13px] font-bold tracking-wide text-agency-bg shadow-[0_0_18px_rgba(82,222,79,0.3)] transition-all hover:shadow-[0_0_34px_rgba(82,222,79,0.55)]"
              >
                <ShoppingCart className="h-4 w-4" aria-hidden="true" />
                {plan.ctaLabel}
              </a>
            </article>
          ))}
        </div>
      </div>
    </section>
  );
}
