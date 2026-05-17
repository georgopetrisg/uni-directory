<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Georgios Georgopetris">
    <title>Department of <?= $DeptName ?> | <?= $pageTitle ?? 'Home' ?></title>
    <link rel="stylesheet" href="style.css?v=3">
</head>
<body>
    <header>
        <h1><a href='uni.php?DEPT_ID=<?= $DEPT_ID ?>'>Department of <?= $DeptName ?></a></h1>
        <a href="index.html" id="home-link">Uni Directory</a>
        <nav id='top-bar'>
            <a href="uni.php?DEPT_ID=<?= $DEPT_ID ?>&page=students" class="<?= $page == 'students' ? 'selected' : '' ?>">Students</a>
            <a href="uni.php?DEPT_ID=<?= $DEPT_ID ?>&page=professors" class="<?= $page == 'professors' ? 'selected' : '' ?>">Professors</a>
            <a href="uni.php?DEPT_ID=<?= $DEPT_ID ?>&page=courses" class="<?= $page == 'courses' ? 'selected' : '' ?>">Courses</a>
            <a href="uni.php?DEPT_ID=<?= $DEPT_ID ?>&page=info" class="<?= $page == 'info' ? 'selected' : '' ?>">Info</a>
        </nav>
    </header>
    <br>