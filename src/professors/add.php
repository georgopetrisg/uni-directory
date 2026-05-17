<?php
    include __DIR__ . '/../conn_db.php';
    $professors = [];
    $conn->close();

    $fd  = $formData ?? [];
    $err = $formError ?? (isset($_GET['error']) ? urldecode($_GET['error']) : null);
?>

<main>
    <a href="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=professors">Back to Professors</a>
    <h2>Import New Professor</h2>

    <?php if ($err): ?>
        <p><strong>Error:</strong> <?= htmlspecialchars($err) ?></p>
    <?php endif; ?>

    <form method="POST" action="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=add_professor" autocomplete="off">

        <fieldset>
            <legend>Professor Information</legend>
            <label>Professor ID:<br><input type="text" name="PROF_ID" required maxlength="10" value="<?= htmlspecialchars($fd['PROF_ID'] ?? '') ?>"></label><br><br>
            <label>Rank:<br>
                <select name="ProfRank" required>
                    <option value="">-- Select --</option>
                    <?php foreach (['Professor', 'Associate Professor', 'Assistant Professor', 'Lecturer'] as $rank): ?>
                        <option value="<?= $rank ?>" <?= ($fd['ProfRank'] ?? '') === $rank ? 'selected' : '' ?>><?= $rank ?></option>
                    <?php endforeach; ?>
                </select>
            </label><br><br>
            <label>Speciality:<br><input type="text" name="ProfSpeciality" required maxlength="50" value="<?= htmlspecialchars($fd['ProfSpeciality'] ?? '') ?>"></label><br><br>
            <label>Subject Area:<br><input type="text" name="ProfSubjectArea" required maxlength="50" value="<?= htmlspecialchars($fd['ProfSubjectArea'] ?? '') ?>"></label>
        </fieldset>

        <fieldset>
            <legend>Personal Information</legend>
            <label>First Name:<br><input type="text" name="ProfFname" required maxlength="50" value="<?= htmlspecialchars($fd['ProfFname'] ?? '') ?>"></label><br><br>
            <label>Middle Name (optional):<br><input type="text" name="ProfMname" maxlength="50" value="<?= htmlspecialchars($fd['ProfMname'] ?? '') ?>"></label><br><br>
            <label>Last Name:<br><input type="text" name="ProfLname" required maxlength="50" value="<?= htmlspecialchars($fd['ProfLname'] ?? '') ?>"></label><br><br>
            <label>Address:<br><input type="text" name="ProfAddress" required maxlength="50" value="<?= htmlspecialchars($fd['ProfAddress'] ?? '') ?>"></label><br><br>
            <label>Phone Number:<br><input type="tel" name="ProfPhoneNumber" required maxlength="50" value="<?= htmlspecialchars($fd['ProfPhoneNumber'] ?? '') ?>"></label><br><br>
            <label>Email:<br><input type="email" name="ProfEmail" required maxlength="50" value="<?= htmlspecialchars($fd['ProfEmail'] ?? '') ?>"></label><br><br>
            <label>Father's Name:<br><input type="text" name="ProfFatherName" required maxlength="50" value="<?= htmlspecialchars($fd['ProfFatherName'] ?? '') ?>"></label><br><br>
            <label>Gender:<br>
                <select name="ProfGender" required>
                    <option value="">-- Select --</option>
                    <option value="Male" <?= ($fd['ProfGender'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= ($fd['ProfGender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
            </label><br><br>
            <label>Birth Date:<br><input type="date" name="ProfBirthDate" required value="<?= htmlspecialchars($fd['ProfBirthDate'] ?? '') ?>"></label><br><br>
            <label>Birth Place:<br><input type="text" name="ProfBirthPlace" required maxlength="50" value="<?= htmlspecialchars($fd['ProfBirthPlace'] ?? '') ?>"></label><br><br>
            <label>Citizenship:<br><input type="text" name="ProfCitizenship" required maxlength="50" value="<?= htmlspecialchars($fd['ProfCitizenship'] ?? '') ?>"></label>
        </fieldset>

        <br>
        <button type="submit">Import Professor</button>
        <a href="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=professors">Cancel</a>
    </form>
</main>
