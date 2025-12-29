
function togglePasswordVisibility() {
    var passwordInput = document.getElementById('password');
    var toggleButton = document.getElementById('toggle-password');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleButton.innerHTML = '<i class="fas fa-eye-slash"></i>';
    } else {
        passwordInput.type = 'password';
        toggleButton.innerHTML = '<i class="fas fa-eye"></i>';
    }
}

function validateForm() {
    var username = document.getElementById('username').value;
    var password = document.getElementById('password').value;
    var errorMessage = document.getElementById('error-message');

    
    errorMessage.innerHTML = '';

    if (username === "" || password === "") {
        errorMessage.innerHTML = '<p style="color:red;">Please fill in all fields!</p>';
        return false; 
    }

    return true; 
}


function validateUsername() {
    var username = document.getElementById('username').value;
    var errorMessage = document.getElementById('error-message');

    
    errorMessage.innerHTML = '';

    if (username === "") {
        errorMessage.innerHTML = '<p style="color:red;">Please enter your username!</p>';
        return false; 
    }

    return true; 
}



