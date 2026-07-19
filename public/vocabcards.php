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

$kanjiCards->strTableName = 'vocabtable';
$kanjiStats->strTableName = 'vocabstats';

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
	$strJapanese = $_SESSION['kanji'][$_SESSION['position']]['japanese'];
	$strKana = $_SESSION['kanji'][$_SESSION['position']]['kana'];
	$strEnglish =  $_SESSION['kanji'][$_SESSION['position']]['english'];
	$strPhrases = $_SESSION['kanji'][$_SESSION['position']]['phrases'];
	$strPicCache = $_SESSION['kanji'][$_SESSION['position']]['picCache'];

	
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
	
	$_SESSION['kanjiStats'][$_SESSION['position']-1]['lastReviewDate'] =  "'". dbTimeFormat(). "'";
	$_SESSION['kanjiStats'][$_SESSION['position']-1]['user_id'] = 0;
	
	
	// Values for Vocab Table
	$_SESSION['vocabUpdate'][$_SESSION['position']-1]['id'] 		= "'".	$kanjiStats->cleanInput($_SESSION['kanji'][$_SESSION['position']-1]['id'], "ACCEPT_DYNAMIC") ."'";
	$_SESSION['vocabUpdate'][$_SESSION['position']-1]['japanese'] 	= "'".	$kanjiStats->cleanInput($_SESSION['kanji'][$_SESSION['position']-1]['japanese'], "ACCEPT_DYNAMIC") ."'";
	$_SESSION['vocabUpdate'][$_SESSION['position']-1]['romaji'] 	= "'".	$kanjiStats->cleanInput($_SESSION['kanji'][$_SESSION['position']-1]['romaji'], "ACCEPT_DYNAMIC") ."'";
	$_SESSION['vocabUpdate'][$_SESSION['position']-1]['kana'] 		= "'".	$kanjiStats->cleanInput($_SESSION['kanji'][$_SESSION['position']-1]['kana'], "ACCEPT_DYNAMIC") ."'";
	$_SESSION['vocabUpdate'][$_SESSION['position']-1]['english'] 	= "'".	$kanjiStats->cleanInput($_SESSION['kanji'][$_SESSION['position']-1]['english'], "ACCEPT_DYNAMIC") ."'";
	$_SESSION['vocabUpdate'][$_SESSION['position']-1]['class'] 		= "'".	$kanjiStats->cleanInput($_SESSION['kanji'][$_SESSION['position']-1]['class'], "ACCEPT_DYNAMIC") ."'";
	$_SESSION['vocabUpdate'][$_SESSION['position']-1]['phrases'] 	= "'".	$kanjiStats->cleanInput($_POST['hint'], "ACCEPT_DYNAMIC") ."'"; 
	$_SESSION['vocabUpdate'][$_SESSION['position']-1]['picCache'] 	= "' '";
	
	// Results.php
	$_SESSION['AnswerCorrect'] = $_SESSION['AnswerCorrect'] + $_SESSION['kanjiStats'][$_SESSION['position']-1]['passed'];
	$_SESSION['AnswerCorrect'] = $_SESSION['AnswerCorrect'] + $_SESSION['kanjiStats'][$_SESSION['position']-1]['easy'];
	$_SESSION['AnswerWrong'] = $_SESSION['AnswerWrong'] + $_SESSION['kanjiStats'][$_SESSION['position']-1]['failed'];
	
	if (count($_SESSION['kanji']) -1 >= $_SESSION['position'])
	{
		$strJapanese = $_SESSION['kanji'][$_SESSION['position']]['japanese'];
		$strKana = $_SESSION['kanji'][$_SESSION['position']]['kana'];
		$strEnglish =  $_SESSION['kanji'][$_SESSION['position']]['english'];
		$strPhrases = $_SESSION['kanji'][$_SESSION['position']]['phrases'];
		$strPicCache = $_SESSION['kanji'][$_SESSION['position']]['picCache'];
	}
	else
	{
		$kanjiStats->modifyDb($_SESSION['colList'], $_SESSION['kanjiStats'], true);
		$kanjiCards->modifyDb($_SESSION['kanjiColList'], $_SESSION['vocabUpdate'], true);
		$_SESSION['tokenResultsPage'] = true;	// creates a key allowing the user to view results.php
		redirect_to("results.php");
	}
	if (!empty($_POST['btnAction_x'])) // had to act the _x because php appends that to images
	{
		$kanjiStats->modifyDb($_SESSION['colList'], $_SESSION['kanjiStats'], true);
		$kanjiCards->modifyDb($_SESSION['kanjiColList'], $_SESSION['vocabUpdate'], true);
		$_SESSION['tokenResultsPage'] = true;	// creates a key allowing the user to view results.php
		redirect_to("results.php");
	}

}
// Temporary Omitted Part
//$fetchImg = $imageFetcher->fetchImage($_SESSION['kanji'][$_SESSION['position']]['id']); 	# returns ID 
//$imgViewer = "A_IMGVIEWER.php?image={$fetchImg}"											# Inserts ID
?>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?PHP echo $docTitle; ?></title>
<script src="../scripts/setTimersetVisibility.js"></script>
</head>

