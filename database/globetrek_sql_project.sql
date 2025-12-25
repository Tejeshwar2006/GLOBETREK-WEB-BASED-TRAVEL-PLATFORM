CREATE DATABASE IF NOT EXISTS globetrek;
USE globetrek;

CREATE TABLE Customer (
    Customer_ID INT AUTO_INCREMENT PRIMARY KEY,
    First_Name VARCHAR(50),
    Last_Name VARCHAR(50),
    DOB DATE,
    Gender VARCHAR(10),
    Email VARCHAR(150) UNIQUE,
    Phone VARCHAR(20),
    Address VARCHAR(255),
    Username VARCHAR(100) UNIQUE
);

CREATE TABLE Package (
    Package_ID INT AUTO_INCREMENT PRIMARY KEY,
    PackageName VARCHAR(150),
    Destination VARCHAR(150),
    Duration_Days INT,
    Price DECIMAL(10,2),
    Start_Date DATE,
    End_Date DATE,
    Availability_Status VARCHAR(50)
);

CREATE TABLE Itinerary_Description (
    Itinerary_ID INT AUTO_INCREMENT PRIMARY KEY,
    Package_ID INT,
    DayNumber INT,
    Day_Title VARCHAR(150),
    Description TEXT,
    Activities TEXT,
    Overnight_Location VARCHAR(150),
    Meals_Included VARCHAR(150),
    FOREIGN KEY (Package_ID) REFERENCES Package(Package_ID)
);

CREATE TABLE Staff (
    Staff_ID INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(100),
    Role VARCHAR(20),
    Contact VARCHAR(30),
    Salary DECIMAL(10,2),
    Username VARCHAR(100) UNIQUE
);

CREATE TABLE Booking (
    Booking_ID INT AUTO_INCREMENT PRIMARY KEY,
    Customer_ID INT,
    Package_ID INT,
    Booking_Date DATE,
    Status VARCHAR(20),
    Total_Amount DECIMAL(10,2),
    Staff_ID INT,
    FOREIGN KEY (Customer_ID) REFERENCES Customer(Customer_ID),
    FOREIGN KEY (Package_ID) REFERENCES Package(Package_ID),
    FOREIGN KEY (Staff_ID) REFERENCES Staff(Staff_ID)
);

CREATE TABLE Payment (
    Payment_ID INT AUTO_INCREMENT PRIMARY KEY,
    Booking_ID INT UNIQUE,
    Amount DECIMAL(10,2),
    Payment_Method VARCHAR(30),
    Transaction_Date DATE,
    Payment_Status VARCHAR(20),
    FOREIGN KEY (Booking_ID) REFERENCES Booking(Booking_ID)
);

ALTER TABLE Booking ADD COLUMN Payment_ID INT;
ALTER TABLE Booking 
    ADD FOREIGN KEY (Payment_ID) REFERENCES Payment(Payment_ID);

CREATE TABLE Transport (
    Transport_ID INT AUTO_INCREMENT PRIMARY KEY,
    Mode VARCHAR(20),
    Company_Name VARCHAR(100),
    Seat_Capacity INT,
    Cost_Per_Seat DECIMAL(10,2),
    Contact_Info VARCHAR(150)
);

CREATE TABLE Accommodation (
    Accommodation_ID INT AUTO_INCREMENT PRIMARY KEY,
    Hotel_Name VARCHAR(150),
    Location VARCHAR(150),
    Room_Type VARCHAR(100),
    Price_Per_Night DECIMAL(10,2),
    Contact_Info VARCHAR(150)
);

CREATE TABLE Package_Transport (
    Package_ID INT,
    Transport_ID INT,
    Transport_Details TEXT,
    PRIMARY KEY (Package_ID, Transport_ID),
    FOREIGN KEY (Package_ID) REFERENCES Package(Package_ID),
    FOREIGN KEY (Transport_ID) REFERENCES Transport(Transport_ID)
);

CREATE TABLE Package_Accommodation (
    Package_ID INT,
    Accommodation_ID INT,
    Check_In_Day INT,
    Nights INT,
    PRIMARY KEY (Package_ID, Accommodation_ID),
    FOREIGN KEY (Package_ID) REFERENCES Package(Package_ID),
    FOREIGN KEY (Accommodation_ID) REFERENCES Accommodation(Accommodation_ID)
);

