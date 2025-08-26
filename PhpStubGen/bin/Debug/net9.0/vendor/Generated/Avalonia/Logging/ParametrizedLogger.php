<?php
declare(strict_types=1);

namespace Avalonia\Logging;

/**
 * Stub generated from .NET type Avalonia.Logging.ParametrizedLogger
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Logger sink parametrized for given logging level.
 */
class ParametrizedLogger extends \System\ValueType
{
    /**
     * @var bool
     * Checks if this logger can be used.
     */
    public $IsValid;

    /**
     * @method bool Equals(\Avalonia\Logging\ParametrizedLogger $other)
     */
    /**
     * Logs an event.
     * @param \System\Object $source The object from which the event originates.
     * @param string $messageTemplate The message template.
     * @return void
     */
    public function Log($source, $messageTemplate) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

}
