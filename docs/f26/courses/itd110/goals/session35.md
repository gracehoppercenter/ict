## Lesson Objectives

By the end of this lesson, you should:

- Build a large image out of individual pixels, with a limited color depth
- Use the `:nth-child()` selector to style specific elements by their position

### Today's Vocabulary:

- Pixel
- Color depth
- `:nth-child()`

## What We'll Do In Class

### Sticky Note Pixel Art

Today's the day! We'll spend about the first half of class putting up the
sticky note art you planned on Wednesday.

I'm going to be a stickler for quality on this. I'll
give you some tips about using a level to keep the 
sticky notes even, and peeling sticky notes carefully so that they sit flat. We'll also use plenty of tape to make sure they stay on the wall.

### CSS Pixel Art

Now we'll recreate our sticky note art in HTML and CSS. I've written the starter HTML for you, and you've already figured out the Hex codes for each of the colors you used in your design.

A CSS grid is
basically a wall of sticky notes: each `div` is one pixel, and we can use
selectors to color each pixel.

Start from [my starter code](https://github.com/CJonesExample/CJonesExample.github.io/blob/main/art_example.html).
It has a 12 × 12 grid of empty `div`s, and some examples of how to color
them using `:nth-child()`.

#### How `:nth-child()` works

`div:nth-child(5)` selects the `div` that is the 5th child of its parent. Our
grid has one long list of `div`s, so the grid "wraps" that list into rows. 
On a 12-wide grid:

- Pixels 1-12 are row 1
- Pixels 13-24 are row 2
- ...and so on

You don't have to color every pixel one at a time. The starter code shows a
few shortcuts:

- **Lists:** `div:nth-child(1), div:nth-child(5), div:nth-child(7)` colors three pixels with one rule
- **Ranges:** `div:nth-child(n+49):nth-child(-n+60)` colors pixels 49 through 60 (a whole row!)
- **Patterns:** `div:nth-child(even)` or `div:nth-child(3n)` color every 2nd or 3rd pixel

Think about which color takes up the most of your design. You can make that the default
color for every `div`, and then you only need selectors for the other colors.

Remember the cascade: if two rules select the same pixel, the one further down the
page wins.

## Homework

### Finish Your CSS Pixel Art

You should support your teammates, but this is an individual assignment.

[CSS Pixel Art](../assignments/activity.php?id=03_pixel_art) is due at **8AM on
Tuesday, December 22**. Commit `practice/pixel_art.html` before then. See the
assignment page for the full requirements.
