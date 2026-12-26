<?php

namespace Sunnysideup\Download\Control;

use SilverStripe\Control\ContentNegotiator;
use SilverStripe\Control\Controller;
use SilverStripe\Control\HTTPRequest;
use SilverStripe\Control\Middleware\HTTPCacheControlMiddleware;
use SilverStripe\Core\Config\Config;
use SilverStripe\View\SSViewer;
use Sunnysideup\Download\Model\CachedDownload;

abstract
/**
 * Class \Sunnysideup\Download\Control\DownloadFile
 *
 */
class DownloadFile extends Controller
{
    /**
     * @var array
     */
    private static $allowed_actions = [
        'index' => true,
    ];

    /**
     * returns the file.
     * @return mixed
     */
    public function index()
    {
        Config::modify()->set(SSViewer::class, 'set_source_file_comments', false);
        Config::modify()->set(ContentNegotiator::class, 'enabled', false);
        // response header
        $header = $this->getResponse();
        $header->addHeader('X-Robots-Tag', 'noindex');

        $maxAge = $this->getCacheMaxAgeInSeconds();
        if ($maxAge > 0) {
            // allow browsers and CDNs to cache the file for a while
            HTTPCacheControlMiddleware::singleton()->publicCache(true, $maxAge);
        } else {
            $header->addHeader('Pragma', 'no-cache');
            $header->addHeader('Expires', 0);
            $header->addHeader('cache-control', 'no-cache, no-store, must-revalidate');
            HTTPCacheControlMiddleware::singleton()->disableCache();
        }
        // return data
        $data = $this->getFileData();
        $fileName = $this->getFileName();
        $contentType = $this->getContentType();
        return HTTPRequest::send_file(
            $data,
            $fileName,
            $contentType,
        );
    }

    /**
     * gets the file data from cache or live
     */
    protected function getFileData(): string
    {
        $obj = $this->findOrCreateCachedDownload();
        return $obj->getData(
            $this->getCallbackToCreateDownloadFile(),
            $this->getFileName(),
            $this->getCheckCanViewOfCachedFile()
        );
    }

    /**
     * Does the current user need view access to the cached file itself (controlled access only)?
     * Only return false if the controller does its own permission check AND
     * getFileName() is different for every different content.
     */
    protected function getCheckCanViewOfCachedFile(): bool
    {
        return true;
    }

    protected function findOrCreateCachedDownload(): CachedDownload
    {
        $obj = CachedDownload::inst(
            $this->getFileUrl(),
            $this->getTitle(),
        );
        $obj->DeleteOnFlush = $this->getDeleteOnFlush();
        $obj->MaxAgeInMinutes = $this->getMaxAgeInMinutes();
        $obj->HasControlledAccess = $this->getHasControlledAccess();
        $obj->write();
        return $obj;
    }

    /**
     * function (closure) that runs when there is nothing saved on file.
     */
    protected function getCallbackToCreateDownloadFile(): callable
    {
        return fn() => $this->renderWith(static::class);
    }

    /**
     * How long (in seconds) can browsers and CDNs cache the response?
     * 0 = not at all (default).
     */
    protected function getCacheMaxAgeInSeconds(): int
    {
        return 0;
    }

    protected function getMaxAgeInMinutes(): ?int
    {
        return null; // set to null to use default
    }

    protected function getDeleteOnFlush(): ?bool
    {
        return null; // set to null to use default
    }

    protected function getHasControlledAccess(): ?bool
    {
        return null; // set to null to use default
    }

    protected function getContentType(): string
    {
        return 'text/plain';
    }

    protected function getFileName(): string
    {
        return basename($this->getFileUrl());
    }

    protected function getFileUrl(): string
    {
        return $this->getRequest()->getURL(false);
    }

    protected function getTitle(): string
    {
        return 'Download';
    }
}
