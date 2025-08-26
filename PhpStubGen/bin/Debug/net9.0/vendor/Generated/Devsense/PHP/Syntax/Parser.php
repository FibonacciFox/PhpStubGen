<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Parser
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Parser
{
    /**
     * @return void
     */
    public function Clear() {}

    /**
     * Creates type reference from a given qualified name. The given name will be translated using current naming context.
     * @param \Devsense\PHP\Syntax\QualifiedNameRef $tname
     * @param bool $allowPrimitiveTypes
     * @return \Devsense\PHP\Syntax\Ast\TypeRef
     */
    public function CreateTypeRef($tname, $allowPrimitiveTypes = null) {}

    /**
     * @return bool
     */
    public function Parse() {}

    /**
     * @return \System\Type
     */
    public function GetType() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
