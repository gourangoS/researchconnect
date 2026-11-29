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
