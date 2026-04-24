<?php
    session_start();
    unset($_SESSION["id"]); //清除session變數
    echo "登出成功";
    echo "<meta http-equiv=REFRESH content='3, login.html'>";
?>