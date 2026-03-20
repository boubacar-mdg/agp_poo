<?PHP
require 'global.php';
$get = $_GET['get'];
$_SESSION['admin'] = $get;
header('Location: index');
