## Lesson Objectives

By the end of this lesson, you should:

- Understand how text is represented in binary using UTF-8
- Understand how images are represented in binary using pixels and colors
- Plan a team pixel art design and encode it in binary

### Today's Vocabulary:

- Pixel
- Bits per pixel / Color depth
- RGB
- Hexadecimal

## What We'll Do In Class

### Quiz: Binary and Decimal

We'll start with the binary/decimal conversion quiz that we moved from Monday.
You may use your flippy-do.

### How many letters are there?

Last class, you played with ASCII, which allocates 1 byte per character. 
Is that enough? We'll discuss what this line is and why it matters:

`<meta charset="utf-8">`

### How many colors are there?

We know how computers store numbers and text. The last piece is images.

An image is a grid of **pixels**, and each pixel is just a number that says
what color it is. If we only have two colors (black and white), each pixel needs
just **1 bit**. More colors need more bits per pixel. We'll discuss a few different
schemes that give more bits per pixel.

We'll play with [this code.org color tool](https://studio.code.org/courses/pixelation/units/1/lessons/5/levels/1)
to see how this works. Typing 24 bits for every pixel gets tedious quickly, so
we'll introduce **hexadecimal** ("hex") as a shorthand. You've already seen hex
colors in CSS, like `#FF0000`! For this class, you need to understand what 
hex is, but I won't make you do the math by hand.

### Extension - there aren't enough colors

Here's a link to the youtube video we'll watch in class: <https://www.youtube.com/watch?v=h9j89L8eQQk>
. I highly recommend checking out the rest of the video - it's really interesting!

### Project: Sticky Note Pixel Art

We're going to make giant pixel art on the walls of our school, using sticky
notes as pixels. You'll work in teams of about 4. Today is planning day, and on
**Friday** we'll put the art up.

#### Step 1: Pick your location

As a team, choose a wall. We'll take a walk and find some approved spots.
Note that there are a few different colors of walls, so pick your `background-color`
thoughtfully!

#### Step 2: Select your palette

I have a ton of different colors of sticky-notes, but my supply is limited.
That's your **color depth**! Decide which colors your team will use. Then
answer: how many bits per pixel does your image need?

#### Step 3: Design on grid paper

Sketch your design on grid paper. Each square is one post-it. Keep it to about
**12 × 12 or smaller**. 

Your design must be school-appropriate, and I need to approve it before Friday.
Pixel art looks best with simple shapes. 

You'll turn in your grid paper, and I'll hold on to it for Friday.

Include one of each sticky note color you'll use, and write on it how many
you'll need. This will help me make sure I have enough of each color ready for Friday.

#### Step 6: Divide the work

Split your design into sections so that everyone on the team has a job on
Friday. A good approach: each person takes a quadrant.

### What to Turn In

One plan per team, with every team member's name on it:

- Your location
- Your sketch on grid paper
- Your post-it counts per color
- Who is responsible for which rows

## Homework

Finish anything your team didn't get to in class.
