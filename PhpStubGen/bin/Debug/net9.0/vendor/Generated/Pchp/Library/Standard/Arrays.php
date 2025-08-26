<?php
declare(strict_types=1);

namespace Pchp\Library\Standard;

/**
 * Stub generated from .NET type Pchp.Library.Standard.Arrays
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implements PHP array functions.
 */
abstract class Arrays
{
    /**
     * @method bool in_array(\Pchp\Core\PhpValue $needle, \Pchp\Core\PhpArray $haystack, bool $strict)
     * @method \Pchp\Core\PhpArray range(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $low, \Pchp\Core\PhpValue $high)
     * @method \Pchp\Core\PhpArray range(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $low, \Pchp\Core\PhpValue $high, \Pchp\Core\PhpValue $step)
     * @method \Pchp\Core\PhpArray array_change_key_case(\Pchp\Core\PhpArray $array, \Pchp\Library\Standard\LetterCase $keyCase)
     * @method \Pchp\Core\PhpArray array_keys(\Pchp\Core\PhpArray $array, \Pchp\Core\PhpValue $searchValue, bool $strict)
     * @method \Pchp\Core\PhpValue array_reduce(\Pchp\Core\Context $ctx, \Pchp\Core\PhpArray $array, \Pchp\Core\IPhpCallable $function, \Pchp\Core\PhpValue $initialValue)
     * @method \Pchp\Core\PhpArray array_filter(\Pchp\Core\Context $ctx, \Pchp\Core\PhpArray $array, \Pchp\Core\IPhpCallable $callback, \Pchp\Library\Standard\Arrays\ArrayFilterFlags $flag)
     */
    /**
     * Retrieves a value being pointed by an array intrinsic enumerator.
     * @param \Pchp\Core\PhpArray $array The array which current value to return.
     * @return \Pchp\Core\PhpValue False, if the intrinsic enumerator is behind the last item of , otherwise the value being pointed by the enumerator (beware of values which are false!).
     */
    public static function current($array) {}

    /**
     * Retrieves a value being pointed by an array intrinsic enumerator.
     * @param \Pchp\Core\PhpArray $array The array which current value to return.
     * @return \System\Object False if the intrinsic enumerator is behind the last item of , otherwise the value being pointed by the enumerator (beware of values which are false!).
     */
    public static function pos($array) {}

    /**
     * Retrieves a key being pointed by an array intrinsic enumerator.
     * @param \Pchp\Core\PhpArray $array The array which current key to return.
     * @return \Pchp\Core\PhpValue Null, if the intrinsic enumerator is behind the last item of , otherwise the key being pointed by the enumerator.
     */
    public static function key($array) {}

    /**
     * Advances array intrinsic enumerator one item forward.
     * @param \Pchp\Core\PhpArray $array The array which intrinsic enumerator to advance.
     * @return \Pchp\Core\PhpValue The value being pointed by the enumerator after it has been advanced or false if the enumerator has moved behind the last item of .
     */
    public static function next($array) {}

    /**
     * Moves array intrinsic enumerator one item backward.
     * @param \Pchp\Core\PhpArray $array The array which intrinsic enumerator to move.
     * @return \Pchp\Core\PhpValue The value being pointed by the enumerator after it has been moved or false if the enumerator has moved before the first item of .
     */
    public static function prev($array) {}

    /**
     * Moves array intrinsic enumerator so it will point to the last item of the array.
     * @param \Pchp\Core\PhpArray $array The array which intrinsic enumerator to move.
     * @return \Pchp\Core\PhpValue The last value in the  or false if is empty.
     */
    public static function end($array) {}

    /**
     * Moves array intrinsic enumerator so it will point to the first item of the array.
     * @param \Pchp\Core\PhpArray $array The array which intrinsic enumerator to move.
     * @return \Pchp\Core\PhpValue The first value in the  or false if is empty.
     */
    public static function reset($array) {}

    /**
     * Removes the last item from an array and returns it.
     * @param \Pchp\Core\PhpArray $array The array whcih item to pop.
     * @return \Pchp\Core\PhpValue The last item of  or a null reference if it is empty.
     */
    public static function array_pop($array) {}

    /**
     * Adds multiple items into an array.
     * @param \Pchp\Core\PhpArray $array The array where to add values.
     * @param array $vars The array of values to add.
     * @return int The number of items in array after all items was added.
     */
    public static function array_push($array, $vars) {}

