<main>
    <a href='uni.php?DEPT_ID=<?= $DEPT_ID ?>&page=add_course'>Import New Course</a>

    <?php
        include __DIR__ . '/../conn_db.php';

        $sql = "SELECT * FROM course WHERE DEPT_ID = '$DEPT_ID' ORDER BY CourseSemester, CourseName";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $currentSem = null;
            echo "<div class='table-wrap'><table>";
            echo "<tr><th>Course ID</th><th>Course Name</th><th>Programme</th><th>Category</th><th>ECTS</th><th>Course Load</th><th></th><th></th></tr>";
            while ($row = $result->fetch_assoc()) {
                if ($row['CourseSemester'] !== $currentSem) {
                    $currentSem = $row['CourseSemester'];
                    echo "<tr class='sem-header'><td colspan='8'>Semester $currentSem</td></tr>";
                }
                $COURSE_ID = $row['COURSE_ID'];
                $editUrl   = "uni.php?DEPT_ID=$DEPT_ID&page=edit_course&COURSE_ID=" . urlencode($COURSE_ID);
                $prereqUrl = "uni.php?DEPT_ID=$DEPT_ID&page=add_prerequisite&COURSE_ID=" . urlencode($COURSE_ID);
                echo "<tr>";
                echo "<td>" . htmlspecialchars($COURSE_ID) . "</td>";
                echo "<td>" . htmlspecialchars($row['CourseName']) . "</td>";
                echo "<td>" . htmlspecialchars($row['CourseProgramme']) . "</td>";
                echo "<td>" . htmlspecialchars($row['CourseCategory']) . "</td>";
                echo "<td>" . htmlspecialchars($row['CourseECTS']) . "</td>";
                echo "<td>" . htmlspecialchars($row['CourseLoad']) . "</td>";
                echo "<td><a href='$prereqUrl'>Add Prerequisite</a></td>";
                echo "<td><a href='$editUrl'>Edit</a></td>";
                echo "</tr>";
            }
            echo "</table></div>";
        } else {
            echo "<p>No courses found.</p>";
        }

        echo "<h2>Course Prerequisites</h2>";

        $sql2 = "SELECT r.COURSE_ID, c1.CourseName AS CourseName, c1.CourseSemester,
                        r.PREREQ_ID, c2.CourseName AS PrereqName
                 FROM requires r
                 JOIN course c1 ON r.COURSE_ID = c1.COURSE_ID
                 JOIN course c2 ON r.PREREQ_ID = c2.COURSE_ID
                 WHERE c1.DEPT_ID = '$DEPT_ID'
                 ORDER BY c1.CourseSemester, c1.CourseName";
        $result2 = $conn->query($sql2);

        if ($result2->num_rows > 0) {
            $currentSem = null;
            echo "<div class='table-wrap'><table><tr><th>Course</th><th>Requires</th></tr>";
            while ($row = $result2->fetch_assoc()) {
                if ($row['CourseSemester'] !== $currentSem) {
                    $currentSem = $row['CourseSemester'];
                    echo "<tr class='sem-header'><td colspan='2'>Semester $currentSem</td></tr>";
                }
                $course = htmlspecialchars($row['CourseName'] . ' - ' . $row['COURSE_ID']);
                $prereq = htmlspecialchars($row['PrereqName'] . ' - ' . $row['PREREQ_ID']);
                echo "<tr><td>$course</td><td>$prereq</td></tr>";
            }
            echo "</table></div>";
        } else {
            echo "<p>No prerequisite requirements found.</p>";
        }
        $conn->close();
    ?>
</main>
