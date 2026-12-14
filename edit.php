<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/student_repository.php';

$isFormSubmitted = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($isFormSubmitted) {
    $studentId = getValidRecordId($_POST['id'] ?? '');
} else {
    $studentId = getValidRecordId($_GET['id'] ?? '');
}

$databaseConnection = getDatabaseConnection();
$student = null;

if ($studentId > 0) {
    $student = findStudentById($databaseConnection, $studentId);
}

$isStudentFound = $student !== null;
$formValues = getEmptyFormValues();
$fieldErrors = [];
$formError = '';

if ($isStudentFound) {
    $formValues = getFormValuesFromStudent($student);
}

if ($isStudentFound && $isFormSubmitted) {
    $formValues = collectFormValues($_POST);
    $fieldErrors = validateStudentInput($formValues);

    if (empty($fieldErrors)) {
        $fieldErrors = findDuplicateErrors($databaseConnection, $formValues, $studentId);
    }

    if (empty($fieldErrors)) {
        try {
            updateStudent($databaseConnection, $studentId, $formValues);
            $updatedName = $formValues['first_name'] . ' ' . $formValues['last_name'];
            setFlashMessage('success', 'Changes to ' . $updatedName . ' were saved.');
            redirectTo('index.php?updated=' . $studentId);
        } catch (PDOException $exception) {
            error_log('Update failed. ' . $exception->getMessage());
            $formError = 'The changes could not be saved. Please try again.';
        }
    }

    if (!empty($fieldErrors)) {
        $formError = 'Please fix the highlighted fields and submit again.';
    }
}

$formAction = 'edit.php';
$submitLabel = 'Update Student';

$pageTitle = 'Edit Student';
$activePage = 'records';
require __DIR__ . '/includes/header.php';
?>

<?php if (!$isStudentFound) : ?>
  <div class="card empty-state">
    <span class="empty-icon"><?php renderIcon('warning'); ?></span>
    <h1 class="empty-title">Student not found</h1>
    <p class="empty-text">This record does not exist or was already deleted. Go back to the list and pick another student.</p>
    <a href="index.php" class="button button-primary">Back to Students</a>
  </div>
<?php else : ?>
  <div class="page-header">
    <div>
      <h1 class="page-title">Edit Student</h1>
      <p class="page-subtitle">
        Record ID <?= escapeOutput($student['id']) ?>.
        Added <?= escapeOutput(formatDisplayDate($student['created_at'], 'M d, Y g:i A')) ?>.
      </p>
    </div>
  </div>

  <?php if ($formError !== '') : ?>
    <div class="alert alert-error" role="alert">
      <?php renderIcon('warning'); ?>
      <span><?= escapeOutput($formError) ?></span>
    </div>
  <?php endif; ?>

  <?php require __DIR__ . '/includes/student_form.php'; ?>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