    /**
     * Removes the first item of an array and reindex integer keys starting from zero.
     * @param \Pchp\Core\PhpArray $array The array to be shifted.
     * @return \Pchp\Core\PhpValue The removed object.
     */
    public static function array_shift($array) {}

    /**
     * Inserts specified items before the first item of an array and reindex integer keys starting from zero.
     * @param \Pchp\Core\PhpArray $array The array to be unshifted.
     * @param array $vars Variables to be inserted.
     * @return int The number of items in resulting array.
     */
    public static function array_unshift($array, $vars) {}

    /**
     * Returns array which elements are taken from a specified one in reversed order.
     * @param \Pchp\Core\PhpArray $array The array to be reversed.
     * @param bool $preserveKeys Whether keys should be left untouched. If set to false then integer keys are reindexed starting from zero.
     * @return \Pchp\Core\PhpArray The array  with items in reversed order.
     */
    public static function array_reverse($array, $preserveKeys = null) {}

    /**
     * Retrieves a slice of specified array.
     * @param \Pchp\Core\PhpArray $array The array which slice to get.
     * @param int $offset The relativized offset of the first item of the slice.
     * @param \Pchp\Core\PhpValue $length The relativized length of the slice. Default NULL results in the maximum length.
     * @param bool $preserveKeys Whether to preserve integer keys. If false, the integer keys are reset.
     * @return \Pchp\Core\PhpArray The slice of .
     */
    public static function array_slice($array, $offset, $length = null, $preserveKeys = null) {}

    /**
     * Replaces a slice of an array with specified item(s).
     * @param \Pchp\Core\PhpArray $array
     * @param int $offset
     * @param \Pchp\Core\PhpValue $length
     * @param \Pchp\Core\PhpValue $replacement
     * @return \Pchp\Core\PhpArray
     */
    public static function array_splice($array, $offset, $length = null, $replacement = null) {}

    /**
     * Randomizes the order of elements in the array using PhpMath random numbers generator.
     * @param \Pchp\Core\PhpArray $array
     * @return bool True on success, False on failure.
     */
    public static function shuffle($array) {}

    /**
     * Chooses specified number of keys from an array at random.
     * @param \Pchp\Core\PhpArray $array The  from which to choose.
     * @param int $count The number of items to choose.
     * @return \Pchp\Core\PhpValue Either  of chosen keys ( > 1) or a single key.
     */
    public static function array_rand($array, $count = null) {}

    /**
     * Checks if a key exists in the array.
     * @param \Pchp\Core\IntStringKey $key The key to be searched for.
     * @param \Pchp\Core\PhpArray $array The array where to search for the key.
     * @return bool Whether the  exists in the .
     */
    public static function array_key_exists($key, $array) {}

    /**
     * Alias of .
     * @param \Pchp\Core\IntStringKey $key
     * @param \Pchp\Core\PhpArray $array
     * @return bool
     */
    public static function key_exists($key, $array) {}

    /**
     * Checks if a value exists in an array.
     * @param \Pchp\Core\PhpValue $needle The value to search for.
     * @param \Pchp\Core\PhpArray $haystack The  where to search.
     * @return bool Whether there is the  value in the .
     */
    public static function in_array($needle, $haystack) {}

    /**
     * Searches the array for a given value and returns the corresponding key if successful.
     * @param \Pchp\Core\PhpValue $needle The value to search for.
     * @param \Pchp\Core\PhpArray $haystack The  where to search.
     * @param bool $strict Whether strict comparison method (operator ===) is used for comparing values.
     * @return \Pchp\Core\PhpValue The key associated with the  or false if there is no such key.
     */
    public static function array_search($needle, $haystack, $strict = null) {}

    /**
     * Gets value indicating the given array is keyd from 0.. without holes.
     * @param \Pchp\Core\PhpArray $array Array instance, cannot be null.
     * @return bool
     */
    public static function array_is_list($array) {}

    /**
     * Creates a new array filled with a specified value.
     * @param int $startIndex The value of the key of the first item in the array.
     * @param int $count The number of items in the array.
     * @param \Pchp\Core\PhpValue $value The value copied to all items in the array.
     * @return \Pchp\Core\PhpArray The array.
     */
    public static function array_fill($startIndex, $count, $value) {}

    /**
     * @param \Pchp\Core\PhpArray $keys
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\PhpArray
     */
    public static function array_fill_keys($keys, $value) {}

