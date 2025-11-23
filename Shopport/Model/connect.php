<?php
class connect{
    var $db=null;
    public function __construct()
    {
        $servername="localhost";
        $username="root";
        // $post=3307;
        $password="";
        $dbname="shopport";
        try {
            $this->db=new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8",
            $username,$password);
            $this->db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
            // echo "kết nối thành công";
        } catch (PDOException $e) {
            echo "ko thành công".$e;
        }
    }
    // viết phương thức thực thi câu select trả về nhiuề row
    // query là pt thuộc về PDO, muốn xài được pt hay thuộc tính của lớp thì
    // lấy đối tượng đc tạo ra từ lớp đó -> đến pt và thuộc tính
    function getList($select)
    {
        $result=$this->db->query($select);//SELECT * FROM hanghoa ORDER by mahh DESC LIMIT 10
        return $result;// đang chưa 10 sản phẩm
    }
    // phương thức query thực thi trả về 1 row, tức là 1 sản phẩm
    function getInstance($select)
    {
        $result=$this->db->query($select);
        // trả về 1 row, và fetch để lyấ về
        $row=$result->fetch();
        return $row;// array
    }
    // phương thức thực thi tất cả câu lệnh insert,delete,upadate->exec
    public function exec($sql)
    {
        $result=$this->db->exec($sql);
        return $result;
    }
    
}
$cnn = new connect();
$pdo = $cnn->db;
?>

