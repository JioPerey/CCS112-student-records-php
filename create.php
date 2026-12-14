<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/student_repository.php';

$formValues = getEmptyFormValues();
$fieldErrors = [];
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formValues = collectFormValues($_POST);
    $fieldErrors = validateStudentInput($formValues);
    $databaseConnection = getDatabaseConnection();

    if (empty($fieldErrors)) {
        $fieldErrors = findDuplicateErrors($databaseConnection, $formValues);
    }

    if (empty($fieldErrors)) {
        try {
            insertStudent($databaseConnection, $formValues);
            setFlashMessage('success', 'Student record was saved successfully.');
            redirectTo('index.php');
        } catch (PDOException $exception) {
            error_log('Insert failed. ' . $exception->getMessage());
            $formError = 'The record could not be saved. Please try again.';
        }
    }

    if (!empty($fieldErrors)) {
        $formError = 'Please fix the highlighted fields and submit again.';
    }
}

$formAction = 'create.php';
$submitLabel = 'Save Student';

$pageTitle = 'New Student';
$activePage = 'create';
require __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">New Student</h1>
    <p class="page-subtitle">Fill in the details below to register a student.</p>
  </div>
</div>

<?php if ($formError !== '') : ?>
  <div class="alert alert-error" role="alert">
    <?php renderIcon('warning'); ?>
    <span><?= escapeOutput($formError) ?></span>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/student_form.php'; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