    /**
     * Pads array to the specified length with a value. If the length is negative adds |length| elements at beginning otherwise adds elements at the end. Values with integer keys that are contained in the source array are inserted to the resulting one with new integer keys counted from zero (or from |length| if length negative).
     * @param \Pchp\Core\PhpArray $array The source array.
     * @param int $length The length of the resulting array.
     * @param \Pchp\Core\PhpValue $value The value to add in array.
     * @return \Pchp\Core\PhpArray Padded array.
     */
    public static function array_pad($array, $length, $value) {}

    /**
     * Get the first key of the given array without affecting the internal array pointer.
     * @param \Pchp\Core\PhpArray $array
     * @return \Pchp\Core\PhpValue Returns the first key of array if the array is not empty. Otherwise NULL.
     */
    public static function array_key_first($array) {}

    /**
     * Get the last key of the given array without affecting the internal array pointer.
     * @param \Pchp\Core\PhpArray $array
     * @return \Pchp\Core\PhpValue Returns the first key of array if the array is not empty. Otherwise NULL.
     */
    public static function array_key_last($array) {}

    /**
     * Creates an array containing range of elements with step 1.
     * @param int $low Lower bound of the interval.
     * @param int $high Upper bound of the interval.
     * @return \Pchp\Core\PhpArray The array.
     */
    public static function range($low, $high) {}

    /**
     * Sorts an array using specified comparison method for comparing values.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpArray $array The array to be sorted.
     * @param \Pchp\Library\Standard\ComparisonMethod $flags The method to be used for comparison of values.
     * @return bool True on success, False on failure.
     */
    public static function sort($ctx, $array, $flags = null) {}

    /**
     * Sorts an array using specified comparison method for comparing values preserving key-value associations.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpArray $array The array to be sorted.
     * @param \Pchp\Library\Standard\ComparisonMethod $flags The method to be used for comparison of values.
     * @return bool True on success, False on failure.
     */
    public static function asort($ctx, $array, $flags = null) {}

    /**
     * Sorts an array using specified comparison method for comparing keys.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpArray $array The array to be sorted.
     * @param \Pchp\Library\Standard\ComparisonMethod $flags The method to be used for comparison of keys.
     * @return bool True on success, False on failure.
     */
    public static function ksort($ctx, $array, $flags = null) {}

    /**
     * Sorts an array using specified comparison method for comparing values in reverse order.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpArray $array The array to be sorted.
     * @param \Pchp\Library\Standard\ComparisonMethod $flags The method to be used for comparison of keys.
     * @return bool True on success, False on failure.
     */
    public static function rsort($ctx, $array, $flags = null) {}

    /**
     * Sorts an array using specified comparison method for comparing values in reverse order preserving key-value associations.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpArray $array The array to be sorted.
     * @param \Pchp\Library\Standard\ComparisonMethod $flags The method to be used for comparison of values.
     * @return bool True on success, False on failure.
     */
    public static function arsort($ctx, $array, $flags = null) {}

    /**
     * Sorts an array using specified comparison method for comparing keys in reverse order.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpArray $array The array to be sorted.
     * @param \Pchp\Library\Standard\ComparisonMethod $flags The method to be used for comparison of keys.
     * @return bool True on success, False on failure.
     */
    public static function krsort($ctx, $array, $flags = null) {}

    /**
     * Sorts an array using user comparison callback for comparing values.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpArray $array The array to be sorted.
     * @param \Pchp\Core\IPhpCallable $callback The user callback to be used for comparison of values.
     * @return bool True on success, False on failure.
     */
    public static function usort($ctx, $array, $callback) {}

    /**
     * Sorts an array user comparison callback method for comparing values preserving key-value associations.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpArray $array The array to be sorted.
     * @param \Pchp\Core\IPhpCallable $callback The user callback to be used for comparison of values.
     * @return bool True on success, False on failure.
     */
    public static function uasort($ctx, $array, $callback) {}

    /**
     * Sorts an array using user comparison callback for comparing keys.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpArray $array The array to be sorted.
     * @param \Pchp\Core\IPhpCallable $callback The user callback to be used for comparison of values.
     * @return bool True on success, False on failure.
     */
    public static function uksort($ctx, $array, $callback) {}

    /**
     * Sorts an array using case sensitive natural comparison method for comparing values preserving key-value association.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpArray $array The array to be sorted.
     * @return bool True on success, False on failure.
     */
    public static function natsort($ctx, $array) {}

    /**
     * Sorts an array using case insensitive natural comparison method for comparing values preserving key-value association.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpArray $array The array to be sorted.
     * @return bool True on success, False on failure.
     */
    public static function natcasesort($ctx, $array) {}