<body>

<form id="form2" name="submit" method="post" action="">

<table border="1" cellspacing="0" cellpadding="4" style="width: 950px;">
<tr><td colspan="2" align="center">
<!--	<img src="<?PHP echo $imgViewer ?>"/>
	<img src="images/question.gif" title="<?PHP echo $strEnglish; ?>"/> -->
	<?PHP echo ucfirst($strEnglish); ?>
	</td>
</tr>
<tr><td height="30" width="125"><?PHP echo $strPos+1; echo "/"; echo count($_SESSION['kanji']); ?></td><td width="125"><div id="timer" style="color:#777777">02:999</div></td></tr>
<tr>
	<td colspan="2" width="250" style="font-family: Hiragino Mincho Pro,ヒラギノ明朝 Pro W3,ＭＳ 明朝,ＭＳ Ｐ明朝,serif; 
													font-size: 90px; 
													color: black; height: 160px;" align="center">
                                                    <div style="display:none;" align="left" id="answer">
														<div style="font-size: 20px;" align="left">
														<?PHP echo $strJapanese; ?>	
														</div>
														<?PHP echo $strKana; ?>
													</div>&nbsp;</td></tr>


<tr><td colspan="2" height="100"><textarea style="display:none; width:900px; height:70px" id="hint" name='hint'>
<?PHP echo $strPhrases; ?>
</textarea>&nbsp;</td></tr>
<tr>
</tr>

<tr><td colspan="2" height="30" align="center">
	<input style="display:none; width:110px" type="submit" name="btnAction" id="easy" value="Easy" />
	<input style="display:none; width:110px" type="submit" name="btnAction" id="passed" value="Passed" />
	<input style="display:none; width:110px" type="submit" name="btnAction" id="failed" value="Failed" />  
  
<div id="intro">
  <input style="width:110px" type="button" name="actionHint" id="btnCheck" value="Check" onclick="changedisplay('intro')"/>  
  <input style="width:110px" type="button" name="actionHint" id="btnHint" value="Hint" onclick="showHint('hint')"/>  
</div>

</td></tr>
</table>
<INPUT TYPE="image" name="btnAction" SRC="images/quit.gif" HEIGHT="21" WIDTH="21" BORDER="0" ALT="Quit" value="Quit"> 
</form>
<?PHP echo $strOmit; ?>
</body>
</html>


<?php
/* OMIT PART
	This is will show everyhting
	used for Vocab Bubble App
*/
/*
for ($i = 0 ; $i <= count($_SESSION['kanji']) ; $i++)
{
	$japanese = str_replace (" ", "", $_SESSION['kanji'][$i]['japanese']);
	$kana = str_replace (" ", "", $_SESSION['kanji'][$i]['kana']);
	$english = $_SESSION['kanji'][$i]['english'];

	
	if($japanese == $kana)
	{
		echo $japanese.' - '.$english."<br/>";
	}
	else
	{
		echo $kana.' ['.$japanese.'] - '.$english."<br/>";
	}
	
}*/
?>