<html>
<body bgcolor=pink text=brown>
<marquee><h1>匡時跳樓大拍賣會場</marquee>

<form action="" method="post">
    <p>一、拍賣品<br>
        LV   (38000元)<input type=checkbox name='lv' value=1>
        <img src=lv.jpg width=250>
        Cucci(28000元)<input type=checkbox name='cc' value=1>
        <img src=cc.jpg width=250> 
    <p>二、附件:吊飾 (100元) <img src=a.jpg width=150><br>
        <input type=radio name= "a" value="0" <label>0</label>
        <input type=radio name= "a" value="1" <label>1</label>
        <input type=radio name= "a" value="2" <label>2</label>
        <input type=radio name= "a" value="3" <label>3</label>
        <input type=radio name= "a" value="4" <label>4</label>
    <p> <input type="submit" value="點我送出" >
</form>

</body>
</html>

<?php
    error_reporting(0);
    $lv = $_POST['lv'];
    $cc = $_POST['cc'];
    $a  = $_POST['a'];
    $sum = 0;
   $lv = $_POST['lv'];
    $cc = $_POST['cc'];
    $a  = $_POST['a'];
    $sum = 0;
    if($lv) {echo " 您買了一個LV包包,恭喜! 恭喜!"; $sum+= 38000;}
    if($cc) {echo " 您買了一個Cucci包包,恭喜!";   $sum+= 28000;}
    if($a)  {echo " 您買了 $a 吊飾,恭喜 $a 點點!"; $sum+= $a*100; }
    if($lv || $cc) echo "總價= $sum, 從您的帳戶扣除, 謝謝光臨";
    else echo "最少要買一個包包喔";
?>