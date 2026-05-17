<?php
    include __DIR__ . '/../conn_db.php';
    $editCOURSE_ID = $_GET['COURSE_ID'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM course WHERE COURSE_ID = ? AND DEPT_ID = ?");
    $stmt->bind_param("ss", $editCOURSE_ID, $DEPT_ID);
    $stmt->execute();
    $course = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $conn->close();
?>

<main>
    <a href="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=courses">Back to Courses</a>
    <h2>Edit Course</h2>

    <?php if (!$course): ?>
        <p>Course not found.</p>
    <?php else: ?>

    <?php if (isset($_GET['error'])): ?>
        <p><strong>Error:</strong> <?= htmlspecialchars($_GET['error']) ?></p>
    <?php endif; ?>

    <form method="POST" action="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=edit_course">
        <input type="hidden" name="COURSE_ID" value="<?= htmlspecialchars($course['COURSE_ID']) ?>">

        <fieldset>
            <legend>Course Information</legend>
            <label>Course ID:<br><input type="text" value="<?= htmlspecialchars($course['COURSE_ID']) ?>" readonly></label><br><br>
            <label>Course Name:<br><input type="text" name="CourseName" required maxlength="100" value="<?= htmlspecialchars($course['CourseName']) ?>"></label><br><br>
            <label>Programme:<br><input type="text" name="CourseProgramme" required maxlength="50" value="<?= htmlspecialchars($course['CourseProgramme']) ?>"></label><br><br>
            <label>Category:<br>
                <select name="CourseCategory" required>
                    <option value="">-- Select --</option>
                    <?php foreach (['Compulsory', 'Compulsory Elective', 'Other'] as $cat): ?>
                        <option value="<?= $cat ?>" <?= $course['CourseCategory'] === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
            </label><br><br>
            <label>ECTS:<br><input type="number" name="CourseECTS" required min="1" value="<?= htmlspecialchars($course['CourseECTS']) ?>"></label><br><br>
            <label>Course Load:<br><input type="number" name="CourseLoad" required min="0" step="0.1" value="<?= htmlspecialchars($course['CourseLoad']) ?>"></label><br><br>
            <label>Semester:<br><input type="number" name="CourseSemester" required min="1" value="<?= htmlspecialchars($course['CourseSemester']) ?>"></label>
        </fieldset>

        <br>
        <button type="submit">Save Changes</button>
        <a href="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=courses">Cancel</a>
    </form>

    <?php endif; ?>
</main>
