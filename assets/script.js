// gourando sarker
function applicant_validation(){
   const applicantId= document.getElementById("applicant_id").value;
   const studyId= document.getElementById("study_id").value;
   const applicantName= document.getElementById("applicant_name").value;
   const applicationStatus= document.getElementById("application_status").value;

    if (applicantId === "" || studyId === "" || applicantName === "" || applicationStatus === "") {
        alert("Please fill in all required fields.");
        return false;
    }

    if (!/^[0-9]+$/.test(applicantId)) {
        alert("Applicant ID must contain numbers only.");
        return false;
    }

    if (!/^[0-9]+$/.test(studyId)) {
        alert("Study ID must contain numbers only.");
        return false;
    }

    if (!/^[a-zA-Z  ]$/.test(applicantName)) {
        alert("Applicant name must contain letters only.");
        return false;
    }

    return true;
}

function document_review_validation() {
    const reviewDocumentId = document.getElementById("review_document_id").value;
    const reviewStatus = document.getElementById("review_status").value;
    const reviewFeedback = document.getElementById("review_feedback").value;
    const studyId = document.getElementById("review_study_id").value;
    const reviewName = document.getElementById("reviewer_name").value;

    if (reviewDocumentId === "" || reviewStatus === "" || studyId === "" || reviewName === "") {
        alert("Please fill in all required fields.");
        return false;
    }
    if (!/^[0-9]+$/.test(reviewDocumentId)) {
        alert("Document ID must contain numbers only.");
        return false;
    }
    if (!/^[0-9]+$/.test(studyId)) {
        alert("Study ID must contain numbers only.");
        return false;
    }
    if (!/^[a-zA-Z  ]$/.test(reviewName)) {
        alert("Reviewer name must contain letters only.");
        return false;
    }
    return true;

}

function document_upload_validation() {
    const uploadStudyId = document.getElementById("upload_study_id").value;
    const uploadDocumentType = document.getElementById("document_type").value;
    const uploadFile = document.getElementById("document_file").value;
    const doctitle=document.getElementById("document_title").value;
    const docDescription=document.getElementById("document_description").value;

    if(uploadStudyId==="" || uploadDocumentType==="" || uploadFile==="" || doctitle===""){
        alert("Please fill in all required fields.");
        return false;
    }
    if (!/^[0-9]+$/.test(uploadStudyId)) {
        alert("Study ID must contain numbers only.");
        return false;
    }
    if (!/^[a-zA-Z0-9_    ]$/.test(doctitle)) {
        alert("Document title must contain letters only.");
        return false;
    }
    return true;



}

function study_approval_validation(){
    const studyId=document.getElementById("approval_study_id").value;
    const studyTitle=document.getElementById("approval_study_title").value;
    const Rname=document.getElementById("researcher_name").value;
    const approvalDicision=document.getElementById("approval_decision").value;
    const acomment=document.getElementById("admin_comments").value;

    if(studyId==="" || studyTitle==="" || Rname==="" || approvalDicision==="" ){
        alert("Please fill in all required fields.");
        return false;
    }

     if (!/^[0-9]+$/.test(studyId)) {
        alert("Study ID must contain numbers only.");
        return false;
    }
    if (!/^[a-zA-Z0-9_    ]$/.test(doctitle)) {
        alert("Document title must contain letters only.");
        return false;
    }
    if (!/^[a-zA-Z  ]$/.test(Rname)) {
        alert("Researcher name must contain letters only.");
        return false;
    }

    return true;

}



function registerValidation() {

    const fname = document.getElementById("fname").value.trim();
    const lname = document.getElementById("lname").value.trim();
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirm_password").value;
    const terms = document.getElementById("terms").checked;

    const researcher = document.getElementById("researcher").checked;
    const participant = document.getElementById("participant").checked;
    const coresearcher = document.getElementById("coresearcher").checked;

    const pass=document.getElementById("forpass");
    const cPass=document.getElementById("forcpass");

    const checkBoxLabel = document.createElement("span");

   

    if (researcher == false && participant == false && coresearcher == false) {
        alert("Please select your role.");
        return false;
    }

    if (fname == "" || lname == "" || email == "" || password == "" || confirmPassword == "") {
        alert("Please fill in all required fields.");
        return false;
    }

    if (!/^[a-zA-Z ]+$/.test(fname)) {
        alert("First Name must contain letters only.");
        return false;
    }

    if (!/^[a-zA-Z ]+$/.test(lname)) {
        alert("Last Name must contain letters only.");
        return false;
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        alert("Please enter a valid email address.");
        return false;
    }

    
    if (password.length < 8) {
        pass.innerHTML = "Password Must Be 8 Characters";
        pass.style.color = "red";
        return false;
    }
    else{
        pass.innerHTML="Valid Password"
        pass.style.color = "green";
       
    }
   

    if (password != confirmPassword) {
        cPass.innerHTML="Password and Confirm Password Not match"
        cPass.style.color = "red";
        return false;
    }
    else{
        cPass.innerHTML="Valid Password"
        cPass.style.color = "green";
    }

    if (terms == false) {

        checkBoxLabel.innerHTML = "Please accept the Terms and Conditions to continue.";
        checkBoxLabel.style.color = "red";
        checkBoxLabel.style.display = "block";
        document.getElementById("checkbox").prepend(checkBoxLabel);

        return false;
    }
    if(terms==true){
        checkBoxLabel.remove()
    }
    

    alert("Registration completed successfully!");

    return true;
}


