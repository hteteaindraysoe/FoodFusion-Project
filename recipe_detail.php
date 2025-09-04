<?php
require_once 'includes/db_connect.php';

if (!isset($_GET['id'])) {
    echo "Recipe not found.";
    exit;
}

$recipe_id = intval($_GET['id']);
$sql = "SELECT * FROM recipes WHERE recipe_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $recipe_id);
$stmt->execute();
$result = $stmt->get_result();
$recipe = $result->fetch_assoc();

if (!$recipe) {
    echo "Recipe not found.";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($recipe['title']); ?> - FoodFusion</title>
</head>
<body>
    <h1><?php echo htmlspecialchars($recipe['title']); ?></h1>
    <?php if ($recipe['media_url']): ?>
        <img src="<?php echo htmlspecialchars($recipe['media_url']); ?>" alt="<?php echo htmlspecialchars($recipe['title']); ?>" style="max-width:400px;">
    <?php endif; ?>
    <p><?php echo nl2br(htmlspecialchars($recipe['description'])); ?></p>
    <a href="index.php">Back to Home</a>
</body>
</html>