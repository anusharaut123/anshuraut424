# Online Banking System - Setup & Usage Guide

## ✅ Project Creation Complete

Your complete Online Banking System has been successfully created with all required features and design patterns implemented.

## Project Contents Summary

### 📁 Directory Structure Created

```
OnlineBankingSystem/
├── src/
│   ├── exception/           (4 custom exception classes)
│   ├── model/              (6 model classes + 1 interface)
│   ├── dao/                (3 DAO classes for database access)
│   ├── service/            (3 service classes for business logic)
│   ├── util/               (2 utility classes: Singleton & Factory)
│   └── BankingApp.java     (Main console application)
├── database/
│   └── banking_system.sql  (Complete database schema)
├── lib/
│   └── mysql-connector-j-9.3.0.jar (JDBC Driver)
├── README.md               (Complete documentation)
└── SETUP_GUIDE.md         (This file)
```

## 🔧 Implementation Checklist

### ✅ Core OOP Concepts
- [x] **Encapsulation** - Private variables with getters/setters in User, Account, Transaction
- [x] **Inheritance** - SavingsAccount and CurrentAccount extend Account
- [x] **Abstraction** - Abstract Account class with abstract withdraw() method
- [x] **Polymorphism** - Different withdraw() implementations for each account type
- [x] **Interfaces** - Transferable interface for transfer operations

### ✅ Design Patterns
- [x] **Singleton Pattern** - DBConnection with synchronized getInstance()
- [x] **Factory Pattern** - AccountFactory for creating SavingsAccount/CurrentAccount

### ✅ Exception Handling
- [x] **Custom Exception Hierarchy** - BankingException base class
  - InsufficientFundsException
  - InvalidAccountException
  - SecurityViolationException
  - TransactionFailedException
- [x] **Try-With-Resources** - All DAO classes use try-with-resources
- [x] **Multi-Catch Blocks** - Exception handling with pipe syntax in catch blocks

### ✅ Database & JDBC
- [x] **MySQL Integration** - Full MySQL database schema
- [x] **JDBC Operations** - All CRUD operations implemented
- [x] **PreparedStatements** - SQL injection prevention
- [x] **Try-With-Resources** - Proper resource management

### ✅ Advanced Features
- [x] **User Registration & Login** - Authentication with validation
- [x] **Account Management** - Create, view, and manage accounts
- [x] **Financial Operations** - Deposit, withdraw, transfer
- [x] **Transaction History** - Track all transactions
- [x] **Multithreading** - ExecutorService for concurrent transfers (Bonus)

### ✅ Complete Feature Implementation
- [x] Account Types - Savings & Current with different rules
- [x] Validation - Input validation and business rule enforcement
- [x] Error Handling - Comprehensive exception handling
- [x] User Interface - Console-based menu-driven application

## 🚀 Setup Instructions

### Step 1: Database Setup

**Using MySQL Command Line:**
```bash
mysql -u root -p
mysql> source database/banking_system.sql;
```

**Or Create Manually:**
1. Open MySQL Workbench or MySQL Command Line
2. Run the SQL commands from `database/banking_system.sql`

**Default Database Credentials (update in DBConnection.java if needed):**
- Database: `banking_system`
- User: `root`
- Password: `` (empty)
- Host: `localhost:3306`

### Step 2: Verify JDBC Driver

The MySQL JDBC driver is already included:
- Location: `lib/mysql-connector-j-9.3.0.jar`
- No additional download needed

### Step 3: Compile the Project

Open PowerShell/Command Prompt and navigate to the project directory:

```bash
# Navigate to project directory
cd C:\Users\Dell\Desktop\OnlineBankingSystem

# Compile all classes
javac -cp "lib\*;." -d . src/exception/*.java src/model/*.java src/util/*.java src/dao/*.java src/service/*.java src/BankingApp.java
```

**Expected Output:** No errors, command completes silently

### Step 4: Run the Application

```bash
java -cp "lib\*;." BankingApp
```

You should see the welcome screen:
```
========================================
  WELCOME TO ONLINE BANKING SYSTEM
========================================
```

## 📋 Classes & Components Overview

### Exception Classes (exception/)

1. **BankingException.java**
   - Base exception class
   - All banking exceptions extend this

2. **InsufficientFundsException.java**
   - Thrown when balance is insufficient
   - Used in withdraw/transfer operations

3. **InvalidAccountException.java**
   - Thrown when account is invalid or not found
   - Used for validation

4. **SecurityViolationException.java**
   - Thrown for unauthorized access
   - Used in authentication

5. **TransactionFailedException.java**
   - Thrown when transaction fails
   - Used in transfer operations

### Model Classes (model/)

1. **User.java**
   - Encapsulates user data
   - Getters/setters for encapsulation
   - Properties: userId, username, password, email, phone

