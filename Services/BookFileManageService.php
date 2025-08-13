<?php

namespace app\Services;

use app\components\FileUploadService;
use app\Entities\Book\Book;
use app\Entities\Book\BookFile;
use app\Entities\Book\BookFileRepository;
use yii\web\UploadedFile;

class BookFileManageService
{
    public function __construct(
        private readonly BookFileRepository $bookFileRepository,
        private readonly FileUploadService  $fileUploadService,
    )
    {
    }

    public function create(Book $book, UploadedFile $uploadedFile): void
    {
        $extension = pathinfo($uploadedFile->name, PATHINFO_EXTENSION);
        $path = $this->fileUploadService->createFilePath('file', $uploadedFile);

        $file = BookFile::create(
            $book->id,
            $path,
            $uploadedFile->getBaseName(),
            $extension,
            $uploadedFile->size,
        );

        $this->bookFileRepository->save($file);
        $this->fileUploadService->saveFile($path, $uploadedFile);
    }

    public function edit(Book $book, array $files): void
    {
        $this->removeByBook($book);
        foreach ($files as $uploadedFile) {
            $extension = pathinfo($uploadedFile->name, PATHINFO_EXTENSION);
            $path = $this->fileUploadService->createFilePath('file', $uploadedFile);

            $file = BookFile::create(
                $book->id,
                $path,
                $uploadedFile->getBaseName(),
                $extension,
                $uploadedFile->size,
            );

            $this->bookFileRepository->save($file);
            $this->fileUploadService->saveFile($path, $uploadedFile);
        }
    }

    public function removeByBook(Book $book): void
    {
        $bookFile = $this->bookFileRepository->findOneByBookId($book->id);
        if ($bookFile !== null) {
            $this->bookFileRepository->remove($bookFile);
        }

    }
}