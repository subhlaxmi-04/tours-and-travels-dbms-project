# Tourism Management System
## Project Report

---

## CONTENTS

| Chapter | Title |
|---------|-------|
| Chapter 1 | Introduction |
| Chapter 2 | Literature Survey |
| Chapter 3 | System Requirements and Specification |
| Chapter 4 | Design |
| Chapter 5 | Implementation Code |
| Chapter 6 | Snapshots (UI Overview) |
| — | Conclusion |
| — | References |

---

# CHAPTER 1: INTRODUCTION

## 1.1 Introduction

The Tourism Management System (TMS) is a web-based application designed to simplify and digitize the process of exploring, booking, and managing travel destinations. It provides a user-friendly interface for tourists to browse destinations, make bookings, and submit feedback, while also offering an administrative panel for managing the system's data.

This project was developed as a mini-project during the 5th semester of engineering, using a combination of front-end and back-end technologies to deliver a fully functional tourism portal.

## 1.2 Overview (DBMS and Front End Used)

**Front End:**
- HTML5 — for structuring web pages
- CSS3 — for styling and responsive design
- JavaScript — for client-side interactivity (image sliders, form validation, dynamic admin panel)

**Back End:**
- PHP — server-side scripting for handling form submissions, authentication, and database operations

**DBMS:**
- MySQL (MariaDB 10.4.17) — relational database management system
- phpMyAdmin — used for database administration
- Database name: `travel`
- Host: `localhost` (default port: 3306 / project used: 3307)

## 1.3 Problem Statement

Traditional travel booking and information systems are often manual, time-consuming, and lack a centralized platform for tourists to explore destinations, get detailed information, and make bookings. There is also no easy way for administrators to manage customer data, travel agents, hotels, and places from a single interface.

This project addresses these issues by providing a centralized, web-based Tourism Management System that:
- Allows users to register, log in, and explore destinations
- Enables online tour booking
- Provides an admin panel for complete data management
- Collects user feedback for continuous improvement

## 1.4 Objectives

- Develop a secure user registration and login system
- Display tourist destinations with descriptions, images, and package prices
- Implement a tour booking module that stores customer booking details
- Build an admin panel to manage customers, travel agents, places, and hotels
- Provide a gallery section showcasing destination images
- Allow users to submit feedback
- Store all data persistently using a MySQL database

---

# CHAPTER 2: LITERATURE SURVEY

## 2.1 Literature Survey Review

Several existing tourism and travel management systems have been studied to understand the domain requirements and best practices:

**1. Online Travel Portals (e.g., MakeMyTrip, Yatra)**
These platforms offer destination browsing, booking, and user account management. They inspired the core features of this project — user authentication, destination listing, and booking forms.

**2. PHP & MySQL Web Applications**
Research into PHP-MySQL based web applications highlighted the importance of server-side form handling, session management, and parameterized queries for security. This project uses PHP's `mysqli` extension for database connectivity.

**3. Responsive Web Design**
Studies on responsive design using CSS3 confirmed the need for viewport meta tags and flexible layouts, which are implemented across all pages of this system.

**4. Admin Panel Design Patterns**
Literature on admin dashboards emphasized the need for role-based access control and CRUD (Create, Read, Update, Delete) operations — both of which are implemented in the admin module of this system.

**Key Observations from Survey:**
- User authentication must be secure and validated both client-side and server-side
- Database design should normalize data to avoid redundancy
- Admin interfaces should provide clear separation of data entities
- Tourist information pages benefit greatly from rich media (images, descriptions)

---

# CHAPTER 3: SYSTEM REQUIREMENTS AND SPECIFICATION

## 3.1 Software Requirements

| Component | Requirement |
|-----------|-------------|
| Operating System | Windows / Linux / macOS |
| Web Server | Apache (via XAMPP or WAMP) |
| Server-Side Language | PHP 8.0.1 or above |
| Database | MySQL / MariaDB 10.4.17 or above |
| Database Tool | phpMyAdmin 5.0.4 |
| Browser | Google Chrome / Mozilla Firefox / Microsoft Edge |
| Code Editor | VS Code / Sublime Text / Notepad++ |

## 3.2 Hardware Requirements

| Component | Minimum Requirement |
|-----------|---------------------|
| Processor | Intel Core i3 or equivalent |
| RAM | 4 GB |
| Storage | 500 MB free disk space |
| Display | 1024 x 768 resolution or higher |
| Network | Internet connection (for deployment) |

---

# CHAPTER 4: DESIGN

## 4.1 ER Diagram and Description

The system consists of the following entities and their relationships:

