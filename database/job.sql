CREATE TABLE job_seeker (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(50) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    resume_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO job_seeker (first_name, last_name, email, password, phone, address, resume_path)
VALUES ('John', 'Doe', 'john.doe@example.com', 'password123', '123-456-7890', '123 Main St', '/path/to/resume.pdf');