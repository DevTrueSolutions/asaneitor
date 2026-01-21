<?php
// Configuración de Asana
$accessToken = '2/1210741144685151/1210741370681065:e60a9be54ce25588cf8c0d42bff30835'; 
$projectId = '1210741242931418'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recoger datos del formulario basados en los nombres de los inputs HTML
    $frm_name = isset($_POST['frm_name']) ? trim($_POST['frm_name']) : '';
    $frm_company = isset($_POST['frm_company']) ? trim($_POST['frm_company']) : '';
    $frm_email = isset($_POST['frm_email']) ? trim($_POST['frm_email']) : '';
    $frm_phone = isset($_POST['frm_phone']) ? trim($_POST['frm_phone']) : '';

    // Validar datos (Asegurarse de que no estén vacíos)
    if (empty($frm_name) || empty($frm_company) || empty($frm_email) || empty($frm_phone)) {
        die('Por favor completa todos los campos del formulario.');
    }

    // Crear la tarea en Asana
    $tareaCreada = crearTareaAsana($frm_name, $frm_company, $frm_email, $frm_phone, $projectId, $accessToken);

    if ($tareaCreada) {
        // Redirección a la página de agradecimiento
        header("Location: https://www.smart2click.com/thanks-you");
        exit();
    } else {
        echo 'Hubo un error al enviar tu mensaje a Asana. Por favor intenta nuevamente.';
    }
}

function crearTareaAsana($frm_name, $frm_company, $frm_email, $frm_phone, $projectId, $accessToken) {
    // GID de la sección "Formularios"
    $sectionGid = '1210741364677827'; 

    // Preparar los datos para Asana
    $data = [
        'data' => [
            'name' => "Nuevo contacto: $frm_name ($frm_company)",
            'notes' => "Nombre y Apellido: $frm_name\nEmpresa: $frm_company\nCorreo: $frm_email\nTeléfono: $frm_phone",
            'projects' => [$projectId],
            'memberships' => [
                [
                    'project' => $projectId,
                    'section' => $sectionGid
                ]
            ]
        ]
    ];

    $ch = curl_init('https://app.asana.com/api/1.0/tasks');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $accessToken
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return $httpCode === 201;
}
?>