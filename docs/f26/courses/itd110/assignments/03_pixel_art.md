<!-- competencies: V1 V47 N11 W4.8 W4.9 -->

# CSS Pixel Art

## Assignment Purpose

Your team built a giant image out of sticky notes, one pixel at a time. Now
you'll build that same image in a web page, using a CSS grid of `div`s as
pixels and the `:nth-child()` selector to color them.

## Steps

1. **Start from the template.** Copy
   [my starter code](https://github.com/CJonesExample/CJonesExample.github.io/blob/main/art_example.html)
   into `practice/pixel_art.html`. Delete my example color rules once you
   understand how they work.
2. **Set up your palette.** The template is a 12 × 12 grid, with one `div`
   for each pixel. Use the hex codes you already chose for each of your
   team's sticky note colors. Make the page's `background-color` match the
   wall you put your art on.
3. **Color your pixels.** Use `:nth-child()` selectors to color each pixel.
   Use the formula `(row - 1) × 12 + column` to find each pixel's number.

Everyone on your team builds their own page, but each page should match your
team's sticky note art.

## Requirements

- **Grid:** your pixels are laid out with the template's 12 × 12 CSS grid
- **Selectors:** your pixels are colored with `:nth-child()` selectors. Use
  at least one list (several selectors with commas) and at least one range
  (like `:nth-child(n+49):nth-child(-n+60)`)
- **Colors:** use hex codes for your colors, with a CSS comment next to each one
  saying which sticky note color it matches:

```css
.grid-container div:nth-child(24) {
    background-color: #FF8C42; /* orange sticky note */
}
```

- **Match:** your page should look like your team's sticky note art

## Submission

Commit and push `practice/pixel_art.html`. Check that DUCK can see it:
<https://duck.apscs.org/file_list?path=practice/pixel_art.html>

## Grading

- 5 points: The page matches your team's sticky note art, uses the 12 × 12
  CSS grid, and uses lists, ranges, and commented hex colors
- 4 points: The page matches your team's art, but is missing one of the
  requirements
- 3 points: Recognizable pixel art that is missing several requirements, or
  doesn't match your team's design
- 2 points: The starter code with only a few changes
- 0 points: Nothing submitted
