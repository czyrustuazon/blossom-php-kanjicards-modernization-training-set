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
$kanjiStats->strTableName = 'kanjiwordstats';

if(!empty($_POST['actionConfirm']))
{

	$kanji = $kanjiCards->processLessons($_POST['chkLesson']);
	// Makes it possible to get the column list for kanjiStats later 
	$statisticsData = $kanjiStats->processLessons($_POST['chkLesson']); // in the class, the table name is different
	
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

	$_SESSION['kanjiStats'][$_SESSION['position']-1]['column_id'] = "'" . $_SESSION['kanji'][$_SESSION['position']-1]['column_id']. "'"; // Column_id HAS TO BE FIRST NO MATTER WHAT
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

$strHistory = '';
// Output Kanji History
for ($i = $_SESSION['position']; $i >= 1; $i--)
{
	$strHistory .= "<div style='PADDING-BOTTOM: 5px; 
				PADDING-TOP: 5px; 
				PADDING-LEFT: 5px; 
				PADDING-RIGHT: 5px; 
				float: left;'>".
				$_SESSION['kanji'][$i-1]['kanji']. 
				"</div>";
}


?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?PHP echo $docTitle; ?></title>
<script src="../scripts/setTimersetVisibility.js"></script>
</head>

<body>




<table height="500px">
<tr>
	<td valign="top" width="600px">
		<form id="form2" name="submit" method="post" action="">
		<table border="1" cellspacing="0" cellpadding="4" style="width: 350px;">
			<tr>
				<td colspan="2" height="30" width="250" style="font-family: Hiragino Mincho Pro,ヒラギノ明朝 Pro W3,ＭＳ 明朝,ＭＳ Ｐ明朝,serif; 
														font-size: 90px; 
														color: black; height: 120px;" align='center' >
														<div style="display:none;" id="answer"><?PHP echo $strKanji; ?></div>
				</td>
			</tr>

			<tr>
				<td colspan="2" height="30">
					<div><?PHP echo ucfirst($strKeyword); ?></div>
				</td>
			</tr>

			<tr>
				<td height="30" width="125">
					<?PHP echo $strPos+1; echo "/"; echo count($_SESSION['kanji']); ?>
				</td>
				<td width="125">
					<div id="timer" style="color:#777777">02:999</div>
				</td>
			</tr>

			<tr>
				<td colspan="2" height="30"><textarea style="display:none; width:325px; height:14px" id="hint" name='hint'><?PHP echo $strHint; ?></textarea>
				</td>
			</tr>

			<tr>
				<td colspan="2" height="30" align="center">
					<input style="display:none; width:110px" type="submit" name="btnAction" id="easy" value="Easy" />
					<input style="display:none; width:110px" type="submit" name="btnAction" id="passed" value="Passed" />
					<input style="display:none; width:110px" type="submit" name="btnAction" id="failed" value="Failed" />  
	  
					<div id="intro">
						<input style="width:110px" type="button" name="actionHint" id="btnCheck" value="Check" onclick="changedisplay('intro')"/>  
						<input style="width:110px" type="button" name="actionHint" id="btnHint" value="Hint" onclick="showHint('hint')"/>  
					</div>
				</td>
			</tr>
		</table>
		<INPUT TYPE="image" name="btnAction" SRC="images/quit.gif" HEIGHT="21" WIDTH="21" BORDER="0" ALT="Quit" value="Quit"> 
		</form>
	<?PHP echo $strOmit; ?>
	
		
	</td>

	<td width="300px" valign="top">
		<?PHP echo $strHistory; ?>
	</td>
	
</tr>

</table>
</body>
</html>


<?php
/* OMIT PART
	This is will show everyhting
	used for Vocab Bubble App
*/

/*for ($i = 0 ; $i <= count($_SESSION['kanji']) ; $i++)
{
	$japanese = str_replace (" ", "", $_SESSION['kanji'][$i]['kanji']);
	$english = $_SESSION['kanji'][$i]['keyword'];

	echo $japanese.' - '.$english."<br/>";
	
}*/
?>