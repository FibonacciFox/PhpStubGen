<?php
declare(strict_types=1);

namespace NGettext\Loaders;

/**
 * Stub generated from .NET type NGettext.Loaders.MoFile
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a parsed MO file data.
 */
class MoFile
{
    /**
     * @var \System\Version
     * Gets parsed file's format revision.
     */
    public $FormatRevision;

    /**
     * @var bool
     * Gets a value that indicates whenever loaded file was in the BigEndian format.
     */
    public $BigEndian;

    /**
     * @var \System\Text\Encoding
     * Gets or sets file's encoding.
     */
    public $Encoding;

}
