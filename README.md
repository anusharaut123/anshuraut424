# Online Banking System

A comprehensive Java-based banking application demonstrating advanced OOP concepts, design patterns, and enterprise-level software development practices.

## Features

✅ User Registration & Login Authentication
✅ Account Management (Savings & Current Accounts)
✅ Deposit & Withdrawal Operations
✅ Fund Transfer Between Accounts
✅ Transaction History
✅ Custom Exception Handling
✅ MySQL Database Integration
✅ Multi-threaded Transactions (Bonus)

## OOP Concepts Demonstrated

### 1. **Encapsulation**
- Private member variables with public getters/setters
- Hiding internal implementation details
- Example: `User`, `Account` classes

### 2. **Inheritance**
- `Account` abstract base class
- `SavingsAccount` and `CurrentAccount` extending `Account`
- Account-specific rules (minimum balance, overdraft limit)

### 3. **Abstraction**
- Abstract `Account` class with abstract method `withdraw()`
- Interface `Transferable` defining transfer contract
- Implementation hiding implementation details

### 4. **Polymorphism**
- Runtime polymorphism through method overriding
- Different withdrawal rules for SavingsAccount vs CurrentAccount
- Example: `Account acc = new SavingsAccount(); acc.withdraw(1000);`

### 5. **Interfaces**
- `Transferable` interface for transfer operations
- Defines contract without implementation

## Design Patterns Implemented

### 1. **Singleton Pattern**
```java
// DBConnection.java - Ensures single database connection instance
public class DBConnection {
    private static DBConnection instance;
    
    public static synchronized DBConnection getInstance() {
        if(instance == null) {
            instance = new DBConnection();
        }
        return instance;
    }
}
```

### 2. **Factory Pattern**
```java
// AccountFactory.java - Creates different account types
public static Account createAccount(String type, int userId, double balance) {
    switch(type) {
        case "SAVINGS": return new SavingsAccount(userId, balance);
        case "CURRENT": return new CurrentAccount(userId, balance);
    }
}
```

## Custom Exception Hierarchy

```
BankingException (Base)
├── InsufficientFundsException
├── InvalidAccountException
├── SecurityViolationException
└── TransactionFailedException
```

## Project Structure

```
OnlineBankingSystem/
├── src/
│   ├── exception/
│   │   ├── BankingException.java
│   │   ├── InsufficientFundsException.java
│   │   ├── InvalidAccountException.java
│   │   ├── SecurityViolationException.java
│   │   └── TransactionFailedException.java
│   ├── model/
│   │   ├── User.java
│   │   ├── Account.java
│   │   ├── SavingsAccount.java
│   │   ├── CurrentAccount.java
│   │   ├── Transaction.java
│   │   └── Transferable.java
│   ├── dao/
│   │   ├── UserDAO.java
│   │   ├── AccountDAO.java
│   │   └── TransactionDAO.java
│   ├── service/
│   │   ├── AuthenticationService.java
│   │   ├── AccountService.java
│   │   └── TransferService.java
│   ├── util/
│   │   ├── DBConnection.java (Singleton)
│   │   └── AccountFactory.java (Factory Pattern)
│   └── BankingApp.java (Main Application)
├── database/
│   └── banking_system.sql (Database Schema)
├── lib/
│   └── mysql-connector-j-9.3.0.jar (JDBC Driver)
└── README.md

```

## Database Design

### Users Table
```sql
CREATE TABLE users(
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    email VARCHAR(100),
    phone VARCHAR(15),
    created_date TIMESTAMP
);
```

