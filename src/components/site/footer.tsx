"use client";

import { Terminal } from "lucide-react";
import { SiteIcon } from "./icon-map";
import type { FooterContent } from "@/lib/site-content";

export function Footer({ content }: { content: FooterContent }) {
  return (
    <footer id="contact" className="relative mt-auto border-t border-agency-border bg-agency-panel/40">
      <div className="mx-auto max-w-[1210px] px-4 py-8 sm:px-6 lg:px-8 lg:py-9">
        <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1.2fr]">
          {/* Brand block */}
          <div>
            <a href="#home" className="flex items-center gap-2" aria-label="Back to top">
              <span className="flex h-8 w-8 items-center justify-center rounded-md border border-agency-green/40 bg-agency-green/10 shadow-[0_0_16px_rgba(82,222,79,0.25)]">
                <Terminal className="h-4 w-4 text-agency-green" aria-hidden="true" />
              </span>
              <span className="font-heading text-[17px] font-bold tracking-tight">
                <span className="text-agency-green text-glow">NEXA</span>
                <span className="text-white">LUMINA</span>
              </span>
            </a>
            <p className="mt-3 max-w-sm text-[12.5px] leading-relaxed text-agency-dim">
              {content.tagline}
            </p>
            <div className="mt-4 flex flex-wrap gap-2">
              {content.socials.map((s) => (
                <a
                  key={s.label}
                  href={s.href}
                  target={s.href.startsWith("http") ? "_blank" : undefined}
                  rel="noopener noreferrer"
                  aria-label={s.label}
                  className="flex h-8 w-8 items-center justify-center rounded-full border border-agency-border text-agency-dim transition-all hover:border-agency-green/60 hover:text-agency-green"
                >
                  <SiteIcon name={s.icon} className="h-[15px] w-[15px]" />
                </a>
              ))}
            </div>
          </div>

          {/* Quick links */}
          <nav aria-label="Quick links">
            <h3 className="font-heading text-[11px] font-bold tracking-[0.18em] text-agency-green">
              QUICK LINKS
            </h3>
            <ul className="mt-3 space-y-1.5">
              {content.quickLinks.map((l) => (
                <li key={l.label}>
                  <a
                    href={l.href}
                    className="text-[12.5px] text-agency-dim transition-colors hover:text-agency-green"
                  >
                    {l.label}
                  </a>
                </li>
              ))}
            </ul>
          </nav>

          {/* Services */}
          <nav aria-label="Our services">
            <h3 className="font-heading text-[11px] font-bold tracking-[0.18em] text-agency-green">
              OUR SERVICES
            </h3>
            <ul className="mt-3 space-y-1.5">
              {content.services.map((l) => (
                <li key={l.label}>
                  <a
                    href={l.href}
                    className="text-[12.5px] text-agency-dim transition-colors hover:text-agency-green"
                  >
                    {l.label}
                  </a>
                </li>
              ))}
            </ul>
          </nav>

          {/* Contact */}
          <div>
            <h3 className="font-heading text-[11px] font-bold tracking-[0.18em] text-agency-green">
              CONTACT US
            </h3>
            <ul className="mt-3 space-y-2">
              {content.contact.map((c) => (
                <li key={c.label} className="flex items-center gap-2.5">
                  <span className="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-agency-border text-agency-green">
                    <SiteIcon name={c.icon} className="h-3 w-3" />
                  </span>
                  <div className="min-w-0">
                    <p className="font-heading text-[9px] font-semibold uppercase tracking-wider text-agency-dim/70">
                      {c.label}
                    </p>
                    <p className="truncate text-[12.5px] text-agency-text/90">{c.value}</p>
                  </div>
                </li>
              ))}
            </ul>
          </div>
        </div>
      </div>

      <div className="border-t border-agency-border">
        <div className="mx-auto flex max-w-[1210px] flex-col items-center justify-between gap-2 px-4 py-4 sm:flex-row sm:px-6 lg:px-8">
          <p className="text-[11px] text-agency-dim">{content.copyright}</p>
          <p className="font-heading text-[11px] text-agency-dim/80">
            <a href="#" className="transition-colors hover:text-agency-green">Privacy Policy</a>
            <span className="mx-2 text-agency-dim/50">·</span>
            <a href="#" className="transition-colors hover:text-agency-green">Terms of Service</a>
          </p>
        </div>
      </div>
    </footer>
  );
}
