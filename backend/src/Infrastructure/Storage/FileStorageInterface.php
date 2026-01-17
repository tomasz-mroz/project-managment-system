<?php


namespace App\Infrastructure\Storage;


interface FileStorageInterface
{

    public function add(string $location, string $contents): void;

    public function get(string $location): string;

    public function remove(string $location): void;

    public function createTemporaryUrl(string $location, string $filename): string;

    public function addLargeFile(string $destDir, string $srcPath): void;

}
