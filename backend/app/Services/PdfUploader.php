<?php
namespace App\Services;

use App\Core\BaseFileUploader;

class PdfUploader extends BaseFileUploader
{
    protected static $ALLOWED_TYPES = ['application/pdf'];
    protected static $MAX_SIZE = 10 * 1024 * 1024;
    protected static $UPLOAD_DIR = 'uploads/pdfs';
}
