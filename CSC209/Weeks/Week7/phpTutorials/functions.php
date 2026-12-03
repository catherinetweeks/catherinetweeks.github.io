// Get length
strlen($password);

// Replace text
str_replace("old", "new", $text);

// Split string into array
$words = explode(" ", $sentence);


strlen()	Returns string length	strlen("hello") → 5
strtolower()	Converts to lowercase	strtolower("HELLO") → hello
strtoupper()	Converts to uppercase	strtoupper("hello") → HELLO
ucfirst()	Capitalizes first character	ucfirst("hello") → Hello
ucwords()	Capitalizes each word	ucwords("hello world") → Hello World
trim()	Removes whitespace at beginning/end	trim(" hello ") → hello
str_replace()	Replaces text	str_replace("cat", "dog", $text)
strpos()	Finds position of substring	strpos("hello", "e") → 1
substr()	Extracts part of string	substr("hello", 1, 3) → ell
explode()	Splits string into array	explode(",", "a,b,c")
implode()	Joins array into string	implode(",", $array)
str_contains()	Checks if string contains text	str_contains("hello", "ell")

count()	Returns number of elements	count($array)
array_push()	Adds element to end	array_push($array, "new")
array_pop()	Removes last element	array_pop($array)
array_shift()	Removes first element	array_shift($array)
array_unshift()	Adds element to beginning	array_unshift($array, "new")
in_array()	Checks if value exists	in_array("apple", $array)
array_search()	Finds key of a value	array_search("apple", $array)
array_keys()	Returns all keys	array_keys($array)
array_values()	Returns all values	array_values($array)
sort()	Sorts ascending, resets keys	sort($array)
rsort()	Sorts descending, resets keys	rsort($array)
asort()	Sorts values, preserves keys	asort($array)
ksort()	Sorts by keys	ksort($array)
array_merge()	Combines arrays	array_merge($a, $b)
array_slice()	Extracts part of array	array_slice($array, 0, 3)
array_reverse()	Reverses array	array_reverse($array)
array_unique()	Removes duplicate values	array_unique($array)

file_get_contents()	Reads entire file	file_get_contents("users.json")
file_put_contents()	Writes to file	file_put_contents("users.json", $data)
json_decode()	Converts JSON into PHP data	json_decode($data, true)
json_encode()	Converts PHP data into JSON	json_encode($users, JSON_PRETTY_PRINT)
glob()	Finds files matching a pattern	glob("./images/*.jpeg")
basename()	Gets filename from path	basename($path)
is_file()	Checks if path is a file	is_file($path)
is_dir()	Checks if path is a directory	is_dir($path)
file_exists()	Checks whether file exists

htmlspecialchars()	Prevents HTML special characters from being interpreted as markup

header()	Sends HTTP headers / redirects	header("Location: index.php")
exit	Stops PHP execution	exit;
include	Includes another PHP file	include "functions.php";
require	Includes file (fails if missing)	require "functions.php";
unset()	Removes variable or array element	unset($array[0])
print_r()	Displays array contents	print_r($array)
var_dump()	Displays variable type and value	var_dump($array)
is_array()	Checks if variable is an array	is_array($data)
is_string()	Checks if variable is a string	is_string($name)
round()	Rounds a number	round(3.456, 2)
max()	Returns largest value	max($array)
min()	Returns smallest value	min($array)
rand()	Generates random number	rand(1, 10)