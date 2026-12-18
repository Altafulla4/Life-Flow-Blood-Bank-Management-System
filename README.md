# 🩸 LifeFlow – Blood Bank & Donation Management System

### ❤️ Donate Blood, Save Lives!

LifeFlow is a web-based **Blood Bank and Donation Management System** developed to simplify blood donation management and help connect blood donors with people in need of blood.

The application provides a platform where users can register, become blood donors, search for available blood groups, and submit blood requirements. It aims to make blood donation management more accessible and organized through a simple and user-friendly interface.

---

## 🌟 Features

- 👤 **User Registration:** Allows users to create an account.
- 🔐 **User Login:** Provides a login interface for registered users.
- 🩸 **Become a Donor:** Enables individuals to register as blood donors by providing personal details and blood group information.
- 🏥 **Need Blood:** Provides an interface for users who require blood.
- 🔍 **Blood Group Search:** Search for blood groups to identify matching donor records.
- 📝 **Donor Information Management:** Collects and stores donor details such as name, contact number, age, gender, address, and blood group.
- 📞 **Contact Us:** Provides a contact page for communication.
- ℹ️ **About Us:** Introduces the platform and its purpose.
- ❤️ **Blood Donation Awareness:** Provides information about the importance of blood donation.

---

## 🛠️ Technology Stack

| Technology | Purpose |
|---|---|
| 🌐 HTML5 | Web Page Structure |
| 🎨 CSS3 | Styling and Responsive Design |
| ⚡ JavaScript | Client-Side Functionality |
| 🐘 PHP | Server-Side Development |
| 🐬 MySQL | Database Management |
| 🅱️ Bootstrap 4 | UI Components and Layout |
| 🔗 jQuery | JavaScript Library |
| 🌐 Git & GitHub | Version Control |

---

## 🏗️ Project Structure

```text
Life-Flow-Blood-Bank-Management-System/
│
├── 📂 image/
├── 📂 sql/
│
├── 📄 about_us.html
├── 📄 blood.css
├── 📄 conn.php
├── 📄 contact.php
├── 📄 contact_us.html
├── 📄 donate_blood.php
├── 📄 home.php
├── 📄 img1.jpg
├── 📄 login.html
├── 📄 login.php
├── 📄 need_blood.php
├── 📄 register.php
├── 📄 savedata.php
├── 📄 script.js
├── 📄 search_blood_group.php
├── 📄 style.css
└── 📄 why_donate_blood.html
```

---

## ⚙️ Getting Started

Follow these steps to run the project on your local machine.

### 📌 Prerequisites

Make sure you have installed:

- 🐘 PHP
- 🐬 MySQL Server
- 🌐 Apache Web Server
- 💻 XAMPP (recommended)
- 📝 Visual Studio Code or any code editor
- 🌍 Web Browser

### 📥 1. Clone the Repository

```bash
git clone https://github.com/Altafulla4/Life-Flow-Blood-Bank-Management-System.git
```

### 📂 2. Move the Project to XAMPP

Copy the downloaded project folder into:

```text
C:\xampp\htdocs\
```

### 🗄️ 3. Configure the Database

1. Start Apache and MySQL from XAMPP Control Panel.
2. Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

3. Create a database named:

```sql
CREATE DATABASE blood_donation;
```

4. Open the `sql` folder in the project.
5. Import the provided SQL database file into the `blood_donation` database.

### 🔌 4. Configure Database Connection

Check `conn.php` and configure the MySQL connection details according to your local environment.

Example:

```php
<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "blood_donation"
);

if (!$conn) {
    die("Database connection failed");
}

?>
```

Use appropriate database credentials for your environment.

### ▶️ 5. Run the Application

Open your browser and navigate to:

```text
http://localhost/Life-Flow-Blood-Bank-Management-System/
```

🎉 The LifeFlow Blood Bank Management System is now ready to run locally.

---

## 🔄 Application Workflow

1. 👤 Users register and log in to the application.
2. 🩸 Individuals interested in donating blood submit their donor information.
3. 📝 Donor information is stored in the MySQL database.
4. 🏥 Users who need blood can access the blood requirement section.
5. 🔍 Blood group search helps identify matching donor records.
6. ❤️ The platform helps organize blood donation-related information.

---

## 📸 Application Modules

The application includes the following major sections:

| Module | Description |
|---|---|
| 🏠 Home | Main landing page |
| 👤 Registration | New user registration |
| 🔐 Login | Existing user login |
| 🩸 Donate Blood | Donor registration form |
| 🏥 Need Blood | Blood requirement section |
| 🔍 Search Blood Group | Blood group search functionality |
| ℹ️ About Us | Information about LifeFlow |
| 📞 Contact Us | Contact information |

---

## 🔮 Future Enhancements

The project can be further improved with the following features:

- 📍 Location-based donor search.
- 📧 Email notifications for blood requests.
- 📱 Mobile-friendly responsive interface.
- 🏥 Hospital and blood bank management.
- 📊 Admin dashboard for donor and request management.
- 🔔 Real-time notifications for urgent blood requirements.
- 🔐 Improved authentication and authorization.
- 📜 Blood donation and request history.

---

## 🎯 Learning Outcomes

Through this project, I gained practical experience in:

- 🌐 Developing dynamic web applications using HTML, CSS, and JavaScript.
- 🐘 Implementing server-side functionality using PHP.
- 🐬 Designing and integrating MySQL databases.
- 🔗 Connecting PHP applications with MySQL.
- 📝 Handling user registration and form submissions.
- 🔍 Implementing database-driven search functionality.
- 🎨 Creating user interfaces using Bootstrap.
- 🌐 Managing source code using Git and GitHub.

---

## 👨‍💻 Author

### Altaf Hurkadli

💼 Aspiring Software Engineer

- 🐙 GitHub: [@Altafulla4](https://github.com/Altafulla4)
- 📌 Project Repository: [LifeFlow – Blood Bank Management System](https://github.com/Altafulla4/Life-Flow-Blood-Bank-Management-System)

---

## ❤️ Acknowledgement

This project was developed with the aim of promoting blood donation awareness and demonstrating how web technologies can help organize blood donation-related information.

### ⭐ If you find this project useful, don't forget to star the repository!

**🩸 Every Drop Counts. Every Donor Matters. Save Lives with LifeFlow! ❤️**
