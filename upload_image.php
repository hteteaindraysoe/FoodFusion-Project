<?php
// foodfusion/upload_image.php
require_once 'includes/db_connect.php';
require_once 'includes/head6.php';

// Check if a user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_upload'])) {
    // File upload logic
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "uploads/";
        
        // Ensure the 'uploads' directory exists and is writable
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $unique_name = uniqid('image_') . '.' . $imageFileType;
        $target_file = $target_dir . $unique_name;

        // Check if file type is allowed
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($imageFileType, $allowed_types)) {
            $message = "Sorry, only JPG, JPEG, PNG, and GIF files are allowed.";
        } else {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $message = "The file ". htmlspecialchars($unique_name). " has been uploaded.";
                
                // You would typically save this URL to a 'gallery' or 'media' table in your database
                // For this example, we'll just show the success message.
            } else {
                $message = "Sorry, there was an error uploading your file.";
            }
        }
    } else {
        $message = "Please select a file to upload.";
    }
}
?>

<div class="container mx-auto mt-10 p-6 bg-white rounded-lg shadow-md max-w-xl">
    <h2 class="text-2xl font-bold text-teal-600 mb-6 text-center">Upload an Image</h2>
    
    <?php if ($message): ?>
        <p class="mb-4 text-center <?php echo strpos($message, 'Error') !== false || strpos($message, 'Sorry') !== false ? 'text-red-500' : 'text-green-500'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <form action="upload_image.php" method="post" enctype="multipart/form-data" class="space-y-4">
        <div>
            <label for="image" class="block text-gray-700 font-semibold mb-2">Select an image to upload:</label>
            <input type="file" name="image" id="image" class="w-full text-gray-900 border border-gray-300 rounded-md p-2">
        </div>
        <div>
            <button type="submit" name="submit_upload" class="w-full bg-teal-600 text-white font-semibold py-2 px-4 rounded-md hover:bg-teal-700 transition duration-200">
                Upload Image
            </button>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>