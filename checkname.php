<?php
//
//Zombies - An "Urban Dead"-like facebook meta-game.
//Copyright 2010, Cursed Tower Innovations
//Programmed by Brian Nelson, Steven Mattison
//

require('system_init.php'); // Initialize SQL access
require('system_functions.php'); // Include functions used within the game

//========================
// Webpage Start
//========================

//Header
echo "<!DOCTYPE HTML PUBLIC -//W3C//DTD HTML 4.01 Transitional//EN><html>";
echo "<head><title>Zombies - The City</title><link rel=stylesheet href=zombie.css><!--v13.43--></head>";

//Format
echo "<body bgcolor=#627AAD>";
if($name!=""){
  if(validName($name)){
    echo "Your player name can only contain letters, numbers, spaces and underscores.";
  }else if(checkName($name)){
    echo "Sorry, the name '".$name."' is already taken.<br>Suggestions: ".randomNames().".";
  }else{
    echo "Username '".$name."' is available!";
  }
}

echo "</body></html>";
?>