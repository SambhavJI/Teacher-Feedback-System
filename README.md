# 🎓 Teacher Feedback System (PHP + MySQL)

A simple and efficient **Teacher Feedback System** built using **PHP, MySQL, HTML, CSS, and JavaScript**.  
This project allows students to provide feedback about teachers, and the admin can manage teachers and view submitted feedback.

---

## 🚀 Features

### 🧑‍🏫 Student Side
- View list of teachers  
- Submit feedback with:
  - Rating (1–5 stars)
  - Comment  
- Responsive and clean UI

### 🔐 Admin Side
- Admin login system  
- Add new teachers (with photo upload)  
- View all feedback submitted by students  
- Manage teacher list  
- Organized dashboard

---

## 🛠️ Tech Stack

**Frontend:**  
- HTML5  
- CSS3  
- JavaScript  

**Backend:**  
- PHP  
- MySQL  
- XAMPP / InfinityFree (for hosting)

---

## 📂 Folder Structure
/teacher-feedback-system\
│\
├── admin/\
│ ├── index.php\
│ ├── add_teacher.php\
│ ├── view_feedback.php\
│ ├── logout.php\
│\
├── assets/\
│ ├── css/\
│ ├── js/\
│\
├── uploads/\
├── config/\
│ └── db.php\
│\
├── index.php\
└── submit_feedback.php

---

## 💾 Database Structure

**Tables Included:**

### `teachers`
| Column       | Type          |
|--------------|---------------|
| id           | INT (PK)      |
| name         | VARCHAR       |
| subject      | VARCHAR       |
| image        | VARCHAR       |

### `feedback`
| Column       | Type          |
|--------------|---------------|
| id           | INT (PK)      |
| teacher_id   | INT (FK)      |
| rating       | INT           |
| comment      | TEXT          |
| created_at   | TIMESTAMP     |

---

## ⚙️ How to Run Locally

1. Install **XAMPP** or enable PHP + MySQL
2. Clone the repository:
   ```bash
    git clone https://github.com/SambhavJI/teacher-feedback-system.git
   ```
3. Move the folder to:
  ```bash
   htdocs/
  ```
4. Import the SQL file into phpMyAdmin
5. Update config/db.php with your database credentials
6.Start Apache & MySQL, then open:
  ```bash
  http://localhost/teacher-feedback-system/
  ```

---

###📸 Screenshots\
**Home Page**
<img width="1919" height="1032" alt="image" src="https://github.com/user-attachments/assets/73b6cafd-c125-4fa8-9c66-45eab28260ee" />
**Review Page**
<img width="1919" height="1029" alt="image" src="https://github.com/user-attachments/assets/81207cc3-252f-489b-bd59-1ef2680b0dee" />
**Login Page**
<img width="633" height="528" alt="image" src="https://github.com/user-attachments/assets/da08b882-989a-44eb-b18a-78233e4292f1" />
**Admin Panel**
<img width="1919" height="1031" alt="image" src="https://github.com/user-attachments/assets/097b031f-0d68-47e0-87e5-b117cfd5a9b4" />
**Add Teachers Panel**
<img width="1919" height="1033" alt="image" src="https://github.com/user-attachments/assets/2d1d51cf-7c26-421b-a147-5b3ac93d7b1e" />


###⭐ Show Support

If you like this project, don't forget to star ⭐ the repo!


