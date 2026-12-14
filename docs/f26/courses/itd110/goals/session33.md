## Lesson Objectives

By the end of this lesson, you should:

- Be comfortable converting between binary and decimal
- Understand how text is represented in binary using ASCII
- Be able to encode and decode short messages in binary

### Today's Vocabulary:

- ASCII
- Bit / Byte

## What We'll Do In Class

### I'm Out Today

I'm sorry to miss class today! Everything you need is on this page, and you'll
work through it on your own. You're welcome to help the people at your table,
but everyone needs to submit their own work.

The binary-to-decimal quiz that was planned for today will 
move to **Wednesday**. You'll still be allowed to use your flippy-do.

### Part 1: Binary Game

Start by spending some time playing the
[Binary Game](https://learningcontent.cisco.com/games/binary/index.html).
Even if you already played it for homework, more practice helps, and it's the
best way to get ready for Wednesday's quiz. Keep your flippy-do handy!

Play for about 20 minutes, or until you can get through a few levels
comfortably.

### Part 2: How Does a Computer Store Text?

The theme of the next few classes will be exploring
how we store different types of information in binary.

Numbers were easy. Next, how does a computer store text, like the letter `A`?

The solution is a mapping system - we map each letter to a number, and
the computer stores that number in binary. The most famous of these codes is
**ASCII** (American Standard Code for Information Interchange). In ASCII:

- Each character takes up 8 binary digits (the same length as your flippy-do)
- `A` is 65, `B` is 66, `C` is 67... and so on through `Z` (90)
- Lowercase letters have their own numbers: `a` is 97, `b` is 98, etc.
- A space is a character too! It's 32.

For example, `A` is 65, and 65 in binary is `01000001`.

Open the [ASCII Table](https://www.asciitable.com/) and keep it open for the
rest of class. **Only use the "Dec" and "Chr" columns.** Ignore the rest.

### Part 3: Find My Secret Message

There's a hidden message in binary on the home page of my personal website,
<https://chrismjon.es/>. It's in the empty space right below the nav bar. Look closely, because it's a bit hard to see!

Decode it. For each byte:

1. Use your flippy-do to convert the binary to decimal
2. Look up that decimal number in the ASCII table
3. Write down the character

Notice that my message includes some digits. Is the digit stored as the plain
binary number, or as something else?

Don't share the answer with anyone who hasn't figured it out yet!

### Part 4: Put Binary on Your Homepage

Now it's your turn. Add a secret message in binary to your own homepage (`index.html` in your
repo), written in ASCII binary. (g-rated, as always!)

1. Write a message (eg your first name) on scratch paper.
2. Convert each character to its 8-bit ASCII code. Double-check every one!
   Remember that uppercase and lowercase letters have different codes.
3. Add the binary somewhere on your homepage, with a space between each byte.
   For example, `Hi` would be:

    ```
    01001000 01101001
    ```

4. Style it however you like!
5. Commit and push your changes.

I'll count this as a classwork completion grade, due by the start of class Wednesday morning.

## Homework

### Binary Practice for Wednesday's Quiz

Keep practicing with the
[Binary Game](https://learningcontent.cisco.com/games/binary/index.html). On
Wednesday we'll have the binary/decimal quiz that we moved from today. You
**will** be allowed to use your flippy-do.

You will **not** need to memorize the ASCII table this year. But we use it a lot, so make sure you're
comfortable with the concepts.