CREATE DATABASE IF NOT EXISTS studentdb;

USE studentdb;

CREATE TABLE student_info {
StudentID INT PRIMARY KEY,
StudentName VARCHAR(60) NOT NULL,
StudentEmail VARCHAR(30) NOT NULL,
StudentCourse VARCHAR(30) NOT NULL
};