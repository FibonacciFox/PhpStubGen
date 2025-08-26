<?php
declare(strict_types=1);

namespace Microsoft\SqlServer\Server;

/**
 * Stub generated from .NET type Microsoft.SqlServer.Server.IBinarySerialize
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides custom implementation for user-defined type (UDT) and user-defined aggregate serialization and deserialization.
 */
interface IBinarySerialize
{
    /**
     * Generates a user-defined type (UDT) or user-defined aggregate from its binary form.
     * @param \System\IO\BinaryReader $r The  stream from which the object is deserialized.
     * @return void
     */
    public function Read($r);

    /**
     * Converts a user-defined type (UDT) or user-defined aggregate into its binary format so that it may be persisted.
     * @param \System\IO\BinaryWriter $w The  stream to which the UDT or user-defined aggregate is serialized.
     * @return void
     */
    public function Write($w);

}
