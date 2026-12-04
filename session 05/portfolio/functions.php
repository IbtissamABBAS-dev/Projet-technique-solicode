<?php

function get_portfolio_data(): array
{
    return require __DIR__ . '/data.php';
}

function get_competences(): array
{
    $data = get_portfolio_data();

    return $data['competences'] ?? [];
}

function get_formations(): array
{
    $data = get_portfolio_data();

    return $data['formations'] ?? [];
}

function get_projets(): array
{
    $file = __DIR__ . '/projets.json';

    if (!file_exists($file)) {
        return [];
    }

    $content = file_get_contents($file);

    if ($content === false) {
        return [];
    }

    $projects = json_decode($content, true);

    if (json_last_error() !== JSON_ERROR_NONE || !is_array($projects)) {
        return [];
    }

    return $projects;
}