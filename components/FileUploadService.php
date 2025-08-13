<?php

namespace app\components;

use app\components\FilePathManager;
use app\components\imageUpload\AbstractFileUploadService;
use app\components\imageUpload\BaseUploadFile;
use app\components\imageUpload\file\SavedFile;
use RuntimeException;
use yii\web\UploadedFile;

final class FileUploadService
{
    public function saveFile(string $path, UploadedFile $file, bool $deleteTempFile = true): void
    {
        $runtimePath = \Yii::getAlias('@runtime');
        $savePath     = $runtimePath . \dirname($path);
        $saveFilePath = $runtimePath . $path;

        if (!file_exists($savePath) && !mkdir($savePath, 0777, true) && !is_dir($savePath)) {
            throw new RuntimeException('Creating upload directory error');
        }

        if (!$file->saveAs($saveFilePath, $deleteTempFile)) {
            throw new RuntimeException('File saving error');
        }

    }

    public function createFilePath(string $type, UploadedFile $file, string $folder = 'default'): string
    {
        $filename = md5(uniqid((string)mt_rand(), true) . $file->tempName) . '.' . $file->extension;
        $hash     = md5(date('Y-m-d H:i:s'));
        $path     = '/' . $folder . '/' . $type . '/' . chunk_split(substr($hash, 0, 6), 2, '/');

        return $path . $filename;
    }

}
