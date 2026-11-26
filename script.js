// ---------- TOAST ----------
function showToast(message) {
  const toast = document.getElementById('toast');
  toast.textContent = message;
  toast.classList.add('show');

  setTimeout(function () {
    toast.classList.remove('show');
  }, 3000);
}



// ---------- CONTACT FORM VALIDATION ----------
const form = document.getElementById('contactForm');

function setError(id, message) {
  document.getElementById(id + 'Error').textContent = message;
  if (message) {
    document.getElementById(id).classList.add('invalid');
  } else {
    document.getElementById(id).classList.remove('invalid');
  }
}

form.addEventListener('submit', function (e) {
  e.preventDefault();
  let valid = true;

  const name = document.getElementById('name').value.trim();
  const email = document.getElementById('email').value.trim();
  const department = document.getElementById('department').value;
  const subject = document.getElementById('subject').value.trim();
  const message = document.getElementById('message').value.trim();

  if (name.length < 3) {
    setError('name', 'Name must be at least 3 characters.');
    valid = false;
  } else if (!/^[A-Za-z\s.]+$/.test(name)) {
    setError('name', 'Name can only contain letters and spaces.');
    valid = false;
  } else {
    setError('name', '');
  }

  if (email === '') {
    setError('email', 'Email is required.');
    valid = false;
  } else if (!email.includes('@') || !email.includes('.')) {
    setError('email', 'Please enter a valid email.');
    valid = false;
  } else {
    setError('email', '');
  }

  if (department === '') {
    setError('department', 'Please select a department.');
    valid = false;
  } else {
    setError('department', '');
  }

  if (subject.length < 5) {
    setError('subject', 'Subject must be at least 5 characters.');
    valid = false;
  } else {
    setError('subject', '');
  }

  if (message.length < 10) {
    setError('message', 'Message must be at least 10 characters.');
    valid = false;
  } else {
    setError('message', '');
  }

  if (valid) {
       showToast('Message sent successfully!');
    form.reset();
  }
});

// ---------- SEARCH ----------
const searchInput = document.getElementById('searchInput');
const searchBtn = document.getElementById('searchBtn');
const cards = document.querySelectorAll('.study-card');
const noResult = document.getElementById('noResult');

function searchStudies() {
  const keyword = searchInput.value.trim().toLowerCase();
  let found = 0;

  cards.forEach(function (card) {
    if (card.textContent.toLowerCase().includes(keyword)) {
      card.style.display = '';
      found++;
    } else {
      card.style.display = 'none';
    }
  });

  if (found === 0) {
    noResult.style.display = 'block';
  } else {
    noResult.style.display = 'none';
  }
}

searchBtn.addEventListener('click', searchStudies);
searchInput.addEventListener('keyup', searchStudies);