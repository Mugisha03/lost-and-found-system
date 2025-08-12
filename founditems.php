<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Found Item - MKU Lost and Found</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
       :root {
    --primary-color: #366388;
    --secondary-color: #2c3e50;
    --text-color: #333;
    --light-bg: #f9f9f9;
    --white: #fff;
    --success-color: #2c6e49;
    --error-color: #dc3545;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background-color: var(--light-bg);
    color: var(--text-color);
    line-height: 1.6;
}

header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    background-color: var(--white);
    padding: 1rem 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    z-index: 1000;
}

.logo {
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--primary-color);
}

.nav-menu {
    display: flex;
    gap: 2rem;
}

.nav-menu a {
    color: black;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s;
}

.nav-menu a:hover,
.nav-menu a.active {
    color: var(--primary-color);
    font-weight: bold;
}

.header-buttons {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.login-btn {
    padding: 0.5rem 1rem;
     background-color: var(--primary-color);
    color: var(--white);
    border-radius: 4px;
    text-decoration: none;
    transition: background-color 0.3s;
    border: none;
    font-size: 1rem;
}

.login-btn:hover {
    background-color: var(--secondary-color);
    text-decoration: none;
}

.mobile-menu-btn {
    display: none;
    background: none;
    border: none;
    font-size: 1.5rem;
    color: var(--primary-color);
    cursor: pointer;
}

/* Form Container */
.form-container {
    max-width: 500px;
    margin: 110px auto 2rem auto;
    padding: 0 20px;
}

.form-box {
    background: var(--white);
    padding: 2.5rem 2rem;
    border-radius: 12px;
    box-shadow: 0 4px 24px rgba(54, 99, 136, 0.10);
    text-align: left;
    margin: 0 auto;
    transition: box-shadow 0.3s;
}

.form-box h2 {
    text-align: center;
    color: var(--primary-color);
    margin-bottom: 1.5rem;
    font-size: 2rem;
    font-weight: 700;
    letter-spacing: 1px;
}

.form-box form {
    display: flex;
    flex-direction: column;
    gap: 1.1rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-group label {
    color: var(--secondary-color);
    font-weight: 600;
    font-size: 1rem;
}

.form-group input,
.form-group textarea {
    padding: 0.75rem 1rem;
    border: 1px solid #dbeafe;
    border-radius: 6px;
    font-size: 1rem;
    background: #f8fafc;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: var(--primary-color);
    outline: none;
    box-shadow: 0 0 0 2px #cfe2f3;
}

.form-group textarea {
    min-height: 100px;
    resize: vertical;
}

.file-upload input[type="file"] {
    padding: 0.5rem 0.2rem;
    border: 1px dashed #dbeafe;
    border-radius: 6px;
    background: #f8fafc;
    font-size: 1rem;
    cursor: pointer;
}

.submit-btn {
    background-color: var(--primary-color);
    color: var(--white);
    padding: 1rem 0;
    border: none;
    border-radius: 6px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    margin-top: 0.5rem;
    transition: background 0.2s, transform 0.2s;
}

.submit-btn:hover {
   background-color: var(--secondary-color);
    transform: translateY(-2px) scale(1.01);
}

/* Message Styles */
.message {
    padding: 1rem;
    margin: 1rem 0;
    border-radius: 5px;
    text-align: center;
}

.success {
    background-color: #d4edda;
    color: var(--success-color);
    border: 1px solid #c3e6cb;
}

.error {
    background-color: #f8d7da;
    color: var(--error-color);
    border: 1px solid #f5c6cb;
}

/* Responsive Design */
@media (max-width: 600px) {
    .form-container {
        padding: 0 0.5rem;
        margin-top: 80px;
        max-width: 98vw;
    }
    .form-box {
        padding: 1.5rem 0.7rem;
    }
    header {
        flex-direction: column;
        align-items: flex-start;
        padding: 0.7rem 3%;
    }
    .nav-menu {
        flex-direction: column;
        gap: 1rem;
        width: 100%;
        display: none;
        background: var(--white);
        position: absolute;
        top: 60px;
        left: 0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        padding: 1rem 0;
    }
    .nav-menu.active {
        display: flex;
    }
    .mobile-menu-btn {
        display: block;
        margin-left: auto;
    }
    .header-buttons {
        width: 100%;
        justify-content: flex-end;
    }
}
@media (max-width: 900px) {
    .form-container {
        width: 90%;
        max-width: 98vw;
    }
}
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="logo">MKU Lost and Found</div>
        <nav class="nav-menu">
            <a href="index.php" class="active">Home</a>
            <a href="<?php echo isset($_SESSION['user_id']) ? 'userdashboard.php' : 'login.php'; ?>">Dashboard</a>
            <a href="#">Contact</a>
        </nav>
        <div class="header-buttons">
            <a href="login.php" class="login-btn">Log In</a>
            <button class="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>

    <!-- Form Container -->
    <div class="form-container">
        <div class="form-box">
            <h2><i class="fas fa-bullhorn"></i> Report a Found Item</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="item_name">Item Name</label>
                    <input type="text" id="item_name" name="item_name" required autocomplete="off" placeholder="Enter item name">
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" required autocomplete="off" placeholder="Describe the item in detail"></textarea>
                </div>

                <div class="form-group">
                    <label for="date_found">Date Found</label>
                    <input type="date" id="date_found" name="date_found" required autocomplete="off">
                </div>

                <div class="form-group">
                    <label for="location_found">Location Found</label>
                    <input type="text" id="location_found" name="location_found" required autocomplete="off" placeholder="Where did you find it?">
                </div>

                <div class="form-group">
                    <label for="photo">Upload Photo</label>
                    <div class="file-upload">
                        <input type="file" id="photo" name="photo" accept="image/*" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="contact_info">Your Contact Number</label>
                    <input type="tel" id="contact_info" name="contact_info" required autocomplete="off" placeholder="07XXXXXXXX or +2547XXXXXXXX">
                </div>

                <button type="submit" class="submit-btn">Submit Report</button>
            </form>
        </div>
    </div>

   
</body>
</html>
<?php 
include 'database.php';
if ($_SERVER["REQUEST_METHOD"]== "POST") {
    $item_name = $_POST['item_name'];
    $description = $_POST['description'];
    $date_found = $_POST['date_found'];
    $location_found = $_POST['location_found'];
    $contact_info = $_POST['contact_info'];
    $errors = [];
    // Validate and Format Kenyan Phone Number
    if (preg_match('/^07\d{8}$/', $contact_info)) {
        $contact_info = preg_replace('/^07/', '+2547', $contact_info); // Convert to +254 format
    }

    if (!preg_match('/^\+2547\d{8}$/', $contact_info)) {
        $errors[] = "❌ Invalid Kenyan phone number. Use +2547XXXXXXXX format.";
    }

   // ✅ Handle file upload
$photo = '';

if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
    $file_type = mime_content_type($_FILES['photo']['tmp_name']);

    if (strpos($file_type, 'image/') === 0) {
        $target_dir = "image/";

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        $filename = time() . "_" . basename($_FILES["photo"]["name"]); // unique name
        $photo = $target_dir . $filename;

        if (!move_uploaded_file($_FILES["photo"]["tmp_name"], $photo)) {
            $errors[] = "❌ Failed to upload the file.";
        }
    } else {
        $errors[] = "❌ The uploaded file is not an image.";
    }
} else {
    $errors[] = "❌ No file uploaded.";
}


    // ✅ Insert into database
if (empty($errors)) {
    $stmt = $conn->prepare("INSERT INTO found_items (item_name, description, date_found, location_found, photo, contact_info, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("ssssss", $item_name, $description, $date_found, $location_found, $photo, $contact_info);

    if ($stmt->execute()) {
        echo "✅ Found item report submitted and is pending admin approval.";
    } else {
        echo "❌ Database error: " . $stmt->error;
    }
} else {
    foreach ($errors as $error) {
        echo $error . "<br>";
    }
}

$conn->close();

}
 ?>