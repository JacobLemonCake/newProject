<?php 

// class LoginContr extends Login {

//     private $email;
//     private $password;

//     public function __construct($email, $password){
//         $this->email = $email;
//         $this->password = $password;
//     }

//     public function loginUser() {
//         if($this->emptyInput() == false) {
//             // echo empty input
//             header("location: ../Websites/SignIn.php?error=emptyinput");
//             exit();
//         }
 
//         $this->getUser($this->email, $this->password);
//     }

//     private function emptyInput() {
//         $result = false;
//         if(empty($this->email) || empty($this->password)) {
//             $result = false;
//         } else {
//             $result = true;
//         }
//         return $result;
//     }

// }

class LoginContr extends Login {

    private $email;
    private $password;

    public function __construct($email, $password) {
        // sanitize on construction
        $this->email = filter_var($email, FILTER_SANITIZE_EMAIL);
        $this->password = trim($password);
    }

    public function loginUser() {
        if ($this->emptyInput() === false) {
            header("location: ../Websites/SignIn.php?error=emptyinput");
            exit();
        }

        // Hand off to parent class (handles DB + password verify)
        $this->getUser($this->email, $this->password);
    }

    private function emptyInput() {
        // returns false if any required field is empty
        return !(empty($this->email) || empty($this->password));
    }
}