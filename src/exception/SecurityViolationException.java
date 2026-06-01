package exception;

/**
 * Exception thrown when unauthorized access is attempted
 */
public class SecurityViolationException extends BankingException {

    public SecurityViolationException() {
        super("Unauthorized Access");
    }

    public SecurityViolationException(String message) {
        super(message);
    }
}
