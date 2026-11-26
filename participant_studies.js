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
  if (message) {
    document.getElementById(id).classList.add('invalid');
  } else {
    document.getElementById(id).classList.remove('invalid');
  }
}

// ---------- FILTERS (search + dropdowns) ----------
const filterForm = document.getElementById('filters');
const filterSearch = document.getElementById('filterSearch');
const filterCategory = document.getElementById('filterCategory');
const filterCompensation = document.getElementById('filterCompensation');
const sortSelect = document.getElementById('sortSelect');
const grid = document.querySelector('.study-grid');
const cards = Array.from(document.querySelectorAll('.study-card'));
const countText = document.getElementById('countText');
const noResult = document.getElementById('noResult');

function getCompensation(card) {
  const match = card.textContent.match(/৳([\d,]+)/);
  return match ? Number(match[1].replace(',', '')) : 0;
}

function applyFilters() {
  const keyword = filterSearch.value.trim().toLowerCase();

  // validation
 if (keyword !== '' && !/^[a-z0-9\s&.\-]+$/i.test(keyword)) {
    setError('filterSearch', 'Special characters are not allowed.');
    return;
  } else {
    setError('filterSearch', '');
  }

  const categoryIndex = filterCategory.selectedIndex;
  const category = filterCategory.value.toLowerCase();
  const compIndex = filterCompensation.selectedIndex;
  let found = 0;

  cards.forEach(function (card) {
    const cardCategory = card.querySelector('.cat').textContent.toLowerCase();
    const comp = getCompensation(card);

    let show = true;

    if (keyword !== '' && !card.textContent.toLowerCase().includes(keyword)) {
      show = false;
    }
    if (categoryIndex !== 0 && cardCategory !== category) {
      show = false;
    }
    if (compIndex === 1 && comp >= 500) {
      show = false;
    }
    if (compIndex === 2 && (comp < 500 || comp > 1000)) {
      show = false;
    }

    if (show) {
      card.style.display = '';
      found++;
    } else {
      card.style.display = 'none';
    }
  });

  countText.textContent = found + ' studies found';
  noResult.style.display = found === 0 ? 'block' : 'none';
}

function sortCards() {
  const sorted = cards.slice();
  if (sortSelect.selectedIndex === 1) {
    sorted.sort(function (a, b) {
      return getCompensation(b) - getCompensation(a);
    });
  }
  sorted.forEach(function (card) {
    grid.appendChild(card);
  });
}

filterForm.addEventListener('submit', function (e) {
  e.preventDefault();
  applyFilters();
});
filterSearch.addEventListener('keyup', applyFilters);
filterCategory.addEventListener('change', applyFilters);
filterCompensation.addEventListener('change', applyFilters);
sortSelect.addEventListener('change', sortCards);

// ---------- FEEDBACK FORM VALIDATION ----------
const feedbackForm = document.getElementById('feedbackForm');

feedbackForm.addEventListener('submit', function (e) {
  e.preventDefault();
  let valid = true;

  const study = document.getElementById('feedbackStudy').value.trim();
  const comment = document.getElementById('feedbackComment').value.trim();

  if (study.length < 3) {
    setError('feedbackStudy', 'Please enter the study name (at least 3 characters).');
    valid = false;
  } else {
    setError('feedbackStudy', '');
  }

  if (comment.length < 10) {
    setError('feedbackComment', 'Comment must be at least 10 characters.');
    valid = false;
  } else if (comment.length > 500) {
    setError('feedbackComment', 'Comment must be 500 characters or less.');
    valid = false;
  } else {
    setError('feedbackComment', '');
  }

  if (valid) {
   showToast('Feedback submitted successfully!');
    feedbackForm.reset();
    document.getElementById('ratingValue').textContent = '5';
  }
});