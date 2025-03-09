/*Tharuka*/
document.querySelector("form").addEventListener("submit", function (e) 
{
    const password = document.querySelector("input[name='password']").value;
    const confirmPassword = document.querySelector("input[name='confirm_password']").value;

    if (password !== confirmPassword)
    {
        alert("Passwords do not match!");
        e.preventDefault();
    }
    else
    {
        alert("Passwords match!");
    }
});
