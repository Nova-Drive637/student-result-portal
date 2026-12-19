# 🎓 Student Result Portal

A complete web-based **Student Result Management System** built with **PHP & MySQL**. It allows administrators to manage students, subjects, and marks, while students can view their results online using their credentials.

🌐 **Live Demo (Student Portal):** [http://karanresult.infinityfreeapp.com](http://karanresult.infinityfreeapp.com)  
🔐 **Admin Login:** [http://karanresult.infinityfreeapp.com/admin/login.php](http://karanresult.infinityfreeapp.com/admin/login.php)

---

## 🚀 Features
- **Admin Authentication:** Secure login/logout for administrators.
- **Student Management:** Add, update, view, and manage student records.
- **Subject Management:** Manage subjects and course structure.
- **Marks Management:** Enter and update marks per student and subject.
- **Result Generation:** Automatic calculation and display of student results.
- **Student Portal:** Students can view their results by logging in / entering details.
- **Responsive Clean UI:** Dedicated CSS styling for admin and student views.

---

## 🛠️ Tech Stack
| Layer | Technologies |
|---|---|
| **Backend** | PHP 8+ |
| **Database** | MySQL (`mysqli`) |
| **Frontend** | HTML5, CSS3 |
| **Environment** | XAMPP (Local) / InfinityFree (Live Hosting) |

---

## 📁 Project Structure
```text
student-result-portal/
├── admin/
│   ├── auth.php          # Admin authentication check
│   ├── dashboard.php     # Admin dashboard
│   ├── login.php         # Admin login page
│   ├── logout.php        # Logout script
│   ├── marks.php         # Manage marks
│   ├── students.php      # Manage students
│   ├── subjects.php      # Manage subjects
│   └── view_results.php  # View all results
├── assets/
│   └── css/
│       └── style.css     # Styling
├── config/
│   └── db.php            # Database connection
├── includes/
│   ├── header.php        # Common header
│   └── footer.php        # Common footer
├── database.sql          # Database schema & sample data
├── index.php             # Student portal entry page
└── result.php            # Student result display page