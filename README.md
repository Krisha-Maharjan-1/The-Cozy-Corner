
# The Cozy Corner — E-Commerce Web Application

**The Cozy Corner** is a modern e-commerce web platform for home decor and furniture operating in Nepal. Built on WordPress and WooCommerce, it features custom customer registration, Nepal shipping zones, 13% VAT tax calculation, and payment gateway integration with **eSewa** and **Khalti** (featuring HMAC-SHA256 signature verification).

---

## 🚀 Key Features

* **Product Catalog & Management**: Structured categories (Furniture, Lighting, Bedding, Decor) with real-time stock control.
* **Payment Gateways**: Fully integrated and sandbox-tested payment systems:
  * **eSewa ePay v2** (HMAC-SHA256 signature validation).
  * **Khalti e-Payment v2** (Server-side lookup verification).
* **Customer Registration & Billing**: Custom registration form with auto-login and automatic pre-filling of WooCommerce checkout billing fields.
* **Nepal Shipping & Tax Rules**:
  * Kathmandu Valley Shipping: Flat Rate Rs. 100.
  * Outside Valley Shipping: Flat Rate Rs. 250.
  * Nepal 13% VAT automatically calculated at checkout.
* **Database Optimization**: Custom MySQL views (`custom_customers_view`) for administrative reporting.

---

## 🛠️ Tech Stack

* **Core Platform**: WordPress + WooCommerce
* **Backend Language**: PHP 8.2
* **Database**: MySQL (`cozykothadb`)
* **Local Development**: XAMPP (Apache + MySQL)
* **Payment Gateways**: eSewa API v2, Khalti API v2

---

## 💻 Local Setup Instructions for Evaluators / Teachers

1. **Clone the Repository**:
   ```bash
   git clone https://github.com/<your-username>/thecozycorner.git
   ```
2. **Setup XAMPP / Local Server**:
   - Place project files inside `htdocs` or your web server directory.
   - Start **Apache** and **MySQL**.
3. **Import Database**:
   - Open phpMyAdmin (`http://localhost/phpmyadmin/`).
   - Create a database named `cozykothadb`.
   - Export your database `.sql` file and click **Import**.
4. **Access the Application**:
   - Storefront: `http://localhost/thecozycorner/`
   - Admin Panel: `http://localhost/thecozycorner/wp-admin/`

# The-Cozy-Corner
Cozy Corner is an e-commerce website which is designed for premium home decor items .
 02716ed39729aac5a3768fe9a72a3a9fc397d2fb
