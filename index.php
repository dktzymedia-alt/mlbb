<?php
function parseID($text){
    if(preg_match('/(\d+)[^\d]+(\d+)/',$text,$m)){
        return [$m[1],$m[2]];
    }
    return false;
}

function cekID($user,$zone){
    $url="https://api.duniagames.co.id/api/transaction/v1/top-up/inquiry/store?productId=1&itemId=2&catalogId=57&paymentId=352&gameId=$user&zoneId=$zone";

    $ch=curl_init();
    curl_setopt($ch,CURLOPT_URL,$url);
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
    curl_setopt($ch,CURLOPT_SSL_VERIFYPEER,false);
    curl_setopt($ch,CURLOPT_TIMEOUT,10);

    $res=curl_exec($ch);
    curl_close($ch);

    $json=json_decode($res,true);

    if(isset($json['data']['gameDetail']['userName'])){
        return $json['data']['gameDetail']['userName'];
    }

    return "Not Found";
}

$result="";

if(isset($_POST['check'])){
    $input=$_POST['ids'];

    $lines=explode("\n",$input);

    foreach($lines as $line){
        $p=parseID($line);
        if($p){
            $nick=cekID($p[0],$p[1]);
            $result .= "{$p[0]}({$p[1]}) → $nick <br>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>MetaGame Lab MLBB Checker</title>
<style>
body{
background:#020617;
font-family:Arial;
color:white;
padding:20px;
}
.box{
max-width:700px;
margin:auto;
background:#0f172a;
padding:20px;
border-radius:12px;
}
textarea{
width:100%;
height:150px;
padding:10px;
border-radius:8px;
border:none;
}
button{
width:100%;
padding:12px;
background:#3b82f6;
border:none;
color:white;
border-radius:8px;
margin-top:10px;
cursor:pointer;
}
.result{
margin-top:15px;
background:#020617;
padding:10px;
border-radius:8px;
}
</style>
</head>

<body>

<div class="box">
<h2>MetaGame Lab - MLBB Checker PRO</h2>

<form method="post">
<textarea name="ids" placeholder="12345678(1234)
87654321(4321)"></textarea>

<button name="check">CHECK ID</button>
</form>

<div class="result">
<?php echo $result; ?>
</div>

</div>

</body>
</html>
