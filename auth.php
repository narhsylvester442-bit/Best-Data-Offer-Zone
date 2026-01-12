
<?php
session_start();
include "db.php";

if($_POST['action']=='signup'){
 $email=$_POST['email'];
 $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);
 $conn->query("INSERT INTO users(email,password,role,approved) VALUES('$email','$pass','agent',0)");
 echo "Pending approval";
}
if($_POST['action']=='login'){
 $r=$conn->query("SELECT * FROM users WHERE email='".$_POST['email']."'")->fetch_assoc();
 if(password_verify($_POST['password'],$r['password']) && $r['approved']==1){
  $_SESSION['uid']=$r['id'];
  echo $r['role'];
 } else echo "Denied";
}
?>
