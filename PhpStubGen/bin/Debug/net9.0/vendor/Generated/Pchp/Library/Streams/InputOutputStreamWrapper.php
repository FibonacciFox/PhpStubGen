<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.InputOutputStreamWrapper
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Derived from , this class provides access to the PHP input/output streams.
 */
class InputOutputStreamWrapper extends \Pchp\Library\Streams\StreamWrapper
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
     * @var \Pchp\Library\Streams\PhpStream
     * Represents the console input stream (alias php://stdin).
     */
    public static $In;

    /**
     * @var \Pchp\Library\Streams\PhpStream
     * Represents the console output stream (alias php://stdout).
     */
    public static $Out;

    /**
     * @var \Pchp\Library\Streams\PhpStream
     * Represents the console error stream (alias php://error).
     */
    public static $Error;

    /**
     * Represents the script input stream (containing the raw POST data).
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Library\Streams\PhpStream
     */
    public static function ScriptInput($ctx) {}

    /**
     * Represents the script output stream (alias php://output).
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Library\Streams\PhpStream
     */
    public static function ScriptOutput($ctx) {}

    /**
     * @param \Pchp\Library\Streams\PhpStream $stream
     * @return bool
     */
    public static function IsStdIn($stream) {}

    /**
     * @param \Pchp\Library\Streams\PhpStream $stream
     * @return bool
     */
    public static function IsStdOut($stream) {}

    /**
     * @param \Pchp\Library\Streams\PhpStream $stream
     * @return bool
     */
    public static function IsStdErr($stream) {}

}
