const addFieldError = (field, message) => {
  field.classList.add("input-error");
  const error = document.createElement("small");
  error.className = "form-error";
  error.textContent = message;
  field.closest(".form-group").append(error);
};

const clearFieldErrors = (form) => {
  form.querySelectorAll(".form-error").forEach((error) => error.remove());
  form.querySelectorAll(".input-error").forEach((field) => field.classList.remove("input-error"));
};

const setupLoginValidation = () => {
  const form = document.querySelector(".login-form");
  if (!form) return;

  form.addEventListener("submit", (event) => {
    clearFieldErrors(form);
    const email = form.querySelector("#email");
    const password = form.querySelector("#password");
    let valid = true;

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
      addFieldError(email, "Enter a valid email address.");
      valid = false;
    }
    if (!password.value) {
      addFieldError(password, "Enter your password.");
      valid = false;
    }
    if (!valid) event.preventDefault();
  });
};

const setupRegistrationValidation = () => {
  const form = document.querySelector(".register-form");
  if (!form) return;

  form.addEventListener("submit", (event) => {
    clearFieldErrors(form);
    const name = form.querySelector("#name");
    const email = form.querySelector("#email");
    const password = form.querySelector("#password");
    const confirmPassword = form.querySelector("#confirm-password");
    let valid = true;

    if (name.value.trim().length < 2) {
      addFieldError(name, "Enter a name with at least 2 characters.");
      valid = false;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
      addFieldError(email, "Enter a valid email address.");
      valid = false;
    }
    if (password.value.length < 8) {
      addFieldError(password, "Password must be at least 8 characters.");
      valid = false;
    }
    if (password.value !== confirmPassword.value) {
      addFieldError(confirmPassword, "The passwords do not match.");
      valid = false;
    }
    if (!valid) event.preventDefault();
  });
};

const setupPasswordVisibility = () => {
  document.querySelectorAll(".toggle-password").forEach((toggle) => {
    toggle.addEventListener("click", () => {
      const password = toggle.closest(".input-wrapper").querySelector("input");
      const visible = password.type === "text";
      password.type = visible ? "password" : "text";
      toggle.querySelector("i").className = visible ? "fa-regular fa-eye" : "fa-regular fa-eye-slash";
      toggle.setAttribute("aria-label", visible ? "Show password" : "Hide password");
    });
  });
};

const setupRoomSearch = () => {
  const search = document.getElementById("room-search-input");
  const results = document.getElementById("room-search-results");
  const count = document.getElementById("room-search-count");
  if (!search || !results || !count) return;

  const cards = [...results.querySelectorAll(".room-search-card")];
  const emptyMessage = document.createElement("p");
  emptyMessage.className = "room-search-empty";
  emptyMessage.textContent = "No rooms match your search. Try another room name or building.";
  emptyMessage.hidden = true;
  results.append(emptyMessage);

  const filterRooms = () => {
    const query = search.value.trim().toLowerCase();
    let visibleCount = 0;
    cards.forEach((card) => {
      const matches = card.dataset.search.toLowerCase().includes(query);
      card.hidden = !matches;
      if (matches) visibleCount += 1;
    });
    count.textContent = `${visibleCount} ${visibleCount === 1 ? "room" : "rooms"} found`;
    emptyMessage.hidden = visibleCount > 0;
  };

  search.addEventListener("input", filterRooms);
  filterRooms();
};

const setupBooking = () => {
  const booking = document.querySelector("[data-booking-button]");
  if (!booking) return;

  booking.addEventListener("click", () => {
    alert("Room booking request has been submitted.");
  });
};

const setupProfileUpload = () => {
  const form = document.querySelector(".profile-upload-form");
  if (!form) return;

  const input = form.querySelector('input[type="file"]');
  const error = document.getElementById("profile-upload-error");
  const allowedTypes = ["image/jpeg", "image/png", "image/gif", "image/webp"];

  form.addEventListener("submit", (event) => {
    error.textContent = "";
    const file = input.files[0];
    if (!file) return;

    if (file.size > 2 * 1024 * 1024) {
      error.textContent = "The image must be no larger than 2 MB.";
      event.preventDefault();
    } else if (!allowedTypes.includes(file.type)) {
      error.textContent = "Choose a JPEG, PNG, GIF, or WebP image.";
      event.preventDefault();
    }
  });
};

setupLoginValidation();
setupRegistrationValidation();
setupPasswordVisibility();
setupRoomSearch();
setupBooking();
setupProfileUpload();
