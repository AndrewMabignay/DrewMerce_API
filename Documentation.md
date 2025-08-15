Okay, gagawin natin **full system documentation** ng E-commerce mo base sa mga modules na binanggit natin.
Iba-breakdown ko sa **malinaw na format** na pwede mo i-submit or i-present, tapos maglalagay ako ng **flowcharts at database diagram** para kumpleto.

---

## **System Documentation – E-commerce Business**

### **1. System Overview**

This E-commerce System is a web-based platform designed to facilitate online product sales.
It allows customers to browse and purchase products, while providing administrators and staff with tools for managing products, users, inventory, orders, and deliveries.
The system ensures security through encrypted IDs, hashed passwords, and role-based access control.

---

### **2. Objectives**

* Provide a secure and efficient online shopping experience.
* Centralize product, order, and customer management.
* Automate inventory updates based on sales and stock adjustments.
* Allow real-time monitoring of orders and deliveries.
* Generate reports for business analysis.

---

### **3. System Modules**

#### **3.1 User Management**

* Create, edit, view, and delete user accounts.
* Toggle account status (active/inactive).
* Protect Admin accounts from deletion.
* Manage roles: Admin, Manager, Staff, Customer, Supplier, Support, Rider.
* Hide sensitive fields (e.g., password) in responses.

#### **3.2 Product Management**

* Add, edit, delete products.
* Manage product details: name, description, category, brand, price, stock quantity, images.
* Toggle product visibility.
* Search and filter products.

#### **3.3 Category & Brand Management**

* Manage product categories and brands.
* Assign categories and brands to products for better filtering.

#### **3.4 Inventory Management**

* Stock-in and stock-out recording.
* Auto-deduction of stock on order confirmation.
* Low-stock alerts.

#### **3.5 Order Management**

* Create and manage orders.
* Update order status: Pending, Processing, Shipped, Delivered, Canceled.
* View customer order history.

#### **3.6 Payment Management**

* Multiple payment methods: Cash on Delivery, Credit Card, E-wallet.
* Record payment transactions.
* Handle refunds and payment verification.

#### **3.7 Delivery & Rider Management**

* Assign deliveries to riders.
* Track delivery status.
* Notify customers upon delivery completion.

#### **3.8 Customer Support**

* Ticketing system for inquiries and complaints.
* Assign support tickets to staff.

#### **3.9 Reports & Analytics**

* Generate sales reports by date, product, or category.
* Inventory status reports.
* User activity logs.

---

### **4. Database Structure**

#### **4.1 Tables**

* **users**: id, name, email, password, role, status, created\_at, updated\_at
* **products**: id, name, description, category\_id, brand\_id, price, stock\_quantity, image, status
* **categories**: id, category\_name
* **brands**: id, brand\_name
* **orders**: id, user\_id, total\_amount, status, created\_at
* **order\_items**: id, order\_id, product\_id, quantity, price
* **payments**: id, order\_id, payment\_method, amount, payment\_status, created\_at
* **deliveries**: id, order\_id, rider\_id, delivery\_status, delivery\_date
* **support\_tickets**: id, user\_id, subject, message, status, created\_at

---

### **5. Security Measures**

* **Encrypted IDs**: Prevents direct data access via URL.
* **Hashed Passwords**: Ensures passwords are never stored in plain text.
* **Role Protection**: Admin accounts cannot be deleted.
* **CSRF Protection**: All forms are protected from CSRF attacks.
* **Form Request Validation**: Ensures all input is validated before processing.

---

### **6. Flowcharts**

#### **6.1 User Flow**

```
[Start] 
   ↓
[Register / Login] 
   ↓
[Role Verification]
   ↓
 ┌───────────┬──────────────┬──────────────┐
 │  Customer │   Admin      │   Staff      │
 └───────────┴──────────────┴──────────────┘
```

#### **6.2 Order Flow**

```
[Select Products] 
   ↓
[Add to Cart] 
   ↓
[Checkout & Payment] 
   ↓
[Order Confirmation]
   ↓
[Delivery Process]
   ↓
[Complete]
```

#### **6.3 Inventory Flow**

```
[Stock In] 
   ↓
[Update Inventory] 
   ↓
[Sales Deduct Stock] 
   ↓
[Low Stock Alert]
```

---

### **7. Example Database Diagram**

```
users (id) ───< orders (id) ───< order_items (id) >─── products (id) >─── categories (id)
   │                                             │
   │                                             └─── brands (id)
   │
   └─── support_tickets (id)
orders (id) ─── payments (id)
orders (id) ─── deliveries (id) >─── users (id) [rider role]
```

---

If gusto mo, pwede ko itong gawaan ng **professional PDF version** na may **graphics flowchart at ERD** para pang-submit mo, tapos maipapakita mo sa prof/client na parang business-grade documentation.
Gusto mo ba i-export ko na ito as **PDF with diagrams**?