CREATE TABLE Feedback (
    Feedback_ID INT AUTO_INCREMENT PRIMARY KEY,
    Customer_ID INT,
    Package_ID INT,
    Comments TEXT,
    Rating INT,
    Feedback TEXT,
    P_date DATE,
    FOREIGN KEY (Customer_ID) REFERENCES Customer(Customer_ID),
    FOREIGN KEY (Package_ID) REFERENCES Package(Package_ID)
);

ALTER TABLE Customer ADD COLUMN Password VARCHAR(255);
ALTER TABLE Staff ADD COLUMN Password VARCHAR(255);

INSERT INTO Package (PackageName, Destination, Duration_Days, Price, Start_Date, End_Date, Availability_Status)
VALUES ('Goa Beach Trip', 'Goa', 4, 12000, '2025-12-10', '2025-12-14', 'Available');





SELECT * FROM Customer;
SELECT * FROM Staff;

INSERT INTO Staff (Name, Role, Contact, Salary, Username, Password)
VALUES ('Admin User', 'Admin', '9876543210', 50000, 'admin',
'$2y$10$/Xqlq4ylrnoK4uMrVBnCV.xCf33ez0.PMXggy/Tf3ZkfV.ZOUx62S');

-- Trigger: automatically set Booking_Date before insert
DELIMITER //
CREATE TRIGGER trg_set_booking_date
BEFORE INSERT ON Booking
FOR EACH ROW
BEGIN
    IF NEW.Booking_Date IS NULL THEN
        SET NEW.Booking_Date = CURDATE();
    END IF;
END //
DELIMITER ;

-- Stored Procedure: complete payment for a booking
DROP PROCEDURE IF EXISTS CompletePayment;

DELIMITER $$

CREATE PROCEDURE CompletePayment(
    IN p_booking_id INT,
    IN p_method VARCHAR(30)
)
BEGIN
    DECLARE v_amount DECIMAL(10,2);
    DECLARE v_payment_id INT;

    SELECT Total_Amount INTO v_amount
    FROM Booking
    WHERE Booking_ID = p_booking_id;

    INSERT INTO Payment (Booking_ID, Amount, Payment_Method, Transaction_Date, Payment_Status)
    VALUES (p_booking_id, v_amount, p_method, CURDATE(), 'Paid');

    SET v_payment_id = LAST_INSERT_ID();

    UPDATE Booking
    SET Payment_ID = v_payment_id,
        Status = 'Confirmed'
    WHERE Booking_ID = p_booking_id;
END$$

DELIMITER ;



SELECT * FROM PAYMENT ;

ALTER TABLE Booking 
ADD COLUMN Adults INT DEFAULT 1,
ADD COLUMN Children INT DEFAULT 0;

SELECT * FROM BOOKING ; 

ALTER TABLE Booking 
DROP COLUMN Adults,
DROP COLUMN Children;

ALTER TABLE Booking
ADD COLUMN Passengers INT NOT NULL DEFAULT 1;

UPDATE Customer SET Phone = '9999999999' WHERE Customer_ID = 1;

DELETE FROM Feedback WHERE Rating < 2;

SELECT*FROM FEEDBACK ;

INSERT INTO Customer 
(First_Name, Last_Name, DOB, Gender, Email, Phone, Address, Username, Password)
VALUES
('Rahul', 'Sharma', '2003-05-10', 'Male', 'rahul@gmail.com', '9876543210', 'Delhi', 'rahul123', 'rahul@123'),

('Anita', 'Rao', '2002-11-15', 'Female', 'anita@gmail.com', '9876501234', 'Mumbai', 'anita_rao', 'anita@123');

INSERT INTO Package 
(PackageName, Destination, Duration_Days, Price, Start_Date, End_Date, Availability_Status)
VALUES
('Goa Beach Holiday', 'Goa', 4, 12000, '2025-12-01', '2025-12-05', 'Available'),
('Manali Adventure Trip', 'Manali', 5, 18000, '2025-12-10', '2025-12-15', 'Available'),
('Sikkim Nature Escape', 'Sikkim', 6, 22000, '2026-01-05', '2026-01-11', 'Available');

INSERT INTO Itinerary_Description
(Package_ID, DayNumber, Day_Title, Description, Activities, Overnight_Location, Meals_Included)
VALUES
(1, 1, 'Arrival & Beach Walk', 'Check-in & enjoy the beach', 'Beach walk, Sunset', 'Goa Hotel', 'Dinner'),
(1, 2, 'Water Sports', 'Full day water sports', 'Snorkeling, Jet Ski', 'Goa Hotel', 'Breakfast, Dinner'),

