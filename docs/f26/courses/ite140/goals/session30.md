## Lesson Objectives
By the end of this lesson, you should:

- Be able to load a CSV file into a `DataFrame` and explore it with `head`, `shape`, `dtypes`, and `describe`.
- Be able to select columns and filter rows of a `DataFrame`.
- Be able to make a simple plot from a `DataFrame`.
- Be able to use Pandas to find something interesting in a real dataset

## What we'll do in class

### Assignment: Pandas Tutorials, with YouTube Data

Today you'll work through the official
[Pandas Getting Started tutorials](https://pandas.pydata.org/docs/getting_started/intro_tutorials/index.html).

Work through tutorials 1-4:

1. What kind of data does pandas handle?
2. How do I read and write tabular data?
3. How do I select a subset of a DataFrame?
4. How do I create plots in pandas?


#### Practice -Youtube Data

As you work through this tutorial, try out the commands using 
this data: [Kaggle](https://www.kaggle.com/datasets/datasnaek/youtube-new) (but I'd bet that website is blocked for you 😡).

It lists the videos on YouTube's "Trending" page every day from late 2017 to mid 2018.
Download these two files and put them in the same folder as your notebook:

- [USvideos.csv.zip](./data/USvideos.csv.zip)
- [US_category_id.json](./data/US_category_id.json)

Start your notebook with this cell. It loads the data, gives each video a category
name, and converts `trending_date` into real dates:

```python
import json
import pandas as pd

df = pd.read_csv("USvideos.csv.zip")

# Look up each video's category name from its category_id
with open("US_category_id.json") as f:
    cats = {int(c["id"]): c["snippet"]["title"] for c in json.load(f)["items"]}
df["category"] = df["category_id"].map(cats)

# trending_date looks like 17.14.11 (year.day.month)
df["trending_date"] = pd.to_datetime(df["trending_date"], format="%y.%d.%m")
```

#### Questions to get you started

Not sure what to look for? Try one of these, or come up with your own:

- Which category gets the most views? The most dislikes?
- Which video stayed on Trending the longest? (Hint: `value_counts` on `title`)
- Which channels trend most often?
- Make a plot. Do likes go up along with views?

#### Running the tutorial examples

If you want to run the tutorials' own examples too, they load files from a `data`
folder that you don't have. You'll have to download them from the Pandas GitHub
repository instead 

- <https://raw.githubusercontent.com/pandas-dev/pandas/main/doc/data/titanic.csv>
- <https://raw.githubusercontent.com/pandas-dev/pandas/main/doc/data/air_quality_no2.csv>


#### What to submit

- Put your work in a notebook called `pandas_youtube.ipynb`, with a Markdown
  heading for each tutorial.
- At the end of the notebook, add a Markdown cell that explains your interesting finding.
- Commit your notebook to your GitHub repo. This counts as a classwork grade.
