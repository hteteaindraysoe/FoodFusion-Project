

<?php
//foodfusion/upload_recipe.php

require_once 'includes/db_connect.php';//Include database connection (though no directly used on this page, good practice )
require_once 'includes/head6.php'; //Include common header
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload a New Recipe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

</head>
<body class="!bg-emerald-50">    
    <div class="container mx-auto px-4 py-12">
        <h1 class="text-4xl font-extrabold text-teal-700 text-center mb-10">Upload Your Recipe</h1>
        <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-2xl p-8 md:p-12">
<form action="process_upload.php" method="post" enctype="multipart/form-data">                
                <div class="mb-6">
                    <label for="title" class="block text-gray-700 font-semibold mb-2">Recipe Title</label>
                    <input type="text" id="title" name="title" required
                           class="w-full p-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-4 focus:ring-teal-300 transition duration-200">
                </div>

                <div class="mb-6">
                    <label for="description" class="block text-gray-700 font-semibold mb-2">Description</label>
                    <textarea id="description" name="description" rows="5" required
                              class="w-full p-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-4 focus:ring-teal-300 transition duration-200"></textarea>
                </div>

                <div class="mb-6">
                    <label for="image" class="block text-gray-700 font-semibold mb-2">Recipe Image</label>
                    <input type="file" id="image" name="image" accept="image/*" required
                           class="w-full p-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-4 focus:ring-teal-300 transition duration-200">
                </div>
                
                <button type="submit"
                        class="w-full bg-teal-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-teal-700 transform hover:scale-105 transition duration-300 shadow-md">
                    Submit Recipe
                </button>
            </form>
        </div>
    </div>

    

<?php require_once 'includes/footer.php';//Include common footer ?>
</body>
</html>
