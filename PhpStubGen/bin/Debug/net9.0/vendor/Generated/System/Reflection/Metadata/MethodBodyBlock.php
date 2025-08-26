<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.MethodBodyBlock
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MethodBodyBlock
{
    /**
     * @var int
     */
    public $Size;

    /**
     * @var int
     */
    public $MaxStack;

    /**
     * @var bool
     */
    public $LocalVariablesInitialized;

    /**
     * @var \System\Reflection\Metadata\StandaloneSignatureHandle
     */
    public $LocalSignature;

    /**
     * @return array
     */
    public function GetILBytes() {}

    /**
     * @return \System\Reflection\Metadata\BlobReader
     */
    public function GetILReader() {}

    /**
     * @param \System\Reflection\Metadata\BlobReader $reader
     * @return \System\Reflection\Metadata\MethodBodyBlock
     */
    public static function Create($reader) {}

}
