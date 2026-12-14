<?php

require_once __DIR__ . '/functions.php';

function getDateButtonLabel($dateValue)
{
    $parsedDate = DateTime::createFromFormat('!Y-m-d', $dateValue);

    if ($parsedDate === false) {
        return 'Select a date';
    }

    return $parsedDate->format('M d, Y');
}

function getFieldClass(array $fieldErrors, $fieldName)
{
    if (isset($fieldErrors[$fieldName])) {
        return ' is-invalid';
    }

    return '';
}

function renderFieldError(array $fieldErrors, $fieldName)
{
    if (!isset($fieldErrors[$fieldName])) {
        return;
    }

    echo '<p class="field-error">' . escapeOutput($fieldErrors[$fieldName]) . '</p>';
}

function renderSelectOptions(array $options, $selectedValue)
{
    foreach ($options as $optionValue => $optionLabel) {
        $isSelected = (string) $optionValue === (string) $selectedValue;
        $selectedAttribute = '';

        if ($isSelected) {
            $selectedAttribute = ' selected';
        }

        echo '<option value="' . escapeOutput($optionValue) . '"' . $selectedAttribute . '>'
            . escapeOutput($optionLabel)
            . '</option>';
    }
}
