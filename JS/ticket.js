/*Imasha*/
// Form Validation and Submission
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');

    form.addEventListener('submit', function(event) {
        // Prevent the default form submission
        event.preventDefault();
        
        // Form input fields
        const nameInput = document.getElementById('name');
        const idInput = document.getElementById('username');
        const emailInput = document.getElementById('email');
        const pkgInput = document.getElementById('pkg');
        const participantInput = document.getElementById('participant');
        const movieInput = document.getElementById('movie');
        
        // Validate the form
        let isValid = validateForm(nameInput, idInput, emailInput, participantInput);
        
        if (isValid) {
            // Submit form data (you could use AJAX or a similar method here)
            alert('Form submitted successfully!');
            form.submit(); // Use the default form submission after validation
        } else {
            // Display error if validation fails
            alert('Please fill in all the required fields correctly.');
        }
    });
});

// Form Validation Function
function validateForm(nameInput, idInput, emailInput, participantInput) {
    let isValid = true;
    
    // Validate name (not empty)
    if (nameInput.value.trim() === "") {
        isValid = false;
        nameInput.style.borderColor = 'red';
    } else {
        nameInput.style.borderColor = '';
    }

    // Validate ID (not empty, you can add further validation rules here)
    if (idInput.value.trim() === "") {
        isValid = false;
        idInput.style.borderColor = 'red';
    } else {
        idInput.style.borderColor = '';
    }

    // Validate email (basic email format)
    const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    if (!emailPattern.test(emailInput.value)) {
        isValid = false;
        emailInput.style.borderColor = 'red';
    } else {
        emailInput.style.borderColor = '';
    }

    // Validate participant count (should be a positive number)
    if (participantInput.value <= 0) {
        isValid = false;
        participantInput.style.borderColor = 'red';
    } else {
        participantInput.style.borderColor = '';
    }

    return isValid;
}