// Admin registration form validation (adminregistration.html)
function showError(input, msg) {
  clearError(input);
  var span = document.createElement("span");
  span.className = "error-msg";
  span.style.color = "#d93025";
  span.style.fontSize = "0.85em";
  span.style.display = "block";
  span.textContent = msg;
  input.parentNode.appendChild(span);
  input.style.borderColor = "#d93025";
}
function clearError(input) {
  var old = input.parentNode.querySelector(".error-msg");
  if (old) old.remove();
  input.style.borderColor = "";
}

document.addEventListener("DOMContentLoaded", function () {
  var form = document.querySelector("form");
  var fullname = document.getElementById("fullname");
  var username = document.getElementById("username");
  var email = document.getElementById("email");
  var phone = document.getElementById("phone");
  var password = document.getElementById("password");
  var confirmPassword = document.getElementById("confirm_password");
  var terms = document.getElementById("terms"); // only exists on admin registration
  var fields = [fullname, username, email, phone, password, confirmPassword];
  if (terms) fields.push(terms);

  form.addEventListener("submit", function (e) {
    var valid = true;
    fields.forEach(clearError);

    if (!/^[A-Za-z][A-Za-z ]{2,}$/.test(fullname.value.trim())) {
      showError(fullname, "Full name: letters and spaces only, at least 3 characters.");
      valid = false;
    }

    if (!/^[A-Za-z0-9_]{3,15}$/.test(username.value.trim())) {
      showError(username, "Username: 3-15 letters, numbers or underscores.");
      valid = false;
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
      showError(email, "Enter a valid email address.");
      valid = false;
    }

    // Phone is optional, but must be valid if filled in
    if (phone.value.trim() !== "" && !/^\+?[0-9]{7,15}$/.test(phone.value.trim())) {
      showError(phone, "Phone: 7-15 digits (optional + at the start).");
      valid = false;
    }

    if (password.value.length < 8 || !/[A-Za-z]/.test(password.value) || !/[0-9]/.test(password.value)) {
      showError(password, "Password: at least 8 characters with a letter and a number.");
      valid = false;
    }

    if (confirmPassword.value === "") {
      showError(confirmPassword, "Please confirm your password.");
      valid = false;
    } else if (confirmPassword.value !== password.value) {
      showError(confirmPassword, "Passwords do not match.");
      valid = false;
    }

    if (terms && !terms.checked) {
      showError(terms, "You must agree to the terms and conditions.");
      valid = false;
    }

    e.preventDefault(); // remove when a real backend is connected
    if (valid) {
      alert("Admin registration successful!");
    }
  });

  form.addEventListener("reset", function () {
    fields.forEach(clearError);
  });
});
