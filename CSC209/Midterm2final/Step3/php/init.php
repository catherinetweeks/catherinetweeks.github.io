<?php
function initUserFolders($usersFile,$allUsersFolder){
	$usersData = json_decode(file_get_contents($usersFile)); // convert json of user data into usable array
	foreach ($usersData as $index => $user) {
		$userPath = "../users/user" . $index + 1;
		$userFilePath = $userPath . "/user.html.php";
		$userContents = "";
		if (file_exists($userPath) == 1) { // check if directory already exists, if it does do nothing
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
	$dirContents = scandir($allUsersFolder);
	// echo implode(" ", $dirContents);
	$userFolderCounter = 0; // create counter and set it to 0
	
	foreach ($dirContents as $dirContent) { // loop through each directory content
		$lowerString = strtolower($dirContent); // convert the name to lowercase for consistency
		if (str_contains($lowerString, "user") === true) { // check if it has "user" in it, meaning it's a user folder
			$userFolderCounter = $userFolderCounter + 1; // update counter
		} else {
			continue; // otherwise skip it
		}
	}
	return $userFolderCounter; // return final counter
}

?>