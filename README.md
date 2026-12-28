# DCIT 201 Assignment 2: OOP Principles in PHP

- **Name:** Solomon Mawuli Otsyina
- **Student ID:** 22454568
- **Repository:** https://github.com/Solomon076/dcit201-assignment2-php-22454568

## How to run (PHP 8.1 or later)

From the repository root:

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q2-inheritance/override_test.php   # fails on purpose (see Q2 answers)
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

Each question can also be run from inside its own folder with `php index.php`.

---

## Question 1: Encapsulation

### Output

```
=== Creating record ===
Name (trimmed)                            : Solomon Mawuli Otsyina
Student ID                                : 22454568

=== Valid scores ===
addScore(DCIT 201, 85)                    : true
addScore(DCIT 203, 72.5)                  : true
addScore(MATH 121, 66)                    : true
addScore(STAT 111, 58)                    : true
addScore(PHYS 101, 40)                    : true

=== Rejected scores ===
Score above 100 (DCIT 205, 101)           : false
Negative score (DCIT 205, -5)             : false
Duplicate course (DCIT 201, 90)           : false
Bad code "dcit201"                        : false
Bad code "DCIT 20"                        : false

=== Statistics ===
Course count                              : 5
Average                                   : 64.3
Score for DCIT 201                        : 85
Score for ABCD 999 (not added)            : null

=== Grades ===
Grade for DCIT 201                        : A
Grade for DCIT 203                        : B
Grade for MATH 121                        : C+
Grade for STAT 111                        : D+
Grade for PHYS 101                        : F
Grade for ABCD 999                        : N/A

=== Empty record average ===
Average with no scores                    : 0

=== Things that must fail ===
Empty name rejected: Name cannot be empty.
Bad ID rejected: Student ID must be exactly 8 digits.
Cannot read $scores: Cannot access private property StudentRecord::$scores
Cannot change $studentId: Cannot modify readonly property StudentRecord::$studentId
```

### Answer: private vs readonly, and why `$studentId` is public readonly while `$scores` is private

`private` controls **who can access** a property. Only code inside the class that declares it can read or write it. `readonly` controls **how many times it can be assigned**. It can be set once, when the object is created, and never changed afterwards, not even by the class's own methods. So `private` restricts access, while `readonly` restricts modification.

`$studentId` is `public readonly` because the ID is safe to show, so any code can read it directly and no getter is needed. It must never change once the record exists, and `readonly` guarantees that. The test shows that trying to assign to it throws an `Error`.

`$scores` is `private` because it must change over time and every change has to be checked. If it were public, any code could add a score of 150, overwrite an existing score, or use a badly formatted course code. Keeping it private forces all changes through `addScore()`, which validates the course code, the 0 to 100 range and duplicates. It cannot be `readonly` either, because `addScore()` itself has to add to the array. The test shows that reading `$scores` from outside throws an `Error`.

---

## Question 2: Inheritance

### Output

```
=== Summaries ===
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 15.50 - Expires: 2026-01-01
Wireless Mouse (EL-010) - GHS 95.00 - Warranty: 12 months
Galaxy A15 (EL-100) - GHS 2500.00 - Warranty: 24 months - Storage: 128GB

=== Expiry check (today = 2026-01-15) ===
Rice expired? no
Milk expired? yes

=== Discount on phone (10%) ===
Before: Galaxy A15 (EL-100) - GHS 2500.00 - Warranty: 24 months - Storage: 128GB
After:  Galaxy A15 (EL-100) - GHS 2250.00 - Warranty: 24 months - Storage: 128GB

=== Is a SmartPhone a Product? ===
$phone instanceof Product:        true
$phone instanceof ElectronicItem: true
$phone instanceof FoodItem:       false
get_parent_class($phone):          ElectronicItem
get_parent_class(ElectronicItem):  Product

=== Access from subclass ===
name via $this->name = Galaxy A15; sku via getSku() = EL-100

=== Invalid discount ===
Rejected: Discount must be between 0 and 100.
```

### Answer: why SmartPhone can use `$this->name` but not `$this->sku`

`$name` is declared `protected` in `Product`, so it is visible inside `Product` and inside every class that extends it, directly or indirectly. `SmartPhone` is two levels down (Product, ElectronicItem, SmartPhone), but it still inherits `$name`, so `$this->name` works.

`$sku` is declared `private`, so only code written inside `Product` itself can see it. `SmartPhone` inherits the *method* `getSku()` and can call it, but it cannot touch the property directly. That is why `describeAccess()` reads the SKU through `$this->getSku()`.

### Answer: trying to override `getSku()` in `FoodItem`

I created `override_test.php`, which declares `class BadFoodItem extends FoodItem` with its own `getSku()`. Running it gives:

