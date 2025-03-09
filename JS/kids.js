/*Tharuka*/
function validateForm() {
    // Get the values of input fields
    var name = document.getElementById('name').value;
    var username = document.getElementById('username').value;
    var email = document.getElementById('email').value;
    var participant = document.getElementById('participant').value;

    // Regular expressions for validation
    var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
    var namePattern = /^[A-Za-z ]+$/; // Only letters and spaces allowed for name

    // Name validation
    if (name == "" || !namePattern.test(name)) {
        alert("Please enter a valid name (letters and spaces only).");
        return false; // Prevent form submission
    }

    // Username validation
    if (username == "") {
        alert("Please enter a username.");
        return false; // Prevent form submission
    }

    // Email validation
    if (email == "" || !emailPattern.test(email)) {
        alert("Please enter a valid email address.");
        return false; // Prevent form submission
    }

    // Participants validation (should be a number and greater than 0)
    if (isNaN(participant) || participant <= 0) {
        alert("Please enter a valid number of participants (greater than 0).");
        return false; // Prevent form submission
    }

    // If all validations pass, allow the form to be submitted
    return true;
}
