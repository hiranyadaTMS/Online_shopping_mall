/*Tharuka*/
// JavaScript to show popup for successful login
document.addEventListener("DOMContentLoaded", function() {
    // Check if URL contains "login=success"
    const urlParams = new URLSearchParams(window.location.search);
    const loginStatus = urlParams.get('login');

    if (loginStatus === 'success') {
        // Show success popup
        alert("Login Successful! Welcome to Winterfell Shopping Mall.");
    }
});
