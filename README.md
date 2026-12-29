# DCIT 201 Assignment 2 – PHP

**Name:** Bernice Ganyo  
**Student ID:** 22444849  
**Course:** DCIT 201 – Programming I  
**Academic Year:** First Semester, 2026/2027  
**Assignment:** Object-Oriented Programming Principles in PHP

## GitHub Repository

**Repository link:**  
https://github.com/Bernice382/dcit201-assignment2-php-22444849

## Repository Structure

```text
dcit201-assignment2-php-22444849/
│
├── q1-encapsulation/
│   ├── StudentRecord.php
│   ├── index.php
│   └── output.txt
│
├── q2-inheritance/
│   ├── Product.php
│   ├── FoodItem.php
│   ├── ElectronicItem.php
│   ├── SmartPhone.php
│   ├── index.php
│   └── output.txt
│
├── q3-polymorphism/
│   ├── Network.php
│   ├── PaymentMethod.php
│   ├── MobileMoney.php
│   ├── CardPayment.php
│   ├── CashPayment.php
│   ├── BankTransfer.php
│   ├── Checkout.php
│   ├── index.php
│   └── output.txt
│
├── q4-abstraction/
│   ├── Exportable.php
│   ├── Timestampable.php
│   ├── ReportExporter.php
│   ├── CsvExporter.php
│   ├── MarkdownExporter.php
│   ├── SaveReport.php
│   ├── index.php
│   ├── output.txt
│   └── output/
│       ├── student-report.csv
│       └── student-report.md
│
└── README.md
```

## How to Run the Programs

PHP must be installed on the computer.

Open Command Prompt in the main repository folder.

### Question 1: Encapsulation

```bash
cd q1-encapsulation
php index.php
cd ..
```

### Question 2: Inheritance

```bash
cd q2-inheritance
php index.php
cd ..
```

### Question 3: Polymorphism

```bash
cd q3-polymorphism
php index.php
cd ..
```

### Question 4: Abstraction

```bash
cd q4-abstraction
php index.php
cd ..
```

## Question 1: Encapsulation – Student Academic Record

The StudentRecord class stores student information and course scores.

The student ID is declared as public readonly because it should be accessible but must not be changed after the object is created.

The scores property is private because it contains information that should be protected from direct access outside the class.

Private properties can only be accessed within the class. Readonly properties can be initialized once and cannot be reassigned afterwards.

The setName() method trims the student's name and rejects an empty name. The addScore() method validates course codes and scores and prevents duplicate courses.

The class also contains methods for retrieving scores, counting courses, calculating the average and determining grades.

### Question 1 Output

```text
STUDENT ACADEMIC RECORD
=======================
Student ID: 22444849
Student Name: Bernice Ganyo

ADDING SCORES
bool(true)
bool(true)
bool(true)

INVALID TESTS
Score above 100: bool(false)
Duplicate course: bool(false)
Bad course code: bool(false)

RESULTS
Course Count: 3
Average: 76

GRADES
DCIT 201: A
DCIT 202: B+
DCIT 203: C+
DCIT 204: N/A

EMPTY NAME TEST
Rejected: Name cannot be empty.

PRIVATE SCORES TEST
Rejected: Scores cannot be accessed from outside.

READONLY STUDENT ID TEST
Rejected: Student ID cannot be changed.
```

## Question 2: Inheritance – Campus Shop Products

The Product class is the parent class. It contains the common properties name, price and SKU.

FoodItem and ElectronicItem inherit from Product. SmartPhone inherits from ElectronicItem.

The name property is protected, so SmartPhone can access it through inheritance. The SKU property is private, so it can only be accessed directly inside Product. A subclass can retrieve it using the public getSku() method.

The getSku() and getPrice() methods are final, meaning subclasses cannot override them.

### Final Method Test

Attempting to override getSku() in FoodItem produces an error similar to:

```text
Fatal error: Cannot override final method Product::getSku()
```

This happens because a final method cannot be overridden by a child class.

**Note about the assignment:** The Product requirement also describes getSummary() as final, while the FoodItem, ElectronicItem and SmartPhone requirements require their own getSummary() implementations. These requirements conflict because PHP does not allow a final method to be overridden. In this solution, getSummary() is non-final so that the subclasses can extend the summary as required.

