
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lost & Found </title>
    <link rel="stylesheet" href="styles.css">
    <style type="text/css">

        body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    text-align: center;
    margin: 0;
    padding: 0;
}

/* header */
a {
      text-decoration: none;
      color: #366388; /* Updated blue color */
    }

    a:hover {
      text-decoration: underline;
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 10%;
      background-color: #fff;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

     header .logo {
      font-size: 24px;
      font-weight: bold;
      color: #366388; /* Updated blue color */
    }

    header nav a {
      margin: 0 15px;
      color: #333;
    }

     header .login-btn {
      padding: 8px 16px;
      background-color: #366388; /* Updated blue color */
      color: #fff;
      border-radius: 4px;
    }




/* Individual Form Box */
.form-box {
    background: white;
    padding: 20px;
    width: 40%;
    border-radius: 10px;
    box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
    text-align: left;
    margin: 20px auto;
}

/* Form Inputs */
.form-box form {
    display: flex;
    flex-direction: column;
}
.form-box label {
    font-weight: bold;
    margin: 5px 0;
}
.form-box input, .form-box textarea {
    padding: 8px;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    width: 100%;
}

/* Submit Button */
.form-box button {
    padding: 10px;
    background-color: #2c6e49;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
.form-box button:hover {
    background-color: #1b4d33;
}



    </style>
</head>
<body>
    <!-- Header -->
<header>
        <div class="logo">MKU Lost and Found</div>
        <nav>
            <a href="index.php">Home</a>
           
           <a href="userdashboard.php">Dashboard</a>
           <a href="#">Contact</a>
        </nav>
        <a href="login.php" class="login-btn">Login</a>
    </header>
   
        <!-- Report Found Item Form -->
        <div class="form-box">
            <h2>📢 Report a Found Item</h2>
            <form method="POST">
                <label>Item Name:</label>
                <input type="text" name="item_name" required autocomplete="off">

                <label>Description:</label>
                <textarea name="description" required autocomplete="off"></textarea>

                <label>Date Found:</label>
                <input type="date" name="date_found" required autocomplete="off">

                <label>Location Found:</label>
                <input type="text" name="location_found" required autocomplete="off">

                <label>Upload Photo:</label>
                <input type="file" name="photo" accept="image/*">

                <label>Finder's Contact:</label>
                <input type="tel" name="contact_info" placeholder="07XXXXXXXX or +2547XXXXXXXX" required autocomplete="off">

                <button type="submit">Submit</button>
            </form>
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

     // Handle File Upload
    $photo = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/tiff', 'image/bmp', 'image/jpg', 'image/jfif'];
        $maxFileSize = 5 * 1024 * 1024; // 5MB file size limit
        $target_dir = "image/";  // Changed folder name to 'image'

        // Check for valid file type
        if (!in_array($_FILES['photo']['type'], $allowedTypes)) {
            $errors[] = "❌ Invalid file type. Only JPEG, PNG, GIF, TIFF, JFIF and BMP are allowed.";
        }

        // Check file size
        if ($_FILES['photo']['size'] > $maxFileSize) {
            $errors[] = "❌ File size is too large. Maximum size is 5MB.";
        }

        // Check if 'image' directory exists
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);  // Create the folder with proper permissions
        }

        // Proceed with file upload if no errors
        if (empty($errors)) {
            $photo = $target_dir . basename($_FILES["photo"]["name"]);
            if (!move_uploaded_file($_FILES["photo"]["tmp_name"], $photo)) {
                $errors[] = "❌ Error uploading file.";
            }
        }
    }

    // Insert into Database if no errors
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO found_items (item_name, description, date_found, location_found, photo, contact_info, status)
                                VALUES (?, ?, ?, ?, ?, ?, 'pending')");

        if (!$stmt) {
            die("❌ Error preparing statement: " . $conn->error);
        }

        $stmt->bind_param("ssssss", $item_name, $description, $date_found, $location_found, $photo, $contact_info);

        if ($stmt->execute()) {
            echo "✅ Found item report submitted and is pending admin approval.";
        } else {
            echo "❌ Error executing query: " . $stmt->error;
        }

        $stmt->close();
    } else {
        foreach ($errors as $error) {
            echo $error . "<br>";
        }
    }

    $conn->close();

}
 ?>