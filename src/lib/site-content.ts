/**
 * Central content definition for the site.
 *
 * ARCHITECTURE NOTE (mirrors WordPress):
 * - This file provides TYPES + seed content only.
 * - At runtime the page reads every section from the database
 *   (PageSection rows), so all copy below is editable from the
 *   backend without touching source code — exactly like editing
 *   a Page in WordPress.
 */

export interface NavbarContent {
  brandGreen: string;
  brandWhite: string;
  menu: { label: string; href: string }[];
  ctaLabel: string;
  ctaHref: string;
  whatsappHref: string;
}

export interface HeroContent {
  eyebrow: string;
  titleParts: { text: string; color: "white" | "green" | "blue" }[];
  paragraph: string;
  bullets: { icon: string; text: string }[];
  primaryCta: { label: string; href: string };
  secondaryCta: { label: string; href: string };
  form: {
    title: string;
    subtitle: string;
    urgencyNote: string;
    fields: {
      name: string;
      label: string;
      type: "text" | "email" | "tel" | "select" | "textarea";
      placeholder: string;
      options?: string[];
      required: boolean;
    }[];
    submitLabel: string;
    disclaimer: string;
  };
}

export interface ServicesContent {
  eyebrow: string;
  titleParts: { text: string; color: "white" | "green" }[];
  subtitle: string;
  cards: { icon: string; title: string; description: string }[];
}

export interface ProcessContent {
  eyebrow: string;
  titleParts: { text: string; color: "white" | "green" }[];
  steps: { icons: string[]; title: string; description: string }[];
}

export interface WhyUsContent {
  eyebrow: string;
  titleParts: { text: string; color: "white" | "green" }[];
  features: { icon: string; title: string; description: string }[];
}

export interface PricingContent {
  eyebrow: string;
  titleParts: { text: string; color: "white" | "green" }[];
  subtitle: string;
  notes: { tone: "green" | "red"; text: string }[];
  contactCard: { note: string; label: string; href: string };
  plans: {
    name: string;
    price: string;
    currency: string;
    image: string;
    popular: boolean;
    features: string[];
    ctaLabel: string;
    ctaHref: string;
  }[];
}

export interface PortfolioContent {
  eyebrow: string;
  titleParts: { text: string; color: "white" | "green" }[];
  items: {
    image: string;
    tag: string;
    title: string;
    stat: string;
    caption: string;
  }[];
}

export interface SecurityContent {
  eyebrow: string;
  titleParts: { text: string; color: "white" | "green" }[];
  subtitle: string;
  tiles: { icon: string; title: string; description: string }[];
}

export interface ResultsContent {
  eyebrow: string;
  titleParts: { text: string; color: "white" | "green" | "blue" }[];
  paragraph: string;
  highlight: string;
  pills: { icon: string; text: string }[];
  stats: { value: string; caption: string; tone: "green" | "teal"; icon: string }[];
}

export interface FooterContent {
  tagline: string;
  socials: { icon: string; label: string; href: string }[];
  quickLinks: { label: string; href: string }[];
  services: { label: string; href: string }[];
  contact: { icon: string; label: string; value: string }[];
  copyright: string;
}

export interface SectionPayload {
  navbar?: NavbarContent;
  hero?: HeroContent;
  services?: ServicesContent;
  process?: ProcessContent;
  whyUs?: WhyUsContent;
  pricing?: PricingContent;
  portfolio?: PortfolioContent;
  security?: SecurityContent;
  results?: ResultsContent;
  footer?: FooterContent;
}

export const SECTION_TYPES = [
  "navbar",
  "hero",
  "services",
  "process",
  "whyUs",
  "pricing",
  "portfolio",
  "security",
  "results",
  "footer",
] as const;

export type SectionType = (typeof SECTION_TYPES)[number];

