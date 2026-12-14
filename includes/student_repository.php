<?php

function fetchAllStudents(PDO $databaseConnection)
{
    $selectStatement = $databaseConnection->query(
        'SELECT id, student_number, first_name, last_name, email, birth_date,
                gender, course, year_level, contact_number, created_at
         FROM students
         ORDER BY created_at DESC, id DESC'
    );

    return $selectStatement->fetchAll();
}

function findStudentById(PDO $databaseConnection, $studentId)
{
    $selectStatement = $databaseConnection->prepare(
        'SELECT id, student_number, first_name, last_name, email, birth_date,
                gender, course, year_level, contact_number, created_at
         FROM students
         WHERE id = :id'
    );
    $selectStatement->execute(['id' => $studentId]);

    $student = $selectStatement->fetch();

    if ($student === false) {
        return null;
    }

    return $student;
}

function isStudentNumberTaken(PDO $databaseConnection, $studentNumber, $ignoredStudentId = 0)
{
    $checkStatement = $databaseConnection->prepare(
        'SELECT COUNT(*) FROM students
         WHERE student_number = :student_number AND id <> :ignored_id'
    );
    $checkStatement->execute([
        'student_number' => $studentNumber,
        'ignored_id' => $ignoredStudentId,
    ]);

    return (int) $checkStatement->fetchColumn() > 0;
}

function isEmailTaken(PDO $databaseConnection, $emailAddress, $ignoredStudentId = 0)
{
    $checkStatement = $databaseConnection->prepare(
        'SELECT COUNT(*) FROM students
         WHERE email = :email AND id <> :ignored_id'
    );
    $checkStatement->execute([
        'email' => $emailAddress,
        'ignored_id' => $ignoredStudentId,
    ]);

    return (int) $checkStatement->fetchColumn() > 0;
}

function findDuplicateErrors(PDO $databaseConnection, array $formValues, $ignoredStudentId = 0)
{
    $duplicateErrors = [];

    if (isStudentNumberTaken($databaseConnection, $formValues['student_number'], $ignoredStudentId)) {
        $duplicateErrors['student_number'] = 'This student number is already registered.';
    }

    if (isEmailTaken($databaseConnection, $formValues['email'], $ignoredStudentId)) {
        $duplicateErrors['email'] = 'This email address is already registered.';
    }

    return $duplicateErrors;
}

function insertStudent(PDO $databaseConnection, array $formValues)
{
    $insertStatement = $databaseConnection->prepare(
        'INSERT INTO students
            (student_number, first_name, last_name, email, birth_date,
             gender, course, year_level, contact_number)
         VALUES
            (:student_number, :first_name, :last_name, :email, :birth_date,
             :gender, :course, :year_level, :contact_number)'
    );

    $insertStatement->execute([
        'student_number' => $formValues['student_number'],
        'first_name' => $formValues['first_name'],
        'last_name' => $formValues['last_name'],
        'email' => $formValues['email'],
        'birth_date' => $formValues['birth_date'],
        'gender' => $formValues['gender'],
        'course' => $formValues['course'],
        'year_level' => (int) $formValues['year_level'],
        'contact_number' => $formValues['contact_number'],
    ]);
}

function updateStudent(PDO $databaseConnection, $studentId, array $formValues)
{
    $updateStatement = $databaseConnection->prepare(
        'UPDATE students
         SET student_number = :student_number,
             first_name = :first_name,
             last_name = :last_name,
             email = :email,
             birth_date = :birth_date,
             gender = :gender,
             course = :course,
             year_level = :year_level,
             contact_number = :contact_number
         WHERE id = :id'
    );

    $updateStatement->execute([
        'student_number' => $formValues['student_number'],
        'first_name' => $formValues['first_name'],
        'last_name' => $formValues['last_name'],
        'email' => $formValues['email'],
        'birth_date' => $formValues['birth_date'],
        'gender' => $formValues['gender'],
        'course' => $formValues['course'],
        'year_level' => (int) $formValues['year_level'],
        'contact_number' => $formValues['contact_number'],
        'id' => $studentId,
    ]);
}

function deleteStudent(PDO $databaseConnection, $studentId)
{
    $deleteStatement = $databaseConnection->prepare(
        'DELETE FROM students WHERE id = :id'
    );
    $deleteStatement->execute(['id' => $studentId]);
}
