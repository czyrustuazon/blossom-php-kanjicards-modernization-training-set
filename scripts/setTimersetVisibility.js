var $isEasy = true;
var $intervalId = setInterval ("setIsEasyTimer()", 0);
var $recordedDate = Date.now();
var $interval = 999
var $totalSecs = 2;


function setIsEasyTimer()
{
	$passedTime = Date.now() - $recordedDate;
	$countDown = -$passedTime + $interval;
	$strCountDown = $countDown;
	
	if ($countDown < 100)
	{
		$strCountDown = "0" + $strCountDown;
	}
	if ($countDown < 10)
	{
		$strCountDown = "00" + $strCountDown;
	}
	if ($countDown <= 1)
	{
		$strCountDown = "000";
		$totalSecs--;
		$interval = $interval + 999;
	}
	
	if ($totalSecs == 0)
	{
		clearInterval ($intervalId);
		document.getElementById('easy').style.display = "none";
		$isEasy = false;
	}
	
	document.getElementById("timer").innerHTML = "0" + $totalSecs + ":" + $strCountDown;
}

function changedisplay(TR)
{
	if (document.getElementById(TR).style.display =="none") 
	{
		document.getElementById(TR).style.display = "inline";
	} 
	else 
	{
		document.getElementById(TR).style.display = "none";
		document.getElementById('hint').style.display = "inline";
		document.getElementById('passed').style.display = "inline";
		document.getElementById('failed').style.display = "inline";
		if($isEasy)
		{
			document.getElementById('easy').style.display = "inline";
		}
		document.getElementById('answer').style.display = "inline";
		clearInterval ($intervalId);
		
	}
}
function showHint(TR)
{
	if (document.getElementById(TR).style.display =="none") 
	{
		document.getElementById(TR).style.display = "inline";
	} 
	else 
	{
		document.getElementById(TR).style.display = "inline";
	}
}