<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Sản phẩm</title>
    <link rel="stylesheet" href="/MVC_NSX/Public/Css/tuan3_bai1.css">
</head>

<body>
    <div class="dd1">
        <div class="dd2">
            <h1 style="font-size: 40px;">
                <span style="color: white;">Slick</span>Red
            </h1>

            <div class="menu1">
                <ul>
                    <li><a href="">Home</a></li>
                    <li><a href="">About</a></li>
                    <li><a href="http://localhost/MVC_NSX/Danhsachsanpham">Products</a></li>
                    <li><a href="">Design</a></li>
                    <li><a href="">Contact</a></li>
                </ul>
            </div>

            <table width="100%" cellspacing="0" style="margin:0px; padding-top:0px">
                <tr>
                    <td style="padding-top: 0px;vertical-align: top;width:25%; background:rgb(130 41 53)">
                        <div class="menu_left1">
                            <ul>
                                <li><a href="http://localhost/MVC_NSX/Sanpham">Cập nhật sản phẩm</a></li>

                                <li><a href="http://localhost/MVC_NSX/Danhsachsanpham">Danh sách sản phẩm</a></li>

                                <li><a href="http://localhost/MVC_NSX/Sanpham_file">Upload sản phẩm</a></li>
                                <li><a href="#">Ajax</a></li>
                                <li><a href="#">JQuery</a></li>
                                <li><a href="#">Web design</a></li>
                                <li><a href="#">Web programming</a></li>
                            </ul>
                        </div>
                    </td>

                    <td style="padding-top: 0px;vertical-align: top;">
                        <?php
                        // ================= XỬ LÝ DỮ LIỆU TỪ CONTROLLER =================
                        
                        // 1. Kiểm tra mảng $data truyền từ Controller
                        if (isset($data) && is_array($data)) {
                            
                            // Giải nén lớp ngoài: tách $page và mảng $data con (nếu có)
                            extract($data); 

                            // 2. Giải nén lớp trong: lấy các biến như $masp, $tensp, $result... 
                            // để View con có thể dùng trực tiếp (ví dụ: echo $masp)
                            if (isset($data) && is_array($data)) {
                                extract($data); 
                            }
                        }

                        // ================= INCLUDE VIEW CON =================
                        // Biến $page chứa tên file view (ví dụ: 'Sanpham_v', 'Danhsachsanpham_v')
                        if (isset($page)) {
                            include "./MVC/Views/Pages/" . $page . ".php";
                        }
                        ?>
                    </td>

                </tr>
            </table>

            <div class="footer1">
                <p>Điện thoại: 08907864. Địa chỉ: Thai Binh</p>
            </div>
        </div>
    </div>
</body>

</html>