//==============  MD SAbbir HOssain  =================




// ================== SHARED ==================

// ---------- TOAST ----------
function showToast(message) {
  const toast = document.getElementById('toast');
  if (!toast) {
    return;
  }
  toast.textContent = message;
  toast.classList.add('show');

  setTimeout(function () {
    toast.classList.remove('show');
  }, 3000);
}

// ---------- SET ERROR ----------
function setError(id, message) {
  document.getElementById(id + 'Error').textContent = message;
  const input = document.getElementById(id);
  if (message) {
    input.classList.add('invalid');
  } else {
    input.classList.remove('invalid');
  }
}

// ---------- SHARED ELEMENTS ----------
const cards = Array.from(document.querySelectorAll('.study-card'));
const noResult = document.getElementById('noResult');


// ================== INDEX PAGE ==================

// ---------- CONTACT FORM VALIDATION ----------
const contactForm = document.getElementById('contactForm');

if (contactForm) {
  contactForm.addEventListener('submit', function (e) {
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

    if (!valid) {
      e.preventDefault();
    }
  });
}
if (new URLSearchParams(window.location.search).get('sent') === '1') {
  showToast('Message sent successfully!');
}

// ---------- INDEX SEARCH ----------
const searchInput = document.getElementById('searchInput');
const searchBtn = document.getElementById('searchBtn');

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

if (searchInput && searchBtn) {
  searchBtn.addEventListener('click', searchStudies);
  searchInput.addEventListener('keyup', searchStudies);
}


// ================== CREATE STUDY PAGE ==================

const studyForm = document.getElementById('studyForm');
const studyList = document.getElementById('studyList');
const emptyMsg = document.getElementById('emptyMsg');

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

if (studyForm) {
  // ---------- VALIDATION ----------
  studyForm.addEventListener('submit', function (e) {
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
      fetch('index.php?page=create-study', {
        method: 'POST',
        body: new FormData(studyForm)
      }).then(function () {
        addStudy(title, category, time, location);
        studyForm.reset();
        showToast('Study submitted for approval!');
      });
    }
  });

  // ---------- DELETE ----------
  studyList.addEventListener('click', function (e) {
    if (e.target.classList.contains('delete-btn')) {
      e.target.parentElement.remove();

      if (studyList.children.length === 0) {
        emptyMsg.style.display = 'block';
      }
    }
  });
}


// ================== ACCOUNT SETTINGS PAGE ==================

const settingsForm = document.getElementById('settingsForm');

if (settingsForm) {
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
      fetch('index.php?page=participant-account-settings', {
      method: 'POST',
      body: new FormData(settingsForm)
    });
    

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
}


// ================== PARTICIPANT STUDIES + BROWSE STUDIES PAGES ==================

const filterForm = document.getElementById('filters');
const filterSearch = document.getElementById('filterSearch');
const filterCategory = document.getElementById('filterCategory');
const filterCompensation = document.getElementById('filterCompensation');
const sortSelect = document.getElementById('sortSelect');
const grid = document.querySelector('.study-grid');
const countText = document.getElementById('countText');

function getCompensation(card) {
  const match = card.textContent.match(/৳([\d,]+)/);
  return match ? Number(match[1].replace(',', '')) : 0;
}

function applyStudyFilters() {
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

if (filterForm) {
  filterForm.addEventListener('submit', function (e) {
    e.preventDefault();
    applyStudyFilters();
  });
  filterSearch.addEventListener('keyup', applyStudyFilters);
  filterCategory.addEventListener('change', applyStudyFilters);
  filterCompensation.addEventListener('change', applyStudyFilters);
  sortSelect.addEventListener('change', sortCards);

  // ---------- HOME PAGE SEARCH  ----------
  filterSearch.value = new URLSearchParams(location.search).get('q') || '';
  applyStudyFilters();
}


// ================== FEEDBACK FORM (participant-studies page) ==================

const feedbackForm = document.getElementById('feedbackForm');

if (feedbackForm) {
  feedbackForm.addEventListener('submit', function (e) {
   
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

    

    if (!valid) {
      e.preventDefault();
    }
  });
}

if (new URLSearchParams(window.location.search).get('feedback') === '1') {
  showToast('Feedback submitted successfully!');
}


// ================== MY APPLICATIONS PAGE ==================

const appFilters = document.getElementById('appFilters');
const appSearch = document.getElementById('appSearch');
const appStatus = document.getElementById('appStatus');
const appCount = document.getElementById('appCount');
const rows = document.querySelectorAll('.studies tbody tr');

function applyAppFilters() {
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
  noResult.style.display = found === 0 ? 'block' : 'none';
}

if (appFilters) {
  appFilters.addEventListener('submit', function (e) {
    e.preventDefault();
    applyAppFilters();
  });
  appSearch.addEventListener('keyup', applyAppFilters);
  appStatus.addEventListener('change', applyAppFilters);
}

// ---------- WITHDRAW FORM VALIDATION ----------
const withdrawForm = document.getElementById('withdrawForm');

if (withdrawForm) {
  withdrawForm.addEventListener('submit', function (e) {
    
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
    if (!valid) {
      e.preventDefault();
    }
  });
}

if (new URLSearchParams(window.location.search).get('withdrawn') === '1') {
  showToast('Withdrawal request submitted successfully!');
}
