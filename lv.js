document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("loginForm");
    if(!form) return;

    const email = document.getElementById("email");
    const password = document.getElementById("password");
    const emailError = document.getElementById("emailError");
    const passwordError = document.getElementById("passwordError");
    const togglePassword = document.getElementById("togglePassword");

    // Password toggle
    if(togglePassword && password){
        togglePassword.addEventListener("click", () => {
            if(password.type==="password"){ password.type="text"; togglePassword.classList.replace("fa-eye","fa-eye-slash"); }
            else{ password.type="password"; togglePassword.classList.replace("fa-eye-slash","fa-eye"); }
        });
    }

    // Email validation
    function validateEmail(){
        const val = email.value.trim();
        if(val==="") return emailError.textContent="Email is required", false;
        if(!val.includes("@")) return emailError.textContent="Invalid email format", false;
        emailError.textContent="";
        return true;
    }

    // Password validation (simple)
    function validatePassword(){
        const val = password.value.trim();
        if(val==="") return passwordError.textContent="Password is required", false;
        if(val.length<6) return passwordError.textContent="Minimum 6 characters", false;
        passwordError.textContent="";
        return true;
    }

    // Real-time
    email.addEventListener("input", validateEmail);
    password.addEventListener("input", validatePassword);

    // Submit
    form.addEventListener("submit", function(e){
        if(!validateEmail() || !validatePassword()) e.preventDefault();
    });

});