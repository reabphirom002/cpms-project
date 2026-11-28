<?php
// Start the session if it's not already started. This makes sure session is available everywhere.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Flash message helper
 * EXAMPLE - flash('register_success', 'You are now registered', 'alert alert-success');
 * DISPLAY IN VIEW - <?php echo flash('register_success'); ?>
 * @param string $name - The name of the session variable (e.g., 'pagoda_message')
 * @param string $message - The message to display. If empty, it will display the existing message.
 * @param string $class - The CSS class for styling (e.g., 'alert alert-success', 'alert alert-danger')
 */
function flash($name = '', $message = '', $class = 'alert alert-success')
{
    if (!empty($name)) {
        // Check if we are SETTING a message
        if (!empty($message) && empty($_SESSION[$name])) {
            // Unset previous session values if they exist
            if (!empty($_SESSION[$name])) {
                unset($_SESSION[$name]);
            }
            if (!empty($_SESSION[$name . '_class'])) {
                unset($_SESSION[$name . '_class']);
            }

            // Set the new session values
            $_SESSION[$name] = $message;
            $_SESSION[$name . '_class'] = $class;
        }
        // Check if we are DISPLAYING a message
        elseif (empty($message) && !empty($_SESSION[$name])) {
            $class = !empty($_SESSION[$name . '_class']) ? $_SESSION[$name . '_class'] : '';
            // Display the formatted HTML
            echo '<div class="' . $class . '" id="msg-flash">' . $_SESSION[$name] . '</div>';

            // Unset the session variables after displaying them
            unset($_SESSION[$name]);
            unset($_SESSION[$name . '_class']);
        }
    }
}

/**
 * Check if the user is currently logged in by checking the user_id session variable.
 * @return bool True if logged in, false otherwise.
 */
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

/**
 * Check if the logged-in user has the 'admin' role.
 * @return bool True if the user is an admin, false otherwise.
 */
function isAdmin()
{
    // It's important to check isLoggedIn() first to avoid errors.
    return (isLoggedIn() && $_SESSION['user_role'] === 'admin');
}
