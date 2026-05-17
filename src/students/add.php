<?php
    include __DIR__ . '/../conn_db.php';
    $prof_result = $conn->query("SELECT PROF_ID, ProfFname, ProfLname FROM professor WHERE DEPT_ID = '" . $conn->real_escape_string($DEPT_ID) . "' ORDER BY ProfLname");
    $professors = [];
    while ($row = $prof_result->fetch_assoc()) { $professors[] = $row; }
    $conn->close();

    $fd = $formData ?? [];
    $err = $formError ?? (isset($_GET['error']) ? urldecode($_GET['error']) : null);
?>

<main>
    <a href="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=students">Back to Students</a>
    <h2>Import New Student</h2>

    <?php if ($err): ?>
        <p><strong>Error:</strong> <?= htmlspecialchars($err) ?></p>
    <?php endif; ?>

    <form method="POST" action="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=add_student"
          data-init-type="<?= htmlspecialchars(strtolower($fd['StudType'] ?? '')) ?>"
          autocomplete="off">
        <fieldset>
            <legend>Student Information</legend>
            <label>Student ID (AM_ID):<br><input type="text" name="AM_ID" required maxlength="10" value="<?= htmlspecialchars($fd['AM_ID'] ?? '') ?>"></label><br><br>
            <label>Supervising Professor:<br>
                <select name="PROF_ID" required>
                    <option value="">-- Select Professor --</option>
                    <?php foreach ($professors as $prof): ?>
                        <option value="<?= htmlspecialchars($prof['PROF_ID']) ?>" <?= ($fd['PROF_ID'] ?? '') === $prof['PROF_ID'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($prof['ProfFname'] . ' ' . $prof['ProfLname']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label><br><br>
            <label>Student Type:<br>
                <label><input type="radio" name="StudType" value="Undergraduate" <?= ($fd['StudType'] ?? '') === 'Undergraduate' ? 'checked' : '' ?> required> Undergraduate</label>
                <label><input type="radio" name="StudType" value="Postgraduate" <?= ($fd['StudType'] ?? '') === 'Postgraduate' ? 'checked' : '' ?>> Postgraduate</label>
                <label><input type="radio" name="StudType" value="PTC" <?= ($fd['StudType'] ?? '') === 'PTC' ? 'checked' : '' ?>> PTC</label>
            </label>
        </fieldset>

        <fieldset id="undergraduate-fields" class="type-fields">
            <legend>Undergraduate Details</legend>
            <label>Admission Type:<br><input type="text" name="AdmissionType" maxlength="50" value="<?= htmlspecialchars($fd['AdmissionType'] ?? '') ?>"></label><br><br>
            <label>Admission Rank:<br><input type="number" name="AdmissionRank" min="1" value="<?= htmlspecialchars($fd['AdmissionRank'] ?? '') ?>"></label>
        </fieldset>

        <fieldset id="postgraduate-fields" class="type-fields">
            <legend>Postgraduate Details</legend>
            <label>First Degree:<br><input type="text" name="FirstDegree" maxlength="15" value="<?= htmlspecialchars($fd['FirstDegree'] ?? '') ?>"></label>
        </fieldset>

        <fieldset id="ptc-fields" class="type-fields">
            <legend>PTC Details</legend>
            <label>University of Origin:<br><input type="text" name="UniversityOfOrigin" maxlength="50" value="<?= htmlspecialchars($fd['UniversityOfOrigin'] ?? '') ?>"></label><br><br>
            <label>Department of Origin:<br><input type="text" name="DepartmentOfOrigin" maxlength="50" value="<?= htmlspecialchars($fd['DepartmentOfOrigin'] ?? '') ?>"></label>
        </fieldset>

        <fieldset>
            <legend>Personal Information</legend>
            <label>First Name:<br><input type="text" name="StudFname" required maxlength="50" value="<?= htmlspecialchars($fd['StudFname'] ?? '') ?>"></label><br><br>
            <label>Middle Name (optional):<br><input type="text" name="StudMname" maxlength="50" value="<?= htmlspecialchars($fd['StudMname'] ?? '') ?>"></label><br><br>
            <label>Last Name:<br><input type="text" name="StudLname" required maxlength="50" value="<?= htmlspecialchars($fd['StudLname'] ?? '') ?>"></label><br><br>
            <label>Address:<br><input type="text" name="StudAddress" required maxlength="50" value="<?= htmlspecialchars($fd['StudAddress'] ?? '') ?>"></label><br><br>
            <label>Phone Number:<br><input type="tel" name="StudPhoneNumber" required maxlength="50" value="<?= htmlspecialchars($fd['StudPhoneNumber'] ?? '') ?>"></label><br><br>
            <label>Email:<br><input type="email" name="StudEmail" required maxlength="50" value="<?= htmlspecialchars($fd['StudEmail'] ?? '') ?>"></label><br><br>
            <label>Father's Name:<br><input type="text" name="StudFatherName" required maxlength="50" value="<?= htmlspecialchars($fd['StudFatherName'] ?? '') ?>"></label><br><br>
            <label>Gender:<br>
                <select name="StudGender" required>
                    <option value="">-- Select --</option>
                    <option value="Male" <?= ($fd['StudGender'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= ($fd['StudGender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
            </label><br><br>
            <label>Birth Date:<br><input type="date" name="StudBirthDate" required value="<?= htmlspecialchars($fd['StudBirthDate'] ?? '') ?>"></label><br><br>
            <label>Birth Place:<br><input type="text" name="StudBirthPlace" required maxlength="50" value="<?= htmlspecialchars($fd['StudBirthPlace'] ?? '') ?>"></label><br><br>
            <label>Citizenship:<br><input type="text" name="StudCitizenship" required maxlength="50" value="<?= htmlspecialchars($fd['StudCitizenship'] ?? '') ?>"></label>
        </fieldset>

        <br>
        <button type="submit">Import Student</button>
        <a href="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=students">Cancel</a>
    </form>
    <script src="students.js"></script>
</main>
