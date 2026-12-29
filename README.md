# DCIT 201 Assignment 2 – PHP

**Name:** Bernice Ganyo  
**Student ID:** 22444849  
**Course:** DCIT 201 – Programming I  
**Assignment:** Object-Oriented Programming Principles in PHP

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

PHP must be installed on your computer.

Open Command Prompt in the repository folder and run:

**Question 1**
```bash
cd q1-encapsulation
php index.php
```

**Question 2**
```bash
cd ../q2-inheritance
php index.php
```

**Question 3**
```bash
cd ../q3-polymorphism
php index.php
```

**Question 4**
```bash
cd ../q4-abstraction
php index.php
```

## Question 1: Encapsulation

The StudentRecord class uses private properties to protect student scores and information. It includes validation when adding scores, calculating averages, and determining grades.

The private scores property cannot be accessed directly from outside the class. The student ID is readonly and cannot be changed after creation.

## Question 2: Inheritance

The Product class is the parent class. FoodItem and ElectronicItem inherit from Product. SmartPhone inherits from ElectronicItem.

The subclasses extend the parent's functionality by adding expiry dates, warranty periods, and storage capacity.

The getSku() and getPrice() methods are final. The getSummary() method is not final because the subclasses need to override it to display their additional information.

## Question 3: Polymorphism

The PaymentMethod interface defines common methods for different payment types.

MobileMoney, CardPayment, CashPayment, and BankTransfer implement the interface. Each payment type calculates its fee differently.

Polymorphism allows the checkout function to process different payment methods using the same interface.

## Question 4: Abstraction

The Exportable interface defines the methods required for exporting reports.

The Timestampable trait provides date information. ReportExporter is an abstract class containing shared functionality, while CsvExporter and MarkdownExporter provide different report formats.

The saveReport function saves generated reports into files.

## Test Results and Output Copies

All four questions were tested using their respective index.php programs.

The output.txt files contain copies of the program outputs. Question 4 also includes the generated CSV and Markdown reports.

## AI Usage Declaration

AI tools were used to assist with understanding the assignment requirements, writing and debugging code, and preparing documentation. The programs were run and tested.

## GitHub Repository

**Repository link:**  
https://github.com/Bernice382/dcit201-assignment2-php-22444849

**Student:** Bernice Ganyo  
**Student ID:** 22444849
