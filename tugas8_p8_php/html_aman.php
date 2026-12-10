<!DOCTYPE html>
<html>
<head>
    <title>Form Input Aman & Validasi Email</title>
</head>
<body>

    <h2>Form Input PHP Aman</h2>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label for="input">Masukkan Input Teks:</label><br>
        <input type="text" name="input" id="input" required><br><br>

        <!-- Penambahan input untuk email -->
        <label for="email">Masukkan Email:</label><br>
        <input type="text" name="email" id="email" required><br><br>

        <input type="submit" name="submit" value="Submit">
    </form>

    <br>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // 1. Pengolahan dan sanitasi input teks (Langkah 2)
        $input = $_POST['input'];
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        echo "Hasil input: " . $input . "<br>";

        // 2. Pengolahan dan validasi input email (Langkah 6)
        $email = $_POST['email'];
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Lanjutkan dengan pengolahan email yang aman
            echo "Email valid: " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
        } else {
            // Tangani input yang tidak valid
            echo "Format email tidak valid!";
        }
    }
    ?>

</body>
</html>
