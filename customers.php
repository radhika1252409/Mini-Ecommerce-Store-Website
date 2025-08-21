<?php
// Database connection (same as your other files)
$conn = new mysqli("localhost", "root", "", "MiniEcommerceStore", 3306);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch customer details (adjust column names to your DB table)
$sql = "SELECT CustomerID, Name, Email FROM CUSTOMER";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registered Customers</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #fdf6f9;
      margin: 0;
      padding: 20px;
    }
    h2 {
      color: #6a1b9a;
      text-align: center;
    }
    table {
      width: 80%;
      margin: 20px auto;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 12px 15px;
      border: 1px solid #ddd;
      text-align: center;
    }
    th {
      background: #e1bee7;
      color: #4a148c;
    }
    tr:hover {
      background: #f3e5f5;
    }
  </style>
</head>
<body>
  <h2>Registered Customers</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . htmlspecialchars($row["CustomerID"]) . "</td>
                    <td>" . htmlspecialchars($row["Name"]) . "</td>
                    <td>" . htmlspecialchars($row["Email"]) . "</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='3'>No customers found</td></tr>";
    }
    $conn->close();
    ?>
  </table>
</body>
</html>
