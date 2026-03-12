<?php
/**
 * Error Logger Class
 * Centralized error logging for Phone Store
 */

class ErrorLogger {
    private static $instance = null;
    private $logDir;
    private $maxFileSize = 5242880; // 5MB
    
    private function __construct() {
        $this->logDir = defined('LOG_DIR') ? LOG_DIR : __DIR__ . '/../logs/';
        
        if (!is_dir($this->logDir)) {
            mkdir($this->logDir, 0755, true);
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Log an error message
     */
    public function error($message, $context = []) {
        $this->log('ERROR', $message, $context);
    }
    
    /**
     * Log a warning message
     */
    public function warning($message, $context = []) {
        $this->log('WARNING', $message, $context);
    }
    
    /**
     * Log an info message
     */
    public function info($message, $context = []) {
        $this->log('INFO', $message, $context);
    }
    
    /**
     * Log a debug message
     */
    public function debug($message, $context = []) {
        if (defined('LOG_LEVEL') && LOG_LEVEL === 'debug') {
            $this->log('DEBUG', $message, $context);
        }
    }
    
    /**
     * Main logging function
     */
    private function log($level, $message, $context = []) {
        $timestamp = date('Y-m-d H:i:s');
        $contextStr = !empty($context) ? ' | ' . json_encode($context, JSON_UNESCAPED_UNICODE) : '';
        
        // Get caller info
        $backtrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 3);
        $caller = isset($backtrace[2]) ? $backtrace[2] : $backtrace[1];
        $file = isset($caller['file']) ? basename($caller['file']) : 'unknown';
        $line = isset($caller['line']) ? $caller['line'] : 0;
        
        $logMessage = "[$timestamp] [$level] [$file:$line] $message$contextStr" . PHP_EOL;
        
        // Determine log file based on level
        $logFile = ($level === 'ERROR') ? $this->logDir . 'error.log' : $this->logDir . 'app.log';
        
        // Rotate log if too large
        $this->rotateIfNeeded($logFile);
        
        // Write to file
        file_put_contents($logFile, $logMessage, FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Rotate log file if it exceeds max size
     */
    private function rotateIfNeeded($logFile) {
        if (file_exists($logFile) && filesize($logFile) > $this->maxFileSize) {
            $rotatedFile = $logFile . '.' . date('Y-m-d-His') . '.bak';
            rename($logFile, $rotatedFile);
            
            // Keep only last 5 backup files
            $pattern = $logFile . '.*.bak';
            $backups = glob($pattern);
            if (count($backups) > 5) {
                usort($backups, function($a, $b) {
                    return filemtime($a) - filemtime($b);
                });
                $toDelete = array_slice($backups, 0, count($backups) - 5);
                foreach ($toDelete as $file) {
                    unlink($file);
                }
            }
        }
    }
    
    /**
     * Log PHP errors (used as error handler)
     */
    public function handleError($errno, $errstr, $errfile, $errline) {
        $errorTypes = [
            E_ERROR => 'ERROR',
            E_WARNING => 'WARNING',
            E_NOTICE => 'NOTICE',
            E_USER_ERROR => 'USER_ERROR',
            E_USER_WARNING => 'USER_WARNING',
            E_USER_NOTICE => 'USER_NOTICE',
        ];
        
        $level = isset($errorTypes[$errno]) ? $errorTypes[$errno] : 'UNKNOWN';
        $message = "$errstr in $errfile on line $errline";
        
        $this->log($level, $message);
        
        // Don't execute PHP internal error handler
        return false;
    }
    
    /**
     * Log uncaught exceptions
     */
    public function handleException($exception) {
        $message = $exception->getMessage() . ' in ' . $exception->getFile() . ' on line ' . $exception->getLine();
        $this->log('EXCEPTION', $message, ['trace' => $exception->getTraceAsString()]);
    }
}

// Helper function for easy access
function logError($message, $context = []) {
    ErrorLogger::getInstance()->error($message, $context);
}

function logWarning($message, $context = []) {
    ErrorLogger::getInstance()->warning($message, $context);
}

function logInfo($message, $context = []) {
    ErrorLogger::getInstance()->info($message, $context);
}

function logDebug($message, $context = []) {
    ErrorLogger::getInstance()->debug($message, $context);
}
?>
