const loadRooms = async () => {
  const response = await fetch("data.json");
  if (!response.ok) {
    throw new Error("Unable to load room data");
  }
  return response.json();
};

const renderPreview = (rooms) => {
  const preview = document.getElementById("room-preview");
  if (!preview) return;

  const footer = preview.querySelector(".preview-footer-link");
  rooms.slice(0, 3).forEach((room) => {
    const available = room.status === "Available";
    const row = document.createElement("a");
    row.href = `action.html?id=${encodeURIComponent(room.id)}`;
    row.className = "room-row";
    row.innerHTML = `
      <div class="room-info">
        <div class="room-icon ${available ? "free" : "occupied"}">
          <i class="fa-solid ${available ? "fa-door-open" : "fa-door-closed"}"></i>
        </div>
        <div>
          <h4>${room.name} — ${room.building}</h4>
          <span><i class="fa-solid fa-users"></i> Capacity: ${room.capacity} Seats</span>
        </div>
      </div>
      <span class="status-badge ${available ? "available" : "occupied"}">${room.status}</span>
    `;
    preview.insertBefore(row, footer);
  });
};

const renderRoomSearch = (rooms) => {
  const searchInput = document.getElementById("room-search-input");
  const results = document.getElementById("room-search-results");
  const count = document.getElementById("room-search-count");
  if (!searchInput || !results || !count) return;

  const showResults = () => {
    const query = searchInput.value.trim().toLowerCase();
    const filteredRooms = rooms.filter((room) =>
      [room.name, room.building, room.college, room.facilities, room.status, room.currentUse]
        .join(" ")
        .toLowerCase()
        .includes(query)
    );

    count.textContent = `${filteredRooms.length} ${filteredRooms.length === 1 ? "room" : "rooms"} found`;
    results.replaceChildren();

    if (filteredRooms.length === 0) {
      const emptyMessage = document.createElement("p");
      emptyMessage.className = "room-search-empty";
      emptyMessage.textContent = "No rooms match your search. Try another room name or building.";
      results.append(emptyMessage);
      return;
    }

    filteredRooms.forEach((room) => {
      const available = room.status === "Available";
      const card = document.createElement("a");
      card.className = "room-search-card";
      card.href = `action.html?id=${encodeURIComponent(room.id)}`;

      const info = document.createElement("div");
      info.className = "room-search-info";

      const title = document.createElement("h3");
      title.textContent = room.name;

      const location = document.createElement("p");
      location.textContent = `${room.building} · ${room.college}`;

      const details = document.createElement("p");
      details.textContent = `${room.capacity} seats · ${room.facilities}`;

      const status = document.createElement("span");
      status.className = `status-badge ${available ? "available" : "occupied"}`;
      status.textContent = room.status;

      info.append(title, location, details);
      card.append(info, status);
      results.append(card);
    });
  };

  searchInput.addEventListener("input", showResults);
  showResults();
};

const renderRoomDetails = (rooms) => {
  const roomName = document.getElementById("room-name");
  if (!roomName) return;

  const parameters = new URLSearchParams(window.location.search);
  const room = rooms.find((item) => item.id === parameters.get("id")) || rooms[0];

  roomName.textContent = room.name;
  document.querySelector(".college-tag").lastChild.textContent = ` ${room.college}`;
  document.getElementById("room-building").textContent = room.building;
  document.getElementById("room-capacity").textContent = `${room.capacity} seats`;
  document.getElementById("room-facilities").textContent = room.facilities;
  document.getElementById("room-use").textContent = room.currentUse;

  const status = document.getElementById("room-status");
  const available = room.status === "Available";
  status.className = `status ${available ? "available" : "occupied"}`;
  status.innerHTML = `<i class="fa-solid ${available ? "fa-circle-check" : "fa-circle-xmark"}"></i> STATUS: ${room.status.toUpperCase()}`;
};

const validateLogin = () => {
  const form = document.querySelector(".login-form");
  if (!form) return;

  form.addEventListener("submit", (event) => {
    event.preventDefault();
    const identifier = document.getElementById("identifier");
    const password = document.getElementById("password");
    const identifierValue = identifier.value.trim();
    let valid = true;

    document.querySelectorAll(".form-error").forEach((error) => error.remove());
    identifier.classList.remove("input-error");
    password.classList.remove("input-error");

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const registrationPattern = /^T\d{2}-\d{2}-\d{5}$/i;
    if (!emailPattern.test(identifierValue) && !registrationPattern.test(identifierValue)) {
      identifier.classList.add("input-error");
      identifier.insertAdjacentHTML("afterend", '<small class="form-error">Enter a valid UDOM email or registration number.</small>');
      valid = false;
    }

    if (password.value.length < 8) {
      password.classList.add("input-error");
      password.insertAdjacentHTML("afterend", '<small class="form-error">Password must be at least 8 characters.</small>');
      valid = false;
    }

    if (valid) {
      window.location.href = "../Session-05/dashboard.html";
    }
  });

  const toggle = document.querySelector(".toggle-password");
  if (toggle) {
    toggle.addEventListener("click", () => {
      const password = document.getElementById("password");
      const icon = toggle.querySelector("i");
      const visible = password.type === "text";
      password.type = visible ? "password" : "text";
      icon.className = visible ? "fa-regular fa-eye" : "fa-regular fa-eye-slash";
      toggle.setAttribute("aria-label", visible ? "Show password" : "Hide password");
    });
  }
};

const setupBooking = () => {
  const booking = document.querySelector(".action-buttons .btn:not(.btn-secondary)");
  if (!booking) return;

  booking.addEventListener("click", (event) => {
    event.preventDefault();
    alert("Room booking request has been submitted.");
  });
};

if (document.getElementById("room-preview") || document.getElementById("room-name")) {
  loadRooms()
    .then((rooms) => {
      renderPreview(rooms);
      renderRoomSearch(rooms);
      renderRoomDetails(rooms);
    })
    .catch(() => {
      const preview = document.getElementById("room-preview");
      if (preview) {
        const message = document.createElement("p");
        message.textContent = "Room data could not be loaded.";
        preview.prepend(message);
      }
    });
}

validateLogin();
setupBooking();
