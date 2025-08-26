<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Emit;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Emit.EmitOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents compilation emit options.
 */
class EmitOptions
{
    /**
     * @var bool
     * True to emit an assembly excluding executable code such as method bodies.
     */
    public $EmitMetadataOnly;

    /**
     * @var bool
     * Tolerate errors, producing a PE stream and a success result even in the presence of (some) errors.
     */
    public $TolerateErrors;

    /**
     * @var bool
     * Unless set (private) members that don't affect the language semantics of the resulting assembly will be excluded when emitting metadata-only assemblies as primary output (with  on). If emitting a secondary output, this flag is required to be false.
     */
    public $IncludePrivateMembers;

    /**
     * @var \Microsoft\CodeAnalysis\SubsystemVersion
     * Subsystem version
     */
    public $SubsystemVersion;

    /**
     * @var int
     * Specifies the size of sections in the output file.
     */
    public $FileAlignment;

    /**
     * @var bool
     * True to enable high entropy virtual address space for the output binary.
     */
    public $HighEntropyVirtualAddressSpace;

    /**
     * @var int
     * Specifies the preferred base address at which to load the output DLL.
     */
    public $BaseAddress;

    /**
     * @var \Microsoft\CodeAnalysis\Emit\DebugInformationFormat
     * Debug information format.
     */
    public $DebugInformationFormat;

    /**
     * @var string
     * Assembly name override - file name and extension. If not specified the compilation name is used.
     */
    public $OutputNameOverride;

    /**
     * @var string
     * The name of the PDB file to be embedded in the PE image, or null to use the default.
     */
    public $PdbFilePath;

    /**
     * @var \System\Security\Cryptography\HashAlgorithmName
     * A crypto hash algorithm used to calculate PDB Checksum stored in the PE/COFF File. If not specified (the value is default(HashAlgorithmName)) the checksum is not calculated.
     */
    public $PdbChecksumAlgorithm;

    /**
     * @var string
     * Runtime metadata version.
     */
    public $RuntimeMetadataVersion;

    /**
     * @var \System\Text\Encoding
     * The encoding used to parse source files that do not have a Byte Order Mark. If specified, is stored in the emitted PDB in order to allow recreating the original compilation.
     */
    public $DefaultSourceFileEncoding;

    /**
     * @var \System\Text\Encoding
     * If  is not specified, the encoding used to parse source files that do not declare their encoding via Byte Order Mark and are not UTF8-encoded.
     */
    public $FallbackSourceFileEncoding;

    /**
     * @method bool Equals(\Microsoft\CodeAnalysis\Emit\EmitOptions $other)
     */
    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param bool $value
     * @return \Microsoft\CodeAnalysis\Emit\EmitOptions
     */
    public function WithEmitMetadataOnly($value) {}

    /**
     * @param string $path
     * @return \Microsoft\CodeAnalysis\Emit\EmitOptions
     */
    public function WithPdbFilePath($path) {}

    /**
     * @param \System\Security\Cryptography\HashAlgorithmName $name
     * @return \Microsoft\CodeAnalysis\Emit\EmitOptions
     */
    public function WithPdbChecksumAlgorithm($name) {}

    /**
     * @param string $outputName
     * @return \Microsoft\CodeAnalysis\Emit\EmitOptions
     */
    public function WithOutputNameOverride($outputName) {}

    /**
     * @param \Microsoft\CodeAnalysis\Emit\DebugInformationFormat $format
     * @return \Microsoft\CodeAnalysis\Emit\EmitOptions
     */
    public function WithDebugInformationFormat($format) {}

    /**
     * Sets the byte alignment for portable executable file sections.
     * @param int $value Can be one of the following values: 0, 512, 1024, 2048, 4096, 8192
     * @return \Microsoft\CodeAnalysis\Emit\EmitOptions
     */
    public function WithFileAlignment($value) {}

    /**
     * @param int $value
     * @return \Microsoft\CodeAnalysis\Emit\EmitOptions
     */
    public function WithBaseAddress($value) {}

    /**
     * @param bool $value
     * @return \Microsoft\CodeAnalysis\Emit\EmitOptions
     */
    public function WithHighEntropyVirtualAddressSpace($value) {}

    /**
     * @param \Microsoft\CodeAnalysis\SubsystemVersion $subsystemVersion
     * @return \Microsoft\CodeAnalysis\Emit\EmitOptions
     */
    public function WithSubsystemVersion($subsystemVersion) {}

    /**
     * @param string $version
     * @return \Microsoft\CodeAnalysis\Emit\EmitOptions
     */
    public function WithRuntimeMetadataVersion($version) {}

    /**
     * @param bool $value
     * @return \Microsoft\CodeAnalysis\Emit\EmitOptions
     */
    public function WithTolerateErrors($value) {}

    /**
     * @param bool $value
     * @return \Microsoft\CodeAnalysis\Emit\EmitOptions
     */
    public function WithIncludePrivateMembers($value) {}

    /**
     * @param \System\Text\Encoding $defaultSourceFileEncoding
     * @return \Microsoft\CodeAnalysis\Emit\EmitOptions
     */
    public function WithDefaultSourceFileEncoding($defaultSourceFileEncoding) {}

    /**
     * @param \System\Text\Encoding $fallbackSourceFileEncoding
     * @return \Microsoft\CodeAnalysis\Emit\EmitOptions
     */
    public function WithFallbackSourceFileEncoding($fallbackSourceFileEncoding) {}

}
