<?php

// Create OOP/access-modifier.php.
// 1. Create a BankAccount class.
// 2. Add a public property $accountHolder.
// 3. Add a private property $balance.
// 4. Create a public method showBalance().
// 5. Display the account holder and balance using that method.
// 6. Try accessing $balance directly outside the class and observe what happens.


class BankAccount {

 public $accountHolder;
  private $balance;


  public function __construct($accountHolder, $balance) {
    $this->accountHolder = $accountHolder;
    $this->balance = $balance;

  }

  public function showBalance() {
    echo "Name: " . $this->accountHolder . "<br>";
    echo "Balance: " . $this->balance . "<br>";
  }
}


$bankaccount = new BankAccount("Durga", 5000);

$balanceccount = new BankAccount("Raj" , 10000);

$bankaccount->showBalance();
$balanceccount->showBalance();
?>