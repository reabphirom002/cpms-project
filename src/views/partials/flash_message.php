<?php
// This function checks if a session named 'pagoda_message' exists.
// If it exists, it will display the message and then immediately unset the session
// so it doesn't show up again on the next page refresh.
flash('pagoda_message');