The applyDiscount() method is inherited from Product and is used to reduce the smartphone's price.

### Question 2 Output

```text
CAMPUS SHOP PRODUCTS
====================

FOOD ITEMS
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-10-15
Milk Powder (FD-002) - GHS 85.00 | Expiry Date: 2027-12-31
Rice expired: true
Milk expired: false

ELECTRONIC ITEM
Laptop (EL-001) - GHS 4,500.00 | Warranty: 24 months

SMARTPHONE
Samsung Galaxy (SP-001) - GHS 3,500.00 | Warranty: 12 months | Storage: 256GB

AFTER DISCOUNT
Samsung Galaxy (SP-001) - GHS 3,150.00 | Warranty: 12 months | Storage: 256GB

INHERITANCE TESTS
SmartPhone is a Product: true
Parent class of SmartPhone: ElectronicItem
Parent class of ElectronicItem: Product
```

## Question 3: Polymorphism – Checkout Payment Methods

The PaymentMethod interface defines two methods: getName() and getFee().

MobileMoney, CardPayment, CashPayment and BankTransfer implement this interface.

The checkout() function accepts any object that implements PaymentMethod. It does not need to check the specific class because each payment object provides its own name and fee.

This is an example of polymorphism because the same function produces different results depending on the payment object passed to it.

To add a new payment type such as GiftVoucher, I would create a GiftVoucher class that implements PaymentMethod and defines its own getName() and getFee() methods.

The existing checkout() function would not need to change because it already accepts any PaymentMethod object.

### Question 3 Output

```text
PAYMENT CHECKOUT SYSTEM
=======================

Payment Method: MTN Mobile Money (0241234567)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00

Payment Method: Card ending in 3456
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00

Payment Method: Cash
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00

Payment Method: Bank Transfer (GCB Bank)
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50

TOTAL FEES
==========
GHS 10.50

INVALID MOBILE MONEY TEST
=========================
Rejected: Phone number must be 10 digits and start with 0.
```

## Question 4: Abstraction – Report Exporters

The Exportable interface defines the methods that an export class must implement.

The Timestampable trait provides the stamp() method, which adds the generated date to a report.

The abstract ReportExporter class contains shared functionality for generating reports. It also declares formatHeader() and formatRow() as abstract methods so that child classes must provide their own formatting.

The export() method is final because the overall export process should remain the same for all exporters. The formatting methods are abstract because CSV and Markdown require different formatting.

The CsvExporter class generates CSV reports, while MarkdownExporter generates Markdown tables.

The saveReport() function creates an output folder if it does not exist, saves the report and returns the file path.

### Differences Between the Interface, Abstract Class and Trait

- **Interface:** Defines the methods that a class must implement.
- **Abstract class:** Provides shared properties and methods while requiring child classes to implement specified abstract methods.
- **Trait:** Allows reusable methods to be shared between classes without requiring inheritance.

### Question 4 Output

```text
REPORT EXPORT SYSTEM
====================

CSV REPORT
==========
Student ID,Name,Course,Score
"22444849","Bernice Ganyo","DCIT 201","85"
"22444850","Ama Mensah","DCIT 202","78"
"22444851","John Mensah","DCIT 203","65"

Total Records: 3
Generated on 2026-12-28

MARKDOWN REPORT
===============
# Student Academic Report

| Student ID | Name | Course | Score |
| --- | --- | --- | --- |
| 22444849 | Bernice Ganyo | DCIT 201 | 85 |
| 22444850 | Ama Mensah | DCIT 202 | 78 |
| 22444851 | John Mensah | DCIT 203 | 65 |

Total Records: 3
Generated on 2026-12-28

SAVING REPORTS
==============
CSV saved to: q4-abstraction/output/student-report.csv
Markdown saved to: q4-abstraction/output/student-report.md

ABSTRACT CLASS TEST
===================
Rejected: Cannot create an object from an abstract class.
```

## AI Usage Declaration

AI assistance was used to explain object-oriented programming concepts, clarify assignment requirements, help me understand programming errors, and assist with debugging and documentation. I reviewed and tested the programs to understand how they work.

## Conclusion

The assignment demonstrates the four object-oriented programming principles in PHP: encapsulation, inheritance, polymorphism and abstraction.

**Student Name:** Bernice Ganyo  
**Student ID:** 22444849
