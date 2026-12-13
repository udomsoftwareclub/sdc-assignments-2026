document.addEventListener("DOMContentLoaded", () => {

  // Form validation
  document.querySelectorAll("form").forEach(form => {
    form.addEventListener("submit", event => {
      event.preventDefault();

      let valid = true;

      form.querySelectorAll("input[required]").forEach(input => {
        let error = "";

        if (!input.value.trim()) {
          error = "This field is required";
        } else if (
          input.type === "email" &&
          !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value)
        ) {
          error = "Enter a valid email";
        } else if (
          input.type === "password" &&
          input.value.length < 6
        ) {
          error = "Password must be at least 6 characters";
        }

        const message = input.parentElement.querySelector(".error");

        if (message) message.textContent = error;
        input.style.borderColor = error ? "red" : "";

        if (error) valid = false;
      });

      if (valid && form.id === "loginForm") {
        window.location.href = "dashboard.html";
      }

      if (valid && form.id === "actionForm") {
        window.location.href = "dashboard.html";
      }
    });
  });

  // Load dashboard data
  const container = document.getElementById("cards");
  const search = document.getElementById("search");

  if (!container) return;

  let items = [];

  async function loadData() {
    container.textContent = "Loading...";

    try {
      const response = await fetch("data.json");

      if (!response.ok) throw new Error("Failed to load");

      items = await response.json();
      displayItems(items);

    } catch (error) {
      container.textContent = "Unable to load data.";

      const button = document.createElement("button");
      button.textContent = "Try again";
      button.onclick = loadData;
      container.appendChild(button);
    }
  }

  function displayItems(data) {
    container.replaceChildren();

    if (data.length === 0) {
      container.textContent = "No items found.";
      return;
    }

    data.forEach(item => {
      const card = document.createElement("div");
      const title = document.createElement("h3");
      const category = document.createElement("p");
      const status = document.createElement("p");

      title.textContent = item.title;
      category.textContent = "Category: " + item.category;
      status.textContent = "Status: " + item.status;

      card.append(title, category, status);
      container.appendChild(card);
    });
  }

  if (search) {
    search.addEventListener("input", () => {
      const term = search.value.toLowerCase();

      displayItems(items.filter(item =>
        item.title.toLowerCase().includes(term)
      ));
    });
  }

  loadData();
});