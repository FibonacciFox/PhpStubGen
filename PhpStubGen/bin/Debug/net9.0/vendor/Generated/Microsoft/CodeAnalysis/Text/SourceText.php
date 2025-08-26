<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Text;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Text.SourceText
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An abstraction of source text.
 */
abstract class SourceText
{
    /**
     * @var \Microsoft\CodeAnalysis\Text\SourceHashAlgorithm
     * Hash algorithm to use to calculate checksum of the text that's saved to PDB.
     */
    public $ChecksumAlgorithm;

    /**
     * @var \System\Text\Encoding
     * Encoding of the file that the text was read from or is going to be saved to. null if the encoding is unspecified.
     */
    public $Encoding;

    /**
     * @var int
     * The length of the text in characters.
     */
    public $Length;

    /**
     * @var bool
     * Indicates whether this source text can be embedded in the PDB.
     */
    public $CanBeEmbedded;

    /**
     * @var \Microsoft\CodeAnalysis\Text\SourceTextContainer
     * The container of this .
     */
    public $Container;

    /**
     * @var \Microsoft\CodeAnalysis\Text\TextLineCollection
     * The collection of individual text lines.
     */
    public $Lines;

    /**
     * @method \Microsoft\CodeAnalysis\Text\SourceText From(\System\IO\TextReader $reader, int $length, \System\Text\Encoding $encoding, \Microsoft\CodeAnalysis\Text\SourceHashAlgorithm $checksumAlgorithm)
     * @method \Microsoft\CodeAnalysis\Text\SourceText From(\System\IO\Stream $stream, \System\Text\Encoding $encoding, \Microsoft\CodeAnalysis\Text\SourceHashAlgorithm $checksumAlgorithm, bool $throwIfBinaryDetected)
     * @method \Microsoft\CodeAnalysis\Text\SourceText From(\System\IO\Stream $stream, \System\Text\Encoding $encoding, \Microsoft\CodeAnalysis\Text\SourceHashAlgorithm $checksumAlgorithm, bool $throwIfBinaryDetected, bool $canBeEmbedded)
     * @method \Microsoft\CodeAnalysis\Text\SourceText From(array $buffer, int $length, \System\Text\Encoding $encoding, \Microsoft\CodeAnalysis\Text\SourceHashAlgorithm $checksumAlgorithm, bool $throwIfBinaryDetected)
     * @method \Microsoft\CodeAnalysis\Text\SourceText From(array $buffer, int $length, \System\Text\Encoding $encoding, \Microsoft\CodeAnalysis\Text\SourceHashAlgorithm $checksumAlgorithm, bool $throwIfBinaryDetected, bool $canBeEmbedded)
     * @method \Microsoft\CodeAnalysis\Text\SourceText GetSubText(int $start)
     * @method void Write(\System\IO\TextWriter $writer, \Microsoft\CodeAnalysis\Text\TextSpan $span, \System\Threading\CancellationToken $cancellationToken)
     * @method string ToString(\Microsoft\CodeAnalysis\Text\TextSpan $span)
     * @method \Microsoft\CodeAnalysis\Text\SourceText Replace(int $start, int $length, string $newText)
     */
    /**
     * Constructs a  from text in a string.
     * @param string $text Text.
     * @param \System\Text\Encoding $encoding Encoding of the file that the  was read from or is going to be saved to. null if the encoding is unspecified. If the encoding is not specified the resulting  isn't debuggable. If an encoding-less  is written to a file a  shall be used as a default.
     * @param \Microsoft\CodeAnalysis\Text\SourceHashAlgorithm $checksumAlgorithm Hash algorithm to use to calculate checksum of the text that's saved to PDB.
     * @return \Microsoft\CodeAnalysis\Text\SourceText
     */
    public static function From($text, $encoding = null, $checksumAlgorithm = null) {}

    /**
     * Copy a range of characters from this SourceText to a destination array.
     * @param int $sourceIndex
     * @param array $destination
     * @param int $destinationIndex
     * @param int $count
     * @return void
     */
    public function CopyTo($sourceIndex, $destination, $destinationIndex, $count) {}

    /**
     * Gets a  that contains the characters in the specified span of this text.
     * @param \Microsoft\CodeAnalysis\Text\TextSpan $span
     * @return \Microsoft\CodeAnalysis\Text\SourceText
     */
    public function GetSubText($span) {}

    /**
     * Write this  to a text writer.
     * @param \System\IO\TextWriter $textWriter
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return void
     */
    public function Write($textWriter, $cancellationToken = null) {}

    /**
     * Provides a string representation of the SourceText.
     * @return string
     */
    public function ToString() {}

    /**
     * Constructs a new SourceText from this text with the specified changes.
     * @param array $changes
     * @return \Microsoft\CodeAnalysis\Text\SourceText
     */
    public function WithChanges($changes) {}

    /**
     * Returns a new SourceText with the specified span of characters replaced by the new text.
     * @param \Microsoft\CodeAnalysis\Text\TextSpan $span
     * @param string $newText
     * @return \Microsoft\CodeAnalysis\Text\SourceText
     */
    public function Replace($span, $newText) {}

    /**
     * Compares the content with content of another .
     * @param \Microsoft\CodeAnalysis\Text\SourceText $other
     * @return bool
     */
    public function ContentEquals($other) {}

}
