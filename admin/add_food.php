<?php
require '../db.php';

requireAdmin();

require 'upload.php';

$error = "";

$categories = [
    'Burger',
    'Pizza',
    'Chicken',
    'Rice',
    'Snacks',
    'Drinks',
    'Other'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    checkCsrf();

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $category = $_POST['category'] ?? '';

    if ($name === '' ||
        strlen($name) > 100 ||
        $price <= 0 ||
        $price > 99999999.99 ||
        !in_array($category, $categories, true)) {

        $error = "Enter valid food details.";

    } else {

        try {

            $image = uploadFoodImage(
                $_FILES['image'] ?? null
            );

            $stmt = $conn->prepare(
                "INSERT INTO foods
                (name, description, price, image, category)
                VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssdss",
                $name,
                $description,
                $price,
                $image,
                $category
            );

            $stmt->execute();

            header("Location: dashboard.php");
            exit;

        } catch (Throwable $ex) {

            $error = "Could not add food. Check image format, size and food details.";

        }
    }
}

include '../header.php';
?>

<div class="form-box">

    <h2>Add New Food</h2>

    <p class="error"><?= e($error) ?></p>

    <form method="POST"
          enctype="multipart/form-data">

        <?php csrfField(); ?>

        <label>Food Name</label>

        <input type="text"
               name="name"
               placeholder="Enter food name"
               maxlength="100"
               required>

        <label>Description</label>

        <textarea name="description"
                  rows="4"
                  placeholder="Enter food description"
                  required></textarea>

        <label>Price (BDT)</label>

        <input type="number"
               name="price"
               min="1"
               step="0.01"
               placeholder="Enter food price"
               required>

        <label>Food Category</label>

        <select name="category" required>

            <option value="">
                Select Category
            </option>

            <?php foreach ($categories as $cat): ?>

                <option value="<?= e($cat) ?>">
                    <?= e($cat) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <label>Upload Food Image</label>

        <div class="upload-box">

            <input type="file"
                   name="image"
                   accept="image/jpeg,image/png,image/webp"
                   onchange="previewImage(event)">

            <p>JPG, PNG or WEBP | Maximum 2 MB</p>

            <img id="imagePreview"
                 class="upload-preview"
                 alt="Food image preview"
                 style="display:none">

        </div>

        <button type="submit" class="checkout-btn">
            Add Food
        </button>

    </form>

    <br>

    <a href="dashboard.php" class="btn">
        Back to Dashboard
    </a>

</div>

<script>

function previewImage(event) {

    const file = event.target.files[0];
    const preview = document.getElementById("imagePreview");

    if (file) {

        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = "block";
        };

        reader.readAsDataURL(file);

    } else {

        preview.style.display = "none";
        preview.removeAttribute("src");

    }
}

</script>

</body>
</html>