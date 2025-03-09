/*Oshadi*/
// Handle password form submission
document.getElementById("passwordForm").addEventListener("submit", function(event) {
    event.preventDefault();
    
    let currentPassword = document.getElementById("current-password").value;
    let newPassword = document.getElementById("new-password").value;
    let confirmPassword = document.getElementById("confirm-password").value;

    if (newPassword === confirmPassword) {
        alert("Password changed successfully!");
        // Add logic to handle password update (API call, etc.)
    } else {
        alert("Passwords do not match.");
    }
});

// Handle info form submission
document.getElementById("infoForm").addEventListener("submit", function(event) {
    event.preventDefault();
    
    let businessName = document.getElementById("business-name").value;
    let email = document.getElementById("email").value;
    let phone = document.getElementById("phone").value;

    // Add logic to handle vendor info update (API call, etc.)
    alert("Vendor information updated successfully!");
});