<?php

namespace App\Support;

use Symfony\Component\HttpFoundation\StreamedResponse;

final class CsvDownload
{
    /**
     * @param  list<string>  $header
     * @param  iterable<list<string|int>>  $rows
     */
    public static function make(string $filename, array $header, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($header, $rows): void {
            echo "\xFF\xFE".self::line($header);
            foreach ($rows as $row) {
                echo self::line($row);
            }
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-16LE']);
    }

    /**
     * UTF-16LE with tabs: Excel splits it into columns whether the computer's list separator is a comma or a
     * semicolon. A "sep=" line would do that too, but makes Excel misread characters such as "–".
     *
     * @param  list<string|int>  $row
     */
    private static function line(array $row): string
    {
        $cells = array_map(static fn (string|int $value): string => '"'.str_replace('"', '""', (string) $value).'"', $row);

        return (string) mb_convert_encoding(implode("\t", $cells)."\r\n", 'UTF-16LE', 'UTF-8');
    }

    /** Keeps stored text from being read as a spreadsheet formula. */
    public static function text(?string $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) === 1 ? "'{$value}" : $value;
    }

    /** Keeps every digit of a phone number: Excel would otherwise drop a leading 0 and round long numbers. */
    public static function number(string $value): string
    {
        return preg_match('/^\+?[0-9][0-9\s-]*$/', $value) === 1 ? "=\"{$value}\"" : self::text($value);
    }
}
