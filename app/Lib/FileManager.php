<?php

namespace App\Lib;

use App\Traits\FileInfo;
use Intervention\Image\ImageManager;

class FileManager
{
    use FileInfo;

    protected const BLOCKED_EXTENSIONS = [
        'php', 'phtml', 'phar', 'php3', 'php4', 'php5', 'php7', 'php8',
        'svg', 'svgz', 'html', 'htm', 'xhtml', 'js', 'mjs', 'cjs', 'exe', 'sh', 'bat', 'cmd', 'htaccess',
    ];

    protected $file;

    public $path;

    public $size;

    protected $isImage = false;

    public $thumb;

    public $old;

    public $filename;

    public function __construct($file = null)
    {
        $this->file = $file;
        if ($file) {
            $ext = strtolower((string) $file->getClientOriginalExtension());
            $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $this->isImage = in_array($ext, $imageExtensions, true);
        }
    }

    public function upload(): void
    {
        $ext = strtolower((string) $this->file->getClientOriginalExtension());
        if (in_array($ext, self::BLOCKED_EXTENSIONS, true)) {
            throw new \InvalidArgumentException('Uploaded file extension is not permitted.');
        }

        $path = $this->makeDirectory();
        if (! $path) {
            throw new \RuntimeException('Upload directory could not be created.');
        }

        if ($this->old) {
            $this->removeFile();
        }

        $this->filename = $this->getFileName();

        if ($this->isImage) {
            $this->uploadImage();
        } else {
            $this->uploadFile();
        }
    }

    protected function uploadImage(): void
    {
        $manager = ImageManager::gd();
        $image = $manager->read($this->file);

        if ($this->size) {
            $size = explode('x', strtolower($this->size));
            $image->resize((int) $size[0], (int) $size[1]);
        }

        $image->save($this->path.'/'.$this->filename);

        if ($this->thumb) {
            $thumb = explode('x', strtolower($this->thumb));
            $manager->read($this->file)
                ->resize((int) $thumb[0], (int) $thumb[1])
                ->save($this->path.'/thumb_'.$this->filename);
        }
    }

    protected function uploadFile(): void
    {
        $this->file->move($this->path, $this->filename);
    }

    public function makeDirectory($location = null): bool
    {
        $location ??= $this->path;
        if (file_exists($location)) {
            return true;
        }

        return mkdir($location, 0755, true);
    }

    public function removeDirectory($location = null): void
    {
        $location ??= $this->path;
        if (! is_dir($location)) {
            throw new \InvalidArgumentException("$location must be a directory");
        }
        if (! str_ends_with($location, '/')) {
            $location .= '/';
        }
        $files = glob($location.'*', GLOB_MARK) ?: [];
        foreach ($files as $file) {
            if (is_dir($file)) {
                static::removeDirectory($file);
            } else {
                unlink($file);
            }
        }
        rmdir($location);
    }

    public function removeFile($path = null): void
    {
        if (is_string($path) && $path !== '') {
            if (file_exists($path) && is_file($path)) {
                @unlink($path);
            }

            return;
        }

        if (! is_string($this->old) || $this->old === '') {
            return;
        }

        $mainPath = str_contains($this->old, '/')
            ? public_path($this->old)
            : rtrim((string) $this->path, '/').'/'.$this->old;

        if (file_exists($mainPath) && is_file($mainPath)) {
            @unlink($mainPath);
        }

        if ($this->thumb) {
            $thumbPath = str_contains($this->old, '/')
                ? dirname($mainPath).'/thumb_'.basename($mainPath)
                : rtrim((string) $this->path, '/').'/thumb_'.$this->old;

            if (file_exists($thumbPath) && is_file($thumbPath)) {
                @unlink($thumbPath);
            }
        }
    }

    protected function getFileName(): string
    {
        $ext = strtolower((string) ($this->file->guessExtension() ?: $this->file->getClientOriginalExtension()));
        if (in_array($ext, self::BLOCKED_EXTENSIONS, true) || $ext === '') {
            $ext = 'bin';
        }

        return uniqid('', true).time().'.'.$ext;
    }

    public function __call($method, $args)
    {
        $filePaths = $this->fileInfo();
        if (array_key_exists($method, $filePaths)) {
            return json_decode(json_encode($filePaths[$method]));
        }

        throw new \BadMethodCallException(sprintf('Method %s::%s does not exist.', static::class, $method));
    }

    public static function __callStatic($method, $args)
    {
        $selfClass = new self;

        return $selfClass->$method(...$args);
    }
}
