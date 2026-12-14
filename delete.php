<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/student_repository.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    setFlashMessage('error', 'Use the Delete button on the records page to remove a student.');
    redirectTo('index.php');
}

$studentId = getValidRecordId($_POST['id'] ?? '');

if ($studentId === 0) {
    setFlashMessage('error', 'That student record is not valid.');
    redirectTo('index.php');
}

$databaseConnection = getDatabaseConnection();
$student = findStudentById($databaseConnection, $studentId);

if ($student === null) {
    setFlashMessage('error', 'That student record no longer exists.');
    redirectTo('index.php');
}

try {
    deleteStudent($databaseConnection, $studentId);
    setFlashMessage('success', getStudentFullName($student) . ' was deleted.');
} catch (PDOException $exception) {
    error_log('Delete failed. ' . $exception->getMessage());
    setFlashMessage('error', 'The record could not be deleted. Please try again.');
}

redirectTo('index.php');