    /**
     * Sort multiple arrays.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpArray $array1 The first array to be sorted.
     * @param array $args Arrays to be sorted along with flags affecting sort order and comparison methods to be used. See PHP manual for more details.
     * @return bool Whether arrays were sorted successfully.
     */
    public static function array_multisort($ctx, $array1, $args) {}

    /**
     * Computes the difference of arrays.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpArray $array The array from which to take items away.
     * @param array $arrays The arrays to be differentiated.
     * @return \Pchp\Core\PhpArray The array containing all the entries of  that are not present in any of the .
     */
    public static function array_diff($ctx, $array, $arrays) {}

    /**
     * Computes the intersection of arrays.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $array
     * @param array $arrays
     * @return \Pchp\Core\PhpArray
     */
    public static function array_intersect($ctx, $array, $arrays) {}

    /**
     * Computes the difference of arrays.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpArray $array The array from which to take items away.
     * @param array $arrays The arrays to be differentiated.
     * @return \Pchp\Core\PhpArray The array containing all the entries of  that are not present in any of the .
     */
    public static function array_diff_assoc($ctx, $array, $arrays) {}

    /**
     * Computes the intersection of arrays.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $array
     * @param array $arrays
     * @return \Pchp\Core\PhpArray
     */
    public static function array_intersect_assoc($ctx, $array, $arrays) {}

    /**
     * Computes the difference of arrays.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpArray $array The array from which to take items away.
     * @param array $arrays The arrays to be differentiated.
     * @return \Pchp\Core\PhpArray The array containing all the entries of  that are not present in any of the .
     */
    public static function array_diff_key($ctx, $array, $arrays) {}

    /**
     * Computes the intersection of arrays.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $array
     * @param array $arrays
     * @return \Pchp\Core\PhpArray
     */
    public static function array_intersect_key($ctx, $array, $arrays) {}

    /**
     * Computes the difference of arrays using a specified key comparer.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $array
     * @param \Pchp\Core\PhpArray $array0
     * @param array $arraysAndComparer
     * @return \Pchp\Core\PhpArray
     */
    public static function array_diff_ukey($ctx, $array, $array0, $arraysAndComparer) {}

    /**
     * Computes the intersection of arrays using a specified key comparer.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $array
     * @param \Pchp\Core\PhpArray $array0
     * @param array $arraysAndComparer
     * @return \Pchp\Core\PhpArray
     */
    public static function array_intersect_ukey($ctx, $array, $array0, $arraysAndComparer) {}

    /**
     * Computes the difference of arrays using a specified comparer.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $array1
     * @param \Pchp\Core\PhpArray $array2
     * @param array $arraysAndComparer
     * @return \Pchp\Core\PhpArray
     */
    public static function array_udiff($ctx, $array1, $array2, $arraysAndComparer) {}

    /**
     * Computes the intersection of arrays using a specified comparer.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $array
     * @param \Pchp\Core\PhpArray $array0
     * @param array $arraysAndComparer
     * @return \Pchp\Core\PhpArray
     */
    public static function array_uintersect($ctx, $array, $array0, $arraysAndComparer) {}

    /**
     * Computes the difference of arrays using a specified comparer.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $array
     * @param \Pchp\Core\PhpArray $array0
     * @param array $arraysAndComparer
     * @return \Pchp\Core\PhpArray
     */
    public static function array_udiff_assoc($ctx, $array, $array0, $arraysAndComparer) {}

    /**
     * Computes the intersection of arrays using a specified comparer.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $array
     * @param \Pchp\Core\PhpArray $array0
     * @param array $arraysAndComparer
     * @return \Pchp\Core\PhpArray
     */
    public static function array_uintersect_assoc($ctx, $array, $array0, $arraysAndComparer) {}

    /**
     * Computes the difference of arrays using a specified comparer.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $array
     * @param \Pchp\Core\PhpArray $array0
     * @param array $arraysAndComparer
     * @return \Pchp\Core\PhpArray
     */
    public static function array_diff_uassoc($ctx, $array, $array0, $arraysAndComparer) {}

    /**
     * Computes the intersection of arrays using a specified comparer.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $array
     * @param \Pchp\Core\PhpArray $array0
     * @param array $arraysAndComparer
     * @return \Pchp\Core\PhpArray
     */
    public static function array_intersect_uassoc($ctx, $array, $array0, $arraysAndComparer) {}

