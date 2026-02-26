<?php

namespace App\Controllers;

/**
 * Serves uploaded files (logos, payment proofs) since
 * php spark serve doesn't handle static files in subdirectories.
 */
class Uploads extends BaseController
{
    public function serve(...$segments)
    {
        $path = implode(DIRECTORY_SEPARATOR, $segments);
        $fullPath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . $path;

        // Security: prevent directory traversal
        $realPath = realpath($fullPath);
        $uploadsDir = realpath(FCPATH . 'uploads');

        if (!$realPath || !$uploadsDir || strpos($realPath, $uploadsDir) !== 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if (!is_file($realPath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Determine MIME type
        $mime = mime_content_type($realPath);

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Cache-Control', 'public, max-age=86400')
            ->setBody(file_get_contents($realPath));
    }

    /**
     * Serve files from the public directory root (e.g. Images/)
     */
    public function servePublic(...$segments)
    {
        $path = implode(DIRECTORY_SEPARATOR, $segments);
        $fullPath = FCPATH . 'Images' . DIRECTORY_SEPARATOR . $path;

        $realPath = realpath($fullPath);
        $publicDir = realpath(FCPATH);

        if (!$realPath || !$publicDir || strpos($realPath, $publicDir) !== 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if (!is_file($realPath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $mime = mime_content_type($realPath);

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Cache-Control', 'public, max-age=86400')
            ->setBody(file_get_contents($realPath));
    }
}
