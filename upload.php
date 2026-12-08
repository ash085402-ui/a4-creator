<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=UTF-8');
$expectsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

function showUploadError(string $message, int $statusCode = 400): never
{
    global $expectsJson;
    http_response_code($statusCode);
    if ($expectsJson) {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['success' => false, 'message' => $message], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $safeMessage = htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    echo '<!doctype html><html lang="hy"><meta charset="UTF-8"><title>Վերբեռնման սխալ</title>';
    echo '<p>' . $safeMessage . '</p><a href="index.php">Վերադառնալ խմբագրիչ</a></html>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    showUploadError('Վերբեռնումը հասանելի է միայն ձևի միջոցով։', 405);
}

$uploadDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
$action = $_POST['action'] ?? 'upload';
if ($action === 'delete') {
    $name = (string) ($_POST['name'] ?? '');
    if ($name === '' || basename($name) !== $name || str_contains($name, '/') || str_contains($name, '\\')) {
        showUploadError('Նկարի անունը անվավեր է։');
    }

    $imagePath = $uploadDirectory . DIRECTORY_SEPARATOR . $name;
    if (!is_file($imagePath) || @getimagesize($imagePath) === false) {
        showUploadError('Նկարը չի գտնվել պատկերասրահում։', 404);
    }

    if (!unlink($imagePath)) {
        showUploadError('Նկարը ջնջել չհաջողվեց։', 500);
    }

    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode([
        'success' => true,
        'name' => $name,
        'url' => 'uploads/' . rawurlencode($name),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action !== 'upload') {
    showUploadError('Գործողությունը անվավեր է։');
}

if (!isset($_FILES['fileToUpload']) || !is_array($_FILES['fileToUpload'])) {
    showUploadError('Նկար ընտրեք վերբեռնման համար։');
}

$file = $_FILES['fileToUpload'];
if ($file['error'] !== UPLOAD_ERR_OK) {
    showUploadError('Ֆայլի վերբեռնման ընթացքում սխալ տեղի ունեցավ։');
}

if (!is_uploaded_file($file['tmp_name']) || $file['size'] > 5000000) {
    showUploadError('Ֆայլը անվավեր է կամ գերազանցում է 5 ՄԲ սահմանաչափը։');
}

$originalName = str_replace('\\', '/', (string) $file['name']);
$originalName = basename($originalName);
$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
$allowedTypes = [
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'gif' => 'image/gif',
    'webp' => 'image/webp',
];

if ($originalName === '' || !isset($allowedTypes[$extension])) {
    showUploadError('Թույլատրվում են JPG, JPEG, PNG, GIF և WEBP նկարները։');
}

$imageInfo = @getimagesize($file['tmp_name']);
if ($imageInfo === false || $imageInfo['mime'] !== $allowedTypes[$extension]) {
    showUploadError('Ֆայլը վավեր նկար չէ կամ ընդլայնումը չի համապատասխանում բովանդակությանը։');
}

if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
    showUploadError('Չհաջողվեց ստեղծել նկարների պանակը։', 500);
}

$baseName = pathinfo($originalName, PATHINFO_FILENAME);
$targetName = $originalName;
$suffix = 1;
while (file_exists($uploadDirectory . DIRECTORY_SEPARATOR . $targetName)) {
    $targetName = $baseName . '-' . $suffix++ . '.' . $extension;
}

$targetPath = $uploadDirectory . DIRECTORY_SEPARATOR . $targetName;
if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
    showUploadError('Նկարը պահպանել չհաջողվեց։', 500);
}

$allowedSlots = ['hero-photo'];
$slot = isset($_POST['slot']) && in_array($_POST['slot'], $allowedSlots, true) ? $_POST['slot'] : 'hero-photo';
if ($expectsJson) {
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode([
        'success' => true,
        'name' => $targetName,
        'url' => 'uploads/' . rawurlencode($targetName),
        'slot' => $slot,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

header('Location: index.php?uploaded=1&name=' . rawurlencode($targetName) . '&slot=' . rawurlencode($slot), true, 303);
exit;
?>