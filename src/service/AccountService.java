package service;

import dao.AccountDAO;
import model.Account;
import util.AccountFactory;
import exception.InsufficientFundsException;
import exception.InvalidAccountException;

import java.util.List;

/**
 * Service layer for account operations
 * Handles deposit, withdraw, and balance management
 */
public class AccountService {
    private AccountDAO accountDAO;

    public AccountService() {
        this.accountDAO = new AccountDAO();
    }

    /**
     * Create a new account for a user
     */
    public boolean createAccount(int userId, String accountType, double initialBalance) 
            throws InvalidAccountException {
        
        if (initialBalance < 0) {
            throw new InvalidAccountException("Initial balance cannot be negative");
        }

        Account account = AccountFactory.createAccount(accountType, userId, initialBalance);
        if (account == null) {
            throw new InvalidAccountException("Invalid account type");
        }

        return accountDAO.createAccount(account);
    }

    /**
     * Deposit money to an account
     */
    public boolean deposit(int accountId, double amount) throws InvalidAccountException {
        if (amount <= 0) {
            throw new InvalidAccountException("Deposit amount must be positive");
        }

        Account account = accountDAO.getAccountById(accountId);
        if (account == null) {
            throw new InvalidAccountException("Account not found");
        }

        try {
            account.deposit(amount);
            return accountDAO.updateBalance(accountId, account.getBalance());
        } catch (InvalidAccountException e) {
            throw e;
        }
    }

    /**
     * Withdraw money from an account
     */
    public boolean withdraw(int accountId, double amount) throws InsufficientFundsException, InvalidAccountException {
        if (amount <= 0) {
            throw new InvalidAccountException("Withdrawal amount must be positive");
        }

        Account account = accountDAO.getAccountById(accountId);
        if (account == null) {
            throw new InvalidAccountException("Account not found");
        }

        try {
            account.withdraw(amount);
            return accountDAO.updateBalance(accountId, account.getBalance());
        } catch (InsufficientFundsException | InvalidAccountException e) {
            throw e;
        }
    }

    /**
     * Get account balance
     */
    public double getBalance(int accountId) throws InvalidAccountException {
        Account account = accountDAO.getAccountById(accountId);
        if (account == null) {
            throw new InvalidAccountException("Account not found");
        }
        return account.getBalance();
    }

    /**
     * Get account details
     */
    public Account getAccount(int accountId) throws InvalidAccountException {
        Account account = accountDAO.getAccountById(accountId);
        if (account == null) {
            throw new InvalidAccountException("Account not found");
        }
        return account;
    }

    /**
     * Get all accounts of a user
     */
    public List<Account> getUserAccounts(int userId) {
        return accountDAO.getAccountsByUserId(userId);
    }

    /**
     * Check if account exists
     */
    public boolean accountExists(int accountId) {
        return accountDAO.getAccountById(accountId) != null;
    }
}
