import type { Metadata } from "next";
import { Inter, JetBrains_Mono } from "next/font/google";
import "./globals.css";
import { Toaster } from "@/components/ui/toaster";

const bodyFont = Inter({
  variable: "--font-body",
  subsets: ["latin"],
});

const headingFont = JetBrains_Mono({
  variable: "--font-heading",
  subsets: ["latin"],
  weight: ["400", "500", "600", "700", "800"],
});

export const metadata: Metadata = {
  title: "NexaLumina — We Build, Ship and Grow Your Digital Business",
  description:
    "Digital agency for company profile sites, e-commerce, custom web apps and mobile development. Fixed pricing, live in as fast as 7 days.",
  keywords: [
    "web development",
    "digital agency",
    "company profile",
    "e-commerce",
    "mobile app",
    "WordPress",
  ],
  openGraph: {
    title: "NexaLumina — We Build, Ship and Grow Your Digital Business",
    description:
      "Digital agency for company profile sites, e-commerce, custom web apps and mobile development.",
    type: "website",
  },
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="en" suppressHydrationWarning className="dark">
      <body
        className={`${bodyFont.variable} ${headingFont.variable} antialiased`}
        style={{ backgroundColor: "var(--agency-bg)", color: "var(--agency-text)" }}
      >
        {children}
        <Toaster />
      </body>
    </html>
  );
}
