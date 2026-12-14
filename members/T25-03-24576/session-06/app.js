  
document.addEventListener("DOMContentLoaded", () => {


    const loginForm = document.getElementById("loginForm");

    if (loginForm) {
        const email = document.getElementById("loginEmail");
        const password = document.getElementById("loginPassword");

        const emailError = document.getElementById("emailerror");
        const passwordError = document.getElementById("passworderror");

        loginForm.addEventListener("submit", (e) => {
            e.preventDefault();

            let valid = true;

            emailError.textContent = "";
            passwordError.textContent = "";

            email.classList.remove("form-border");
            password.classList.remove("form-border");

            if (email.value.trim() === "") {
                emailError.textContent = "Email is required";
                email.classList.add("form-border");
                valid = false;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
                emailError.textContent = "Enter a valid email address";
                email.classList.add("form-border");
                valid = false;
            }

            if (password.value.trim() === "") {
                passwordError.textContent = "Password is required";
                password.classList.add("form-border");
                valid = false;
            } else if (password.value.length < 6) {
                passwordError.textContent = "Password must be at least 6 characters";
                password.classList.add("form-border");
                valid = false;
            }

            if (valid) {
                loginForm.submit();
            }
        });

        email.addEventListener("input", () => {
            emailError.textContent = "";
            email.classList.remove("form-border");
        });

        password.addEventListener("input", () => {
            passwordError.textContent = "";
            password.classList.remove("form-border");
        });
    }

    const actionForm = document.getElementById("actionForm");

    if (actionForm) {
        const title = document.getElementById("actionTitle");
        const venue = document.getElementById("actionVenue");

        const titleError = document.getElementById("titleerror");
        const venueError = document.getElementById("venueerror");

        actionForm.addEventListener("submit", (e) => {
            e.preventDefault();

            let valid = true;

            titleError.textContent = "";
            venueError.textContent = "";

            title.classList.remove("form-border");
            venue.classList.remove("form-border");

            if (title.value.trim() === "") {
                titleError.textContent = "Club name is required";
                title.classList.add("form-border");
                valid = false;
            }

            if (venue.value.trim() === "") {
                venueError.textContent = "Description is required";
                venue.classList.add("form-border");
                valid = false;
            }

            if (valid) {
                actionForm.submit();
            }
        });

        title.addEventListener("input", () => {
            titleError.textContent = "";
            title.classList.remove("form-border");
        });

        venue.addEventListener("input", () => {
            venueError.textContent = "";
            venue.classList.remove("form-border");
        });
    }


    const clubList = document.getElementById("clubList");
    const status = document.getElementById("status");
    const retryButton = document.getElementById("retryButton");
    const searchInput = document.getElementById("searchInput");

    if (clubList && status && retryButton) {

        let allClubs = [];

        function renderClubs(clubs) {
            clubList.replaceChildren();

            if (clubs.length === 0) {
                status.textContent = "No clubs found.";
                return;
            }

            status.textContent = "";

            clubs.forEach((club) => {
                const card = document.createElement("div");
                card.className = "club-card";

                const icon = document.createElement("span");
                icon.textContent = club.icon;

                const name = document.createElement("h3");
                name.textContent = club.name;

                const description = document.createElement("p");
                description.textContent = club.description;

                const members = document.createElement("p");
                members.textContent = club.members + " Members";

                const link = document.createElement("a");
                link.textContent = "View Club";
                link.href = "action.php";

                card.append(icon, name, description, members, link);
                clubList.appendChild(card);
            });
        }

        async function loadClubs() {
            status.textContent = "Loading clubs...";
            retryButton.hidden = true;
            clubList.replaceChildren();

            try {
                const response = await fetch("data.json");

                if (!response.ok) {
                    throw new Error("Failed to load clubs");
                }

                allClubs = await response.json();

                renderClubs(allClubs);

            } catch (error) {
                status.textContent = "Unable to load clubs. Please try again.";
                retryButton.hidden = false;
            }
        }

        if (searchInput) {
            searchInput.addEventListener("input", () => {
                const searchValue = searchInput.value.toLowerCase().trim();

                const filteredClubs = allClubs.filter((club) =>
                    club.name.toLowerCase().includes(searchValue) ||
                    club.description.toLowerCase().includes(searchValue)
                );

                renderClubs(filteredClubs);
            });
        }

        retryButton.addEventListener("click", loadClubs);

        loadClubs();
    }

});
