// ---------- CREATE STUDY: VALIDATION + CREATE/DELETE ----------
const form = document.getElementById('studyForm');
const studyList = document.getElementById('studyList');
const emptyMsg = document.getElementById('emptyMsg');

function setError(id, message) {
  document.getElementById(id + 'Error').textContent = message;
  const input = document.getElementById(id);
  if (message) {
    input.classList.add('invalid');
  } else {
    input.classList.remove('invalid');
  }
}

form.addEventListener('submit', function (e) {
  e.preventDefault();
  let valid = true;

  const title = document.getElementById('title').value.trim();
  const category = document.getElementById('category').value;
  const summary = document.getElementById('summary').value.trim();
  const eligibility = document.getElementById('eligibility').value.trim();
  const time = document.getElementById('time').value.trim();
  const participants = document.getElementById('participants').value.trim();
  const location = document.getElementById('location').value.trim();
  const startDate = document.getElementById('startDate').value;
  const endDate = document.getElementById('endDate').value;
  const contactEmail = document.getElementById('contactEmail').value.trim();
  const ethics = document.getElementById('ethics').checked;

  if (title.length < 5) {
    setError('title', 'Title must be at least 5 characters.');
    valid = false;
  } else {
    setError('title', '');
  }

  if (category === '') {
    setError('category', 'Please select a category.');
    valid = false;
  } else {
    setError('category', '');
  }

  if (summary.length < 20) {
    setError('summary', 'Summary must be at least 20 characters.');
    valid = false;
  } else {
    setError('summary', '');
  }

  if (eligibility.length < 10) {
    setError('eligibility', 'Eligibility must be at least 10 characters.');
    valid = false;
  } else {
    setError('eligibility', '');
  }

  if (time === '') {
    setError('time', 'Time commitment is required.');
    valid = false;
  } else {
    setError('time', '');
  }

  if (participants === '' || Number(participants) < 1) {
    setError('participants', 'Enter a number of 1 or more.');
    valid = false;
  } else {
    setError('participants', '');
  }

  if (location === '') {
    setError('location', 'Location is required.');
    valid = false;
  } else {
    setError('location', '');
  }

  if (startDate === '') {
    setError('startDate', 'Start date is required.');
    valid = false;
  } else {
    setError('startDate', '');
  }

  if (endDate === '') {
    setError('endDate', 'End date is required.');
    valid = false;
  } else if (startDate !== '' && endDate < startDate) {
    setError('endDate', 'End date must be after start date.');
    valid = false;
  } else {
    setError('endDate', '');
  }

  if (contactEmail === '') {
    setError('contactEmail', 'Contact email is required.');
    valid = false;
  } else if (!contactEmail.includes('@') || !contactEmail.includes('.')) {
    setError('contactEmail', 'Please enter a valid email.');
    valid = false;
  } else {
    setError('contactEmail', '');
  }

  if (!ethics) {
    document.getElementById('ethicsError').textContent = 'Please confirm before submitting.';
    valid = false;
  } else {
    document.getElementById('ethicsError').textContent = '';
  }

  if (valid) {
    addStudy(title, category, time, location);
    form.reset();
  }
});

// ---------- CREATE ----------
function addStudy(title, category, time, location) {
  const card = document.createElement('div');
  card.className = 'study-item';

  const heading = document.createElement('h3');
  heading.textContent = title;

  const info = document.createElement('p');
  info.textContent = category + ' · ' + time + ' · ' + location;

  const status = document.createElement('span');
  status.className = 'badge';
  status.textContent = 'Pending approval';

  const deleteBtn = document.createElement('button');
  deleteBtn.type = 'button';
  deleteBtn.className = 'delete-btn';
  deleteBtn.textContent = 'Delete';

  card.appendChild(heading);
  card.appendChild(info);
  card.appendChild(status);
  card.appendChild(deleteBtn);
  studyList.appendChild(card);

  emptyMsg.style.display = 'none';
}

// ---------- DELETE ----------
studyList.addEventListener('click', function (e) {
  if (e.target.classList.contains('delete-btn')) {
    e.target.parentElement.remove();

    if (studyList.children.length === 0) {
      emptyMsg.style.display = 'block';
    }
  }
});