2. **Account.java** (Abstract)
   - Abstract base class for all accounts
   - Abstract method: withdraw()
   - Concrete method: deposit()
   - Properties: accountId, userId, accountType, balance

3. **SavingsAccount.java**
   - Extends Account
   - Minimum balance: ₹5,000
   - Interest rate: 4% per annum
   - Cannot withdraw below minimum balance

4. **CurrentAccount.java**
   - Extends Account
   - Overdraft limit: ₹50,000
   - Can withdraw up to overdraft limit
   - Ideal for business accounts

5. **Transaction.java**
   - Encapsulates transaction data
   - Properties: transactionId, senderAccountId, receiverAccountId, amount, transactionType, transactionDate, status
   - Types: DEPOSIT, WITHDRAW, TRANSFER

6. **Transferable.java** (Interface)
   - Defines transfer contract
   - Method: transfer()

### DAO Classes (dao/)

1. **UserDAO.java**
   - CRUD operations for users
   - Methods: registerUser(), loginUser(), getUserById(), usernameExists(), updateUser()
   - Uses try-with-resources for resource management

2. **AccountDAO.java**
   - CRUD operations for accounts
   - Methods: createAccount(), getAccountById(), getAccountsByUserId(), updateBalance(), deposit(), withdraw(), getBalance()
   - Uses AccountFactory for object creation

3. **TransactionDAO.java**
   - CRUD operations for transactions
   - Methods: recordTransaction(), getTransactionById(), getTransactionHistory(), getTransactionsByType(), updateTransactionStatus()
   - Maintains complete transaction records

### Service Classes (service/)

1. **AuthenticationService.java**
   - Business logic for authentication
   - Methods: register(), login(), getUserById(), updateUserProfile()
   - Input validation and error handling

2. **AccountService.java**
   - Business logic for account operations
   - Methods: createAccount(), deposit(), withdraw(), getBalance(), getAccount(), getUserAccounts(), accountExists()
   - Exception handling and validation

3. **TransferService.java**
   - Business logic for transfers
   - Methods: transfer(), getTransferHistory(), getTransactionHistory(), getTransaction()
   - Demonstrates multi-catch blocks
   - Transaction recording and status management

### Utility Classes (util/)

1. **DBConnection.java** (Singleton Pattern)
   - Provides single database connection instance
   - Thread-safe getInstance() method
   - Proper resource management
   - JDBC driver initialization

2. **AccountFactory.java** (Factory Pattern)
   - Creates appropriate account objects
   - Methods: createAccount(), createAccountFromDB()
   - Supports: SAVINGS and CURRENT account types

### Main Application (src/)

**BankingApp.java**
- Console-based user interface
- Menu-driven navigation
- Complete feature demonstration
- Multi-threaded transfer execution
- Input validation and error handling

## 📊 Database Schema

### Users Table
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    email VARCHAR(100),
    phone VARCHAR(15),
    created_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Accounts Table
```sql
CREATE TABLE accounts (
    account_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    account_type VARCHAR(20),
    balance DOUBLE,
    created_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

### Transactions Table
```sql
CREATE TABLE transactions (
    transaction_id INT PRIMARY KEY AUTO_INCREMENT,
    sender_account INT,
    receiver_account INT,
    amount DOUBLE,
    transaction_type VARCHAR(20),
    transaction_date TIMESTAMP,
    status VARCHAR(20),
    FOREIGN KEY (sender_account) REFERENCES accounts(account_id),
    FOREIGN KEY (receiver_account) REFERENCES accounts(account_id)
);
```

## 🎮 Application Usage

### Main Menu Options

1. **Register** - Create new user account
2. **Login** - Authenticate user
3. **Create Account** - Open new bank account (SAVINGS/CURRENT)
4. **View Accounts** - Display all user accounts
5. **Deposit Money** - Add funds to account
6. **Withdraw Money** - Remove funds from account
7. **Transfer Funds** - Transfer between accounts
8. **View Transaction History** - View past transactions
9. **Multi-threaded Transfer** - Concurrent transfers
10. **Logout** - Exit application

### Sample Workflow

```
1. Start Application
2. Register → john_doe / password123 / john@email.com
3. Login → john_doe / password123
4. Create Account → SAVINGS / Initial: 10000
5. Create Account → CURRENT / Initial: 5000
6. Deposit → Account 1 / Amount: 5000
7. Withdraw → Account 2 / Amount: 2000
8. Transfer → From: 1 To: 2 / Amount: 1500
9. View Transaction History → Account 1
10. Logout
```

## 🔍 Key Features in Code

### 1. Singleton Pattern (DBConnection.java)
```java
public static synchronized DBConnection getInstance() {
    if(instance == null) {
        instance = new DBConnection();
    }
    return instance;
}
```

### 2. Factory Pattern (AccountFactory.java)
```java
public static Account createAccount(String type, int userId, double balance) {
    switch(type.toUpperCase()) {
        case "SAVINGS": return new SavingsAccount(userId, balance);
        case "CURRENT": return new CurrentAccount(userId, balance);
    }
}
```

### 3. Polymorphism (Account Classes)
```java
// SavingsAccount withdraw (minimum balance enforcement)
public void withdraw(double amount) throws InsufficientFundsException {
    if(balance - amount < MINIMUM_BALANCE) {
        throw new InsufficientFundsException(...);
    }
}

