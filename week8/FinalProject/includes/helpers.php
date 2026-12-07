<?php
declare(strict_types=1);

function post_value(string $key): string
{
    $value = filter_input(INPUT_POST, $key, FILTER_UNSAFE_RAW);
    return is_string($value) ? $value : '';
}

function get_value(string $key): string
{
    $value = filter_input(INPUT_GET, $key, FILTER_UNSAFE_RAW);
    return is_string($value) ? $value : '';
}
