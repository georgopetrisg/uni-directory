<?php
    include __DIR__ . '/../conn_db.php';
    $editAM_ID = $_GET['AM_ID'] ?? '';

    $stmt = $conn->prepare(
        "SELECT s.*,
            CASE WHEN u.AM_ID IS NOT NULL THEN 'Undergraduate'
                 WHEN p.AM_ID IS NOT NULL THEN 'Postgraduate'
                 WHEN ptc.AM_ID IS NOT NULL THEN 'PTC'
                 ELSE '-' END AS StudType,
            u.AdmissionType, u.AdmissionRank,
            p.FirstDegree,
            ptc.UniversityOfOrigin, ptc.DepartmentOfOrigin
         FROM student s
         LEFT JOIN undergraduate u ON s.AM_ID = u.AM_ID
         LEFT JOIN postgraduate p ON s.AM_ID = p.AM_ID
         LEFT JOIN ptc ON s.AM_ID = ptc.AM_ID
         WHERE s.AM_ID = ? AND s.DEPT_ID = ?"
    );
    $stmt->bind_param("ss", $editAM_ID, $DEPT_ID);
    $stmt->execute();
    $stud = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $prof_result = $conn->query("SELECT PROF_ID, ProfFname, ProfLname FROM professor WHERE DEPT_ID = '" . $conn->real_escape_string($DEPT_ID) . "' ORDER BY ProfLname");
    $professors = [];
    while ($row = $prof_result->fetch_assoc()) { $professors[] = $row; }
    $conn->close();
?>

<main>
    <a href="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=students">Back to Students</a>
    <h2>Edit Student</h2>

    <?php if (!$stud): ?>
        <p>Student not found.</p>
    <?php else: ?>

    <?php if (isset($_GET['error'])): ?>
        <p><strong>Error:</strong> <?= htmlspecialchars($_GET['error']) ?></p>
    <?php endif; ?>

    <?php
        $back   = htmlspecialchars($_GET['back'] ?? 'students');
        $filter = htmlspecialchars($_GET['filter'] ?? 'all');
    ?>
    <form method="POST" action="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=edit_student"
          data-init-type="<?= strtolower($stud['StudType']) ?>">
        <input type="hidden" name="AM_ID" value="<?= htmlspecialchars($stud['AM_ID']) ?>">
        <input type="hidden" name="OldStudType" value="<?= htmlspecialchars($stud['StudType']) ?>">
        <input type="hidden" name="back" value="<?= $back ?>">
        <input type="hidden" name="filter" value="<?= $filter ?>">

        <fieldset>
            <legend>Student Information</legend>
            <label>Student ID (AM_ID):<br><input type="text" value="<?= htmlspecialchars($stud['AM_ID']) ?>" readonly></label><br><br>
            <label>Supervising Professor:<br>
                <select name="PROF_ID" required>
                    <option value="">-- Select Professor --</option>
                    <?php foreach ($professors as $prof): ?>
                        <option value="<?= htmlspecialchars($prof['PROF_ID']) ?>" <?= $stud['PROF_ID'] === $prof['PROF_ID'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($prof['ProfFname'] . ' ' . $prof['ProfLname']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label><br><br>
            <label>Student Type:<br>
                <label><input type="radio" name="StudType" value="Undergraduate" <?= $stud['StudType'] === 'Undergraduate' ? 'checked' : '' ?> required> Undergraduate</label>
                <label><input type="radio" name="StudType" value="Postgraduate" <?= $stud['StudType'] === 'Postgraduate' ? 'checked' : '' ?>> Postgraduate</label>
                <label><input type="radio" name="StudType" value="PTC" <?= $stud['StudType'] === 'PTC' ? 'checked' : '' ?>> PTC</label>
            </label>
        </fieldset>

        <fieldset id="undergraduate-fields" class="type-fields">
            <legend>Undergraduate Details</legend>
            <label>Admission Type:<br><input type="text" name="AdmissionType" maxlength="50" value="<?= htmlspecialchars($stud['AdmissionType'] ?? '') ?>"></label><br><br>
            <label>Admission Rank:<br><input type="number" name="AdmissionRank" min="1" value="<?= htmlspecialchars($stud['AdmissionRank'] ?? '') ?>"></label>
        </fieldset>

        <fieldset id="postgraduate-fields" class="type-fields">
            <legend>Postgraduate Details</legend>
            <label>First Degree:<br><input type="text" name="FirstDegree" maxlength="15" value="<?= htmlspecialchars($stud['FirstDegree'] ?? '') ?>"></label>
        </fieldset>

        <fieldset id="ptc-fields" class="type-fields">
            <legend>PTC Details</legend>
            <label>University of Origin:<br><input type="text" name="UniversityOfOrigin" maxlength="50" value="<?= htmlspecialchars($stud['UniversityOfOrigin'] ?? '') ?>"></label><br><br>
            <label>Department of Origin:<br><input type="text" name="DepartmentOfOrigin" maxlength="50" value="<?= htmlspecialchars($stud['DepartmentOfOrigin'] ?? '') ?>"></label>
        </fieldset>

        <fieldset>
            <legend>Personal Information</legend>
            <label>First Name:<br><input type="text" name="StudFname" required maxlength="50" value="<?= htmlspecialchars($stud['StudFname']) ?>"></label><br><br>
            <label>Middle Name (optional):<br><input type="text" name="StudMname" maxlength="50" value="<?= htmlspecialchars($stud['StudMname'] ?? '') ?>"></label><br><br>
            <label>Last Name:<br><input type="text" name="StudLname" required maxlength="50" value="<?= htmlspecialchars($stud['StudLname']) ?>"></label><br><br>
            <label>Address:<br><input type="text" name="StudAddress" required maxlength="50" value="<?= htmlspecialchars($stud['StudAddress']) ?>"></label><br><br>
            <label>Phone Number:<br><input type="tel" name="StudPhoneNumber" required maxlength="50" value="<?= htmlspecialchars($stud['StudPhoneNumber']) ?>"></label><br><br>
            <label>Email:<br><input type="email" name="StudEmail" required maxlength="50" value="<?= htmlspecialchars($stud['StudEmail']) ?>"></label><br><br>
            <label>Father's Name:<br><input type="text" name="StudFatherName" required maxlength="50" value="<?= htmlspecialchars($stud['StudFatherName']) ?>"></label><br><br>
            <label>Gender:<br>
                <select name="StudGender" required>
                    <option value="">-- Select --</option>
                    <option value="Male" <?= $stud['StudGender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= $stud['StudGender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
            </label><br><br>
            <label>Birth Date:<br><input type="date" name="StudBirthDate" required value="<?= htmlspecialchars($stud['StudBirthDate']) ?>"></label><br><br>
            <label>Birth Place:<br><input type="text" name="StudBirthPlace" required maxlength="50" value="<?= htmlspecialchars($stud['StudBirthPlace']) ?>"></label><br><br>
            <label>Citizenship:<br><input type="text" name="StudCitizenship" required maxlength="50" value="<?= htmlspecialchars($stud['StudCitizenship']) ?>"></label>
        </fieldset>

        <br>
        <button type="submit">Save Changes</button>
        <a href="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=<?= $back ?>&filter=<?= $filter ?><?= $back === 'view_student' ? '&AM_ID=' . urlencode($stud['AM_ID']) : '' ?>">Cancel</a>
    </form>
    <script src="students.js"></script>

    <?php endif; ?>
</main>
