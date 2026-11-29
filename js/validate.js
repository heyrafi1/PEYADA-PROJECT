// validate.js - small helper functions used by every page
// Rule: the error span of a field with id "email" has the id "emailError"

function getValue(id) {
  return document.getElementById(id).value.trim();
}

// show a red error under a field
function setError(id, text) {
  document.getElementById(id + "Error").innerHTML = text;
  let field = document.getElementById(id);
  if (field != null) {
    field.style.borderColor = "red";
  }
}

// remove the red errors of the given fields
function clearErrors(ids) {
  for (let i = 0; i < ids.length; i++) {
    document.getElementById(ids[i] + "Error").innerHTML = "";
    let field = document.getElementById(ids[i]);
    if (field != null) {
      field.style.borderColor = "grey";
    }
  }
}

// show a green (ok) or red (bad) message box
function showMessage(boxId, text, type) {
  let box = document.getElementById(boxId);
  box.className = "message " + type;
  box.innerHTML = text;
}

function hideMessage(boxId) {
  let box = document.getElementById(boxId);
  box.className = "message";
  box.innerHTML = "";
}

function isEmail(text) {
  let pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return pattern.test(text);
}

// Bangladesh mobile number: 11 digits, starts with 01
function isPhone(text) {
  let pattern = /^01[0-9]{9}$/;
  return pattern.test(text);
}

function isName(text) {
  let pattern = /^[A-Za-z .]+$/;
  return pattern.test(text);
}

// live character counter for a textarea (onkeyup)
function showCount(inputId, countId, max) {
  let length = document.getElementById(inputId).value.length;
  let counter = document.getElementById(countId);
  counter.innerHTML = length + " / " + max;
  if (length > max) {
    counter.style.color = "red";
  } else {
    counter.style.color = "grey";
  }
}

// password strength bar (onkeyup)
function checkStrength(inputId, barId, textId) {
  let pass = document.getElementById(inputId).value;
  let score = 0;
  if (pass.length >= 8) { score++; }
  if (/[A-Z]/.test(pass)) { score++; }
  if (/[0-9]/.test(pass)) { score++; }
  if (/[^A-Za-z0-9]/.test(pass)) { score++; }

  let bar = document.getElementById(barId);
  let text = document.getElementById(textId);
  if (pass.length == 0) {
    bar.style.width = "0%";
    text.innerHTML = "";
    return;
  }
  bar.style.width = (score * 25) + "%";
  if (score <= 1) {
    bar.style.backgroundColor = "red";
    text.innerHTML = "Weak";
  } else if (score <= 3) {
    bar.style.backgroundColor = "orange";
    text.innerHTML = "Medium";
  } else {
    bar.style.backgroundColor = "green";
    text.innerHTML = "Strong";
  }
}

// show or hide the password text (checkbox onclick)
function togglePassword(ids, checkboxId) {
  let checked = document.getElementById(checkboxId).checked;
  for (let i = 0; i < ids.length; i++) {
    if (checked) {
      document.getElementById(ids[i]).type = "text";
    } else {
      document.getElementById(ids[i]).type = "password";
    }
  }
}