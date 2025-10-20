<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP Form Validation Example</title>
  <style>
    body {
      background: linear-gradient(135deg, #f8f9fa, #e9ecef);
      font-family: 'Poppins', sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }

    form {
      background: #fff;
      padding: 2rem 2.5rem;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 400px;
    }

    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 1.5rem;
    }

    label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 500;
      color: #333;
    }

    input[type="text"],
    input[type="file"] {
      width: 100%;
      padding: 10px 12px;
      margin-bottom: 1rem;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
      transition: border-color 0.2s ease;
    }

    input[type="text"]:focus,
    input[type="file"]:focus {
      border-color: #007bff;
      outline: none;
      box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.1);
    }

    .gender-group {
      margin-bottom: 1.5rem;
    }

    .gender-group label {
      display: inline-block;
      margin-right: 10px;
      font-weight: normal;
    }

    input[type="radio"] {
      margin-right: 5px;
      accent-color: #007bff;
    }

    input[type="submit"] {
      width: 100%;
      padding: 10px;
      background: #007bff;
      color: #fff;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 1rem;
      transition: background 0.3s ease;
    }

    input[type="submit"]:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>
  <form method="post" action="rcv_data.php" enctype="multipart/form-data">
    <h2>PHP Form Validation Example</h2>

    <label for="name">Name:</label>
    <input type="text" name="name" id="name" required />

    <label for="email">E-mail:</label>
    <input type="text" name="email" id="email" required />

    <label for="image">File:</label>
    <input type="file" name="image" id="image" required />

    <div class="gender-group">
      <label>Gender:</label>
      <input type="radio" name="gender" value="female" /> Female
      <input type="radio" name="gender" value="male" /> Male
      <input type="radio" name="gender" value="other" /> Other
    </div>

    <input type="submit" name="submit" value="Submit" />
  </form>
</body>
</html>
