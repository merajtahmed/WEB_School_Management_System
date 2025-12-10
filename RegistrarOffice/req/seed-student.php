<?php
// One-time seed script to insert a student record.
// Run in browser: http://localhost/web_school/req/seed-student.php

include "../DB_connection.php";

try {
    // Change these values as needed
    $fname    = 'Asif';
    $lname    = 'Khan';
    $username = 'asif';
    $plainPw  = 'password123';
    $grade    = 1; // adjust to an existing grade_id

    $passwordHash = password_hash($plainPw, PASSWORD_DEFAULT);

    $sql = "INSERT INTO students (fname, lname, username, password, grade)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$fname, $lname, $username, $passwordHash, $grade]);

    echo "Student inserted. ID = " . $conn->lastInsertId();
} catch (PDOException $e) {
    echo "Insert error: " . htmlspecialchars($e->getMessage());
}
?>
