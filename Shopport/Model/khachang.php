<?php
class khachhang{
    // thuoc tinh
    // hàm tạo
     public function __construct(){}
     // phương thức kiểm tra username va email
     public function iskiemTraUserPass($username,$email)  {
        $select="select * from khachhang a WHERE a.username='$username' or email='$email'";
        $cnn=new connect();
        $result=$cnn->getInstance($select);
        return $result;
     }
     public function insertKhachHang($tenkh,$username,$matkhau,$email,$diachi,$sodienthoai)
     {
        $query="insert into khachhang(makh,tenkh,username,matkhau,email,diachi,sodienthoai) values(Null,'$tenkh','$username','$matkhau','$email','$diachi','$sodienthoai')";
        echo $query;
        $cnn=new connect();
        $result=$cnn->exec($query);
        return $result;
     }
     // login
     public function getLogin($username,$pass)  {
        $select="select * from khachhang a WHERE a.username='$username' and matkhau='$pass'";
        $cnn=new connect();
        $result=$cnn->getInstance($select);
        return $result;
     }

}
?>