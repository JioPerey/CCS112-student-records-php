const monthNames = [
  'January',
  'February',
  'March',
  'April',
  'May',
  'June',
  'July',
  'August',
  'September',
  'October',
  'November',
  'December',
];

const yearsToShow = 100;
const defaultAgeInYears = 18;

function padNumber(numberValue) {
  return String(numberValue).padStart(2, '0');
}

function formatDateValue(year, monthIndex, day) {
  return year + '-' + padNumber(monthIndex + 1) + '-' + padNumber(day);
}

function formatDateLabel(year, monthIndex, day) {
  const shortMonthName = monthNames[monthIndex].slice(0, 3);

  return shortMonthName + ' ' + padNumber(day) + ', ' + year;
}

function parseDateValue(dateValue) {
  const dateParts = dateValue.split('-');

  if (dateParts.length !== 3) {
    return null;
  }

  const year = Number(dateParts[0]);
  const monthIndex = Number(dateParts[1]) - 1;
  const day = Number(dateParts[2]);

  if (!year || monthIndex < 0 || monthIndex > 11 || !day) {
    return null;
  }

  return {
    year: year,
    monthIndex: monthIndex,
    day: day,
  };
}

function addOption(selectElement, optionValue, optionLabel) {
  const option = document.createElement('option');

  option.value = optionValue;
  option.textContent = optionLabel;
  selectElement.appendChild(option);
}

function setupDatePicker(datePicker) {
  const valueField = datePicker.querySelector('[data-date-value]');
  const triggerButton = datePicker.querySelector('[data-date-trigger]');
  const dateLabel = datePicker.querySelector('[data-date-label]');
  const panel = datePicker.querySelector('[data-date-panel]');
  const monthSelect = datePicker.querySelector('[data-date-month]');
  const yearSelect = datePicker.querySelector('[data-date-year]');
  const daysGrid = datePicker.querySelector('[data-date-days]');
  const previousButton = datePicker.querySelector('[data-date-previous]');
  const nextButton = datePicker.querySelector('[data-date-next]');
  const clearButton = datePicker.querySelector('[data-date-clear]');
  const closeButton = datePicker.querySelector('[data-date-close]');

  const maxDate = parseDateValue(datePicker.dataset.maxDate);
  const maxDateValue = datePicker.dataset.maxDate;
  let selectedDate = parseDateValue(valueField.value);
  let viewYear = maxDate.year - defaultAgeInYears;
  let viewMonthIndex = 0;

  if (selectedDate !== null) {
    viewYear = selectedDate.year;
    viewMonthIndex = selectedDate.monthIndex;
  }

  monthNames.forEach(function (monthName, monthIndex) {
    addOption(monthSelect, monthIndex, monthName);
  });

  for (let year = maxDate.year; year > maxDate.year - yearsToShow; year--) {
    addOption(yearSelect, year, year);
  }

  function isSelectedDay(day) {
    if (selectedDate === null) {
      return false;
    }

    return selectedDate.year === viewYear
      && selectedDate.monthIndex === viewMonthIndex
      && selectedDate.day === day;
  }

  function createDayButton(day) {
    const dayButton = document.createElement('button');
    const dayValue = formatDateValue(viewYear, viewMonthIndex, day);

    dayButton.type = 'button';
    dayButton.className = 'date-picker-day';
    dayButton.textContent = day;
    dayButton.disabled = dayValue > maxDateValue;

    if (isSelectedDay(day)) {
      dayButton.classList.add('is-selected');
      dayButton.setAttribute('aria-pressed', 'true');
    }

    dayButton.addEventListener('click', function () {
      chooseDay(day);
    });

    return dayButton;
  }

  function renderDays() {
    const firstWeekday = new Date(viewYear, viewMonthIndex, 1).getDay();
    const daysInMonth = new Date(viewYear, viewMonthIndex + 1, 0).getDate();

    monthSelect.value = viewMonthIndex;
    yearSelect.value = viewYear;
    daysGrid.replaceChildren();

    for (let blankIndex = 0; blankIndex < firstWeekday; blankIndex++) {
      daysGrid.appendChild(document.createElement('span'));
    }

    for (let day = 1; day <= daysInMonth; day++) {
      daysGrid.appendChild(createDayButton(day));
    }

    const isLastMonth = viewYear === maxDate.year && viewMonthIndex === maxDate.monthIndex;
    const isFirstMonth = viewYear === maxDate.year - yearsToShow + 1 && viewMonthIndex === 0;

    nextButton.disabled = isLastMonth;
    previousButton.disabled = isFirstMonth;
  }

  function chooseDay(day) {
    selectedDate = {
      year: viewYear,
      monthIndex: viewMonthIndex,
      day: day,
    };

    valueField.value = formatDateValue(viewYear, viewMonthIndex, day);
    dateLabel.textContent = formatDateLabel(viewYear, viewMonthIndex, day);
    triggerButton.classList.add('has-value');
    closePanel();
  }

  function moveMonth(monthStep) {
    viewMonthIndex = viewMonthIndex + monthStep;

    if (viewMonthIndex < 0) {
      viewMonthIndex = 11;
      viewYear = viewYear - 1;
    }

    if (viewMonthIndex > 11) {
      viewMonthIndex = 0;
      viewYear = viewYear + 1;
    }

    renderDays();
  }

  function openPanel() {
    renderDays();
    panel.hidden = false;
    triggerButton.setAttribute('aria-expanded', 'true');
  }

  function closePanel() {
    panel.hidden = true;
    triggerButton.setAttribute('aria-expanded', 'false');
  }

  triggerButton.addEventListener('click', function () {
    if (panel.hidden) {
      openPanel();
      return;
    }

    closePanel();
  });

  monthSelect.addEventListener('change', function () {
    viewMonthIndex = Number(monthSelect.value);
    renderDays();
  });

  yearSelect.addEventListener('change', function () {
    viewYear = Number(yearSelect.value);
    renderDays();
  });

  previousButton.addEventListener('click', function () {
    moveMonth(-1);
  });

  nextButton.addEventListener('click', function () {
    moveMonth(1);
  });

  clearButton.addEventListener('click', function () {
    selectedDate = null;
    valueField.value = '';
    dateLabel.textContent = 'Select a date';
    triggerButton.classList.remove('has-value');
    renderDays();
  });

  closeButton.addEventListener('click', function () {
    closePanel();
    triggerButton.focus();
  });

  document.addEventListener('click', function (clickEvent) {
    if (!datePicker.contains(clickEvent.target)) {
      closePanel();
    }
  });

  datePicker.addEventListener('keydown', function (keyEvent) {
    if (keyEvent.key === 'Escape') {
      closePanel();
      triggerButton.focus();
    }
  });

  if (selectedDate !== null) {
    triggerButton.classList.add('has-value');
  }
}

document.querySelectorAll('[data-date-picker]').forEach(setupDatePicker);
