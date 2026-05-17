<main>
    <a href='uni.php?DEPT_ID=<?= $DEPT_ID ?>&page=add_professor'>Import New Professor</a>

    <?php if (isset($formError)): ?>
        <p><strong>Error:</strong> <?= htmlspecialchars($formError) ?></p>
    <?php endif; ?>

    <?php
        include __DIR__ . '/../conn_db.php';

        $sql = "SELECT * FROM professor WHERE DEPT_ID = '$DEPT_ID' ORDER BY ProfLname, ProfFname";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $count = 0;
            echo "<div class='table-wrap'><table>";
            echo "<tr><th>No</th><th>Professor ID</th><th>First Name</th><th>Middle Name</th><th>Last Name</th>";
            echo "<th>Address</th><th>Phone Number</th><th>Email</th><th>Father's Name</th><th>Gender</th>";
            echo "<th>Birth Date</th><th>Birth Place</th><th>Citizenship</th><th>Speciality</th><th>Rank</th><th>Subject Area</th>";
            echo "<th></th><th></th><th></th></tr>";
            while ($row = $result->fetch_assoc()) {
                $count++;
                $PROF_ID   = $row['PROF_ID'];
                $viewUrl   = "uni.php?DEPT_ID=$DEPT_ID&page=view_professor&PROF_ID=" . urlencode($PROF_ID);
                $editUrl   = "uni.php?DEPT_ID=$DEPT_ID&page=edit_professor&PROF_ID=" . urlencode($PROF_ID);
                $deleteUrl = "uni.php?DEPT_ID=$DEPT_ID&page=professors";
                echo "<tr>";
                echo "<td>$count</td>";
                echo "<td>" . htmlspecialchars($PROF_ID) . "</td>";
                echo "<td>" . htmlspecialchars($row['ProfFname']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ProfMname'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($row['ProfLname']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ProfAddress']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ProfPhoneNumber']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ProfEmail']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ProfFatherName']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ProfGender']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ProfBirthDate']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ProfBirthPlace']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ProfCitizenship']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ProfSpeciality']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ProfRank']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ProfSubjectArea']) . "</td>";
                echo "<td><a href='$viewUrl'>View Details</a></td>";
                echo "<td><a href='$editUrl'>Edit</a></td>";
                echo "<td>
                    <form method='POST' action='$deleteUrl' onsubmit='return confirm(\"Delete professor $PROF_ID?\")'>
                        <input type='hidden' name='action' value='delete'>
                        <input type='hidden' name='PROF_ID' value='$PROF_ID'>
                        <button type='submit'>Delete</button>
                    </form>
                </td>";
                echo "</tr>";
            }
            echo "</table></div>";
        } else {
            echo "<p>No professors found.</p>";
        }
        $conn->close();
    ?>
</main>
