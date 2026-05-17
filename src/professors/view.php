<?php
    include __DIR__ . '/../conn_db.php';
    $viewPROF_ID = $_GET['PROF_ID'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM professor WHERE PROF_ID = ? AND DEPT_ID = ?");
    $stmt->bind_param("ss", $viewPROF_ID, $DEPT_ID);
    $stmt->execute();
    $prof = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $conn->close();
?>

<main>
    <a href="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=professors">Back to Professors</a>

    <?php if (!$prof): ?>
        <p>Professor not found.</p>
    <?php else: ?>
    <h2>Professor Details</h2>
    <a class="action-link" href="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=edit_professor&PROF_ID=<?= urlencode($prof['PROF_ID']) ?>&back=view_professor">Edit</a>

    <div>
        <h3>Professor Information</h3>
        <div><strong>Professor ID:</strong> <?= htmlspecialchars($prof['PROF_ID']) ?></div>
        <div><strong>First Name:</strong> <?= htmlspecialchars($prof['ProfFname']) ?></div>
        <div><strong>Middle Name:</strong> <?= htmlspecialchars($prof['ProfMname'] ?? '-') ?></div>
        <div><strong>Last Name:</strong> <?= htmlspecialchars($prof['ProfLname']) ?></div>
        <div><strong>Address:</strong> <?= htmlspecialchars($prof['ProfAddress']) ?></div>
        <div><strong>Phone Number:</strong> <?= htmlspecialchars($prof['ProfPhoneNumber']) ?></div>
        <div><strong>Email:</strong> <?= htmlspecialchars($prof['ProfEmail']) ?></div>
        <div><strong>Father's Name:</strong> <?= htmlspecialchars($prof['ProfFatherName']) ?></div>
        <div><strong>Gender:</strong> <?= htmlspecialchars($prof['ProfGender']) ?></div>
        <div><strong>Birth Date:</strong> <?= htmlspecialchars($prof['ProfBirthDate']) ?></div>
        <div><strong>Birth Place:</strong> <?= htmlspecialchars($prof['ProfBirthPlace']) ?></div>
        <div><strong>Citizenship:</strong> <?= htmlspecialchars($prof['ProfCitizenship']) ?></div>
        <div><strong>Speciality:</strong> <?= htmlspecialchars($prof['ProfSpeciality']) ?></div>
        <div><strong>Rank:</strong> <?= htmlspecialchars($prof['ProfRank']) ?></div>
        <div><strong>Subject Area:</strong> <?= htmlspecialchars($prof['ProfSubjectArea']) ?></div>
    </div>

    <div>
        <h3>Supervised Students</h3>
        <?php
            include __DIR__ . '/../conn_db.php';
            $stmt2 = $conn->prepare(
                "SELECT s.AM_ID, s.StudFname, s.StudMname, s.StudLname,
                        CASE WHEN u.AM_ID IS NOT NULL THEN 'Undergraduate'
                             WHEN p.AM_ID IS NOT NULL THEN 'Postgraduate'
                             WHEN ptc.AM_ID IS NOT NULL THEN 'PTC'
                             ELSE '-' END AS StudType
                 FROM student s
                 LEFT JOIN undergraduate u ON s.AM_ID = u.AM_ID
                 LEFT JOIN postgraduate p ON s.AM_ID = p.AM_ID
                 LEFT JOIN ptc ON s.AM_ID = ptc.AM_ID
                 WHERE s.PROF_ID = ? AND s.DEPT_ID = ?
                 ORDER BY s.StudLname, s.StudFname"
            );
            $stmt2->bind_param("ss", $viewPROF_ID, $DEPT_ID);
            $stmt2->execute();
            $students = $stmt2->get_result();
            $stmt2->close();
            $conn->close();

            if ($students->num_rows > 0) {
                echo "<div class='table-wrap'><table>";
                echo "<tr><th>Student ID</th><th>First Name</th><th>Middle Name</th><th>Last Name</th><th>Type</th></tr>";
                while ($s = $students->fetch_assoc()) {
                    echo "<tr>";
                    $studViewUrl = 'uni.php?DEPT_ID=' . htmlspecialchars($DEPT_ID) . '&page=view_student&AM_ID=' . urlencode($s['AM_ID']);
                    echo "<td><a href='$studViewUrl'>" . htmlspecialchars($s['AM_ID']) . "</a></td>";
                    echo "<td>" . htmlspecialchars($s['StudFname']) . "</td>";
                    echo "<td>" . htmlspecialchars($s['StudMname'] ?? '') . "</td>";
                    echo "<td>" . htmlspecialchars($s['StudLname']) . "</td>";
                    echo "<td>" . htmlspecialchars($s['StudType']) . "</td>";
                    echo "</tr>";
                }
                echo "</table></div>";
            } else {
                echo "<p>No supervised students.</p>";
            }
        ?>
    </div>

    <div>
        <h3>Courses Taught</h3>
        <?php
            include __DIR__ . '/../conn_db.php';
            $stmt3 = $conn->prepare(
                "SELECT DISTINCT a.COURSE_ID, c.CourseName, c.CourseSemester
                 FROM attend a
                 JOIN course c ON a.COURSE_ID = c.COURSE_ID
                 WHERE a.PROF_ID = ?
                 ORDER BY c.CourseSemester, c.CourseName"
            );
            $stmt3->bind_param("s", $viewPROF_ID);
            $stmt3->execute();
            $courses = $stmt3->get_result();
            $stmt3->close();
            $conn->close();

            if ($courses->num_rows > 0) {
                $currentSem = null;
                echo "<div class='table-wrap'><table><tr><th>Course</th></tr>";
                while ($cr = $courses->fetch_assoc()) {
                    if ($cr['CourseSemester'] !== $currentSem) {
                        $currentSem = $cr['CourseSemester'];
                        echo "<tr class='sem-header'><td colspan='1'>Semester $currentSem</td></tr>";
                    }
                    echo "<tr><td>" . htmlspecialchars($cr['CourseName'] . ' - ' . $cr['COURSE_ID']) . "</td></tr>";
                }
                echo "</table></div>";
            } else {
                echo "<p>No courses taught.</p>";
            }
        ?>
    </div>

    <div>
        <h3>Supervised Theses</h3>
        <?php
            include __DIR__ . '/../conn_db.php';
            $stmt4 = $conn->prepare(
                "SELECT t.AM_ID, s.StudFname, s.StudMname, s.StudLname,
                        t.ThesisName, t.COURSE_ID, c.CourseName,
                        t.Mandatory, t.RestrOnWhenToStart, t.MinCompletionTime, t.MaxCompletionTime
                 FROM thesis t
                 JOIN student s ON t.AM_ID = s.AM_ID
                 JOIN course c ON t.COURSE_ID = c.COURSE_ID
                 WHERE t.PROF_ID = ?
                 ORDER BY s.StudLname, s.StudFname"
            );
            $stmt4->bind_param("s", $viewPROF_ID);
            $stmt4->execute();
            $theses = $stmt4->get_result();
            $stmt4->close();
            $conn->close();

            if ($theses->num_rows > 0) {
                echo "<div class='table-wrap'><table>";
                echo "<tr><th>Student</th><th>Thesis Name</th><th>Course</th><th>Mandatory</th><th>Restriction on Start</th><th>Min Completion</th><th>Max Completion</th></tr>";
                while ($th = $theses->fetch_assoc()) {
                    $mname      = !empty($th['StudMname']) ? substr($th['StudMname'], 0, 1) . '. ' : '';
                    $studUrl    = 'uni.php?DEPT_ID=' . htmlspecialchars($DEPT_ID) . '&page=view_student&AM_ID=' . urlencode($th['AM_ID']);
                    $student    = '<a href="' . $studUrl . '">' . htmlspecialchars($th['StudFname'] . ' ' . $mname . $th['StudLname'] . ' - ' . $th['AM_ID']) . '</a>';
                    echo "<tr>";
                    echo "<td>$student</td>";
                    echo "<td>" . htmlspecialchars($th['ThesisName']) . "</td>";
                    echo "<td>" . htmlspecialchars($th['CourseName'] . ' - ' . $th['COURSE_ID']) . "</td>";
                    echo "<td>" . ($th['Mandatory'] ? 'Yes' : 'No') . "</td>";
                    echo "<td>" . htmlspecialchars($th['RestrOnWhenToStart'] ?? '-') . "</td>";
                    echo "<td>" . htmlspecialchars($th['MinCompletionTime'] ?? '-') . "</td>";
                    echo "<td>" . htmlspecialchars($th['MaxCompletionTime'] ?? '-') . "</td>";
                    echo "</tr>";
                }
                echo "</table></div>";
            } else {
                echo "<p>No supervised theses.</p>";
            }
        ?>
    </div>


    <?php endif; ?>
</main>
