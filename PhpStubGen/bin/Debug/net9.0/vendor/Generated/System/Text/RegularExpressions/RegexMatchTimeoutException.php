<?php
declare(strict_types=1);

namespace System\Text\RegularExpressions;

/**
 * Stub generated from .NET type System.Text.RegularExpressions.RegexMatchTimeoutException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RegexMatchTimeoutException extends \System\TimeoutException
{
    /**
     * @var string
     */
    public $Input;

    /**
     * @var string
     */
    public $Pattern;

    /**
     * @var \System\TimeSpan
     */
    public $MatchTimeout;

}
