package util;

import model.*;

/**
 * Factory Pattern implementation for creating different account types
 * Encapsulates object creation logic
 */
public class AccountFactory {

    /**
     * Create an account based on type
     *
     * @param accountType Type of account: "SAVINGS" or "CURRENT"
     * @param userId User ID for the account
     * @param initialBalance Initial balance
     * @return Appropriate Account subclass instance
     */
    public static Account createAccount(String accountType, int userId, double initialBalance) {
        if (accountType == null) {
            return null;
        }

        switch (accountType.toUpperCase()) {
            case "SAVINGS":
                return new SavingsAccount(userId, initialBalance);
            case "CURRENT":
                return new CurrentAccount(userId, initialBalance);
            default:
                return null;
        }
    }

    /**
     * Create an account from database record
     *
     * @param accountType Type of account: "SAVINGS" or "CURRENT"
     * @param accountId Account ID from database
     * @param userId User ID
     * @param balance Account balance
     * @return Appropriate Account subclass instance
     */
    public static Account createAccountFromDB(String accountType, int accountId, int userId, double balance) {
        if (accountType == null) {
            return null;
        }

        switch (accountType.toUpperCase()) {
            case "SAVINGS":
                return new SavingsAccount(accountId, userId, balance);
            case "CURRENT":
                return new CurrentAccount(accountId, userId, balance);
            default:
                return null;
        }
    }
}
