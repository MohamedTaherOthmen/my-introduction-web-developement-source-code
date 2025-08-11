// variables :
let button = document.querySelector("#showCode");
let codeContainer = document.querySelector(".div1");
let input = document.querySelector(".name");

// functions : 
function showError(inputElt, message){
    const errorElement = document.createElement('div');
    errorElement.className = "error-message";
    errorElement.textContent = message;
    errorElement.style.color = "red";
    errorElement.style.fontSize = '0.5rem';
    errorElement.style.marginTop = '5px';

    clearError(inputElt);
    inputElt.insertAdjecentElement('afterend', errorElement);
    inputElt.style.borderColor = 'red';
}

function clearError(inputElt){
    const errorElement = inputElt.nextElementSibling;
    if (errorElement && clearError.className == "error-message"){
        errorElement.remove();
    }

    inputElt.style.borderColor = '';
}

// events : 
button.addEventListener("click", () => {
    button.style.color = "red";
    button.style.borderRadius = '4px';
    button.style.backgroundColor = "grey";
    codeContainer.innerHTML=`
        <h1>Taher Website</h1>
        <hr>
        <p>This Code was added from js to html</p>
    `;
});

input.addEventListener("blur", ()=>{
    let inputValue = input.value;
    if (inputValue == ''){
        showError(input, "Please enter you name");
    }else{
        clearError(input);
    }
});


function validateForm(){
    
}

document.addEventListener("DOMContentLoaded", validateForm);

