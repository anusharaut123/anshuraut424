import service.*;
import model.*;
import exception.*;
import java.util.Scanner;
import java.util.List;
import java.util.concurrent.ExecutorService;
import java.util.concurrent.Executors;

/**
 * Main application class for Online Banking System
 * Demonstrates all OOP concepts and design patterns
 */
public class BankingApp {
    private static AuthenticationService authService = new AuthenticationService();
    private static AccountService accountService = new AccountService();
    private static TransferService transferService = new TransferService();
    private static User currentUser = null;
    private static Scanner scanner = new Scanner(System.in);

    public static void main(String[] args) {
        System.out.println("========================================");
        System.out.println("  WELCOME TO ONLINE BANKING SYSTEM");
        System.out.println("========================================\n");

        boolean running = true;
        while (running) {
            if (currentUser == null) {
                showAuthenticationMenu();
            } else {
                showMainMenu();
            }
        }
        scanner.close();
    }

    /**
     * Authentication menu for login and registration
     */
    private static void showAuthenticationMenu() {
        System.out.println("\n=== AUTHENTICATION MENU ===");
        System.out.println("1. Register");
        System.out.println("2. Login");
        System.out.println("3. Exit");
        System.out.print("Enter your choice: ");

        try {
            int choice = Integer.parseInt(scanner.nextLine());

            switch (choice) {
                case 1:
                    register();
                    break;
                case 2:
                    login();
                    break;
                case 3:
                    System.out.println("Thank you for using Online Banking System!");
                    System.exit(0);
                default:
                    System.out.println("Invalid choice. Please try again.");
            }
        } catch (NumberFormatException e) {
            System.out.println("Invalid input. Please enter a number.");
        }
    }

    /**
     * User registration
     */
    private static void register() {
        System.out.println("\n=== USER REGISTRATION ===");
        try {
            System.out.print("Enter username: ");
            String username = scanner.nextLine();

            System.out.print("Enter password: ");
            String password = scanner.nextLine();

            System.out.print("Confirm password: ");
            String confirmPassword = scanner.nextLine();

            System.out.print("Enter email: ");
            String email = scanner.nextLine();

            System.out.print("Enter phone number: ");
            String phone = scanner.nextLine();

            if (authService.register(username, password, confirmPassword, email, phone)) {
                System.out.println("\n✓ Registration successful! Please login now.");
            } else {
                System.out.println("\n✗ Registration failed. Please try again.");
            }
        } catch (SecurityViolationException e) {
            System.out.println("\n✗ Error: " + e.getMessage());
        }
    }

    /**
     * User login
     */
    private static void login() {
        System.out.println("\n=== USER LOGIN ===");
        try {
            System.out.print("Enter username: ");
            String username = scanner.nextLine();

            System.out.print("Enter password: ");
            String password = scanner.nextLine();

            currentUser = authService.login(username, password);
            System.out.println("\n✓ Login successful! Welcome " + currentUser.getUsername());
        } catch (SecurityViolationException e) {
            System.out.println("\n✗ Error: " + e.getMessage());
        }
    }

    /**
     * Main menu after login
     */
    private static void showMainMenu() {
        System.out.println("\n=== MAIN MENU ===");
        System.out.println("1. Create Account");
        System.out.println("2. View Accounts");
        System.out.println("3. Deposit Money");
        System.out.println("4. Withdraw Money");
        System.out.println("5. Transfer Funds");
        System.out.println("6. View Transaction History");
        // System.out.println("7. Multi-threaded Transfer (Bonus)");
        System.out.println("7. Logout");
        System.out.print("Enter your choice: ");

        try {
            int choice = Integer.parseInt(scanner.nextLine());

            switch (choice) {
                case 1:
                    createAccount();
                    break;
                case 2:
                    viewAccounts();
                    break;
                case 3:
                    depositMoney();
                    break;
                case 4:
                    withdrawMoney();
                    break;
                case 5:
                    transferFunds();
                    break;
                case 6:
                    viewTransactionHistory();
                    break;
                // case 7:
                    //multiThreadedTransfer();
                    //break;
                case 7:
                    logout();
                    break;
                default:
                    System.out.println("Invalid choice. Please try again.");
            }
        } catch (NumberFormatException e) {
            System.out.println("Invalid input. Please enter a number.");
        }
    }

    /**
     * Create a new account
     */
    private static void createAccount() {
        System.out.println("\n=== CREATE ACCOUNT ===");
        try {
            System.out.println("Account Types: SAVINGS, CURRENT");
            System.out.print("Enter account type: ");
            String accountType = scanner.nextLine().toUpperCase();

            System.out.print("Enter initial balance: ");
            double initialBalance = Double.parseDouble(scanner.nextLine());

            if (accountService.createAccount(currentUser.getUserId(), accountType, initialBalance)) {
                System.out.println("\n✓ Account created successfully!");
            } else {
                System.out.println("\n✗ Failed to create account.");
            }
        } catch (InvalidAccountException e) {
            System.out.println("\n✗ Error: " + e.getMessage());
        } catch (NumberFormatException e) {
            System.out.println("\n✗ Invalid input. Please enter valid data.");
        }
    }

