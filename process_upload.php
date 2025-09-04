<?php
session_start();
// Include the database connection file
require_once '../includes/db_connect.php';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Validate and sanitize the inputs
    $title = htmlspecialchars(trim($_POST['title']));
    $description = htmlspecialchars(trim($_POST['description']));

    if (empty($title) || empty($description) || !isset($_FILES['image'])) {
        die("Error: All fields are required.");
    }

    // --- Image Upload Logic ---
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    
    $image_name = uniqid() . '-' . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image_name;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if ($check === false) {
        die("Error: File is not a valid image.");
    }

    if ($_FILES["image"]["size"] > 5000000) { // 5MB limit
        die("Error: Sorry, your file is too large.");
    }

    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        die("Error: Sorry, only JPG, JPEG, PNG & GIF files are allowed.");
    }

    if ($uploadOk == 0) {
        die("Error: Your file was not uploaded.");
    } else {
        if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            die("Error: There was an error uploading your file.");
        }
    }

    // --- Database Insertion ---
    $user_id = 1;

    $sql_recipe = "INSERT INTO recipes (title, description, created_by, is_approved) VALUES (?, ?, ?, 1)";
    
    if ($stmt_recipe = $conn->prepare($sql_recipe)) {
        $stmt_recipe->bind_param("ssi", $title, $description, $user_id);
        
        if ($stmt_recipe->execute()) {
            $recipe_id = $conn->insert_id; 

            // Insert the media URL into the recipe_media table
            $sql_media = "INSERT INTO recipe_media (recipe_id, media_url, is_featured) VALUES (?, ?, 0)";
            if ($stmt_media = $conn->prepare($sql_media)) {
                $stmt_media->bind_param("is", $recipe_id, $target_file);
                $stmt_media->execute();
                $stmt_media->close();
            }

            header("Location: index.php?upload=success");
            exit();

        } else {
            die("Error inserting recipe: " . $stmt_recipe->error);
        }
        $stmt_recipe->close();
    }
} else {
    header("Location: upload_recipe.php");
    exit();
}
?>