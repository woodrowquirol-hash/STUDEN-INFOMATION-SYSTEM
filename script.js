// 1. Logout confirmation
function confirmLogout() {
    return confirm("Are you sure you want to logout?");
}

// 2. Delete confirmation
function confirmDelete() {
    return confirm("Are you sure you want to delete this student?");
}

// 3. Form validation for required fields
function validateForm(form) {
    let fields = form.querySelectorAll("input[required], select[required]");
    for (let i = 0; i < fields.length; i++) {
        if (fields[i].value.trim() === "") {
            alert("Please fill out all required fields.");
            return false;
        }
    }
    return true;
}

// 4. Auto-hide success/error messages
window.addEventListener("load", function () {
    let message = document.querySelector(".success, .error");
    if (message) {
        setTimeout(function () {
            message.style.display = "none";
        }, 3000);
    }
});

// 5. Toggle password visibility
function togglePassword(inputId) {
    let input = document.getElementById(inputId);
    if(input) {
        input.type = input.type === "password" ? "text" : "password";
    }
}

// 6. Table search (client-side)
function searchTable() {
    let input = document.getElementById("searchInput");
    if (!input) return;
    let filter = input.value.toLowerCase();
    let rows = document.querySelectorAll("table tbody tr");
    rows.forEach(function(row) {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
}



