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
?><?php
// One-time seed script to insert multiple student records.
// Run in browser: http://localhost/web_school/admin/req/seed-student.php

include "../../DB_connection.php";

try {
    // Array of students to insert (matches your full schema)
    $students = [
        [
            'username' => 'asif',
            'fname' => 'Asif',
            'lname' => 'Khan',
            'password' => 'password123',
            'grade' => 1,
            'section' => 1,
            'address' => 'House 12, Road 5, City',
            'gender' => 'Male',
            'email_address' => 'asif@example.com',
            'date_of_birth' => '2006-03-15',
            'date_of_joined' => '2020-06-01',
            'parent_fname' => 'Rahim',
            'parent_lname' => 'Khan',
            'parent_phone_number' => '01710000001'
        ],
        [
            'username' => 'aminul',
            'fname' => 'Aminul',
            'lname' => 'Ahmed',
            'password' => 'password123',
            'grade' => 2,
            'section' => 1,
            'address' => 'House 5, Road 2, City',
            'gender' => 'Male',
            'email_address' => 'aminul@example.com',
            'date_of_birth' => '2006-05-20',
            'date_of_joined' => '2020-06-01',
            'parent_fname' => 'Karim',
            'parent_lname' => 'Ahmed',
            'parent_phone_number' => '01710000002'
        ],
        [
            'username' => 'karim',
            'fname' => 'Karim',
            'lname' => 'Hossain',
            'password' => 'password123',
            'grade' => 3,
            'section' => 2,
            'address' => 'House 8, Road 7, City',
            'gender' => 'Male',
            'email_address' => 'karim@example.com',
            'date_of_birth' => '2005-11-10',
            'date_of_joined' => '2019-06-01',
            'parent_fname' => 'Jamal',
            'parent_lname' => 'Hossain',
            'parent_phone_number' => '01710000003'
        ],
        [
            'username' => 'ramim',
            'fname' => 'Ramim',
            'lname' => 'Uddin',
            'password' => 'password123',
            'grade' => 4,
            'section' => 2,
            'address' => 'House 3, Road 1, City',
            'gender' => 'Male',
            'email_address' => 'ramim@example.com',
            'date_of_birth' => '2007-01-05',
            'date_of_joined' => '2021-06-01',
            'parent_fname' => 'Faruk',
            'parent_lname' => 'Uddin',
            'parent_phone_number' => '01710000004'
        ]
    ];

    $sql = "INSERT INTO students 
            (username, password, fname, lname, grade, section, address, gender, email_address, date_of_birth, date_of_joined, parent_fname, parent_lname, parent_phone_number)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $count = 0;

    foreach ($students as $student) {
        $passwordHash = password_hash($student['password'], PASSWORD_DEFAULT);
        $stmt->execute([
            $student['username'],
            $passwordHash,
            $student['fname'],
            $student['lname'],
            $student['grade'],
            $student['section'],
            $student['address'],
            $student['gender'],
            $student['email_address'],
            $student['date_of_birth'],
            $student['date_of_joined'],
            $student['parent_fname'],
            $student['parent_lname'],
            $student['parent_phone_number']
        ]);
        $count++;
    }

    echo "<h3 style='color:green;'>✓ $count students inserted successfully!</h3>";
    echo "<p>Students added: Asif, Aminul, Karim, Ramim</p>";
    echo "<p><a href='../../RegistrarOffice/student.php'>View Students</a></p>";

} catch (PDOException $e) {
    echo "<h3 style='color:red;'>✗ Insert error:</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
}
?>