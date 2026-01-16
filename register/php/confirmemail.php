<?php
session_start();
require_once("../../db/databaseConnection.php");


$code=(($_GET['code']));
 
class User
{
    public $name;
    public $email;
    public $password;
    public $type;
    public $program;
 
    
}
 

if(checkExist($code,$conn)){
	
	$userDet = getTempData($code);
	$name = $userDet->name;
	$email = $userDet->email;
	$password = $userDet->password;
	$type = $userDet->type;
	$program = $userDet->program;
	
$save = "INSERT INTO usertbl(name,email,password,type,program)
VALUES
('$name','$email','$password','$type','$program')";
$success=mysqli_query($conn, $save);	
$_SESSION['username'] = $email;
addPath($email);

mysqli_query($conn, "DELETE  FROM verifytbl WHERE code='$code'");
//header("location: ../upload.html");
echo "success";

}else echo "Your code is already expired.";

function getTempData($code){
 $userDet = new User();
		
		$sql=mysqli_query($conn, "SELECT * FROM verifytbl WHERE code='$code' ");
		$row = mysqli_fetch_assoc($sql);

		 
		$name= $row['name'];
		$email= $row['email'];
		$password= $row['password'];
		$type= $row['type'];
		$program= $row['program'];
		$code= $row['code'];
	 
		
		$userDet->name = $name;
		$userDet->email = $email;
		$userDet->password = $password;
		$userDet->type = $type;
		$userDet->program = $program;
		$userDet->code = $code;
	 
		
		 return $userDet;
}




function checkExist($code,$conn){
	
$sql=mysqli_query($conn,"SELECT * FROM verifytbl WHERE code='$code' ");
$exist= mysqli_num_rows($sql);
if($exist>0)return true;
else return false;
}


function addPath($username){
$newfilepath = '../../uploads/'.$username."/";
if (!mkdir($newfilepath, 0755, true)) {
echo "Failed to create folders...";
}
}

?>
