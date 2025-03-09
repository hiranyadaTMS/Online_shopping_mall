/*kalindu*/
document.getElementById('bookingForm').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent form submission

    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    const checkin = document.getElementById('checkin').value;
    const checkout = document.getElementById('checkout').value;
    const room = document.getElementById('room').value;
    const guests = document.getElementById('guests').value;

    if (guests > 4) {
        document.getElementById('message').innerText = "Only up to 4 guests are allowed.";
        document.getElementById('message').style.color = "red";
        return; // Exit if guests exceed the limit
    }


    if (new Date(checkin) >= new Date(checkout)) {
        document.getElementById('message').innerText = "Check-out date must be after check-in date.";
        document.getElementById('message').style.color = "red";
    } else {
        document.getElementById('message').innerText = `Thank you, ${name}. Your booking for ${guests} guest(s) in a ${room} room is confirmed from ${checkin} to ${checkout}.`;
        document.getElementById('message').style.color = "green";
    }
});

document.querySelector('form').addEventListener('submit', function (e) {
        e.preventDefault(); // Prevent form from submitting by default

        // Get form values
        const email = document.querySelector('input[type="email"]').value;
        const cardNumber = document.querySelector('input[placeholder="1111-2222-3333-4444"]').value;
        const cvv = document.querySelector('input[placeholder="1234"]').value;
        const expYear = document.querySelector('input[placeholder="2022"]').value;
        
        // Regular expressions for validation
        const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
        const cardPattern = /^\d{16}$/; // 16 digits for a credit card number
        const cvvPattern = /^\d{3,4}$/; // 3 or 4 digits for CVV
        const yearPattern = /^\d{4}$/; // 4 digits for the year

        let valid = true;

        // Email validation
        if (!emailPattern.test(email)) {
            alert('Please enter a valid email address.');
            valid = false;
        }

        // Card number validation
        if (!cardPattern.test(cardNumber)) {
            alert('Please enter a valid 16-digit credit card number.');
            valid = false;
        }

        // CVV validation
        if (!cvvPattern.test(cvv)) {
            alert('Please enter a valid 3 or 4 digit CVV.');
            valid = false;
        }

        // Expiry year validation
        const currentYear = new Date().getFullYear();
        if (!yearPattern.test(expYear) || expYear < currentYear) {
            alert('Please enter a valid expiration year.');
            valid = false;
        }

        // If all validations pass
        if (valid) {
            alert('Payment successful! Your payment has been processed.');
        }
    });


