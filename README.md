DCIT 201 - Programming I: Assignment 2

Name: Clement Boateng
Student ID: 22459812
Repository (planned): https://github.com/MrBoat-2580/dcit201-assignment2-php-22459812

Running the programs

Open a terminal in each question's folder and run php index.php.
PHP 8.1 or newer is needed for readonly properties and backed enums.

Question 1: Encapsulation - Student Academic Record
Folder: q1-encapsulation
Run: php index.php

Program output

To be filled with the output from my own test program.

Written answer (draft to review)

Private means that a property can only be accessed directly inside its declaring class. Readonly means a property can be initialized but cannot be reassigned afterward. The student ID is public so it can be read directly, and readonly so it cannot be changed. Scores are private so they can only be added through addScore(), which checks the course code, score range and duplicates.

Question 2: Inheritance - Campus Shop Products
Folder: q2-inheritance
Run: php index.php

Program output

To be filled with the output from my own test program.

Written answer (draft to review)

SmartPhone inherits the protected name property through ElectronicItem and Product. The private sku property belongs to Product and cannot be accessed directly by its subclasses. The public final getSku() method lets subclasses read it. A final method cannot be overridden. Record the exact error from the temporary FoodItem override experiment here, then remove that invalid method.

Question 3: Polymorphism - Checkout Payment Methods
Folder: q3-polymorphism
Run: php index.php

Program output

To be filled with the output from my own test program.

Written answer (draft to review)

checkout() accepts any object that implements PaymentMethod. Each object supplies its own getName() and getFee() method, so the same function produces a different result depending on the object passed. A gift voucher payment would need a new class that implements PaymentMethod and defines its name and fee. checkout() would not need to change.

Question 4: Abstraction - Report Exporters
Folder: q4-abstraction
Run: php index.php

Program output

To be filled with the output from my own test program.

Written answer (draft to review)

export() is final so all exporters follow the same order: header, rows and footer. formatHeader() and formatRow() are abstract because CSV and Markdown format the data differently. Exportable is the interface that specifies the required public methods. ReportExporter is the abstract class that provides the shared export process and footer. Timestampable is a trait that provides a reusable timestamp method.

AI-use disclosure

ChatGPT helped draft the class implementations, explain the requirements, prepare this README draft and run separate verification checks. I need to write my own test programs, review and understand the source, and replace the output placeholders with my actual results before submission.
