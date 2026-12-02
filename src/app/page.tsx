import { db } from "@/lib/db";
import { Sections, type RenderSection } from "@/components/site/sections";

/**
 * Home page — server component.
 *
 * CMS BEHAVIOUR (mirrors WordPress):
 * All visible content is loaded from the `PageSection` table at request time.
 * Editing a row in the database instantly changes the page — no code changes,
 * exactly like editing a Page in WP admin.
 */
export const dynamic = "force-dynamic";

export default async function HomePage() {
  let rows: { type: string; content: string }[] = [];
  try {
    rows = await db.pageSection.findMany({
      where: { page: "home", visible: true },
      orderBy: { order: "asc" },
      select: { type: true, content: true },
    });
  } catch (err) {
    // DB unavailable → Sections component falls back to seed content
    console.error("Failed to load page sections:", err);
  }

  const sections: RenderSection[] = rows.map((r) => ({
    type: r.type,
    content: r.content,
  }));

  return (
    <div className="page-grid relative flex min-h-screen flex-col">
      {/* Skip link for accessibility */}
      <a
        href="#home"
        className="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[60] focus:rounded-md focus:bg-agency-green focus:px-4 focus:py-2 focus:font-heading focus:text-sm focus:font-bold focus:text-agency-bg"
      >
        Skip to content
      </a>
      <Sections sections={sections} />
    </div>
  );
}
