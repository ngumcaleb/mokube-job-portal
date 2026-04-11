-- MOKUBE Database Setup Script

CREATE DATABASE IF NOT EXISTS mokube_db;
USE mokube_db;

-- 1. users (Handles all authentication & base identity)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'employer', 'candidate') NOT NULL,
    status ENUM('Verified', 'Pending', 'Flagged') DEFAULT 'Pending',
    phone VARCHAR(50) NULL,
    location VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login_at TIMESTAMP NULL
);

-- 2. profiles_candidate (Seeker specific data)
CREATE TABLE IF NOT EXISTS profiles_candidate (
    user_id INT PRIMARY KEY,
    linkedin_url VARCHAR(255) NULL,
    portfolio_url VARCHAR(255) NULL,
    professional_summary TEXT NULL,
    avatar_path VARCHAR(255) NULL,
    main_cv_path VARCHAR(255) NULL,
    is_visible BOOLEAN DEFAULT TRUE,
    open_to_internships BOOLEAN DEFAULT TRUE,
    actively_seeking BOOLEAN DEFAULT TRUE,
    completion_percentage INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 3. profiles_employer (Employer specific data)
CREATE TABLE IF NOT EXISTS profiles_employer (
    user_id INT PRIMARY KEY,
    company_name VARCHAR(255) NOT NULL,
    company_industry VARCHAR(255) NULL,
    company_description TEXT NULL,
    company_website VARCHAR(255) NULL,
    location VARCHAR(255) NULL,
    company_logo_path VARCHAR(255) NULL,
    completion_percentage INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 4. jobs (Listings & Internships)
CREATE TABLE IF NOT EXISTS jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employer_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    type ENUM('Full-time', 'Internship', 'Contract', 'Part-time', 'Remote') NOT NULL,
    category VARCHAR(100) NOT NULL,
    location VARCHAR(255) NOT NULL,
    salary_range VARCHAR(100) NULL,
    duration VARCHAR(100) NULL,
    deadline DATE NULL,
    description TEXT NOT NULL,
    requirements TEXT NOT NULL,
    status ENUM('Active', 'Pending', 'Flagged', 'Closed', 'Expired') DEFAULT 'Pending',
    is_featured BOOLEAN DEFAULT FALSE,
    views_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employer_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 5. skills (Powers the AI Match Engine)
CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL,
    category ENUM('Technical', 'Soft', 'Languages') NOT NULL
);

-- 6. user_skills (Pivot)
CREATE TABLE IF NOT EXISTS user_skills (
    user_id INT NOT NULL,
    skill_id INT NOT NULL,
    PRIMARY KEY(user_id, skill_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (skill_id) REFERENCES skills(id) ON DELETE CASCADE
);

-- 7. job_skills (Pivot)
CREATE TABLE IF NOT EXISTS job_skills (
    job_id INT NOT NULL,
    skill_id INT NOT NULL,
    PRIMARY KEY(job_id, skill_id),
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    FOREIGN KEY (skill_id) REFERENCES skills(id) ON DELETE CASCADE
);

-- 8. education
CREATE TABLE IF NOT EXISTS education (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    degree VARCHAR(255) NOT NULL,
    institution VARCHAR(255) NOT NULL,
    start_year VARCHAR(10),
    end_year VARCHAR(10),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 9. experience
CREATE TABLE IF NOT EXISTS experience (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    role_title VARCHAR(255) NOT NULL,
    company VARCHAR(255) NOT NULL,
    location VARCHAR(255) NULL,
    start_date DATE,
    end_date DATE NULL,
    is_current BOOLEAN DEFAULT FALSE,
    description TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 10. applications
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    job_id INT NOT NULL,
    seeker_id INT NOT NULL,
    status ENUM('Pending', 'Under Review', 'Interviewing', 'Offered', 'Rejected', 'Archived') DEFAULT 'Pending',
    cover_note TEXT NULL,
    submitted_cv_path VARCHAR(255) NOT NULL,
    additional_docs_paths JSON NULL,
    match_score INT NOT NULL,
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    FOREIGN KEY (seeker_id) REFERENCES users(id) ON DELETE CASCADE
);

-- SEED DATA: Skills
INSERT IGNORE INTO skills (name, category) VALUES 
('PHP', 'Technical'),
('JavaScript', 'Technical'),
('React', 'Technical'),
('Node.js', 'Technical'),
('Python', 'Technical'),
('SQL', 'Technical'),
('UX Design', 'Technical'),
('Figma', 'Technical'),
('Leadership', 'Soft'),
('Communication', 'Soft'),
('Problem Solving', 'Soft'),
('French', 'Languages'),
('English', 'Languages');
