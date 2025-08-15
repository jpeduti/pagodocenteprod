<?php
echo "<pre>";

// Verificar si la clase ZipArchive existe
if (!class_exists('ZipArchive')) {
    echo "La clase ZipArchive no está disponible. Verifica que la extensión esté habilitada.\n";
    exit;
}

// Crear una instancia
$zip = new ZipArchive();

// Crear un archivo ZIP temporal
$filename = sys_get_temp_dir() . "/test_ziparchive.zip";

if ($zip->open($filename, ZipArchive::CREATE) !== TRUE) {
    echo "No se pudo crear el archivo ZIP.\n";
    exit;
}

// Agregar un archivo de prueba
$zip->addFromString("archivo_prueba.txt", "Contenido de prueba para ZipArchive.");
$zip->close();

// Verificar si el archivo fue creado
if (file_exists($filename)) {
    echo "ZipArchive está funcionando correctamente. Archivo creado en: $filename\n";
    // Opcional: eliminar el archivo temporal
    unlink($filename);
} else {
    echo "ZipArchive no pudo crear el archivo ZIP.\n";
}

echo "</pre>";
?>

