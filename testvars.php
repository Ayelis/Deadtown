<?php 
require_once('facebook.php'); // Initialize Facebook API functions and variables
require_once('facebook_config.php'); // Initialize API keys, require remote login
require('system_init.php'); // Initialize SQL access

include('zombiecss.php');
?>

<div class="gp"><h1>Test Variable</h1>

<font color=white>
<?php
  $target=Array('1008137126');
  $sql="select fid from Users where gender=''";
  $result = mysql_query($sql) or die("sf1:".mysql_error());
  while($row=mysql_fetch_array($result)){
    array_push($target, $row['fid']);
  }

//$target=$_SESSION['fid'];
$field_array = array('uid','first_name','last_name','locale','sex','profile_url');
$info = $facebook->api_client->users_getInfo($target,$field_array);

foreach ($info as $i){
  $sql="update Users set gender='".$i['sex']."', locale='".$i['locale']."', url='".$i['profile_url']."' where fid=".$i['uid']." limit 1";
  $result = mysql_query($sql) or die("sf1:".mysql_error());
  echo $i['first_name']." ".$i['last_name']." ok!<br>";
}

//echo "session = ".print_r($_SESSION);
//echo "<br><br>facebook = ".print_r($facebook);
?>

<br><br>Thank you, and have a nice day!</font><br><br>
</font>
<a href="index.php?fid=<?php echo $_GET['fid']; ?>" class="y">Back to DeadTown</a><br>
