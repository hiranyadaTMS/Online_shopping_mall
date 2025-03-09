/*Oshadi*/
// validation on form submit
document.getElementById("offerForm").addEventListener("submit", function(event) {
    // Get values of the offer name and description
    const offerName = document.getElementById("offer-name").value.trim();
    const offerDescription = document.getElementById("offer-description").value.trim();

    // Basic validation: check if fields are empty
    if (offerName === "" || offerDescription === "") {
        alert("Please fill out both the offer name and offer description.");
        event.preventDefault(); // Prevent form submission if validation fails
    } else {
        alert("Offer submitted successfully!");
    }
});