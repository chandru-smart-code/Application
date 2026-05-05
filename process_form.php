<?php
header('Content-Type: application/json');

// Database connection
$conn = new mysqli("localhost", "root", "", "resume");

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Database Connection Failed: " . $conn->connect_error]);
    exit();
}

// Check if table exists, if not create it
$createTable = "CREATE TABLE IF NOT EXISTS registrations (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    email_address VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    file_path VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (!$conn->query($createTable)) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Table creation error: " . $conn->error]);
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullName = isset($_POST['fullName']) ? mysqli_real_escape_string($conn, trim($_POST['fullName'])) : '';
    $phoneNumber = isset($_POST['phoneNumber']) ? mysqli_real_escape_string($conn, trim($_POST['phoneNumber'])) : '';
    $emailAddress = isset($_POST['emailAddress']) ? mysqli_real_escape_string($conn, trim($_POST['emailAddress'])) : '';
    $address = isset($_POST['address']) ? mysqli_real_escape_string($conn, trim($_POST['address'])) : '';

    $errors = [];

    if (empty($fullName)) $errors[] = "Full name is required";
    if (empty($phoneNumber) || strlen($phoneNumber) < 10) $errors[] = "Invalid phone number";
    if (empty($emailAddress) || !filter_var($emailAddress, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email";
    if (empty($address)) $errors[] = "Address required";

    // File upload
    $filePath = NULL;

    if (isset($_FILES['fileUpload']) && $_FILES['fileUpload']['error'] == 0) {
        $uploadDir = 'uploads/';

        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0777, true)) {
                $errors[] = "Failed to create upload directory";
            }
        }

        if (empty($errors)) {
            $fileType = strtolower(pathinfo($_FILES['fileUpload']['name'], PATHINFO_EXTENSION));
            $allowedTypes = ['pdf','doc','docx','jpg','png'];

            if (in_array($fileType, $allowedTypes)) {
                $filePath = $uploadDir . uniqid() . "." . $fileType;

                if (!move_uploaded_file($_FILES['fileUpload']['tmp_name'], $filePath)) {
                    $errors[] = "File upload failed";
                }
            } else {
                $errors[] = "Invalid file type";
            }
        }
    }

    if (empty($errors)) {
        $sql = "INSERT INTO registrations 
        (full_name, phone_number, email_address, file_path, address)
        VALUES ('$fullName', '$phoneNumber', '$emailAddress', " . 
        ($filePath ? "'$filePath'" : "NULL") . ", '$address')";

        if ($conn->query($sql)) {
            http_response_code(200);
            echo json_encode(["success" => true, "message" => "Registration successful!"]);
        } else {
            http_response_code(500);
            echo json_encode(["success" => false, "message" => "Database error: " . $conn->error]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => implode(", ", $errors)]);
    }

    $conn->close();
    exit();
} else {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method not allowed"]);
    exit();
}
?>