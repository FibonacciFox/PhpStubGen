<?php
declare(strict_types=1);

namespace System\Text\Json\Serialization;

/**
 * Stub generated from .NET type System.Text.Json.Serialization.ReferenceHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ReferenceHandler
{
    /**
     * @var \System\Text\Json\Serialization\ReferenceHandler
     */
    public static $Preserve;

    /**
     * @var \System\Text\Json\Serialization\ReferenceHandler
     */
    public static $IgnoreCycles;

    /**
     * @return \System\Text\Json\Serialization\ReferenceResolver
     */
    public function CreateResolver() {}

}
