// Les variables :
let email = document.querySelector("#email");
let password = document.querySelector("#pass");
let form = document.querySelector(".login-form");

function showError(inputElt, message){
    const errorElement = document.createElement('div');
    errorElement.className = "error-message";
    errorElement.textContent = message;
    errorElement.style.color = "red";
    errorElement.style.fontSize = '0.5rem';
    errorElement.style.marginTop = '5px';

    clearError(inputElt);
    inputElt.insertAdjacentElement('afterend', errorElement);
    inputElt.style.borderColor = 'red';
}

function clearError(inputElement) {
    const errorElement = inputElement.nextElementSibling;
    if (errorElement && errorElement.className === 'error-message') {
        errorElement.remove();
    }
    inputElement.style.borderColor = '';
}


function verifEmail(){
    clearError(email);
    let emailValue = email.value;
    if (!emailValue){
        showError(email, "Le Champ email ne doit pas etre vide");
        return false;
    }
    if(emailValue.indexOf("@") == -1){
        showError(email, "@ non trouve !! corriger votre email");
        return false;
    }else{
        if (emailValue.indexOf(".") == -1){
            showError(email, ". non trouvée !! corriger votre email");
            return false;
        }else{
            if (emailValue.indexOf("@")>emailValue.indexOf(".")){
                showError(email, "@ doit etre avant le . !! corriger votre email");
                return false;
            }else{
                if(emailValue.indexOf("@") < 3){
                    showError(email, "votre email est abssent !! corriger votre email")
                    return false;
                }
            }
        }
    }
    clearError(email);
    return true;
}

function verifPassword(){
    return true;
}

function formCorrect(){
    return verifEmail() && verifPassword();
}

function setupValidation(){
    email.addEventListener("input", verifEmail);
    password.addEventListener("blur", verifPassword);

    form.addEventListener("submit", function(event){
        if(!formCorrect())
            event.preventDefault();
    });
}


document.addEventListener("DOMContentLoaded", setupValidation);