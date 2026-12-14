🥠:
<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = (int) $_POST["student_id"];
    $class_id = (int) $_POST["class_id"];

    $stmt = mysqli_prepare(
        $connection,
        "INSERT INTO student_classes (student_id, class_id)
         VALUES (?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $student_id,
        $class_id
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "Student assigned to class successfully!";
    } else {
        if (mysqli_errno($connection) == 1062) {
            echo "This student is already assigned to a class.";
        } else {
            echo "Assignment failed: " .
                htmlspecialchars(mysqli_error($connection));
        }
    }

    mysqli_stmt_close($stmt);
}

echo '<br><a href="assign_student.php">Assign Another Student</a>';
echo '<br><a href="dashboard.php">Back to Dashboard</a>';
?>