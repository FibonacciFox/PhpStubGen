<?php
declare(strict_types=1);

namespace System\Drawing\Imaging;

/**
 * Stub generated from .NET type System.Drawing.Imaging.PlayRecordCallback
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PlayRecordCallback extends \System\MulticastDelegate
{
    /**
     * @param \System\Drawing\Imaging\EmfPlusRecordType $recordType
     * @param int $flags
     * @param int $dataSize
     * @param \System\IntPtr $recordData
     * @return void
     */
    public function Invoke($recordType, $flags, $dataSize, $recordData) {}

    /**
     * @param \System\Drawing\Imaging\EmfPlusRecordType $recordType
     * @param int $flags
     * @param int $dataSize
     * @param \System\IntPtr $recordData
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($recordType, $flags, $dataSize, $recordData, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
