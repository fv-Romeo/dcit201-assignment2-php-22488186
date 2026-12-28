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


# Question 2: Inheritance – Campus Shop Products

## Description

This project demonstrates inheritance in PHP.

Product is the parent class, while FoodItem and
ElectronicItem inherit its properties and methods.

SmartPhone extends ElectronicItem and therefore
inherits from Product indirectly.

## How to Run

php index.php

## Why SmartPhone Can Use $this->name but Not $this->sku

The name property is protected, meaning it can be
accessed inside the class and its child classes.

The sku property is private, meaning it can only
be accessed directly inside the Product class.

Therefore, SmartPhone can access name but cannot
directly access sku.

It can access the SKU through the public getSku()
method inherited from Product.

## Attempting to Override getSku()

Example:

class FoodItem extends Product
{
    public function getSku(): string
    {
        return "NEW-SKU";
    }
}

## Compiler Error

PHP Fatal error:

Cannot override final method Product::getSku()

## Explanation

The getSku() method was declared final in Product.

A final method cannot be overridden by child classes.

This ensures that subclasses use the original
implementation of getSku().

## Inheritance Relationship

Product
  |
  |-- FoodItem
  |
  |-- ElectronicItem
          |
          |-- SmartPhone

SmartPhone is indirectly a Product because it
inherits from ElectronicItem, which inherits
from Product.


# Question 3: Polymorphism – Checkout Payment Methods

## Description

This project demonstrates polymorphism using a
PaymentMethod interface.

It supports Mobile Money, Card Payment,
Cash Payment and Bank Transfer.

## How to Run

php index.php

## How checkout() Works

The checkout() function accepts any object that
implements the PaymentMethod interface.

Each payment class provides its own implementation
of getName() and getFee().

Therefore, checkout() produces different results
depending on the payment object passed to it.

The checkout() function itself does not need to
change because it relies on the common interface.

## Supporting a New Payment Method

To support a new payment method, such as a gift
voucher, I would create a GiftVoucher class that
implements PaymentMethod.

The class would implement getName() and getFee().

I would not need to modify the checkout() function
because it already accepts any object implementing
PaymentMethod.

This demonstrates polymorphism and makes the
system easier to extend.

CAMPUS SHOP CHECKOUT
--------------------
Amount: GHS 200.00 | Method: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00

Amount: GHS 200.00 | Method: Card Payment (**** 3456) | Fee: GHS 5.00 | Total: GHS 205.00

Amount: GHS 200.00 | Method: Cash Payment | Fee: GHS 0.00 | Total: GHS 200.00

Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

TOTAL FEES: GHS 10.50

TESTING INVALID MOBILE MONEY NUMBER
Error: Phone number must contain 10 digits starting with 0.

# AI Usage

I only used AI to explain concepts and give unrelated examples, I also used it to explain the errors in my code and give hints on how to correct them.