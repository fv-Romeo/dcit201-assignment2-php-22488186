# dcit201-assignment2-php-22488186

# Fafanyo Romeo Vuvla 22488186

# Link to repository
https://github.com/fv-Romeo/dcit201-assignment2-php-22488186/


# Question 1: Encapsulation – Student Academic Record

## Description

This project demonstrates encapsulation in PHP
using a StudentRecord class.

The class stores student details and academic scores
while controlling how the information can be accessed
and modified.

## How to Run

Run the following command:

php index.php

## Difference Between Private and Readonly

Private controls accessibility. A private property
can only be accessed directly inside the class where
it is declared.

Readonly prevents a property from being modified
after it has been initialized.

## Why studentId is Public and Readonly

The studentId is public so that it can be accessed
directly from outside the class.

It is readonly because a student's ID should not
change after the record has been created.

## Why scores is Private

The scores property is private to prevent external
code from changing academic scores directly.

Scores can only be added through addScore(), which
checks the course code, score range and duplicates
before storing the result.

This protects the integrity of the student's academic
record.

# AI Usage

I only used AI to explain concepts and give unrelated examples, I also used it to explain the errors in my code and give hints on how to correct them.