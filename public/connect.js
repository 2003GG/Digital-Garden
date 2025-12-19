let btnSing=document.querySelector("#sing_in");
let email=document.querySelector("#email");
let password=document.querySelector("#password");
let form =document.querySelector("#singInForm");

function Events(){
    btnSing.addEventListener("click",singIn);
}
function singIn(e){
  e.preventDefault();
    if(validation()){
    form.submit();
    console.log("kolchi mezyan");
  
    }
    else{
        console.log("mochkil");
        alert("the password or the email addres is incorrect");
    }
}


function validation(){
let valid=true;
const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
const passwordRegex = /^(?=.*[A-Za-z])(?=.*\d).{8,}$/;

if(emailRegex.test(email.value)){
    email.classList.replace("border-stroke","border-green-300");
}
else{
email.classList.replace("border-stroke","border-red-300");
      valid=false;
}
if(passwordRegex.test(password.value)){
    password.classList.replace("border-stroke","border-green-300");
}
else{
    password.classList.replace("border-stroke","border-red-300");
        valid=false;
}
return valid;
}
Events();