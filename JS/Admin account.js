/*Senudi*/
function activateUser() {
    let username = document.getElementById('username').value;
    if (username) {
        alert('User ' + username + ' activated.');
    } else {
        alert('Please enter a username.');
    }
}

function deactivateUser() {
    let username = document.getElementById('username').value;
    if (username) {
        alert('User ' + username + ' deactivated.');
    } else {
        alert('Please enter a username.');
    }
}

function deleteuser() {
    let username = document.getElementById('username').value;
    if (username) {
        alert('User ' + username + ' Deleted.');
    } else {
        alert('Please enter a username.');
    }
}
