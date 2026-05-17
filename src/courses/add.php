<?php
    $fd  = $formData ?? [];
    $err = $formError ?? (isset($_GET['error']) ? urldecode($_GET['error']) : null);
?>

<main>
    <a href="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=courses">Back to Courses</a>
    <h2>Import New Course</h2>

    <?php if ($err): ?>
        <p><strong>Error:</strong> <?= htmlspecialchars($err) ?></p>
    <?php endif; ?>

    <form method="POST" action="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=add_course" autocomplete="off">

        <fieldset>
            <legend>Course Information</legend>
            <label>Course ID:<br><input type="text" name="COURSE_ID" required maxlength="5" value="<?= htmlspecialchars($fd['COURSE_ID'] ?? '') ?>"></label><br><br>
            <label>Course Name:<br><input type="text" name="CourseName" required maxlength="100" value="<?= htmlspecialchars($fd['CourseName'] ?? '') ?>"></label><br><br>
            <label>Programme:<br><input type="text" name="CourseProgramme" required maxlength="50" value="<?= htmlspecialchars($fd['CourseProgramme'] ?? '') ?>"></label><br><br>
            <label>Category:<br>
                <select name="CourseCategory" required>
                    <option value="">-- Select --</option>
                    <?php foreach (['Compulsory', 'Compulsory Elective', 'Other'] as $cat): ?>
                        <option value="<?= $cat ?>" <?= ($fd['CourseCategory'] ?? '') === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
            </label><br><br>
            <label>ECTS:<br><input type="number" name="CourseECTS" required min="1" value="<?= htmlspecialchars($fd['CourseECTS'] ?? '') ?>"></label><br><br>
            <label>Course Load:<br><input type="number" name="CourseLoad" required min="0" step="0.1" value="<?= htmlspecialchars($fd['CourseLoad'] ?? '') ?>"></label><br><br>
            <label>Semester:<br><input type="number" name="CourseSemester" required min="1" value="<?= htmlspecialchars($fd['CourseSemester'] ?? '') ?>"></label>
        </fieldset>

        <br>
        <button type="submit">Import Course</button>
        <a href="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=courses">Cancel</a>
    </form>
</main>
