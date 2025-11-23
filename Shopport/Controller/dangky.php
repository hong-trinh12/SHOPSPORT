<?php
    $action="dangky";
    if(isset($_GET['action']))
    {
        $action=$_GET['action'];//$action=dangky_action
    }
    switch ($action) {
        case 'dangky':
             include_once "View/registration.php";
            break;
        case 'dangky_action':
            // nhận toàn bộ thông tin từ form qua, trước khi nhận cần kiểm tra
            $tenkh="";
            $diachi="";
            $sodienthoai="";
            $username="";
            $email="";
            $pass="";
            $cfpass="";
            if(isset($_POST['txtusername']))
            {
                $tenkh=$_POST['txttenkh'];//chi
                $diachi=$_POST['txtdiachi'];//hcm
                $sodienthoai=$_POST['txtsodt'];//12345678
                $username=$_POST['txtusername'];//chichi
                $email=$_POST['txtemail'];//chi@gmail.com
                $pass=$_POST['txtpass'];//123456
                $cfpass=$_POST['retypepassword'];
                // mã hóa mật khẩu dùng md5
                $dau="G123#a";
                $cuoi="!@F234A";
                $pass=$dau.$pass.$cuoi;//G123#a123456!@F234A
                $cypass=md5($pass);
                //trước khi insert cần kiểm tra $email và username có tồn tại chưa
                $kh=new khachhang();
                $checkuser=$kh->iskiemTraUserPass($username,$email);
                // khác null là username và email có tồn tại
                if($checkuser!=null)
                {
                    echo '<script>alert("Username hoặc email tồn tại")</script>';
                    //include_once "View/registration.php";
                    echo '<meta http-equiv="refresh" content="0;url=../DuAnMau/index.php?act=dangky"/>';
                }
                else
                {
                    // thêm vào databasse
                    $them=$kh->insertKhachHang($tenkh,$username,$cypass,$email,$diachi,$sodienthoai);
                    if($them)
                    {
                        echo '<script>alert("Đăng ký thành công")</script>';
                        echo '<meta http-equiv="refresh" content="0;url=../DuAnMau/index.php?act=home"/>';
                    }
                }

            }
            break;
        default:
            # code...
            break;
    }
   
?>