
    // Get modal element
var modal = document.getElementById("myModal");

// Get open modal button
var modalBtn = document.getElementById("modalBtn");

// Get close button
var closeBtn = document.getElementsByClassName("closeIcon")[0];

// Get the forms
var loginForm = document.getElementById("loginForm");
var signupForm = document.getElementById("signupForm");

// Get the role selection and company details form
var userRole = document.getElementById("userRole");
var companyDetailsForm = document.getElementById("companyDetailsForm");

// Listen for open click
// modalBtn.onclick = function() {
//     modal.style.display = "block";
// }

// Listen for close click
closeBtn.onclick = function() {
    modal.style.display = "none";
}

// Listen for outside click
window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
}

// Switch between forms
document.getElementById("showSignup").onclick = function() {
    loginForm.classList.add("hidden");
    signupForm.classList.remove("hidden");
}

document.getElementById("showLogin").onclick = function() {
    signupForm.classList.add("hidden");
    loginForm.classList.remove("hidden");
}

// Show or hide company details based on user role selection
userRole.onchange = function() {
    if (this.value === "employer") {
        companyDetailsForm.classList.remove("hidden");
    } else {
        companyDetailsForm.classList.add("hidden");
    }
}

// Set max date for Date of Birth to today
const dobField = document.getElementById('dob');
const today = new Date();
const maxDate = new Date(today.setFullYear(today.getFullYear() - 16)).toISOString().split('T')[0]; // Format YYYY-MM-DD

// Change text field to date field on click
function convertToDate() {
    dobField.setAttribute('type', 'date'); // Change to date input
    dobField.setAttribute('max', maxDate); // Set max date
    dobField.focus(); // Focus on the date input
    dobField.removeAttribute('onclick'); // Remove onclick to prevent multiple conversions
    
    // Add blur event listener to revert to text input if no date is selected
    dobField.addEventListener('blur', function() {
        if (!this.value) {
            dobField.setAttribute('type', 'text'); // Change back to text input
        }
    });
}



/*
function validatePasswords() {
    var password = document.getElementById("password").value;
    var confirmPassword = document.getElementById("confirmPassword").value;
    var errorElement = document.getElementById("passwordError");

    if (password !== confirmPassword) {
        errorElement.style.display = 'block'; // Show error message
        return false; // Prevent form submission
    } else {
        errorElement.style.display = 'none'; // Hide error message if passwords match
        return true; // Allow form submission
    }
}
*/