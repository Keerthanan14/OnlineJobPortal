<?php

$db_server  = "localhost";
$db_user    = "root";
$db_paw     = "";
$db_name    = "jobportal";
$db_port    = "3307";
$db         =  "";


try{
   $db = mysqli_connect($db_server, 
                        $db_user, 
                        $db_paw,
                        $db_name,
                        $db_port);

   if($db){
    // echo "Connected Successfully";
   }
}
catch(mysqli_sql_exception ){
    echo "connection failed";
}
?>
