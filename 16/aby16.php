
<html>
<head>
    <title>Student Form</title>
</head>

<body style="background-color: lightblue; text-align: center;">

<h2>Student Details Form</h2>

<form method="post">

    Name:
    <input type="text" name="name" required>
    <br><br>

    Student ID:
    <input type="text" name="sid" required>
    <br><br>

    Email:
    <input type="email" name="email" required>
    <br><br>

    Address:
    <textarea name="address" required></textarea>
    <br><br>

    Gender:
    <select name="gender" required>
        <option value="">Select</option>
        <option>Male</option>
        <option>Female</option>
        <option>Other</option>
    </select>
    <br><br>

    Date of Birth:
    <input type="date" name="dob" required>
    <br><br>

    Phone:
    <input type="text" name="phone" required>
    <br><br>

    <input type="submit" name="submit" value="Submit">

</form>

<?php

if(isset($_POST['submit']))
{
    echo "<h2>Student Details</h2>";

    echo "Name: " . htmlspecialchars($_POST['name']) . "<br><br>";
    echo "Student ID: " . htmlspecialchars($_POST['sid']) . "<br><br>";
    echo "Email: " . htmlspecialchars($_POST['email']) . "<br><br>";
    echo "Address: " . htmlspecialchars($_POST['address']) . "<br><br>";
    echo "Gender: " . htmlspecialchars($_POST['gender']) . "<br><br>";
    echo "Date of Birth: " . htmlspecialchars($_POST['dob']) . "<br><br>";
    echo "Phone: " . htmlspecialchars($_POST['phone']);
}

?>

</body>
</html>
