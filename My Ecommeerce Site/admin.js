// Login form validation (admin.html)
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
  var username = document.getElementById("username");
  var password = document.getElementById("password");

  form.addEventListener("submit", function (e) {
    var valid = true;
    clearError(username);
    clearError(password);

    if (username.value.trim() === "") {
      showError(username, "Username is required.");
      valid = false;
    } else if (username.value.trim().length < 3) {
      showError(username, "Username must be at least 3 characters.");
      valid = false;
    }

    if (password.value === "") {
      showError(password, "Password is required.");
      valid = false;
    } else if (password.value.length < 6) {
      showError(password, "Password must be at least 6 characters.");
      valid = false;
    }

    if (!valid) {
      e.preventDefault();
    } else {
      e.preventDefault(); 
      alert("Login validated successfully!");
    }
  });

  form.addEventListener("reset", function () {
    clearError(username);
    clearError(password);
  });
});
