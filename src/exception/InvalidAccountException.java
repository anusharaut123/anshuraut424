package exception;

/**
 * Exception thrown when an invalid account is accessed
 */
public class InvalidAccountException extends BankingException {

    public InvalidAccountException() {
        super("Invalid Account");
    }

    public InvalidAccountException(String message) {
        super(message);
    }
}