    /**
     * Computes the difference of arrays using specified comparers.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $array
     * @param \Pchp\Core\PhpArray $array0
     * @param array $arraysAndComparers
     * @return \Pchp\Core\PhpArray
     */
    public static function array_udiff_uassoc($ctx, $array, $array0, $arraysAndComparers) {}

    /**
     * Computes the intersection of arrays using specified comparers.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $array
     * @param \Pchp\Core\PhpArray $array0
     * @param array $arraysAndComparers
     * @return \Pchp\Core\PhpArray
     */
    public static function array_uintersect_uassoc($ctx, $array, $array0, $arraysAndComparers) {}

    /**
     * Return the values from a single column in the input array.
     * @param \Pchp\Core\PhpArray $input A multi-dimensional array or an array of objects from which to pull a column of values from.
     * @param \Pchp\Core\PhpValue $column_key The column of values to return. This value may be an integer key of the column you wish to retrieve, or it may be a string key name for an associative array or property name. It may also be NULL to return complete arrays or objects (this is useful together with index_key to reindex the array).
     * @param \Pchp\Core\PhpValue $index_key The column to use as the index/keys for the returned array. This value may be the integer key of the column, or it may be the string key name.
     * @return \Pchp\Core\PhpArray Returns an array of values representing a single column from the input array.
     */
    public static function array_column($input, $column_key, $index_key = null) {}

    /**
     * Merges one or more arrays. Integer keys are changed to new ones, string keys are preserved. Values associated with existing string keys are be overwritten.
     * @param array $arrays Arrays to be merged.
     * @return \Pchp\Core\PhpArray The  containing items from all . Returns null in case of error.
     */
    public static function array_merge($arrays) {}

    /**
     * Merges arrays recursively.
     * @param \Pchp\Core\PhpArray $array The first array to merge.
     * @param array $arrays The next arrays to merge.
     * @return \Pchp\Core\PhpArray An array containing items of all specified arrays.
     */
    public static function array_merge_recursive($array, $arrays) {}

    /**
     * Converts string keys in  to lower case.
     * @param \Pchp\Core\PhpArray $array The  to be converted.
     * @return \Pchp\Core\PhpArray The copy of  with all string keys lower cased.
     */
    public static function array_change_key_case($array) {}

    /**
     * Splits an array into chunks.
     * @param \Pchp\Core\PhpArray $array The array to be split.
     * @param int $size The number of items in each chunk (except for the last one where can be lesser items).
     * @param bool $preserveKeys Whether to preserve keys in chunks.
     * @return \Pchp\Core\PhpArray The array containing chunks indexed by integers starting from zero.
     */
    public static function array_chunk($array, $size, $preserveKeys = null) {}

    /**
     * Counts frequency of each value in an array.
     * @param \Pchp\Core\PhpArray $array The array which values to count.
     * @return \Pchp\Core\PhpArray The array which keys are values of  and values are their frequency.
     */
    public static function array_count_values($array) {}

    /**
     * Removes duplicate values from an array.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpArray $array The array which duplicate values to remove.
     * @param \Pchp\Library\Standard\ComparisonMethod $sortFlags Specifies how the values are compared to be identical.
     * @return \Pchp\Core\PhpArray A copy of  without duplicated values.
     */
    public static function array_unique($ctx, $array, $sortFlags = null) {}

    /**
     * Swaps all keys and their associated values in an array.
     * @param \Pchp\Core\PhpArray $array The array.
     * @return \Pchp\Core\PhpArray An array containing entries which keys are values from the and which values are the corresponding keys.
     */
    public static function array_flip($array) {}

    /**
     * Retrieves an array of keys contained in a given array.
     * @param \Pchp\Core\PhpArray $array An array which keys to get.
     * @return \Pchp\Core\PhpArray of 's keys. Keys in returned array are successive integers starting from zero.
     */
    public static function array_keys($array) {}

    /**
     * Retrieves an array of values contained in a given array.
     * @param \Pchp\Core\PhpArray $array An array which values to get.
     * @return \Pchp\Core\PhpArray A copy of  with all keys indexed starting from zero.
     */
    public static function array_values($array) {}

    /**
     * Creates an array using one array for its keys and the second for its values.
     * @param \Pchp\Core\PhpArray $keys The keys of resulting array.
     * @param \Pchp\Core\PhpArray $values The values of resulting array.
     * @return \Pchp\Core\PhpArray An array with keys from  values and values from  values.
     */
    public static function array_combine($keys, $values) {}

