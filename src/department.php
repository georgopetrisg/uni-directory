<main>
    <?php
        include 'conn_db.php';

        $sql = "SELECT * FROM department WHERE DEPT_ID = '$DEPT_ID'";

        $result = $conn->query($sql); 

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $DEPT_ID = $row["DEPT_ID"];
            $DeptName = $row["DeptName"];
            $DeptHeadquarters = $row["DeptHeadquarters"];
            $DeptMinSemesters = $row["DeptMinSemesters"];
            $DeptAddress = $row["DeptAddress"];
            $DeptPhoneNumber = $row["DeptPhoneNumber"];
            $DeptEmail = $row["DeptEmail"];
            $DeptWebsite = $row["DeptWebsite"];
            $DeptSocialMedia = $row["DeptSocialMedia"];
            echo "<table>";
            echo "<tr>";
            echo "<th>Department ID</th>";
            echo "<th>Name</th>";
            echo "<th>Headquarters</th>";
            echo "<th>Minimum Semesters</th>";
            echo "<th>Address</th>";
            echo "<th>Phone Number</th>";
            echo "<th>Email</th>";
            echo "<th>Website</th>";
            echo "<th>Social Media</th>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>$DEPT_ID</td>";
            echo "<td>$DeptName</td>";
            echo "<td>$DeptHeadquarters</td>";
            echo "<td>$DeptMinSemesters</td>";
            echo "<td>$DeptAddress</td>";
            echo "<td>$DeptPhoneNumber</td>";
            echo "<td>$DeptEmail</td>";
            echo "<td>$DeptWebsite</td>";
            echo "<td>$DeptSocialMedia</td>";
            echo "</tr>";
            echo "</table>";
        } else {
            echo "No results found";
        }
        $conn->close();
    ?>
</main>