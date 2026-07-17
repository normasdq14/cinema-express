<?php $mysqli = new mysqli("localhost", "root", "", "cinema_express"); $res = $mysqli->query("DESCRIBE movies"); echo json_encode($res->fetch_all(MYSQLI_ASSOC));
