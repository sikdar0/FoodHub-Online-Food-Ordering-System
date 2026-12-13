<?php
require 'db.php';

$search = trim($_GET['search'] ?? '');
$category = $_GET['category'] ?? 'All';

$categories = [
    'All',
    'Burger',
    'Pizza',
    'Chicken',
    'Rice',
    'Snacks',
    'Drinks',
    'Other'
];

if (!in_array($category, $categories, true)) {
    $category = 'All';
}

$keyword = "%" . $search . "%";

$stmt = $conn->prepare(
    "SELECT * FROM foods
     WHERE active = 1
     AND (name LIKE ? OR description LIKE ?)
     AND (? = 'All' OR category = ?)
     ORDER BY id ASC"
);

$stmt->bind_param(
    "ssss",
    $keyword,
    $keyword,
    $category,
    $category
);

$stmt->execute();

$result = $stmt->get_result();

include 'header.php';

$icons = [
    'Chicken Burger' => '🍔',
    'Cheese Pizza' => '🍕',
    'Fried Chicken' => '🍗',
    'Chicken Biryani' => '🍛',
    'French Fries' => '🍟',
    'Cold Coffee' => '☕',
    'Coke' => '🥤'
];
?>

<section class="hero">

    <h1>Delicious Food, Delivered to You</h1>

    <p>
        Fresh Food. Fast Delivery. Affordable Prices.
    </p>

    <a href="#menu" class="btn">
        Explore Menu
    </a>

</section>

<div class="container" id="menu">

    <h2 class="section-title">
        Explore Our Menu
    </h2>

    <!-- Search Bar -->

    <form method="GET"
          action="index.php#menu"
          class="search-form">

        <input type="hidden"
               name="category"
               value="<?= e($category) ?>">

        <input type="text"
               name="search"
               placeholder="Search your favourite food..."
               value="<?= e($search) ?>">

        <button type="submit">
            Search
        </button>

        <a href="index.php#menu"
           class="btn reset-btn">
            Reset
        </a>

    </form>

    <!-- Category Filter -->

    <div class="category-filter">

        <?php foreach ($categories as $cat): ?>

            <a href="index.php?category=<?= urlencode($cat) ?>&search=<?= urlencode($search) ?>#menu"

               class="category-btn <?= $category === $cat ? 'selected-category' : '' ?>">

                <?= e($cat) ?>

            </a>

        <?php endforeach; ?>

    </div>

    <p class="result-count">

        <?= $result->num_rows ?> food items found

    </p>

    <?php if ($result->num_rows === 0): ?>

        <div class="no-results">

            <h2>No Food Found!</h2>

            <p>Try searching for another food.</p>

            <a href="index.php#menu" class="btn">
                View All Foods
            </a>

        </div>

    <?php else: ?>

        <div class="food-grid">

            <?php while ($food = $result->fetch_assoc()): ?>

                <div class="card">

                    <?php if (!empty($food['image'])): ?>

                        <img
                            src="<?= e($food['image']) ?>"
                            alt="<?= e($food['name']) ?>"
                        >

                    <?php else: ?>

                        <div class="food-placeholder">

                            <?= $icons[$food['name']] ?? '🍽️' ?>

                        </div>

                    <?php endif; ?>

                    <span class="food-category">

                        <?= e($food['category']) ?>

                    </span>

                    <h3><?= e($food['name']) ?></h3>

                    <p><?= e($food['description']) ?></p>

                    <p class="price">

                        ৳<?= e($food['price']) ?>

                    </p>

                    <form action="cart.php"
                          method="POST">

                        <?php csrfField(); ?>

                        <input type="hidden"
                               name="food_id"
                               value="<?= (int)$food['id'] ?>">

                        <button type="submit" name="add">
                            Add to Cart
                        </button>

                    </form>

                </div>

            <?php endwhile; ?>

        </div>

    <?php endif; ?>

</div>

<footer>

    <p>
        &copy; <?= date('Y') ?> FoodHub |
        Online Food Ordering System
    </p>

    <p>Web Engineering Group Project</p>

</footer>

</body>
</html>