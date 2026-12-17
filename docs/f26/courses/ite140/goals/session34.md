## Lesson Objectives
By the end of this lesson, you should:

- Be able to explain what each step of a Pandas query does to a `DataFrame`.
- Be able to break a long one-line query into a multi-step method chain.

## What We'll Do In Class

### Finish Two Truths and a Lie

We'll start with the last few presentations from last time.

### Pandas Picnic

I briefly mentioned in class last week that I had an idea for a "CSS Grid Garden"-inspired game about Pandas syntax. I spent a bunch of time over the past few days vibe-coding it, and I've just published it here: [Pandas Picnic](https://cj0ne5.github.io/pandas_picnic).

I'd love some help testing it out!

### Activity: Watch Your Query Run in Pandas Tutor

A long one-line Pandas query is hard to read. It's also hard to debug, because you only see the final answer. [Pandas Tutor](https://pandastutor.com/vis.html) shows each step of a query: which rows a filter keeps, how `groupby` sorts rows into groups, and how those groups become one answer.

Pandas Tutor can't open your `USvideos.csv.zip` file, so we'll use a small sample of it: 24 rows, covering 10 videos.

#### Step 1: Load the sample data

Go to [pandastutor.com/vis.html](https://pandastutor.com/vis.html), delete the example code, and paste this in:

```python
import io
import pandas as pd

csv = """trending_date,title,channel_title,category,views,likes,dislikes,comment_count
2017-12-07,YouTube Rewind: The Shape of 2017 | #YouTubeRewind,YouTube Spotlight,Entertainment,24782158,1149185,483924,462103
2017-12-11,YouTube Rewind: The Shape of 2017 | #YouTubeRewind,YouTube Spotlight,Entertainment,113874632,2811215,1470383,787174
2017-12-14,YouTube Rewind: The Shape of 2017 | #YouTubeRewind,YouTube Spotlight,Entertainment,149376127,3093544,1643059,810698
2018-01-24,Real Life Trick Shots 2 | Dude Perfect,Dude Perfect,Sports,12525525,633707,6037,34903
2018-01-30,Real Life Trick Shots 2 | Dude Perfect,Dude Perfect,Sports,29090799,1017919,15066,51282
2018-02-07,Falcon Heavy Test Flight,SpaceX,Science & Technology,10582444,199448,2556,11392
2018-02-16,Falcon Heavy Test Flight,SpaceX,Science & Technology,20658640,384958,12623,38514
2018-03-27,Tiny Donkey Thinks He's Actually A Dog | The Dodo,The Dodo,Pets & Animals,1271796,50830,411,3093
2018-03-28,Boomerang Trick Shots | Dude Perfect,Dude Perfect,Sports,12213413,620700,8807,27642
2018-04-07,Boomerang Trick Shots | Dude Perfect,Dude Perfect,Sports,22233274,848043,15147,37216
2018-04-23,Clash Royale: CLAN WARS IS HERE!,Clash Royale,Gaming,4265080,136290,4735,11895
2018-04-25,VENOM - Official Trailer (HD),Sony Pictures Entertainment,Entertainment,27973210,850362,26541,96767
2018-05-04,VENOM - Official Trailer (HD),Sony Pictures Entertainment,Entertainment,55552122,1265757,45632,136872
2018-05-08,Childish Gambino - This Is America (Official Video),ChildishGambinoVEVO,Music,31648454,1405355,51547,149473
2018-05-14,Clash Royale: CLAN WARS IS HERE!,Clash Royale,Gaming,16935442,160896,6813,14360
2018-05-14,VENOM - Official Trailer (HD),Sony Pictures Entertainment,Entertainment,59254638,1295189,47162,139879
2018-05-17,Childish Gambino - This Is America (Official Video),ChildishGambinoVEVO,Music,134839555,3749810,226641,398351
2018-05-18,Do You Hear Yanny or Laurel? (SOLVED with SCIENCE),AsapSCIENCE,Science & Technology,15006579,278743,13599,89194
2018-05-19,BTS (방탄소년단) 'FAKE LOVE' Official MV,ibighit,Music,39349927,3880071,72707,692305
2018-05-25,Childish Gambino - This Is America (Official Video),ChildishGambinoVEVO,Music,184446490,4512326,298157,473039
2018-05-25,Do You Hear Yanny or Laurel? (SOLVED with SCIENCE),AsapSCIENCE,Science & Technology,38974439,539453,31264,168912
2018-06-01,BTS (방탄소년단) 'FAKE LOVE' Official MV,ibighit,Music,123010920,5613827,206892,1228655
2018-06-01,Do You Hear Yanny or Laurel? (SOLVED with SCIENCE),AsapSCIENCE,Science & Technology,42799458,564804,33554,180913
2018-06-02,Childish Gambino - This Is America (Official Video),ChildishGambinoVEVO,Music,225211923,5023450,343541,517232
"""
df = pd.read_csv(io.StringIO(csv))

# Your query goes here, as the LAST thing in the code:
(df[df["category"] == "Music"]
    .groupby("title")["views"]
    .max()
    .sort_values(ascending=False)
)
```

Click **Visualize** and step through the example query at the bottom. Before you click each step, predict what it will show.

A few notes about this data:

- The data has the same column names as your notebook, so most of your code should work here unchanged.
- `trending_date` is plain text, not a real date, but comparisons like `df["trending_date"] >= "2018-05-01"` still work.
- `views`, `likes`, and so on are running totals: each day's row counts *all* views so far. Keep that in mind if you used `sum()`!

#### Step 2: Rebuild one of your queries

Open your `pandas_truths.ipynb` and pick one of your three facts, ideally the one with the longest query.
Replace the example query with yours, and run it in Pandas Tutor.

Your query probably does several things on one line, like this:

```python
df[df["likes"] > 1000000].groupby("category")["dislikes"].mean().sort_values()
```

Break it into a **method chain**. Wrap the whole thing in parentheses and put each step on its own line, starting with the `.`:

```python
(df[df["likes"] > 1000000]
    .groupby("category")["dislikes"]
    .mean()
    .sort_values()
)
```

Both versions give the same answer, but Pandas Tutor can now show you each step on its own.

If your query used several separate lines with variables (`music = df[...]`, then
`music.groupby(...)`), combine them into one chain like the one above.

Your query may need small changes to work with this sample. For example, there are only 6 categories here, and a filter for something that isn't in the sample will give you an empty table. Change the filter so it finds something.

#### Step 3: Explain it

Use Pandas Tutor to answer these, and write your answers in a new Markdown cell at the bottom of `pandas_truths.ipynb`:

1. Paste your multi-step query.
2. For each step, write one sentence about what it did to the table. How many rows went in, and how many came out?
3. Was there a step that did something you didn't expect?

Finished early? Try another one of your facts, or try these:

- Which **channels** in the sample have the most trending days? (Hint: `value_counts`. Watch for a tie!)
- For each category, what's the highest number of dislikes? Which category has the most?
- Add a new column, `like_ratio`, with likes divided by dislikes, then sort by it. Which video looks the most loved? Which looks the least?

#### What to submit

- Commit and push your updated `pandas_truths.ipynb` before the end of class.
