<?php
session_start();
require 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

function clean($data){
    return htmlspecialchars(trim($data));
}

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $fullName = clean($_POST['fullName']);
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $age = $_POST['age'];
    $religion = clean($_POST['religion']);
    $caste = clean($_POST['caste']);
    $height = clean($_POST['height']);
    $weight = clean($_POST['weight']);
    $education = clean($_POST['education']);
    $occupation = clean($_POST['occupation']);
    $income = clean($_POST['income']);
    $email = clean($_POST['email']);
    $phone = clean($_POST['phone']);
    $address = clean($_POST['address']);
    $family = clean($_POST['family']);
    $about = clean($_POST['about']);
    $photoName = '';

    // Handle photo upload
    if(isset($_FILES['photo']) && $_FILES['photo']['error'] === 0){
        $allowed = ['image/jpeg','image/png'];
        if(in_array($_FILES['photo']['type'],$allowed)){
            $targetDir = "uploads/";
            if(!is_dir($targetDir)) mkdir($targetDir,0777,true);
            $photoName = time().'_'.basename($_FILES['photo']['name']);
            move_uploaded_file($_FILES['photo']['tmp_name'], $targetDir.$photoName);
        }
    }

    // Check if biodata exists
    $check = $conn->prepare("SELECT id FROM biodata WHERE user_id=?");
    $check->bind_param("i", $user_id);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        // Update existing
        $update = $conn->prepare("UPDATE biodata SET fullName=?, gender=?, dob=?, age=?, religion=?, caste=?, height=?, weight=?, education=?, occupation=?, income=?, email=?, phone=?, address=?, family=?, about=?, photo=? WHERE user_id=?");
        $update->bind_param(
            "sssissiiissssssssi",
            $fullName, $gender, $dob, $age, $religion, $caste, $height, $weight, $education, $occupation, $income, $email, $phone, $address, $family, $about, $photoName, $user_id
        );
        $update->execute();
        $success = "Biodata updated successfully!";
    } else{
        // Insert new
        $insert = $conn->prepare("INSERT INTO biodata (user_id, fullName, gender, dob, age, religion, caste, height, weight, education, occupation, income, email, phone, address, family, about, photo) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $insert->bind_param(
            "ississiiisssssssssi",
            $user_id, $fullName, $gender, $dob, $age, $religion, $caste, $height, $weight, $education, $occupation, $income, $email, $phone, $address, $family, $about, $photoName
        );
        $insert->execute();
        $success = "Biodata saved successfully!";
    }
}

