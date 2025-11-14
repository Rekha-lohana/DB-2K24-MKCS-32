<?php
$conn = new mysqli("localhost", "root", "", "Company_users");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
?>

<!DOCTYPE html>
<html>
<head>
<title>Success</title>
<style>
    body {
        margin: 0;
        padding: 0;
        font-family: Arial;
        background: linear-gradient(-45deg, #ff9ce3, #5ab6ff, #ffb3e6, #6dc3ff);
        background-size: 400% 400%;
        animation: gradient 7s ease infinite;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    @keyframes gradient {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .box {
        background: #fff;
        padding: 30px 45px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        animation: zoom .7s ease;
    }

    @keyframes zoom {
        from { transform: scale(0.6); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    h2 {
        color: #333;
        margin-bottom: 10px;
    }

    .btn {
        display: inline-block;
        margin-top: 12px;
        background: #ff57c2;
        padding: 12px 25px;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-size: 16px;
        transition: .3s;
    }

    .btn:hover {
        background: #ff2ea7;
        transform: scale(1.05);
    }
</style>
</head>
<body>

<div class="box">
<?php
if ($conn->query($sql) === TRUE) {
    echo "<h2>✅ Data Saved!</h2>";
} else {
    echo "<h2>❌ Error</h2><p>" . $conn->error . "</p>";
}
$conn->close();
?>
<br>
<a class="btn" href="form.html">Add Another</a>
</div>

</body>
</html>