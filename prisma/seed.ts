/**
 * Seeds the PageSection table with site content.
 * Run: bun prisma/seed.ts
 */
import { PrismaClient } from "@prisma/client";
import { seedSections } from "../src/lib/site-content";

const db = new PrismaClient();

async function main() {
  // Clear existing sections for a clean, idempotent seed
  await db.pageSection.deleteMany({});

  for (const section of seedSections) {
    await db.pageSection.create({
      data: {
        page: "home",
        type: section.type,
        order: section.order,
        visible: true,
        content: JSON.stringify(section.content),
      },
    });
    console.log(`Seeded section: ${section.type}`);
  }

  console.log(`\nDone. ${seedSections.length} sections seeded.`);
}

main()
  .catch((e) => {
    console.error(e);
    process.exit(1);
  })
  .finally(() => db.$disconnect());
