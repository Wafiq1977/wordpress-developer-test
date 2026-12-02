"use client";

import { useEffect, useState } from "react";
import { Menu, X, Terminal, MessageSquare } from "lucide-react";
import type { NavbarContent } from "@/lib/site-content";

export function Navbar({ content }: { content: NavbarContent }) {
  const [open, setOpen] = useState(false);
  const [scrolled, setScrolled] = useState(false);

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 16);
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
    return () => window.removeEventListener("scroll", onScroll);
  }, []);

  return (
    <header
      className={`fixed inset-x-0 top-0 z-50 transition-all duration-300 ${
        scrolled
          ? "border-b border-agency-border bg-agency-bg/92 backdrop-blur-md"
          : "border-b border-transparent bg-agency-bg/40 backdrop-blur-sm"
      }`}
    >
      <nav
        aria-label="Main navigation"
        className="relative mx-auto flex h-16 max-w-[1210px] items-center justify-between gap-3 px-4 sm:px-6 lg:px-8"
      >
        {/* Logo */}
        <a
          href="#home"
          className="flex shrink-0 items-center gap-2"
          aria-label={`${content.brandGreen}${content.brandWhite} home`}
        >
          <span className="flex h-8 w-8 items-center justify-center rounded-md border border-agency-green/40 bg-agency-green/10 shadow-[0_0_16px_rgba(82,222,79,0.25)]">
            <Terminal className="h-4 w-4 text-agency-green" aria-hidden="true" />
          </span>
          <span className="font-heading text-[16px] font-bold tracking-tight">
            <span className="text-agency-green text-glow">{content.brandGreen}</span>
            <span className="text-white">{content.brandWhite}</span>
          </span>
        </a>

        {/* Desktop menu — tightly centered group, like the reference */}
        <ul className="absolute left-1/2 hidden -translate-x-1/2 items-center gap-0.5 lg:flex">
          {content.menu.map((item, i) => (
            <li key={item.label}>
              <a
                href={item.href}
                aria-current={i === 0 ? "page" : undefined}
                className={`rounded-md px-2.5 py-2 font-heading text-[12.5px] font-medium tracking-wide transition-colors hover:text-agency-green ${
                  i === 0 ? "text-agency-green" : "text-agency-dim"
                }`}
              >
                {item.label.toUpperCase()}
              </a>
            </li>
          ))}
        </ul>

        {/* Desktop CTAs */}
        <div className="hidden items-center gap-2.5 lg:flex">
          <a
            href={content.whatsappHref}
            target="_blank"
            rel="noopener noreferrer"
            aria-label="Chat on WhatsApp"
            className="flex h-9 w-9 items-center justify-center rounded-md border border-agency-green/40 bg-agency-panel text-agency-green transition-all hover:bg-agency-green/10"
          >
            <MessageSquare className="h-4 w-4" aria-hidden="true" />
          </a>
          <a
            href={content.ctaHref}
            className="rounded-md bg-agency-green px-4 py-2 font-heading text-[12.5px] font-bold tracking-wide text-agency-bg transition-all hover:shadow-[0_0_24px_rgba(82,222,79,0.5)]"
          >
            {content.ctaLabel} &rarr;
          </a>
        </div>

        {/* Mobile toggle */}
        <button
          type="button"
          onClick={() => setOpen((v) => !v)}
          aria-expanded={open}
          aria-controls="mobile-menu"
          aria-label={open ? "Close menu" : "Open menu"}
          className="flex h-10 w-10 items-center justify-center rounded-md border border-agency-border text-agency-text lg:hidden"
        >
          {open ? (
            <X className="h-5 w-5" aria-hidden="true" />
          ) : (
            <Menu className="h-5 w-5" aria-hidden="true" />
          )}
        </button>
      </nav>

      {/* Mobile menu */}
      {open && (
        <div
          id="mobile-menu"
          className="max-h-[70vh] overflow-y-auto border-t border-agency-border bg-agency-bg/97 px-4 pb-6 pt-2 backdrop-blur-md lg:hidden"
        >
          <ul className="flex flex-col">
            {content.menu.map((item, i) => (
              <li key={item.label}>
                <a
                  href={item.href}
                  onClick={() => setOpen(false)}
                  className={`block rounded-md px-3 py-3 font-heading text-sm font-medium transition-colors hover:bg-agency-green/5 hover:text-agency-green ${
                    i === 0 ? "text-agency-green" : "text-agency-dim"
                  }`}
                >
                  {item.label.toUpperCase()}
                </a>
              </li>
            ))}
          </ul>
          <div className="mt-4 flex items-center gap-3">
            <a
              href={content.ctaHref}
              onClick={() => setOpen(false)}
              className="flex-1 rounded-md bg-agency-green px-4 py-3 text-center font-heading text-sm font-bold text-agency-bg"
            >
              {content.ctaLabel} &rarr;
            </a>
            <a
              href={content.whatsappHref}
              target="_blank"
              rel="noopener noreferrer"
              aria-label="Chat on WhatsApp"
              className="flex h-11 w-11 items-center justify-center rounded-md border border-agency-green/40 text-agency-green"
            >
              <MessageSquare className="h-5 w-5" aria-hidden="true" />
            </a>
          </div>
        </div>
      )}
    </header>
  );
}
