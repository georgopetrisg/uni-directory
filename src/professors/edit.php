<?php
    include __DIR__ . '/../conn_db.php';
    $editPROF_ID = $_GET['PROF_ID'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM professor WHERE PROF_ID = ? AND DEPT_ID = ?");
    $stmt->bind_param("ss", $editPROF_ID, $DEPT_ID);
    $stmt->execute();
    $prof = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $conn->close();
?>

<main>
    <a href="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=professors">Back to Professors</a>
    <h2>Edit Professor</h2>

    <?php if (!$prof): ?>
        <p>Professor not found.</p>
    <?php else: ?>

    <?php if (isset($_GET['error'])): ?>
        <p><strong>Error:</strong> <?= htmlspecialchars($_GET['error']) ?></p>
    <?php endif; ?>

    <?php $back = htmlspecialchars($_GET['back'] ?? 'professors'); ?>
    <form method="POST" action="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=edit_professor">
        <input type="hidden" name="PROF_ID" value="<?= htmlspecialchars($prof['PROF_ID']) ?>">
        <input type="hidden" name="back" value="<?= $back ?>">

        <fieldset>
            <legend>Professor Information</legend>
            <label>Professor ID:<br><input type="text" value="<?= htmlspecialchars($prof['PROF_ID']) ?>" readonly></label><br><br>
            <label>Rank:<br>
                <select name="ProfRank" required>
                    <option value="">-- Select --</option>
                    <?php foreach (['Professor', 'Associate Professor', 'Assistant Professor', 'Lecturer'] as $rank): ?>
                        <option value="<?= $rank ?>" <?= $prof['ProfRank'] === $rank ? 'selected' : '' ?>><?= $rank ?></option>
                    <?php endforeach; ?>
                </select>
            </label><br><br>
            <label>Speciality:<br><input type="text" name="ProfSpeciality" required maxlength="50" value="<?= htmlspecialchars($prof['ProfSpeciality']) ?>"></label><br><br>
            <label>Subject Area:<br><input type="text" name="ProfSubjectArea" required maxlength="50" value="<?= htmlspecialchars($prof['ProfSubjectArea']) ?>"></label>
        </fieldset>

        <fieldset>
            <legend>Personal Information</legend>
            <label>First Name:<br><input type="text" name="ProfFname" required maxlength="50" value="<?= htmlspecialchars($prof['ProfFname']) ?>"></label><br><br>
            <label>Middle Name (optional):<br><input type="text" name="ProfMname" maxlength="50" value="<?= htmlspecialchars($prof['ProfMname'] ?? '') ?>"></label><br><br>
            <label>Last Name:<br><input type="text" name="ProfLname" required maxlength="50" value="<?= htmlspecialchars($prof['ProfLname']) ?>"></label><br><br>
            <label>Address:<br><input type="text" name="ProfAddress" required maxlength="50" value="<?= htmlspecialchars($prof['ProfAddress']) ?>"></label><br><br>
            <label>Phone Number:<br><input type="tel" name="ProfPhoneNumber" required maxlength="50" value="<?= htmlspecialchars($prof['ProfPhoneNumber']) ?>"></label><br><br>
            <label>Email:<br><input type="email" name="ProfEmail" required maxlength="50" value="<?= htmlspecialchars($prof['ProfEmail']) ?>"></label><br><br>
            <label>Father's Name:<br><input type="text" name="ProfFatherName" required maxlength="50" value="<?= htmlspecialchars($prof['ProfFatherName']) ?>"></label><br><br>
            <label>Gender:<br>
                <select name="ProfGender" required>
                    <option value="">-- Select --</option>
                    <option value="Male" <?= $prof['ProfGender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= $prof['ProfGender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
            </label><br><br>
            <label>Birth Date:<br><input type="date" name="ProfBirthDate" required value="<?= htmlspecialchars($prof['ProfBirthDate']) ?>"></label><br><br>
            <label>Birth Place:<br><input type="text" name="ProfBirthPlace" required maxlength="50" value="<?= htmlspecialchars($prof['ProfBirthPlace']) ?>"></label><br><br>
            <label>Citizenship:<br><input type="text" name="ProfCitizenship" required maxlength="50" value="<?= htmlspecialchars($prof['ProfCitizenship']) ?>"></label>
        </fieldset>

        <br>
        <button type="submit">Save Changes</button>
        <a href="uni.php?DEPT_ID=<?= htmlspecialchars($DEPT_ID) ?>&page=<?= $back ?><?= $back === 'view_professor' ? '&PROF_ID=' . urlencode($prof['PROF_ID']) : '' ?>">Cancel</a>
    </form>

    <?php endif; ?>
</main>
