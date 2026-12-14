<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/student_repository.php';

$students = [];
$loadError = '';

try {
    $students = fetchAllStudents(getDatabaseConnection());
} catch (PDOException $exception) {
    error_log('Fetch failed. ' . $exception->getMessage());
    $loadError = 'The records could not be loaded. Make sure the students table exists.';
}

$studentCount = count($students);
$updatedStudentId = getValidRecordId($_GET['updated'] ?? '');

function getRowClass(array $student, $updatedStudentId)
{
    if ((int) $student['id'] === $updatedStudentId) {
        return 'is-updated';
    }

    return '';
}

$pageTitle = 'Students';
$activePage = 'records';
require __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Students</h1>
    <p class="page-subtitle"><?= escapeOutput($studentCount) ?> student(s) saved</p>
  </div>
  <p class="scroll-hint" data-scroll-hint hidden>
    <?php renderIcon('arrows-horizontal'); ?>
    <span>Scroll sideways to see every column</span>
  </p>
</div>

<?php if ($loadError !== '') : ?>
  <div class="alert alert-error" role="alert">
    <?php renderIcon('warning'); ?>
    <span><?= escapeOutput($loadError) ?></span>
  </div>
<?php endif; ?>

<?php if ($loadError === '' && $studentCount === 0) : ?>
  <div class="card empty-state">
    <span class="empty-icon"><?php renderIcon('students'); ?></span>
    <h2 class="empty-title">No records found.</h2>
    <p class="empty-text">Students you add will show up here.</p>
    <a href="create.php" class="button button-primary">Add the first student</a>
  </div>
<?php endif; ?>

<?php if ($studentCount > 0) : ?>
  <div class="card table-card" data-table-scroll>
    <table class="records-table">
      <thead>
        <tr>
          <th scope="col">ID</th>
          <th scope="col">Student Number</th>
          <th scope="col">Full Name</th>
          <th scope="col">Email</th>
          <th scope="col">Birth Date</th>
          <th scope="col">Gender</th>
          <th scope="col">Course</th>
          <th scope="col">Year Level</th>
          <th scope="col">Contact Number</th>
          <th scope="col">Date Added</th>
          <th scope="col" class="actions-heading">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($students as $student) : ?>
          <tr class="<?= getRowClass($student, $updatedStudentId) ?>">
            <td data-label="ID" class="id-cell"><?= escapeOutput($student['id']) ?></td>
            <td data-label="Student Number"><?= escapeOutput($student['student_number']) ?></td>
            <td data-label="Full Name" class="name-cell">
              <div class="student-summary">
                <span class="avatar"><?= escapeOutput(getStudentInitials($student)) ?></span>
                <span class="student-name"><?= escapeOutput($student['last_name'] . ', ' . $student['first_name']) ?></span>
              </div>
            </td>
            <td data-label="Email"><?= escapeOutput($student['email']) ?></td>
            <td data-label="Birth Date"><?= escapeOutput(formatDisplayDate($student['birth_date'], 'M d, Y')) ?></td>
            <td data-label="Gender" class="wrap-cell"><?= escapeOutput($student['gender']) ?></td>
            <td data-label="Course" class="course-cell"><?= escapeOutput($student['course']) ?></td>
            <td data-label="Year Level"><span class="chip"><?= escapeOutput(getYearLevelLabel($student['year_level'])) ?></span></td>
            <td data-label="Contact Number"><?= escapeOutput($student['contact_number']) ?></td>
            <td data-label="Date Added" class="wrap-cell">
              <span>
                <span class="no-wrap"><?= escapeOutput(formatDisplayDate($student['created_at'], 'M d, Y')) ?></span>
                <span class="no-wrap"><?= escapeOutput(formatDisplayDate($student['created_at'], 'g:i A')) ?></span>
              </span>
            </td>
            <td class="actions-cell">
              <a href="edit.php?id=<?= escapeOutput($student['id']) ?>" class="button button-secondary button-small">
                <?php renderIcon('pencil'); ?>
                <span>Edit</span>
              </a>
              <button type="button" class="button button-danger-outline button-small" data-delete-id="<?= escapeOutput($student['id']) ?>" data-delete-name="<?= escapeOutput(getStudentFullName($student)) ?>">
                <?php renderIcon('trash'); ?>
                <span>Delete</span>
              </button>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <dialog class="dialog" id="deleteDialog" aria-labelledby="deleteDialogTitle">
    <form action="delete.php" method="post">
      <input type="hidden" name="id" value="" data-delete-field>
      <h2 class="dialog-title" id="deleteDialogTitle">Delete <span data-delete-label>this student</span>?</h2>
      <p class="dialog-text">This student record will be removed for good. You can't undo this.</p>
      <div class="dialog-actions">
        <button type="button" class="button button-secondary" data-dialog-cancel>Cancel</button>
        <button type="submit" class="button button-danger">Delete Student</button>
      </div>
    </form>
  </dialog>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
