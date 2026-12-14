 const MAX_FILE_BYTES = 2 * 1024 * 1024;
const ALLOWED_TYPES = ["jpg", "jpeg", "png", "webp", "pdf"];

function validEmail(email) {
    return email.includes("@") && email.includes(".");
}

function showErr(input, errEl, msg) {
    if (!input || !errEl) return;
    errEl.textContent = msg;
    input.style.border = "2px solid red";
}

function clearErr(input, errEl) {
    if (!input || !errEl) return;
    errEl.textContent = "";
    input.style.border = "";
}

const authForm = document.getElementById("authForm");
const nameInput = document.getElementById("nameInput");
const emailInput = document.getElementById("emailInput");
const passwordInput = document.getElementById("passwordInput");

const nameErr = document.getElementById("nameErr");
const emailErr = document.getElementById("emailErr");
const passwordErr = document.getElementById("passwordErr");

if (authForm && emailInput && passwordInput) {
    if (nameInput) {
        nameInput.addEventListener("input", function() {
            clearErr(nameInput, nameErr);
        });
    }

    emailInput.addEventListener("input", function() {
        clearErr(emailInput, emailErr);
    });

    passwordInput.addEventListener("input", function() {
        clearErr(passwordInput, passwordErr);
    });

    authForm.addEventListener("submit", function(e) {
        let ok = true;

        if (nameInput && nameInput.value.trim() === "") {
            showErr(nameInput, nameErr, "Full Name Required");
            ok = false;
        }

        const emailVal = emailInput.value.trim();
        if (emailVal === "") {
            showErr(emailInput, emailErr, "Email Required");
            ok = false;
        } else if (!validEmail(emailVal)) {
            showErr(emailInput, emailErr, "Enter Valid Email");
            ok = false;
        }

        const passVal = passwordInput.value;
        if (passVal === "") {
            showErr(passwordInput, passwordErr, "Password Required");
            ok = false;
        } else if (passVal.length < 6) {
            showErr(passwordInput, passwordErr, "Password Must be atleast 6 Characters");
            ok = false;
        }

        if (!ok) {
            e.preventDefault();
        }
    });
}

const clubForm = document.getElementById("clubForm");
const clubNameInput = document.getElementById("clubNameInput");
const clubDescInput = document.getElementById("clubDescInput");
const clubMembersInput = document.getElementById("clubMembersInput");
const attachmentInput = document.getElementById("attachmentInput");

const clubNameErr = document.getElementById("clubNameErr");
const clubDescErr = document.getElementById("clubDescErr");
const clubMembersErr = document.getElementById("clubMembersErr");
const fileErr = document.getElementById("fileErr");

function validateFile(fileInput) {
    if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
        clearErr(fileInput, fileErr);
        return true;
    }

    const file = fileInput.files[0];
    const parts = file.name.split(".");
    const ext = parts.length > 1 ? parts.pop().toLowerCase() : "";

    if (file.size > MAX_FILE_BYTES) {
        showErr(fileInput, fileErr, "File must be 2 MB or less");
        return false;
    }

    if (!ALLOWED_TYPES.includes(ext)) {
        showErr(fileInput, fileErr, "Only JPG, PNG, WEBP, or PDF allowed");
        return false;
    }

    clearErr(fileInput, fileErr);
    return true;
}

if (clubForm && clubNameInput && clubDescInput) {
    clubNameInput.addEventListener("input", function() {
        clearErr(clubNameInput, clubNameErr);
    });

    clubDescInput.addEventListener("input", function() {
        clearErr(clubDescInput, clubDescErr);
    });

    if (clubMembersInput) {
        clubMembersInput.addEventListener("input", function() {
            clearErr(clubMembersInput, clubMembersErr);
        });
    }

    if (attachmentInput) {
        attachmentInput.addEventListener("change", function() {
            validateFile(attachmentInput);
        });
    }

    clubForm.addEventListener("submit", function(e) {
        let ok = true;

        if (clubNameInput.value.trim() === "") {
            showErr(clubNameInput, clubNameErr, "Club Name Required");
            ok = false;
        }

        if (clubDescInput.value.trim() === "") {
            showErr(clubDescInput, clubDescErr, "Description Required");
            ok = false;
        }

        if (clubMembersInput) {
            const members = Number(clubMembersInput.value);
            if (!members || members < 1) {
                showErr(clubMembersInput, clubMembersErr, "Members must be at least 1");
                ok = false;
            }
        }

        if (attachmentInput && !validateFile(attachmentInput)) {
            ok = false;
        }

        if (!ok) {
            e.preventDefault();
        }
    });
}

const searchInput = document.getElementById("searchInput");

if (searchInput) {
    searchInput.addEventListener("input", function() {
        const q = searchInput.value.trim().toLowerCase();
        const cards = document.querySelectorAll(".club-card");
        let visibleCount = 0;

        cards.forEach(function(card) {
            const content = card.textContent.toLowerCase();
            const match = q === "" || content.includes(q);
            card.style.display = match ? "" : "none";
            if (match) {
                visibleCount++;
            }
        });

        let searchMsg = document.getElementById("searchEmptyMsg");
        if (!searchMsg) {
            searchMsg = document.createElement("p");
            searchMsg.id = "searchEmptyMsg";
            searchMsg.className = "status-text";
            const listContainer = document.querySelector(".available-clubs");
            if (listContainer) {
                listContainer.appendChild(searchMsg);
            }
        }

        if (cards.length > 0 && visibleCount === 0) {
            searchMsg.textContent = "No matching clubs for \"" + searchInput.value.trim() + "\".";
        } else {
            searchMsg.textContent = "";
        }
    });
}