// Executing the functions
document.getElementById("btn__register").addEventListener("click", register);
document.getElementById("btn__login").addEventListener("click", login);
window.addEventListener("resize", widthPage);

// Declaration of the variables
var container_login_register = document.querySelector(".container__login-register");
var form_login = document.querySelector(".form__login");
var form_register = document.querySelector(".form__register");
var background_box_login = document.querySelector(".background__box-login");
var background_box_register = document.querySelector(".background__box-register");

// Function to resize the page
function widthPage(){
    if(window.innerWidth > 850){
        background_box_login.style.display = "block";
        background_box_register.style.display = "block";
    }else{
        background_box_register.style.display = "block";
        background_box_register.style.opacity = "1";
        background_box_login.style.display = "none";
        form_login.style.display = "block";
        form_register.style.display = "none";
        container_login_register.style.left = "0px";
    }
} 

// I use it to fix a bug
widthPage();

function login(){
    if(window.innerWidth > 850){
        // Once you click on login
        form_login.style.display = "block";
        container_login_register.style.left = "10px";
        form_register.style.display = "none";
        background_box_register.style.opacity = "1";
        background_box_login.style.opacity = "0";
    }else{
        /* This is for the responsive design */
        form_login.style.display = "block";
        container_login_register.style.left = "0px";
        form_register.style.display = "none";
        background_box_register.style.display = "block";
        background_box_login.style.display = "none";
    }
}; 

function register(){
    if(window.innerWidth > 850){
        // Once you click on register
        form_register.style.display = "block";
        container_login_register.style.left = "410px";
        form_login.style.display = "none";
        background_box_register.style.opacity = "0";
        background_box_login.style.opacity = "1";

    }else{
        /* This is for the responsive design */
        form_register.style.display = "block";
        container_login_register.style.left = "0px";
        form_login.style.display = "none";
        background_box_register.style.display = "none";
        background_box_login.style.display = "block";
        background_box_login.style.opacity = "1";
    }
}; 