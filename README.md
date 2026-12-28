# dcit201-assignment2-php-22478942
# DCIT 201: Programming I — Assignment 2 (PHP OOP)

- **Name:** Zechariah Samuel Egyei
- **Student ID:** 22478942
- **Course:** DCIT 201: Programming I (First Semester, 2026/2027)
- **Repository:** https://github.com/szechariah943-maker/dcit201-assignment2-php-22478942
Outputs for each question
Q1
Student: Zechariah Samuel Egyei (22478942)
Add DCIT 201 (84.5): true
Add DCIT 203 (76.0): true
Add MATH 223 (68.0): true
Add CBAS 210 (41.0): true
Reject score > 100 (DCIT 207, 105): false
Reject duplicate (DCIT 201, 90): false
Reject bad code (dcit201, 80): false
Course count: 4
Average: 67.38
Grade DCIT 201: A
Grade DCIT 203: B+
Grade MATH 223: C+
Grade CBAS 210: F
Grade DCIT 211 (missing): N/A
Caught empty name: Name cannot be empty.
Caught private $scores access: Cannot access private property StudentRecord::$scores
Caught readonly $studentId edit: Cannot modify readonly property StudentRecord::$studentId
Q2
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-15
Fresh Milk 1L (FD-002) - GHS 28.00 | Expires: 2026-10-01
Desk Lamp (EL-101) - GHS 180.00 | Warranty: 12 months
Galaxy A55 (PH-201) - GHS 3400.00 | Warranty: 24 months | Storage: 256GB
Rice expired on 2026-12-28: false
Milk expired on 2026-10-01: true
Phone after 10% discount: Galaxy A55 (PH-201) - GHS 3060.00 | Warranty: 24 months | Storage: 256GB
SmartPhone instanceof Product: true
SmartPhone parent class: ElectronicItem
Q3
Amount: GHS 200.00 | Method: Mobile Money (MTN - 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 4242 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total Fees: GHS 10.50
Caught invalid mobile money number: Mobile money number must be 10 digits starting with 0.
Q4
--- CSV EXPORT ---
Student,Course,Score
Ama Mensah,DCIT 201,88
Kwame Boateng,DCIT 201,76
Efua Addo,DCIT 201,92
Records: 3 | Generated on 2026-12-28

--- MARKDOWN EXPORT ---
# Lab Scores Report

| Student | Course | Score |
| --- | --- | --- |
| Ama Mensah | DCIT 201 | 88 |
| Kwame Boateng | DCIT 201 | 76 |
| Efua Addo | DCIT 201 | 92 |
Records: 3 | Generated on 2026-12-28

Saved CSV: output/lab-scores.csv
Saved MD: output/lab-scores.md
Caught abstract instantiation: Cannot instantiate abstract class ReportExporter

In Your README Answers

Question 1: private vs readonly
- private controls visibility: only methods inside StudentRecord can read or modify the property. External code cannot access $scores directly at all.
- readonly controls mutability: once a readonly property is initialized (in the constructor), it cannot be reassigned again, even from inside the class.
- $studentId is public readonly because outside code (like a transcript viewer or test script) needs to read the student's ID directly, while guaranteeing the ID can never be changed after the record is created.
- $scores is private because the array must remain mutable over time (new courses get added), but every update must pass through addScore() so course-code format, range (0-100), and duplicate checks are enforced.

Question 2: protected vs private and final methods
- SmartPhone inherits from ElectronicItem, which inherits from Product. Because $name is protected, subclasses can access $this->name directly. Because $sku is private, it belongs strictly to Product and cannot be accessed directly in subclasses; they must use getSku().
- Trying to override getSku() in FoodItem produces a fatal error because Product::getSku() is declared final:
  Fatal error: Cannot override final method Product::getSku() in q2-inheritance/FoodItem.php
  Marking getSku() as final guarantees that every subclass returns the exact original SKU stored in Product without altering it.

Question 3: Polymorphism in checkout()
- checkout(PaymentMethod $method, float $amount) only depends on the PaymentMethod interface contract (getName() and getFee()). At runtime, PHP uses dynamic dispatch to call the implementation belonging to the actual object passed in (MobileMoney, CardPayment, CashPayment, or BankTransfer). That is why the same function produces different results without using if, switch, or instanceof.
- To add a new payment type (for example, GiftVoucher):
  - Add: A new class GiftVoucher implements PaymentMethod implementing getName() and getFee(float $amount).
  - Do not change: PaymentMethod, checkout(), or any of the existing payment classes.

Question 4: final vs abstract, and Interface vs Abstract Class vs Trait
- export() is final so every exporter follows the exact same workflow (header -> rows -> footer) and cannot break the template order. formatHeader() and formatRow() are abstract because each output format (CSV vs Markdown) must provide its own formatting rules.
- Interface (Exportable): Defines the public contract (export() and getFileExtension()) that any exportable class must fulfill so functions like saveReport() can work with any exporter type.
- Abstract class (ReportExporter): Holds shared state ($title, $date), enforces the template method (final export()), provides shared footer logic, and delegates format-specific steps to subclasses.
- Trait (Timestampable): Provides reusable horizontal behavior (stamp(string $date)) that can be mixed into ReportExporter (or any unrelated class) without needing inheritance.

AI Usage Statement
I used an AI assistant to help explain PHP 8 OOP concepts (constructor property promotion, readonly, match, traits, and final vs abstract methods), troubleshoot VS Code diagnostics on intentional try/catch tests, and assist with structuring the code and README.md.