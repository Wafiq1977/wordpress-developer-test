#!/usr/bin/env python3
"""Generate NEXORA logo + site icon with PIL."""
from PIL import Image, ImageDraw, ImageFont

ACCENT = (74, 222, 128)
ACCENT_DIM = (46, 150, 84)
ACCENT_BRIGHT = (126, 245, 160)
DARK = (7, 13, 8)
WHITE = (232, 242, 234)

FONT_XB = "JetBrainsMono-ExtraBold.ttf"
FONT_B = "JetBrainsMono-Bold.ttf"


def draw_cube(draw, cx, cy, r, fill_top, fill_left, fill_right, outline):
    """Isometric cube centered at (cx, cy) with radius r."""
    # Hexagon vertices
    top = (cx, cy - r)
    upper_r = (cx + r * 0.87, cy - r * 0.5)
    lower_r = (cx + r * 0.87, cy + r * 0.5)
    bottom = (cx, cy + r)
    lower_l = (cx - r * 0.87, cy + r * 0.5)
    upper_l = (cx - r * 0.87, cy - r * 0.5)
    center = (cx, cy)
    # Top face
    draw.polygon([top, upper_r, center, upper_l], fill=fill_top, outline=outline)
    # Left face
    draw.polygon([upper_l, center, lower_l, bottom], fill=fill_left, outline=outline)
    # Right face
    draw.polygon([center, upper_r, lower_r, bottom], fill=fill_right, outline=outline)


def make_logo(path, scale=3):
    """Wide logo: cube glyph + NEXORA wordmark. Transparent bg."""
    W, H = 560 * scale, 120 * scale
    img = Image.new("RGBA", (W, H), (0, 0, 0, 0))
    d = ImageDraw.Draw(img)

    # Cube glyph in a rounded square
    pad = 12 * scale
    box_size = 96 * scale
    d.rounded_rectangle(
        [0, (H - box_size) // 2, box_size, (H + box_size) // 2],
        radius=22 * scale,
        fill=(10, 20, 12, 255),
        outline=ACCENT_DIM + (255,),
        width=2 * scale,
    )
    draw_cube(
        d,
        box_size // 2,
        H // 2,
        30 * scale,
        ACCENT + (255,),
        ACCENT_DIM + (255,),
        ACCENT_BRIGHT + (255,),
        ACCENT_BRIGHT + (255,),
    )

    # Wordmark
    font = ImageFont.truetype(FONT_XB, 56 * scale)
    x = box_size + 26 * scale
    # Draw "NEX" white and "ORA" green with tracking
    track = 4 * scale
    cx = x
    for ch, color in zip("NEXORA", [WHITE, WHITE, WHITE, ACCENT, ACCENT, ACCENT]):
        d.text((cx, H // 2), ch, font=font, fill=color + (255,), anchor="lm")
        bbox = font.getbbox(ch)
        cx += (bbox[2] - bbox[0]) + track

    img.save(path)
    print("saved", path, img.size)


def make_icon(path, size=512):
    """Square site icon: cube on dark rounded bg."""
    img = Image.new("RGBA", (size, size), (0, 0, 0, 0))
    d = ImageDraw.Draw(img)
    d.rounded_rectangle([0, 0, size - 1, size - 1], radius=110, fill=DARK + (255,), outline=ACCENT_DIM + (255,), width=8)
    draw_cube(
        d,
        size // 2,
        size // 2,
        140,
        ACCENT + (255,),
        ACCENT_DIM + (255,),
        ACCENT_BRIGHT + (255,),
        ACCENT_BRIGHT + (255,),
    )
    # Small terminal prompt line
    font = ImageFont.truetype(FONT_XB, 64)
    d.text((size // 2, size - 92), ">_", font=font, fill=ACCENT + (255,), anchor="mm")
    img.save(path)
    print("saved", path, img.size)


def make_screenshot_placeholder(path):
    """Theme screenshot 1200x900."""
    img = Image.new("RGB", (1200, 900), DARK)
    d = ImageDraw.Draw(img)
    d.rectangle([0, 0, 1200, 70], fill=(10, 20, 12))
    for i, w in enumerate([90, 70, 80, 60, 70]):
        d.text((40 + i * 110, 35), "MENU", font=ImageFont.truetype(FONT_B, 18), fill=(143, 163, 146))
    d.rounded_rectangle([980, 18, 1160, 52], radius=8, fill=ACCENT)
    d.text((1070, 35), "GET A QUOTE", font=ImageFont.truetype(FONT_XB, 15), fill=DARK, anchor="mm")
    font_big = ImageFont.truetype(FONT_XB, 54)
    d.text((60, 150), "WE BUILD, SHIP AND", font=font_big, fill=WHITE)
    d.text((60, 220), "GROW YOUR", font=font_big, fill=WHITE)
    d.text((60, 290), "DIGITAL BUSINESS", font=font_big, fill=ACCENT)
    d.rounded_rectangle([60, 400, 300, 452], radius=10, fill=ACCENT)
    d.text((180, 426), "GET A PACKAGE", font=ImageFont.truetype(FONT_XB, 16), fill=DARK, anchor="mm")
    # Cards row
    for i in range(6):
        x = 60 + i * 185
        d.rounded_rectangle([x, 560, x + 165, 700], radius=12, fill=(13, 22, 14), outline=ACCENT_DIM)
        d.rounded_rectangle([x + 16, 576, x + 56, 616], radius=9, outline=ACCENT)
        d.text((x + 16, 645), "SERVICE", font=ImageFont.truetype(FONT_B, 14), fill=WHITE)
    d.text((600, 830), "NEXORA — dark terminal WordPress theme", font=ImageFont.truetype(FONT_B, 20), fill=(143, 163, 146), anchor="mm")
    img.save(path)
    print("saved", path, img.size)


if __name__ == "__main__":
    make_logo("images/logo.png")
    make_icon("images/site-icon.png")
    make_screenshot_placeholder("nexora/screenshot.png")
