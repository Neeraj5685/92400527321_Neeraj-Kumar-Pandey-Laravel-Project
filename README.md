# Bus Pass Management System &mdash; Marwadi University

A complete, full-stack web application built for the academic subject **Web Development Using Laravel**. The system provides a digital platform for students and faculty members to apply for bus passes, track verification statuses, access verifiable digital QR passes, and request renewals. Administrators manage bus routes from Marwadi University, verify uploaded identity proofs and institutional ID cards, configure fares, and issue approved passes.

---

## 1. Project Overview & Architecture

- **Backend:** PHP 8.2 with Laravel MVC Architecture
- **Database:** MySQL / MariaDB (Port 3307 via Eloquent ORM)
- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5, Bootstrap Icons, Laravel Blade
- **Currency:** Indian Rupee (**₹**) throughout the application (`₹10`, `₹300`, `₹720`, `₹810`, `₹900`, `₹2,400`)
- **Origin Campus:** All routes strictly originate from **Marwadi University**
- **Authentication & Security:** Laravel Session Authentication, Bcrypt hashing, CSRF protection, Eloquent Policies, Server-side price validation
- **File Storage:** Private disk storage for identity documents (`storage/app/documents`) & Public disk storage for photographs (`storage/app/public/photos`)
- **QR Code Verification:** Dynamic SVG QR generation (`simplesoftwareio/simple-qrcode`) with real-time status verification

---

## 2. Key Business Rules & Formulas

### A. Route Management Rules
- **Route 1 (Fixed):** Origin is permanently locked to **Marwadi University** (Destination: Ratanpar, Fare: ₹10/day). Route 1 cannot be deleted or have its origin modified.
- **Route 2 & Additional Routes:** Admin can manage destination points (e.g. Madhapar, Bedi, Rajkot Central, Gondal Chowkdi), set daily route fares, and activate/deactivate routes. Every route must originate from Marwadi University.

### B. Automatic Pass Price & Discount Calculation Formula
The admin sets the fare for one day for each route. When an applicant selects the route, user category (Student vs Faculty), and duration:

$$\text{Base Price} = \text{One-Day Route Fare} \times \text{Number of Days}$$
$$\text{Discount Amount} = \frac{\text{Base Price} \times \text{Discount Percentage}}{100}$$
$$\text{Final Payable Amount} = \text{Base Price} - \text{Discount Amount}$$

#### Discount Matrix:
| Category | Pass Duration | Discount % | Example (Fare ₹10/day) |
|---|---|---|---|
| **Student** | 30 Days (1 Month) | **0%** | ₹10 × 30 = ₹300, Discount: ₹0 $\rightarrow$ **Final: ₹300** |
| **Faculty** | 30 Days (1 Month) | **0%** | ₹10 × 30 = ₹300, Discount: ₹0 $\rightarrow$ **Final: ₹300** |
| **Student** | 90 Days (Semester) | **20%** | ₹10 × 90 = ₹900, Discount: ₹180 $\rightarrow$ **Final: ₹720** |
| **Faculty** | 90 Days (Semester) | **10%** | ₹10 × 90 = ₹900, Discount: ₹90 $\rightarrow$ **Final: ₹810** |

> **Security Note:** Price calculations are displayed dynamically in JavaScript on the client side, but are **strictly recalculated and verified on the Laravel server** using database route fares and the authenticated user's role to prevent price or category tampering.

### C. Document Verification & Approval Workflow
1. Applicants upload:
   - Profile photograph (passport size)
   - Government identity proof (Aadhaar / Voter ID / Passport)
   - Institutional credential:
     - **Students:** College student ID card or enrollment proof
     - **Faculty:** Faculty / Employee ID card
2. Applications enter **Pending Verification** state.
3. In the Admin Panel, administrators view applicant details, route, duration, base price, discount %, and final payable amount.
4. Admins can securely view or download uploaded identity documents.
5. Admins can **Approve** (generating an active digital bus pass with unique number and QR token) or **Reject** with an optional rejection reason.

---

## 3. Demo Accounts (Local Development)

| Role | Category | Name | Email | Password |
|---|---|---|---|---|
| **Administrator** | Faculty/Admin | System Administrator | `admin@buspass.test` | `password123` |
| **Applicant** | **Student** (Active Pass) | Rahul Sharma | `student@buspass.test` | `password123` |
| **Applicant** | **Faculty** (Active Pass) | Prof. Priya Patel | `faculty@buspass.test` | `password123` |
| **Applicant** | **Student** (Pending) | Amit Verma | `amit.verma@buspass.test` | `password123` |
| **Applicant** | **Faculty** (Pending) | Dr. Vikram Singh | `vikram.singh@buspass.test` | `password123` |
| **Applicant** | **Student** (Expired) | Anjali Mehta | `anjali.mehta@buspass.test` | `password123` |
| **Applicant** | **Student** (Rejected) | Pooja Nair | `pooja.nair@buspass.test` | `password123` |

---

## 4. Local Setup & Running Instructions

### Location of Existing Project:
`C:\Users\Niraj Pandey\.gemini\antigravity\scratch\bus-pass-system`

### Step 1: Start MariaDB (Port 3307)
```powershell
& "C:\xampp\mysql\bin\mysqld.exe" --defaults-file="C:\xampp\mysql\bin\my.ini" --standalone
```

### Step 2: Run Migrations & Seed Database
```powershell
& "C:\xampp\php\php.exe" artisan migrate
& "C:\xampp\php\php.exe" artisan db:seed
```

### Step 3: Run the Development Server
```powershell
& "C:\xampp\php\php.exe" artisan serve --host=127.0.0.1 --port=8000
```
Open **[http://127.0.0.1:8000](http://127.0.0.1:8000)** in your web browser.

---

## 5. Automated Feature Test Verification

Run all test assertions via PHPUnit/Artisan:
```powershell
& "C:\xampp\php\php.exe" artisan test
```

### Test Results:
```
PASS  Tests\Unit\ExampleTest
✓ that true is true

PASS  Tests\Feature\BusPassSystemTest
✓ public pages load with rupee symbol and marwadi routes
✓ applicant can register as student or faculty
✓ pricing calculation example 1 student 30 days
✓ pricing calculation example 2 student 90 days
✓ pricing calculation example 3 faculty 90 days
✓ pricing calculation example 4 faculty 30 days
✓ server recalculates price from database fare and ignores tampering
✓ route 1 is fixed and cannot be deleted
✓ admin can add new route originating from marwadi university
✓ admin can view and download documents securely
✓ admin approval generates active bus pass
✓ admin rejection with optional reason
✓ pass verification page displays pass details

PASS  Tests\Feature\ExampleTest
✓ the application returns a successful response

Tests:  15 passed (74 assertions)
Duration: 2.00s
```
