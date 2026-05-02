<?php
// Generates a bcrypt hash for the default admin password and prints it.
echo password_hash('admin123', PASSWORD_BCRYPT);
