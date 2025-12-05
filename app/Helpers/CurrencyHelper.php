<?php

if (!function_exists('formatCurrency')) {
    /**
     * Format amount as Indonesian Rupiah currency
     */
    function formatCurrency($amount)
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
