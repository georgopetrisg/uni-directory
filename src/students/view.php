<?php
    include __DIR__ . '/../conn_db.php';
    $viewAM_ID = $_GET['AM_ID'] ?? '';
    $filter    = $_GET['filter'] ?? 'all';

    $stmt = $conn->prepare(
        "SELECT s.*,
            CASE WHEN u.AM_ID IS NOT NULL THEN 'Undergraduate'
                 WHEN p.AM_ID IS NOT NULL THEN 'Postgraduate'
                 WHEN ptc.AM_ID IS NOT NULL THEN 'PTC'
                 ELSE '-' END AS StudType,
            pr.ProfFname, pr.ProfMname, pr.ProfLname,
            u.AdmissionType, u.AdmissionRank,
            p.FirstDegree,
            ptc.UniversityOfOrigin, ptc.DepartmentOfOrigin
         FROM student s
         LEFT JOIN undergraduate u ON s.AM_ID = u.AM_ID
         LEFT JOIN postgraduate p ON s.AM_ID = p.AM_ID
         LEFT JOIN ptc ON s.AM_ID = ptc.AM_ID
         LEFT JOIN professor pr ON s.PROF_ID = pr.PROF_ID
         WHERE s.AM_ID = ? AND s.DEPT_ID = ?"
    );
    $stmt->bind_param("ss", $viewAM_ID, $DEPT_ID);
    $stmt->execute();
    $stud = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $conn->close();
?>

