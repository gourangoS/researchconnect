<?php
   session_start();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Register - ResearchConnect</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="register-page">

    <h1 id="heading">Create your account</h1>

    <br><br>

    <p id="description">Join the ResearchConnect community. It is free to get started</p>

    <form id="registerForm" action="../Controllers/RegisterController.php" method="POST" onsubmit="return registerValidation()"  novalidate>

        <div class="role">

             <label for="role">Choose Your Role</label>
             <br><br>
             <input type="radio" id="researcher" name="role" value="researcher" <?php echo (($_SESSION['oldRole'] ?? '') === 'researcher') ? 'checked' : ''; ?>>
             <label for="researcher">Researcher</label>
             <input type="radio" id="participant" name="role" value="participant" <?php echo (($_SESSION['oldRole'] ?? '') === 'participant') ? 'checked' : ''; ?>>

             <label for="participant">Participant</label>

             <input type="radio" id="coresearcher" name="role" value="coresearcher" <?php echo (($_SESSION['oldRole'] ?? '') === 'coresearcher') ? 'checked' : ''; ?>>
             <label for="coresearcher">Co-Researcher</label>
             <span style="color:red;"><?php echo $_SESSION['roleErrMsg'] ?? ""; ?></span>

             <br><br>

        </div>

        <table class="role-hints">
            <tr><th colspan="2">Role hints</th></tr>
            <tr>
                <td>Researcher:</td>
                <td>Use Your Aiub Email</td>
            </tr>
            <tr>
                <td>Co-Researcher:</td>
                <td>Use Your Aiub Email</td>
            </tr>
            <tr>
                <td>Participant:</td>
                <td>Can Use Your Personal Email</td>
            </tr>
        </table>

        <div class="field">
            <label for="fname">First Name*:</label>
            <input type="text" id="fname" name="fname" value="<?php echo $_SESSION['oldFname'] ?? ''; ?>">
            <br><br>
            <label style="color:red;">
                <?php echo $_SESSION['fnameErrMsg'] ?? ""; ?>
            </label>
            <br><br>
       </div>
        <div class="field">
            <label for="lname">Last Name*:</label>
            <input type="text" id="lname" name="lname" value="<?php echo $_SESSION['oldLname'] ?? ''; ?>">
            <br>
            <span style="color:red;">
                <?php echo $_SESSION['lnameErrMsg'] ?? ""; ?>
            </span>
            <br><br>
        </div>
        <div class="field">
            <label for="email">Email*:</label>
            <br><br>
            <input type="email" id="email" name="email" value="<?php echo $_SESSION['oldEmail'] ?? ''; ?>">
            <span style="color:red;">
                <?php echo $_SESSION['emailErrMsg'] ?? ""; ?>
            </span>
            <br><br>
        </div>
        <div class="organization">
            <label for="uni">University or Organization:</label>
            <br><br>



            <select id="uni" name="organization">
                <option value="None" <?php echo (($_SESSION['oldOrganization'] ?? 'None') === 'None') ? 'selected' : ''; ?>>None</option>
                <option value="AIUB" <?php echo (($_SESSION['oldOrganization'] ?? '') === 'AIUB') ? 'selected' : ''; ?>>American International University-Bangladesh</option>
            </select>
            <br><br>
        </div>

        <div class="field">
            <label for="password">Password *: <span id="forpass">(Set Strong Password)</span>
            </label>
            <br><br>
            <input type="password" id="password" name="password" value="<?php echo $_SESSION['oldPassword'] ?? ''; ?>">
            <br>
          <span style="color:red;">
                <?php echo $_SESSION['passwordErrMsg'] ?? ""; ?>
            </span>
         </div>
         <div class="field">

            <br><br>
            <label for="confirm_password">Confirm Password*: <span id="forcpass">(Enter Password Again)</span>
            </label>
            <br><br>
            <input type="password" id="confirm_password" name="confirm_password" value="<?php echo $_SESSION['oldConfirmPassword'] ?? ''; ?>">
            <br>
            <span style="color:red;">
                <?php echo $_SESSION['cpasswordErrMsg'] ?? ""; ?>
            </span>
            <br><br>
        </div>
        <div class="field" id="checkbox">
            <br>
            <input type="checkbox" id="terms" name="terms">
            <label for="terms">I agree to the Terms of Service and Privacy Policy, and confirm that I am at least 18
                               years old.</label>
            <span style="color:red;">
                <?php echo $_SESSION['termsErrMsg'] ?? ""; ?>
            </span>
            <br><br>
            <input type="submit" value="Register" id="registerButton">
            <br><br>
            <span style="color:red;">
                <?php echo $_SESSION['globalErrMsg'] ?? ""; ?>
            </span>
            <br><br>
        </div>



    </form>

    <p class="login_link">Already have an account? <a href="../Controllers/LoginIndexController.php">Login here</a></p>

    <p id="instraction">* Required fields. We only use your details to support your research experience.</p>



    <script src="script.js"></script>

</body>



</html>

 
