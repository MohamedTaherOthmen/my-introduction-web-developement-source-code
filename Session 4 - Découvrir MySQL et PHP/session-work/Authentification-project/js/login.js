let email = document.querySelector('#email');
let password = document.querySelector('#pass');
let form = document.querySelector('form');

function checkEmail(){
    if (!email.value){
        showError(email, "Enter your Email !!");
        return false;
    }
    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if (!emailRegex.test(email.value)){
        showError(email, "Check your Email !!");
        return false;
    }else{
        clearError(email);
        return true;
    }
}

function checkPassword(){
    if (!password.value){
        showError(password, "Enter your password !!");
        return false;
    }
    const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
    if (!passwordRegex.test(password.value)){
        showError(password, "Check your Password !!");
        return false;
    }else{
        clearError(password);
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
    return checkPassword() && checkPassword();
}

function setupValidateForm(){
    email.addEventListener("blur", checkEmail);
    password.addEventListener("input", checkPassword);
    
    form.addEventListener('submit', function(event){ 
        if (!validateForm()){
            event.preventDefault();  
        }
    });
}


document.addEventListener("DOMContentLoaded", setupValidateForm);