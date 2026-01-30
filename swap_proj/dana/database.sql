USE bookings_db;

-- Create audit_logs table
CREATE TABLE IF NOT EXISTS audit_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    user_name VARCHAR(100) NULL,
    user_role VARCHAR(30) NULL,

    action VARCHAR(50) NOT NULL,
    table_name VARCHAR(50),
    record_id INT NULL,

    old_values TEXT NULL,
    new_values TEXT NULL,

    ip_address VARCHAR(45) NULL,
    user_agent VARCHAR(500) NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_action (action),
    INDEX idx_table_record (table_name, record_id),
    INDEX idx_created_at (created_at),
    INDEX idx_user (user_id)
);

DELIMITER //

-- Prevent UPDATE on audit logs
CREATE TRIGGER prevent_audit_update
BEFORE UPDATE ON audit_logs
FOR EACH ROW
BEGIN
    SIGNAL SQLSTATE '45000' 
    SET MESSAGE_TEXT = 'UPDATE not allowed on audit_logs - ISO27001 compliance';
END//

-- Prevent DELETE on audit logs  
CREATE TRIGGER prevent_audit_delete
BEFORE DELETE ON audit_logs
FOR EACH ROW
BEGIN
    SIGNAL SQLSTATE '45000' 
    SET MESSAGE_TEXT = 'DELETE not allowed on audit_logs - ISO27001 compliance';
END//

DELIMITER ;