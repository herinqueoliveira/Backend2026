<?php
echo"<pre>"; print_r($_POST); echo"</pre>";
$login=$_POST['login'];
$senha=$_POST['senha'];
echo "login: <b>$login</b><br>";
echo "senha: <b>$senha</b><hr>";