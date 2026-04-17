function validarLogin(){

let correo=document.querySelector("input[name='correo']").value;
let pass=document.querySelector("input[name='password']").value;

if(correo=="" || pass==""){
alert("Campos obligatorios");
return false;
}

if(pass.length<6){
alert("La contraseña debe tener mínimo 6 caracteres");
return false;
}

return true;

}