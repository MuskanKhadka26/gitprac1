<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Profile</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #2c3e50;
      --accent: #4e73df;
      --bg: #f4f6f8;
      --card-bg: #fff;
      --text: #333;
      --border: #e0e0e0;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background-color: var(--bg);
      color: var(--text);
      padding: 50px 20px;
    }

    .profile-card {
      max-width: 750px;
      margin: auto;
      background-color: var(--card-bg);
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
      padding: 40px;
      display: flex;
      flex-direction: column;
      gap: 30px;
    }

    .profile-header {
      display: flex;
      align-items: center;
      gap: 25px;
    }

    .profile-header img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid var(--accent);
    }

    .profile-header h2 {
      font-size: 1.8rem;
      color: var(--primary);
    }

    .form-section {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
    }

    label {
      font-weight: 600;
      margin-bottom: 6px;
    }

    input,
    select {
      padding: 10px 12px;
      border: 1px solid var(--border);
      border-radius: 8px;
      font-size: 1rem;
      background-color: #fff;
    }

    input[type="file"] {
      padding: 6px 0;
      border: none;
    }

    .form-group.full-width {
      grid-column: 1 / -1;
    }

    .btn {
      margin-top: 20px;
      padding: 12px 20px;
      background-color: var(--accent);
      color: white;
      border: none;
      font-weight: 600;
      font-size: 1rem;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn:hover {
      background-color: #3652c0;
    }

    @media (max-width: 768px) {
      .form-section {
        grid-template-columns: 1fr;
      }

      .profile-header {
        flex-direction: column;
        text-align: center;
      }
    }
  </style>
</head>
<body>

<div class="profile-card">
  <!-- Header -->
  <div class="profile-header">
    <img id="profilePreview" src="img/default-profile.png" alt="Profile Picture">
    <div>
      <h2>Mahima Parajuli</h2>
      <p>BSc Computer Science</p>
    </div>
  </div>

  <!-- Profile Form -->
  <form method="post" action="update_profile.php" enctype="multipart/form-data">
    <div class="form-section">
      <div class="form-group full-width">
        <label for="profilePic">Upload New Profile Picture</label>
        <input type="file" id="profilePic" name="profilePic" accept="image/*" onchange="previewImage(event)">
      </div>

      <div class="form-group">
        <label for="fullName">Full Name</label>
        <input type="text" id="fullName" name="fullName" value="Mahima Parajuli">
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="mahima@example.com">
      </div>

      <div class="form-group">
        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" value="‪+977-9800000000‬">
      </div>

      <div class="form-group">
        <label for="course">Course</label>
        <select id="course" name="course">
          <option>BSc Computer Science</option>
          <option>BCA</option>
          <option>BIT</option>
          <option>BIM</option>
        </select>
      </div>

      <div class="form-group">
        <label for="admissionYear">Admission Year</label>
        <input type="text" id="admissionYear" name="admissionYear" value="2023">
      </div>
    </div>

    <button class="btn" type="submit">Update Profile</button>
  </form>
</div>

<script>
  function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function () {
      const output = document.getElementById('profilePreview');
      output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
  }
</script>

</body>
</html>