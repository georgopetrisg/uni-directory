<?php
    include 'conn_db.php';

    if (!isset($_GET['DEPT_ID'])) {
        header("Location: index.html");
        exit();
    }

    $DEPT_ID = $_GET['DEPT_ID'];
    $sql = "SELECT DeptName FROM department WHERE DEPT_ID = '$DEPT_ID'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    $DeptName = $row["DeptName"];

    $page = $_GET['page'] ?? 'home';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        if ($page === 'add_student') {
            $AM_ID           = strtolower(trim($_POST['AM_ID']));
            $PROF_ID         = $_POST['PROF_ID'];
            $StudFname       = trim($_POST['StudFname']);
            $StudMname       = !empty($_POST['StudMname']) ? trim($_POST['StudMname']) : null;
            $StudLname       = trim($_POST['StudLname']);
            $StudAddress     = trim($_POST['StudAddress']);
            $StudPhoneNumber = trim($_POST['StudPhoneNumber']);
            $StudEmail       = strtolower(trim($_POST['StudEmail']));
            $StudFatherName  = trim($_POST['StudFatherName']);
            $StudGender      = $_POST['StudGender'];
            $StudBirthDate   = $_POST['StudBirthDate'];
            $StudBirthPlace  = trim($_POST['StudBirthPlace']);
            $StudCitizen     = trim($_POST['StudCitizenship']);
            $StudType        = $_POST['StudType'];

            $check = $conn->prepare("SELECT 1 FROM student WHERE AM_ID = ?");
            $check->bind_param("s", $AM_ID);
            $check->execute();
            $check->store_result();
            $isDuplicate = $check->num_rows > 0;
            $check->close();

            if ($isDuplicate) {
                $formError = "Student with the ID \"$AM_ID\" already exists. Please use a different ID.";
                $formData  = $_POST;
                // fall through — $conn->close() below handles cleanup
            } else {
                $stmt = $conn->prepare(
                    "INSERT INTO student (AM_ID, DEPT_ID, PROF_ID, StudFname, StudMname, StudLname, StudAddress, StudPhoneNumber, StudEmail, StudFatherName, StudGender, StudBirthDate, StudBirthPlace, StudCitizenship)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );
                $stmt->bind_param("ssssssssssssss",
                    $AM_ID, $DEPT_ID, $PROF_ID,
                    $StudFname, $StudMname, $StudLname,
                    $StudAddress, $StudPhoneNumber, $StudEmail,
                    $StudFatherName, $StudGender, $StudBirthDate,
                    $StudBirthPlace, $StudCitizen
                );

                if (!$stmt->execute()) {
                    $err = urlencode($stmt->error);
                    $stmt->close(); $conn->close();
                    header("Location: uni.php?DEPT_ID=$DEPT_ID&page=add_student&error=$err");
                    exit();
                }
                $stmt->close();

                if ($StudType === 'Undergraduate') {
                    $AdmType = trim($_POST['AdmissionType']);
                    $AdmRank = (int)$_POST['AdmissionRank'];
                    $stmt2 = $conn->prepare("INSERT INTO undergraduate (AM_ID, AdmissionType, AdmissionRank) VALUES (?, ?, ?)");
                    $stmt2->bind_param("ssi", $AM_ID, $AdmType, $AdmRank);
                    $stmt2->execute(); $stmt2->close();
                } elseif ($StudType === 'Postgraduate') {
                    $FirstDegree = trim($_POST['FirstDegree']);
                    $stmt2 = $conn->prepare("INSERT INTO postgraduate (AM_ID, FirstDegree) VALUES (?, ?)");
                    $stmt2->bind_param("ss", $AM_ID, $FirstDegree);
                    $stmt2->execute(); $stmt2->close();
                } elseif ($StudType === 'PTC') {
                    $UniOrigin  = trim($_POST['UniversityOfOrigin']);
                    $DeptOrigin = trim($_POST['DepartmentOfOrigin']);
                    $stmt2 = $conn->prepare("INSERT INTO ptc (AM_ID, UniversityOfOrigin, DepartmentOfOrigin) VALUES (?, ?, ?)");
                    $stmt2->bind_param("sss", $AM_ID, $UniOrigin, $DeptOrigin);
                    $stmt2->execute(); $stmt2->close();
                }

                $conn->close();
                header("Location: uni.php?DEPT_ID=$DEPT_ID&page=students");
                exit();
            }

        } elseif ($page === 'edit_student') {
            $AM_ID           = $_POST['AM_ID'];
            $PROF_ID         = $_POST['PROF_ID'];
            $StudFname       = trim($_POST['StudFname']);
            $StudMname       = !empty($_POST['StudMname']) ? trim($_POST['StudMname']) : null;
            $StudLname       = trim($_POST['StudLname']);
            $StudAddress     = trim($_POST['StudAddress']);
            $StudPhoneNumber = trim($_POST['StudPhoneNumber']);
            $StudEmail       = strtolower(trim($_POST['StudEmail']));
            $StudFatherName  = trim($_POST['StudFatherName']);
            $StudGender      = $_POST['StudGender'];
            $StudBirthDate   = $_POST['StudBirthDate'];
            $StudBirthPlace  = trim($_POST['StudBirthPlace']);
            $StudCitizen     = trim($_POST['StudCitizenship']);
            $StudType        = $_POST['StudType'];
            $OldStudType     = $_POST['OldStudType'];

            $stmt = $conn->prepare(
                "UPDATE student SET PROF_ID=?, StudFname=?, StudMname=?, StudLname=?, StudAddress=?, StudPhoneNumber=?, StudEmail=?, StudFatherName=?, StudGender=?, StudBirthDate=?, StudBirthPlace=?, StudCitizenship=? WHERE AM_ID=?"
            );
            $stmt->bind_param("sssssssssssss",
                $PROF_ID, $StudFname, $StudMname, $StudLname,
                $StudAddress, $StudPhoneNumber, $StudEmail,
                $StudFatherName, $StudGender, $StudBirthDate,
                $StudBirthPlace, $StudCitizen, $AM_ID
            );

            if (!$stmt->execute()) {
                $err = urlencode($stmt->error);
                $stmt->close(); $conn->close();
                header("Location: uni.php?DEPT_ID=$DEPT_ID&page=edit_student&AM_ID=" . urlencode($AM_ID) . "&error=$err");
                exit();
            }
            $stmt->close();

            $typeMap = ['Undergraduate' => 'undergraduate', 'Postgraduate' => 'postgraduate', 'PTC' => 'ptc'];

            if ($StudType !== $OldStudType) {
                if (isset($typeMap[$OldStudType])) {
                    $oldTable = $typeMap[$OldStudType];
                    $stmt = $conn->prepare("DELETE FROM $oldTable WHERE AM_ID = ?");
                    $stmt->bind_param("s", $AM_ID);
                    $stmt->execute(); $stmt->close();
                }
                if ($StudType === 'Undergraduate') {
                    $AdmType = trim($_POST['AdmissionType']);
                    $AdmRank = (int)$_POST['AdmissionRank'];
                    $stmt = $conn->prepare("INSERT INTO undergraduate (AM_ID, AdmissionType, AdmissionRank) VALUES (?, ?, ?)");
                    $stmt->bind_param("ssi", $AM_ID, $AdmType, $AdmRank);
                    $stmt->execute(); $stmt->close();
                } elseif ($StudType === 'Postgraduate') {
                    $FirstDegree = trim($_POST['FirstDegree']);
                    $stmt = $conn->prepare("INSERT INTO postgraduate (AM_ID, FirstDegree) VALUES (?, ?)");
                    $stmt->bind_param("ss", $AM_ID, $FirstDegree);
                    $stmt->execute(); $stmt->close();
                } elseif ($StudType === 'PTC') {
                    $UniOrigin  = trim($_POST['UniversityOfOrigin']);
                    $DeptOrigin = trim($_POST['DepartmentOfOrigin']);
                    $stmt = $conn->prepare("INSERT INTO ptc (AM_ID, UniversityOfOrigin, DepartmentOfOrigin) VALUES (?, ?, ?)");
                    $stmt->bind_param("sss", $AM_ID, $UniOrigin, $DeptOrigin);
                    $stmt->execute(); $stmt->close();
                }
            } else {
                if ($StudType === 'Undergraduate') {
                    $AdmType = trim($_POST['AdmissionType']);
                    $AdmRank = (int)$_POST['AdmissionRank'];
                    $stmt = $conn->prepare("UPDATE undergraduate SET AdmissionType=?, AdmissionRank=? WHERE AM_ID=?");
                    $stmt->bind_param("sis", $AdmType, $AdmRank, $AM_ID);
                    $stmt->execute(); $stmt->close();
                } elseif ($StudType === 'Postgraduate') {
                    $FirstDegree = trim($_POST['FirstDegree']);
                    $stmt = $conn->prepare("UPDATE postgraduate SET FirstDegree=? WHERE AM_ID=?");
                    $stmt->bind_param("ss", $FirstDegree, $AM_ID);
                    $stmt->execute(); $stmt->close();
                } elseif ($StudType === 'PTC') {
                    $UniOrigin  = trim($_POST['UniversityOfOrigin']);
                    $DeptOrigin = trim($_POST['DepartmentOfOrigin']);
                    $stmt = $conn->prepare("UPDATE ptc SET UniversityOfOrigin=?, DepartmentOfOrigin=? WHERE AM_ID=?");
                    $stmt->bind_param("sss", $UniOrigin, $DeptOrigin, $AM_ID);
                    $stmt->execute(); $stmt->close();
                }
            }

            $back   = $_POST['back'] ?? 'students';
            $filter = $_POST['filter'] ?? 'all';
            $conn->close();
            if ($back === 'view_student') {
                header("Location: uni.php?DEPT_ID=$DEPT_ID&page=view_student&AM_ID=" . urlencode($AM_ID) . "&filter=" . urlencode($filter));
            } else {
                header("Location: uni.php?DEPT_ID=$DEPT_ID&page=students&filter=" . urlencode($filter));
            }
            exit();

        } elseif (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['AM_ID'])) {
            $AM_ID = $_POST['AM_ID'];
            $stmt = $conn->prepare("DELETE FROM student WHERE AM_ID = ?");
            $stmt->bind_param("s", $AM_ID);
            $stmt->execute(); $stmt->close();
            $conn->close();
            header("Location: uni.php?DEPT_ID=$DEPT_ID&page=students");
            exit();

        } elseif ($page === 'add_professor') {
            $PROF_ID         = strtolower(trim($_POST['PROF_ID']));
            $ProfFname       = trim($_POST['ProfFname']);
            $ProfMname       = !empty($_POST['ProfMname']) ? trim($_POST['ProfMname']) : null;
            $ProfLname       = trim($_POST['ProfLname']);
            $ProfAddress     = trim($_POST['ProfAddress']);
            $ProfPhoneNumber = trim($_POST['ProfPhoneNumber']);
            $ProfEmail       = strtolower(trim($_POST['ProfEmail']));
            $ProfFatherName  = trim($_POST['ProfFatherName']);
            $ProfGender      = $_POST['ProfGender'];
            $ProfBirthDate   = $_POST['ProfBirthDate'];
            $ProfBirthPlace  = trim($_POST['ProfBirthPlace']);
            $ProfCitizenship = trim($_POST['ProfCitizenship']);
            $ProfSpeciality  = trim($_POST['ProfSpeciality']);
            $ProfRank        = $_POST['ProfRank'];
            $ProfSubjectArea = trim($_POST['ProfSubjectArea']);

            $check = $conn->prepare("SELECT 1 FROM professor WHERE PROF_ID = ?");
            $check->bind_param("s", $PROF_ID);
            $check->execute();
            $check->store_result();
            $isDuplicate = $check->num_rows > 0;
            $check->close();

            if ($isDuplicate) {
                $formError = "Professor with the ID \"$PROF_ID\" already exists. Please use a different ID.";
                $formData  = $_POST;
            } else {
                $stmt = $conn->prepare(
                    "INSERT INTO professor (PROF_ID, DEPT_ID, ProfFname, ProfMname, ProfLname, ProfAddress, ProfPhoneNumber, ProfEmail, ProfFatherName, ProfGender, ProfBirthDate, ProfBirthPlace, ProfCitizenship, ProfSpeciality, ProfRank, ProfSubjectArea)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );
                $stmt->bind_param("ssssssssssssssss",
                    $PROF_ID, $DEPT_ID, $ProfFname, $ProfMname, $ProfLname,
                    $ProfAddress, $ProfPhoneNumber, $ProfEmail, $ProfFatherName,
                    $ProfGender, $ProfBirthDate, $ProfBirthPlace, $ProfCitizenship,
                    $ProfSpeciality, $ProfRank, $ProfSubjectArea
                );

                if (!$stmt->execute()) {
                    $err = urlencode($stmt->error);
                    $stmt->close(); $conn->close();
                    header("Location: uni.php?DEPT_ID=$DEPT_ID&page=add_professor&error=$err");
                    exit();
                }
                $stmt->close();
                $conn->close();
                header("Location: uni.php?DEPT_ID=$DEPT_ID&page=professors");
                exit();
            }

        } elseif ($page === 'edit_professor') {
            $PROF_ID         = $_POST['PROF_ID'];
            $ProfFname       = trim($_POST['ProfFname']);
            $ProfMname       = !empty($_POST['ProfMname']) ? trim($_POST['ProfMname']) : null;
            $ProfLname       = trim($_POST['ProfLname']);
            $ProfAddress     = trim($_POST['ProfAddress']);
            $ProfPhoneNumber = trim($_POST['ProfPhoneNumber']);
            $ProfEmail       = strtolower(trim($_POST['ProfEmail']));
            $ProfFatherName  = trim($_POST['ProfFatherName']);
            $ProfGender      = $_POST['ProfGender'];
            $ProfBirthDate   = $_POST['ProfBirthDate'];
            $ProfBirthPlace  = trim($_POST['ProfBirthPlace']);
            $ProfCitizenship = trim($_POST['ProfCitizenship']);
            $ProfSpeciality  = trim($_POST['ProfSpeciality']);
            $ProfRank        = $_POST['ProfRank'];
            $ProfSubjectArea = trim($_POST['ProfSubjectArea']);

            $stmt = $conn->prepare(
                "UPDATE professor SET ProfFname=?, ProfMname=?, ProfLname=?, ProfAddress=?, ProfPhoneNumber=?, ProfEmail=?, ProfFatherName=?, ProfGender=?, ProfBirthDate=?, ProfBirthPlace=?, ProfCitizenship=?, ProfSpeciality=?, ProfRank=?, ProfSubjectArea=? WHERE PROF_ID=?"
            );
            $stmt->bind_param("sssssssssssssss",
                $ProfFname, $ProfMname, $ProfLname, $ProfAddress, $ProfPhoneNumber,
                $ProfEmail, $ProfFatherName, $ProfGender, $ProfBirthDate,
                $ProfBirthPlace, $ProfCitizenship, $ProfSpeciality, $ProfRank, $ProfSubjectArea,
                $PROF_ID
            );

            if (!$stmt->execute()) {
                $err = urlencode($stmt->error);
                $stmt->close(); $conn->close();
                header("Location: uni.php?DEPT_ID=$DEPT_ID&page=edit_professor&PROF_ID=" . urlencode($PROF_ID) . "&error=$err");
                exit();
            }
            $stmt->close();
            $back = $_POST['back'] ?? 'professors';
            $conn->close();
            if ($back === 'view_professor') {
                header("Location: uni.php?DEPT_ID=$DEPT_ID&page=view_professor&PROF_ID=" . urlencode($PROF_ID));
            } else {
                header("Location: uni.php?DEPT_ID=$DEPT_ID&page=professors");
            }
            exit();

        } elseif ($page === 'add_course') {
            $COURSE_ID       = strtoupper(trim($_POST['COURSE_ID']));
            $CourseName      = trim($_POST['CourseName']);
            $CourseProgramme = trim($_POST['CourseProgramme']);
            $CourseCategory  = $_POST['CourseCategory'];
            $CourseECTS      = (int)$_POST['CourseECTS'];
            $CourseLoad      = (float)$_POST['CourseLoad'];
            $CourseSemester  = (int)$_POST['CourseSemester'];

            $check = $conn->prepare("SELECT 1 FROM course WHERE COURSE_ID = ?");
            $check->bind_param("s", $COURSE_ID);
            $check->execute();
            $check->store_result();
            $isDuplicate = $check->num_rows > 0;
            $check->close();

            if ($isDuplicate) {
                $formError = "Course with the ID \"$COURSE_ID\" already exists. Please use a different ID.";
                $formData  = $_POST;
            } else {
                $stmt = $conn->prepare(
                    "INSERT INTO course (COURSE_ID, DEPT_ID, CourseName, CourseProgramme, CourseCategory, CourseECTS, CourseLoad, CourseSemester)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
                );
                $stmt->bind_param("sssssiid", $COURSE_ID, $DEPT_ID, $CourseName, $CourseProgramme, $CourseCategory, $CourseECTS, $CourseLoad, $CourseSemester);

                if (!$stmt->execute()) {
                    $err = urlencode($stmt->error);
                    $stmt->close(); $conn->close();
                    header("Location: uni.php?DEPT_ID=$DEPT_ID&page=add_course&error=$err");
                    exit();
                }
                $stmt->close();
                $conn->close();
                header("Location: uni.php?DEPT_ID=$DEPT_ID&page=courses");
                exit();
            }

        } elseif ($page === 'edit_course') {
            $COURSE_ID      = $_POST['COURSE_ID'];
            $CourseName     = trim($_POST['CourseName']);
            $CourseProgramme = trim($_POST['CourseProgramme']);
            $CourseCategory = trim($_POST['CourseCategory']);
            $CourseECTS     = (int)$_POST['CourseECTS'];
            $CourseLoad     = (float)$_POST['CourseLoad'];
            $CourseSemester = (int)$_POST['CourseSemester'];

            $stmt = $conn->prepare(
                "UPDATE course SET CourseName=?, CourseProgramme=?, CourseCategory=?, CourseECTS=?, CourseLoad=?, CourseSemester=? WHERE COURSE_ID=?"
            );
            $stmt->bind_param("sssiids", $CourseName, $CourseProgramme, $CourseCategory, $CourseECTS, $CourseLoad, $CourseSemester, $COURSE_ID);

            if (!$stmt->execute()) {
                $err = urlencode($stmt->error);
                $stmt->close(); $conn->close();
                header("Location: uni.php?DEPT_ID=$DEPT_ID&page=edit_course&COURSE_ID=" . urlencode($COURSE_ID) . "&error=$err");
                exit();
            }
            $stmt->close();
            $conn->close();
            header("Location: uni.php?DEPT_ID=$DEPT_ID&page=courses");
            exit();

        } elseif ($page === 'add_prerequisite') {
            $COURSE_ID = $_POST['COURSE_ID'];
            $PREREQ_ID = $_POST['PREREQ_ID'];

            $check = $conn->prepare("SELECT 1 FROM requires WHERE COURSE_ID = ? AND PREREQ_ID = ?");
            $check->bind_param("ss", $COURSE_ID, $PREREQ_ID);
            $check->execute();
            $check->store_result();
            $isDuplicate = $check->num_rows > 0;
            $check->close();

            if ($isDuplicate) {
                $formError = "\"$PREREQ_ID\" is already a prerequisite of \"$COURSE_ID\".";
            } else {
                $stmt = $conn->prepare("INSERT INTO requires (COURSE_ID, PREREQ_ID) VALUES (?, ?)");
                $stmt->bind_param("ss", $COURSE_ID, $PREREQ_ID);
                $stmt->execute(); $stmt->close();
                $conn->close();
                header("Location: uni.php?DEPT_ID=$DEPT_ID&page=courses");
                exit();
            }

        } elseif (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['COURSE_ID'])) {
            $COURSE_ID = $_POST['COURSE_ID'];
            $stmt = $conn->prepare("DELETE FROM course WHERE COURSE_ID = ?");
            $stmt->bind_param("s", $COURSE_ID);
            $stmt->execute(); $stmt->close();
            $conn->close();
            header("Location: uni.php?DEPT_ID=$DEPT_ID&page=courses");
            exit();

        } elseif (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['PROF_ID'])) {
            $PROF_ID = $_POST['PROF_ID'];
            $check = $conn->prepare("SELECT AM_ID FROM student WHERE PROF_ID = ? AND DEPT_ID = ?");
            $check->bind_param("ss", $PROF_ID, $DEPT_ID);
            $check->execute();
            $supervised = $check->get_result();
            $check->close();
            if ($supervised->num_rows > 0) {
                $ids = [];
                while ($r = $supervised->fetch_assoc()) $ids[] = $r['AM_ID'];
                $formError = "Cannot delete professor \"$PROF_ID\" because they are supervising student(s): " . implode(', ', $ids) . ". Please reassign them first.";
                // fall through to render professors list
            } else {
                $stmt = $conn->prepare("DELETE FROM professor WHERE PROF_ID = ?");
                $stmt->bind_param("s", $PROF_ID);
                $stmt->execute(); $stmt->close();
                $conn->close();
                header("Location: uni.php?DEPT_ID=$DEPT_ID&page=professors");
                exit();
            }
        }

    }

    $conn->close();

    switch($page){
        case 'add_student':
            $pageTitle = 'Import New Student';
            require 'header.php';
            require 'students/add.php';
            break;
        case 'view_student':
            $pageTitle = 'Student Details';
            require 'header.php';
            require 'students/view.php';
            break;
        case 'edit_student':
            $pageTitle = 'Edit Student';
            require 'header.php';
            require 'students/edit.php';
            break;
        case 'students':
            $pageTitle = 'Students';
            require 'header.php';
            require 'students/list.php';
            break;
        case 'professors':
            $pageTitle = 'Professors';
            require 'header.php';
            require 'professors/list.php';
            break;
        case 'add_professor':
            $pageTitle = 'Import New Professor';
            require 'header.php';
            require 'professors/add.php';
            break;
        case 'view_professor':
            $pageTitle = 'Professor Details';
            require 'header.php';
            require 'professors/view.php';
            break;
        case 'edit_professor':
            $pageTitle = 'Edit Professor';
            require 'header.php';
            require 'professors/edit.php';
            break;
        case 'courses':
            $pageTitle = 'Courses';
            require 'header.php';
            require 'courses/list.php';
            break;
        case 'add_course':
            $pageTitle = 'Import New Course';
            require 'header.php';
            require 'courses/add.php';
            break;
        case 'add_prerequisite':
            $pageTitle = 'Add Prerequisite';
            require 'header.php';
            require 'courses/add_prerequisite.php';
            break;
        case 'edit_course':
            $pageTitle = 'Edit Course';
            require 'header.php';
            require 'courses/edit.php';
            break;
        case 'info':
            $pageTitle = 'Info';
            require 'header.php';
            require 'department.php';
            break;
        default:
            require 'header.php';
            break;
    }
?>
</body>
</html>
