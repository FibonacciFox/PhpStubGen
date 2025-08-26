<?php
declare(strict_types=1);

namespace Peachpie\Library\Network;

/**
 * Stub generated from .NET type Peachpie.Library.Network.CURLFile
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Object that should be used to upload a file with curlCURLOPT_POSTFIELDS option.
 */
class CURLFile
{
    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $mime;

    /**
     * @var string
     */
    public $postname;

    /**
     * @param string $filename
     * @param string $mimetype
     * @param string $postname
     * @return void
     */
    public function __construct($filename, $mimetype = null, $postname = null) {}

    /**
     * @return string
     */
    public function getFilename() {}

    /**
     * @return string
     */
    public function getMimeType() {}

    /**
     * @param string $name
     * @return void
     */
    public function setMimeType($name) {}

    /**
     * @return string
     */
    public function getPostFilename() {}

    /**
     * @param string $name
     * @return void
     */
    public function setPostFilename($name) {}

}
