<?PHP
/*==========*\
|  Sécurité  |
\*==========*/

 // It's safe and sound (petit easter egg)
function sound($val, $type = 'SQL'){
	if($type == NULL) $type = 'SQL';
	if ($type == 'HTML')
	{
		return htmlentities($val);
	}
	else if ($type == 'SQL')
	{
		if (get_magic_quotes_gpc())
		$val = stripslashes($val);
		return $val;
	}
	return (false);
}

function safe($str){
	$str = sound(
		      htmlspecialchars(
						stripslashes(
							nl2br(
								trim($str)
							)
						)
					),'SQL');
	return $str;
}

// Protection contre les injections
$injection = 'INSERT|UNION|SELECT|NULL|COUNT|FROM|LIKE|DROP|TABLE|WHERE|COUNT|COLUMN|TABLES|INFORMATION_SCHEMA|OR';
foreach($_GET as $getSearchs){
$getSearch = explode(" ",$getSearchs);
foreach($getSearch as $k=>$v){
if(in_array(strtoupper(trim($v)),explode('|',$injection)))
{
exit;
}
}
}

function getLast($a){
	if(!empty($a) || !$a == ''){
		if(is_numeric($a)){
			$date = $a;
			$date_now = time();
			$difference = $date_now - $date;
			if($difference <= '59'){
				 $echo = "Payée il y a quelques secondes";
			 }elseif($difference <= '3599' && $difference >= '60'){
				  $min = date('i', $difference);
					if($min[0] == 0) {
						 $min = $min[1];
					  }
						if($min == 1) {
							 $min_str = 'minute';
						  }else {
								 $min_str = 'minutes';
							  }
								$echo = 'Payée il y a '.$min.' '.$min_str;
							}elseif($difference <= '82799' && $difference >= '3600'){
								$h = date('G', $difference);
								if($h == 1) {
									$h_str = 'heure';
								} else { $h_str = 'heures';
								}
								$echo = 'Payée il y a '.$h.' '.$h_str;
							}elseif($difference <= '518399' && $difference >= '82800'){
								$day = date('j', $difference);
								if($day == 1) {
									 $day_str = 'jour';
								  }else {
										$day_str = 'jours';
									 }
									 $echo = 'Payée il y a '.$day.' '.$day_str;
								 }elseif($difference <= '2678399' && $difference >= '518400'){
									 $week = floor(date('j', $difference) / 7).'ERROR!!!!';
									 if($week == 1) {
										 $week_str = 'semaine';
									  } else {
											$week_str = 'semaines';
										 }
										 $echo = 'Payée il y a '.floor($week).' '.$week_str;
									 } else {
										 $echo = 'Payée il y a '.date('n', $difference).' mois';
									 }
									 return $echo;
								    }else{
											return $a; }
										}else{
											return "Impossible de connaître le moment où ça a été posté.";
								    }
	}

function createPreview($text, $limit) {
	$text = preg_replace('/\[\/?(?:b|i|u|s|center|quote|url|ul|ol|list|li|\*|code|table|tr|th|td|youtube|gvideo|(?:(?:size|color|quote|name|url|img)[^\]]*))\]/', '', $text);

	if (strlen($text) > $limit) return substr($text, 0, $limit) . "...";
	return $text;
}
function Redi($url)
	{
		echo "<SCRIPT LANGUAGE=\"JavaScript\"> document.location.href=\"".$url."\" </SCRIPT>";
	}
?>
