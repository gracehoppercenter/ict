<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title><?= COURSE_TITLE ?></title>
<link rel="stylesheet" href="base/css/main.css">
<script src="base/js/index.js"></script>
<script>
window.onload = setValidationLinks;
</script>
</head>
<body>
<header>
<figure id="logo">
<a href="index.php"><img src="base/images/GraceHopperLogo.png" alt="GCTAA Logo"></a>
<figcaption style="font-size: .3vw; margin-left: .5vw;">
Illustration by Martina Scapola, used under CC BY-SA 4.0.</figcaption>
</figure>
<div>
<h2>Governor's Career & Technical Academy Arlington</h2>
<h1><?= COURSE_TITLE ?></h1>
</div>
</header>

<hr>
<div id="content">
<h1>Student ePortfolios (Git Repos)</h1>

<h2>1A</h2>
<table>
  <tr><th>Student</th><th>Website</th><th>Repo</th></tr>
  </table>

<h2>4A</h2>
<table>
  <tr><th>Student</th><th>Website</th><th>Repo</th></tr>
</table>

<h2>5A</h2>
<table>
  <tr><th>Student</th><th>Website</th><th>Repo</th></tr>
  <tr>
   <td>Teme</td>
   <td><a href="https://teme12332.github.io/">
   https://teme12332.github.io/"></a></td>
   <td><a href="https://github.com/Teme12332/Teme12332.github.io">repo</td>
  </tr>
</table>

</div>

<footer>
</footer>

</body>
</html>
