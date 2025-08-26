<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.MethodDebugInformation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MethodDebugInformation extends \System\ValueType
{
    /**
     * @var \System\Reflection\Metadata\BlobHandle
     */
    public $SequencePointsBlob;

    /**
     * @var \System\Reflection\Metadata\DocumentHandle
     */
    public $Document;

    /**
     * @var \System\Reflection\Metadata\StandaloneSignatureHandle
     */
    public $LocalSignature;

    /**
     * @return \System\Reflection\Metadata\SequencePointCollection
     */
    public function GetSequencePoints() {}

    /**
     * @return \System\Reflection\Metadata\MethodDefinitionHandle
     */
    public function GetStateMachineKickoffMethod() {}

}