<main>
    <a href="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=students&filter=<?= $filter ?>">Back to Students</a>

    <?php if (!$stud): ?>
        <p>Student not found.</p>
    <?php else:
        $ProfMname = $stud['ProfMname'];
        if (!empty($ProfMname)) $ProfMname = substr($ProfMname, 0, 1) . '.';
    ?>
    <h2>Student Details</h2>
    <a class="action-link" href="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=edit_student&AM_ID=<?= urlencode($stud['AM_ID']) ?>&back=view_student&filter=<?= $filter ?>">Edit</a>

    <div>
        <h3>Student Information</h3>
        <div><strong>Student ID:</strong> <?= htmlspecialchars($stud['AM_ID']) ?></div>
        <div><strong>Type:</strong> <?= htmlspecialchars($stud['StudType']) ?></div>
        <?php $profViewUrl = 'uni.php?DEPT_ID=' . htmlspecialchars($DEPT_ID) . '&page=view_professor&PROF_ID=' . urlencode($stud['PROF_ID']); ?>
        <div><strong>Supervising Professor:</strong> <a href="<?= $profViewUrl ?>"><?= htmlspecialchars($stud['ProfFname'] . ' ' . $ProfMname . ' ' . $stud['ProfLname']) ?> - <?= htmlspecialchars($stud['PROF_ID']) ?></a></div>
    </div>

    <?php if ($stud['StudType'] === 'Undergraduate'): ?>
    <div>
        <h3>Undergraduate Details</h3>
        <div><strong>Admission Type:</strong> <?= htmlspecialchars($stud['AdmissionType'] ?? '-') ?></div>
        <div><strong>Admission Rank:</strong> <?= htmlspecialchars($stud['AdmissionRank'] ?? '-') ?></div>
    </div>
    <?php elseif ($stud['StudType'] === 'Postgraduate'): ?>
    <div>
        <h3>Postgraduate Details</h3>
        <div><strong>First Degree:</strong> <?= htmlspecialchars($stud['FirstDegree'] ?? '-') ?></div>
    </div>
    <?php elseif ($stud['StudType'] === 'PTC'): ?>
    <div>
        <h3>PTC Details</h3>
        <div><strong>University of Origin:</strong> <?= htmlspecialchars($stud['UniversityOfOrigin'] ?? '-') ?></div>
        <div><strong>Department of Origin:</strong> <?= htmlspecialchars($stud['DepartmentOfOrigin'] ?? '-') ?></div>
    </div>
    <?php endif; ?>

    <div>
        <h3>Personal Information</h3>
        <div><strong>First Name:</strong> <?= htmlspecialchars($stud['StudFname']) ?></div>
        <div><strong>Middle Name:</strong> <?= htmlspecialchars($stud['StudMname'] ?? '-') ?></div>
        <div><strong>Last Name:</strong> <?= htmlspecialchars($stud['StudLname']) ?></div>
        <div><strong>Address:</strong> <?= htmlspecialchars($stud['StudAddress']) ?></div>
        <div><strong>Phone Number:</strong> <?= htmlspecialchars($stud['StudPhoneNumber']) ?></div>
        <div><strong>Email:</strong> <?= htmlspecialchars($stud['StudEmail']) ?></div>
        <div><strong>Father's Name:</strong> <?= htmlspecialchars($stud['StudFatherName']) ?></div>
        <div><strong>Gender:</strong> <?= htmlspecialchars($stud['StudGender']) ?></div>
        <div><strong>Birth Date:</strong> <?= htmlspecialchars($stud['StudBirthDate']) ?></div>
        <div><strong>Birth Place:</strong> <?= htmlspecialchars($stud['StudBirthPlace']) ?></div>
        <div><strong>Citizenship:</strong> <?= htmlspecialchars($stud['StudCitizenship']) ?></div>
    </div>

    <div>
        <h3>Attended Courses</h3>
        <?php
            include __DIR__ . '/../conn_db.php';
            $stmt2 = $conn->prepare(
                "SELECT a.COURSE_ID, c.CourseName, c.CourseSemester, a.PROF_ID, pr.ProfFname, pr.ProfMname, pr.ProfLname, a.AttendDate
                 FROM attend a
                 JOIN course c ON a.COURSE_ID = c.COURSE_ID
                 JOIN professor pr ON a.PROF_ID = pr.PROF_ID
                 WHERE a.AM_ID = ?
                 ORDER BY c.CourseSemester, c.CourseName"
            );
            $stmt2->bind_param("s", $viewAM_ID);
            $stmt2->execute();
            $courses = $stmt2->get_result();
            $stmt2->close();
            $conn->close();

            if ($courses->num_rows > 0) {
                $currentSem = null;
                echo "<div class='table-wrap'><table><tr><th>Course</th><th>Teacher</th><th>Date</th></tr>";
                while ($cr = $courses->fetch_assoc()) {
                    if ($cr['CourseSemester'] !== $currentSem) {
                        $currentSem = $cr['CourseSemester'];
                        echo "<tr class='sem-header'><td colspan='3'>Semester $currentSem</td></tr>";
                    }
                    $mname      = !empty($cr['ProfMname']) ? substr($cr['ProfMname'], 0, 1) . '. ' : '';
                    $teacherUrl = 'uni.php?DEPT_ID=' . htmlspecialchars($DEPT_ID) . '&page=view_professor&PROF_ID=' . urlencode($cr['PROF_ID']);
                    $teacher    = '<a href="' . $teacherUrl . '">' . htmlspecialchars($cr['ProfFname'] . ' ' . $mname . $cr['ProfLname'] . ' - ' . $cr['PROF_ID']) . '</a>';
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($cr['CourseName'] . ' - ' . $cr['COURSE_ID']) . "</td>";
                    echo "<td>$teacher</td>";
                    echo "<td>" . htmlspecialchars($cr['AttendDate']) . "</td>";
                    echo "</tr>";
                }
                echo "</table></div>";
            } else {
                echo "<p>No courses attended.</p>";
            }
        ?>
    </div>

    <div>
        <h3>Registered Courses</h3>
        <?php
            include __DIR__ . '/../conn_db.php';
            $stmt4 = $conn->prepare(
                "SELECT r.COURSE_ID, c.CourseName, c.CourseSemester
                 FROM register r
                 JOIN course c ON r.COURSE_ID = c.COURSE_ID
                 WHERE r.AM_ID = ?
                 ORDER BY c.CourseSemester, c.CourseName"
            );
            $stmt4->bind_param("s", $viewAM_ID);
            $stmt4->execute();
            $registered = $stmt4->get_result();
            $stmt4->close();
            $conn->close();

            if ($registered->num_rows > 0) {
                $currentSem = null;
                echo "<div class='table-wrap'><table><tr><th>Course</th></tr>";
                while ($rg = $registered->fetch_assoc()) {
                    if ($rg['CourseSemester'] !== $currentSem) {
                        $currentSem = $rg['CourseSemester'];
                        echo "<tr class='sem-header'><td colspan='1'>Semester $currentSem</td></tr>";
                    }
                    echo "<tr><td>" . htmlspecialchars($rg['CourseName'] . ' - ' . $rg['COURSE_ID']) . "</td></tr>";
                }
                echo "</table></div>";
            } else {
                echo "<p>No registered courses.</p>";
            }
        ?>
    </div>

    <div>
        <h3>Examined Courses</h3>
        <?php
            include __DIR__ . '/../conn_db.php';
            $stmt3 = $conn->prepare(
                "SELECT e.COURSE_ID, c.CourseName, c.CourseSemester, e.Grade, e.ExamDate
                 FROM examined e
                 JOIN course c ON e.COURSE_ID = c.COURSE_ID
                 WHERE e.AM_ID = ?
                 ORDER BY c.CourseSemester, c.CourseName"
            );
            $stmt3->bind_param("s", $viewAM_ID);
            $stmt3->execute();
            $exams = $stmt3->get_result();
            $stmt3->close();
            $conn->close();

            if ($exams->num_rows > 0) {
                $currentSem = null;
                echo "<div class='table-wrap'><table><tr><th>Course</th><th>Grade</th><th>Exam Date</th></tr>";
                while ($ex = $exams->fetch_assoc()) {
                    if ($ex['CourseSemester'] !== $currentSem) {
                        $currentSem = $ex['CourseSemester'];
                        echo "<tr class='sem-header'><td colspan='3'>Semester $currentSem</td></tr>";
                    }
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($ex['CourseName'] . ' - ' . $ex['COURSE_ID']) . "</td>";
                    echo "<td>" . htmlspecialchars($ex['Grade']) . "</td>";
                    echo "<td>" . htmlspecialchars($ex['ExamDate']) . "</td>";
                    echo "</tr>";
                }
                echo "</table></div>";
            } else {
                echo "<p>No courses examined.</p>";
            }
        ?>
    </div>

    <div>
        <h3>Thesis</h3>
        <?php
            include __DIR__ . '/../conn_db.php';
            $stmt5 = $conn->prepare(
                "SELECT t.ThesisName, t.COURSE_ID, c.CourseName, t.PROF_ID,
                        pr.ProfFname, pr.ProfMname, pr.ProfLname,
                        t.Mandatory, t.RestrOnWhenToStart, t.MinCompletionTime, t.MaxCompletionTime
                 FROM thesis t
                 JOIN course c ON t.COURSE_ID = c.COURSE_ID
                 JOIN professor pr ON t.PROF_ID = pr.PROF_ID
                 WHERE t.AM_ID = ?"
            );
            $stmt5->bind_param("s", $viewAM_ID);
            $stmt5->execute();
            $theses = $stmt5->get_result();
            $stmt5->close();
            $conn->close();

            if ($theses->num_rows > 0) {
                echo "<div class='table-wrap'><table>";
                echo "<tr><th>Thesis Name</th><th>Course</th><th>Supervisor</th><th>Mandatory</th><th>Restriction on Start</th><th>Min Completion</th><th>Max Completion</th></tr>";
                while ($th = $theses->fetch_assoc()) {
                    $mname    = !empty($th['ProfMname']) ? substr($th['ProfMname'], 0, 1) . '. ' : '';
                    $profUrl  = 'uni.php?DEPT_ID=' . htmlspecialchars($DEPT_ID) . '&page=view_professor&PROF_ID=' . urlencode($th['PROF_ID']);
                    $prof     = '<a href="' . $profUrl . '">' . htmlspecialchars($th['ProfFname'] . ' ' . $mname . $th['ProfLname'] . ' - ' . $th['PROF_ID']) . '</a>';
                    $course   = htmlspecialchars($th['CourseName'] . ' - ' . $th['COURSE_ID']);
                    $mandatory = $th['Mandatory'] ? 'Yes' : 'No';
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($th['ThesisName']) . "</td>";
                    echo "<td>$course</td>";
                    echo "<td>$prof</td>";
                    echo "<td>$mandatory</td>";
                    echo "<td>" . htmlspecialchars($th['RestrOnWhenToStart'] ?? '-') . "</td>";
                    echo "<td>" . htmlspecialchars($th['MinCompletionTime'] ?? '-') . "</td>";
                    echo "<td>" . htmlspecialchars($th['MaxCompletionTime'] ?? '-') . "</td>";
                    echo "</tr>";
                }
                echo "</table></div>";
            } else {
                echo "<p>No thesis assigned.</p>";
            }
        ?>
    </div>


    <?php endif; ?>
</main>
