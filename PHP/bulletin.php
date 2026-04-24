<a href=logout.php>[登出]</a><br>
<?php
    error_reporting(0);
    session_start();
    if ($_SESSION["id"]==NULL){
        echo "請先登入";
        echo "<meta http-equiv=REFRESH content='3, login.html'>";
    }
    else{
        echo "歡迎, ".$_SESSION["id"]." [<a href=user.php>管理使用者</a>] <br>";
        $conn=mysqli_connect("120.105.96.90","immust","immustimmust","immust");
        $result=mysqli_query($conn,"select * from bulletin");
        echo "<table border=1><tr><td>bid</td><td>布告類型<td></td>布告標題</td>
        <td>布告內容</td><td>發布時間</td></tr><tr>";
        while ($row=mysqli_fetch_array($result)){
            echo "<td>";
            echo $row["bid"]."</td><td>";
            echo $row["type"]."</td><td>";
            echo $row["title"]."</td><td>";
            echo $row["content"]."</td><td>";
            echo $row["time"]."</td></tr>";
        }
        echo "</table>";
    }
?>