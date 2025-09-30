<?php if ($_FILES['zip_file']['type'] === 'application/zip') {
    $zip = new ZipArchive;
    $res = $zip->open($_FILES['zip_file']['tmp_name']);
    if ($res === TRUE) {
        $extractPath = '/tmp/uploads/' . uniqid();
        mkdir($extractPath, 0777, true);
        $zip->extractTo($extractPath);
        $zip->close();

        $urls = [];
        foreach (scandir($extractPath) as $file) {
            if ($file !== '.' && $file !== '..') {
                $filePath = $extractPath . '/' . $file;
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                $size = filesize($filePath);

                if (($type === 'video' && $ext === 'mp4' && $size <= 314572800) ||
                    ($type === 'document' && in_array($ext, ['pdf', 'ppt', 'pptx']) && $size <= 31457280)) {
                    
                    $safe_name = preg_replace('/[^a-zA-Z0-9-_]/', '_', pathinfo($file, PATHINFO_FILENAME));
                    $blob_name = date("Ymjhis") . "_fromzip_" . $safe_name . "." . $ext;

                    $upload = media_uploads($filePath, $blob_name);
                    if ($upload['success']) $urls[] = $upload['blob_url'];
                }
            }
        }

        echo json_encode(['success' => true, 'urls' => $urls]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to open ZIP']);
    }
}
