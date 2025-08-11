let nom = document.querySelector('#name');
let email = document.querySelector('#email');
let password = document.querySelector('#pass');
let confpassword = document.querySelector('#confirmpassword');
let form = document.querySelector('form');

function checkFullName(){
    const nameRegex = /^[A-Za-z\s'-]+$/;
    if (nom.value == ''){
        showError(nom, "enter your name");
        return false;
    }
    if (!nameRegex.test(nom.value)){
        return false;
    }else{
        clearError(nom);
        return true;
    }
}

function checkEmail(){
    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if (email.value == ''){
        showError(email, "enter your email");
        return false;
    }
    if (!emailRegex.test(email.value)){
        showError(email, "Check your Email !!");
        return false;
    }else{
        clearError(email);
        return true;
    }
}

function checkPassword(){
    const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
        if (password.value == ''){
        showError(password, "enter your password");
        return false;
    }
    if (!passwordRegex.test(password.value)){
        showError(password, "Check your Password !!");
        return false;
    }else{
        clearError(password);
        return true;
    }
}

function checkConfirmPassword(){
    if (confpassword.value == ''){
        showError(confpassword, "enter your password");
        return false;
    }
    if (password.value != confpassword.value ){
        showError(confpassword, "Confirm Password must match Password !!");
        return false;
    }else{
        clearError(confpassword);
        return true;
    }
}

// Function to display error messages
function showError(inputElement, message) {
    // Create a new div element for the error message
    const errorElement = document.createElement('div');
    // Set class name for styling
    errorElement.className = 'error-message';
    // Set the error message text
    errorElement.textContent = message;
    // Style the error message
    errorElement.style.color = 'red';
    errorElement.style.fontSize = '0.8rem';
    errorElement.style.marginTop = '5px';

    // Clear any existing error first
    clearError(inputElement);
    // Insert the error message after the input field
    inputElement.insertAdjacentElement('afterend', errorElement);
    // Highlight the input field with red border
    inputElement.style.borderColor = 'red';
}

// Function to clear error messages
function clearError(inputElement) {
    // Get the next sibling element (potential error message)
    const errorElement = inputElement.nextElementSibling;
    // Check if it's an error message element
    if (errorElement && errorElement.className === 'error-message') {
        // Remove the error message
        errorElement.remove();
    }
    // Reset the input field border color
    inputElement.style.borderColor = '';
}

function validateForm(){
    return checkFullName() && checkPassword() && checkPassword() && checkConfirmPassword();
}

function setupValidateForm(){
    email.addEventListener("blur", checkEmail);
    password.addEventListener("input", checkPassword);
    confpassword.addEventListener("input", checkConfirmPassword);
    nom.addEventListener("blur", checkFullName);

    form.addEventListener('submit', function(event){  
        if (!validateForm()){
           event.preventDefault();
        }
    });
}


document.addEventListener("DOMContentLoaded", setupValidateForm);