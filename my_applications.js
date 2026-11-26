// ---------- TOAST ----------
function showToast(message) {
  const toast = document.getElementById('toast');
  toast.textContent = message;
  toast.classList.add('show');

  setTimeout(function () {
    toast.classList.remove('show');
  }, 3000);
}


// ---------- HELPER ----------
function setError(id, message) {
  document.getElementById(id + 'Error').textContent = message;
  const input = document.getElementById(id);
  if (message) {
    input.classList.add('invalid');
  } else {
    input.classList.remove('invalid');
  }
}

// ---------- SEARCH + STATUS FILTER ----------
const appFilters = document.getElementById('appFilters');
const appSearch = document.getElementById('appSearch');
const appStatus = document.getElementById('appStatus');
const rows = document.querySelectorAll('.studies tbody tr');
const noResult = document.getElementById('noResult');
const appCount = document.getElementById('appCount');

function applyFilters() {
  const keyword = appSearch.value.trim().toLowerCase();

  // validation
  if (keyword !== '' && !/^[a-z0-9\s&.\-]+$/i.test(keyword)) {
    setError('appSearch', 'Special characters are not allowed.');
    return;
  } else {
    setError('appSearch', '');
  }

  const statusIndex = appStatus.selectedIndex;
  const status = appStatus.value.toLowerCase();
  let found = 0;

  rows.forEach(function (row) {
    const rowStatus = row.querySelector('.badge').textContent.toLowerCase();
    let show = true;

    if (keyword !== '' && !row.textContent.toLowerCase().includes(keyword)) {
      show = false;
    }
    if (statusIndex !== 0 && rowStatus !== status) {
      show = false;
    }

    if (show) {
      row.style.display = '';
      found++;
    } else {
      row.style.display = 'none';
    }
  });

  appCount.textContent = 'Showing ' + found + ' applications';

  if (found === 0) {
    noResult.style.display = 'block';
  } else {
    noResult.style.display = 'none';
  }
}

appFilters.addEventListener('submit', function (e) {
  e.preventDefault();
  applyFilters();
});
appSearch.addEventListener('keyup', applyFilters);
appStatus.addEventListener('change', applyFilters);

// ---------- WITHDRAW FORM VALIDATION ----------
const withdrawForm = document.getElementById('withdrawForm');

withdrawForm.addEventListener('submit', function (e) {
  e.preventDefault();
  let valid = true;

  const study = document.getElementById('studySearch').value.trim();
  const reason = document.getElementById('withdrawReason').value;
  const comments = document.getElementById('withdrawComments').value.trim();
  const confirmed = document.getElementById('withdrawConfirm').checked;

  // study must match one of the datalist options
  const options = document.querySelectorAll('#studyOptions option');
  let studyFound = false;
  options.forEach(function (option) {
    if (option.value.toLowerCase() === study.toLowerCase()) {
      studyFound = true;
    }
  });

  if (study === '') {
    setError('studySearch', 'Please select a study.');
    valid = false;
  } else if (!studyFound) {
    setError('studySearch', 'Please choose a study from the list.');
    valid = false;
  } else {
    setError('studySearch', '');
  }

  if (reason === '') {
    setError('withdrawReason', 'Please select a reason.');
    valid = false;
  } else {
    setError('withdrawReason', '');
  }

  if (reason === 'Other' && comments.length < 5) {
    setError('withdrawComments', 'Please explain your reason (at least 5 characters).');
    valid = false;
  } else if (comments.length > 300) {
    setError('withdrawComments', 'Comments must be 300 characters or less.');
    valid = false;
  } else {
    setError('withdrawComments', '');
  }

  if (!confirmed) {
    document.getElementById('withdrawConfirmError').textContent = 'Please confirm before withdrawing.';
    valid = false;
  } else {
    document.getElementById('withdrawConfirmError').textContent = '';
  }

  if (valid) {
    showToast('Withdrawal request submitted successfully!');
    withdrawForm.reset();
  }
});