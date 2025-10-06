<?php

require('system_sessionstart.php');//retrieve user-specific variables

require_once('facebook.php'); // Initialize Facebook API functions and variables
require_once('facebook_config.php'); // Initialize API keys, require remote login
require('system_init.php'); // Initialize SQL access
require('system_globals.php'); // Include global variables (permissions, delimiters, etc)

include("zombiecss.php");

echo "<div class=gp>";
echo "<h1>Daily Facebook Feed Item Requests</h1>";
?>
<br>
<a class=y href='index.php?beg=shells'>Ask Facebook for shotgun shells</a><br><br>
<a class=y href='index.php?beg=clip'>Ask Facebook for a revolver speed-loader</a><br><br>
<a class=y href='index.php?beg=needle'>Ask Facebook for a revival needle</a><br><br>
<a class=y href='index.php?beg=fak'>Ask Facebook for a first-aid kit</a><br><br>
<a class=y href='index.php?beg=can'>Ask Facebook for a 'Z-Tag' Spray Can</a><br><br>
<a class=y href='index.php?beg=brain'>Ask Facebook for Braaaains!</a><br><br>
<a class=y href='index.php?beg=coin'>Ask Facebook for ZomboCom Coins</a><br><br>
<br>These may each be clicked once per day, to request a different in-game item. Only five of each item may be obtained each day, per request, and requests time out after 24 hours. Once five of a certain item are sent in a day, or no more items can be carried, additional clicks will send one ZomboCom Coin each, up to five. When five ZomboCom Coins have been sent in a day, no more ZomboCom Coins may be obtained. After the first ZomboCom Coin is obtained each day, the game acts as though the user had requested a coin be sent even if it was a different item that queued the coin. Coins may be used inside ZomboCom Facilities, such as the Dwyer Mediation Center in Downtown Portland, to purchase various tactical in-game items such as; Any requestable item, beer, DNA scanners, GPS units, Flare guns, Energy Drinks, Cell Phones, and holiday items. These buttons can be found throughout the game, usually when you run out of items.<br>
<br>
<a class=y href='index.php'>Back to the city!</a>
</div>