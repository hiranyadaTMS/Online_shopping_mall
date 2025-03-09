/*senudi*/
function validateForm() {
    // Get the values of input fields
    var email = document.getElementById('email').value;
    var tel = document.getElementById('phone').value; // Updated ID to 'phone' as per your HTML
    var feedback = document.getElementById('feedback').value;
   
    // Regular expressions for validation
    var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    var phonePattern = /^\+?[0-9]{10}$/; // Regex for phone number validation (allows optional + and 10-15 digits)

    // Email validation
    if (!emailPattern.test(email)) {
        alert("Please enter a valid email address.");
        return false; // Prevent form submission
    }

    // Phone number validation
    if (!phonePattern.test(tel)) {
        alert("Please enter a valid phone number with 10 to 15 digits.");
        return false; // Prevent form submission
    }

    // Feedback validation (you can customize this as needed)
    if (feedback.trim() === "") {
        alert("Feedback cannot be empty.");
        return false; // Prevent form submission
    }

    // If all validations pass, allow the form to be submitted
    return true;
}
