<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.StreamContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Resource type used for associating additional options with stream wrappers.
 */
class StreamContext extends \Pchp\Core\PhpResource
{
    /**
     * @var \Pchp\Core\PhpArray
     * The contained context array (2D associative array: first wrapper, then options).
     */
    public $Data;

    /**
     * @var \Pchp\Core\PhpArray
     * The additional parameters (currently only a notification callback).
     */
    public $Parameters;

    /**
     * Checks the context for validity, throws a warning it is not.
     * @param \Pchp\Core\PhpResource $resource Resource which should contain a StreamContext.
     * @param bool $allowNull True to allow NULL context, that will be without any warning converted to Default .
     * @return \Pchp\Library\Streams\StreamContext The given resource cast to  or null if invalid and allowNull is false.
     */
    public static function GetValid($resource, $allowNull = null) {}

    /**
     * Gets wrapper specific options.
     * @param string $scheme
     * @return \Pchp\Core\PhpArray
     */
    public function GetOptions($scheme) {}

    /**
     * Gets a wrapper-specific option identified by the scheme and the option name.
     * @param string $scheme The target wrapper scheme.
     * @param string $option The option name.
     * @return \Pchp\Core\PhpValue The specific option or null if no such option exists.
     */
    public function GetOption($scheme, $option) {}

}
