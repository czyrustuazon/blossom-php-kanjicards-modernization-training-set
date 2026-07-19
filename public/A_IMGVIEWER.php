<?PHP
require_once("../class.irregular.locRoot");
// Check if they're logged in
// If image isn't found, then display something else

$img 		= $database->numbersLettersOnly ($_GET['image']);
$location 	= '../wordImages/';
$extension	= '.jpg';
$fullPath	= $location . $img . $extension;
//die($fullPath);
header 		('content-type: image/jpeg');
readfile	($fullPath);

?> 