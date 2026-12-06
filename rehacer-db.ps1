# Recrea la base de desarrollo de este proyecto. BORRA sus datos actuales
# (y las fotos de productos subidas en Docker).
# Ejecutar desde PowerShell: .\rehacer-db.ps1
[CmdletBinding()]
param()

# 'Continue': Docker escribe su progreso en stderr y Windows PowerShell 5.1 lo
# trataría como error con 'Stop'. Cada paso se comprueba con $LASTEXITCODE.
$ErrorActionPreference = 'Continue'
Push-Location -LiteralPath $PSScriptRoot
try {
    if (-not (Test-Path -LiteralPath (Join-Path $PSScriptRoot 'esquema_db.sql'))) {
        throw 'No se encuentra esquema_db.sql. No se ha modificado la base.'
    }

    # Comprobar Docker y Compose antes de detener servicios o borrar el volumen.
    & docker compose config --quiet
    if ($LASTEXITCODE -ne 0) { throw 'La configuracion de Docker Compose no es valida.' }
    & docker info --format '{{.ServerVersion}}'
    if ($LASTEXITCODE -ne 0) { throw 'No se puede acceder a Docker. Inicia Docker Desktop y vuelve a ejecutar el script.' }

    Write-Warning 'Se borraran todos los datos de la base Docker de este proyecto y se importara esquema_db.sql.'
    & docker compose down --volumes
    if ($LASTEXITCODE -ne 0) { throw 'No se pudo eliminar el volumen anterior.' }

    # MySQL importa el esquema montado al crear el volumen nuevo.
    & docker compose up -d --build --wait --wait-timeout 240
    if ($LASTEXITCODE -ne 0) {
        & docker compose logs --tail 80 db app
        throw 'La reconstruccion fallo. Revisa los errores anteriores.'
    }

    # Verificar las cuentas con el mismo password_verify que usa el login.
    $verify = @'
$db = new mysqli(getenv('database_default_hostname'), getenv('database_default_username'), getenv('database_default_password'), getenv('database_default_database'));
foreach (['admin' => 1, 'vale' => 2] as $user => $tipo) {
    $stmt = $db->prepare('SELECT password, estado_usuario, tipo FROM tbl_users WHERE username = ?');
    $stmt->bind_param('s', $user); $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row || !$row['estado_usuario'] || (int) $row['tipo'] !== $tipo || !password_verify('admin', $row['password'])) { fwrite(STDERR, "ERROR: la cuenta $user no es valida.\n"); exit(1); }
    echo "OK: $user activo (tipo $tipo) y password_verify(admin) correcto.\n";
}
'@
    # En base64 para que Windows PowerShell 5.1 no altere el codigo al enviarlo.
    $b64 = [Convert]::ToBase64String([Text.Encoding]::UTF8.GetBytes($verify))
    & docker compose exec -T app php -r "eval(base64_decode('$b64'));"
    if ($LASTEXITCODE -ne 0) { throw 'No se pudo verificar las cuentas iniciales.' }

    Write-Host 'Base reconstruida. Entra en /login con admin/admin (administrador) o vale/admin (cliente).' -ForegroundColor Green
    & docker compose port app 80
} finally {
    Pop-Location
}
