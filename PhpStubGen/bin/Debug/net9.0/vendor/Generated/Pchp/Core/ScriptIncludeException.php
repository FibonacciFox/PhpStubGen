<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.ScriptIncludeException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Thrown when a script couldn't be included because it was not found. See  for the script file path.
 */
class ScriptIncludeException extends \Pchp\Core\PhpErrorException
{
    /**
     * @var string
     * Original path to the script that failed to be included.
     */
    public $Path;

    /**
     * @var string
     */
    public $Message;

}
