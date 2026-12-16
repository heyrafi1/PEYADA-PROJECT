// auth.js - Imran
// login, register, forgot password, reset password, change password

// ---------- form 1: login ----------
function validateLogin() {
  clearErrors(["email", "password", "role"]);
  let ok = true;

  let email = getValue("email");
  let password = document.getElementById("password").value;
  let role = document.getElementById("role").value;

  if (email == "") {
    setError("email", "Email is required");
    ok = false;
  } else if (!isEmail(email)) {
    setError("email", "Enter a valid email, like name@mail.com");
    ok = false;
  }

  if (password == "") {
    setError("password", "Password is required");
    ok = false;
  } else if (password.length < 8) {
    setError("password", "Password must be at least 8 characters");
    ok = false;
  }

  if (role == "") {
    setError("role", "Please choose how you want to log in");
    ok = false;
  }

  if (ok) {
    showMessage("loginMessage", "Login successful. Opening your page...", "ok");
    // no database yet, so we only open the right page
    setTimeout(function () {
      if (role == "rider") {
        location.href = "rider-dashboard.html";
      } else if (role == "admin") {
        location.href = "admin-dashboard.html";
      } else {
        location.href = "my-deliveries.html";
      }
    }, 1000);
  } else {
    showMessage("loginMessage", "Please fix the red fields.", "bad");
  }
  return false;
}

// ---------- form 2: register ----------
// DOM add / remove: the vehicle row is ADDED when the user picks rider
// and REMOVED when the user picks anything else
function showRiderFields() {
  let role = document.getElementById("role").value;
  let holder = document.getElementById("vehicleHolder");
  let old = document.getElementById("vehicleRow");

  if (role == "rider" && old == null) {
    // ADD: create the row, fill it, put it on the page
    let row = document.createElement("div");
    row.className = "form-row";
    row.id = "vehicleRow";
    row.innerHTML = '<label for="vehicle">Vehicle (riders only)</label>' +
      '<input type="text" id="vehicle" name="vehicle" placeholder="Motorbike, bicycle...">' +
      '<span class="error" id="vehicleError"></span>';
    holder.appendChild(row);
  } else if (role != "rider" && old != null) {
    // REMOVE: take the row off the page
    old.remove();
  }
}

function validateRegister() {
  clearErrors(["role", "name", "email", "phone", "gender", "password", "confirm", "terms"]);
  // the vehicle row is on the page only for riders, so check before clearing it
  if (document.getElementById("vehicleRow") != null) {
    clearErrors(["vehicle"]);
  }
  let ok = true;

  let role = document.getElementById("role").value;
  let name = getValue("name");
  let email = getValue("email");
  let phone = getValue("phone");
  let vehicle = "";
  if (document.getElementById("vehicle") != null) {
    vehicle = getValue("vehicle");
  }
  let password = document.getElementById("password").value;
  let confirm = document.getElementById("confirm").value;

  if (role == "") {
    setError("role", "Please select an option");
    ok = false;
  }

  if (name == "") {
    setError("name", "Name is required");
    ok = false;
  } else if (!isName(name)) {
    setError("name", "Name can have only letters and spaces");
    ok = false;
  }

  if (email == "") {
    setError("email", "Email is required");
    ok = false;
  } else if (!isEmail(email)) {
    setError("email", "Enter a valid email");
    ok = false;
  }

  if (phone == "") {
    setError("phone", "Mobile number is required");
    ok = false;
  } else if (!isPhone(phone)) {
    setError("phone", "Mobile must be 11 digits and start with 01");
    ok = false;
  }

  if (role == "rider" && vehicle == "") {
    setError("vehicle", "Riders must enter a vehicle");
    ok = false;
  }

  // radio buttons: loop through them and look for the checked one
  let genders = document.getElementsByName("gender");
  let picked = false;
  for (let i = 0; i < genders.length; i++) {
    if (genders[i].checked) {
      picked = true;
    }
  }
  if (!picked) {
    setError("gender", "Please select a gender");
    ok = false;
  }

  if (password.length < 8) {
    setError("password", "Password must be at least 8 characters");
    ok = false;
  }

  if (confirm == "") {
    setError("confirm", "Please confirm the password");
    ok = false;
  } else if (confirm != password) {
    setError("confirm", "Passwords do not match");
    ok = false;
  }

  if (!document.getElementById("terms").checked) {
    setError("terms", "You must accept the terms");
    ok = false;
  }

  if (ok && role == "rider") {
    showMessage("registerMessage", "Account created. Please wait for approval, then <a href='login.html'>log in</a>.", "ok");
  } else if (ok) {
    showMessage("registerMessage", "Account created. You can now <a href='login.html'>log in</a>.", "ok");
  } else {
    showMessage("registerMessage", "Please fix the red fields.", "bad");
  }
  return false;
}

