package dao;

import model.Transaction;
import util.DBConnection;

import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.sql.SQLException;
import java.util.ArrayList;
import java.util.List;

/**
 * Data Access Object for Transaction entity
 * Handles all database operations for transactions
 */
public class TransactionDAO {

    /**
     * Record a new transaction in the database
     * Uses try-with-resources for proper resource management
     */
    public boolean recordTransaction(Transaction transaction) {
        String query = "INSERT INTO transactions (sender_account, receiver_account, amount, transaction_type, transaction_date, status) " +
                       "VALUES (?, ?, ?, ?, ?, ?)";

        try (Connection conn = DBConnection.getInstance().getConnection();
             PreparedStatement pstmt = conn.prepareStatement(query)) {

            pstmt.setInt(1, transaction.getSenderAccountId());
            pstmt.setInt(2, transaction.getReceiverAccountId());
            pstmt.setDouble(3, transaction.getAmount());
            pstmt.setString(4, transaction.getTransactionType());
            pstmt.setString(5, transaction.getTransactionDate());
            pstmt.setString(6, transaction.getStatus());

            int rowsAffected = pstmt.executeUpdate();
            return rowsAffected > 0;

        } catch (SQLException e) {
            System.out.println("Error recording transaction: " + e.getMessage());
            e.printStackTrace();
            return false;
        }
    }

    /**
     * Get transaction by ID
     */
    public Transaction getTransactionById(int transactionId) {
        String query = "SELECT * FROM transactions WHERE transaction_id = ?";

        try (Connection conn = DBConnection.getInstance().getConnection();
             PreparedStatement pstmt = conn.prepareStatement(query)) {

            pstmt.setInt(1, transactionId);

            try (ResultSet rs = pstmt.executeQuery()) {
                if (rs.next()) {
                    return new Transaction(
                            rs.getInt("transaction_id"),
                            rs.getInt("sender_account"),
                            rs.getInt("receiver_account"),
                            rs.getDouble("amount"),
                            rs.getString("transaction_type"),
                            rs.getString("transaction_date"),
                            rs.getString("status")
                    );
                }
            }

        } catch (SQLException e) {
            System.out.println("Error fetching transaction: " + e.getMessage());
            e.printStackTrace();
        }
        return null;
    }

    /**
     * Get all transactions for an account (as sender or receiver)
     */
    public List<Transaction> getTransactionHistory(int accountId) {
        List<Transaction> transactions = new ArrayList<>();
        String query = "SELECT * FROM transactions WHERE sender_account = ? OR receiver_account = ? ORDER BY transaction_date DESC";

        try (Connection conn = DBConnection.getInstance().getConnection();
             PreparedStatement pstmt = conn.prepareStatement(query)) {

            pstmt.setInt(1, accountId);
            pstmt.setInt(2, accountId);

            try (ResultSet rs = pstmt.executeQuery()) {
                while (rs.next()) {
                    Transaction transaction = new Transaction(
                            rs.getInt("transaction_id"),
                            rs.getInt("sender_account"),
                            rs.getInt("receiver_account"),
                            rs.getDouble("amount"),
                            rs.getString("transaction_type"),
                            rs.getString("transaction_date"),
                            rs.getString("status")
                    );
                    transactions.add(transaction);
                }
            }

        } catch (SQLException e) {
            System.out.println("Error fetching transaction history: " + e.getMessage());
            e.printStackTrace();
        }
        return transactions;
    }

    /**
     * Get transactions by type
     */
    public List<Transaction> getTransactionsByType(int accountId, String transactionType) {
        List<Transaction> transactions = new ArrayList<>();
        String query = "SELECT * FROM transactions WHERE (sender_account = ? OR receiver_account = ?) " +
                       "AND transaction_type = ? ORDER BY transaction_date DESC";

        try (Connection conn = DBConnection.getInstance().getConnection();
             PreparedStatement pstmt = conn.prepareStatement(query)) {

            pstmt.setInt(1, accountId);
            pstmt.setInt(2, accountId);
            pstmt.setString(3, transactionType);

            try (ResultSet rs = pstmt.executeQuery()) {
                while (rs.next()) {
                    Transaction transaction = new Transaction(
                            rs.getInt("transaction_id"),
                            rs.getInt("sender_account"),
                            rs.getInt("receiver_account"),
                            rs.getDouble("amount"),
                            rs.getString("transaction_type"),
                            rs.getString("transaction_date"),
                            rs.getString("status")
                    );
                    transactions.add(transaction);
                }
            }

        } catch (SQLException e) {
            System.out.println("Error fetching transactions by type: " + e.getMessage());
            e.printStackTrace();
        }
        return transactions;
    }

    /**
     * Update transaction status
     */
    public boolean updateTransactionStatus(int transactionId, String status) {
        String query = "UPDATE transactions SET status = ? WHERE transaction_id = ?";

        try (Connection conn = DBConnection.getInstance().getConnection();
             PreparedStatement pstmt = conn.prepareStatement(query)) {

            pstmt.setString(1, status);
            pstmt.setInt(2, transactionId);

            int rowsAffected = pstmt.executeUpdate();
            return rowsAffected > 0;

        } catch (SQLException e) {
            System.out.println("Error updating transaction status: " + e.getMessage());
            e.printStackTrace();
            return false;
        }
    }
}
