<?php
namespace App\Lib;

class FileManagement{
    const STORAGE_DIR = UPLOAD;
    const IMAGE_DIR = "img".DIRECTORY_SEPARATOR;
    const DOC_DIR = "doc".DIRECTORY_SEPARATOR;
    const MISC_DIR = "misc".DIRECTORY_SEPARATOR;

    public function saveFile($file, $newFileName) {
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newFileName = $this->isValidFileName($newFileName);
        $newFilePath = $this->getFilePath($extension, $newFileName);

        $tmpFilePath = $file['tmp_name'];
        if ($this->moveUploadedFile($tmpFilePath, $newFilePath)) {

             $newFilePath = $this->convertToWebp($newFilePath, $newFileName);
        }

        return $newFilePath;
    }

    private function moveUploadedFile($tmpFilePath, $newFilePath) : bool{
        if (move_uploaded_file($tmpFilePath, self::STORAGE_DIR . $newFilePath)) {
            return true;
        }
        return false;
    }

    public function convertToWebp($filePath, $newFileName) {
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $output = self::STORAGE_DIR . self::IMAGE_DIR . $newFileName . '.webp';
    
        if (strtolower($extension) === 'webp') {
            $newFilePath = self::IMAGE_DIR . $newFileName . '.webp';
            $this->renameFile($filePath, $newFilePath);
            return $newFilePath;
        }
    
        switch (strtolower($extension)) {
            case 'jpg':
            case 'jpeg':
                $image = imagecreatefromjpeg(self::STORAGE_DIR . $filePath);
                break;
            case 'png':
                $image = imagecreatefrompng(self::STORAGE_DIR . $filePath);
                break;
            case 'gif':
                $image = imagecreatefromgif(self::STORAGE_DIR . $filePath);
                break;
            // Add more cases if needed for other image formats
            default:
                // Unsupported image format, cannot convert
                return $filePath;
        }
    
        imagewebp($image, $output);
        imagedestroy($image);
    
        $this->deleteFile($filePath);
    
        return self::IMAGE_DIR . $newFileName . '.webp';
    }
    

    public function renameFile($oldFilePath, $newFileName): string {
        $oldFileName = basename($oldFilePath);
        $extension = pathinfo($oldFileName, PATHINFO_EXTENSION);
        $newFileName = $this->isValidFileName($newFileName);
        $newFilePath = $this->getFilePath($extension, $newFileName);
    
        $oldFilePath = self::STORAGE_DIR . $oldFilePath;
        $newFilePath = self::STORAGE_DIR . $newFilePath;
    
        rename($oldFilePath, $newFilePath);
        
        return self::IMAGE_DIR . $newFileName . '.'.$extension;
    }

    public function replaceFile($filePath,$file,$newFileName) {
        //var_dump(self::STORAGE_DIR);
        //var_dump(file_exists(self::STORAGE_DIR));
        //die();
        $this->deleteFile($filePath);
       return $this->saveFile($file, $newFileName);
    }

    public function deleteFile($filePath): bool {
        if(empty($filePath)){
            return false;
        }
        $fullFilePath = self::STORAGE_DIR . $filePath;
        if (file_exists($fullFilePath)) {
           return unlink($fullFilePath);
        }
        else{
            return false;
        }
    }

    

    private function isValidFileName(string $fileName) :string {
        $fileName = preg_replace("/[^a-zA-Z0-9]/", "", $fileName);
        $fileName = substr($fileName, 0, 50);
        $number = rand(100, 999999);
        return $fileName . $number;
    }

    private function getFilePath($extension, $fileName) :string {
        $dirName = $this->getDirectoryByExtension($extension);
        $dirName = rtrim($dirName, DIRECTORY_SEPARATOR);
        return $dirName . DIRECTORY_SEPARATOR . $fileName . "." . $extension;
    }

    private function getDirectoryByExtension($extension):string {
        return match (strtolower($extension)) {
            "pdf", "docx" => self::DOC_DIR,
            "png", "jpeg", "jpg", "gif", "webp" => self::IMAGE_DIR,
            default => self::MISC_DIR,
        };
    }

    public function isImageValid($file) :bool {
        $validExtensions = array('png', 'jpeg', 'webp', 'gif', 'jpg');
        $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
        if (in_array(strtolower($fileExtension), $validExtensions)) {
            if (getimagesize($file['tmp_name'])) {
                return true;
            }
        }
        return false;
    }

    public function isPdfValid($file) :bool {
        $validExtensions = array('pdf');
        $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
        if (in_array(strtolower($fileExtension), $validExtensions)) {
            return true;
        }
        return false;
    }
}