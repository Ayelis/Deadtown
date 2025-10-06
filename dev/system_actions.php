<?php

require('system_sessionstart.php'); //Get FB Session info
//$_SESSION['action']="";

require('system_actions_beg.php'); //Facebook Feed requests
require('system_actions_hurt.php'); //Attack/Newspaper People/Cade/Gens/Decor
require('system_actions_move.php'); //Parkour, Enter/Leave, Drag/Dump, Friends
require('system_actions_room.php'); //Fix, Drop, Search
require('system_actions_item.php'); //Use Items - Cache
require('system_actions_invite.php'); //Invite friends

//-----------------------------------------------
//Barricades
//-----------------------------------------------

require('system_actions_cade.php');

//You drag a desk towards the barricades, but the zombies lurch into your way.
//Dragging a filing cabinet past the zombies, you reinforce the barricade.

//-----------------------------------------------
//Queueing (Chat, Flare/Groan, Broadcast)
//-----------------------------------------------

require('system_actions_talk.php');

/*
5XP = FAK ./
1XP = Repaired Eq ./

1XP = dumped ./

1XP = 1HP attacked
10XP = completed
.5XP=1HP similar attacked
5XP = similar completed

    * DNA Extraction - players with the NecroTech Employment skill can use DNA extractors to send data on a zombie back to the NecroTech corporation for 4 XP. Each zombie can be "tagged" only once in calendar day (by UK time). Repeated attempts on zombies in a stack move down the stack with each attempt.
    * Revivification - a player with the Lab Experience skill who uses a revivification syringe on a zombie that does not have Brain Rot gains 10 XP.

    * Tagging - a player with the Tagging skill and a spray can can gain 2 XP for putting graffiti on Armories, Monuments and Police Departments and 1 XP for putting graffiti on Banks, Mansions, Power Stations and Schools.

    * Repairing Buildings - repairing a building that has been Ransacked will give 1 XP.

    * Reading - reading a book has a 10% chance of giving 1 XP through studying (2 XP for Scientist class players).

    * Destroying Barricades (zombies) - Removing a barricade level from a building will give zombies 1 point of XP per level removed. Survivors get no experience for removing barricades.
    * Ransacking Buildings (zombies) - Ransacking a building will give zombies 1 XP.
    * Equipment Destruction (zombies) - Destroying a generator or radio transmitter will give zombies 5 XP.
    * Decoration Destruction - When a building is ransacked, zombies can destroy a single decoration for 1AP and 1XP. Only one item is destroyed at a time, and survivors cannot destroy the decorations. 
------------------------------------------
Generator: In a hospital or fort infirmary, allows use of the Surgery skill.

Generator: Allows for Radio Transmitters to be used.

Generator: In a building with a mobile phone mast, allows mobile phones to function in that suburb.

Generator: The presence of a generator changes the external and internal descriptions of some building types (such as movie theatres and nightclubs) to indicate power is on.

Generator: NecroNet Access actions, such as NecroNet scans, manufacture of syringes and revivification of Brain-Rotted zombies, are possible in ruined but powered NecroTech buildings. 

Generator: Dark buildings. If no generator is present in a potentially dark building type, several effects take place which can only be negated by the installation of a fuelled generator. Please refer to the article on dark buildings for more information. 
*/

?>