    /**
     * View all accounts of the user
     */
    private static void viewAccounts() {
        System.out.println("\n=== YOUR ACCOUNTS ===");
        List<Account> accounts = accountService.getUserAccounts(currentUser.getUserId());

        if (accounts.isEmpty()) {
            System.out.println("You have no accounts. Create one to get started!");
            return;
        }

        for (Account account : accounts) {
            System.out.println("\n" + account);
        }
    }

    /**
     * Deposit money to an account
     */
    private static void depositMoney() {
        System.out.println("\n=== DEPOSIT MONEY ===");
        try {
            System.out.print("Enter account ID: ");
            int accountId = Integer.parseInt(scanner.nextLine());

            System.out.print("Enter deposit amount: ");
            double amount = Double.parseDouble(scanner.nextLine());

            if (accountService.deposit(accountId, amount)) {
                System.out.println("\n✓ Deposit successful!");
                System.out.println("New balance: " + accountService.getBalance(accountId));
            } else {
                System.out.println("\n✗ Deposit failed.");
            }
        } catch (InvalidAccountException | NumberFormatException e) {
            System.out.println("\n✗ Error: " + e.getMessage());
        }
    }

    /**
     * Withdraw money from an account
     */
    private static void withdrawMoney() {
        System.out.println("\n=== WITHDRAW MONEY ===");
        try {
            System.out.print("Enter account ID: ");
            int accountId = Integer.parseInt(scanner.nextLine());

            System.out.print("Enter withdrawal amount: ");
            double amount = Double.parseDouble(scanner.nextLine());

            if (accountService.withdraw(accountId, amount)) {
                System.out.println("\n✓ Withdrawal successful!");
                System.out.println("New balance: " + accountService.getBalance(accountId));
            } else {
                System.out.println("\n✗ Withdrawal failed.");
            }
        } catch (InsufficientFundsException | InvalidAccountException | NumberFormatException e) {
            System.out.println("\n✗ Error: " + e.getMessage());
        }
    }

    /**
     * Transfer funds between accounts
     */
    private static void transferFunds() {
        System.out.println("\n=== TRANSFER FUNDS ===");
        try {
            System.out.print("Enter sender account ID: ");
            int senderAccountId = Integer.parseInt(scanner.nextLine());

            System.out.print("Enter receiver account ID: ");
            int receiverAccountId = Integer.parseInt(scanner.nextLine());

            System.out.print("Enter transfer amount: ");
            double amount = Double.parseDouble(scanner.nextLine());

            if (transferService.transfer(senderAccountId, receiverAccountId, amount)) {
                System.out.println("\n✓ Transfer successful!");
            } else {
                System.out.println("\n✗ Transfer failed.");
            }
        } catch (InsufficientFundsException | InvalidAccountException | TransactionFailedException | NumberFormatException e) {
            System.out.println("\n✗ Error: " + e.getMessage());
        }
    }

    /**
     * View transaction history
     */
    private static void viewTransactionHistory() {
        System.out.println("\n=== TRANSACTION HISTORY ===");
        try {
            System.out.print("Enter account ID: ");
            int accountId = Integer.parseInt(scanner.nextLine());

            List<Transaction> transactions = transferService.getTransactionHistory(accountId);

            if (transactions.isEmpty()) {
                System.out.println("No transactions found.");
                return;
            }

            System.out.println("\nTransaction History for Account " + accountId + ":\n");
            for (Transaction transaction : transactions) {
                System.out.println(transaction);
            }
        } catch (NumberFormatException e) {
            System.out.println("\n✗ Invalid input. Please enter a valid account ID.");
        }
    }

    /**
     * Multi-threaded transfer using ExecutorService
     * Demonstrates java.util.concurrent utilities
     */
    private static void multiThreadedTransfer() {
        System.out.println("\n=== MULTI-THREADED TRANSFERS ===");
        try {
            System.out.print("Enter sender account ID: ");
            int senderAccountId = Integer.parseInt(scanner.nextLine());

            System.out.print("Enter number of transfers: ");
            int numTransfers = Integer.parseInt(scanner.nextLine());

            ExecutorService executor = Executors.newFixedThreadPool(3);

            for (int i = 0; i < numTransfers; i++) {
                System.out.print("Enter receiver account ID " + (i + 1) + ": ");
                int receiverAccountId = Integer.parseInt(scanner.nextLine());

                System.out.print("Enter amount " + (i + 1) + ": ");
                double amount = Double.parseDouble(scanner.nextLine());

                final int finalReceiverAccountId = receiverAccountId;
                final double finalAmount = amount;

                executor.submit(() -> {
                    try {
                        if (transferService.transfer(senderAccountId, finalReceiverAccountId, finalAmount)) {
                            System.out.println("✓ Transfer to account " + finalReceiverAccountId + " successful");
                        }
                    } catch (Exception e) {
                        System.out.println("✗ Transfer to account " + finalReceiverAccountId + " failed: " + e.getMessage());
                    }
                });
            }

            executor.shutdown();
            System.out.println("\n✓ All transfers submitted for processing...");

        } catch (NumberFormatException e) {
            System.out.println("\n✗ Invalid input.");
        }
    }

    /**
     * Logout user
     */
    private static void logout() {
        System.out.println("\n✓ You have been logged out successfully.");
        currentUser = null;
    }
}
