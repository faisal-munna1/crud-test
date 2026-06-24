<?php
class Upload{

 protected function upload($file,$folder="upload")
    {
        $fileName = $file["name"];
        $type = $file["type"];
        $tmp_name = $file["tmp_name"];
        $size = $file["size"];
        $error = $file["error"];

        $allowed_type = [
            "application/pdf",
            "image/jpeg",
            "image/png"
        ];

        if (!in_array($type, $allowed_type)) {
            return false;
        }

        if ($size > 5 * 1024 * 1024) {
            return false;
        }

        if ($error) {
            return false;
        }

        $extension = pathinfo($fileName, PATHINFO_EXTENSION);

        $custom_name = time() . rand(1000, 9999);

        $newFile = $folder . $custom_name . "." . $extension;

        if (move_uploaded_file($tmp_name, $newFile)) {
            return $newFile;
        }
        return false;
    }




}



?>