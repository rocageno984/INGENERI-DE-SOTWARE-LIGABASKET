<?php
session_start();

// Flash message helper
function flash($name = '', $message = '', $class = 'success') {
    if (!empty($name)) {
        if (!empty($message)) {
            if (!empty($_SESSION[$name])) {
                unset($_SESSION[$name]);
            }

            if (!empty($_SESSION[$name . '_class'])) {
                unset($_SESSION[$name . '_class']);
            }

            $_SESSION[$name] = $message;
            $_SESSION[$name . '_class'] = $class;
        } elseif (empty($message) && !empty($_SESSION[$name])) {
            $class = !empty($_SESSION[$name . '_class']) ? $_SESSION[$name . '_class'] : 'success';
            $msg = $_SESSION[$name];
            
            // Map common alert classes to toast types
            $type = 'success';
            if (strpos($class, 'danger') !== false) $type = 'danger';
            if (strpos($class, 'warning') !== false) $type = 'warning';
            
            $encodedMsg = json_encode($msg, JSON_UNESCAPED_UNICODE);
            $encodedType = json_encode($type, JSON_UNESCAPED_UNICODE);

            echo "<script>
                window.addEventListener('load', () => {
                    if (typeof window.showToast === 'function') {
                        window.showToast($encodedMsg, $encodedType);
                    }
                });
            </script>";
            
            unset($_SESSION[$name]);
            unset($_SESSION[$name . '_class']);
        }
    }
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserRole() {
    return $_SESSION['user_role'] ?? null;
}

function isAdmin() {
    return isLoggedIn() && getUserRole() === 'admin';
}

function requireAdmin($redirectTo = 'home') {
    if (!isLoggedIn()) {
        flash('auth_message', 'Debes iniciar sesión como administrador para acceder a esta sección.', 'warning');
        redirect('users/login');
    }

    // Verify latest role from database to prevent stale session privileges
    if (class_exists('User')) {
        $userModel = new User();
        $dbUser = $userModel->getUserById($_SESSION['user_id']);
        if (!$dbUser) {
            session_unset();
            session_destroy();
            redirect('users/login');
        }
        $_SESSION['user_role'] = $dbUser->rol ?? 'usuario';
    }

    if (!isAdmin()) {
        flash('access_denied', 'Acceso denegado: solo los administradores pueden modificar datos de la liga.', 'danger');
        redirect($redirectTo);
    }
}
