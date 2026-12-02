import { NextResponse } from "next/server";
import { db } from "@/lib/db";

/**
 * GET /api/content?page=home
 * Returns all visible page sections — the equivalent of the
 * WordPress REST API (`/wp-json/wp/v2/pages`) for this site.
 */
export async function GET(request: Request) {
  const { searchParams } = new URL(request.url);
  const page = searchParams.get("page") ?? "home";

  try {
    const sections = await db.pageSection.findMany({
      where: { page, visible: true },
      orderBy: { order: "asc" },
      select: { id: true, type: true, order: true, content: true },
    });

    const parsed = sections.map((s) => ({
      id: s.id,
      type: s.type,
      order: s.order,
      content: JSON.parse(s.content),
    }));

    return NextResponse.json({ page, sections: parsed });
  } catch (error) {
    console.error("GET /api/content error:", error);
    return NextResponse.json({ error: "Failed to load content" }, { status: 500 });
  }
}
