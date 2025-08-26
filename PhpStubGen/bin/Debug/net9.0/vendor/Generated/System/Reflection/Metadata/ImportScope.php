<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.ImportScope
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ImportScope extends \System\ValueType
{
    /**
     * @var \System\Reflection\Metadata\ImportScopeHandle
     */
    public $Parent;

    /**
     * @var \System\Reflection\Metadata\BlobHandle
     */
    public $ImportsBlob;

    /**
     * @return \System\Reflection\Metadata\ImportDefinitionCollection
     */
    public function GetImports() {}

}
