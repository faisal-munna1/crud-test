<?php
include_once "db_config.php";
include_once "Upload.php";

class Student extends Upload
{
    public $name;
    public $email;
    public $phone;
    public $image;

    public function __set($property, $value)
    {
        if (property_exists($this, $property)) {
            $this->$property = $value;
        }
    }

    public function __get($property)
    {
        if (property_exists($this, $property)) {
            return $this->$property;
        }

        return null;
    }

    public function save()
    {
        global $db;
        $image_upload = $this->upload($this->image);
        $stmt = $db->prepare("INSERT INTO students(name,email,phone,image)values(?,?,?,?)");
        $stmt->bind_param("ssss", $this->name, $this->email, $this->phone, $image_upload);
        $stmt->execute();
        return $stmt;
    }

    public static function show(){
        global $db;
        $studentData =[];
        $stmt = $db->prepare("select * from students");
        $stmt->execute();
        $result = $stmt->get_result();
        $result->fetch_all(MYSQLI_ASSOC);
        foreach($result as $value){
           array_push($studentData,(object)$value);
        }
        return $studentData;
    }

    public static function find($id){
        global $db;
        $stmt = $db->prepare("select * from students where id = ?");
        $stmt->bind_param("i",$id);
        $stmt->execute();
        $data = $stmt->get_result();
        return $data->fetch_object();;
    }

   
}
