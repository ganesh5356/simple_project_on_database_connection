<!DOCTYPE html>
<html>
<head>
    <title>Student Data</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>WELCOME TO MY WEBSITE</h1>

        <form method="post">
            <label>Name:</label>
            <input type="text" name="name" required>
            <label>Age:</label>
            <input type="text" name="age" required>
            <label>Mobile No:</label>
            <input type="text" name="mobile" required>
            <input type="submit" name="sub" value="Submit">
        </form>

        <?php
        // Connect to the database
        $con = mysqli_connect('localhost', 'root', '', 'logindb');

        // Check connection
        if (!$con) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Handle form submission
        if (isset($_POST['sub'])) {
            $Name = mysqli_real_escape_string($con, $_POST['name']);
            $Age = mysqli_real_escape_string($con, $_POST['age']);
            $Mobile_no = mysqli_real_escape_string($con, $_POST['mobile']);

            $query = "INSERT INTO signin (Name, Age, Mobile_no)
                      VALUES ('$Name', '$Age', '$Mobile_no')";

            $run = mysqli_query($con, $query);

            if ($run) {
                echo "<div class='message success'>Data inserted successfully.</div>";
            } else {
                echo "<div class='message error'>Error: " . mysqli_error($con) . "</div>";
            }
        }
        ?>
    </div>
</body>
</html>