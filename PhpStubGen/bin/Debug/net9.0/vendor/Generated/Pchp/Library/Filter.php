<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Filter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Filter
{
    /**
     * Gets external variables and optionally filters them.
     * @param int $type
     * @param \Pchp\Core\PhpValue $definition
     * @param bool $add_empty
     * @return \Pchp\Core\PhpValue
     */
    public static function filter_input_array($type, $definition = null, $add_empty = null) {}

    /**
     * Returns the filter ID belonging to a named filter.
     * @param string $filtername
     * @return int
     */
    public static function filter_id($filtername) {}

    /**
     * Returns a list of all supported filters.
     * @return \Pchp\Core\PhpArray
     */
    public static function filter_list() {}

    /**
     * Gets multiple variables and optionally filters them.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $array
     * @param \Pchp\Core\PhpValue $options
     * @param bool $add_empty
     * @return \Pchp\Core\PhpValue
     */
    public static function filter_var_array($ctx, $array, $options = null, $add_empty = null) {}

    /**
     * Gets a specific external variable by name and optionally filters it.
     * @param \Pchp\Core\Context $context
     * @param \Pchp\Library\Filter\FilterInput $type
     * @param string $variable_name
     * @param int $filter
     * @param \Pchp\Core\PhpValue $options
     * @return \Pchp\Core\PhpValue
     */
    public static function filter_input($context, $type, $variable_name, $filter = null, $options = null) {}

    /**
     * Checks if variable of specified type exists
     * @param \Pchp\Core\Context $context
     * @param \Pchp\Library\Filter\FilterInput $type
     * @param string $variable_name
     * @return bool
     */
    public static function filter_has_var($context, $type, $variable_name) {}

    /**
     * Filters a variable with a specified filter.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpValue $variable Value to filter.
     * @param int $filter The ID of the filter to apply.
     * @param \Pchp\Core\PhpValue $options Associative array of options or bitwise disjunction of flags. If filter accepts options, flags can be provided in "flags" field of array. For the "callback" filter, callback type should be passed. The callback must accept one argument, the value to be filtered, and return the value after filtering/sanitizing it.
     * @return \Pchp\Core\PhpValue Returns the filtered data, or false if the filter fails.
     */
    public static function filter_var($ctx, $variable, $filter = null, $options = null) {}

}
