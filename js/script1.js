/*user registation*/
document.getElementById('myForm').addEventListener('submit', function(event) {
    event.preventDefault();

	const fname = document.getElementById('fname').value;
	const lname = document.getElementById('lname').value;
	const nic = document.getElementById('nic').value;
	const age = document.getElementById('age').value;
	const mobile = document.getElementById('mobile').value;
    const email = document.getElementById('email').value;
	const address = document.getElementById('address').value;
	const country = document.getElementById('country').value;
	const vtype = document.getElementById('vtype').value;
	const uname = document.getElementById('uname').value;
	const password = document.getElementById('password').value;
	const gender = document.getElementById('gender').value;
    const errorMessages = [];

    if (!fname) {
        errorMessages.push('Name is required.');
    }

	if (!lname) {
        errorMessages.push('Name is required.');
    }

	if (!nic) {
        errorMessages.push('NIC is required.');
    }

	if (!age) {
        errorMessages.push('Age is required.');
    }

	if (!mobile) {
        errorMessages.push('Mobile is required.');
    }

	if (!email) {
        errorMessages.push('email is required.');
    }

	if (!address) {
        errorMessages.push('Address is required.');
    }
    
	if (!country) {
        errorMessages.push('Country is required.');
    }

    if (!vtype) {
        errorMessages.push('Visa Type is required.');
    }

	if (!uname) {
        errorMessages.push('User Name is required.');
    }

	if (!password) {
        errorMessages.push('password Name is required.');
    }

    if (password.length < 6) {
        errorMessages.push('Password must be at least 6 characters long.');
    }

	if (!gender) {
        errorMessages.push('gender Name is required.');
    }

    // Display errors or submit the form
    const errorMessagesDiv = document.getElementById('errorMessages');
    errorMessagesDiv.innerHTML = ''; 
    if (errorMessages.length > 0) {
        errorMessages.forEach(msg => {
            const p = document.createElement('p');
            p.textContent = msg;
            errorMessagesDiv.appendChild(p);
        });

	} else {
        alert('Form submitted successfully!');
        
    }
});
