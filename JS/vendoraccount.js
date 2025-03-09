/*Oshadi*/
function checkPassword()
{
    var psw = document.getElementById("password").value;
    var repsw = document.getElementById("re_enter_password").value;

    if (psw !== repsw) 
	{
        alert("Password Mismatch!");
        return false;
    }
	else 
	{
        alert("Success");
        return true;
    }
}
