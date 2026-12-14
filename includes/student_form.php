<?php

require_once __DIR__ . '/form_helpers.php';

$studentId = $studentId ?? 0;
$courseOptions = array_combine(getCourseOptions(), getCourseOptions());
$genderOptions = array_combine(getGenderOptions(), getGenderOptions());
$yearLevelOptions = getYearLevelOptions();
$todayDate = date('Y-m-d');
?>
<form class="card form-card" action="<?= escapeOutput($formAction) ?>" method="post" novalidate>
  <?php if ($studentId > 0) : ?>
    <input type="hidden" name="id" value="<?= escapeOutput($studentId) ?>">
  <?php endif; ?>

  <p class="form-note">Fields marked with <span class="required-mark">*</span> are required.</p>

  <div class="form-grid">
    <div class="field field-third">
      <label for="student_number">Student Number <span class="required-mark">*</span></label>
      <input type="text" class="input<?= getFieldClass($fieldErrors, 'student_number') ?>" id="student_number" name="student_number" value="<?= escapeOutput($formValues['student_number']) ?>" placeholder="2026-00001" maxlength="10">
      <?php renderFieldError($fieldErrors, 'student_number'); ?>
    </div>

    <div class="field field-third">
      <label for="first_name">First Name <span class="required-mark">*</span></label>
      <input type="text" class="input<?= getFieldClass($fieldErrors, 'first_name') ?>" id="first_name" name="first_name" value="<?= escapeOutput($formValues['first_name']) ?>" maxlength="50">
      <?php renderFieldError($fieldErrors, 'first_name'); ?>
    </div>

    <div class="field field-third">
      <label for="last_name">Last Name <span class="required-mark">*</span></label>
      <input type="text" class="input<?= getFieldClass($fieldErrors, 'last_name') ?>" id="last_name" name="last_name" value="<?= escapeOutput($formValues['last_name']) ?>" maxlength="50">
      <?php renderFieldError($fieldErrors, 'last_name'); ?>
    </div>

    <div class="field field-half">
      <label for="email">Email Address <span class="required-mark">*</span></label>
      <input type="email" class="input<?= getFieldClass($fieldErrors, 'email') ?>" id="email" name="email" value="<?= escapeOutput($formValues['email']) ?>" placeholder="name@example.com" maxlength="100">
      <?php renderFieldError($fieldErrors, 'email'); ?>
    </div>

    <div class="field field-half">
      <label for="contact_number">Contact Number <span class="required-mark">*</span></label>
      <input type="tel" class="input<?= getFieldClass($fieldErrors, 'contact_number') ?>" id="contact_number" name="contact_number" value="<?= escapeOutput($formValues['contact_number']) ?>" placeholder="09123456789" maxlength="13">
      <?php renderFieldError($fieldErrors, 'contact_number'); ?>
    </div>

    <div class="field field-half">
      <label for="birth_date">Birth Date <span class="required-mark">*</span></label>
      <div class="date-picker" data-date-picker data-max-date="<?= escapeOutput($todayDate) ?>">
        <input type="hidden" name="birth_date" value="<?= escapeOutput($formValues['birth_date']) ?>" data-date-value>
        <button type="button" class="input date-picker-trigger<?= getFieldClass($fieldErrors, 'birth_date') ?>" id="birth_date" aria-haspopup="dialog" aria-expanded="false" data-date-trigger>
          <span class="date-picker-label" data-date-label><?= escapeOutput(getDateButtonLabel($formValues['birth_date'])) ?></span>
          <?php renderIcon('calendar'); ?>
        </button>

        <div class="date-picker-panel" role="dialog" aria-label="Choose birth date" hidden data-date-panel>
          <div class="date-picker-header">
            <button type="button" class="icon-button" aria-label="Previous month" data-date-previous>
              <?php renderIcon('chevron-left'); ?>
            </button>
            <select class="date-picker-select" aria-label="Month" data-date-month></select>
            <select class="date-picker-select" aria-label="Year" data-date-year></select>
            <button type="button" class="icon-button" aria-label="Next month" data-date-next>
              <?php renderIcon('chevron-right'); ?>
            </button>
          </div>

          <div class="date-picker-weekdays" aria-hidden="true">
            <span>Su</span>
            <span>Mo</span>
            <span>Tu</span>
            <span>We</span>
            <span>Th</span>
            <span>Fr</span>
            <span>Sa</span>
          </div>

          <div class="date-picker-days" data-date-days></div>

          <div class="date-picker-footer">
            <button type="button" class="button button-secondary button-small" data-date-clear>Clear</button>
            <button type="button" class="button button-secondary button-small" data-date-close>Done</button>
          </div>
        </div>
      </div>
      <?php renderFieldError($fieldErrors, 'birth_date'); ?>
    </div>

    <div class="field field-half">
      <label for="gender">Gender <span class="required-mark">*</span></label>
      <select class="input<?= getFieldClass($fieldErrors, 'gender') ?>" id="gender" name="gender">
        <option value="">Select gender</option>
        <?php renderSelectOptions($genderOptions, $formValues['gender']); ?>
      </select>
      <?php renderFieldError($fieldErrors, 'gender'); ?>
    </div>

    <div class="field field-two-thirds">
      <label for="course">Course <span class="required-mark">*</span></label>
      <select class="input<?= getFieldClass($fieldErrors, 'course') ?>" id="course" name="course">
        <option value="">Select course</option>
        <?php renderSelectOptions($courseOptions, $formValues['course']); ?>
      </select>
      <?php renderFieldError($fieldErrors, 'course'); ?>
    </div>

    <div class="field field-third">
      <label for="year_level">Year Level <span class="required-mark">*</span></label>
      <select class="input<?= getFieldClass($fieldErrors, 'year_level') ?>" id="year_level" name="year_level">
        <option value="">Select year level</option>
        <?php renderSelectOptions($yearLevelOptions, $formValues['year_level']); ?>
      </select>
      <?php renderFieldError($fieldErrors, 'year_level'); ?>
    </div>
  </div>

  <div class="form-actions">
    <a href="index.php" class="button button-secondary">Cancel</a>
    <button type="submit" class="button button-primary"><?= escapeOutput($submitLabel) ?></button>
  </div>
</form>
