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

// ---------- SETTINGS FORM ----------
const settingsForm = document.getElementById('settingsForm');

settingsForm.addEventListener('submit', function (e) {
  e.preventDefault();
  let valid = true;

  const name = document.getElementById('name').value.trim();
  const email = document.getElementById('email').value.trim();
  const currentPassword = document.getElementById('currentPassword').value;
  const newPassword = document.getElementById('newPassword').value;
  const confirmPassword = document.getElementById('confirmPassword').value;

  const changingPassword = currentPassword !== '' || newPassword !== '' || confirmPassword !== '';

  // nothing filled
  if (name === '' && email === '' && !changingPassword) {
    document.getElementById('formError').textContent = 'Please update at least one field.';
    return;
  } else {
    document.getElementById('formError').textContent = '';
  }

  // name (optional)
  if (name !== '' && name.length < 3) {
    setError('name', 'Name must be at least 3 characters.');
    valid = false;
  } else if (name !== '' && !/^[A-Za-z\s.]+$/.test(name)) {
    setError('name', 'Name can only contain letters and spaces.');
    valid = false;
  } else {
    setError('name', '');
  }

  // email (optional)
  if (email !== '' && (!email.includes('@') || !email.includes('.'))) {
    setError('email', 'Please enter a valid email.');
    valid = false;
  } else {
    setError('email', '');
  }

  // password (all three needed if any is filled)
  if (changingPassword) {
    if (currentPassword === '') {
      setError('currentPassword', 'Current password is required.');
      valid = false;
    } else {
      setError('currentPassword', '');
    }

    if (newPassword.length < 8) {
      setError('newPassword', 'New password must be at least 8 characters.');
      valid = false;
    } else if (newPassword === currentPassword) {
      setError('newPassword', 'New password must be different from current password.');
      valid = false;
    } else {
      setError('newPassword', '');
    }

    if (confirmPassword === '') {
      setError('confirmPassword', 'Please confirm your new password.');
      valid = false;
    } else if (confirmPassword !== newPassword) {
      setError('confirmPassword', 'Passwords do not match.');
      valid = false;
    } else {
      setError('confirmPassword', '');
    }
  } else {
    setError('currentPassword', '');
    setError('newPassword', '');
    setError('confirmPassword', '');
  }

  if (!valid) {
    return;
  }

  // ---------- UPDATE (DOM manipulation) ----------
  if (name !== '') {
    document.getElementById('currentName').textContent = name;
    document.getElementById('sidebarName').textContent = name;

    const words = name.split(/\s+/);
    let initials = words[0][0];
    if (words.length > 1) {
      initials += words[words.length - 1][0];
    }
    document.getElementById('sidebarAvatar').textContent = initials.toUpperCase();
  }

  if (email !== '') {
    document.getElementById('currentEmail').textContent = email;
  }

  settingsForm.reset();
  showToast('Account updated successfully!');
});