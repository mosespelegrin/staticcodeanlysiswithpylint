<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["file"])) {
    $targetDir = "uploads/";
    $fileName = basename($_FILES["file"]["name"]);
    $targetFilePath = $targetDir . $fileName;

    // Ensure the uploads directory exists
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // Check if file is a Python script
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
    if ($fileType != "py") {
        echo json_encode(["error" => "Only Python (.py) files are allowed."]);
        exit;
    }

    // Move uploaded file to the uploads directory
    if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
        // Call analysis function
        include 'analysis.php';
        $feedback = analyzeCode($targetFilePath);
        
        // Delete the file after analysis
        unlink($targetFilePath);

        echo json_encode($feedback);
    } else {
        echo json_encode(["error" => "File upload failed."]);
    }
} else {
    echo json_encode(["error" => "No file uploaded."]);
}
?>