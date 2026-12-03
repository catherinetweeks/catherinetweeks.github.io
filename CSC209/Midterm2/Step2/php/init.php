<?php
function initUserFolders($usersFile,$allUsersFolder){
	$usersData = json_decode(file_get_contents($usersFile)); // convert json of user data into usable array
	foreach ($usersData as $index => $user) {
		$userPath = "../users/user" . $index + 1;
		$userFilePath = $userPath . "/user.html.php";
		$userContents = "";
		if (file_exists($userFilePath) == 1) { // check if directory already exists, if it does do nothing
			continue;
		}
		else {
			echo "created " . $userPath; // if directory doesn't already exist, make new directory
			mkdir($userPath);
		}
		
	}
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