// ---------- form 3: forgot password ----------
function validateForgot() {
  clearErrors(["email"]);
  let email = getValue("email");

  if (email == "") {
    setError("email", "Email is required");
    showMessage("forgotMessage", "Please enter your email.", "bad");
  } else if (!isEmail(email)) {
    setError("email", "Enter a valid email");
    showMessage("forgotMessage", "That email does not look right.", "bad");
  } else {
    showMessage("forgotMessage", "We sent a reset link to " + email + ". It works for 30 minutes. <a href='reset-password.html?token=abc123'>Open the link (demo)</a>", "ok");
  }
  return false;
}

// ---------- form 4: reset password ----------
// runs when the reset page opens (onload)
function checkResetLink() {
  // a good link looks like reset-password.html?token=abc123
  let link = location.search;
  if (link.indexOf("token=") == -1) {
    document.getElementById("resetForm").style.display = "none";
    document.getElementById("linkError").className = "message bad";
  }
}

function validateReset() {
  clearErrors(["newpass", "repeat"]);
  let ok = true;
  let newpass = document.getElementById("newpass").value;
  let repeat = document.getElementById("repeat").value;

  if (newpass.length < 8) {
    setError("newpass", "Password must be at least 8 characters");
    ok = false;
  }
  if (repeat == "") {
    setError("repeat", "Please repeat the password");
    ok = false;
  } else if (repeat != newpass) {
    setError("repeat", "Passwords do not match");
    ok = false;
  }

  if (ok) {
    showMessage("resetMessage", "Password changed. <a href='login.html'>Log in now</a>", "ok");
  } else {
    showMessage("resetMessage", "Please fix the red fields.", "bad");
  }
  return false;
}

// ---------- form 5: change password ----------
function validateChange() {
  clearErrors(["oldpass", "newpass", "repeat"]);
  let ok = true;
  let oldpass = document.getElementById("oldpass").value;
  let newpass = document.getElementById("newpass").value;
  let repeat = document.getElementById("repeat").value;

  if (oldpass == "") {
    setError("oldpass", "Enter your current password");
    ok = false;
  }

  if (newpass.length < 8) {
    setError("newpass", "New password must be at least 8 characters");
    ok = false;
  } else if (newpass == oldpass) {
    setError("newpass", "New password must be different from the old one");
    ok = false;
  }

  if (repeat != newpass) {
    setError("repeat", "Passwords do not match");
    ok = false;
  }

  if (ok) {
    showMessage("changeMessage", "Your password was changed.", "ok");
    document.getElementById("changeForm").reset();
    checkStrength("newpass", "meterBar", "meterText");
  } else {
    showMessage("changeMessage", "Please fix the red fields.", "bad");
  }
  return false;
}

// Reset button: also remove the vehicle row, errors, message and strength bar
function resetRegister() {
  showRiderFields();
  clearErrors(["role", "name", "email", "phone", "gender", "password", "confirm", "terms"]);
  hideMessage("registerMessage");
  checkStrength("password", "meterBar", "meterText");
}
