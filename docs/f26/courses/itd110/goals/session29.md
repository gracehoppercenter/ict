<!-- competencies: V46 V47 W4.6 W4.7 W4.8 -->

## Lesson Objectives
By the end of this lesson, you should:

- **Know**: What's on the Unit 2 test, and how to start studying for it
- **Understand**: That CSS can change how a page looks *over time*, not just how it looks when it loads
- **Be Able To**: Write a `@keyframes` animation and apply it to an element

## What We'll Do In Class

### Calendar Updates

Here's the plan for the rest of the unit:

- **Today:** CSS animations, and the study guide for the test
- **Friday, December 4:** Test review
- **Tuesday, December 8:** Unit 2 Test
- **Wednesday, December 9 at 8AM:** [Zen Garden Project](../assignments/project.php?id=02_zen_garden) is due

### CSS Animations

Everything we've done so far in CSS describes how a page looks.
Animations help us describe how it changes over time.

An animation has two parts:

1. A `@keyframes` rule, which gives the animation a name and describes what
   it looks like at different points in time
2. An `animation` property on an element, which tells describes how to play the animation

```css
/* Part 1: describe the animation */
@keyframes glow {
    0% { background-color: lemonchiffon; }
    100%   { background-color: gold; }
}

/* Part 2: apply it to an element */
h1 {
    animation: glow 2s ease-in-out infinite alternate;
}
```

If you need more steps, use
percentages:

```css
@keyframes bounce {
    0%   { margin-top: 0; }
    50%  { margin-top: 2rem; }
    100% { margin-top: 0; }
}
```


#### Moving Things With `transform`

 `margin` works to move things around, but it pushes everything
else on the page around. The better tool is the `transform` property,
which moves, turns, or resizes an element without changing the layout around
it:

```css
transform: translateX(2rem);   /* slide right */
transform: translateY(-1rem);  /* slide up */
transform: rotate(10deg);      /* turn */
transform: scale(1.2);         /* grow to 120% */
```

Put it together with `@keyframes`:

```css
@keyframes wiggle {
    0%, 100% { transform: rotate(-5deg); }
    50%      { transform: rotate(5deg); }
}

.card:hover {
    animation: wiggle 0.5s ease-in-out infinite;
}
```

That last example only plays while you hover over a card. Any selector works,
including the ones from CSS Diner!

Want more examples? See MDN's page on
[Using CSS Animations](https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_animations/Using_CSS_animations).

#### Practice: Play with Animations in the Inspector

I'll demo how I use the inspector to test out animation ideas. We'll work on the Arlington Tech website and make it silly.

#### Optional: Animate Your Zen Garden

If you'd like to, you can add an animation to your Zen Garden. It's an optional
extension to the project. See the [Animation section on the project
page](../assignments/project.php?id=02_zen_garden) for the rules.

### Study Guide: Unit 2 Test

- Format: The test will be timed for 45 minutes. It will have 20 multiple choice questions, with two free response questions.
- You are allowed to make and use a "cheat sheet" - it must be hand written and a single page (feel free to write on the front and back)
- Don't stress - my goal is for this to feel very similar to the learning and practice that we've done in class

Here are a list of topics that are fair game for the test.

- Adding CSS to a page:
    - The `style` attribute ("inline"), the `style` element ("internal"), and external stylesheets (`link`) ("external")
    - Why an external stylesheet is usually the best choice
    - CSS syntax: selectors, properties, values, and comments
- Selectors:
    - Element, `.class`, and `#id` selectors, and when to use a class vs. an id
    - `div` vs. `span`
    - Grouping (`h1, h2`) and descendant (`nav a`) selectors
    - `:hover`
- Favicons: what they are and how to add one
- The Box Model:
    - Content, padding, border, and margin (and which is which!)
- Flex:
    - `display: flex`, `flex-direction`, `justify-content`, `align-items`
    - The main axis vs. the cross axis
- Grid:
    - `display: grid`, `grid-template-columns`, `grid-template-rows`, and `fr`
    - Placing items with `grid-column` and `grid-row` (including `span`)
    - Named areas with `grid-area` and the `grid` shorthand
    - When to use flex vs. grid
- Units: `px`, `rem`, `%`, `vw`, and `vh`, and when to use each
- Typography:
    - Fonts vs. typefaces
    - Monospace
    - Serifs, x-height, ascenders/descenders, and kerning
    - Web-safe fonts and font stacks (why you always need a fallback)
    - `text-align` and `text-transform`
- Design elements: all of the vocabulary from [Session 23's](./session.php?num=23) reading (hero, call to action, cards, breadcrumbs, the types of menus, etc.)
- Responsive design:
    - The viewport `meta` tag, and what happens without it
    - Writing a media query with `max-width`
    - Using media queries to change a grid layout for small screens
- Animations: `keyframes` and the `animate` attribute
- Our new vim skills: switching between buffers

I will not ask about these topics:
- How to use Layouter
- Your Github profile README
- `em` units (I told you to avoid them!)
- `float`, or anything else from the optional Edube reading that we skipped
- The names of specific fonts
- How to implement different types of menus (eg we concluded that hamburger menus need JavaScript)

The games we played are a great way to review. You can replay any of them:

- [Flexbox Froggy](https://flexboxfroggy.com/)
- [CSS Grid Garden](https://cssgridgarden.com/)
- [CSS Diner](https://flukeout.github.io/)

Your classwork from this unit is also great review. Go back and make sure you
can explain every line of CSS in your
[Box Model Challenge](../assignments/activity.php?id=02_box_model),
[Zoo Nav Bar](../assignments/activity.php?id=02_zoo_nav),
[Box of Chocolates](../assignments/activity.php?id=02_chocolates), and
[Top Chef](../assignments/activity.php?id=02_top_chef) pages.

## Homework

- Start studying, and start your cheat sheet. We'll have some review activities in class on Friday.
- Keep working on your [Zen Garden](../assignments/project.php?id=02_zen_garden). It's due at **8AM on Wednesday, December 9**.
