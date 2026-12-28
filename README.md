# DCIT 201 Assignment 2 — OOP in PHP

- **Name:** Jefferson Hammond
- **Student ID:** 22446801
- **Repository:** https://github.com/anifajagielka-dot/dcit201-assignment2-php-22446801

## How to Run Each Question

Run from the repository root in PowerShell:

```powershell
php q1-encapsulation\index.php
php q2-inheritance\index.php
php q3-polymorphism\index.php
php q4-abstraction\index.php
```
---


## Program Outputs


### Q1 Output

Adding valid scores:
bool(true)
bool(true)
bool(true)

Rejecting invalid scores:
Above 100: Rejected
Duplicate course: Rejected
Bad course code: Rejected

Course Count: 3
Average Score: 73.83
DCIT 201 Grade: A
MATH 223 Grade: B
PHYS 241 Grade: C
UNKN 999 Grade: N/A

Testing restrictions with try/catch:
Invalid student ID rejected: Student ID must be exactly 8 digits.
Empty name rejected: Name cannot be empty.
Cannot access $scores: Cannot access private property StudentRecord::$scores
Cannot modify $studentId: Cannot modify readonly property StudentRecord::$studentId


### Q2 Output
Whole Milk 1L (FD-001) - GHS 25.00 | Expires: 2026-12-01
Expired on 2026-12-27? Yes

Jasmine Rice 5kg (FD-002) - GHS 120.00 | Expires: 2027-06-30
Expired on 2026-12-27? No

Binatone Blender (EL-010) - GHS 350.00 | Warranty: 12 months
Samsung Galaxy A55 (SP-101) - GHS 4500.00 | Warranty: 24 months | Storage: 256GB

Applying 10% discount to phone...
Samsung Galaxy A55 (SP-101) - GHS 4050.00 | Warranty: 24 months | Storage: 256GB

Is SmartPhone an instance of Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product


### Q3 Output
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card (**** 9012) | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

Invalid MobileMoney rejected: Phone number must be 10 digits starting with 0.


### Q4 Output
=== Export (.csv) ===
course,score,grade
"DCIT 201","85.5","A"
"MATH 223","72","B+"
"PHYS 241","64","C"
Total records: 3 | Generated on 2026-12-27

=== Export (.md) ===
# Academic Transcript

| course | score | grade |
| --- | --- | --- |
| DCIT 201 | 85.5 | A |
| MATH 223 | 72 | B+ |
| PHYS 241 | 64 | C |

Total records: 3 | Generated on 2026-12-27

=== Empty Export (.csv) ===
Total records: 0 | Generated on 2026-12-27


## AI Usage Statement

I used **Gemini** during this assignment to help explain object-oriented programming concepts in PHP (encapsulation, inheritance, polymorphism, and abstraction), guide me through downloading and setting up PHP and GitHub on Windows, and help troubleshoot error messages. I reviewed, ran, and tested every file myself to ensure I understand how the code works.

- [x] Repository verified public
- [x] Outputs and README answers included
- [x] ZIP checked before Sakai upload


