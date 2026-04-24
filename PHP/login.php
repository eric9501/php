<?php

    $conn=mysqli_connect("120.105.96.90","immust","immustimmust","immust");
    $result=mysqli_query($conn,"select * from user");
    $login=false;
    while ($row=mysqli_fetch_array($result)){
        if (($_POST["id"]==$row["id"]) && ($_POST["pwd"]==$row["pwd"]))
            $login=true;
    }
    if ($login==true){
        session_start();
        $_SESSION["id"]=$_POST["id"];
        echo "登入成功";
        echo "<meta http-equiv=REFRESH content='0, bulletin.php'>";
    }
        
    else{
        print "帳號/密碼錯誤";
        echo "<meta http-equiv=REFRESH content='0, login.html'>";
    }
?>