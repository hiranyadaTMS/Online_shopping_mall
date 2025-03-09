<!--Kalindu-->
<?php
include './header.php';
?>    
<link rel="stylesheet" href="css/pay.css">

<div class="container">

    <form id="payment-form" action="">

        <div class="row">

            <div class="col">

                <h3 class="title">billing address</h3>

                <div class="inputBox">
                    <span>full name :</span>
                    <input type="text" id="fullName" placeholder="Full Name">
                </div>
                <div class="inputBox">
                    <span>email :</span>
                    <input type="email" id="email" placeholder="Email" list="emailDomains">
                    <datalist id="emailDomains">
                        <option value="gmail.com">
                        <option value="yahoo.com">
                        <option value="outlook.com">
                        <option value="hotmail.com">
                    </datalist>
                </div>
                <div class="inputBox">
                    <span>address :</span>
                    <input type="text" id="address" placeholder="Address">
                </div>
                <div class="inputBox">
                    <span>city :</span>
                    <input type="text" id="city" placeholder="City">
                </div>

                <div class="flex">
                    <div class="inputBox">
                        <span>state :</span>
                        <input type="text" id="state" placeholder="State">
                    </div>
                    <div class="inputBox">
                        <span>zip code :</span>
                        <input type="text" id="zipCode" placeholder="ZipCode">
                    </div>
                </div>

            </div>

            <div class="col">

                <h3 class="title">payment</h3>

                <div class="inputBox">
                    <span>cards accepted :</span>
                    <img src="images/stay/card_img.png" alt="">
                </div>
                <div class="inputBox">
                    <span>name on card :</span>
                    <input type="text" id="nameOnCard" placeholder="Name on Card">
                </div>
                <div class="inputBox">
                    <span>credit card number :</span>
                    <input type="text" id="cardNumber" placeholder="1111-2222-3333-4444">
                </div>
                <div class="inputBox">
                    <span>exp month :</span>
                    <input type="text" id="expMonth" placeholder="Expire month">
                </div>

                <div class="flex">
                    <div class="inputBox">
                        <span>exp year :</span>
                        <input type="text" id="expYear" placeholder="Expire year">
                    </div>
                    <div class="inputBox">
                        <span>CVV :</span>
                        <input type="text" id="cvv" placeholder="CVV">
                    </div>
                </div>

            </div>
    
        </div>

        <input type="submit" value="Proceed to Checkout" class="submit-btn"><a href="book.html" class="submit"></a>

    </form>

</div>  
<?php
include './footer.php';
?>  

<!-- JavaScript -->
<script>
document.getElementById('payment-form').addEventListener('submit', function(e) {
    e.preventDefault(); // Prevent default form submission

    
    const email = document.getElementById('email').value;
    const cardNumber = document.getElementById('cardNumber').value;
    const cvv = document.getElementById('cvv').value;
    const expYear = document.getElementById('expYear').value;
    const expMonth = document.getElementById('expMonth').value;

    
    const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    const cardPattern = /^\d{16}$/; // 16 digits for a credit card number
    const cvvPattern = /^\d{3,4}$/; // 3 or 4 digits for CVV
    const monthPattern = /^(0[1-9]|1[0-2])$/; // Month between 01 and 12
    const yearPattern = /^\d{4}$/; // 4 digits for the year

    let valid = true;

    
    if (!emailPattern.test(email)) {
        alert('Please enter a valid email address.');
        valid = false;
    }

    
    if (!cardPattern.test(cardNumber.replace(/-/g, ''))) {
        alert('Please enter a valid 16-digit credit card number.');
        valid = false;
    }

    
    if (!cvvPattern.test(cvv)) {
        alert('Please enter a valid 3 or 4 digit CVV.');
        valid = false;
    }

    
    if (!monthPattern.test(expMonth)) {
        alert('Please enter a valid expiration month (01-12).');
        valid = false;
    }

    
    const currentYear = new Date().getFullYear();
    if (!yearPattern.test(expYear) || expYear < currentYear) {
        alert('Please enter a valid expiration year.');
        valid = false;
    }

    
    if (valid) {
        alert('Payment successful! Your payment has been processed.');
    }
});
</script>

</body>
</html>
