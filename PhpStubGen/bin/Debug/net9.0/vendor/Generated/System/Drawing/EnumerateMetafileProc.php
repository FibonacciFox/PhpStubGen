<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.Graphics.EnumerateMetafileProc
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class EnumerateMetafileProc extends \System\MulticastDelegate
{
    /**
     * @param \System\Drawing\Imaging\EmfPlusRecordType $recordType
     * @param int $flags
     * @param int $dataSize
     * @param \System\IntPtr $data
     * @param \System\Drawing\Imaging\PlayRecordCallback $callbackData
     * @return bool
     */
    public function Invoke($recordType, $flags, $dataSize, $data, $callbackData) {}

    /**
     * @param \System\Drawing\Imaging\EmfPlusRecordType $recordType
     * @param int $flags
     * @param int $dataSize
     * @param \System\IntPtr $data
     * @param \System\Drawing\Imaging\PlayRecordCallback $callbackData
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($recordType, $flags, $dataSize, $data, $callbackData, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return bool
     */
    public function EndInvoke($result) {}

}
