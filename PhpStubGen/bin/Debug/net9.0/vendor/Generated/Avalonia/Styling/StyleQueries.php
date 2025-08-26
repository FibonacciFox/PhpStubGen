<?php
declare(strict_types=1);

namespace Avalonia\Styling;

/**
 * Stub generated from .NET type Avalonia.Styling.StyleQueries
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension methods for .
 */
abstract class StyleQueries
{
    /**
     * Returns a query which matches the device width with a value.
     * @param \Avalonia\Styling\StyleQuery $previous The previous query.
     * @param \Avalonia\Styling\StyleQueryComparisonOperator $operator The operator to match the device width
     * @param float $value The width to match
     * @return \Avalonia\Styling\StyleQuery The query.
     */
    public static function Width($previous, $operator, $value) {}

    /**
     * Returns a query which matches the device height with a value.
     * @param \Avalonia\Styling\StyleQuery $previous The previous query.
     * @param \Avalonia\Styling\StyleQueryComparisonOperator $operator The operator to match the device height
     * @param float $value The height to match
     * @return \Avalonia\Styling\StyleQuery The query.
     */
    public static function Height($previous, $operator, $value) {}

    /**
     * Returns a query which ORs queries.
     * @param array $queries The queries to be OR'd.
     * @return \Avalonia\Styling\StyleQuery The query.
     */
    public static function Or($queries) {}

    /**
     * Returns a query which ANDs queries.
     * @param array $queries The queries to be AND'd.
     * @return \Avalonia\Styling\StyleQuery The query.
     */
    public static function And($queries) {}

}
