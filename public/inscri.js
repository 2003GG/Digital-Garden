let btn_sing=document.querySelector("#sing_Btn");
let firstName=document.querySelector("#firstName");
let lastName=document.querySelector("#lastName");
let password=document.querySelector("#password");
let email=document.querySelector("#email");
let phoneNumber=document.querySelector("#phone");
let confirmePassword= document.querySelector("#confirmePassword");
let form = document.querySelector("#form_info");



function Events(){
btn_sing.addEventListener("click",sing);
}
function sing(e){
    e.preventDefault();
    if(validation()){
   form.submit();
    console.log("kolchi mezyan");
    console.log(e);
    }
    else{
        console.log("mochkil");
    }
}


function validation(){
let valid=true;
const NameRegex = /^[A-Z][a-z]+$/;
const phoneRegex = /^(06|07)\d{8}$/;
const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
const passwordRegex =  /^(?=.*[A-Za-z])(?=.*\d).{8,}$/;

if(NameRegex.test(firstName.value) && NameRegex.test(lastName.value)){
firstName.classList.replace("border-gray-200","border-green-300");
lastName.classList.replace("border-gray-200","border-green-300");
}
else{
    firstName.classList.replace("border-gray-200","border-red-300");
    lastName.classList.replace("border-gray-200","border-red-300");
      valid=false;

}
if(phoneRegex.test(phoneNumber.value)){
    phoneNumber.classList.replace("border-gray-200","border-green-300");
}
else{
    phoneNumber.classList.replace("border-gray-200","border-red-300");
          valid=false;


}
if(emailRegex.test(email.value)){
    email.classList.replace("border-gray-200","border-green-300");
}
else{
email.classList.replace("border-gray-200","border-red-300");
      valid=false;


}

if(passwordRegex.test(password.value)){
    password.classList.replace("border-gray-200","border-green-300");
}
else{
    password.classList.replace("border-gray-200","border-red-300");
        valid=false;

}
if(passwordRegex.test(confirmePassword.value)){
    password.classList.replace("border-gray-200","border-green-300");

}
else{
    password.classList.replace("border-gray-200","border-red-300");
         valid=false;

}
if (passwordRegex.test(confirmePassword.value) && confirmePassword.value === password.value) {
        confirmePassword.classList.replace("border-gray-200", "border-green-300");
    } else {
        confirmePassword.classList.replace("border-gray-200", "border-red-300");
        valid = false;
    }

return valid;
}
Events();