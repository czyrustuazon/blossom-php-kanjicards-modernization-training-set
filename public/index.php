<?PHP 
require_once("../class.irregular.locRoot");
session_start();

$_SESSION = array(); // same as session_unset();
session_unset(); 
//session_destroy();

$_SESSION['position'] = -1;

$docTitle		= "Kanji Card Game V1.01";
$intTotalLessons = "56";
$arrLessonRange = $kanjiCards->lessonRange();


$intInterval 	= '50'; 
$intMin 		= 1;
$counter 		= 1;
$intMax 		= '';
$strChkBox 		= '';
	
while ($intMax < 1839)
{
	 $intMax = $intInterval * $counter;
	 $intMin = ($intMax - 50) + 1;
	 
	 if ($intMax > 1839)
	 {
		$intMax = 1839;
	 }
	 
	 $strChkBox .= "<input type='checkbox' name='chkLesson[{$counter}]' id='checkbox' value='".$intMin ."-" . $intMax."' /> Batch {$counter} <br/>
	 ";
	 $counter++;
}
	
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?PHP echo $docTitle; ?></title>
</head>

<body>
<h1><?PHP echo $docTitle; ?></h1>

<h2> Heisig Mode </h2>
Kanji First
<div style="border:solid 1px #000000; padding:4px; width:150px; height:200px; overflow:auto; ">
<form id="form1" name="form1" method="post" action="kanjicards.php">
<?PHP for ($i = 1; $i <= $intTotalLessons ; $i++) {?>
  <input type="checkbox" name="chkLesson[<?PHP echo $i; ?>]" id="checkbox" value="<?PHP echo $arrLessonRange[$i-1]; ?>" /> Lesson <?PHP echo $i; ?><br/>
<?PHP } ?>
</div> 
  <input type="submit" name="actionConfirm" id="button" value="Confirm" />
</form>

<br/><br/>
Word First
<div style="border:solid 1px #000000; padding:4px; width:150px; height:200px; overflow:auto; ">
<form id="form1" name="form1" method="post" action="wordcards.php">
<?PHP for ($i = 1; $i <= $intTotalLessons ; $i++) {?>
  <input type="checkbox" name="chkLesson[<?PHP echo $i; ?>]" id="checkbox" value="<?PHP echo $arrLessonRange[$i-1]; ?>" /> Lesson <?PHP echo $i; ?><br/>
<?PHP } ?>
</div> 
  <input type="submit" name="actionConfirm" id="button" value="Confirm" />
</form>

<hr/>

<h2> Vocabulary Mode </h2>
Word First
<div style="border:solid 1px #000000; padding:4px; width:150px; height:200px; overflow:auto; ">
<form id="form1" name="form1" method="post" action="vocabcards.php">
<?PHP echo $strChkBox; ?>
</div> 
  <input type="submit" name="actionConfirm" id="button" value="Confirm" />
</form>

<hr/>

<h2> Kana Mode </h2>
Syllable First
<div style="border:solid 1px #000000; padding:4px; width:150px; height:60px; overflow:auto; ">
<form id="form1" name="form1" method="post" action="kanawordcards.php">
<input type='checkbox' name='chkLesson[0]' id='checkbox' value='1-109' /> Hiragana<br/>
<input type='checkbox' name='chkLesson[1]' id='checkbox' value='110-217' /> Katakana<br/>
</div> 
  <input type="submit" name="actionConfirm" id="button" value="Confirm" />
</form>
</body>
</html>

