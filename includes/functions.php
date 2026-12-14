<?php

function escapeOutput($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirectTo($location)
{
    header('Location: ' . $location);
    exit;
}

function startSessionIfNeeded()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function setFlashMessage($messageType, $messageText)
{
    startSessionIfNeeded();
    $_SESSION['flash_message'] = [
        'type' => $messageType,
        'text' => $messageText,
    ];
}

function pullFlashMessage()
{
    startSessionIfNeeded();

    if (!isset($_SESSION['flash_message'])) {
        return null;
    }

    $flashMessage = $_SESSION['flash_message'];
    unset($_SESSION['flash_message']);

    return $flashMessage;
}

function getCourseOptions()
{
    return [
        'BS Computer Science',
        'BS Information Technology',
        'BS Information Systems',
        'BS Entertainment and Multimedia Computing',
    ];
}

function getGenderOptions()
{
    return [
        'Male',
        'Female',
        'Prefer not to say',
    ];
}

function getYearLevelOptions()
{
    return [
        1 => '1st Year',
        2 => '2nd Year',
        3 => '3rd Year',
        4 => '4th Year',
    ];
}

function getFormValuesFromStudent(array $student)
{
    $formValues = getEmptyFormValues();

    foreach ($formValues as $fieldName => $emptyValue) {
        $formValues[$fieldName] = (string) $student[$fieldName];
    }

    return $formValues;
}

function getEmptyFormValues()
{
    return [
        'student_number' => '',
        'first_name' => '',
        'last_name' => '',
        'email' => '',
        'birth_date' => '',
        'gender' => '',
        'course' => '',
        'year_level' => '',
        'contact_number' => '',
    ];
}

function collectFormValues(array $submittedData)
{
    $formValues = getEmptyFormValues();

    foreach ($formValues as $fieldName => $emptyValue) {
        $submittedValue = $submittedData[$fieldName] ?? '';

        if (!is_string($submittedValue)) {
            $submittedValue = '';
        }

        $formValues[$fieldName] = trim($submittedValue);
    }

    return $formValues;
}

function getValidRecordId($submittedValue)
{
    if (!is_string($submittedValue)) {
        return 0;
    }

    if (!ctype_digit($submittedValue)) {
        return 0;
    }

    return (int) $submittedValue;
}

function getStudentFullName(array $student)
{
    return $student['first_name'] . ' ' . $student['last_name'];
}

function getStudentInitials(array $student)
{
    $firstInitial = mb_substr($student['first_name'], 0, 1);
    $lastInitial = mb_substr($student['last_name'], 0, 1);

    return mb_strtoupper($firstInitial . $lastInitial);
}

function formatDisplayDate($dateValue, $displayFormat)
{
    $dateObject = new DateTime($dateValue);

    return $dateObject->format($displayFormat);
}

function getYearLevelLabel($yearLevel)
{
    $yearLevelOptions = getYearLevelOptions();

    if (!isset($yearLevelOptions[$yearLevel])) {
        return (string) $yearLevel;
    }

    return $yearLevelOptions[$yearLevel];
}
