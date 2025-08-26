<?php
declare(strict_types=1);

namespace NGettext\Loaders;

/**
 * Stub generated from .NET type NGettext.Loaders.MoFileParser
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * MO file format parser. See http://www.gnu.org/software/gettext/manual/html_node/MO-Files.html
 */
class MoFileParser
{
    /**
     * @var \System\Text\Encoding
     * Default encoding for decoding all strings in given MO file. Must be binary compatible with US-ASCII to be able to read file headers.
     */
    public $DefaultEncoding;

    /**
     * @var bool
     * Gets or sets a value that indicates whenever the parser can detect file encoding using the Content-Type MIME header.
     */
    public $AutoDetectEncoding;

    /**
     * Parses a GNU MO file from the given stream and loads all available data.
     * @param \System\IO\Stream $stream Stream that contain binary data in the MO file format
     * @return \NGettext\Loaders\MoFile Parsed file data.
     */
    public function Parse($stream) {}

}
