<?php
// test.php
$envPath = __DIR__ . '/.env';

echo "--- Diagnóstico de Entorno ---\n";
echo "Ruta del archivo: " . $envPath . "\n";
echo "Existe el archivo: " . (file_exists($envPath) ? 'SÍ' : 'NO') . "\n";
echo "Es legible: " . (is_readable($envPath) ? 'SÍ' : 'NO') . "\n";

$content = file_get_contents($envPath);
if (str_contains($content, 'GROQ_API_KEY')) {
    echo "Llave encontrada en el texto del .env: SÍ\n";
} else {
    echo "Llave encontrada en el texto del .env: NO\n";
}