package service;

import dao.AccountDAO;
import dao.TransactionDAO;
import model.Transaction;
import exception.InsufficientFundsException;
import exception.InvalidAccountException;
import exception.TransactionFailedException;

import java.util.List;

/**
 * Service layer for fund transfers between accounts
 * Handles transfer logic with proper exception handling
 */
public class TransferService {
    private AccountDAO accountDAO;
    private TransactionDAO transactionDAO;
    private AccountService accountService;

    public TransferService() {
        this.accountDAO = new AccountDAO();
        this.transactionDAO = new TransactionDAO();
        this.accountService = new AccountService();
    }

    /**
     * Transfer funds from one account to another
     * Demonstrates multi-catch blocks and transaction management
     */
    public boolean transfer(int senderAccountId, int receiverAccountId, double amount) 
            throws InsufficientFundsException, InvalidAccountException, TransactionFailedException {
        
        // Validation
        if (amount <= 0) {
            throw new InvalidAccountException("Transfer amount must be positive");
        }

        if (senderAccountId == receiverAccountId) {
            throw new InvalidAccountException("Cannot transfer to the same account");
        }

        // Check if both accounts exist
        if (!accountService.accountExists(senderAccountId)) {
            throw new InvalidAccountException("Sender account not found");
        }

        if (!accountService.accountExists(receiverAccountId)) {
            throw new InvalidAccountException("Receiver account not found");
        }

        try {
            // Create transaction record
            Transaction transaction = new Transaction(senderAccountId, receiverAccountId, amount, "TRANSFER");

            // Withdraw from sender account
            accountService.withdraw(senderAccountId, amount);

            // Deposit to receiver account
            accountService.deposit(receiverAccountId, amount);

            // Record successful transaction
            transaction.setStatus("SUCCESS");
            transactionDAO.recordTransaction(transaction);

            System.out.println("Transfer of " + amount + " from account " + senderAccountId + 
                             " to account " + receiverAccountId + " successful");
            return true;

        } catch (InsufficientFundsException | InvalidAccountException e) {
            // Record failed transaction
            Transaction failedTransaction = new Transaction(senderAccountId, receiverAccountId, amount, "TRANSFER");
            failedTransaction.setStatus("FAILED");
            transactionDAO.recordTransaction(failedTransaction);
            
            System.out.println("Transfer failed: " + e.getMessage());
            throw e;
        }
    }

    /**
     * Get transfer history for an account
     */
    public List<Transaction> getTransferHistory(int accountId) {
        return transactionDAO.getTransactionsByType(accountId, "TRANSFER");
    }

    /**
     * Get all transactions for an account
     */
    public List<Transaction> getTransactionHistory(int accountId) {
        return transactionDAO.getTransactionHistory(accountId);
    }

    /**
     * Get transaction details
     */
    public Transaction getTransaction(int transactionId) {
        return transactionDAO.getTransactionById(transactionId);
    }
}
