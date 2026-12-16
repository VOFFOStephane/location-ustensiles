<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\Filesystem\Filesystem;


class FileUploader
{
    public function __construct(
        #[Autowire('%products_directory%')]
        private string $targetDirectory,
        private SluggerInterface $slugger,
        private Filesystem $filesystem,
    ) {
    }

    public function upload(UploadedFile $file): string
    {
        $originalFilename = pathinfo(
            $file->getClientOriginalName(),
            PATHINFO_FILENAME
        );

        $safeFilename = $this->slugger
            ->slug($originalFilename)
            ->lower();

        $newFilename =
            $safeFilename . '-'
            . uniqid()
            . '.'
            . $file->guessExtension();

        $file->move(
            $this->targetDirectory,
            $newFilename
        );

        return $newFilename;
    }


    public function remove(?string $filename): void
    {
        if (!$filename) {
            return;
        }

        $path = $this->targetDirectory . '/' . $filename;

        if ($this->filesystem->exists($path)) {
            $this->filesystem->remove($path);
        }
    }
}