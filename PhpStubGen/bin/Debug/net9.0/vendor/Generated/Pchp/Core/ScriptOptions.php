<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.Context.ScriptOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Script options.
 */
class ScriptOptions
{
    /**
     * @var \Pchp\Core\Context
     * Script context.
     */
    public $Context;

    /**
     * @var bool
     * Specifies whether debugging symbols should be emitted.
     */
    public $EmitDebugInformation;

    /**
     * @var bool
     * Value indicating the script is a submission (without opening PHP tag).
     */
    public $IsSubmission;

    /**
     * @var array
     * Optional. Collection of additional metadata references.
     */
    public $AdditionalReferences;

    /**
     * @var \System\Version
     * Optional. Sets the language version. By default, it uses the version of currently running scripts, or the latest version available.
     */
    public $LanguageVersion;

}
