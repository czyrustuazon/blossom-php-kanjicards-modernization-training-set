<?PHP	
require_once("../class.irregular.locRoot");

error_reporting(0); // Disable Error Reporting
//CURDATE()
session_start();
$docTitle = "Kanji Card Game V1.01";
$strKanji = '';
$strHint = '';

$_SESSION['position']++;	// Starts the position counter for going through the generated kanji cards stored inside _SESSION['Kanji']. Initialized at zero

$strOmit = (@$_SESSION['omit']) ? "Easy Exempted" : "";
$strPos = $_SESSION['position'];

if(!empty($_POST['actionConfirm']))
{
	$kanji = $kanjiCards->processLessons($_POST['chkLesson']);
	// Makes it possible to get the column list for kanjiStats later 
	$statisticsData = $kanjiStats->processLessons($_POST['chkLesson']); // in the class, the table name is different
																		// Gets the tableCols for the KanjiStats
	$preparedKanji = $kanjiStats->sortKanji($kanji['rowData'], $statisticsData['rowData']);
	
	$_SESSION['kanji'] = $preparedKanji['kanji'];	// Stored in a session for the user to see as they progressed
	$_SESSION['omit'] = $preparedKanji['omit'];		// Indicates whether or not the Kanjis marked as easy by the user is omitted from this session
	
	$_SESSION['colList'] = $statisticsData['colList'];	// Contains the list of columns from the statisticsTable
	$_SESSION['kanjiColList'] = $kanji['colList'];		// Contains the list of columns from the kanjiTable

	// These are the first things the user will see 
	$strKanji = $_SESSION['kanji'][$_SESSION['position']]['kanji'];
	$strKeyword = $_SESSION['kanji'][$_SESSION['position']]['keyword'];
	$strHint =  $_SESSION['kanji'][$_SESSION['position']]['hint'];
	
	$strOmit = (@$_SESSION['omit']) ? "Easy Exempted" : "";
	
//loop through aray until something is found
//if found thne get data 
//brocolli, bacon, eggs, coffee
	
}
if (!empty($_POST['btnAction']) || !empty($_POST['btnAction_x']))
{
	
	// -1 because counter at top advance per refersh
	// with this last value will not be recorded

	$_SESSION['kanjiStats'][$_SESSION['position']-1]['column_id'] = "'" . $_SESSION['kanji'][$_SESSION['position']-1]['column_id']. "'"; // THIS HAS TO BE FIRST NO MATTER WHAT
	$_SESSION['kanjiStats'][$_SESSION['position']-1]['id'] = $_SESSION['kanji'][$_SESSION['position']-1]['id'];
	$_SESSION['kanjiStats'][$_SESSION['position']-1]['passed'] = $_POST['btnAction'] == 'Passed' ? 1: 0; 
	$_SESSION['kanjiStats'][$_SESSION['position']-1]['failed'] = $_POST['btnAction'] == 'Failed' ? 1: 0; 
	$_SESSION['kanjiStats'][$_SESSION['position']-1]['easy'] = $_POST['btnAction'] == 'Easy' ? 1: 0; 
	$_SESSION['kanjiStats'][$_SESSION['position']-1]['hint'] = "'". $kanjiStats->cleanInput($_POST['hint'], "ACCEPT_DYNAMIC") ."'"; 
	$_SESSION['kanjiStats'][$_SESSION['position']-1]['lastReviewDate'] =  "'". dbTimeFormat(). "'";
	$_SESSION['kanjiStats'][$_SESSION['position']-1]['user_id'] = 0;
	
	// Results.php
	$_SESSION['AnswerCorrect'] = $_SESSION['AnswerCorrect'] + $_SESSION['kanjiStats'][$_SESSION['position']-1]['passed'];
	$_SESSION['AnswerCorrect'] = $_SESSION['AnswerCorrect'] + $_SESSION['kanjiStats'][$_SESSION['position']-1]['easy'];
	$_SESSION['AnswerWrong'] = $_SESSION['AnswerWrong'] + $_SESSION['kanjiStats'][$_SESSION['position']-1]['failed'];

	if (count($_SESSION['kanji']) -1 >= $_SESSION['position'])
	{

		$strKanji = $_SESSION['kanji'][$_SESSION['position']]['kanji'];
		$strKeyword = $_SESSION['kanji'][$_SESSION['position']]['keyword'];
		$strHint =  $_SESSION['kanji'][$_SESSION['position']]['hint'];
	}
	else
	{
		// Insert SQL statement
		$kanjiStats->modifyDb($_SESSION['colList'], $_SESSION['kanjiStats'], true);
		$_SESSION['tokenResultsPage'] = true;	// creates a key allowing the user to view results.php
		redirect_to("results.php");
	}
	if (!empty($_POST['btnAction_x'])) // had to act the _x because php appends that to images
	{
		$kanjiStats->modifyDb($_SESSION['colList'], $_SESSION['kanjiStats'], true);
		$_SESSION['tokenResultsPage'] = true;	// creates a key allowing the user to view results.php
		redirect_to("results.php");
	}

}



?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?PHP echo $docTitle; ?></title>
<script src="<?PHP echo "../scripts/setTimersetVisibility.js"?>"></script>
</head>

<body>
<form id="form2" name="submit" method="post" action="">

<table border="1" cellspacing="0" cellpadding="4" >
<tr><td width="70" height="67" rowspan="4" style="font-family: Hiragino Mincho Pro,ヒラギノ明朝 Pro W3,ＭＳ 明朝,ＭＳ Ｐ明朝,serif; 
													font-size: 60px; 
													color: black">
													<?PHP echo $strKanji; ?></td>
	<td height="30" width="180">
		<?PHP echo $strPos+1; echo "/"; echo count($_SESSION['kanji']); ?></td>
	<td width="80" ><div id="timer" style="color:#777777">02:999</div></td>
	<td valign="top" rowspan="5"><INPUT TYPE="image" name="btnAction" SRC="images/quit.gif" HEIGHT="21" WIDTH="21" BORDER="0" ALT="Quit" value="Quit">  </td>	</tr>
<tr>
	<td height="30" colspan="2"><?PHP echo $strOmit; ?>&nbsp;</td>
</tr>
<tr><td height="30" colspan="2"><textarea style="display:none; width:180px; height:14px" id="hint" name='hint'><?PHP echo $strHint; ?></textarea></td>
</tr>
<tr>
	<td height="30" colspan="2"><div style="display:none" id="answer"><?PHP echo ucfirst($strKeyword); ?></div></td>	
</tr>
<tr>

<td colspan="3" align="center">
	<input style="display:none; width:110px" type="submit" name="btnAction" id="easy" value="Easy" />
	<input style="display:none; width:110px" type="submit" name="btnAction" id="passed" value="Passed" />
	<input style="display:none; width:110px" type="submit" name="btnAction" id="failed" value="Failed" />  
  
<div id="intro">
  <input style="width:110px" type="button" name="actionHint" id="btnCheck" value="Check" onclick="changedisplay('intro')"/>  
  <input style="width:110px" type="button" name="actionHint" id="btnHint" value="Hint" onclick="showHint('hint')"/>  
</div>

</td></tr>
</table>


</form>

</body>
</html>