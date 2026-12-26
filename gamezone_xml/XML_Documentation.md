# XML Documentation (GameZone)

| File / statement | Purpose |
|---|---|
| customers.xml: `<?xml version="1.0" encoding="UTF-8"?>` | XML declaration: version and character encoding. First line of the file. |
| customers.xml: `<customers game="Sky Quest">` | Root element. The `game` attribute names the selected game. |
| customers.xml: `<customer email="...">` | One customer record. The `email` attribute is unique and identifies the customer. |
| customers.xml: `<name>` and `<phone>` | Child elements storing the name and phone as text (text keeps the leading zeros). |
| customers.xml: `<!-- ... -->` | Comments explaining the data. The parser ignores them. |
| xml_helpers.php: `simplexml_load_file()` | Reads and parses customers.xml into an object. |
| xml_helpers.php: `getName()` | Checks that the root element is `customers`. |
| xml_helpers.php: `asXML($file)` | Writes the changed XML back to customers.xml. |
| xml_helpers.php: `h()` | Escapes text so it is shown safely in HTML. |
| add.php: `$_POST` + `strpos()` | Receives the form data and checks the email contains @. |
| add.php: `preg_match()` | Checks the phone has exactly 10 digits. |
| add.php: `foreach` email check | Stops duplicate emails. |
| add.php: `addChild()` / `addAttribute()` | Creates the new customer, its email attribute, name and phone. |
| add.php: `htmlspecialchars(..., ENT_XML1)` | Escapes special characters for XML. |
| add.php: `saveCustomers()` + `header()` | Saves the XML and returns to the list. |
| delete.php: `foreach` + `$customer["email"] === $email` | Finds the exact customer by email. |
| delete.php: `unset($xml->customer[$i])` | Removes only the matching customer. |
| index.php: `loadCustomers()` | Connects the page to the XML data source. |
| index.php: `foreach` / `count()` | Builds one table row (with a Delete button) per customer and counts the records. |