**Entities:**

- **Customer** — Stores registered user information
  - Attributes: `id` (PK), `fname`, `password`, `email`, `city`, `phone`

- **Booking** — Stores tour booking records
  - Attributes: `id` (PK), `ffirst`, `flast`, `femail`, `city`, `fphone`, `fdesti`

- **Feedback** — Stores user feedback
  - Attributes: `id` (PK), `name`, `email`, `feedbk`

- **Travel Agent** — Stores travel agent details
  - Attributes: `aid` (PK), `afname`, `aemail`, `aphone`, `acity`

- **Places** — Stores tourist place records
  - Attributes: `pid` (PK), `pname`, `pcity`

- **Hotels** — Stores hotel information
  - Attributes: `hid` (PK), `hname`, `hphone`, `hcity`

- **Information** — Stores detailed destination info with images and package price
  - Attributes: `pname` (PK), `pdescription`, `pi_main`, `pi1`, `pi2`, `pi3`, `package`

- **Login** — Logs all login activity
  - Attributes: `user`, `pass`, `date_time`

**Relationships:**
- A Customer can make multiple Bookings (One-to-Many)
- A Customer can submit multiple Feedbacks (One-to-Many)
- Admin manages Travel Agents, Places, Hotels, and Information

## 4.2 Seven Steps for ER to Schema Conversion

1. **Map Regular Entity Types** — Each entity (Customer, Booking, Feedback, etc.) is mapped to a separate table with its attributes as columns.

2. **Map Weak Entity Types** — No weak entities exist in this schema; all entities have their own primary keys.

3. **Map Binary 1:1 Relationship Types** — Not applicable in this schema.

4. **Map Binary 1:N Relationship Types** — Customer to Booking is 1:N; the foreign key concept is implied through `femail` in the Booking table matching customer email.

5. **Map Binary M:N Relationship Types** — Not directly present; the Information table acts as a bridge between Places and their detailed data.

6. **Map Multivalued Attributes** — The `Information` table stores multiple image paths (`pi_main`, `pi1`, `pi2`, `pi3`) as separate columns to represent multiple images per destination.

7. **Map N-ary Relationship Types** — The Booking table captures the relationship between a customer, a destination, and contact details in a single record.

## 4.3 Schema Diagram

```
customer(id PK, fname UNIQUE, password, email, city, phone)
booking(id PK, ffirst, flast, femail, city, fphone, fdesti)
feedback(id PK, name, email, feedbk)
travel_agent(aid PK, afname, aemail, aphone, acity)
places(pid PK, pname, pcity)
hotels(hid PK, hname, hphone, hcity)
information(pname PK, pdescription, pi_main, pi1, pi2, pi3, package)
login(user, pass, date_time)
```

## 4.4 Database Description

The database is named `travel` and contains 8 tables:

| Table | Purpose | Key Fields |
|-------|---------|------------|
| `customer` | Registered user accounts | id, fname (unique), password, email |
| `booking` | Tour booking records | id, ffirst, flast, fdesti |
| `feedback` | User feedback submissions | id, name, email, feedbk |
| `travel_agent` | Travel agent directory | aid, afname, aemail, aphone |
| `places` | List of tourist places | pid, pname, pcity |
| `hotels` | Hotel listings | hid, hname, hphone, hcity |
| `information` | Destination details + images + package price | pname, pdescription, pi_main, package |
| `login` | Login activity log | user, pass, date_time |

Destinations covered in the `information` table include: Goa, Kerala, Mysore, Ladakh, Taj Mahal, India Gate, Hampi, Rajasthan, Manali, Srinagar, Amritsar, Jog Falls.

---

# CHAPTER 5: IMPLEMENTATION CODE

## Key Files and Their Roles

| File | Type | Description |
|------|------|-------------|
| `index.html` | HTML | Sign In page — entry point of the application |
| `signup.html` | HTML | Sign Up registration form |
| `mainPage.html` | HTML | Home page with image slider and popular destinations |
| `destination.html` | HTML | Lists all available tourist destinations |
| `gallery.html` | HTML | Photo gallery of destinations |
| `booking.html` | HTML | Tour booking form |
| `feedback.html` | HTML | User feedback form |
| `signin.php` | PHP | Handles login authentication, redirects to admin or main page |
| `signup.php` / `save.php` | PHP | Handles new user registration and saves to DB |
| `booking.php` | PHP | Processes booking form and inserts into `booking` table |
| `feedback.php` | PHP | Processes feedback and inserts into `feedback` table |
| `admin.php` | PHP | Admin dashboard — view/manage customers, agents, places, hotels |
| `admin_op.php` | PHP | Handles admin CRUD operations (insert/delete) |
| `info.php` / `infop.php` | PHP | Handles destination search and displays place information |
| `junk.php` | PHP | Shared DB connection file included by admin.php |
| `database/travel.sql` | SQL | Full database dump for setup |

