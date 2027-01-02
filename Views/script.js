function applicant_validation() {
    const applicantId = document.getElementById("applicant_id").value;
    const studyId = document.getElementById("study_id").value;
    const applicantName = document.getElementById("applicant_name").value;
    const applicationStatus = document.getElementById("application_status").value;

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

    if (!/^[a-zA-Z ]+$/.test(applicantName)) {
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

    if (!/^[a-zA-Z ]+$/.test(reviewName)) {
        alert("Reviewer name must contain letters only.");
        return false;
    }

    return true;
}

function document_upload_validation() {
    const uploadStudyId = document.getElementById("upload_study_id").value;
    const uploadDocumentType = document.getElementById("document_type").value;
    const uploadFile = document.getElementById("document_file").value;
    const doctitle = document.getElementById("document_title").value;
    const docDescription = document.getElementById("document_description").value;

    if (uploadStudyId === "" || uploadDocumentType === "" || uploadFile === "" || doctitle === "") {
        alert("Please fill in all required fields.");
        return false;
    }

    if (!/^[0-9]+$/.test(uploadStudyId)) {
        alert("Study ID must contain numbers only.");
        return false;
    }

    if (!/^[a-zA-Z0-9_ ]+$/.test(doctitle)) {
        alert("Document title must contain letters only.");
        return false;
    }

    return true;
}

function study_approval_validation() {
    const studyId = document.getElementById("approval_study_id").value;
    const studyTitle = document.getElementById("approval_study_title").value;
    const Rname = document.getElementById("researcher_name").value;
    const approvalDicision = document.getElementById("approval_decision").value;
    const acomment = document.getElementById("admin_comments").value;

    if (studyId === "" || studyTitle === "" || Rname === "" || approvalDicision === "") {
        alert("Please fill in all required fields.");
        return false;
    }

    if (!/^[0-9]+$/.test(studyId)) {
        alert("Study ID must contain numbers only.");
        return false;
    }

    if (!/^[a-zA-Z0-9_ ]+$/.test(studyTitle)) {
        alert("Study title must contain letters and numbers only.");
        return false;
    }

    if (!/^[a-zA-Z ]+$/.test(Rname)) {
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

    const pass = document.getElementById("forpass");
    const cPass = document.getElementById("forcpass");

    const checkBoxLabel = document.createElement("span");

    if (!researcher && !participant && !coresearcher) {
        alert("Please select your role.");
        return false;
    }

    if (fname === "" || lname === "" || email === "" || password === "" || confirmPassword === "") {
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
    } else {
        pass.innerHTML = "Valid Password";
        pass.style.color = "green";
    }

    if (password !== confirmPassword) {
        cPass.innerHTML = "Password and Confirm Password Not match";
        cPass.style.color = "red";
        return false;
    } else {
        cPass.innerHTML = "Valid Password";
        cPass.style.color = "green";
    }

    if (!terms) {
        checkBoxLabel.innerHTML = "Please accept the Terms and Conditions to continue.";
        checkBoxLabel.style.color = "red";
        checkBoxLabel.style.display = "block";
        document.getElementById("checkbox").prepend(checkBoxLabel);
        return false;
    }

    if (terms) {
        checkBoxLabel.remove();
    }

    alert("Registration completed successfully!");

    return true;
}


// SHARED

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

function setError(id, message) {
    const errorElement = document.getElementById(id + 'Error');
    const input = document.getElementById(id);

    if (errorElement) {
        errorElement.textContent = message;
    }

    if (input) {
        if (message) {
            input.classList.add('invalid');
        } else {
            input.classList.remove('invalid');
        }
    }
}

const cards = Array.from(document.querySelectorAll('.study-card'));
const noResult = document.getElementById('noResult');


// INDEX PAGE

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


// INDEX SEARCH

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

    if (noResult) {
        noResult.style.display = found === 0 ? 'block' : 'none';
    }
}

if (searchInput && searchBtn) {
    searchBtn.addEventListener('click', searchStudies);
    searchInput.addEventListener('keyup', searchStudies);
}


// CREATE STUDY PAGE

const studyForm = document.getElementById('studyForm');

if (studyForm) {
    studyForm.addEventListener('submit', function (e) {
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

        const ethicsError = document.getElementById('ethicsError');

        if (!ethics) {
            if (ethicsError) {
                ethicsError.textContent = 'Please confirm before submitting.';
            }
            valid = false;
        } else if (ethicsError) {
            ethicsError.textContent = '';
        }

        if (!valid) {
            e.preventDefault();
        }
    });
}


// ACCOUNT SETTINGS PAGE

const settingsForm = document.getElementById('settingsForm');

if (settingsForm) {
    settingsForm.addEventListener('submit', function (e) {
        let valid = true;

        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const currentPassword = document.getElementById('currentPassword').value;
        const newPassword = document.getElementById('newPassword').value;
        const confirmPassword = document.getElementById('confirmPassword').value;

        const changingPassword =
            currentPassword !== '' ||
            newPassword !== '' ||
            confirmPassword !== '';

        const formError = document.getElementById('formError');

        if (formError) {
            formError.textContent = '';
        }

        if (name === '' && email === '' && !changingPassword) {
            if (formError) {
                formError.textContent = 'Please update at least one field.';
            }
            e.preventDefault();
            return;
        }

        if (name !== '' && name.length < 3) {
            setError('name', 'Name must be at least 3 characters.');
            valid = false;
        } else if (name !== '' && !/^[A-Za-z\s.]+$/.test(name)) {
            setError('name', 'Name can only contain letters and spaces.');
            valid = false;
        } else {
            setError('name', '');
        }

        if (email !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            setError('email', 'Please enter a valid email address.');
            valid = false;
        } else {
            setError('email', '');
        }

        if (changingPassword) {
            const hasPassword = settingsForm.dataset.hasPassword === '1';

            if (hasPassword && currentPassword === '') {
                setError('currentPassword', 'Current password is required.');
                valid = false;
            } else {
                setError('currentPassword', '');
            }

            if (newPassword.length < 8) {
                setError('newPassword', 'New password must be at least 8 characters.');
                valid = false;
            } else if (currentPassword !== '' && newPassword === currentPassword) {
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
            e.preventDefault();
        }
    });
}

if (new URLSearchParams(window.location.search).get('updated') === '1') {
    showToast('Account updated successfully!');
}


// PARTICIPANT STUDIES + BROWSE STUDIES PAGES

const filterForm = document.getElementById('filters');
const filterSearch = document.getElementById('filterSearch');
const filterCategory = document.getElementById('filterCategory');
const filterMode = document.getElementById('filterMode');
const filterCompensation = document.getElementById('filterCompensation');
const sortSelect = document.getElementById('sortSelect');
const grid = document.querySelector('.study-grid');
const countText = document.getElementById('countText');

function normalizeText(value) {
    return (value || '').trim().toLowerCase().replace(/\s+/g, ' ');
}

function getStudyReward(card) {
    const text = card.querySelector('.study-meta')?.textContent || '';
    const rewardPart = text.split('·')[1] || '';
    const match = rewardPart.match(/\d[\d,]*/);

    return match ? Number(match[0].replace(/,/g, '')) : 0;
}

function applyStudyFilters() {
    if (!grid) {
        return;
    }

    const studyCards = Array.from(grid.querySelectorAll('.study-card'));

    const keyword = normalizeText(filterSearch?.value);
    const category = normalizeText(filterCategory?.value);
    const mode = normalizeText(filterMode?.value);
    const compensation = normalizeText(filterCompensation?.value);

    let found = 0;

    studyCards.forEach(function (card) {
        const cardText = normalizeText(card.textContent);
        const cardCategory = normalizeText(card.querySelector('.cat')?.textContent);
        const cardMode = normalizeText(card.querySelector('.mode')?.textContent);
        const reward = getStudyReward(card);

        let show = true;

        if (keyword && !cardText.includes(keyword)) {
            show = false;
        }

        if (category && category !== 'all categories' && cardCategory !== category) {
            show = false;
        }

        if (mode && mode !== 'all modes' && cardMode !== mode) {
            show = false;
        }

        if ((compensation === 'under500' || compensation === 'under ৳500') && reward >= 500) {
            show = false;
        }

        if (
            (compensation === '500to1000' || compensation === '৳500–৳1,000') &&
            (reward < 500 || reward > 1000)
        ) {
            show = false;
        }

        card.style.display = show ? '' : 'none';

        if (show) {
            found++;
        }
    });

    if (countText) {
        countText.textContent = found + ' studies recruiting participants';
    }

    if (noResult) {
        noResult.style.display = found === 0 ? 'block' : 'none';
    }
}

function sortCards() {
    if (!grid) {
        return;
    }

    const studyCards = Array.from(grid.querySelectorAll('.study-card'));

    if (sortSelect && sortSelect.selectedIndex === 1) {
        studyCards.sort(function (a, b) {
            return getStudyReward(b) - getStudyReward(a);
        });
    } else {
        studyCards.reverse();
    }

    studyCards.forEach(function (card) {
        grid.appendChild(card);
    });

    applyStudyFilters();
}

if (filterForm) {
    filterForm.addEventListener('submit', function (e) {
        e.preventDefault();
        applyStudyFilters();
    });

    filterSearch?.addEventListener('input', applyStudyFilters);
    filterCategory?.addEventListener('change', applyStudyFilters);
    filterMode?.addEventListener('change', applyStudyFilters);
    filterCompensation?.addEventListener('change', applyStudyFilters);
    sortSelect?.addEventListener('change', sortCards);

    applyStudyFilters();
}


// FEEDBACK FORM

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


// MY APPLICATIONS PAGE

const applicationFilter = document.getElementById('applicationFilter');
const statusFilter = document.getElementById('statusFilter');

if (applicationFilter && statusFilter) {
    statusFilter.addEventListener('change', function () {
        applicationFilter.submit();
    });
}


// WITHDRAW FORM VALIDATION

const withdrawForm = document.getElementById('withdrawForm');

if (withdrawForm) {
    withdrawForm.addEventListener('submit', function (e) {
        let valid = true;

        const study = document.getElementById('study').value;
        const reason = document.getElementById('withdrawReason').value;
        const comments = document.getElementById('withdrawComments').value.trim();
        const confirmed = document.getElementById('withdrawConfirm').checked;

        setError('study', '');
        setError('withdrawReason', '');
        setError('withdrawComments', '');

        const confirmError = document.getElementById('withdrawConfirmError');

        if (confirmError) {
            confirmError.textContent = '';
        }

        if (study === '') {
            setError('study', 'Please select an application.');
            valid = false;
        }

        if (reason === '') {
            setError('withdrawReason', 'Please select a reason.');
            valid = false;
        }

        if (reason === 'Other' && comments.length < 5) {
            setError(
                'withdrawComments',
                'Please explain your reason (at least 5 characters).'
            );
            valid = false;
        } else if (comments.length > 300) {
            setError(
                'withdrawComments',
                'Comments must be 300 characters or less.'
            );
            valid = false;
        }

        if (!confirmed) {
            if (confirmError) {
                confirmError.textContent = 'Please confirm before withdrawing.';
            }
            valid = false;
        }

        if (!valid) {
            e.preventDefault();
        }
    });
}

if (new URLSearchParams(window.location.search).get('withdrawn') === '1') {
    showToast('Withdrawal request submitted successfully!');
}


// PARTICIPANT STUDIES RATING SLIDER

const ratingSlider = document.getElementById('feedbackRating');
const ratingValue = document.getElementById('ratingValue');

if (ratingSlider && ratingValue) {
    ratingSlider.addEventListener('input', function () {
        ratingValue.textContent = this.value;
    });
}


// DELETE STUDY CONFIRMATION

const confirmToast = document.getElementById('confirmToast');
const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
const deleteForm = document.getElementById('deleteForm');

let pendingButton = null;

if (confirmToast && cancelDeleteBtn && confirmDeleteBtn && deleteForm) {

    document.querySelectorAll('.delete-btn').forEach(function (button) {

        button.addEventListener('click', function (e) {
            e.preventDefault();

            pendingButton = button;

            confirmToast.classList.add('show');
        });

    });

    cancelDeleteBtn.addEventListener('click', function () {
        confirmToast.classList.remove('show');
        pendingButton = null;
    });

    confirmDeleteBtn.addEventListener('click', function () {

        if (pendingButton) {
            deleteForm.requestSubmit(pendingButton);
        }

    });

}

if (new URLSearchParams(window.location.search).get('deleted') === '1') {
    showToast('Study deleted successfully!');
}