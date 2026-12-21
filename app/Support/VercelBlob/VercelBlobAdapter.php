<?php

namespace App\Support\VercelBlob;

use Illuminate\Support\Facades\Http;
use League\Flysystem\Config;
use League\Flysystem\FileAttributes;
use League\Flysystem\FilesystemAdapter;
use League\Flysystem\UnableToCopyFile;
use League\Flysystem\UnableToDeleteFile;
use League\Flysystem\UnableToMoveFile;
use League\Flysystem\UnableToReadFile;
use League\Flysystem\UnableToRetrieveMetadata;
use League\Flysystem\UnableToWriteFile;
use League\Flysystem\Visibility;
use RuntimeException;

class VercelBlobAdapter implements FilesystemAdapter
{
    private const API_ENDPOINT = 'https://vercel.com/api/blob/';

    private const DELETE_ENDPOINT = 'https://vercel.com/api/blob/delete';

    private const API_VERSION = '12';

    public function __construct(private string $token)
    {
        if ($this->token === '') {
            throw new RuntimeException('BLOB_READ_WRITE_TOKEN belum dikonfigurasi.');
        }
    }

    public function getUrl(string $path): string
    {
        $storeId = explode('_', $this->token)[3] ?? '';

        return sprintf(
            'https://%s.public.blob.vercel-storage.com/%s',
            $storeId,
            ltrim($path, '/')
        );
    }

    public function fileExists(string $path): bool
    {
        try {
            return Http::timeout(15)->head($this->getUrl($path))->successful();
        } catch (\Throwable) {
            return false;
        }
    }

    public function directoryExists(string $path): bool
    {
        return false;
    }

    public function write(string $path, string $contents, Config $config): void
    {
        $this->put($path, $contents, $config);
    }

    public function writeStream(string $path, $contents, Config $config): void
    {
        $data = stream_get_contents($contents);

        if ($data === false) {
            throw UnableToWriteFile::atLocation($path, 'gagal membaca stream');
        }

        $this->put($path, $data, $config);
    }

    public function read(string $path): string
    {
        try {
            $response = Http::timeout(30)->get($this->getUrl($path));
        } catch (\Throwable $e) {
            throw UnableToReadFile::fromLocation($path, $e->getMessage(), $e);
        }

        if ($response->failed()) {
            throw UnableToReadFile::fromLocation($path, 'status '.$response->status());
        }

        return $response->body();
    }

    public function readStream(string $path)
    {
        $stream = fopen('php://temp', 'r+');
        fwrite($stream, $this->read($path));
        rewind($stream);

        return $stream;
    }

    public function delete(string $path): void
    {
        try {
            $response = Http::withHeaders([
                'authorization' => 'Bearer '.$this->token,
                'x-api-version' => self::API_VERSION,
            ])->timeout(30)->post(self::DELETE_ENDPOINT, [
                'urls' => [$this->getUrl($path)],
            ]);
        } catch (\Throwable $e) {
            throw UnableToDeleteFile::atLocation($path, $e->getMessage(), $e);
        }

        if ($response->failed() && ! str_contains($response->body(), 'not_found')) {
            throw UnableToDeleteFile::atLocation($path, 'status '.$response->status().' '.$response->body());
        }
    }

    public function deleteDirectory(string $path): void
    {
        // Vercel Blob tidak memiliki direktori fisik.
    }

    public function createDirectory(string $path, Config $config): void
    {
        // Vercel Blob tidak memiliki direktori fisik.
    }

    public function setVisibility(string $path, string $visibility): void
    {
        // Semua objek Blob dibuat dengan akses publik.
    }

    public function visibility(string $path): FileAttributes
    {
        return new FileAttributes($path, null, Visibility::PUBLIC);
    }

    public function mimeType(string $path): FileAttributes
    {
        $headers = $this->head($path);

        if ($headers === null) {
            throw UnableToRetrieveMetadata::mimeType($path, 'objek tidak ditemukan');
        }

        $mime = explode(';', $headers['content-type'] ?? 'application/octet-stream')[0];

        return new FileAttributes($path, null, null, null, $mime);
    }

    public function lastModified(string $path): FileAttributes
    {
        $headers = $this->head($path);

        if ($headers === null || ! isset($headers['last-modified'])) {
            throw UnableToRetrieveMetadata::lastModified($path, 'metadata tidak tersedia');
        }

        return new FileAttributes($path, null, null, (int) strtotime($headers['last-modified']));
    }

    public function fileSize(string $path): FileAttributes
    {
        $headers = $this->head($path);

        if ($headers === null || ! isset($headers['content-length'])) {
            throw UnableToRetrieveMetadata::fileSize($path, 'metadata tidak tersedia');
        }

        return new FileAttributes($path, (int) $headers['content-length']);
    }

    public function listContents(string $path, bool $deep): iterable
    {
        return [];
    }

    public function move(string $source, string $destination, Config $config): void
    {
        throw UnableToMoveFile::fromLocationTo($source, $destination);
    }

    public function copy(string $source, string $destination, Config $config): void
    {
        throw UnableToCopyFile::fromLocationTo($source, $destination);
    }

    private function put(string $path, string $contents, Config $config): void
    {
        $mime = (string) ($config->get('mimetype') ?: $this->detectMime($contents));

        try {
            $response = Http::withHeaders([
                'authorization' => 'Bearer '.$this->token,
                'x-api-version' => self::API_VERSION,
                'x-vercel-blob-access' => 'public',
                'x-add-random-suffix' => '0',
                'x-allow-overwrite' => '1',
                'x-content-type' => $mime,
            ])->withBody($contents, $mime)->timeout(30)->put(
                self::API_ENDPOINT.'?'.http_build_query(['pathname' => ltrim($path, '/')])
            );
        } catch (\Throwable $e) {
            throw UnableToWriteFile::atLocation($path, $e->getMessage(), $e);
        }

        if ($response->failed()) {
            throw UnableToWriteFile::atLocation($path, 'status '.$response->status().' '.$response->body());
        }
    }

    /**
     * @return array<string, string>|null
     */
    private function head(string $path): ?array
    {
        try {
            $response = Http::timeout(15)->head($this->getUrl($path));
        } catch (\Throwable) {
            return null;
        }

        if ($response->failed()) {
            return null;
        }

        $headers = [];

        foreach ($response->headers() as $name => $values) {
            $headers[strtolower($name)] = is_array($values) ? (string) end($values) : (string) $values;
        }

        return $headers;
    }

    private function detectMime(string $contents): string
    {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);

        if ($finfo !== false) {
            $mime = finfo_buffer($finfo, $contents);
            finfo_close($finfo);

            if (is_string($mime) && $mime !== '' && $mime !== 'application/octet-stream') {
                return $mime;
            }
        }

        return 'application/octet-stream';
    }
}
