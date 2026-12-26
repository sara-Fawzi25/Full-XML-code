<?php
require __DIR__ . "/xml_helpers.php";
// نقبل البيانات من الفورم فقط
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  die("Use the Add Customer form.");
}
// استلام البيانات وتنظيفها
$email = strtolower(trim($_POST["email"]));
$name = trim($_POST["name"]);
$phone = trim($_POST["phone"]);
// التحقق: الايميل لازم فيه @
if (strpos($email, "@") === false) {
  die("The email must contain @. <a href='index.php'>Back</a>");
}
// التحقق: الاسم مو فاضي والجوال 10 ارقام
if ($name === "" || !preg_match("/^[0-9]{10}$/", $phone)) {
  die("Enter a valid name and a 10-digit phone. <a href='index.php'>Back</a>");
}
// قراءة الملف ومنع تكرار الايميل
$xml = loadCustomers();
foreach ($xml->customer as $customer) {
  if ((string)$customer["email"] === $email) {
    die("This email already exists. <a href='index.php'>Back</a>");
  }
}
// اضافة عميل جديد
$customer = $xml->addChild("customer");
$customer->addAttribute("email", $email);
// حماية الرموز الخاصة
$customer->addChild("name", htmlspecialchars($name, ENT_XML1, "UTF-8"));
$customer->addChild("phone", htmlspecialchars($phone, ENT_XML1, "UTF-8"));
// الحفظ والرجوع للقائمة
saveCustomers($xml);
header("Location: index.php#list-customers");
exit;
