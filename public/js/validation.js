// ================= REGISTER FORM VALIDATION =================
function validateRegister() {
    var name = document.getElementById('name').value.trim();
    var email = document.getElementById('email').value.trim();
    var pass = document.getElementById('password').value;
    var confirm = document.getElementById('password_confirmation').value;

    if (name === "" || email === "" || pass === "" || confirm === "") {
        alert("All fields are required!");
        return false;
    }

    if (pass.length < 6) {
        alert("Password must be at least 6 characters!");
        return false;
    }

    if (pass !== confirm) {
        alert("Passwords do not match!");
        return false;
    }

    return true;
}

// ================= LOGIN FORM VALIDATION =================
function validateLogin() {
    var email = document.getElementById('email').value.trim();
    var pass = document.getElementById('password').value;

    if (email === "" || pass === "") {
        alert("Please enter email and password!");
        return false;
    }

    return true;
}

// ================= PROPERTY FORM VALIDATION =================
function validateProperty() {
    var title = document.getElementById('title').value.trim();
    var price = document.getElementById('price').value;
    var location = document.getElementById('location').value.trim();
    var desc = document.getElementById('description').value.trim();
    var image = document.getElementById('image').value;

    if (title === "" || price === "" || location === "" || desc === "" || image === "") {
        alert("All fields are required!");
        return false;
    }

    if (price <= 0) {
        alert("Price must be greater than 0!");
        return false;
    }

    // Check image file type
    var allowed = ['jpg', 'jpeg', 'png'];
    var ext = image.split('.').pop().toLowerCase();
    if (allowed.indexOf(ext) === -1) {
        alert("Please upload a valid image (JPG, JPEG, or PNG)!");
        return false;
    }

    return true;
}

// ================= BOOKING FORM VALIDATION =================
function validateBooking() {
    var message = document.getElementById('booking_message').value.trim();

    if (message === "") {
        alert("Please enter a message for the owner!");
        return false;
    }

    if (message.length < 10) {
        alert("Message must be at least 10 characters!");
        return false;
    }

    return true;
}