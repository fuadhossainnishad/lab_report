<?php
echo "<!doctype html>
<html lang='en'>
<head>
<meta charset='utf-8'>
<meta name='viewport' content='width=device-width, initial-scale=1'>
<title>Biodata Submission Result</title>
<style>
    body {
        font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
        background: #f7fafc;
        margin: 0;
        padding: 32px;
        color: #0f172a;
    }
    .container {
        max-width: 800px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 8px 30px rgba(2, 6, 23, 0.08);
    }
    h1 {
        color: #2563eb;
        font-size: 24px;
        margin-bottom: 16px;
    }
    .field {
        margin-bottom: 12px;
    }
    .field strong {
        display: inline-block;
        width: 150px;
        color: #2563eb;
    }
    .photo img {
        max-width: 200px;
        border-radius: 8px;
        margin-top: 8px;
    }
    .success-box {
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        padding: 16px;
        border-radius: 8px;
        margin-bottom: 24px;
        color: #064e3b;
    }
</style>
</head>
<body>
<div class='container'>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    function clean($data) {
        return htmlspecialchars(trim($data));
    }

    $fullName = clean($_POST['fullName'] ?? '');
    $gender = clean($_POST['gender'] ?? '');
    $dob = $_POST['dob'] ?? '';
    $age = $_POST['age'] ?? '';
    $religion = clean($_POST['religion'] ?? '');
    $caste = clean($_POST['caste'] ?? '');
    $height = clean($_POST['height'] ?? '');
    $weight = clean($_POST['weight'] ?? '');
    $education = clean($_POST['education'] ?? '');
    $occupation = clean($_POST['occupation'] ?? '');
    $income = clean($_POST['income'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $phone = clean($_POST['phone'] ?? '');
    $address = clean($_POST['address'] ?? '');
    $family = clean($_POST['family'] ?? '');
    $about = clean($_POST['about'] ?? '');
    $agree = isset($_POST['agree']) ? 'Yes' : 'No';

    if (empty($age) && !empty($dob)) {
        $birthDate = new DateTime($dob);
        $today = new DateTime();
        $age = $today->diff($birthDate)->y;
    }

    $photoName = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $allowed = ['image/jpeg', 'image/png'];
        if (in_array($_FILES['photo']['type'], $allowed)) {
            $targetDir = "uploads/";
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
            $photoName = time() . '_' . basename($_FILES['photo']['name']);
            move_uploaded_file($_FILES['photo']['tmp_name'], $targetDir . $photoName);
        }
    }

    echo "<div class='success-box'>Biodata Submitted Successfully!</div>";
    
    echo "<div class='field'><strong>Name:</strong> $fullName</div>";
    echo "<div class='field'><strong>Gender:</strong> $gender</div>";
    echo "<div class='field'><strong>DOB:</strong> $dob</div>";
    echo "<div class='field'><strong>Age:</strong> $age</div>";
    echo "<div class='field'><strong>Religion:</strong> $religion</div>";
    echo "<div class='field'><strong>Caste:</strong> $caste</div>";
    echo "<div class='field'><strong>Height:</strong> $height cm</div>";
    echo "<div class='field'><strong>Weight:</strong> $weight kg</div>";
    echo "<div class='field'><strong>Education:</strong> $education</div>";
    echo "<div class='field'><strong>Occupation:</strong> $occupation</div>";
    echo "<div class='field'><strong>Income:</strong> $income</div>";
    echo "<div class='field'><strong>Email:</strong> $email</div>";
    echo "<div class='field'><strong>Phone:</strong> $phone</div>";
    echo "<div class='field'><strong>Address:</strong> $address</div>";
    echo "<div class='field'><strong>Family:</strong> $family</div>";
    echo "<div class='field'><strong>About:</strong> $about</div>";
    echo "<div class='field'><strong>Agreed:</strong> $agree</div>";

    if ($photoName) {
        echo "<div class='field photo'><strong>Photo:</strong><br><img src='uploads/$photoName' alt='Uploaded Photo'></div>";
    }

} else {
    echo "<div class='success-box' style='background:#fef3f3;color:#b91c1c;border-color:#fca5a5;'>Please submit the form properly.</div>";
}

echo "</div></body></html>";
?>
