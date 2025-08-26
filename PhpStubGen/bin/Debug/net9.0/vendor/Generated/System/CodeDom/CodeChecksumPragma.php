<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeChecksumPragma
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a code checksum pragma code entity.
 */
class CodeChecksumPragma extends \System\CodeDom\CodeDirective
{
    /**
     * @var string
     * Gets or sets the path to the checksum file.
     */
    public $FileName;

    /**
     * @var \System\Guid
     * Gets or sets a GUID that identifies the checksum algorithm to use.
     */
    public $ChecksumAlgorithmId;

    /**
     * @var array
     * Gets or sets the value of the data for the checksum calculation.
     */
    public $ChecksumData;

}
