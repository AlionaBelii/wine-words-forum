<?php
class User
{
    private $id, $login, $email;

    public function __construct($id, $login, $email)
    {
        $this->id =$id;
        $this->login =$login;
        $this->email =$email;
    }
    // Incapsullation - getter - то что было в PRIVATE (тоесть мы не могли их передавать вне) создаем функции для того чтобы можно было передавать значение атрибута
    public function getId()
    {
        return $this->id;
    }
    public function getLogin()
    {
        return $this->login;
    }
    public function getEmail()
    {
        return $this->email;
    }
}
?>