<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encapsulator</title>
</head>
<body>
    <h1>Encapsulator</h1>
    <?php
    class BankAccount{
        private $balance=0;
        public function deposit($amount){
            $this->balance +=$amount;
        }
        public function getBalance(){
            return $this->balance;
        }
     }
     $acc =new BankAccount();
     $acc->deposit(1000);
     echo $acc->getBalance();
    ?>
</body>
</html>