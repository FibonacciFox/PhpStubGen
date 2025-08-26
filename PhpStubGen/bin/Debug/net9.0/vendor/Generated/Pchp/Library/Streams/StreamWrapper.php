<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.StreamWrapper
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Abstract base class for PHP stream wrappers. Descendants define methods implementing fopen, stat, unlink, rename, opendir, mkdir and rmdir for different stream types.
 */
abstract class StreamWrapper implements \Pchp\Core\Context\IStreamWrapper, \System\IDisposable
{
    /**
     * @var string
     */
    public $Label;

    /**
     * @var string
     * Stream scheme/protocol. This value must not be empty. Casing is ignored. Common values are file, http, php, phar.
     */
    public $Scheme;

    /**
     * @var bool
     */
    public $IsUrl;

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

    /**
     * @param string $root
     * @param string $path
     * @param \Pchp\Library\Streams\StreamStatOptions $options
     * @param \Pchp\Library\Streams\StreamContext $context
     * @param \Pchp\Library\Streams\PhpStream $stream
     * @return \Pchp\Library\Streams\StatStruct
     */
    public function Stat($root, $path, $options, $context, $stream = null) {}

    /**
     * Wrapper may be notified of closing a stream using this method.
     * @param \Pchp\Library\Streams\PhpStream $stream
     * @return void
     */
    public function OnClose($stream) {}

    /**
     * Wrapper may override the stat()ing of a stream using this method.
     * @param \Pchp\Library\Streams\PhpStream $stream The Wrapper-opened stream to be stat()ed.
     * @return \Pchp\Core\PhpArray
     */
    public function OnStat($stream) {}

    /**
     * Insert a new wrapper to the list of user StreamWrappers.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $protocol The scheme portion of URLs this wrapper can handle.
     * @param \Pchp\Library\Streams\StreamWrapper $wrapper An instance of the corresponding StreamWrapper descendant.
     * @return bool True if succeeds, false if the scheme is already registered.
     */
    public static function RegisterUserWrapper($ctx, $protocol, $wrapper) {}

    /**
     * Register a new system wrapper
     * @param \Pchp\Library\Streams\StreamWrapper $wrapper An instance of the corresponding StreamWrapper descendant.
     * @return bool True if succeeds, false if the scheme is already registered.
     */
    public static function RegisterSystemWrapper($wrapper) {}

    /**
     * Checks if a wrapper is already registered for the given scheme.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $scheme The scheme.
     * @return bool true if exists.
     */
    public static function Exists($ctx, $scheme) {}

    /**
     * Retreive the corresponding StreamWrapper respectind the scheme portion of the given path. If no scheme is specified, an instance of FileStreamWrapper is returned.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $scheme The scheme portion of an URL.
     * @param \Pchp\Library\Streams\StreamOptions $options Additional  having effect on the wrapper retreival.
     * @return \Pchp\Library\Streams\StreamWrapper An instance of StreamWrapper to be used to open the specified file.
     */
    public static function GetWrapper($ctx, $scheme, $options) {}

    /**
     * Release wrapper resources
     * @return void
     */
    public function Dispose() {}

}
