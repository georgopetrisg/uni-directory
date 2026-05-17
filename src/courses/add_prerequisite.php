<?php
    include __DIR__ . '/../conn_db.php';
    $COURSE_ID = $_GET['COURSE_ID'] ?? '';

    $stmt = $conn->prepare("SELECT COURSE_ID, CourseName FROM course WHERE COURSE_ID = ? AND DEPT_ID = ?");
    $stmt->bind_param("ss", $COURSE_ID, $DEPT_ID);
    $stmt->execute();
    $course = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $stmt2 = $conn->prepare(
        "SELECT COURSE_ID, CourseName FROM course
         WHERE DEPT_ID = ? AND COURSE_ID != ?
           AND COURSE_ID NOT IN (SELECT PREREQ_ID FROM requires WHERE COURSE_ID = ?)
         ORDER BY CourseSemester, CourseName"
    );
    $stmt2->bind_param("sss", $DEPT_ID, $COURSE_ID, $COURSE_ID);
    $stmt2->execute();
    $available = $stmt2->get_result();
    $stmt2->close();
    $conn->close();

    $err = $formError ?? null;
?>

<main>
    <a href="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=courses">Back to Courses</a>
    <h2>Add Prerequisite</h2>

    <?php if (!$course): ?>
        <p>Course not found.</p>
    <?php else: ?>

    <p>Adding prerequisite for: <strong><?= htmlspecialchars($course['CourseName'] . ' - ' . $course['COURSE_ID']) ?></strong></p>

    <?php if ($err): ?>
        <p><strong>Error:</strong> <?= htmlspecialchars($err) ?></p>
    <?php endif; ?>

    <form method="POST" action="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=add_prerequisite">
        <input type="hidden" name="COURSE_ID" value="<?= htmlspecialchars($COURSE_ID) ?>">

        <label>Prerequisite Course:
            <select name="PREREQ_ID" required>
                <option value="">-- Select a course --</option>
                <?php while ($r = $available->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($r['COURSE_ID']) ?>">
                        <?= htmlspecialchars($r['CourseName'] . ' - ' . $r['COURSE_ID']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </label>

        <button type="submit">Add Prerequisite</button>
    </form>

    <?php endif; ?>
</main>
