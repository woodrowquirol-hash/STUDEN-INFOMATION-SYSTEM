document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("registrationForm");
    if (!form) return;

    const fields = [
        "student_number",
        "last_name",
        "first_name",
        "middle_initial",
        "contact_number",
        "address",
        "guardian_name",
        "guardian_contact",
        "gender",
        "birthdate",
        "department",
        "course",
        "year_level",
        "section",
        "student_status",
        "email",
        "password",
        "confirm_password"
    ];

    function getValue(name) {
        const el = document.querySelector(`[name="${name}"]`);
        return el ? el.value.trim() : "";
    }

    function showError(name, message) {
        let error = document.getElementById(name + "Error");

        if (!error) {
            const input = document.querySelector(`[name="${name}"]`);
            if (input) {
                error = document.createElement("p");
                error.id = name + "Error";
                error.className = "error";
                input.insertAdjacentElement("afterend", error);
            }
        }

        if (error) error.textContent = message;
    }

    function clearError(name) {
        const error = document.getElementById(name + "Error");
        if (error) error.textContent = "";
    }

    function validateField(name) {
        const value = getValue(name);

        const required = [
            "student_number",
            "last_name",
            "first_name",
            "contact_number",
            "address",
            "guardian_name",
            "guardian_contact",
            "department",
            "course",
            "section"
        ];

        // REQUIRED
        if (required.includes(name) && value === "") {
            showError(name, "This field is required");
            return false;
        }

        // STUDENT NUMBER (3 VALIDATIONS)
        if (name === "student_number") {

            // Numbers only
            if (!/^[0-9]+$/.test(value)) {
                showError(name, "Numbers only");
                return false;
            }

            // Exactly 7 digits
            if (value.length !== 7) {
                showError(name, "Must be exactly 7 digits");
                return false;
            }
        }

        // MIDDLE INITIAL
        if (name === "middle_initial") {
            if (value !== "" && value.length > 1) {
                showError(name, "Only 1 character allowed");
                return false;
            }
        }

        // CONTACT NUMBERS
        if (name === "contact_number" || name === "guardian_contact") {
            if (!/^[0-9]+$/.test(value)) {
                showError(name, "Numbers only");
                return false;
            }
        }

        // SELECT FIELDS
        if (["gender", "year_level", "student_status"].includes(name)) {
            if (value === "") {
                showError(name, "Please select an option");
                return false;
            }
        }

        // BIRTHDATE
        if (name === "birthdate" && value === "") {
            showError(name, "Birthdate is required");
            return false;
        }

        // EMAIL
        if (name === "email") {
            if (value === "") {
                showError(name, "Email is required");
                return false;
            }
            if (!value.includes("@")) {
                showError(name, "Invalid email");
                return false;
            }
        }

        // PASSWORD
        if (name === "password") {
            if (value === "") {
                showError(name, "Password is required");
                return false;
            }
            if (value.length < 6) {
                showError(name, "Minimum 6 characters");
                return false;
            }
            if (!/[A-Z]/.test(value)) {
                showError(name, "Must include uppercase");
                return false;
            }
            if (!/[a-z]/.test(value)) {
                showError(name, "Must include lowercase");
                return false;
            }
            if (!/[0-9]/.test(value)) {
                showError(name, "Must include number");
                return false;
            }
        }

        // CONFIRM PASSWORD
        if (name === "confirm_password") {
            const pass = getValue("password");

            if (value === "") {
                showError(name, "Confirm your password");
                return false;
            }

            if (value !== pass) {
                showError(name, "Passwords do not match");
                return false;
            }
        }

        clearError(name);
        return true;
    }

    // REAL-TIME VALIDATION
    fields.forEach(name => {
        const input = document.querySelector(`[name="${name}"]`);
        if (input) {
            input.addEventListener("input", () => validateField(name));
        }
    });

    // LIMIT STUDENT NUMBER TO 7 DIGITS (LIVE FIX)
    const studentInput = document.querySelector('[name="student_number"]');
    if (studentInput) {
        studentInput.addEventListener("input", function () {
            this.value = this.value.replace(/\D/g, "").slice(0, 7);
        });
    }

    // SUBMIT VALIDATION
    form.addEventListener("submit", function (e) {
        let valid = true;

        fields.forEach(name => {
            if (!validateField(name)) valid = false;
        });

        if (!valid) e.preventDefault();
    });

});