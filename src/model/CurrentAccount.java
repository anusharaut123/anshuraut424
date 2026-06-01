package model;

import exception.InsufficientFundsException;
import exception.InvalidAccountException;

/**
 * CurrentAccount class extending Account
 * Demonstrates inheritance
 */
public class CurrentAccount extends Account {
    private static final double OVERDRAFT_LIMIT = 50000.0;

    public CurrentAccount(int userId, double initialBalance) {
        super(userId, "CURRENT", initialBalance);
    }

    public CurrentAccount(int accountId, int userId, double balance) {
        super(accountId, userId, "CURRENT", balance);
    }

    @Override
    public void withdraw(double amount) throws InsufficientFundsException, InvalidAccountException {
        if (amount <= 0) {
            throw new InvalidAccountException("Withdrawal amount must be positive");
        }
        if (balance - amount < -OVERDRAFT_LIMIT) {
            throw new InsufficientFundsException(
                    "Cannot withdraw. Overdraft limit of " + OVERDRAFT_LIMIT + " exceeded");
        }
        this.balance -= amount;
    }

    public double getAvailableBalance() {
        return balance + OVERDRAFT_LIMIT;
    }

    @Override
    public String toString() {
        return "CurrentAccount{" +
                "accountId=" + accountId +
                ", userId=" + userId +
                ", balance=" + balance +
                ", overdraftLimit=" + OVERDRAFT_LIMIT +
                '}';
    }
}
