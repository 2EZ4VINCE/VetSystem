<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pure CSS Button</title>
  <style>
    input[type="checkbox"] {
      display: none; /* hide checkbox */
    }

    label {
      display: inline-block;
      padding: 12px 24px;
      background-color: #3498db;
      color: white;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s;
      user-select: none;
    }

    input[type="checkbox"]:checked + label {
      background-color: #2ecc71; /* changes when clicked */
    }
  </style>
</head>
<body>

  <input type="checkbox" id="btn">
  <label for="btn">Click Me</label>

</body>
</html>
