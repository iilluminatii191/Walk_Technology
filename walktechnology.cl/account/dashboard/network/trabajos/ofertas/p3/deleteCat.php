<?php if (empty(@$_GET['mi']) OR empty(@$_GET['a']) OR empty(@$_GET['u'])){ exit(); }

$modulo[1]="accounts"; $modulo[2]="trabajos";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

$cleanId=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['mi'])));
$wk=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['a'])));
$acc=accId_BP(@$_GET['bus'], @$_GET['bridge']);

//VERIFICAR QUE EL TRABAJO CORRESPONDE A LA CUENTA
$g=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT empleador FROM trabajos WHERE tid='$wk'"));
if (empty($g)){
	exit('<script>alert("Ha ocurrido un error. Por favor intenta nuevamente más tarde.");</script>');
}

//ELIMINAR LA CATEGORIA SI ESTÁ OK
if (mysqli_query($alienBD, "DELETE FROM trab_categories WHERE reg_id='$cleanId' AND wid='$wk'")){
	echo '<script>killDiv("cat'.htmlspecialchars($_GET['u']).'", "categorias");</script>';
} else{
	exit('<script>alert("Ha ocurrido un error al intentar borrar la categoría seleccionada. Por favor intenta nuevamente más tarde.");</script>');
}
?>