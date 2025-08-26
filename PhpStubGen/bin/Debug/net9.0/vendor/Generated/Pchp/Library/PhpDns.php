<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.PhpDns
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Functions working with DNS.
 */
abstract class PhpDns
{
    /**
     * Not supported.
     * @param string $host
     * @param string $type
     * @return bool
     */
    public static function checkdnsrr($host, $type = null) {}

    /**
     * Not supported.
     * @param string $host
     * @param string $type
     * @return bool
     */
    public static function dns_check_record($host, $type = null) {}

    /**
     * Not supported.
     * @param string $host
     * @param \Pchp\Library\Network\DnsRecordType $type
     * @return \Pchp\Core\PhpArray
     */
    public static function dns_get_record($host, $type = null) {}

    /**
     * Gets the Internet host name corresponding to a given IP address.
     * @param string $ipAddress The IP address.
     * @return string The host name or unmodified  on failure.
     */
    public static function gethostbyaddr($ipAddress) {}

    /**
     * Gets the IP address corresponding to a given Internet host name.
     * @param string $hostName The host name.
     * @return string The IP address or unmodified  on failure.
     */
    public static function gethostbyname($hostName) {}

    /**
     * Gets a list of IP addresses corresponding to a given Internet host name.
     * @param string $hostName The host name.
     * @return \Pchp\Core\PhpArray The list of IP addresses to which the Internet host specified by  resolves.
     */
    public static function gethostbynamel($hostName) {}

    /**
     * Not supported.
     * @param string $hostName
     * @param \Pchp\Core\PhpArray $mxHosts
     * @param \Pchp\Core\PhpArray $weight
     * @return bool
     */
    public static function getmxrr($hostName, $mxHosts, $weight = null) {}

    /**
     * Not supported.
     * @param string $hostName
     * @param \Pchp\Core\PhpArray $mxHosts
     * @param \Pchp\Core\PhpArray $weight
     * @return bool
     */
    public static function dns_get_mx($hostName, $mxHosts, $weight = null) {}

    /**
     * Converts a string containing an (IPv4) Internet Protocol dotted address into a proper address.
     * @param string $ipAddress The string representation of the address.
     * @return int The integer representation of the address.
     */
    public static function ip2long($ipAddress) {}

    /**
     * Converts an (IPv4) Internet network address into a string in Internet standard dotted format.
     * @param int $properAddress The integer representation of the address.
     * @return string The string representation of the address.
     */
    public static function long2ip($properAddress) {}

    /**
     * Converts a human readable IP address to its packed in_addr representation.
     * @param string $address
     * @return \Pchp\Core\PhpString
     */
    public static function inet_pton($address) {}

    /**
     * Converts a packed internet address to a human readable representation.
     * @param array $in_addr
     * @return string
     */
    public static function inet_ntop($in_addr) {}

}
