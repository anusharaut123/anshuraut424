package model;

import exception.InsufficientFundsException;
import exception.InvalidAccountException;

/**
 * Abstract Account class defining common behavior for all account types
 * Demonstrates encapsulation and abstraction
 */
public abstract class Account {
    protected int accountId;
    protected int userId;
    protected String accountType;
    protected double balance;
    protected String createdDate;

    // Constructor
    public Account(int userId, String accountType, double initialBalance) {
        this.userId = userId;
        this.accountType = accountType;
        this.balance = initialBalance;
    }

    public Account(int accountId, int userId, String accountType, double balance) {
        this.accountId = accountId;
        this.userId = userId;
        this.accountType = accountType;
        this.balance = balance;
    }

    // Abstract method - must be implemented by subclasses
    public abstract void withdraw(double amount) throws InsufficientFundsException, InvalidAccountException;

    // Concrete methods - common to all accounts
    public void deposit(double amount) throws InvalidAccountException {
        if (amount <= 0) {
            throw new InvalidAccountException("Deposit amount must be positive");
        }
        this.balance += amount;
    }

    public double getBalance() {
        return balance;
    }

    public int getAccountId() {
        return accountId;
    }

    public void setAccountId(int accountId) {
        this.accountId = accountId;
    }

    public int getUserId() {
        return userId;
    }

    public String getAccountType() {
        return accountType;
    }

    public void setBalance(double balance) {
        this.balance = balance;
    }

    public String getCreatedDate() {
        return createdDate;
    }

    public void setCreatedDate(String createdDate) {
        this.createdDate = createdDate;
    }

    @Override
    public String toString() {
        return "Account{" +
                "accountId=" + accountId +
                ", userId=" + userId +
                ", accountType='" + accountType + '\'' +
                ", balance=" + balance +
                ", createdDate='" + createdDate + '\'' +
                '}';
    }
}
