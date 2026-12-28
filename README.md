### Senanu Yao Folikumah, 22490587
### [Public repo link](https://github.com/self-reliantkid/dcit201-assignment2-php-22490587)

---

## How to Run

### Project
For HTTPS:
``git clone https://github.com/self-reliantkid/dcit201-assignment2-php-22490587.git``

For SSH: ``git clone git@github.com:self-reliantkid/dcit201-assignment2-php-22490587.git``

and then,
``cd dcit201-assignment2-php-22490587``

### Question 1
```
cd q1-encapsulation
php index.php
```

### Question 2
```
cd q2-inheritance
php index.php
```

### Question 3
```
cd q3-polymorphism
php index.php
```

### Question 4
```
cd q4-abstraction
php index.php
```

---

## Output of Questions

### Question 1
```
Score added: true
Score added: true

Score added (above 100): false
Score added (duplicate course): false
Score added (badly formatted course): false

Average: 91.5
Grade: A
Grade: A
Grade: N/A

Name error: Name is empty
Access scores from outside: Cannot access private property StudentRecord::$scores
Change studentId: Cannot modify readonly property StudentRecord::$studentId
```

### Question 2
```
Chocolate chip cookies (MUN-CCK-23431) - GHS 10.00 | Expires: 2027-10-30
Beta Malt (BM-1245) - GHS 13.00 | Expires: 2026-12-17
HP LaserJet (P1006-HP) - GHS 560.00 | Warranty: 24 months
Samsung A14 (SMA14-56899) - GHS 1,850.00 | Warranty: 12 months | Storage: 128GB

Cookie expired: false
Malt expired: true
10% Discount on phone: Samsung A14 (SMA14-56899) - GHS 1,665.00 | Warranty: 12 months | Storage: 128GB

SmartPhone is a Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Question 3
```
Amount: GHS 200.00 | Method: Telecel: 0205679990 | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card - **** **** **** 9012 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer - Ecobank Ghana | Fee: GHS 3.50 | Total: GHS 203.50
Total Fees: GHS 10.50
Invalid number: Phone number is invalid
```

### Question 4
```
name,lab1,lab2,assignment1,assignment2
Ama,60,70,80,93
Kofi,78,77,90,75
Kojo,69,88,80,54
Number of records: 3 | Generated on 2026-12-28


# Grades

| name | lab1 | lab2 | assignment1 | assignment2 |
| --- | --- | --- | --- | --- |
| Ama | 60 | 70 | 80 | 93 |
| Kofi | 78 | 77 | 90 | 75 |
| Kojo | 69 | 88 | 80 | 54 |

Number of records: 3 | Generated on 2026-12-28

Save report as CSV: output/csv-grades.csv
Save report as Markdown: output/md-grades.md
Error message: Cannot instantiate abstract class ReportExporter
```

---

## Answers to _"In Your README"_
### Question 1
`private` is an access modifier that ensures that a field is only accessible within its class while `readonly` ensures that a field cannot be modified after initialization.

`$studentId` is public and readonly because it needs to be visible but can only be set once.

`$scores` is private because it doesn't need to be visible and should only change through `addScore()`.

### Question 2
`SmartPhone` can use `$this->name` because `$name` was declared as `protected` in `Product` hence can be accessed in the class and all subclasses of it. However, `$sku` is `private` and can only be used in the class, so `SmartPhone` cannot access `$this->sku`.

```
PHP Fatal error:  Cannot override final method Product::getSku() 
```

`getSku()` is `final` and cannot be overridden in a subclass.

### Question 3
`checkout()` gives a new result each time because each object has its own `getName()` and `getFee()`.

To support a gift voucher, I will add a `GiftVoucher` class that implements `PaymentMethod` but maintain the `checkout()` function.

### Question 4
`export()` is `final` because every report follows the same steps: header, rows, then footer. No subclass should be able to change that order. `formatHeader()` and `formatRow()` are `abstract` because each format writes them differently, so each exporter must provide its own version.

- **Interface (`Exportable`):** says what an exporter must be able to do. `saveReport()` depends only on this, so it works with any exporter.
- **Abstract class (`ReportExporter`):** holds what the exporters share, which is the title, the date, `export()` and the footer.
- **Trait (`Timestampable`):** gives a class the reusable `stamp()` method without needing a parent class.
---

## Usage of AI tools
### AI Overview (from Google Search)
- To figure out constructor property promotion.
- Understand the uses of `preg_match`.
- To get syntax of a backed `enum`.
- How to use a trait.

### Claude
- To get sample drills to practice basic PHP concepts.
- To review code and spot bugs.
- To explain new PHP concepts.
- To help write the README answers for Question 4.