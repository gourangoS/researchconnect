<?php 

require "../Models/RegisterModel.php";

session_start();
$_SESSION['roleErrMsg'] = "";
$_SESSION['fnameErrMsg'] = "";
$_SESSION['lnameErrMsg'] = "";
$_SESSION['emailErrMsg'] = "";
$_SESSION['passwordErrMsg'] = "";
$_SESSION['cpasswordErrMsg'] = "";
$_SESSION['termsErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$role = htmlspecialchars($_POST['role'] ?? "");
	$fname = htmlspecialchars(trim($_POST['fname']));
	$lname = htmlspecialchars(trim($_POST['lname']));
	$email = htmlspecialchars(trim($_POST['email']));
	$organization = htmlspecialchars($_POST['organization'] ?? "None");
	$password = $_POST['password'];
	$confirmPassword = $_POST['confirm_password'];
	$terms = isset($_POST['terms']);

	
	$_SESSION['oldRole'] = $role;
	$_SESSION['oldFname'] = $fname;
	$_SESSION['oldLname'] = $lname;
	$_SESSION['oldEmail'] = $email;
	$_SESSION['oldOrganization'] = $organization;
	$_SESSION['oldPassword'] = $password;
	$_SESSION['oldConfirmPassword'] = $confirmPassword;

	$hasError = false;

	if ($role === "") {
		$_SESSION['roleErrMsg'] = "Please select your role";
		$hasError = true;
	}
	elseif ($role !== "researcher" and $role !== "participant" and $role !== "coresearcher") {
		$_SESSION['roleErrMsg'] = "Invalid role";
		$hasError = true;
	}

	if ($fname === "") {
		$_SESSION['fnameErrMsg'] = "First name cannot be empty";
		$hasError = true;
	}
	elseif (!preg_match("/^[a-zA-Z ]+$/", $fname)) {
		$_SESSION['fnameErrMsg'] = "First name must contain letters only";
		$hasError = true;
	}

	if ($lname === "") {
		$_SESSION['lnameErrMsg'] = "Last name cannot be empty";
		$hasError = true;
	}
	elseif (!preg_match("/^[a-zA-Z ]+$/", $lname)) {
		$_SESSION['lnameErrMsg'] = "Last name must contain letters only";
		$hasError = true;
	}

	if ($email === "") {
		$_SESSION['emailErrMsg'] = "Email cannot be empty";
		$hasError = true;
	}
	elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$_SESSION['emailErrMsg'] = "Please enter a valid email address";
		$hasError = true;
	}
	elseif (($role === "researcher" or $role === "coresearcher") and !preg_match("/@(student\.)?aiub\.edu$/i", $email)) {
		
		$_SESSION['emailErrMsg'] = "Please use your AIUB email for this role";
		$hasError = true;
	}

	if ($password === "") {
		$_SESSION['passwordErrMsg'] = "Password cannot be empty";
		$hasError = true;
	}
	elseif (strlen($password) < 8) {
		$_SESSION['passwordErrMsg'] = "Password must be at least 8 characters";
		$hasError = true;
	}

	if ($confirmPassword === "") {
		$_SESSION['cpasswordErrMsg'] = "Confirm password cannot be empty";
		$hasError = true;
	}
	elseif ($password !== $confirmPassword) {
		$_SESSION['cpasswordErrMsg'] = "Password and confirm password do not match";
		$hasError = true;
	}

	if (!$terms) {
		$_SESSION['termsErrMsg'] = "Please accept the Terms and Conditions to continue";
		$hasError = true;
	}

	if ($hasError) {
		header("Location: RegisterIndexController.php");
		exit();
	}

	if (emailExists($email)) {
		$_SESSION['emailErrMsg'] = "This email is already registered";
		header("Location: RegisterIndexController.php");
		exit();
	}

	$isRegistered = registerUser($fname, $lname, $email, $role, $organization, $password);
	if ($isRegistered) {
		unset($_SESSION['oldRole']);
		unset($_SESSION['oldFname']);
		unset($_SESSION['oldLname']);
		unset($_SESSION['oldEmail']);
		unset($_SESSION['oldOrganization']);
		unset($_SESSION['oldPassword']);
		unset($_SESSION['oldConfirmPassword']);

		#header("Location: LoginIndexController.php");
		exit();
	}
	else {
		$_SESSION['globalErrMsg'] = "Registration failed, please try again";
		header("Location: RegisterIndexController.php");
		exit();
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: RegisterIndexController.php");
	exit();
}
?>