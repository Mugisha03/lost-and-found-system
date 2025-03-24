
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
            <form>
                <label>Item Name:</label>
                <input type="text" name="item" required>

                <label>Description:</label>
                <textarea name="description" required></textarea>

                <label>Date Found:</label>
                <input type="date" name="date_found" required>

                <label>Location Found:</label>
                <input type="text" name="location_found" required>

                <label>Upload Photo:</label>
                <input type="file" name="photo" accept="image/*">

                <label>Finder's Contact:</label>
                <input type="email" name="finder_email" placeholder="example@email.com" required>

                <button type="submit">Submit</button>
            </form>
        </div>


</body>
</html>