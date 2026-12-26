<?php
// صفحة العملاء: اضافة وعرض وحذف من ملف XML
require __DIR__ . "/xml_helpers.php";
$xml = loadCustomers();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GameZone | Customers</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <!-- رأس الصفحة: الشعار واسم المتجر -->
  <!-- لتغيير الشعار: حطي صورتك في مجلد images وغيري الاسم هنا -->
  <header>
    <h1>GameZone</h1>
  </header>

  <!-- القائمة -->
  <nav>
    <ul>
      <li><a href="#add-customer">Add Customer</a></li>
      <li><a href="#list-customers">List Customers</a></li>
      <li><a href="#contact">Contact Us</a></li>
    </ul>
  </nav>

  <main>
    <section class="box">
      <h2>Customer Interest</h2>

      <!-- ===== فورم الاضافة (ADD) ===== -->
      <h3 id="add-customer">Add Customer</h3>
      <form action="add.php" method="post">
        <p>
          <label for="cust-email">Email (must contain @):</label>
          <input type="email" id="cust-email" name="email" required>
        </p>
        <p>
          <label for="cust-name">Full Name:</label>
          <input type="text" id="cust-name" name="name" required>
        </p>
        <p>
          <label for="cust-phone">Phone (10 digits):</label>
          <input type="tel" id="cust-phone" name="phone" pattern="[0-9]{10}" required>
        </p>
        <div class="buttons">
          <button type="submit">Add Customer</button>
          <button type="reset" class="clear">Clear</button>
        </div>
      </form>

      <!-- ===== قائمة العملاء (LIST) ===== -->
      <h3 id="list-customers">List Customers</h3>
      <p>Selected game: <?php echo h($xml["game"]); ?></p>
      <div class="scroll">
      <table>
        <thead>
          <tr>
            <th scope="col">Email</th>
            <th scope="col">Full Name</th>
            <th scope="col">Phone</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          <!-- صف لكل عميل في ملف XML -->
          <?php foreach ($xml->customer as $customer) { ?>
          <tr>
            <td><?php echo h($customer["email"]); ?></td>
            <td><?php echo h($customer->name); ?></td>
            <td><?php echo h($customer->phone); ?></td>
            <td>
              <!-- زر الحذف (DELETE) لكل عميل -->
              <form action="delete.php" method="post" onsubmit="return confirm('Delete this customer?');">
                <input type="hidden" name="email" value="<?php echo h($customer["email"]); ?>">
                <button type="submit">Delete</button>
              </form>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
      </div>
      <p>Total customers: <?php echo count($xml->customer); ?></p>
    </section>
  </main>

  <!-- أسفل الصفحة: الإيميل وروابط التواصل (غيري الرابط داخل href) -->
  <footer id="contact">
    <p>Contact us: <a href="mailto:info@gamezone.example">info@gamezone.example</a></p>
    <p>
      <a href="https://discord.com/" target="_blank">Discord</a> |
      <a href="https://www.instagram.com/" target="_blank">Instagram</a> |
      <a href="https://x.com/" target="_blank">X</a>
    </p>
  </footer>
</body>
</html>
