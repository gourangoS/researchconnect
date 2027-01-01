// =========================================================
//  script.js
//  The server (PHP) already checks every form again, so this
//  file only gives the user quick feedback in the browser.
//
//  1) Form validation  (shows errors without reloading)
//  2) Delete confirmation
//  3) Hide the green message after a few seconds
// =========================================================


// ---------- 1) Form validation ----------
// Every form with the class "validate-form" is checked.
// Rules come from HTML attributes:
//   required     -> must be filled (or ticked)
//   type="email" -> must look like an email
//   type="tel"   -> must be a valid phone number
//   data-min="6" -> minimum number of characters
//   data-future  -> date must be today or later

var forms = document.querySelectorAll(".validate-form");

forms.forEach(function (form) {
  form.addEventListener("submit", function (event) {
    var allGood = true;
    var inputs = form.querySelectorAll("input, select, textarea");

    inputs.forEach(function (input) {
      if (input.type === "hidden") {
        return;
      }
      var message = checkInput(input);
      showError(input, message);
      if (message !== "") {
        allGood = false;
      }
    });

    // If something is wrong, stop the form from being sent to PHP
    if (!allGood) {
      event.preventDefault();
    }
  });

  // Check a field again while the user is typing
  form.addEventListener("input", function (event) {
    if (event.target.type !== "hidden") {
      showError(event.target, checkInput(event.target));
    }
  });
});

// Returns an error message, or "" if the field is fine
function checkInput(input) {
  var value = input.value.trim();
  var label = getLabelText(input);

  // checkbox
  if (input.type === "checkbox") {
    if (input.required && !input.checked) {
      return "Please tick this box to continue.";
    }
    return "";
  }

  // required
  if (input.required && value === "") {
    if (input.tagName === "SELECT") {
      return "Please choose an option for " + label + ".";
    }
    return label + " is required.";
  }

  // skip other checks if empty and not required
  if (value === "") {
    return "";
  }

  // email
  if (input.type === "email") {
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(value)) {
      return "Please enter a valid email address.";
    }
  }

  // phone
  if (input.type === "tel") {
    var phonePattern = /^[0-9+\-\s]{7,15}$/;
    if (!phonePattern.test(value)) {
      return "Please enter a valid phone number.";
    }
  }

  // minimum length
  if (input.dataset.min && value.length < Number(input.dataset.min)) {
    return label + " must be at least " + input.dataset.min + " characters.";
  }

  // date must not be in the past
  if (input.hasAttribute("data-future")) {
    var today = new Date().toISOString().split("T")[0];
    if (value < today) {
      return "Please choose today or a future date.";
    }
  }

  return "";
}

// Finds the text of the label that belongs to the input
function getLabelText(input) {
  var label = document.querySelector('label[for="' + input.id + '"]');
  if (label) {
    return label.textContent;
  }
  return "This field";
}

// Shows (or clears) the red message under a field
function showError(input, message) {
  var errorBox = input.parentElement.querySelector(".error");
  if (!errorBox && input.parentElement.parentElement) {
    errorBox = input.parentElement.parentElement.querySelector(".error"); // checkbox inside .check
  }
  if (errorBox) {
    errorBox.textContent = message;
  }
  if (message !== "") {
    input.classList.add("invalid");
  } else {
    input.classList.remove("invalid");
  }
}


// ---------- 2) Delete confirmation ----------
// <form class="delete-form" data-confirm="Delete Rahim?">

document.querySelectorAll(".delete-form").forEach(function (form) {
  form.addEventListener("submit", function (event) {
    if (!confirm(form.dataset.confirm)) {
      event.preventDefault();
    }
  });
});


// ---------- 3) Hide the green message ----------

var flash = document.querySelector(".flash");
if (flash) {
  setTimeout(function () {
    flash.classList.remove("show");
  }, 4000);
}
