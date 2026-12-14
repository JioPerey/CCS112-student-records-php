function setupSidebar() {
  const sidebarOpenButton = document.querySelector('[data-sidebar-open]');
  const sidebarCloseElements = document.querySelectorAll('[data-sidebar-close]');

  if (sidebarOpenButton === null) {
    return;
  }

  sidebarOpenButton.addEventListener('click', function () {
    document.body.classList.add('is-sidebar-open');
  });

  sidebarCloseElements.forEach(function (closeElement) {
    closeElement.addEventListener('click', function () {
      document.body.classList.remove('is-sidebar-open');
    });
  });
}

function setupToast() {
  const toast = document.querySelector('[data-toast]');

  if (toast === null) {
    return;
  }

  const closeButton = toast.querySelector('[data-toast-close]');

  function hideToast() {
    toast.classList.add('is-leaving');

    setTimeout(function () {
      toast.remove();
    }, 150);
  }

  closeButton.addEventListener('click', hideToast);
  setTimeout(hideToast, 6000);
}

function setupDeleteDialog() {
  const deleteDialog = document.getElementById('deleteDialog');

  if (deleteDialog === null) {
    return;
  }

  const idField = deleteDialog.querySelector('[data-delete-field]');
  const nameLabel = deleteDialog.querySelector('[data-delete-label]');
  const cancelButton = deleteDialog.querySelector('[data-dialog-cancel]');
  const deleteButtons = document.querySelectorAll('[data-delete-id]');

  deleteButtons.forEach(function (deleteButton) {
    deleteButton.addEventListener('click', function () {
      idField.value = deleteButton.dataset.deleteId;
      nameLabel.textContent = deleteButton.dataset.deleteName;
      deleteDialog.showModal();
    });
  });

  cancelButton.addEventListener('click', function () {
    deleteDialog.close();
  });
}

function setupTableScroll() {
  const tableCard = document.querySelector('[data-table-scroll]');
  const scrollHint = document.querySelector('[data-scroll-hint]');

  if (tableCard === null) {
    return;
  }

  function updateScrollState() {
    const hiddenWidth = tableCard.scrollWidth - tableCard.clientWidth;
    const isScrollable = hiddenWidth > 1;
    const hasMoreOnRight = tableCard.scrollLeft < hiddenWidth - 1;

    tableCard.classList.toggle('has-more-right', isScrollable && hasMoreOnRight);
    scrollHint.hidden = !isScrollable;
  }

  tableCard.addEventListener('scroll', updateScrollState);
  window.addEventListener('resize', updateScrollState);
  updateScrollState();
}

setupSidebar();
setupToast();
setupDeleteDialog();
setupTableScroll();
