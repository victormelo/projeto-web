<?php
include_once "auth.php";

iniciarSessao();
session_destroy();
redirecionar("index.php");
