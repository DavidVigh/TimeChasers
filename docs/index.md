# How to Boot Up the Site

This guide explains how to set up and start the TimeChasers platform on your local machine or server.

---

## **Prerequisites**

Before starting, ensure you have the following installed:

- **Node.js** (v16 or higher)  
- **npm** (Node Package Manager) or **yarn**  
- **PHP** (v8.0 or higher)  
- **Composer**  
- **MySQL** (or any compatible database)  
- **A web server** (e.g., Apache or Nginx)

---

## **Steps to Boot Up the Site**

### **1. Edit the Host File**

#### **1. Locate the Host File**
The host file is typically located at:

- **Linux/Mac:** `/etc/hosts`  
- **Windows:** `C:\Windows\System32\drivers\etc\hosts`

#### **2. Open the Host File**
Use a text editor with administrative privileges to open the host file:

- **Linux/Mac:**
```bash
sudo nano /etc/hosts
```

- **Windows:**  
Open Notepad as Administrator.  
Navigate to `C:\Windows\System32\drivers\etc\hosts` and open the file.

#### **3. Add a Host Entry**
Add an entry to map your local development server to a custom domain. For example:

```bash
127.0.0.1   timechasers.local
```

This maps **timechasers.local** to your local machine.

#### **4. Save the File**
Save the changes and close the editor.  
On Linux/Mac, press `Ctrl + O` to save and `Ctrl + X` to exit Nano.

### **2. Clone the Repository**

Clone the project repository to your local machine:

```bash
git clone https://gitlab.neumann-bp.edu.hu/72441624945/tb_rr_vd_timechasers
cd TimeChasers
```

### **3. Set up**

```bash
./start.sh
```

---

## **Troubleshooting**

### **Backend Issues**  
Check the `.env` file for correct database credentials and ensure the database server is running.

### **Dependency Errors**  
Ensure all required dependencies are installed and up to date.
