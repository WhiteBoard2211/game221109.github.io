<?php
namespace Composer\Pcre;

/**
 * Minimal replacement for Composer\Pcre\Preg used by PhpSpreadsheet.
 */
class Preg
{
    public static function isMatch($pattern, $subject, &$matches = null, $flags = 0, $offset = 0)
    {
        return preg_match($pattern, $subject, $matches, $flags, $offset);
    }

    public static function match($pattern, $subject, &$matches = null, $flags = 0, $offset = 0)
    {
        preg_match($pattern, $subject, $matches, $flags, $offset);
        return $matches;
    }

    public static function replace($pattern, $replacement, $subject, $limit = -1, &$count = 0)
    {
        return preg_replace($pattern, $replacement, $subject, $limit, $count);
    }

    public static function replaceCallback($pattern, callable $callback, $subject, $limit = -1, &$count = 0)
    {
        return preg_replace_callback($pattern, $callback, $subject, $limit, $count);
    }

    public static function split($pattern, $subject, $limit = -1, $flags = 0)
    {
        return preg_split($pattern, $subject, $limit, $flags);
    }

    public static function grep($pattern, array $input, $flags = 0)
    {
        return preg_grep($pattern, $input, $flags);
    }
}
