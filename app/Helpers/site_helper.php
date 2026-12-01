<?php

if (! function_exists('text_lines')) {
    /**
     * Non-empty, trimmed lines of a multi-line value.
     *
     * @return list<string>
     */
    function text_lines(string $value): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', $value)), 'strlen'));
    }
}

if (! function_exists('text_paragraphs')) {
    /**
     * Paragraphs of a value, separated by blank lines.
     *
     * @return list<string>
     */
    function text_paragraphs(string $value): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R\s*\R/', $value)), 'strlen'));
    }
}
