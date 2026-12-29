
# DCIT 201 – Assignment 2
## Object-Oriented Programming Principles in PHP

### Student Information
- **Full Name:** Agogah Sheba Sena
- **Student ID:** 22470878
- **Course:** DCIT 201 – Programming I
- **Academic Year:** 2026/2027

### GitHub Repository
https://github.com/shebasenaagohah-cpu/dcit201-assignment2-php-22470878

---

# Question 1: Encapsulation (Student Academic Record)

### How to Run
```bash
cd q1-encapsulation
php index.php
```

### Program Output
```text
bool(true)
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)
Courses: 3
Average: 73.83
DCIT 201: A
MATH 223: B
STAT 221: C
DCIT 203: N/A
Name cannot be empty.
Student ID must be exactly 8 digits.
Cannot access private property StudentRecord::$scores
Cannot modify readonly property StudentRecord::$studentId
```

### Explanation: Private and Readonly

The private access modifier restricts access to a property so that it can only be accessed within the class where it is declared.

The readonly modifier allows a property to be initialized once but prevents it from being changed afterwards.

The $studentId property is public and readonly because it needs to be accessible from outside the class but should not be changed after the student record is created.

The $scores property is private because scores should only be accessed and modified through the methods provided by the class.

---

# Question 2: Inheritance (Campus Shop Products)

### How to Run
```bash
cd q2-inheritance
php index.php
```

### Program Output
```text
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.00, expires 2026-12-01
Blender (EL-001) - GHS 350.00, warranty 12 months
Galaxy A15 (PH-001) - GHS 2,500.00, warranty 24 months, storage 128GB
bool(false)
bool(true)
Galaxy A15 (PH-001) - GHS 2,250.00, warranty 24 months, storage 128GB
bool(true)
ElectronicItem
```

### Explanation: Inheritance

SmartPhone can access $this->name because the property is declared as protected in the Product class. Protected properties can be accessed within the class and its child classes.

However, SmartPhone cannot directly access $this->sku because it is declared as private in the Product class. Private properties can only be accessed within the class where they are declared.

### Overriding getSku()

The getSku() method is declared as final in the Product class. A final method cannot be overridden by a child class. This protects the original implementation from being changed by subclasses.

The uploaded code does not include the actual override test, so add the error message from your own test here.

---

# Question 3: Polymorphism (Checkout Payment Methods)

### How to Run
```bash
cd q3-polymorphism
php index.php
```

### Program Output
```text
Amount: GHS 200.00 | Method: Mobile Money (MTN, 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Phone must be 10 digits starting with 0.
```

### Explanation: Polymorphism

Polymorphism allows different classes to implement the same interface while providing their own implementations of its methods.

The checkout() function accepts any object that implements the PaymentMethod interface. Each payment class provides its own implementation of getName() and getFee().

Although the checkout() function remains the same, it produces different results depending on the payment object passed to it.

### Adding a New Payment Type

To support a new payment type such as a gift voucher, I would create a new class that implements the PaymentMethod interface and define its own getName() and getFee() methods.

I would not need to change the existing checkout() function because it already accepts any class that implements the interface.

---

# Question 4: Abstraction (Report Exporters)

### How to Run
```bash
cd q4-abstraction
php index.php
```

### Program Output

CSV Output:

```text
Student ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Efua Owusu,64

Records: 3
Generated on 2026-12-29
```

Markdown Output:

```text
# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Efua Owusu | 64 |

Records: 3
Generated on 2026-12-29
```

Saved files:
- output/lab-scores.csv
- output/lab-scores.md

### Explanation: Final and Abstract Methods

The export() method is declared as final because the general export process should remain the same for all report exporters. It ensures that the header, rows and footer are generated in a consistent order.

The formatHeader() and formatRow() methods are abstract because different exporters need different ways of formatting their headers and rows.

### Interface, Abstract Class and Trait

**Interface (Exportable)**

The interface defines the methods that a class must implement. In this assignment, Exportable requires classes to provide export() and getFileExtension().

**Abstract Class (ReportExporter)**

The abstract class provides a common structure and shared functionality for its child classes. ReportExporter contains the general export process and requires child classes to implement specific formatting methods.

**Trait (Timestampable)**

A trait allows reusable methods to be shared across different classes without requiring inheritance. Timestampable provides the stamp() method for generating timestamps.

---

# AI Tool Usage

I wrote and implemented the PHP code for the assignment. I used ChatGPT to help organize and draft this README file. The PHP code and program logic were written by me.

---

# Conclusion

This assignment helped me understand and apply the four main principles of Object-Oriented Programming in PHP: Encapsulation, Inheritance, Polymorphism and Abstraction.

Through the four questions, I gained practical experience in creating classes, protecting data, reusing code, implementing interfaces and using abstract classes and traits.