```
Fatal error: Cannot override final method Product::getSku() in C:\Users\SOLOMON OT\OneDrive\Desktop\dcit201 assignment2\dcit201-assignment2-php-22454568\q2-inheritance\override_test.php on line 8
Stack trace:
#0 {main}
```

`getSku()` is declared `final` in `Product`, and `final` means no subclass may redefine the method. PHP checks this when the class is declared, so the script stops with a fatal error before running anything. This protects the SKU, because the stock code identifies the product and no subclass should be able to change how it is reported. `getPrice()` is `final` for the same reason.

Note: `getSummary()` is **not** `final` in my code, although the brief lists it next to the final methods. `FoodItem`, `ElectronicItem` and `SmartPhone` must override it and call `parent::getSummary()`, and a `final` method cannot be overridden.

---

## Question 3: Polymorphism

### Output

```
=== Checkout for GHS 200 ===
Amount: GHS 200.00 | Method: Mobile Money (MTN 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

=== Invalid mobile money numbers ===
Rejected '12345': Phone must be 10 digits starting with 0.
Rejected '1241234567': Phone must be 10 digits starting with 0.
Rejected '024123456a': Phone must be 10 digits starting with 0.
Rejected '02412345678': Phone must be 10 digits starting with 0.

=== Bonus: new payment type, checkout() unchanged ===
Amount: GHS 200.00 | Method: Gift Voucher | Fee: GHS 0.00 | Total: GHS 200.00
```

### Answer: how `checkout()` gives a different result for each object

`checkout()` is typed to accept a `PaymentMethod`, so it only knows that the object has `getName()` and `getFee()`. It calls those two methods and formats the result. It never asks what kind of object it received, and it has no `if`, `switch` or `instanceof`.

At runtime PHP runs the version of each method that belongs to the **actual object** passed in (dynamic dispatch). `MobileMoney::getFee()` returns 1%, `CardPayment::getFee()` returns 2.5%, `CashPayment::getFee()` returns 0 and `BankTransfer::getFee()` returns a flat 3.50. The code of `checkout()` never changes, but the output does, because each object supplies its own behaviour.

### Answer: adding a new payment type such as a gift voucher

I would **add** one new class, `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`.

I would **not change** `checkout()`, the `PaymentMethod` interface, or any of the four existing payment classes. The bonus section of `index.php` shows this with an anonymous class acting as a voucher. `checkout()` handled it with no edits.

---

## Question 4: Abstraction

### Output

```
=== CSV output ===
id,name,score
10000001,Ama Mensah,85
10000002,"Boateng, Kwame",72.5
10000003,Esi Owusu,91
10000004,Yaw Darko,64
4 records. Generated on 2026-12-28

Saved to: output/lab1-scores.csv

=== Markdown output ===
# Lab 1 Scores

| id | name | score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Boateng, Kwame | 72.5 |
| 10000003 | Esi Owusu | 91 |
| 10000004 | Yaw Darko | 64 |

*4 records. Generated on 2026-12-28*

Saved to: output/lab1-scores.md

=== Abstract class cannot be instantiated ===
Error: Cannot instantiate abstract class ReportExporter
```

The generated files are committed in `q4-abstraction/output/`: `lab1-scores.csv` and `lab1-scores.md`. The name `Boateng, Kwame` contains a comma, so the CSV exporter wraps it in quotes to keep it in one column.

### Answer: why `export()` is final while `formatHeader()` and `formatRow()` are abstract

`export()` defines the **fixed algorithm**: build the header from the keys of the first row, then one line per row, then the footer. It is `final` so no subclass can change or reorder these steps. That keeps every report consistent, so every exporter has a header, then rows, then a footer.

`formatHeader()` and `formatRow()` are the parts that **differ** between formats. CSV joins values with commas, and Markdown builds a table with `|` separators. The base class cannot know how to format them, so they are `abstract`, and every concrete subclass is forced to supply its own version. In short, `final` fixes what must stay the same, and `abstract` leaves open what must differ.

### Answer: roles of the interface, the abstract class and the trait

- **Interface (`Exportable`)**: a pure contract with no code. It says what any exporter must be able to do (`export()` and `getFileExtension()`). `saveReport()` depends only on this, so it works with any exporter, including ones that don't exist yet.
- **Abstract class (`ReportExporter`)**: a partly finished base class. It holds shared state (title and date) and the shared algorithm (`export()`), and leaves the variable steps abstract. It cannot be instantiated, and the `try/catch` in `index.php` proves it.
- **Trait (`Timestampable`)**: a reusable piece of code (`stamp()`) mixed into a class with `use`. It shares behaviour without inheritance, so any class, even an unrelated one, could use it.

---

## AI tool statement

I used an AI assistant (Claude,) during this assignment. I used it to help me debug compiler errors and Git problems. I created each file myself, compiled and ran every program, and made the corrections needed to get the outputs above. I have read through the code and understand how it works.