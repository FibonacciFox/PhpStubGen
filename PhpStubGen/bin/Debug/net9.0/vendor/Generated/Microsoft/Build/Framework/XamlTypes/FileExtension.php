<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework\XamlTypes;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.XamlTypes.FileExtension
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * simple class that deserialize extension to content type data
 */
class FileExtension implements \Microsoft\Build\Framework\XamlTypes\IProjectSchemaNode
{
    /**
     * @var string
     * file extension
     */
    public $Name;

    /**
     * @var string
     * corresponding content type
     */
    public $ContentType;

}
