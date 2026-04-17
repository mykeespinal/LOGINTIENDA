<?php

function verificarRol($roles){

if(!in_array($_SESSION['rol'],$roles)){
echo "Acceso no autorizado";
exit;
}

}