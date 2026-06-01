package exception;

/**
 * Exception thrown when account balance is insufficient for a transaction
 */
public class InsufficientFundsException extends BankingException {

    public InsufficientFundsException() {
        super("Insufficient Balance");
    }

    public InsufficientFundsException(String message) {
        super(message);
    }
}
