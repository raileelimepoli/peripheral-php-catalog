<?php
date_default_timezone_set('Asia/Manila');

$pageTitle = 'PERIPHERAL | Product Catalog';

$products = [
    [
        'name' => 'Mechanical Keyboard',
        'category' => 'Keyboards',
        'price' => 2490,
        'stock' => 14
    ],
    [
        'name' => 'Wireless Mouse',
        'category' => 'Mice',
        'price' => 1290,
        'stock' => 5
    ],
    [
        'name' => 'Studio Headset',
        'category' => 'Audio',
        'price' => 1890,
        'stock' => 0
    ],
    [
        'name' => 'USB-C Hub',
        'category' => 'Connectivity',
        'price' => 1490,
        'stock' => 9
    ],
    [
        'name' => 'Desk Mat',
        'category' => 'Accessories',
        'price' => 690,
        'stock' => 6
    ],
    [
        'name' => 'Monitor Stand',
        'category' => 'Accessories',
        'price' => 1190,
        'stock' => 1
    ]
];

function formatPrice($amount)
{
    return '₱' . number_format($amount, 2, '.', ',');
}

function getTotalStock($items)
{
    $total = 0;

    foreach ($items as $item) {
        $total += $item['stock'];
    }

    return $total;
}

require __DIR__ . '/partials/header.php';
?>

<main class="container">
    <section class="intro" aria-labelledby="page-heading">
        <div>
            <h1 id="page-heading">Upgrade your setup.</h1>
            <p class="intro-description">Browse computer accessories and check what's in stock.</p>
        </div>
        <dl class="summary" aria-label="Catalog overview">
            <div class="summary-item">
                <dt>Catalog products</dt>
                <dd><?php echo count($products); ?></dd>
            </div>
            <div class="summary-item">
                <dt>Units in stock</dt>
                <dd><?php echo getTotalStock($products); ?></dd>
            </div>
        </dl>
    </section>

    <section class="catalog" aria-labelledby="catalog-heading">
        <div class="section-heading">
            <h2 id="catalog-heading">Products</h2>
            <p>Prices in PHP (₱)</p>
        </div>

        <div class="product-grid">
<?php foreach ($products as $product): ?>
<?php
    $stock = $product['stock'];

    if ($stock <= 0) {
        $status = 'Out of Stock';
        $statusClass = 'out-of-stock';
    } elseif ($stock <= 5) {
        $status = 'Low Stock';
        $statusClass = 'low-stock';
    } else {
        $status = 'In Stock';
        $statusClass = 'in-stock';
    }
?>
            <article class="product-card <?php echo $statusClass; ?>">
                <div class="product-top">
                    <p class="category"><?php echo htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <span class="status <?php echo $statusClass; ?>"><?php echo $status; ?></span>
                </div>
                <h3><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                <p class="price"><?php echo formatPrice($product['price']); ?></p>
                <div class="product-bottom">
                    <span class="stock-label">Stock remaining</span>
                    <strong class="stock-count"><?php echo $stock; ?> <?php echo $stock === 1 ? 'unit' : 'units'; ?></strong>
                </div>
            </article>
<?php endforeach; ?>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
