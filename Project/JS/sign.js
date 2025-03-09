/*Tharuka*/
document.addEventListener("DOMContentLoaded", function() {
    // Select the form and the input fields
    const form = document.querySelector("form");
    const usernameInput = document.getElementById("username");
    const passwordInput = document.getElementById("password");

    // Function to show error message
    function showError(input, message)
    {
        const inputDiv = input.parentElement;
        inputDiv.classList.add("error");
        const small = inputDiv.querySelector("small");
        small.innerText = message;
    }

    // Function to show success message
    function showSuccess(input) 
    {
        const inputDiv = input.parentElement;
        inputDiv.classList.remove("error");
    }

    // Check if username is provided
    function checkUsername() 
    {
        const usernameValue = usernameInput.value.trim();
        if (usernameValue === "") {
            showError(usernameInput, "Username cannot be blank");
            return false;
        } else {
            showSuccess(usernameInput);
            return true;
        }
    }

    // Check if password meets criteria
    function checkPassword() 
    {
        const passwordValue = passwordInput.value.trim();
        if (passwordValue === "") {
            showError(passwordInput, "Password cannot be blank");
            return false;
        } else if (passwordValue.length < 6) {
            showError(passwordInput, "Password must be at least 6 characters");
            return false;
        } else {
            showSuccess(passwordInput);
            return true;
        }
    }

    // Event listener for form submission
    form.addEventListener("submit", function(event) 
    {
        let isUsernameValid = checkUsername();
        let isPasswordValid = checkPassword();

        // Prevent form submission if fields are invalid
        if (!isUsernameValid || !isPasswordValid) {
            event.preventDefault(); // Stops the form from submitting
        }
    });
});