## Sample Code Snippets

**Database Connection (signin.php):**
```php
$db = mysqli_connect('localhost', 'root', '', 'travel');
```

**Login Authentication Logic (signin.php):**
```php
if($username == 'admin' && $password == 'ad123'){
    header('location:admin.php');
} elseif($result2) {
    // validate customer credentials from DB
    if ($usern == $username && $passd == $password) {
        header("location:mainPage.html");
    }
}
```

**Booking Insert Query (booking.php):**
```php
$sql = "INSERT INTO `booking`(`id`,`ffirst`,`flast`,`femail`,`city`,`fphone`,`fdesti`)
        VALUES (0,'$firstname','$lastname','$email','$city','$phone','$destination')";
$result = mysqli_query($con, $sql);
```

**Admin — Fetch All Customers (admin.php):**
```php
$que = "SELECT * FROM `customer`";
$result = mysqli_query($db, $que);
while($rows = mysqli_fetch_assoc($result)) {
    echo $rows['id'];
    echo $rows['fname'];
    // ... display in table
}
```

**Password Validation (signup.php — HTML5 pattern):**
```html
<input type="password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
  title="Must contain at least one number, one uppercase, one lowercase, and 8 characters">
```

---

# CHAPTER 6: SNAPSHOTS (UI OVERVIEW)

## Page-by-Page UI Description

**1. Sign In Page (`index.html`)**
- Clean centered login box with username and password fields
- Links to Sign Up page for new users
- Styled with `css/signin.css`

**2. Sign Up Page (`signup.html` / `signup.php`)**
- Registration form with fields: Username, Password, Email, City, Phone
- Client-side validation using HTML5 patterns (email format, phone digits, password strength)
- Styled with `css/signup.css`

**3. Main / Home Page (`mainPage.html`)**
- Auto-playing image slideshow (front1.jpg, front2.jpg, front3.jpg) with prev/next controls
- Navigation bar: Home, Destination, Gallery, Feedback, Logout
- Search bar for destination lookup
- "Popular Destinations" section showing Taj Mahal, Ladakh, Kerala, Goa with Visit buttons
- Footer with social media links (Facebook, Instagram, Twitter)

**4. Destination Page (`destination.html`)**
- Lists all 12+ tourist destinations with images
- Each destination links to a detailed info page
- Styled with `css/destination.css`

**5. Gallery Page (`gallery.html`)**
- Photo grid showcasing images from: Goa, Kerala, Ladakh, Manali, Rajasthan, Taj Mahal
- Styled with `css/gallery.css`

**6. Booking Page (`booking.html`)**
- Form fields: First Name, Last Name, Email, City, Phone, Destination
- Submits to `booking.php` which stores data in the `booking` table

**7. Feedback Page (`feedback.html`)**
- Simple form: Name, Email, Feedback message
- Submits to `feedback.php`

**8. Admin Panel (`admin.php`)**
- Sidebar menu: Customers, Travel Agents, Places, Hotels, Add Place Information
- Each section supports View, Insert, and Delete operations
- Dynamic show/hide using JavaScript — no page reload needed
- Displays data in formatted HTML tables fetched from MySQL

---

# CONCLUSION

The Tourism Management System successfully demonstrates a complete web-based application built using HTML, CSS, JavaScript, PHP, and MySQL. The system covers all core functionalities — user registration and authentication, destination browsing, tour booking, feedback collection, and a full-featured admin panel for data management.

The project provides a solid foundation for a real-world tourism portal and can be extended with features such as payment gateway integration, session-based authentication, email notifications, and mobile responsiveness improvements.

---

# REFERENCES

1. PHP Official Documentation — https://www.php.net/docs.php
2. MySQL Reference Manual — https://dev.mysql.com/doc/
3. W3Schools HTML/CSS/JavaScript Reference — https://www.w3schools.com
4. phpMyAdmin Documentation — https://www.phpmyadmin.net/docs/
5. MDN Web Docs — https://developer.mozilla.org
6. XAMPP Documentation — https://www.apachefriends.org
7. Lutyens, E. (1931). *New Delhi Architecture and Planning* — referenced for India Gate historical content
8. Karnataka Tourism Board — destination descriptions for Hampi, Jog Falls, Mysore
