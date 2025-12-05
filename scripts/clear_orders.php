<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';

use App\Models\Order;
use App\Models\OrderItem;

$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Delete all order items first (due to foreign key constraints)
OrderItem::truncate();

// Delete all orders
Order::truncate();

echo "✓ Order history cleared successfully!\n";
echo "  - All order items deleted\n";
echo "  - All orders deleted\n";
