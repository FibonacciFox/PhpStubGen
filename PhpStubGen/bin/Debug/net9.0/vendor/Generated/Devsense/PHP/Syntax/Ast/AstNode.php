<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.AstNode
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for all AST nodes.
 */
abstract class AstNode implements \Devsense\PHP\Syntax\Ast\IAstNode, \Devsense\PHP\Syntax\IPropertyCollection
{
    /**
     * @var \Devsense\PHP\Syntax\IPropertyCollection
     * Gets property collection associated with this node.
     */
    public $Properties;

    /**
     * @return \Devsense\PHP\Syntax\IPropertyCollection
     */
    public function get_Properties() {}

    /**
     * Sets property into collection.
     * @param \System\Object $key Key to the property, cannot be null.
     * @param \System\Object $value Value.
     * @return void
     */
    public function SetProperty($key, $value) {}

    /**
     * Gets property from the collection.
     * @param \System\Object $key Key to the property, cannot be null.
     * @return \System\Object Property value or null if property does not exist.
     */
    public function GetProperty($key) {}

    /**
     * Removes property from the collection.
     * @param \System\Object $key Key to the property.
     * @return bool True if property was found and removed, otherwise false.
     */
    public function RemoveProperty($key) {}

    /**
     * Clear the collection of properties.
     * @return void
     */
    public function ClearProperties() {}

    /**
     * @param \System\Object $key
     * @return \System\Object
     */
    public function get_Item($key) {}

    /**
     * @param \System\Object $key
     * @param \System\Object $value
     * @return void
     */
    public function set_Item($key, $value) {}

}