// Fetch existing data
$data = [];
$result = $conn->query("SELECT * FROM biodata WHERE user_id=$user_id");
if($result->num_rows > 0) $data = $result->fetch_assoc();
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Matrimonial Biodata Dashboard</title>
  <style>
    :root {
      --accent: #2563eb;
      --bg: #f7fafc;
      --card: #ffffff;
      --muted: #6b7280;
    }

    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background: linear-gradient(180deg, var(--bg), #eef2ff 60%);
      color: #0f172a;
      padding: 32px;
    }

    .container {
      max-width: 880px;
      margin: 0 auto;
      background: var(--card);
      border-radius: 12px;
      box-shadow: 0 8px 30px rgba(2, 6, 23, 0.08);
      padding: 24px;
    }

    h1 { margin: 0 0 8px; font-size: 20px; }
    p.lead { margin: 0 0 20px; color: var(--muted); }
    form { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px; }
    input, select, textarea { width: 100%; padding: 10px 12px; border: 1px solid #e6e9ef; border-radius: 8px; font-size: 14px; }
    textarea { min-height: 100px; resize: vertical; }
    .full { grid-column: 1 / -1; }
    .buttons { display: flex; gap: 12px; align-items: center; margin-top: 8px; }
    button { padding: 10px 14px; border-radius: 8px; border: none; cursor: pointer; font-weight: 700; }
    .btn-primary { background: var(--accent); color: white; }
    .btn-ghost { background: transparent; border: 1px solid #e6e9ef; }
    .hint { font-size: 12px; color: var(--muted); margin-top: 6px; }
    .photo-wrap { display: flex; gap: 12px; align-items: center; }
    .photo-preview { width: 96px; height: 96px; border-radius: 8px; background: #eef2ff; display: flex; align-items: center; justify-content: center; font-size: 12px; color: var(--muted); overflow: hidden; }
    .photo-preview img { width: 100%; height: 100%; object-fit: cover; }
    .success-box { background: #ecfdf5; border: 1px solid #bbf7d0; padding: 12px; border-radius: 8px; color: #064e3b; margin-top: 12px; }
  </style>
</head>

<body>
  <div class="container">
    <h1>Matrimonial Biodata Dashboard</h1>
    <p class="lead">Update your details here. Photo preview and age auto-calculation included.</p>

    <?php if(isset($success)): ?>
      <div class="success-box"><?= $success ?></div>
    <?php endif; ?>

    <form id="biodata" method="POST" enctype="multipart/form-data" novalidate>
      <div>
        <label>Full Name *</label>
        <input name="fullName" type="text" required minlength="3" value="<?= $data['fullName'] ?? '' ?>" />
      </div>
      <div>
        <label>Gender *</label>
        <select name="gender" required>
          <option value="">Select gender</option>
          <option value="Male" <?= ($data['gender']??'')==='Male'?'selected':'' ?>>Male</option>
          <option value="Female" <?= ($data['gender']??'')==='Female'?'selected':'' ?>>Female</option>
          <option value="Other" <?= ($data['gender']??'')==='Other'?'selected':'' ?>>Other</option>
        </select>
      </div>
      <div>
        <label>DOB *</label>
        <input id="dob" name="dob" type="date" required value="<?= $data['dob'] ?? '' ?>" />
        <div class="hint">Age will be calculated automatically.</div>
      </div>
      <div>
        <label>Age *</label>
        <input id="age" name="age" type="number" required min="18" max="100" value="<?= $data['age'] ?? '' ?>" />
      </div>
      <div>
        <label>Religion</label>
        <select name="religion">
          <option value="">Select</option>
          <option value="Islam" <?= ($data['religion']??'')==='Islam'?'selected':'' ?>>Islam</option>
          <option value="Hindu" <?= ($data['religion']??'')==='Hindu'?'selected':'' ?>>Hindu</option>
          <option value="Christian" <?= ($data['religion']??'')==='Christian'?'selected':'' ?>>Christian</option>
          <option value="Buddhist" <?= ($data['religion']??'')==='Buddhist'?'selected':'' ?>>Buddhist</option>
          <option value="Other" <?= ($data['religion']??'')==='Other'?'selected':'' ?>>Other</option>
        </select>
      </div>
      <div>
        <label>Caste / Community</label>
        <input name="caste" type="text" value="<?= $data['caste'] ?? '' ?>" />
      </div>
      <div>
        <label>Height (cm)</label>
        <input name="height" type="number" min="50" max="250" value="<?= $data['height'] ?? '' ?>" />
      </div>
      <div>
        <label>Weight (kg)</label>
        <input name="weight" type="number" min="20" max="300" value="<?= $data['weight'] ?? '' ?>" />
      </div>
      <div>
        <label>Education *</label>
        <input name="education" type="text" required value="<?= $data['education'] ?? '' ?>" />
      </div>
      <div>
        <label>Occupation *</label>
        <input name="occupation" type="text" required value="<?= $data['occupation'] ?? '' ?>" />
      </div>
      <div>
        <label>Income</label>
        <input name="income" type="text" value="<?= $data['income'] ?? '' ?>" />
      </div>
      <div class="full">
        <label>Email *</label>
        <input name="email" type="email" required value="<?= $data['email'] ?? '' ?>" />
      </div>
      <div>
        <label>Phone *</label>
        <input name="phone" type="tel" required value="<?= $data['phone'] ?? '' ?>" />
      </div>
      <div>
        <label>Address</label>
        <input name="address" type="text" value="<?= $data['address'] ?? '' ?>" />
      </div>
      <div class="full">
        <label>Family</label>
        <textarea name="family"><?= $data['family'] ?? '' ?></textarea>
      </div>
      <div class="full">
        <label>About / Expectations</label>
        <textarea name="about"><?= $data['about'] ?? '' ?></textarea>
      </div>
      <div>
        <label>Photo *</label>
        <div class="photo-wrap">
          <input id="photo" name="photo" type="file" accept="image/jpeg,image/png" />
          <div class="photo-preview" id="photoPreview">
            <?php if(!empty($data['photo'])): ?>
              <img src="uploads/<?= $data['photo'] ?>" />
            <?php else: ?>
              No photo
            <?php endif; ?>
          </div>
        </div>
      </div>
      <div class="full buttons">
        <button class="btn-primary" type="submit">Save / Update</button>
        <button class="btn-ghost" type="reset">Reset</button>
      </div>
    </form>
  </div>

  <script>
    // Age auto-calc
    document.getElementById('dob').addEventListener('change', e => {
      const dob = new Date(e.target.value);
      if(isNaN(dob)) return;
      const today = new Date();
      let age = today.getFullYear() - dob.getFullYear();
      if(today.getMonth() < dob.getMonth() || (today.getMonth() === dob.getMonth() && today.getDate() < dob.getDate())) age--;
      document.getElementById('age').value = age;
    });

    // Photo preview
    const photoInput = document.getElementById('photo');
    const photoPreview = document.getElementById('photoPreview');
    photoInput.addEventListener('change', e => {
      const file = e.target.files[0];
      if(!file){ photoPreview.innerHTML = 'No photo'; return; }
      if(!['image/jpeg','image/png'].includes(file.type)){ alert('Only JPG/PNG allowed'); e.target.value=''; photoPreview.innerHTML='No photo'; return; }
      if(file.size>2*1024*1024){ alert('Max 2MB'); e.target.value=''; photoPreview.innerHTML='No photo'; return; }
      const reader = new FileReader();
      reader.onload = ev => photoPreview.innerHTML = `<img src="${ev.target.result}" />`;
      reader.readAsDataURL(file);
    });
  </script>
</body>
</html>
