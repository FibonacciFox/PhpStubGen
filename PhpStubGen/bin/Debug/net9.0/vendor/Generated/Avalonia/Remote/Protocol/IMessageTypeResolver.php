<?php
declare(strict_types=1);

namespace Avalonia\Remote\Protocol;

/**
 * Stub generated from .NET type Avalonia.Remote.Protocol.IMessageTypeResolver
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IMessageTypeResolver
{
    /**
     * @param \System\Guid $id
     * @return \System\Type
     */
    public function GetByGuid($id);

    /**
     * @param \System\Type $type
     * @return \System\Guid
     */
    public function GetGuid($type);

}
