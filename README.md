# Exam Form & Payment Portal - Backend Only

## Project Overview
This is a backend system for managing exam forms and payments.  
The system allows students to register, submit exam forms, make payments (via Razorpay/Stripe), and download PDF receipts.

**Features:**
- JWT Authentication with role-based access (`student` / `admin`)  
- Student exam form submission  
- Payment initiation & verification  
- PDF receipt generation using DomPDF

---

## Tech Stack
- PHP 8.x  
- Laravel 10.x  
- MySQL / PostgreSQL  
- JWT Authentication (`tymon/jwt-auth`)  
- DomPDF for PDF generation  
- Composer for dependency management  

---

## Setup Instructions

1. **Clone the repository**
```bash
git clone https://github.com/Cp8233/Exam-Form-Backend.git
cd exam-form-backend
Install dependencies = composer install
php artisan migrate

All APIs are included in the Postman collection:
Exam Form.postman_collection.json

Sample Generated PDF Receipt
reciept receipt.pdf
