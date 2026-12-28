DCIT 201 - Programming I: Assignment 2

Name: Clement Boateng
Student ID: 22459812
Repository: https://github.com/MrBoat-2580/dcit201-assignment2-php-22459812

Running the programs

Open a terminal in each question's folder and run php index.php.
PHP 8.1 or newer is needed for readonly properties and backed enums.

Question 1: Encapsulation - Student Academic Record
Folder: q1-encapsulation
Run: php index.php

Program output

1101234 rejected: Invalid student ID
1101234A rejected: Invalid student ID
Name: 'Ama Mensah'
Average with no scores: 0.0
Add DCIT 201: true
Add MATH 223: true
Add STAT 111: true
Score 101: false
Score -1: false
Duplicate course: false
Bad course code: false
DCIT 201 score: 85.5
Course count: 3
Average: 74.83
Grade DCIT 201: 'A'
Grade MATH 223: 'B+'
Grade STAT 111: 'C'
Grade UGRC 110: 'N/A'
Grade for 80: 'A'
Grade for 79.5: 'B+'
Grade for 45: 'E'
Grade for 44: 'F'
Grade for 0: 'F'
Grade for 100: 'A'
Empty name rejected: Name cannot be empty
Error: Cannot access private property StudentRecord::$scores
Error: Cannot modify readonly property StudentRecord::$studentId
ID is still: '11012345'

Written answer

Private means that a property can only be accessed directly inside its declaring class. Readonly means a property can be initialized but cannot be reassigned afterward. The student ID is public so it can be read directly, and readonly so it cannot be changed. Scores are private so they can only be added through addScore(), which checks the course code, score range and duplicates.

Question 2: Inheritance - Campus Shop Products
Folder: q2-inheritance
Run: php index.php

Program output

Jasmine Rice 5kg (FD-001) - GHS 120.00, Expiry: 2027-06-30
Fresh Milk (FD-002) - GHS 18.50, Expiry: 2026-11-30
Electric Kettle (EL-001) - GHS 150.00, Warranty: 12 months
Galaxy A15 (SP-001) - GHS 2000.00, Warranty: 12 months, Storage: 128 GB
Rice is not expired
Milk is expired
Galaxy A15 (SP-001) - GHS 1800.00, Warranty: 12 months, Storage: 128 GB
SmartPhone is a Product
ElectronicItem
Product

Written answer

SmartPhone inherits the protected name property through ElectronicItem and Product. The private sku property belongs to Product and cannot be accessed directly by its subclasses. The public final getSku() method lets subclasses read it. A final method cannot be overridden. In a separate experiment, attempting to override getSku() in FoodItem produced this error:

Fatal error: Cannot override final method Product::getSku() in Standard input code on line 5

The invalid method was not added to the submitted PHP class.

Question 3: Polymorphism - Checkout Payment Methods
Folder: q3-polymorphism
Run: php index.php

Program output

Amount: GHS 200.00, Method: MTN Mobile Money, Fee: GHS 2.00, Total: GHS 202.00
Amount: GHS 200.00, Method: Card ending 1234, Fee: GHS 5.00, Total: GHS 205.00
Amount: GHS 200.00, Method: Cash, Fee: GHS 0.00, Total: GHS 200.00
Amount: GHS 200.00, Method: Bank transfer (GCB Bank), Fee: GHS 3.50, Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Invalid mobile money number

Written answer

checkout() accepts any object that implements PaymentMethod. Each object supplies its own getName() and getFee() method, so the same function produces a different result depending on the object passed. A gift voucher payment would need a new class that implements PaymentMethod and defines its name and fee. checkout() would not need to change.

Question 4: Abstraction - Report Exporters
Folder: q4-abstraction
Run: php index.php

Program output
Name,ID,Score
Ama Mensah,11012345,18
Kofi Owusu,11023456,15
Efua Boateng,11034567,19
Records: 3
Generated on 2026-12-28

# Lab Scores

| Name | ID | Score |
| --- | --- | --- |
| Ama Mensah | 11012345 | 18 |
| Kofi Owusu | 11023456 | 15 |
| Efua Boateng | 11034567 | 19 |

Records: 3
Generated on 2026-12-28

output/scores.csv
output/scores.md
Error: Cannot instantiate abstract class ReportExporter

The two file paths are shortened here from the absolute paths printed on my computer.

Written answer

export() is final so all exporters follow the same order: header, rows and footer. formatHeader() and formatRow() are abstract because CSV and Markdown format the data differently. Exportable is the interface that specifies the required public methods. ReportExporter is the abstract class that provides the shared export process and footer. Timestampable is a trait that provides a reusable timestamp method.

AI-use disclosure

Chat GPT helped explain certain terms and also guided me in drafting this README file.
