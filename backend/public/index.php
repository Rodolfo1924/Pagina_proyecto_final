<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type");

// --- CONFIGURACIÓN DE LA BD (Render → Environment Variables) ---
$host = getenv("DB_HOST");
$user = getenv("DB_USER");
$pass = getenv("DB_PASS");
$db   = getenv("DB_NAME");

// --- CONECTAR A LA BD ---
$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_errno) {
    echo json_encode([
        "ok" => false,
        "error" => "Error al conectar a la BD: " . $mysqli->connect_error
    ]);
    exit;
}

// --- ENRUTAMIENTO SIMPLE ---
// Acción: ?action=loquesea
$action = $_GET["action"] ?? "home";

// =======================
//   ENDPOINT: HOME
// =======================
if ($action === "home") {
    echo json_encode([
        "ok" => true,
        "message" => "API de Fotógrafos funcionando"
    ]);
    exit;
}

// =======================
//   ENDPOINT: LISTAR FOTÓGRAFOS
//   GET /index.php?action=fotografos
// =======================
if ($action === "fotografos") {
    $result = $mysqli->query("SELECT id, nombre, especialidad, ciudad FROM fotografo");

    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }

    echo json_encode([
        "ok" => true,
        "fotografos" => $rows
    ]);
    exit;
}

// =======================
//   ENDPOINT: LISTAR GALERÍAS POR FOTÓGRAFO
//   GET /index.php?action=galeria&id=1
// =======================
if ($action === "galeria") {
    $id = intval($_GET["id"] ?? 0);

    if ($id <= 0) {
        echo json_encode(["ok" => false, "error" => "ID inválido"]);
        exit;
    }

    $stmt = $mysqli->prepare("SELECT id, url, titulo FROM galeria WHERE fotografo_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }

    echo json_encode([
        "ok" => true,
        "galeria" => $rows
    ]);
    exit;
}

// =======================
//   ENDPOINT POR DEFECTO
// =======================
echo json_encode([
    "ok" => false,
    "error" => "Ruta no encontrada"
]);
exit;
?>
