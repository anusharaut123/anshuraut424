package dao;

import model.Account;
import util.DBConnection;
import util.AccountFactory;
import exception.InvalidAccountException;

import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.sql.SQLException;
import java.util.ArrayList;
import java.util.List;

/**
 * Data Access Object for Account entity
 * Handles all database operations for accounts
 */
public class AccountDAO {

    /**
     * Create a new account in the database
     * Uses try-with-resources for proper resource management
     */
    public boolean createAccount(Account account) {
        String query = "INSERT INTO accounts (user_id, account_type, balance) VALUES (?, ?, ?)";

        try (Connection conn = DBConnection.getInstance().getConnection();
             PreparedStatement pstmt = conn.prepareStatement(query)) {

            pstmt.setInt(1, account.getUserId());
            pstmt.setString(2, account.getAccountType());
            pstmt.setDouble(3, account.getBalance());

            int rowsAffected = pstmt.executeUpdate();
            return rowsAffected > 0;

        } catch (SQLException e) {
            System.out.println("Error creating account: " + e.getMessage());
            e.printStackTrace();
            return false;
        }
    }

    /**
     * Get account by ID
     */
    public Account getAccountById(int accountId) {
        String query = "SELECT * FROM accounts WHERE account_id = ?";

        try (Connection conn = DBConnection.getInstance().getConnection();
             PreparedStatement pstmt = conn.prepareStatement(query)) {

            pstmt.setInt(1, accountId);

            try (ResultSet rs = pstmt.executeQuery()) {
                if (rs.next()) {
                    return AccountFactory.createAccountFromDB(
                            rs.getString("account_type"),
                            rs.getInt("account_id"),
                            rs.getInt("user_id"),
                            rs.getDouble("balance")
                    );
                }
            }

        } catch (SQLException e) {
            System.out.println("Error fetching account: " + e.getMessage());
            e.printStackTrace();
        }
        return null;
    }

    /**
     * Get all accounts for a user
     */
    public List<Account> getAccountsByUserId(int userId) {
        List<Account> accounts = new ArrayList<>();
        String query = "SELECT * FROM accounts WHERE user_id = ?";

        try (Connection conn = DBConnection.getInstance().getConnection();
             PreparedStatement pstmt = conn.prepareStatement(query)) {

            pstmt.setInt(1, userId);

            try (ResultSet rs = pstmt.executeQuery()) {
                while (rs.next()) {
                    Account account = AccountFactory.createAccountFromDB(
                            rs.getString("account_type"),
                            rs.getInt("account_id"),
                            rs.getInt("user_id"),
                            rs.getDouble("balance")
                    );
                    accounts.add(account);
                }
            }

        } catch (SQLException e) {
            System.out.println("Error fetching accounts: " + e.getMessage());
            e.printStackTrace();
        }
        return accounts;
    }

    /**
     * Update account balance
     */
    public boolean updateBalance(int accountId, double newBalance) {
        String query = "UPDATE accounts SET balance = ? WHERE account_id = ?";

        try (Connection conn = DBConnection.getInstance().getConnection();
             PreparedStatement pstmt = conn.prepareStatement(query)) {

            pstmt.setDouble(1, newBalance);
            pstmt.setInt(2, accountId);

            int rowsAffected = pstmt.executeUpdate();
            return rowsAffected > 0;

        } catch (SQLException e) {
            System.out.println("Error updating balance: " + e.getMessage());
            e.printStackTrace();
            return false;
        }
    }

    /**
     * Deposit money to account
     */
    public boolean deposit(int accountId, double amount) throws InvalidAccountException {
        if (amount <= 0) {
            throw new InvalidAccountException("Deposit amount must be positive");
        }

        Account account = getAccountById(accountId);
        if (account == null) {
            throw new InvalidAccountException("Account not found");
        }

        double newBalance = account.getBalance() + amount;
        return updateBalance(accountId, newBalance);
    }

    /**
     * Withdraw money from account
     */
    public boolean withdraw(int accountId, double amount) {
        Account account = getAccountById(accountId);
        if (account == null) {
            return false;
        }

        try {
            account.withdraw(amount);
            return updateBalance(accountId, account.getBalance());
        } catch (Exception e) {
            System.out.println("Withdrawal failed: " + e.getMessage());
            return false;
        }
    }

    /**
     * Get balance of an account
     */
    public double getBalance(int accountId) {
        Account account = getAccountById(accountId);
        return account != null ? account.getBalance() : -1;
    }
}
