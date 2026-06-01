package exception;

/**
 * Exception thrown when a transaction fails
 */
public class TransactionFailedException extends BankingException {

    public TransactionFailedException() {
        super("Transaction Failed");
    }

    public TransactionFailedException(String message) {
        super(message);
    }
}
