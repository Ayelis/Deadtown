<?php
define('FACEBOOK_APP_ID', 'ccfe87ae5147e49dc07f840dd3cd48a1');
define('FACEBOOK_SECRET', '58ae87b5a11266735c5e6ed70c6fb3d1');

require_once('facebook.php');
$facebook = new Facebook(FACEBOOK_APP_ID,FACEBOOK_SECRET);
$user = $facebook->get_canvas_user();
//$user = $facebook->require_add();
//$user = $facebook->require_login();
//$user = $facebook->api_client->users_getLoggedInUser();

//if($_GET['fb_sig_in_iframe']) $user = $facebook->require_login();//IFRAME
//else $user = $facebook->get_loggedin_user();//WEBSITE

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

?>
