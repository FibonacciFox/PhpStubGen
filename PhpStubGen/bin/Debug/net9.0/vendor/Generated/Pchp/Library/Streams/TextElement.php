<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.TextElement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Either  or [].
 */
class TextElement extends \System\ValueType
{
    /**
     * @var bool
     */
    public $IsNull;

    /**
     * @var bool
     */
    public $IsBinary;

    /**
     * @var bool
     */
    public $IsText;

    /**
     * @var int
     * Gets length of the string or bytes array.
     */
    public $Length;

    /**
     * @var \Pchp\Library\Streams\TextElement
     * An empty byte array.
     */
    public static $Empty;

    /**
     * @var \Pchp\Library\Streams\TextElement
     * Null element (Invalid).
     */
    public static $Null;

    /**
     * @param \System\Text\Encoding $enc
     * @return string
     */
    public function AsText($enc) {}

    /**
     * @param \System\Text\Encoding $enc
     * @return array
     */
    public function AsBytes($enc) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return \Pchp\Core\PhpString
     */
    public function ToPhpString() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Library\Streams\TextElement
     */
    public static function FromValue($ctx, $value) {}

}
