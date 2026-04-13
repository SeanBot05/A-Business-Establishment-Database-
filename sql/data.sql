CREATE TABLE branches (
    id INT PRIMARY KEY,
    location_name VARCHAR(255) NOT NULL,
    address TEXT,
    phone_number VARCHAR(15)
);

CREATE TABLE staff (
    id INT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    role VARCHAR(100),
    salary DECIMAL(10, 2),
    branch_id INT,
    FOREIGN KEY (branch_id) REFERENCES branches(id)
);

CREATE TABLE members (
    id INT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone_number VARCHAR(11),
    membership_type VARCHAR(50),
    home_branch_id INT,
    FOREIGN KEY (home_branch_id) REFERENCES branches(id)
);

CREATE TABLE classes (
    id INT PRIMARY KEY,
    class_name VARCHAR(100),
    duration_minutes INT,
    max_capacity INT,
    staff_id INT,
    branch_id INT,
    FOREIGN KEY (staff_id) REFERENCES staff(id),
    FOREIGN KEY (branch_id) REFERENCES branches(id)
);

CREATE TABLE enrollments (
    id INT PRIMARY KEY,
    member_id INT,
    class_id INT,
    enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(50),
    FOREIGN KEY (member_id) REFERENCES members(id),
    FOREIGN KEY (class_id) REFERENCES classes(id)
);

CREATE TABLE equipment (
    id INT PRIMARY KEY,
    item_name VARCHAR(100),
    model_number VARCHAR(100),
    branch_id INT,
    FOREIGN KEY (branch_id) REFERENCES branches(id)
);

CREATE TABLE maintenance_logs (
    id INT PRIMARY KEY,
    equipment_id INT,
    technician_name VARCHAR(255),
    cost DECIMAL(10, 2),
    maintenance_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (equipment_id) REFERENCES equipment(id)
);

CREATE TABLE payments (
    id INT PRIMARY KEY,
    member_id INT,
    amount DECIMAL(10, 2),
    payment_method VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(id)
);

INSERT INTO branches (id, location_name, address, phone_number) VALUES (1, 'Downtown Apex', '123 Main St', '0917-111-111');
INSERT INTO branches (id, location_name, address, phone_number) VALUES (2, 'Updown Apex', '456 Sub St', '0917-222-222');

INSERT INTO staff (id, full_name, role, salary, branch_id) VALUES (1, 'Mike Ross', 'Trainer', 3500.00, 1);
INSERT INTO staff (id, full_name, role, salary, branch_id) VALUES (2, 'Donna Paulsen', 'Trainer', 3600.00, 2);

INSERT INTO members (id, username, email, phone_number, membership_type, home_branch_id) VALUES (1, 'Alice Runner', 'alice@email.com', '0917-333-333', 'Premium', 1);
INSERT INTO members (id, username, email, phone_number, membership_type, home_branch_id) VALUES (2, 'Bob Lifter', 'bob@email.com', '0917-444-444', 'Basic', 2);

INSERT INTO classes (id, class_name, duration_minutes, max_capacity, staff_id, branch_id) VALUES (1, 'Morning Yoga', 60, 20, 2, 2);
INSERT INTO classes (id, class_name, duration_minutes, max_capacity, staff_id, branch_id) VALUES (2, 'HIIT Blast', 45, 15, 1, 1);

INSERT INTO enrollments (id, member_id, class_id, status) VALUES (1, 1, 1, 'active');
INSERT INTO enrollments (id, member_id, class_id, status) VALUES (2, 2, 2, 'active');

INSERT INTO equipment (id, item_name, model_number, branch_id) VALUES (1, 'Treadmill X1', 'SN-9982', 1);
INSERT INTO equipment (id, item_name, model_number, branch_id) VALUES (2, 'Leg Press Z', 'LP-441', 2);

INSERT INTO maintenance_logs (id, equipment_id, technician_name, cost) VALUES (1, 1, 'Dave the Mechanic', 150.00);

INSERT INTO payments (id, member_id, amount, payment_method) VALUES (1, 1, 60.00, 'Credit Card');
INSERT INTO payments (id, member_id, amount, payment_method) VALUES (2, 2, 45.00, 'Cash');