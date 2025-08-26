<?php
declare(strict_types=1);

namespace System\Drawing\Imaging;

/**
 * Stub generated from .NET type System.Drawing.Imaging.Metafile
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Metafile extends \System\Drawing\Image
{
    /**
     * @method \System\Drawing\Imaging\MetafileHeader GetMetafileHeader(\System\IntPtr $henhmetafile)
     * @method \System\Drawing\Imaging\MetafileHeader GetMetafileHeader(\System\IntPtr $hmetafile, \System\Drawing\Imaging\WmfPlaceableFileHeader $wmfHeader)
     * @method \System\Drawing\Imaging\MetafileHeader GetMetafileHeader(\System\IO\Stream $stream)
     * @method \System\Drawing\Imaging\MetafileHeader GetMetafileHeader(string $fileName)
     */
    /**
     * @return \System\IntPtr
     */
    public function GetHenhmetafile() {}

    /**
     * @return \System\Drawing\Imaging\MetafileHeader
     */
    public function GetMetafileHeader() {}

    /**
     * @param \System\Drawing\Imaging\EmfPlusRecordType $recordType
     * @param int $flags
     * @param int $dataSize
     * @param array $data
     * @return void
     */
    public function PlayRecord($recordType, $flags, $dataSize, $data) {}

}