(2, 1, 'Arrival in Manali', 'Check-in hotel, mall road visit', 'Shopping', 'Manali Hotel', 'Dinner'),
(2, 2, 'Solang Valley', 'Adventure sports', 'Skiing, Paragliding', 'Manali Hotel', 'Breakfast');

INSERT INTO Transport 
(Mode, Company_Name, Seat_Capacity, Cost_Per_Seat, Contact_Info)
VALUES
('Bus', 'Himachal Travels', 40, 900, 'bus@travel.com'),
('Flight', 'IndiGo', 180, 4500, 'support@goindigo.in'),
('Train', 'Indian Railways', 100, 1200, 'irctc.co.in');

INSERT INTO Package_Transport 
(Package_ID, Transport_ID, Transport_Details)
VALUES
(1, 2, 'Flight from Delhi to Goa'),
(1, 1, 'Local sightseeing bus'),
(2, 1, 'Volvo bus from Delhi to Manali'),
(3, 3, 'Train to New Jalpaiguri, then cab to Sikkim');

INSERT INTO Package_Transport (Package_ID, Transport_ID, Transport_Details)
VALUES
(5, 1, 'Volvo bus from Delhi to Manali'),
(5, 3, 'Shared cab for sightseeing'),
(6, 3, 'Train to New Jalpaiguri, then cab to Sikkim'),
(6, 2, 'Local Sikkim tourist bus service');


INSERT INTO Accommodation 
(Hotel_Name, Location, Room_Type, Price_Per_Night, Contact_Info)
VALUES
('Goa Resort', 'Candolim, Goa', 'Deluxe', 3000, 'goaresort@gmail.com'),
('Snow Peak Hotel', 'Manali', 'Standard', 2000, 'snowpeak@gmail.com'),
('Sikkim Retreat', 'Gangtok', 'Suite', 4500, 'sikkimretreat@gmail.com');

SELECT*FROM PACKAGE_ACCOMMODATION ;

INSERT INTO Package_Accommodation 
(Package_ID, Accommodation_ID, Check_In_Day, Nights)
VALUES
(1, 2, 1, 3),
(5, 4, 1, 4),
(6, 5, 1, 5);

SELECT*FROM PACKAGE_ACCOMMODATION ;


INSERT INTO Feedback 
(Customer_ID, Package_ID, Comments, Rating, Feedback, P_date)
VALUES
(1, 2, 'Amazing Goa trip!', 5, 'Enjoyed the beach & food', CURDATE()),
(2, 4, 'Adventure-packed!', 4, 'Loved the paragliding', CURDATE());



ALTER TABLE Booking 
CHANGE COLUMN PASSENGERS Total_Passengers INT;

UPDATE Customer
SET Email = 'anithamail@gmail.com'
WHERE Customer_ID = 5;

UPDATE Package
SET Price = 25000
WHERE Package_ID = 5;

DELETE FROM Package_Transport
WHERE Package_ID = 5 AND Transport_ID = 1;

SELECT *
FROM Package
WHERE Destination = 'Sikkim';


SELECT * FROM Customer;


SELECT * FROM Staff;

SELECT * FROM Package;


SELECT * FROM Itinerary_Description;

SELECT * FROM Booking;

SELECT * FROM Payment;

SELECT * FROM Transport;

SELECT * FROM Accommodation;

SELECT * FROM Package_Transport;

SELECT * FROM Package_Accommodation;

SELECT * FROM Feedback;


INSERT INTO Payment (Booking_ID, Amount, Payment_Method, Transaction_Date, Payment_Status)
VALUES (13, 150000, 'UPI', CURDATE(), 'Paid');

UPDATE Booking
SET Payment_ID = 4, Staff_ID = 1
WHERE Booking_ID = 7;


SELECT Booking_ID, Payment_ID FROM Booking;

ALTER TABLE Booking
DROP COLUMN Adults,
DROP COLUMN Children;


SHOW CREATE TABLE Booking;

ALTER TABLE booking DROP FOREIGN KEY booking_ibfk_3;
ALTER TABLE booking DROP FOREIGN KEY booking_ibfk_4;
ALTER TABLE booking DROP INDEX Staff_ID;
ALTER TABLE booking DROP INDEX Payment_ID;

ALTER TABLE Booking DROP COLUMN Staff_ID;
ALTER TABLE Booking DROP COLUMN Payment_ID;






