# DCIT 201 Assignment 2 - PHP
## Student Information
- Name: Nathan Nyaaba Anyewine
- Student ID: 22456343
- Repository: https://github.com/Nate-Jockey/dcit201-assignment2-php-22456343.git
# How to run each question
## Question 1
- Open the project folder in Visual Studio Code.
- Open the terminal.
- Navigate to the Question 1 folder:
cd q1-encapsulation
- Start the PHP development server:
php -S localhost:8000
- Open a web browser and enter:
http://localhost:8000
## Question 2
- Open the project folder in Visual Studio Code.
- Open the terminal.
- Navigate to the Question 2 folder:
cd q2-inheritance
- Start the PHP development server:
php -S localhost:8001
- Open a web browser and enter:
http://localhost:8001
## Question 3
- Open the project folder in Visual Studio Code.
- Open the terminal.
- Navigate to the Question 3 folder:
cd q3-polymorphism
- Start the PHP development server:
php -S localhost:8003
- Open a web browser and enter:
http://localhost:8003
## Question 4
- Open the project folder in Visual Studio Code.
- Open the terminal.
- Navigate to the Question 4 folder:
cd q4-abstraction
- Start the PHP development server:
php -S localhost:8004
- Open a web browser and enter:
http://localhost:8004
# Output of each question
## Question 1
Student Academic Record  
Student ID: 22456343  
Student Name: Anthony Sean  

Adding Scores  
DCIT 201: bool(true)  
DCIT 202: bool(true)  
DCIT 203: bool(true)  

Score above 100: bool(false)  
Duplicate course: bool(false)  
Bad course code: bool(false)  
Academic Summary  
Number of courses: 3  
Average score: 76.33  
Course Grades  
DCIT 201 Grade: A  
DCIT 202 Grade: B+  
DCIT 203 Grade: C+  
DCIT 205 Grade: N/A  
Testing Encapsulation  
Empty name rejected: Name cannot be empty.  
Private scores protected: Cannot access private property StudentRecord::$scores  
Readonly student ID protected: Cannot modify readonly property StudentRecord::$studentId  
## Question 2
Campus Shop Products  
Food Items  
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expiry Date: 2026-01-15  
Milk Powder (FD-002) - GHS 85.00 - Expiry Date: 2027-12-31  
Expiry Checks  
Jasmine Rice expired: Yes  
Milk Powder expired: No  
Electronic Item  
HP Laptop (EL-001) - GHS 4500.00 - Warranty: 24 months  
Smartphone  
Samsung Galaxy S25 (SP-001) - GHS 6500.00 - Warranty: 12 months - Storage: 256GB  
After 10% Discount  
Samsung Galaxy S25 (SP-001) - GHS 5850.00 - Warranty: 12 months - Storage: 256GB  
Inheritance Tests  
Is Smartphone an ElectronicItem? bool(true)  
Is Smartphone a Product? bool(true)  
Direct parent class: ElectronicItem  
Grandparent class: Product  
## Question 3
Checkout Payment Methods  
MTN Mobile Money (0241234567)  
Payment Method: MTN Mobile Money (0241234567)  
Amount: GHS 200.00  
Fee: GHS 2.00  
Total: GHS 202.00  
Card Payment (**** 3456)  
Payment Method: Card Payment (**** 3456)  
Amount: GHS 200.00  
Fee: GHS 5.00  
Total: GHS 205.00  
Cash Payment  
Payment Method: Cash Payment  
Amount: GHS 200.00  
Fee: GHS 0.00  
Total: GHS 200.00  
Bank Transfer (GCB Bank)  
Payment Method: Bank Transfer (GCB Bank)  
Amount: GHS 200.00  
Fee: GHS 3.50  
Total: GHS 203.50  
Total of All Fees  
GHS 10.50  
Invalid Mobile Money Test  
Invalid phone number rejected: Phone number must contain 10 digits and start with 0  
## Question 4
CSV Export  
Student ID,Name,Score  
22456343,Anthony Sean,85  
22456344,John Mensah,76  
22456345,Mary Ann,92  
Total Records: 3  
Generated on 2026-12-29  
File Extension: .csv  
Markdown Export  
## DCIT 201 Lab Scores

| Student ID | Name | Score |  
| --- | --- | --- |  
| 22456343 | Anthony Sean | 85 |  
| 22456344 | John Mensah | 76 |  
| 22456345 | Mary Ann | 92 |  
Total Records: 3  
Generated on 2026-12-29
File Extension: .md
