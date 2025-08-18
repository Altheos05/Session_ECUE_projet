<?php
namespace App\Services;

use App\Core\BaseFileUploader;

class ImageUploader extends BaseFileUploader
{
    protected static $ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/gif'];
    protected static $MAX_SIZE = 5 * 1024 * 1024;
    protected static $UPLOAD_DIR = 'uploads/images';
}
