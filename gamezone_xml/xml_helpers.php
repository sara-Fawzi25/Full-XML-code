<?php
// دالة قراءة ملف XML
function loadCustomers() {
  $file = __DIR__ . "/customers.xml";
  $xml = simplexml_load_file($file, "SimpleXMLElement", LIBXML_NONET);
  // التأكد ان الملف سليم واسم الجذر صحيح
  if ($xml === false || $xml->getName() !== "customers") {
    die("Error reading customers.xml");
  }
  return $xml;
}

// دالة حفظ التعديلات في الملف
function saveCustomers($xml) {
  $file = __DIR__ . "/customers.xml";
  if (!$xml->asXML($file)) {
    die("Could not save customers.xml");
  }
}

// دالة لعرض النص بشكل آمن
function h($value) {
  return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
