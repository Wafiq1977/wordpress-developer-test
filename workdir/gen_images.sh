#!/bin/bash
# Generate all site images in parallel batches
cd /home/z/my-project/workdir
mkdir -p images

gen() {
  local file="$1"; shift
  local size="$1"; shift
  local prompt="$*"
  if [ -s "images/$file" ]; then echo "SKIP $file (exists)"; return; fi
  for i in 1 2 3; do
    z-ai image -p "$prompt" -o "images/$file" -s "$size" >/dev/null 2>&1 && [ -s "images/$file" ] && { echo "OK $file"; return; }
    sleep 3
  done
  echo "FAIL $file"
}

# Batch 1
gen hero-bg.png 1440x720 "Very dark futuristic digital landscape background, near-black dark green tone, perspective grid floor made of thin glowing neon green lines receding to a horizon point, subtle green atmospheric glow, tiny floating particles, terminal matrix aesthetic, extremely dark and subtle, minimal, no text, high quality" &
gen price-starter.png 1024x1024 "Isometric 3D illustration of stacked translucent glass panels floating above each other with glowing neon green edges, on pure black background, minimal dark tech aesthetic, neon green rim light, clean futuristic, no text" &
gen price-business.png 1024x1024 "Isometric 3D bar chart with ascending glowing bars and an upward arrow, neon green glow on pure black background, dark futuristic fintech aesthetic, glowing edges, minimal, no text" &
gen case-1.png 1344x768 "Dark mode agency website design mockup, homepage hero section, near-black background with neon green accent buttons and monospace typography blocks, landing page UI screenshot, modern web design, no readable text" &

wait
# Batch 2
gen case-2.png 1344x768 "Dark mode renovation construction company website mockup, dark hero with modern house photo, dark UI panels with green accent buttons, landing page screenshot, modern web design, no readable text" &
gen case-3.png 1344x768 "Dark mode B2B SaaS analytics dashboard UI mockup, charts graphs and data cards, near-black interface with neon green data visualization, dashboard screenshot, modern web design, no readable text" &
gen case-4.png 1344x768 "Dark mode wellness clinic website mockup, elegant dark UI, calm green accents, appointment booking section, landing page screenshot, modern web design, no readable text" &
gen case-5.png 1344x768 "Dark mode industrial equipment B2B website mockup, dark tech UI, heavy machinery catalog hero, green accent highlights, landing page screenshot, modern web design, no readable text" &

wait
echo "ALL DONE"
ls -la images/
