CREATE DATABASE college;

USE college;

CREATE TABLE student (
    id INT PRIMARY KEY,
    name VARCHAR(50),
    course VARCHAR(30)
);

INSERT INTO student VALUES
(1, 'Rahul', 'CSE'),
(2, 'Priya', 'IT'),
(3, 'Amit', 'CSE');

SELECT * FROM student;

UPDATE student
SET course = 'Data Science'
WHERE id = 1;

DELETE FROM student
WHERE id = 3;

SELECT * FROM student;