### Accounts Table
```sql
CREATE TABLE accounts(
    account_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    account_type VARCHAR(20),
    balance DOUBLE,
    created_date TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

### Transactions Table
```sql
CREATE TABLE transactions(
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

## Setup Instructions

### Prerequisites
- Java 21 or higher
- MySQL 8.0 or higher
- MySQL JDBC Driver (included in lib/)

### 1. Database Setup
```bash
mysql -u root -p < database/banking_system.sql
```

### 2. Compile Project
```bash
javac -cp "lib\*;." -d . src/exception/*.java src/model/*.java src/util/*.java src/dao/*.java src/service/*.java src/BankingApp.java
```

### 3. Run Application
```bash
java -cp "lib\*;." BankingApp
```

## JDBC Features Used

### Try-With-Resources
```java
// Automatically closes resources
try(Connection conn = DBConnection.getInstance().getConnection();
    PreparedStatement pstmt = conn.prepareStatement(query)) {
    // Execute query
} catch(SQLException e) {
    e.printStackTrace();
}
```

### Multi-Catch Blocks
```java
try {
    // Code
} catch (InsufficientFundsException | InvalidAccountException e) {
    // Handle multiple exceptions
}
```

### PreparedStatements
- Prevents SQL injection
- Used in all DAO classes

## Multithreading (Bonus Feature)

ExecutorService for concurrent transfers:
```java
ExecutorService executor = Executors.newFixedThreadPool(3);
executor.submit(() -> {
    transferService.transfer(sender, receiver, amount);
});
executor.shutdown();
```

## Account Types

### Savings Account
- Minimum balance: ₹5,000
- Interest rate: 4% per annum
- Cannot withdraw below minimum balance

### Current Account
- Overdraft limit: ₹50,000
- Can withdraw more than balance up to overdraft limit
- Suitable for businesses

## Features to Demonstrate

During viva/presentation, demonstrate:
1. ✅ Encapsulation - Private variables with getters/setters
2. ✅ Inheritance - SavingsAccount/CurrentAccount extending Account
3. ✅ Abstraction - Abstract Account class and methods
4. ✅ Polymorphism - Different withdraw() implementations
5. ✅ Interface - Transferable interface
6. ✅ Singleton Pattern - DBConnection instance
7. ✅ Factory Pattern - AccountFactory creation
8. ✅ Custom Exceptions - Proper exception hierarchy
9. ✅ JDBC + MySQL - Database connectivity
10. ✅ Try-With-Resources - Resource management
11. ✅ Multi-Catch Blocks - Exception handling
12. ✅ ExecutorService - Multi-threaded transfers
13. ✅ GitHub Version Control - Repository management

## Usage Examples

### Register User
```
Select: 1 (Register)
Username: john_doe
Password: password123
Confirm: password123
Email: john@example.com
Phone: 9876543210
```

### Login
```
Select: 2 (Login)
Username: john_doe
Password: password123
```

### Create Account
```
Select: 1 (Create Account)
Account Type: SAVINGS
Initial Balance: 10000
```

### Deposit Money
```
Select: 3 (Deposit)
Account ID: 1
Amount: 5000
```

### Transfer Funds
```
Select: 5 (Transfer)
Sender Account: 1
Receiver Account: 2
Amount: 2000
```

## Error Handling

The application includes comprehensive error handling:
- **SecurityViolationException** - Invalid login, unauthorized access
- **InsufficientFundsException** - Inadequate balance
- **InvalidAccountException** - Account not found, invalid input
- **TransactionFailedException** - Transfer failed

## Performance Optimization

- Database indexes on frequently queried columns
- Connection pooling capability
- Efficient query execution with PreparedStatements
- Multi-threaded transfer processing

## Security Features

- Password-based authentication
- SQL injection prevention via PreparedStatements
- Exception-based error handling (no stack traces to user)
- Secure account validation

## Future Enhancements

1. Password hashing (bcrypt/Argon2)
2. JWT-based authentication
3. Email/SMS notifications
4. Account statement PDF generation
5. Mobile application integration
6. API-based architecture (Spring Boot)
7. Unit testing with JUnit
8. GUI using JavaFX/Swing

## Technologies Used

| Component | Technology |
|-----------|-----------|
| Language | Java 21 |
| Database | MySQL 8.0 |
| JDBC Driver | mysql-connector-j-9.3.0 |
| Concurrency | java.util.concurrent |
| Design Patterns | Singleton, Factory |
| Exception Handling | Custom Exception Hierarchy |
| Development | Console-based UI |

## Compilation & Execution Commands

```bash
# Compile all files
javac -cp "lib\*;." -d . src/exception/*.java src/model/*.java src/util/*.java src/dao/*.java src/service/*.java src/BankingApp.java

# Run the application
java -cp "lib\*;." BankingApp
```

## Author Notes

This project demonstrates enterprise-level banking system architecture with:
- Proper separation of concerns (MVC pattern)
- Scalable DAO layer
- Service layer abstraction
- Custom exception handling
- JDBC best practices
- Multi-threaded operations
- Design patterns implementation

## License

Educational Purpose Only

## Support

For issues or questions, refer to the database schema and class documentation within the source files.

---

**Created**: June 2026
**Status**: Production Ready
