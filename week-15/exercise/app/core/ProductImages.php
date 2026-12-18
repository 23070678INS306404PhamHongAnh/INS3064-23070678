<?php
trait ProductImages
{
    private function upload(): ?string
    {
        $file = $_FILES['image'] ?? null;
        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2*1024*1024) {
            throw new DomainException('Upload failed. Choose an image up to 2 MB.');
        }
        $types = ['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','gif'=>'image/gif'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $tmp = $file['tmp_name'];
        if (!isset($types[$ext]) || finfo_file(finfo_open(FILEINFO_MIME_TYPE), $tmp) !== $types[$ext]
            || (@getimagesize($tmp)['mime'] ?? '') !== $types[$ext]) {
            throw new DomainException('Choose a valid JPEG, PNG or GIF with a matching extension.');
        }
        $name = bin2hex(random_bytes(16)) . '.' . $ext;
        if (!move_uploaded_file($tmp, ROOT . '/public/uploads/' . $name)) {
            throw new DomainException('Cannot save image. Check the uploads directory permissions.');
        }
        return $name;
    }

    private function removeImage(?string $name): void
    {
        if ($name && preg_match('/^[a-f0-9]{32}\.(jpe?g|gif|png)$/D', $name)) {
            $path = ROOT . '/public/uploads/' . $name;
            if (is_file($path)) unlink($path);
        }
    }
}
