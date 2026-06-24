<?php

try{
    $db = new mysqli("localhost","root","","student");
}
catch(\Throwable $th){
    $th->getMessage();
}


?>