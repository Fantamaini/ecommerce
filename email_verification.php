
<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if(!empty($_GET['code']) && isset($_GET['code']))
{
  $code=$_GET['code'];
  $sql="SELECT * FROM users WHERE activationcode=:code";
  $query=$dbh->prepare($sql);
  $query->bindParam(':code',$code,PDO::PARAM_STR);
  $query->execute();
  $results = $query -> fetchAll(PDO::FETCH_OBJ);
  if($query -> rowCount() > 0)
  {
    foreach($results as $row)
    { 
      $_SESSION['activatecode']=$row->activationcode;
      echo "<script type='text/javascript'> document.location = 'change_password.php'; </script>";
    }
  }else{
   echo '<script>alert("Something went wrong")</script>';
   exit();
 }
}else{
  echo '<script>alert("Wrong activation code")</script>';

}

?>