    /**
     * Sums all values in an array. Each value is converted to a number in the same way it is done by PHP.
     * @param \Pchp\Core\PhpArray $array
     * @return \Pchp\Core\PhpNumber An integer, if all items are integers or strings converted to integers and the result is in integer range. A double, otherwise.
     */
    public static function array_sum($array) {}

    /**
     * Computes a product of all values in an array. Each value is converted to a number in the same way it is done by PHP.
     * @param \Pchp\Core\PhpArray $array
     * @return \Pchp\Core\PhpNumber An integer, if all items are integers or strings converted to integers and the result is in integer range. A double, otherwise.
     */
    public static function array_product($array) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $array
     * @param \Pchp\Core\IPhpCallable $function
     * @return \Pchp\Core\PhpValue
     */
    public static function array_reduce($ctx, $array, $function) {}

    /**
     * Applies a user function or method on each element (value) of a specified dictionary.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpArray $array The array (or generic dictionary) to walk through.
     * @param \Pchp\Core\IPhpCallable $callback The callback called for each element of . The callback is assumed to have two or three parameters:  A value of dictionary entry. Can be specified with & modifier which propagates any changes make to the argument back to the entry. The dictionary can be changed in this way. A key of dictionary entry. Value of  parameter if it is not a null reference. Otherwise, the callback is assumed to have two parameters only.
     * @param \Pchp\Core\PhpValue $data An additional parameter passed to  as its third parameter.
     * @return bool true.
     */
    public static function array_walk($ctx, $array, $callback, $data = null) {}

    /**
     * Applies a user function or method on each element (value) of a specified dictionary recursively.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpArray $array The array to walk through.
     * @param \Pchp\Core\IPhpCallable $callback The callback called for each element of .
     * @param \Pchp\Core\PhpValue $data An additional parameter passed to  as its third parameter.
     * @return bool
     */
    public static function array_walk_recursive($ctx, $array, $callback, $data = null) {}

    /**
     * Retuns the specified array. see http://php.net/manual/en/function.array-filter.php
     * @param \Pchp\Core\PhpArray $array
     * @return \Pchp\Core\PhpArray
     */
    public static function array_filter($array) {}

    /**
     * Applies a callback function on specified tuples one by one storing its results to an array.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\IPhpCallable $map A callback to be called on tuples. The number of arguments should be the same as the number of arrays specified by . Arguments passed by reference modifies elements of . A null means default callback which makes integer indexed arrays from the tuples is used.
     * @param array $arrays Arrays where to load tuples from.
     * @return \Pchp\Core\PhpArray An array of return values of the callback keyed by keys of the  if it is a single array or by integer keys starting from 0.
     */
    public static function array_map($ctx, $map, $arrays) {}

    /**
     * array_replace() replaces the values of the first array with the same values from all the following arrays. If a key from the first array exists in the second array, its value will be replaced by the value from the second array. If the key exists in the second array, and not the first, it will be created in the first array. If a key only exists in the first array, it will be left as is. If several arrays are passed for replacement, they will be processed in order, the later arrays overwriting the previous values.  array_replace() is not recursive : it will replace values in the first array by whatever type is in the second array.
     * @param \Pchp\Core\PhpArray $array The array in which elements are replaced.
     * @param array $arrays The arrays from which elements will be extracted.
     * @return \Pchp\Core\PhpArray Deep copy of array with replacements. Returns an array, or NULL if an error occurs.
     */
    public static function array_replace($array, $arrays) {}

    /**
     * array_replace_recursive() replaces the values of the first array with the same values from all the following arrays. If a key from the first array exists in the second array, its value will be replaced by the value from the second array. If the key exists in the second array, and not the first, it will be created in the first array. If a key only exists in the first array, it will be left as is. If several arrays are passed for replacement, they will be processed in order, the later array overwriting the previous values.  array_replace_recursive() is recursive : it will recurse into arrays and apply the same process to the inner value.  When the value in array is scalar, it will be replaced by the value in array1, may it be scalar or array. When the value in array and array1 are both arrays, array_replace_recursive() will replace their respective value recursively.
     * @param \Pchp\Core\PhpArray $array The array in which elements are replaced.
     * @param array $arrays The arrays from which elements will be extracted.
     * @return \Pchp\Core\PhpArray Deep copy of array with replacements. Returns an array, or NULL if an error occurs.
     */
    public static function array_replace_recursive($array, $arrays) {}

}
