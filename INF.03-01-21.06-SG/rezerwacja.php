<?php
    $baza = mysqli_connect('localhost','root','','baza');
    echo "Dodano rezerwację do bazy";
    $query = "insert into rezerwacje values (NULL,NULL,'{$_POST['data']}',{$_POST['ile-osob']},{$_POST['telefon']})";
    $result = mysqli_query($baza,$query);
    mysqli_close($baza);
?>