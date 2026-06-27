<?php

if (! function_exists('brand_logo_url')) {
    function brand_logo_url(): string
    {
        return 'https://avatars.githubusercontent.com/u/247801104?s=200&v=4';
    }
}

if (! function_exists('generate_unique_slug')) {
    function generate_unique_slug(string $name, string $table, ?int $excludeId = null): string
    {
        helper('text');
        $db     = db_connect();
        $base   = url_title($name, '-', true);
        $slug   = $base;
        $suffix = 1;

        while (true) {
            $builder = $db->table($table)->where('slug', $slug);
            if ($excludeId !== null) {
                $builder->where('id !=', $excludeId);
            }
            if ($builder->countAllResults(false) === 0) {
                break;
            }
            $slug = $base . '-' . $suffix;
            $suffix++;
        }

        return $slug;
    }
}

if (! function_exists('format_price')) {
    function format_price($price): string
    {
        if ($price === null || (float) $price <= 0) {
            return 'Custom';
        }

        return 'Rp ' . number_format((float) $price, 0, ',', '.');
    }
}

if (! function_exists('product_image')) {
    function product_image(?string $url, string $fallback = ''): string
    {
        if ($url === null || trim($url) === '') {
            return $fallback;
        }

        $url = trim($url);

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }

        return base_url(ltrim($url, '/'));
    }
}

if (! function_exists('s_account_email')) {
    function s_account_email(string $prefix): string
    {
        $prefix = strtolower(trim($prefix));
        $prefix = str_replace('@scount.com', '', $prefix);

        return $prefix . '@scount.com';
    }
}
