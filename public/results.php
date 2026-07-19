<?PHP
require_once("../class.irregular.locRoot");

session_start();

error_reporting(0); // Disable Error Reporting



if (empty($_SESSION['tokenResultsPage']))
{
	redirect_to("index.php");
}

$imgCheckSize = getimagesize("images/check.png");
$imgCheckSize[0] = $imgCheckSize[0] * .50;
$imgCheckSize[1] = $imgCheckSize[1] * .50;

$imgExSize = getimagesize("images/ex.png");
$imgExSize[0] = $imgExSize[0] * .50;
$imgExSize[1] = $imgExSize[1] * .50;

$strCheckSize = "width='{$imgCheckSize[0]}' height='{$imgCheckSize[1]}'";
$strExSize = "width='{$imgExSize[0]}' height='{$imgExSize[1]}'";

$docTitle = "Kanji Card Game V1.01";

$numRight = !empty($_SESSION['AnswerCorrect']) ? $database->numbersOnly($_SESSION['AnswerCorrect']) : 0;
$numWrong = !empty($_SESSION['AnswerWrong']) ? $database->numbersOnly($_SESSION['AnswerWrong']) : 0;

$numAverage = $numRight / ($numRight + $numWrong) * 100 . "."; // that priod is there so that even if the reulst isn't a decimal , strstr will still work
$numAverage = strstr($numAverage, '.', true);

$_SESSION = array();
session_unset(); 
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?PHP echo $docTitle; ?></title>

<style type="text/css">

#score
{
	font-size: 55px;
}

#percentage
{
	font-size: 75px;
}

</style>
</head>

<body>

<table cellspacing="0" cellpadding="4">
	<tr>
		<td colspan="4"><b>RESULTS</b></td>
	</tr>
	<tr>
		<td rowspan="3" style="color:white">Blank</td>
		<td width="<?PHP echo $imgCheckSize[0]; ?>" align="center"><img src ="images/check.png" <?PHP echo $strCheckSize; ?>/></td>
		<td id="score" align="center"><?PHP echo $numRight;?></td>
		<td rowspan="2" width="250" align="center" id="percentage"><?PHP echo $numAverage;?>%</td>
	</tr>
	<tr>
		<td><img src ="images/ex.png"/ <?PHP echo $strExSize; ?>></td>
		<td id="score"><?PHP echo $numWrong;?></td>
	</tr>
	<tr>
		<td colspan="3" style="color:white">History</td>
	</tr>
</table>
<a href="/">Return To Main Menu</a>
</body>
</html>
