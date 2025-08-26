<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.EmbeddedText
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents text to be embedded in a PDB.
 */
class EmbeddedText
{
    /**
     * @var string
     * The path to the file to embed.
     */
    public $FilePath;

    /**
     * @var \Microsoft\CodeAnalysis\Text\SourceHashAlgorithm
     * Hash algorithm to use to calculate checksum of the text that's saved to PDB.
     */
    public $ChecksumAlgorithm;

    /**
     * Constructs a  for embedding the given .
     * @param string $filePath The file path (pre-normalization) to use in the PDB.
     * @param \Microsoft\CodeAnalysis\Text\SourceText $text The source text to embed.
     * @return \Microsoft\CodeAnalysis\EmbeddedText
     */
    public static function FromSource($filePath, $text) {}

    /**
     * Constructs an  from stream content.
     * @param string $filePath The file path (pre-normalization) to use in the PDB.
     * @param \System\IO\Stream $stream The stream.
     * @param \Microsoft\CodeAnalysis\Text\SourceHashAlgorithm $checksumAlgorithm Hash algorithm to use to calculate checksum of the text that's saved to PDB.
     * @return \Microsoft\CodeAnalysis\EmbeddedText
     */
    public static function FromStream($filePath, $stream, $checksumAlgorithm = null) {}

}