export const seedSections: { type: SectionType; order: number; content: unknown }[] = [
  {
    type: "navbar",
    order: 1,
    content: {
      brandGreen: "NEXA",
      brandWhite: "LUMINA",
      menu: [
        { label: "Home", href: "#home" },
        { label: "Services", href: "#services" },
        { label: "Portfolio", href: "#portfolio" },
        { label: "Pricing", href: "#pricing" },
        { label: "About Us", href: "#about" },
        { label: "Blog", href: "#blog" },
        { label: "Contact", href: "#contact" },
      ],
      ctaLabel: "GET A QUOTE",
      ctaHref: "#quote",
      whatsappHref: "https://wa.me/6281234567890",
    } satisfies NavbarContent,
  },
  {
    type: "hero",
    order: 2,
    content: {
      eyebrow: "// WEB DEVELOPMENT AGENCY",
      titleParts: [
        { text: "WE ", color: "white" },
        { text: "BUILD", color: "green" },
        { text: ", ", color: "white" },
        { text: "SHIP", color: "blue" },
        { text: " AND\nGROW YOUR DIGITAL\nBUSINESS", color: "white" },
      ],
      paragraph:
        "From company profiles to custom platforms and mobile apps — we design, develop and launch digital products engineered to convert, with fixed pricing and zero surprises.",
      bullets: [
        { icon: "check", text: "Fixed quote, clear timeline — live in as fast as 7 days" },
        { icon: "check", text: "Direct daily communication via WhatsApp, no middlemen" },
        { icon: "check", text: "Post-launch support & maintenance included in every build" },
      ],
      primaryCta: { label: "BUY A PACKAGE NOW", href: "#pricing" },
      secondaryCta: { label: "TALK TO US INSTEAD", href: "#contact" },
      form: {
        title: "Get Your Free Quote",
        subtitle: "Tell us about your project and get a fixed quote within 24 hours.",
        urgencyNote: "We onboard max. 5 new projects per month — slots fill fast.",
        fields: [
          { name: "name", label: "Name", type: "text", placeholder: "Your full name", required: true },
          { name: "email", label: "Email", type: "email", placeholder: "you@company.com", required: true },
          { name: "phone", label: "Phone / WhatsApp", type: "tel", placeholder: "+62 8xx xxxx xxxx", required: false },
          {
            name: "interest",
            label: "What are you looking for?",
            type: "select",
            placeholder: "Select a service",
            options: [
              "Company Profile Website",
              "E-Commerce Store",
              "Custom Web App / Tools",
              "Mobile App Development",
              "Hosting & Support",
              "Something Else",
            ],
            required: true,
          },
          { name: "message", label: "Message", type: "textarea", placeholder: "Tell us a bit about your project...", required: false },
        ],
        submitLabel: "YES, I WANT MY FREE QUOTE",
        disclaimer: "No spam, no obligation. Your data stays private.",
      },
    } satisfies HeroContent,
  },
  {
    type: "services",
    order: 3,
    content: {
      eyebrow: "// WHAT WE DO",
      titleParts: [
        { text: "End-to-end ", color: "white" },
        { text: "builds", color: "green" },
        { text: ", not just design files", color: "white" },
      ],
      subtitle:
        "We handle strategy, design, development and launch — so you receive a finished product, not a pretty mockup.",
      cards: [
        {
          icon: "code",
          title: "Custom Web Development",
          description: "Tailor-made websites and platforms built from scratch around your business goals.",
        },
        {
          icon: "globe",
          title: "Company Profile Sites",
          description: "Professional websites that make your brand look credible and win client trust.",
        },
        {
          icon: "cart",
          title: "E-Commerce Sites",
          description: "Online stores engineered to convert visitors into paying customers.",
        },
        {
          icon: "smartphone",
          title: "Mobile App Development",
          description: "iOS & Android apps your customers will love to use every day.",
        },
        {
          icon: "dashboard",
          title: "Web Apps & Tools",
          description: "Dashboards, portals and internal tools that automate your operations.",
        },
        {
          icon: "server",
          title: "Hosting & Support",
          description: "Fast, secure hosting with ongoing maintenance — we keep you online 24/7.",
        },
      ],
    } satisfies ServicesContent,
  },
  {
    type: "process",
    order: 4,
    content: {
      eyebrow: "// OUR PROCESS",
      titleParts: [
        { text: "From first message to ", color: "white" },
        { text: "live site", color: "green" },
      ],
      steps: [
        {
          icons: ["message", "clock"],
          title: "Discovery",
          description: "We listen to your goals, scope and budget in a free consultation call.",
        },
        {
          icons: ["file", "pen"],
          title: "Contract & Deposit",
          description: "Fixed quote, clear deliverables and timeline — signed and sealed.",
        },
        {
          icons: ["palette"],
          title: "Design",
          description: "We craft your UI on-brand, then review and refine it with you.",
        },
        {
          icons: ["code"],
          title: "Build & Review",
          description: "We develop, test and polish until every pixel works perfectly.",
        },
        {
          icons: ["rocket"],
          title: "Launch",
          description: "Your site goes live. We monitor, support and help you grow.",
        },
      ],
    } satisfies ProcessContent,
  },
  {
    type: "whyUs",
    order: 5,
    content: {
      eyebrow: "// WHY CHOOSE US",
      titleParts: [
        { text: "Built for businesses that need ", color: "white" },
        { text: "results", color: "green" },
        { text: ", not just a website", color: "white" },
      ],
      features: [
        {
          icon: "lock",
          title: "Free SSL Included",
          description: "Every site ships with HTTPS and secure forms by default.",
        },
        {
          icon: "crown",
          title: "10+ Years Combined Experience",
          description: "Senior engineers only — your project is never a training ground.",
        },
        {
          icon: "rocket",
          title: "Live in 3 Days",
          description: "Landing pages shipped fast — without cutting corners.",
        },
        {
          icon: "headset",
          title: "Ongoing Support Included",
          description: "Help after launch: updates, fixes and improvements.",
        },
        {
          icon: "shield",
          title: "Pay When You're Happy",
          description: "Milestones approved by you before any invoice is paid.",
        },
        {
          icon: "gauge",
          title: "Fully Managed",
          description: "Hosting, backups and monitoring — all handled for you.",
        },
      ],
    } satisfies WhyUsContent,
  },
  {
    type: "pricing",
    order: 6,
    content: {
      eyebrow: "// PRICING",
      titleParts: [
        { text: "Pick a package, or tell us ", color: "white" },
        { text: "what you need", color: "green" },
      ],
      subtitle: "Transparent packages for every stage of your business.",
      notes: [
        { tone: "green", text: "Most clients start here — best value for growing businesses" },
        { tone: "red", text: "Not sure? Book a free 20-min strategy call first" },
      ],
      contactCard: {
        note: "Not sure which package fits?",
        label: "Chat with us on WhatsApp — we'll recommend the right one.",
        href: "https://wa.me/6281234567890",
      },
      plans: [
        {
          name: "Starter",
          price: "899",
          currency: "$",
          image: "/images/pricing-starter.png",
          popular: false,
          features: [
            "Custom website design",
            "Up to 5 pages included",
            "On-page SEO setup",
            "Mobile responsive",
            "Contact form + hosting setup",
            "1 revision round included",
          ],
          ctaLabel: "BUY THIS PACKAGE",
          ctaHref: "#quote",
        },
        {
          name: "Business",
          price: "1,999",
          currency: "$",
          image: "/images/pricing-business.png",
          popular: true,
          features: [
            "Everything in Starter",
            "Up to 12 pages or custom CMS",
            "Blog / news section",
            "Advanced SEO + schema markup",
            "Analytics & conversion tracking",
            "Priority support — 30 days",
          ],
          ctaLabel: "BUY THIS PACKAGE",
          ctaHref: "#quote",
        },
      ],
    } satisfies PricingContent,
  },
  {
    type: "portfolio",
    order: 7,
    content: {
      eyebrow: "// OUR WORK",
      titleParts: [
        { text: "Work we've shipped — and the ", color: "white" },
        { text: "real numbers", color: "green" },
        { text: " behind it", color: "white" },
      ],
      items: [
        {
          image: "/images/portfolio-finance.png",
          tag: "B2B TECH",
          title: "FinCapital",
          stat: "+548%",
          caption: "Organic traffic in 6 months",
        },
        {
          image: "/images/portfolio-studio.png",
          tag: "AGENCY",
          title: "Honey Studio",
          stat: "+298%",
          caption: "Qualified leads per month",
        },
        {
          image: "/images/portfolio-analytics.png",
          tag: "AI & ML",
          title: "Echo Analytics",
          stat: "+186%",
          caption: "Conversion rate uplift",
        },
        {
          image: "/images/case-4.png",
          tag: "ED-TECH",
          title: "LearnEdge",
          stat: "+178%",
          caption: "Course enrollments",
        },
        {
          image: "/images/case-5.png",
          tag: "FINTECH",
          title: "PayStream",
          stat: "+248%",
          caption: "Revenue growth YoY",
        },
      ],
    } satisfies PortfolioContent,
  },
  {
    type: "security",
    order: 8,
    content: {
      eyebrow: "// SECURITY & TRUST",
      titleParts: [
        { text: "Your ", color: "white" },
        { text: "data", color: "green" },
        { text: " and ", color: "white" },
        { text: "payment", color: "green" },
        { text: " are handled properly", color: "white" },
      ],
      subtitle:
        "We don't cut corners on the things you don't see — your project stays safe from day one.",
      tiles: [
        { icon: "lock", title: "SSL Encrypted", description: "Every site ships with HTTPS by default." },
        { icon: "shield", title: "GDPR Compliant", description: "Privacy-first practices on every build." },
        { icon: "card", title: "Secure Payments", description: "Protected transactions you can trust." },
        { icon: "file", title: "NDA Available", description: "Your idea stays yours — always." },
        { icon: "cloud", title: "Daily Backups", description: "Automatic backups, never lose data." },
        { icon: "chart", title: "99.9% Uptime", description: "Monitored around the clock, 24/7." },
      ],
    } satisfies SecurityContent,
  },
  {
    type: "results",
    order: 9,
    content: {
      eyebrow: "// OUR RESULTS",
      titleParts: [
        { text: "Sites we've built consistently ", color: "white" },
        { text: "rank", color: "green" },
        { text: ", ", color: "white" },
        { text: "convert", color: "blue" },
        { text: ", and hold up under ", color: "white" },
        { text: "real traffic", color: "green" },
      ],
      paragraph:
        "840+ pages delivered, 100% on-time launches — our numbers are verified by real clients,",
      highlight: "not just marketing claims.",
      pills: [
        { icon: "zap", text: "Performance-First Builds" },
        { icon: "smartphone", text: "Tested on Real Devices" },
        { icon: "check", text: "Built to Be Maintained" },
      ],
      stats: [
        { value: "#1", caption: "Google rankings delivered", tone: "green", icon: "crown" },
        { value: "41", caption: "Countries served", tone: "teal", icon: "globe" },
        { value: "+156%", caption: "Avg. traffic growth", tone: "green", icon: "trending" },
        { value: "12", caption: "Industry awards won", tone: "teal", icon: "award" },
      ],
    } satisfies ResultsContent,
  },
  {
    type: "footer",
    order: 10,
    content: {
      tagline:
        "We design, we build, we grow. We help businesses dominate the digital world with websites that actually perform.",
      socials: [
        { icon: "facebook", label: "Facebook", href: "#" },
        { icon: "instagram", label: "Instagram", href: "#" },
        { icon: "dribbble", label: "Dribbble", href: "#" },
        { icon: "linkedin", label: "LinkedIn", href: "#" },
        { icon: "youtube", label: "YouTube", href: "#" },
        { icon: "whatsapp", label: "WhatsApp", href: "https://wa.me/6281234567890" },
      ],
      quickLinks: [
        { label: "Home", href: "#home" },
        { label: "Services", href: "#services" },
        { label: "Portfolio", href: "#portfolio" },
        { label: "Pricing", href: "#pricing" },
        { label: "About Us", href: "#about" },
        { label: "Blog", href: "#blog" },
        { label: "Contact", href: "#contact" },
      ],
      services: [
        { label: "Web Development", href: "#services" },
        { label: "E-Commerce Solutions", href: "#services" },
        { label: "Mobile App Development", href: "#services" },
        { label: "Web Apps & Tools", href: "#services" },
        { label: "UI/UX Design", href: "#services" },
        { label: "SEO Optimization", href: "#services" },
        { label: "Hosting & Support", href: "#services" },
      ],
      contact: [
        { icon: "mail", label: "Email", value: "hello@nexalumina.com" },
        { icon: "phone", label: "Phone / WhatsApp", value: "+62 812-3456-7890" },
        { icon: "pin", label: "Office", value: "Jakarta, Indonesia" },
        { icon: "clock", label: "Hours", value: "Mon – Fri, 09:00 – 18:00 WIB" },
      ],
      copyright: "© 2025 NexaLumina. All rights reserved.",
    } satisfies FooterContent,
  },
];