// CurrentAccount withdraw (overdraft allowed)
public void withdraw(double amount) throws InsufficientFundsException {
    if(balance - amount < -OVERDRAFT_LIMIT) {
        throw new InsufficientFundsException(...);
    }
}
```

### 4. Try-With-Resources (UserDAO.java)
```java
try(Connection conn = DBConnection.getInstance().getConnection();
    PreparedStatement pstmt = conn.prepareStatement(query)) {
    // Execute query
} catch(SQLException e) {
    e.printStackTrace();
}
```

### 5. Multi-Catch Blocks (TransferService.java)
```java
catch (InsufficientFundsException | InvalidAccountException e) {
    // Handle multiple exceptions
    transaction.setStatus("FAILED");
    transactionDAO.recordTransaction(transaction);
}
```

### 6. ExecutorService (BankingApp.java)
```java
ExecutorService executor = Executors.newFixedThreadPool(3);
executor.submit(() -> {
    transferService.transfer(senderAccountId, receiverAccountId, amount);
});
executor.shutdown();
```

## 📝 Compilation & Run Quick Reference

```bash
# Navigate to project
cd OnlineBankingSystem

# Compile
javac -cp "lib\*;." -d . src/exception/*.java src/model/*.java src/util/*.java src/dao/*.java src/service/*.java src/BankingApp.java

# Run
java -cp "lib\*;." BankingApp
```

## ✨ Features Demonstrated for Viva

Present these features during demonstration:

1. ✅ **Encapsulation** - Show User/Account classes with private variables
2. ✅ **Inheritance** - Show SavingsAccount/CurrentAccount extending Account
3. ✅ **Abstraction** - Show abstract Account class and withdraw()
4. ✅ **Polymorphism** - Show different withdraw() behaviors
5. ✅ **Interface** - Show Transferable interface
6. ✅ **Singleton** - Show DBConnection getInstance()
7. ✅ **Factory** - Show AccountFactory createAccount()
8. ✅ **Custom Exceptions** - Show exception hierarchy
9. ✅ **JDBC** - Show database operations
10. ✅ **Try-With-Resources** - Show DAO implementations
11. ✅ **Multi-Catch** - Show exception handling
12. ✅ **ExecutorService** - Show multi-threaded transfers
13. ✅ **MySQL** - Show database schema and operations

## 🐛 Troubleshooting

### Issue: "Class not found: com.mysql.cj.jdbc.Driver"
**Solution:** Ensure mysql-connector-j-9.3.0.jar is in lib/ folder and classpath includes "lib\*"

### Issue: "Connection refused"
**Solution:** 
1. Verify MySQL is running
2. Check database credentials in DBConnection.java
3. Ensure banking_system database is created

### Issue: "Table doesn't exist"
**Solution:** Run the SQL script from database/banking_system.sql

### Issue: Compilation errors
**Solution:** 
1. Ensure Java path is correct: `javac -version`
2. Verify all source files exist
3. Check for syntax errors in source files

## 📚 Additional Resources

### Files to Review
- `database/banking_system.sql` - Database schema
- `README.md` - Complete project documentation
- `src/BankingApp.java` - Main application logic
- `src/model/Account.java` - Abstract class example
- `src/util/DBConnection.java` - Singleton pattern
- `src/util/AccountFactory.java` - Factory pattern

### Viva Demonstration Script
1. Show project structure and all classes
2. Compile and run the application
3. Perform user registration
4. Create accounts and perform transactions
5. Show transaction history
6. Demonstrate multi-threaded transfers
7. Explain OOP concepts and design patterns
8. Show source code highlights for key features

## ✅ Project Readiness

Your project is now **100% complete** and ready for:
- ✅ Submission
- ✅ Demonstration
- ✅ Viva examination
- ✅ Production use (with password hashing)

## 🎓 Learning Outcomes

By implementing this project, you've learned:
- Object-Oriented Programming principles
- Design patterns (Singleton, Factory)
- Database design and JDBC
- Exception handling in Java
- Concurrency and multi-threading
- Service layer architecture
- Data Access Object pattern
- Console-based GUI development

---

**Status:** ✅ Complete
**Created:** June 2026
**Ready for:** Viva Presentation & Demonstration
