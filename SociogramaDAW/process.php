<?php
require_once 'includes/functions.php';
// 1) Aceptamos solo POST. Si no, volvemos al formulario.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
header('Location: index.php');
exit;
}
// 2) Recoger y limpiar lo mínimo (trim para quitar espacios)
$input = [
'nombre' => trim($_POST['nombre'] ?? ''),
'positivo' => trim($_POST['positivo'] ?? ''),
'negativo' => trim($_POST['negativo'] ?? ''),
'motivo' => trim($_POST['motivo'] ?? ''),
'email' => trim($_POST['email'] ?? ''),
'puesto' => trim($_POST['puesto'] ?? ''),
'departamento' => trim($_POST['departamento'] ?? ''),
'fortalezas' => trim($_POST['fortalezas'] ?? ''),
'debilidades' => trim($_POST['debilidades'] ?? ''),
'aficiones' => trim($_POST['aficiones'] ?? ''),
'estilo_comunicacion' => trim($_POST['estilo_comunicacion'] ?? ''),
'ambiente_trabajo' => trim($_POST['ambiente_trabajo'] ?? ''),
'horario_preferido' => trim($_POST['horario_preferido'] ?? ''),
'herramientas_favoritas' => trim($_POST['herramientas_favoritas'] ?? ''),
'motivacion' => trim($_POST['motivacion'] ?? ''),
'frustracion' => trim($_POST['frustracion'] ?? ''),
'tipo_proyecto_favorito' => trim($_POST['tipo_proyecto_favorito'] ?? ''),
'metas_corto_plazo' => trim($_POST['metas_corto_plazo'] ?? ''),
'metas_largo_plazo' => trim($_POST['metas_largo_plazo'] ?? ''),
'comentario_adicional' => trim($_POST['comentario_adicional'] ?? '')
];

// Guardar datos si no hay errores
// 3) Validar (muy básico)
$errors = [];
if (strlen($input['nombre']) < 3) {
$errors['nombre'] = 'El nombre debe tener al menos 3 caracteres.';
}
if ($input['positivo'] === '') {
$errors['positivo'] = 'Indica al menos una persona con la que te gusta trabajar.';
}
if ($input['negativo'] === '') {
$errors['negativo'] = 'Indica al menos una persona con la que prefieres no trabajar.';
}
if ($input['email'] === '' || !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
$errors['email'] = 'Introduce un correo electrónico válido.';
}
if ($input['puesto'] === '') {
$errors['puesto'] = 'Indica tu puesto de trabajo.';
}
if ($input['departamento'] === '') {
$errors['departamento'] = 'Indica tu departamento.';
}
if ($input['fortalezas'] === '') {
$errors['fortalezas'] = 'Indica al menos una fortaleza.';
}
if ($input['debilidades'] === '') {
$errors['debilidades'] = 'Indica al menos una debilidad.';
}


// 4) Si hay errores: rehidratar (volver a index con $old_field y $errors)
if ($errors) {
// IMPORTANTE: definimos $old_field y $errors antes de incluir index.php
$old_field = $input;
include 'includes/header.php';

}
// Reutilizamos el mismo index para no duplicar el formulario:
// truco simple: hacemos include del formulario “central”
// Si prefieres, puedes extraer el <form> a partials/form.php y requerirlo aquí.
?>
