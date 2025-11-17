<?php

namespace App\Helpers;

class FileUploadHelper
{
    private static $allowedImageTypes = ['jpg', 'jpeg', 'png', 'gif'];
    private static $allowedDocumentTypes = ['pdf', 'doc', 'docx'];
    private static $maxFileSize = 2097152; // 2MB
    
    /**
     * Upload profile photo
     */
    public static function uploadProfilePhoto($file, $userId)
    {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            throw new \Exception('No file uploaded or upload error occurred');
        }
        
        // Validate file type
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExtension, self::$allowedImageTypes)) {
            throw new \Exception('Invalid file type. Only JPG, JPEG, PNG, and GIF files are allowed.');
        }
        
        // Validate file size
        if ($file['size'] > self::$maxFileSize) {
            throw new \Exception('File size too large. Maximum size is 2MB.');
        }
        
        // Validate image
        $imageInfo = getimagesize($file['tmp_name']);
        if ($imageInfo === false) {
            throw new \Exception('Invalid image file.');
        }
        
        // Create upload directory if it doesn't exist
        $uploadDir = __DIR__ . '/../../public/uploads/profiles/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Generate unique filename
        $filename = 'profile_' . $userId . '_' . time() . '.' . $fileExtension;
        $filepath = $uploadDir . $filename;
        
        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $filepath)) {
            throw new \Exception('Failed to save uploaded file.');
        }
        
        // Return relative path for database storage
        return 'uploads/profiles/' . $filename;
    }
    
    /**
     * Upload document (CV, certificates, etc.)
     */
    public static function uploadDocument($file, $userId, $type = 'document')
    {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            throw new \Exception('No file uploaded or upload error occurred');
        }
        
        // Validate file type
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedTypes = array_merge(self::$allowedImageTypes, self::$allowedDocumentTypes);
        
        if (!in_array($fileExtension, $allowedTypes)) {
            throw new \Exception('Invalid file type. Allowed types: ' . implode(', ', $allowedTypes));
        }
        
        // Validate file size
        if ($file['size'] > self::$maxFileSize) {
            throw new \Exception('File size too large. Maximum size is 2MB.');
        }
        
        // Create upload directory if it doesn't exist
        $uploadDir = __DIR__ . '/../../public/uploads/documents/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Generate unique filename
        $filename = $type . '_' . $userId . '_' . time() . '.' . $fileExtension;
        $filepath = $uploadDir . $filename;
        
        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $filepath)) {
            throw new \Exception('Failed to save uploaded file.');
        }
        
        // Return relative path for database storage
        return 'uploads/documents/' . $filename;
    }
    
    /**
     * Delete uploaded file
     */
    public static function deleteFile($relativePath)
    {
        if (empty($relativePath)) {
            return true;
        }
        
        $fullPath = __DIR__ . '/../../public/' . $relativePath;
        
        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }
        
        return true;
    }
    
    /**
     * Get file size in human readable format
     */
    public static function formatFileSize($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
    
    /**
     * Validate uploaded file
     */
    public static function validateFile($file, $type = 'image')
    {
        $errors = [];
        
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'No file uploaded or upload error occurred';
            return $errors;
        }
        
        // Check file size
        if ($file['size'] > self::$maxFileSize) {
            $errors[] = 'File size too large. Maximum size is ' . self::formatFileSize(self::$maxFileSize);
        }
        
        // Check file type
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if ($type === 'image') {
            if (!in_array($fileExtension, self::$allowedImageTypes)) {
                $errors[] = 'Invalid file type. Only ' . implode(', ', self::$allowedImageTypes) . ' files are allowed.';
            }
        } else {
            $allowedTypes = array_merge(self::$allowedImageTypes, self::$allowedDocumentTypes);
            if (!in_array($fileExtension, $allowedTypes)) {
                $errors[] = 'Invalid file type. Allowed types: ' . implode(', ', $allowedTypes);
            }
        }
        
        return $errors;
    }
}