<?php
namespace controller;
use core\DataBase;
use model\Theme;
class ThemeController
{
    public static function showAall()
    {
        return Theme::all();

    }

    public static function delete($id){
        self::initPDO();
        $stmt = self::$pdo->prepare("delete themes where id = ?");
        $stmt->execute([$id]);
    }
    public function create(){
        self::initPDO();
        $stmt = self::$pdo->prepare("insert into themes (name, description) values (?,?)");
        $stmt->execute([$this->name, $this->description]);
    }

    public function update(){
        self::initPDO();
        $stmt = self::$pdo->prepare("update themes set name = ?, description = ? where id = ?");
        $stmt->execute([$this->name, $this->description, $this->id]);
    }
}
