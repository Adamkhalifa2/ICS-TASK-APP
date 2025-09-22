// Password validation functions for ICS Task App

export function confirmPassword(passwordId, confirmPasswordId) {
    const password = document.getElementById(passwordId).value;
    const confirmPassword = document.getElementById(confirmPasswordId).value;

    if (password !== confirmPassword) {
        alert("Error! Passwords do not match.");
        return false;
    } else {
        return true;
    }
}

// Additional validation functions that work well with your existing code
export function validatePasswordStrength(password) {
    // Basic password strength - at least 8 characters for assignment
    if (password.length < 8) {
        alert("Password must be at least 8 characters long.");
        return false;
    }
    return true;
}

export function validateEmail(email) {
    // Simple email validation for client-side
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
        alert("Please enter a valid email address.");
        return false;
    }
    return true;
}

export function validateName(name) {
    // Basic name validation
    if (name.trim().length < 2) {
        alert("Name must be at least 2 characters long.");
        return false;
    }
    return true;
}

// Complete form validation for signup
export function validateSignupForm() {
    const firstname = document.getElementById('firstname').value;
    const lastname = document.getElementById('lastname').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    // Validate all fields
    if (!validateName(firstname)) return false;
    if (!validateName(lastname)) return false;
    if (!validateEmail(email)) return false;
    if (!validatePasswordStrength(password)) return false;
    if (!confirmPassword('password', 'confirmPassword')) return false;

    return true;
}
