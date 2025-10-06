<?php

//Different servers may require different methods of starting and keeping session data...
$method=2;
switch($method){

  case 1:
   // sync Facebook sessions with game sessions
   session_id($facebook->api_client->session_key);
   session_start();
  break;

  case 2:
   // sync Facebook sessions with game sessions, accounting for possible abnormal characters
   session_id(preg_replace("/[^A-Za-z0-9-]/","",$facebook->api_client->session_key));
   session_start();
  break;

  default:
   // persistant data or some such
   $API_KEY = 'ccfe87ae5147e49dc07f840dd3cd48a1';
   $prefix = ($_REQUEST['fb_sig_user']) ? 'fb_sig' : $API_KEY;
   if( isset($_REQUEST[$prefix.'_session_key']) ){
      session_name( $_REQUEST[$prefix.'_session_key'] );
      session_start();
      $_SESSION['fb_user']        = $_REQUEST[$prefix.'_user'];
      $_SESSION['fb_session_key'] = $_REQUEST[$prefix.'_session_key'];
      $_SESSION['fb_expires']     = $_REQUEST[$prefix.'_expires'];
      $_SESSION['fb_in_canvas']   = $_REQUEST[$prefix.'_in_canvas'];
      $_SESSION['fb_time']        = $_REQUEST[$prefix.'_time'];
      $_SESSION['fb_profile_update_time'] = $_REQUEST[$prefix.'_profile_update_time'];
      $_SESSION['fb_api_key']     = $_REQUEST[$prefix.'_api_key'];
   } else {
      // Just so there *is* a session for times when there is no fb session
      session_start();
   }
}//switch
?>