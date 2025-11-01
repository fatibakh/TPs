<?php

class Compte implements JsonSerializable{

    private $password;
    private $login;
    private static $count = 0;

    public function __construct (string $login, string $password){
        $this->password = $password;
        $this->login = $login;
        self::$count++;
    }

    public function getPassword() : string
    {
      return $this->password;  
    }

    public function getLogin() : string
    {
      return $this->login;  
    }

    public function setPassword(string $password) : void
    {
        $this->password = $password;
    }

    public function setLogin(string $login) : void
    {
        $this->login = $login;
    }

    public function masquerLogin() : string 
    {
        $len = strlen($this->login);
        if($len<=2){
            return str_repeat('*',len);
        }else{
            return $this->login[0].str_repeat('*',$len-2).$this->login[$len-1];
        }
    }

    public function toArray() : array
    {
        return [
            "login" => $this->login,
            "password" => $this->password
        ];
    }

    public function checkPassword(string $plain) : bool
    {
        return password_verify($plain, $this->password);
    }

    public function changePassword(string $new) : void
    {   
        if(self::isStrongPassword($new)){
            $this->setPassword($new);
        }else{
        echo "mot de passe faible, veuillez saisir un nouveau mot de passe.";
        }
    }

    public function __toString()
    {
        return "Compte : " . $this->masquerLogin();
    }

    public static function isValidLogin(string $login) : bool
    {
        return preg_match("/^[a-zA-Z0-9._-]{3,20}$/", $login);
    }

    public static function isStrongPassword(String $pwd)
    {
            return preg_match('/[A-Z]/', $pwd) &&
                   preg_match('/[a-z]/', $pwd) &&
                   preg_match('/[0-9]/', $pwd) && strlen($pwd)>=8;
    }

    public static function fromArray(array $row) : Compte
    {
        $login = $row['login'] ?? null;
        $password = $row['password'] ?? null;
        return new Compte($login, $password);
    }

    public static function count() : int
    {
        return self::$count;
    }

    public static function resetCounter() : void 
    {
        self::$count=0;
    }

    public static function cmpByLoginLen(Compte $a, Compte $b) : int 
    {
        $lenA = strlen($a->getLogin());
        $lenB = strlen($b->getLogin());
        if($lenA<$lenB){
            return -1;
        }else if($lenA>$lenB){
            return 1;
        }else{
            return 0;
        }
    }

    public function jsonSerialize() : mixed
    {
        $data = $this->toArray();
        unset($data['password']);
        return $data;
    }

    
  
}
   
  
?>