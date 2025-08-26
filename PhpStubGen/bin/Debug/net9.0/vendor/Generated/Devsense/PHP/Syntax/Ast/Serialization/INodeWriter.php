<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast\Serialization;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.Serialization.INodeWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface INodeWriter
{
    /**
     * @param string $nodeType
     * @param array $properties
     * @return void
     */
    public function Serialize($nodeType, $properties);

    /**
     * @param string $nodeType
     * @param array $properties
     * @return void
     */
    public function StartSerialize($nodeType, $properties);

    /**
     * @param array $properties
     * @return void
     */
    public function EndSerialize($properties);

}
