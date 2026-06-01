package model;

/**
 * Transferable interface for accounts that support transfers
 * Demonstrates interface implementation
 */
public interface Transferable {
    void transfer(Account receiver, double amount) throws Exception;
}
