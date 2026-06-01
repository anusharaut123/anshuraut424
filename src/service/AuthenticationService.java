package service;

import dao.UserDAO;
import model.User;
import exception.SecurityViolationException;

/**
 * Service layer for user authentication
 * Handles registration and login logic
 */
public class AuthenticationService {
    private UserDAO userDAO;

    public AuthenticationService() {
        this.userDAO = new UserDAO();
    }

    /**
     * Register a new user
     */
    public boolean register(String username, String password, String confirmPassword, String email, String phone) 
            throws SecurityViolationException {
        
        // Validate inputs
        if (username == null || username.isEmpty()) {
            throw new SecurityViolationException("Username cannot be empty");
        }

        if (password == null || password.isEmpty()) {
            throw new SecurityViolationException("Password cannot be empty");
        }

        if (!password.equals(confirmPassword)) {
            throw new SecurityViolationException("Passwords do not match");
        }

        if (password.length() < 6) {
            throw new SecurityViolationException("Password must be at least 6 characters long");
        }

        // Check if username already exists
        if (userDAO.usernameExists(username)) {
            throw new SecurityViolationException("Username already exists");
        }

        // Create and save user
        User user = new User(username, password, email, phone);
        return userDAO.registerUser(user);
    }

    /**
     * Login user with username and password
     */
    public User login(String username, String password) throws SecurityViolationException {
        if (username == null || username.isEmpty()) {
            throw new SecurityViolationException("Username cannot be empty");
        }

        if (password == null || password.isEmpty()) {
            throw new SecurityViolationException("Password cannot be empty");
        }

        return userDAO.loginUser(username, password);
    }

    /**
     * Get user by ID
     */
    public User getUserById(int userId) {
        return userDAO.getUserById(userId);
    }

    /**
     * Update user profile
     */
    public boolean updateUserProfile(User user) {
        return userDAO.updateUser(user);
    }
}
