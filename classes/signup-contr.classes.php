<?php 
//11
class SignupContr extends Signup {

    private $fname;
    private $lname;
    private $email;
    private $password;

    public function __construct($fname, $lname, $email, $password){
        $this->fname = $fname;
        $this->lname = $lname;
        $this->email = $email;
        $this->password = $password;
    }

    public function signupUser() {
        if($this->emptyInput() == false) {
            // echo empty input
            header("location: ../Websites/SignUp.php?error=emptyinput");
            exit();
        }
        if($this->invalidName() == false) {
            // echo invalid name
            header("location: ../Websites/SignUp.php?error=name");
            exit();
        }
        if($this->invalidEmail()== false) {
            // echo invalid email
            header("location: ../Websites/SignUp.php?error=email");
            exit();
        }
          if($this->emailTakenCheck()== false) {
            // echo email taken
            header("location: ../Websites/SignUp.php?error=emailtaken");
            exit();
        }

        // password must be at least 8 characters
        if ($this->passwordLength() == false) {
            header("location: ../Websites/SignUp.php?error=weakpassword");
            exit();
        }

        $this->setUser($this->fname, $this->lname, $this->email, $this->password);
    }

    private function emptyInput() {
        $result = false;
        if(empty($this->fname) || empty($this->lname) || empty($this->email) || empty($this->password)) {
            $result = false;
        } else {
            $result = true;
        }
        return $result;
    }

    private function invalidName() {
        $result = false;
        if (!preg_match("/^[a-zA-Z0-9]*$/", $this->fname) || !preg_match("/^[a-zA-Z0-9]*$/", $this->lname)) {
            $result = false;
        } else {
            $result = true;
        } 
        return $result;
    }

    private function invalidEmail() {
        $result = false;
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $result = false;
        } else {
            $result = true; 
        }
        return $result;
    }

    private function emailTakenCheck() {
        $result = false;
        if (!$this->checkUser($this->email)) {
            $result = false;
        } else {
            $result = true;
        }
        return $result;
    }

    private function passwordLength() {
        return strlen($this->password) >= 8;
    }
}