<?php
include_once "config/database.php"; 
include_once "navbar.php";
include_once "home.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   <link rel="stylesheet" href="css/login.css">
</head>
<body>


<div id="myModal" class="modal">
    <div class="modal-content">
        <!-- Close Icon -->
        <span class="closeIcon" title="Close">&times;</span>

        <!-- Login Form -->
        <form id="loginForm" action="loginAction.php" method="post">
            <h2>Login</h2>
            <hr>
            <div class="input-field">
                <input type="text" name="uname" required>
                <label>Enter your Username</label>
                <!-- <div class="error" id="login-username-error">Please enter your email.</div> -->
            </div>
            <div class="input-field">
                <input type="password" name="psw" required>
                <label>Enter your password</label>
                <!-- <div class="error" id="login-password-error">Please enter your password.</div> -->
            </div>
            <!-- <div class="forget">
                <a href="#">Forgot password?</a>
            </div> -->
            <span class="register"style="margin-left: 25%;" >Don't have an account? <span class="create" id="showSignup" >Create one</span></span> <br>
            <button type="submit" class="login-btn"  name="login">Login</button>
            
        </form>

        <!-- Signup Form -->
        <form id="signupForm" class="hidden" action="loginAction.php" method="post">
            <h2>Sign Up</h2>
            <hr>
            <div class="input-field">
                <input type="text" id="fname" name="fname" required placeholder=" " />
                <label for="fname">First Name</label>
                <div class="error" id="firstname-error">Please enter your first name.</div>
            </div>
            <div class="input-field">
                <input type="text" id="lname" name="lname" required placeholder=" " />
                <label for="lname">Last Name</label>
                <div class="error" id="lastname-error">Please enter your last name.</div>
            </div>
            <div class="input-field">
                <input type="text" name="new-username" required>
                <label>Enter your username</label>
                <div class="error" id="signup-username-error">Please enter a username.</div>
            </div>
            <div class="input-field">
                <input type="text" name="new-email" required>
                <label>Enter your email</label>
                <div class="error" id="signup-email-error">Please enter an email.</div>
            </div>
            <div class="input-field">
                <select id="userRole" name="role" required>
                    <option value="" selected ></option>
                    <option value="seeker">Seeker</option>
                    <option value="employer">Recruiter</option>
                    <!-- <label>Select your role</label> -->
                </select>
                <label>Select your role</label>
                <div class="error" id="signup-role-error">Please select a role.</div>
            </div>
            <div class="input-field">
                <input type="password" name="new-password" required>
                <label>Create a password</label>
                <div class="error" id="signup-password-error">Please enter a password.</div>
            </div>
            <div class="input-field">
                <input type="password" name="confirm-password" required>
                <label>Confirm your password</label>
                <div class="error" id="signup-confirm-password-error">Passwords do not match.</div>
            </div>
            <div class="input-field">
                <input type="tel" id="pnum1" name="pnum" required placeholder=" " />
                <label for="pnum1">Phone Number</label>
                <div class="error" id="phone-error">Please enter your phone.</div>
            </div>
            <div class="input-field">
                <input type="text" id="nic" name="nic" required placeholder=" " />
                <label for="nic">NIC Number</label>
                <div class="error" id="nic-error">Please enter your NIC.</div>
            </div>
            <div class="input-field">
                <input type="text" id="dob" name="dob" required placeholder=" " onclick="convertToDate()"/>
                <label for="dob">Date of Birth</label>
                <div class="error" id="dob-error">Please enter your date of birth.</div>
            </div>
            <div class="gender-group">
                <p>Gender:</p>
                <label>
                    <input type="radio" name="gender" value="male" required> Male
                </label>
                <label>
                    <input type="radio" name="gender" value="female" required> Female
                </label>
                <label>
                    <input type="radio" name="gender" value="other" required> Other
                </label>
            </div>

            <!-- Company Details Form -->
            <div id="companyDetailsForm" class="hidden">
                <div class="input-field">
                    <input type="text" id="cname" name="cname"  placeholder=" " />
                    <label for="cname">Company Name</label>
                </div>
                <div class="input-field">
                    <input type="email" id="cemail" name="cemail"  placeholder=" " />
                    <label for="cemail">Company Email</label>
                </div>
                <div class="input-field">
                    <input type="text" id="website" name="website"  placeholder=" " />
                    <label for="website">Company Website</label>
                </div>
                <div class="input-field">
                    <input type="tel" id="cphone" name="cphone"  placeholder=" " />
                    <label for="cphone">Phone Number</label>
                </div>
                <div class="input-field">
                    <input type="text" id="caddress" name="caddress"  placeholder=" " />
                    <label for="caddress">Address</label>
                </div>
                <div class="input-field">
                    <input type="text" id="ctype" name="ctype"  placeholder=" " />
                    <label for="ctype">CompanyType</label>
                </div>
                <div class="input-field">
                    <textarea id="description" name="description"  placeholder=" "></textarea>
                    <label for="description">Company Description</label>
                </div>
            </div>
            <span class="register"style="margin-left: 25%;">Already have an account? <span class="create" id="showLogin">Log In</span></span>
            <br>
            <button type="submit" class="login-btn" name="signup">Sign Up</button>
        </form>
    </div>
</div>
<script src="js/login.js"></script>
</body>
</html>
