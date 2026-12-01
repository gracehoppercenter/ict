## Lesson Objectives
By the end of this lesson, you should:

- Be able to describe what Pandas is, and how a `DataFrame` and a `Series` relate to the spreadsheets you built in Excel.
- Be able to load data from an API into a `DataFrame` and explore it with `head`, `shape`, `dtypes`, and `describe`.
- Be able to answer a simple question about a dataset using a filter or a `groupby`.

## What we'll do in class

### Presentations

We have a ton of presentations to get through today, from both groups.

- Python review group: has a chance to re-present your arlington data project. 
The grade I assign for today's presentation will replace the grade you earned 
last time. If you choose not to present today, you'll just keep your original grade.
- NumPy Group: will present to us about both of the side-quests you've taken
over the past few weeks: the study of how fast NumPy completes math calculations
on big datasets, and the instagram-style filter. I'll count these as two separate 
project grades.

### Pandas introduction

Now that we're all back together, the next big topic that we'll study is a Python library called [Pandas](https://pandas.pydata.org/). 



#### Dogs and Pandas

In the [Arlington dog API sample notebook](https://codeberg.org/cjones/ITE140/src/branch/main/arlington_dog_api.ipynb),
we wrote a loop with two counters to count male and female dogs. With Pandas, we can replace that
whole loop with one line.

```python
import pandas as pd

pd.DataFrame(data)["dogSexCode"].value_counts()
```


#### Demo: 25 years of Arlington weather

We'll pull daily weather for Arlington from the free
[Open-Meteo historical weather API](https://open-meteo.com/en/docs/historical-weather-api)
and explore it together. No API key needed. Follow along in a new Jupyter notebook
(don't forget to `pip install pandas`):

```python
import requests
import pandas as pd

url = ("https://archive-api.open-meteo.com/v1/archive"
       "?latitude=38.88&longitude=-77.10"
       "&start_date=2000-01-01&end_date=2025-12-31"
       "&daily=temperature_2m_max,temperature_2m_min,precipitation_sum"
       "&temperature_unit=fahrenheit&precipitation_unit=inch"
       "&timezone=America/New_York")
data = requests.get(url).json()

df = pd.DataFrame(data["daily"])
```

Then, we'll play with it.

<!--
Then we'll explore it, one cell at a time:

```python

df["time"] = pd.to_datetime(df["time"])
df.head()        # the first 5 rows
df.shape         # (rows, columns)
df.dtypes        # the data type of each column
df.describe()    # descriptive statistics for every column
```

And ask it some questions:

```python
# Every day that hit 100°F or more
df[df["temperature_2m_max"] >= 100]

# The wettest day since 2000
df.loc[df["precipitation_sum"].idxmax()]

# Is it getting hotter? Average high temperature for each year
df["year"] = df["time"].dt.year
df.groupby("year")["temperature_2m_max"].mean().plot()
```

As we go, think about how you'd answer each question in Excel, and how you'd answer
it with the loops we used in the Arlington project.

Next class, we'll use the same data to dig into filtering. Our question will be:
what has the weather been like on every Thanksgiving since 2000?
-->
## Homework

### Pandas Getting Started Tutorials

Work through the official
[Pandas Getting Started tutorials](https://pandas.pydata.org/docs/getting_started/intro_tutorials/index.html).


- **Before next class:** tutorials 1-4
    1. What kind of data does pandas handle?
    2. How do I read and write tabular data?
    3. How do I select a subset of a DataFrame?
    4. How do I create plots in pandas?

#### Getting the data files

The tutorials load data from a local folder, like `pd.read_csv("data/titanic.csv")`.
You don't have that folder, so read the files straight from the Pandas GitHub
repository instead.

For the Titanic data:

```python
titanic = pd.read_csv("https://raw.githubusercontent.com/pandas-dev/pandas/main/doc/data/titanic.csv")
```

For the NO<sub>2</sub> air quality data, they used some extra prameters we want to keep. Here's the version that reads from Github:

```python
air_quality = pd.read_csv(
    "https://raw.githubusercontent.com/pandas-dev/pandas/main/doc/data/air_quality_no2.csv",
    index_col=0,
    parse_dates=True,
)
```

#### What to submit

- Put all of your work in a notebook called `pandas_tutorial.ipynb`, with a Markdown
  heading for each tutorial.
- At the end of each tutorial, add a Markdown cell with 2-3 sentences about what was
  new or surprising to you, and how it compares to doing the same thing in Excel or with plain python.
- Commit your notebook to your GitHub repo. This counts as a classwork/homework grade.
