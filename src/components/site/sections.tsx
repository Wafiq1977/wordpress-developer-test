"use client";

/**
 * Section renderer: maps a DB section type to its component.
 * Mirrors a WordPress theme's template hierarchy / flexible content loop:
 * every section's copy comes from the database, never hardcoded in templates.
 */
import {
  NavbarContent,
  HeroContent,
  ServicesContent,
  ProcessContent,
  WhyUsContent,
  PricingContent,
  PortfolioContent,
  SecurityContent,
  ResultsContent,
  FooterContent,
  seedSections,
} from "@/lib/site-content";
import { Navbar } from "./navbar";
import { Hero } from "./hero";
import { Services, Process } from "./services-process";
import { WhyUs, Pricing } from "./whyus-pricing";
import { Portfolio } from "./portfolio";
import { Security, Results } from "./security-results";
import { Footer } from "./footer";

export interface RenderSection {
  type: string;
  content: string;
}

/** Parse DB JSON; fall back to seed content if missing/corrupt. */
function parse<T>(raw: string | undefined): T | null {
  if (raw) {
    try {
      return JSON.parse(raw) as T;
    } catch {
      /* fall through */
    }
  }
  return null;
}

function seedFallback<T>(type: string): T | null {
  const seed = seedSections.find((s) => s.type === type);
  return (seed?.content as T) ?? null;
}

/** Renders the full list of sections in order. */
export function Sections({ sections }: { sections: RenderSection[] }) {
  return (
    <>
      {sections.map((section, idx) => {
        switch (section.type) {
          case "navbar": {
            const c = parse<NavbarContent>(section.content) ?? seedFallback<NavbarContent>("navbar");
            return c ? <Navbar key={idx} content={c} /> : null;
          }
          case "hero": {
            const c = parse<HeroContent>(section.content) ?? seedFallback<HeroContent>("hero");
            return c ? <Hero key={idx} content={c} /> : null;
          }
          case "services": {
            const c = parse<ServicesContent>(section.content) ?? seedFallback<ServicesContent>("services");
            return c ? <Services key={idx} content={c} /> : null;
          }
          case "process": {
            const c = parse<ProcessContent>(section.content) ?? seedFallback<ProcessContent>("process");
            return c ? <Process key={idx} content={c} /> : null;
          }
          case "whyUs": {
            const c = parse<WhyUsContent>(section.content) ?? seedFallback<WhyUsContent>("whyUs");
            return c ? <WhyUs key={idx} content={c} /> : null;
          }
          case "pricing": {
            const c = parse<PricingContent>(section.content) ?? seedFallback<PricingContent>("pricing");
            return c ? <Pricing key={idx} content={c} /> : null;
          }
          case "portfolio": {
            const c = parse<PortfolioContent>(section.content) ?? seedFallback<PortfolioContent>("portfolio");
            return c ? <Portfolio key={idx} content={c} /> : null;
          }
          case "security": {
            const c = parse<SecurityContent>(section.content) ?? seedFallback<SecurityContent>("security");
            return c ? <Security key={idx} content={c} /> : null;
          }
          case "results": {
            const c = parse<ResultsContent>(section.content) ?? seedFallback<ResultsContent>("results");
            return c ? <Results key={idx} content={c} /> : null;
          }
          case "footer": {
            const c = parse<FooterContent>(section.content) ?? seedFallback<FooterContent>("footer");
            return c ? <Footer key={idx} content={c} /> : null;
          }
          default:
            return null;
        }
      })}
    </>
  );
}
