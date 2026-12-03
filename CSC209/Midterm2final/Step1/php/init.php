<?php
function initUserFolders($usersFile,$allUsersFolder){
	error_log("initUserFolders: YOU MUST IMPLEMENT THIS FUNCTION.");
}

function computeNrRegisteredUsers($usersFile){
	$usersData = json_decode(file_get_contents($usersFile)); //get raw json data as a string, decode the raw json string into an array
	return count($usersData); // get the length of the array
}

function computeNrUserFolders($allUsersFolder){
	error_log("computeNrUserFolders: YOU MUST IMPLEMENT THIS FUNCTION.");
	// STUB
	return 2;
}

?>
