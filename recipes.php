<?php
// foodfusion/recipes.php
// This page displays the curated recipe collection with search and filter options.

require_once 'includes/db_connect.php'; // DB connection
require_once 'includes/head6.php';

// Fetch all approved + featured recipes
$sql = "SELECT id, title, description, image_url 
        FROM recipes 
        WHERE is_approved = 1 AND is_featured = 1 
        ORDER BY date_created DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>FoodFusion Recipes</title>
    <style>
        .recipe-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            margin: 15px;
            width: 300px;
            display: inline-block;
            vertical-align: top;
            text-align: center;
        }
        .recipe-card img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<h1>Featured Recipes</h1>

<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div class='recipe-card'>";
        echo "<img src='" . $row['image_url'] . "' alt='" . $row['title'] . "'>";
        echo "<h2>" . $row['title'] . "</h2>";
        echo "<p>" . $row['description'] . "</p>";
        echo "</div>";
    }
} else {
    echo "<p>No recipes found.</p>";
}
?>

</body>
</html>

<?php require_once 'includes/footer.php'; ?>