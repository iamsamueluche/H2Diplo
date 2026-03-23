<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brevity Anderson</title>
    <link rel="stylesheet" href="{{asset('pass.css')}}">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pinyon+Script&display=swap" rel="stylesheet">
    <?php
    function sentenceCase($string) { 
        $sentences = preg_split('/([.?!]+)/', $string, -1,PREG_SPLIT_NO_EMPTY|PREG_SPLIT_DELIM_CAPTURE); 
        $newString = ''; 
        foreach ($sentences as $key => $sentence) { 
            $newString .= ($key & 1) == 0? 
                ucfirst(strtolower(trim($sentence))) : 
                $sentence.' '; 
        } 
        return trim($newString); 
    }?>
    <!--<link href='https://fonts.googleapis.com/css?family=Dancing Script' rel='stylesheet'>-->
<style>
body {
    font-family: 'Pinyon Script', cursive;
    font-size: 22px;
}
</style>
</head>
<body>
    <!--<div class="pass-holder" style="margin,padding:-20;">-->
    <!--    <div style='width: 297mm;height: 210mm;background:  url("{{asset('NIES2022/certificate.jpeg')}}") no-repeat fixed center;'>-->
            
    <!--    </div>-->
    <!--</div>-->
<style>
    .fontcurlyname{
        font-size: 61px;
        text-transform: capitalize;
        font-family: 'Pinyon Script', cursive;
        text-align: center;
    }
    .parent-certify{
        background-repeat: no-repeat !important;
        background-position: center;
        background-size: contain !important;
        height: 210mm;
        width: 297mm;
        margin-bottom: 80px;
        position: relative;
        padding-top: 308px;
        background: url("{{asset('NIES2022/nix.png')}}");
    }
    .textbox{
        height: 100px;
        background: transparent;
        width: 600px;
        margin-left: 350px;
    }
    .bottom-box{
        height: 50px;
        width: 500px;
        margin-top: 188px;
        margin-left: 400px;
        display: flex;
    }
    .min_state{
        height: 65px;
        margin-left: 20px;
    }
    .min2_state{
        height: 70px;
        margin-top: -30px;
        margin-right: -45px;
    }
</style>
    
<div id="printpage" class="parent-certify">  
    <div style="fontcurlyparent">
        <div class="textbox">
            <h2 class="fontcurlyname">{{(sentenceCase($profile->lastname.' '.$profile->firstname))}}</h2>
        </div>
        <div class="bottom-box">
            <img class="min_state" src="{{asset('NIES2022/signature 1.png')}}"  />
            <img class="min2_state" src="{{asset('NIES2022/signature 2.png')}}"  />
        </div>
    </div>
</div>

<!--<a href="#" onclick="">Print</a>-->
<script>
function printdiv()
{
    //your print div data
    //alert(document.getElementById("printpage").innerHTML);
    var newstr=document.getElementById("printpage").innerHTML;

    var header='<header><div align="center"><h3 style="color:#EB5005"> Your Header </h3></div><br></header><hr><br>'

    // var footer ="Your Footer";

    //You can set height width over here
    var popupWin = window.open('', '_blank', 'width=1100,height=600');
    popupWin.document.open();
    popupWin.document.write('<html> <body onload="window.print()">'+ newstr + '</html>');
    // popupWin.document.write('<html> <body onload="window.print()">'+ newstr + '</html>' + footer);
    popupWin.document.close(); 
    return false;
}
</script>
<script src="{{asset('jquery.min.js')}}"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.5/jspdf.min.js"></script>
</body>
</html>



