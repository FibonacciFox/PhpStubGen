<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.FileStreamWrapper
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Derived from , this class provides access to the local filesystem files.
 */
class FileStreamWrapper extends \Pchp\Library\Streams\StreamWrapper
{
    /**
     * @var string
     */
    public $Label;

    /**
     * @var string
     */
    public $Scheme;

    /**
     * @var bool
     */
    public $IsUrl;

    /**
     * @param string $root
     * @param string $path
     * @param \Pchp\Library\Streams\StreamStatOptions $options
     * @param \Pchp\Library\Streams\StreamContext $context
     * @param \Pchp\Library\Streams\PhpStream $stream
     * @return \Pchp\Library\Streams\StatStruct
     */
    public function Stat($root, $path, $options, $context, $stream) {}

    /**
     * @param string $path
     * @param \Pchp\Library\Streams\StreamUnlinkOptions $options
     * @param \Pchp\Library\Streams\StreamContext $context
     * @return bool
     */
    public function Unlink($path, $options, $context) {}

    /**
     * @param string $fromPath
     * @param string $toPath
     * @param \Pchp\Library\Streams\StreamRenameOptions $options
     * @param \Pchp\Library\Streams\StreamContext $context
     * @return bool
     */
    public function Rename($fromPath, $toPath, $options, $context) {}

    /**
     * @param string $path
     * @param int $accessMode
     * @param \Pchp\Library\Streams\StreamMakeDirectoryOptions $options
     * @param \Pchp\Library\Streams\StreamContext $context
     * @return bool
     */
    public function MakeDirectory($path, $accessMode, $options, $context) {}

    /**
     * @param string $path
     * @param \Pchp\Library\Streams\StreamRemoveDirectoryOptions $options
     * @param \Pchp\Library\Streams\StreamContext $context
     * @return bool
     */
    public function RemoveDirectory($path, $options, $context) {}

}
