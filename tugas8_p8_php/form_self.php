<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Form</h2>
<?php
$nameErr = "";
$name = "";
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if (empty($_POST["name"])){
            $nameErr = "nama harus diisi";
        } else {
            $name = $_POST["name"];
            echo "data berhasil disimpan";
        }
    }
?>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required><br><br>
        <span Class="error"><?php echo $nameErr; ?></span><br><br>
        <input type="submit" value="Submit" name="submit">
    </form>

</body>
</html>