<?php

define('FACEBOOK_APP_ID', 'ccfe87ae5147e49dc07f840dd3cd48a1');
define('FACEBOOK_SECRET', '58ae87b5a11266735c5e6ed70c6fb3d1');
define('COOKIEZ','true');
require_once('facebook.php');

$facebook = new Facebook(FACEBOOK_APP_ID,FACEBOOK_SECRET,COOKIEZ);

//$user = $facebook->require_login(); //does crazy redirect stuff in fullscreen mode! D:
$user = $facebook->api_client->user;

/*
function get_facebook_cookie($app_id, $application_secret) {
  $args = array();
  parse_str(trim($_COOKIE['fbs_' . $app_id], '\\"'), $args);
  ksort($args);
  $payload = '';
  foreach ($args as $key => $value) {
    if ($key != 'sig') {
      $payload .= $key . '=' . $value;
    }
  }
  if (md5($payload . $application_secret) != $args['sig']) {
    return null;
  }
  return $args;
}
$cookie = get_facebook_cookie(FACEBOOK_APP_ID, FACEBOOK_SECRET);
$user=$cookie['uid'];

//iFrame Cheats, for Opera, Safari, and INTERNET EXPLORER
if(strlen($user)<1) $user=$_REQUEST['fb_sig_user'];
if($_POST['fid']) $user=$_POST['fid'];
if(substr($_SERVER['QUERY_STRING'], 0, 18)=='fb_sig_in_iframe=1' && $_GET['fid'])
$user=$_GET['fid'];
*/

//Capture this damn thing immediately
session_start();
$_SESSION['fid']=$user;

?>
