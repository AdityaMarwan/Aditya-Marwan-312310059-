<?php
// Autokey Cipher Modern PHP Implementation with Bootstrap + File Upload
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mode = $_POST["mode"] ?? "simple";
    $key = strtoupper(trim($_POST["key"] ?? ""));
    $text = "";
    $filename = "";

    // Handle file upload if provided
    if (!empty($_FILES["file"]["name"])) {
        $file = $_FILES["file"];
        if ($file["error"] === 0 && pathinfo($file["name"], PATHINFO_EXTENSION) === "txt") {
            if ($file["size"] <= 2 * 1024 * 1024) {
                $text = file_get_contents($file["tmp_name"]);
                $filename = pathinfo($file["name"], PATHINFO_FILENAME);
            } else {
                $error = "File terlalu besar. Maksimal 2MB.";
            }
        } else {
            $error = "Hanya file .txt yang diperbolehkan.";
        }
    } else {
        $text = trim($_POST["text"] ?? "");
    }

    function autokeyEncrypt($plaintext, $key, $mode) {
        $plaintext = strtoupper($plaintext);
        $ciphertext = "";
        $keyIndex = 0;
        $fullKey = $key;

        for ($i = 0; $i < strlen($plaintext); $i++) {
            $char = $plaintext[$i];
            if (ctype_alpha($char)) {
                $shift = ord($fullKey[$keyIndex]) - 65;
                $cipher = chr(((ord($char) - 65 + $shift) % 26) + 65);
                $ciphertext .= $cipher;
                $fullKey .= $char;
                $keyIndex++;
            } else {
                $ciphertext .= ($mode === "complex") ? $char : "";
            }
        }
        return $ciphertext;
    }

    function autokeyDecrypt($ciphertext, $key, $mode) {
        $ciphertext = strtoupper($ciphertext);
        $plaintext = "";
        $keyStream = $key;

        for ($i = 0; $i < strlen($ciphertext); $i++) {
            $char = $ciphertext[$i];
            if (ctype_alpha($char)) {
                $shift = ord($keyStream[$i]) - 65;
                $plain = chr(((ord($char) - 65 - $shift + 26) % 26) + 65);
                $plaintext .= $plain;
                $keyStream .= $plain;
            } else {
                $plaintext .= ($mode === "complex") ? $char : "";
            }
        }
        return $plaintext;
    }

    if (!empty($text) && !empty($key)) {
        if (isset($_POST["encrypt"])) {
            $result = autokeyEncrypt($text, $key, $mode);
        } elseif (isset($_POST["decrypt"])) {
            $result = autokeyDecrypt($text, $key, $mode);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autokey Cipher - Modern PHP App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .card { border-radius: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        textarea { resize: none; }
    </style>
</head>
<body class="p-4">
<div class="container">
    <div class="card p-4 mx-auto" style="max-width:800px;">
        <h2 class="text-center mb-4">🔐 Autokey Cipher - PHP Modern</h2>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Teks (Plaintext / Ciphertext)</label>
                <textarea class="form-control" name="text" rows="5" placeholder="Masukkan teks di sini..."><?= htmlspecialchars($text ?? '') ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Upload File (.txt)</label>
                <input type="file" name="file" class="form-control" accept=".txt">
            </div>
            <div class="mb-3">
                <label class="form-label">Kunci Awal</label>
                <input type="text" class="form-control" name="key" value="<?= htmlspecialchars($key ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mode</label>
                <select name="mode" class="form-select">
                    <option value="simple" <?= ($mode ?? '') == "simple" ? "selected" : "" ?>>Simple (A-Z only)</option>
                    <option value="complex" <?= ($mode ?? '') == "complex" ? "selected" : "" ?>>Complex (preserve punctuation)</option>
                </select>
            </div>
            <div class="d-flex justify-content-between">
                <button type="submit" name="encrypt" class="btn btn-primary w-50 me-2">🔒 Encrypt</button>
                <button type="submit" name="decrypt" class="btn btn-success w-50">🔓 Decrypt</button>
            </div>
        </form>

        <?php if (!empty($result)): ?>
            <hr>
            <h5>Hasil:</h5>
            <textarea class="form-control" rows="5" readonly><?= htmlspecialchars($result) ?></textarea>
            <div class="mt-3">
                <a href="data:text/plain;charset=utf-8,<?= urlencode($result) ?>" download="<?= ($filename ?: 'output') ?>_<?= isset($_POST['encrypt']) ? 'encrypted' : 'decrypted' ?>.txt" class="btn btn-secondary">💾 Download .txt</a>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
