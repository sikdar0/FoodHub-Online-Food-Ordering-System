<?php
require '../db.php';

requireAdmin();

require 'upload.php';

$id = (int)($_GET['id'] ?? 0);

$food = $conn->query(
    "SELECT * FROM foods
     WHERE id = $id AND active = 1"
)->fetch_assoc();

if (!$food) {
    exit("Food not found.");
}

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

            $newImage = uploadFoodImage(
                $_FILES['image'] ?? null
            );

            $image = $newImage !== ''
                     ? $newImage
                     : $food['image'];

            $stmt = $conn->prepare(
                "UPDATE foods
                 SET name = ?,
                     description = ?,
                     price = ?,
                     image = ?,
                     category = ?
                 WHERE id = ?"
            );

            $stmt->bind_param(
                "ssdssi",
                $name,
                $description,
                $price,
                $image,
                $category,
                $id
            );

            $stmt->execute();

            header("Location: dashboard.php");
            exit;

        } catch (Throwable $ex) {

            $error = "Could not update food. Check image format, size and food details.";

        }
    }
}

include '../header.php';
?>

<div class="form-box">

    <h2>Edit Food</h2>

    <p class="error"><?= e($error) ?></p>

    <form method="POST"
          enctype="multipart/form-data">

        <?php csrfField(); ?>

        <label>Food Name</label>

        <input type="text"
               name="name"
               maxlength="100"
               value="<?= e($food['name']) ?>"
               required>

        <label>Description</label>

        <textarea name="description"
                  rows="4"
                  required><?= e($food['description']) ?></textarea>

        <label>Price (BDT)</label>

        <input type="number"
               name="price"
               min="1"
               step="0.01"
               value="<?= e($food['price']) ?>"
               required>

        <label>Food Category</label>

        <select name="category" required>

            <?php foreach ($categories as $cat): ?>

                <option value="<?= e($cat) ?>"
                    <?= $food['category'] === $cat
                        ? 'selected' : '' ?>>

                    <?= e($cat) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <label>Current Image</label>

        <?php if (!empty($food['image'])): ?>

            <img src="<?= e($food['image']) ?>"
                 class="edit-preview"
                 alt="Current food image">

        <?php else: ?>

            <p>No image uploaded.</p>

        <?php endif; ?>

        <label>Upload New Image (Optional)</label>

        <div class="upload-box">

            <input type="file"
                   name="image"
                   accept="image/jpeg,image/png,image/webp"
                   onchange="previewImage(event)">

            <p>Leave empty to keep current image.</p>

            <img id="imagePreview"
                 class="upload-preview"
                 alt="New food image preview"
                 style="display:none">

        </div>

        <button type="submit" class="checkout-btn">
            Update Food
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