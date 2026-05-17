<?php $filter = $_GET['filter'] ?? 'all'; ?>

<main>
    <a href='uni.php?DEPT_ID=<?= $DEPT_ID ?>&page=add_student'>Import New Student</a>

    <nav id="filter-bar">
        <a href="uni.php?DEPT_ID=<?= $DEPT_ID ?>&page=students&filter=all" class="<?= $filter === 'all' ? 'selected' : '' ?>">Show All</a>
        <a href="uni.php?DEPT_ID=<?= $DEPT_ID ?>&page=students&filter=undergraduate" class="<?= $filter === 'undergraduate' ? 'selected' : '' ?>">Undergraduate</a>
        <a href="uni.php?DEPT_ID=<?= $DEPT_ID ?>&page=students&filter=postgraduate" class="<?= $filter === 'postgraduate' ? 'selected' : '' ?>">Postgraduate</a>
        <a href="uni.php?DEPT_ID=<?= $DEPT_ID ?>&page=students&filter=ptc" class="<?= $filter === 'ptc' ? 'selected' : '' ?>">PTC</a>
    </nav>

    <?php
        include __DIR__ . '/../conn_db.php';

        $filterCondition = '';
        if ($filter === 'undergraduate')  $filterCondition = 'AND u.AM_ID IS NOT NULL';
        elseif ($filter === 'postgraduate') $filterCondition = 'AND p.AM_ID IS NOT NULL';
        elseif ($filter === 'ptc')          $filterCondition = 'AND ptc.AM_ID IS NOT NULL';

        $sql = "SELECT s.*, CASE WHEN u.AM_ID IS NOT NULL THEN 'Undergraduate'
                                    WHEN p.AM_ID IS NOT NULL THEN 'Postgraduate'
                                    WHEN ptc.AM_ID IS NOT NULL THEN 'PTC' ELSE '-' END AS StudType,
                            pr.ProfFname, pr.ProfMname, pr.ProfLname,
                            u.AdmissionType, u.AdmissionRank,
                            p.FirstDegree,
                            ptc.UniversityOfOrigin, ptc.DepartmentOfOrigin
                    FROM professor pr LEFT JOIN student s on pr.PROF_ID = s.PROF_ID LEFT JOIN undergraduate u ON s.AM_ID = u.AM_ID LEFT JOIN postgraduate p ON s.AM_ID = p.AM_ID LEFT JOIN ptc ON s.AM_ID = ptc.AM_ID
                    WHERE s.DEPT_ID = '$DEPT_ID' $filterCondition";

        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $count = 0;
            echo "<div class='table-wrap'><table>";
            echo "<tr><th>No</th><th>Type</th>";
            if ($filter === 'undergraduate') {
                echo "<th>Admission Type</th><th>Admission Rank</th>";
            } elseif ($filter === 'postgraduate') {
                echo "<th>First Degree</th>";
            } elseif ($filter === 'ptc') {
                echo "<th>University of Origin</th><th>Department of Origin</th>";
            }
            echo "<th>Student ID</th><th>Supervising Professor</th>";
            echo "<th>First Name</th><th>Middle Name</th><th>Last Name</th><th>Address</th>";
            echo "<th>Phone Number</th><th>Email</th><th>Father's Name</th><th>Gender</th>";
            echo "<th>Birth Date</th><th>Birth Place</th><th>Citizenship</th>";
            echo "<th></th><th></th><th></th></tr>";
            while ($row = $result->fetch_assoc()) {
                $count++;
                $AM_ID           = $row["AM_ID"];
                $StudType        = $row["StudType"];
                $ProfFname       = $row["ProfFname"];
                $ProfMname       = $row["ProfMname"];
                if (!empty($ProfMname)) {
                    $ProfMname = substr($ProfMname, 0, 1) . ".";
                }
                $ProfLname       = $row["ProfLname"];
                $PROF_ID         = $row["PROF_ID"];
                $StudFname       = $row["StudFname"];
                $StudMname       = $row["StudMname"];
                $StudLname       = $row["StudLname"];
                $StudAddress     = $row["StudAddress"];
                $StudPhoneNumber = $row["StudPhoneNumber"];
                $StudEmail       = $row["StudEmail"];
                $StudFatherName  = $row["StudFatherName"];
                $StudGender      = $row["StudGender"];
                $StudBirthDate   = $row["StudBirthDate"];
                $StudBirthPlace  = $row["StudBirthPlace"];
                $StudCitizenship = $row["StudCitizenship"];

                $viewUrl   = "uni.php?DEPT_ID=$DEPT_ID&page=view_student&AM_ID=" . urlencode($AM_ID) . "&filter=$filter";
                $editUrl   = "uni.php?DEPT_ID=$DEPT_ID&page=edit_student&AM_ID=" . urlencode($AM_ID) . "&filter=$filter";
                $deleteUrl = "uni.php?DEPT_ID=$DEPT_ID&page=students&filter=$filter";

                echo "<tr>";
                echo "<td>$count</td>";
                echo "<td>$StudType</td>";
                if ($filter === 'undergraduate') {
                    echo "<td>{$row['AdmissionType']}</td><td>{$row['AdmissionRank']}</td>";
                } elseif ($filter === 'postgraduate') {
                    echo "<td>{$row['FirstDegree']}</td>";
                } elseif ($filter === 'ptc') {
                    echo "<td>{$row['UniversityOfOrigin']}</td><td>{$row['DepartmentOfOrigin']}</td>";
                }
                echo "<td>$AM_ID</td>";
                $profViewUrl = "uni.php?DEPT_ID=$DEPT_ID&page=view_professor&PROF_ID=" . urlencode($PROF_ID);
                echo "<td><a href='$profViewUrl'>$ProfFname $ProfMname $ProfLname - $PROF_ID</a></td>";
                echo "<td>$StudFname</td>";
                echo "<td>$StudMname</td>";
                echo "<td>$StudLname</td>";
                echo "<td>$StudAddress</td>";
                echo "<td>$StudPhoneNumber</td>";
                echo "<td>$StudEmail</td>";
                echo "<td>$StudFatherName</td>";
                echo "<td>$StudGender</td>";
                echo "<td>$StudBirthDate</td>";
                echo "<td>$StudBirthPlace</td>";
                echo "<td>$StudCitizenship</td>";
                echo "<td><a href='$viewUrl'>View Details</a></td>";
                echo "<td><a href='$editUrl'>Edit</a></td>";
                echo "<td>
                    <form method='POST' action='$deleteUrl' onsubmit='return confirm(\"Delete student $AM_ID?\")'>
                        <input type='hidden' name='action' value='delete'>
                        <input type='hidden' name='AM_ID' value='$AM_ID'>
                        <button type='submit'>Delete</button>
                    </form>
                </td>";
                echo "</tr>";
            }
            echo "</table></div>";
        } else {
            echo "No results found";
        }
        $conn->close();
    ?>
</main>
