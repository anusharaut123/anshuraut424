package model;

import exception.InsufficientFundsException;
import exception.InvalidAccountException;

/**
 * SavingsAccount class extending Account
 * Demonstrates inheritance
 */
public class SavingsAccount extends Account {
    private static final double MINIMUM_BALANCE = 5000.0;
    private static final double INTEREST_RATE = 0.04; // 4% annual interest

    public SavingsAccount(int userId, double initialBalance) {
        super(userId, "SAVINGS", initialBalance);
    }

    public SavingsAccount(int accountId, int userId, double balance) {
        super(accountId, userId, "SAVINGS", balance);
    }

    @Override
    public void withdraw(double amount) throws InsufficientFundsException, InvalidAccountException {
        if (amount <= 0) {
            throw new InvalidAccountException("Withdrawal amount must be positive");
        }
        if (balance - amount < MINIMUM_BALANCE) {
            throw new InsufficientFundsException(
                    "Cannot withdraw. Minimum balance of " + MINIMUM_BALANCE + " must be maintained");
        }
        this.balance -= amount;
    }

    public double calculateInterest() {
        return balance * INTEREST_RATE;
    }

    public void addInterest() {
        balance += calculateInterest();
    }

    @Override
    public String toString() {
        return "SavingsAccount{" +
                "accountId=" + accountId +
                ", userId=" + userId +
                ", balance=" + balance +
                ", minimumBalance=" + MINIMUM_BALANCE +
                '}';
    }
}
