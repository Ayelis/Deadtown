<?php
//-----------------------------------------------------
// require is similar to include, only better. require_once prevents duplicate inclusion for sensitive libraries.
// Keep track of session variables (Must be called before data is sent)
require_once('facebook.php'); // Initialize Facebook API functions and variables
require('system_sessionstart.php');
require_once('facebook_config.php'); // Initialize API keys, require remote login

// More Initializations
require('system_init.php'); // Initialize SQL access
$mapxsize=3;
$mapysize=3;
require('system_globals.php'); // Include global variables (permissions, delimiters, etc)
require('system_functions.php'); // Include functions used within the game
require('system_newuser.php'); // Handle New Users

//========================
// Webpage Start
//========================

//Header
echo "<!DOCTYPE HTML PUBLIC -//W3C//DTD HTML 4.01 Transitional//EN><html>";
echo "<head><title>DeadTown - The City</title><link rel=stylesheet href=zombie.css>";
echo '<meta property="og:title" content="DeadTown"/><meta property="og:site_name" content="DeadTown"/><meta property="og:image" content="http://photos-h.ak.fbcdn.net/photos-ak-sf2p/v27562/47/392475342215/app_1_392475342215_9148.gif"/>';

//Format
echo '</head><body bgcolor=#3b5998>';

if ($cookie && strlen($_SESSION['fid'])<1) {
    $_SESSION['fid']=$cookie['uid'];
} ?>

    <div id="fb-root"></div>
    <script src="http://connect.facebook.net/en_US/all.js"></script>
<?
require('system_session.php'); // Update Session Vars

?>

<script>
  FB.ui(
   {
     method: 'stream.publish',
     message: 'I could really use some more ammo! http://apps.facebook.com/deadtown'
                'attachment': {
                    'name': 'Shotgun Shells',
                    'caption': 'Out of Ammo!',
                    'description': ('Shotgun Shells'),
                    'href': 'http://apps.facebook.com/deadtown',
                    'media': [{'type': 'image', 'src': 'http://cursedtower.com/zombie/img/ShotgunShells.png', 'href': 'http://apps.facebook.com/deadtown'}]
   }
                'user_message_prompt': 'Share with your friends'
            },
            function(response) {
                if (response && response.post_id)
                {
                    console.log('Post published.');
                } 
                else
                {
                    console.log('Post not published.');
                }
            }
  );
</script>

<?php
//Format
echo "</body></html>";

?><font color="#3b5998">