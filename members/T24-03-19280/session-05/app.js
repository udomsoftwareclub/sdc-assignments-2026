const loginForm = document.getElementById("loginForm");
const emailInput = document.getElementById("email");
const passwordInput = document.getElementById("password");
const emailError = document.getElementById("emailError");
const passwordError = document.getElementById("passwordError");

const mealsContainer = document.getElementById("mealsContainer");
const mealSearchInput = document.getElementById("mealSearch");
const loadingMessage = document.getElementById("loadingMessage");
const errorMessage = document.getElementById("errorMessage");
const emptyMessage = document.getElementById("emptyMessage");
const retryButton = document.getElementById("retryButton");

const selectedMealElement = document.getElementById("selectedMeal");
const selectedPriceElement = document.getElementById("selectedPrice");

const orderForm = document.getElementById('orderForm');
const quantityInput = document.getElementById('quantity');
const roomInput = document.getElementById('room');
const quantityError = document.getElementById('quantityError');
const roomError = document.getElementById('roomError');

const confirmationSection = document.getElementById("confirmationSection");
const confirmedMeal = document.getElementById("confirmedMeal");
const confirmedQuantity = document.getElementById("confirmedQuantity");
const confirmedPrice = document.getElementById("confirmedPrice");
const confirmedTotal = document.getElementById("confirmedTotal");
const confirmedRoom = document.getElementById("confirmedRoom");

let meals = [];

const urlParams = new URLSearchParams(window.location.search);
const selectedMealId = urlParams.get("id");

async function loadMeals() {
    try {

        if (loadingMessage) {
            loadingMessage.hidden = false;
            errorMessage.hidden = true;
            retryButton.hidden = true;
        }

        const response = await fetch("data.json");

        if (!response.ok) {
            throw new Error("Failed to load meals");
        }

        const data = await response.json();
        meals = data.meals;

        if (mealsContainer) {
            displayMeals(meals);
            loadingMessage.hidden = true;
        }

        if (selectedMealElement && selectedPriceElement) {
            displaySelectedMeal();
        }

    } catch (error) {
        console.error(error);

        if (loadingMessage) {
            loadingMessage.hidden = true;
            errorMessage.hidden = false;
            retryButton.hidden = false;
        }

        if (selectedMealElement) {
            selectedMealElement.textContent = "Unable to load meal";
            selectedPriceElement.textContent = "-";
        }
    }
}

function displayMeals(mealsToDisplay) {

    mealsContainer.textContent = "";
    emptyMessage.hidden = mealsToDisplay.length > 0;
    mealsToDisplay.forEach(meal => {

        const mealCard = document.createElement("div");
        mealCard.classList.add("meal-card");

        const mealName = document.createElement("h3");
        mealName.textContent = meal.name;

        const mealPrice = document.createElement("p");
        mealPrice.textContent = "TZS " + meal.price;

        const orderButton = document.createElement("button");
        orderButton.type = "button";
        orderButton.classList.add("btn", "order-btn");
        orderButton.textContent = "Order Now";

        orderButton.addEventListener("click", () => {
            window.location.href = "order-confirmation.html?id=" + meal.id;
        });

        mealCard.appendChild(mealName);
        mealCard.appendChild(mealPrice);
        mealCard.appendChild(orderButton);

        mealsContainer.appendChild(mealCard);
    });
}


if (mealSearchInput) {

    mealSearchInput.addEventListener("input", () => {
        const searchTerm = mealSearchInput.value.toLowerCase();
        const filteredMeals = meals.filter(meal =>
            meal.name.toLowerCase().includes(searchTerm)
        );

        displayMeals(filteredMeals);
    });
}

if (retryButton) {

    retryButton.addEventListener("click", () => {
        loadMeals();
    });
}

function displaySelectedMeal() {

    const selectedMeal = meals.find(meal =>
        meal.id === Number(selectedMealId)
    );

    if (selectedMeal) {

        selectedMealElement.textContent = selectedMeal.name;
        selectedPriceElement.textContent = "TZS " + selectedMeal.price;

    } else {

        selectedMealElement.textContent = "Meal not found";
        selectedPriceElement.textContent = "-";
    }
}

loadMeals();

if (orderForm) {
    orderForm.addEventListener("submit", () => {

        preventDefault();

        let isValid = true;

        const quantity = Number(quantityInput.value);
        const room = roomInput.value.trim();

        if (quantityInput.value.trim() === "" || !Number.isInteger(quantity) || quantity < 1) {

            quantityError.textContent = "Please enter a valid quantity (at least 1).";
            quantityInput.style.borderColor = "red";

            isValid = false;

        } else {

            quantityError.textContent = "";
            quantityInput.style.borderColor = "";
        }

        if (room === "") {

            roomError.textContent = "Please enter your delivery room.";
            roomInput.style.borderColor = "red";

            isValid = false;

        } else {

            roomError.textContent = "";
            roomInput.style.borderColor = "";
        }

        if (isValid) {

            const selectedMeal = meals.find(meal =>
                meal.id === Number(selectedMealId)
            );

            if (!selectedMeal) {
                alert("Unable to find the selected meal. Please try again.");
                return;
            }

            const totalPrice = selectedMeal.price * quantity;

            confirmedMeal.textContent = selectedMeal.name;
            confirmedQuantity.textContent = quantity;
            confirmedPrice.textContent = "TZS " + selectedMeal.price;
            confirmedTotal.textContent = "TZS " + totalPrice;
            confirmedRoom.textContent = room;

            
            document.getElementById("orderSection").hidden = true;
            confirmationSection.hidden = false;
        }

    });

}

if (loginForm) {

    loginForm.addEventListener("submit", () => {

        preventDefault();
        let isValid = true;

        const email = emailInput.value.trim();
        const password = passwordInput.value.trim();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (email === "") {

            emailError.textContent = "Email is required.";
            emailInput.style.borderColor = "red";

            isValid = false;

        } else if (!emailPattern.test(email)) {

            emailError.textContent = "Please enter a valid email address.";
            emailInput.style.borderColor = "red";

            isValid = false;

        } else {

            emailError.textContent = "";
            emailInput.style.borderColor = "";
        }

        if (password === "") {

            passwordError.textContent = "Password is required.";
            passwordInput.style.borderColor = "red";

            isValid = false;

        } else if (password.length < 6) {

            passwordError.textContent = "Password must contain at least 6 characters.";
            passwordInput.style.borderColor = "red";

            isValid = false;

        } else {

            passwordError.textContent = "";
            passwordInput.style.borderColor = "";
        }

        if (isValid) {
            window.location.href = "dashboard.html";
        }

    });

}

if (emailInput) {
    emailInput.addEventListener("input", () => {
        emailError.textContent = "";
        emailInput.style.borderColor = "";
    });
}

if (passwordInput) {
    passwordInput.addEventListener("input", () => {
        passwordError.textContent = "";
        passwordInput.style.borderColor = "";
    });
}
