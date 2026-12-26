<?php
require __DIR__ . "/xml_helpers.php";
// نقبل الطلب من زر الحذف فقط
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  die("Use the Delete button in the customer list.");
}
$email = strtolower(trim($_POST["email"]));
// فتح الملف والبحث عن العميل
$xml = loadCustomers();
$i = 0;
foreach ($xml->customer as $customer) {
  // مقارنة الايميل
  if ((string)$customer["email"] === $email) {
    // حذف هذا العميل فقط
    unset($xml->customer[$i]);
    // الحفظ والرجوع للقائمة
    saveCustomers($xml);
    header("Location: index.php#list-customers");
    exit;
  }
  $i++;
}
// اذا ما لقينا الايميل ما نغير شي
die("Customer not found. <a href='index.php'>Back</a>");
