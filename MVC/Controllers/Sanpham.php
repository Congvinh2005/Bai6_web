<?php
class Sanpham extends controller
{
    private $sp;

    function __construct()
    {
        // model tự có $this->conn rồi
        $this->sp = $this->model('Sanpham_m');
    }

    // Hiển thị form
    function Get_data()
    {
        $data = [
            'masp'       => '',
            'tensp'      => '',
            'gia'        => '',
            'solg'       => '',
            'tgbh'       => '', // Thêm trường hiển thị date
            'masx'       => '',
            'nhasanxuat' => $this->sp->getNhasanxuat()
        ];

        $this->view('Master', [
            'page' => 'Sanpham_v',
            'data' => $data
        ]);
    }

    // Thêm sản phẩm
    function ins()
    {
        if (isset($_POST['btnLuu'])) {
            // Lấy dữ liệu từ form (tương ứng với các trường trong ảnh)
            $masp  = trim($_POST['txtMasp']);
            $tensp = trim($_POST['txtTensp']);
            $gia   = trim($_POST['txtGia']);
            $solg  = trim($_POST['txtSolg']);
            $tgbh  = trim($_POST['txtTgbaohanh']); // Lấy dữ liệu date từ form
            $masx  = trim($_POST['ddlNhasanxuat']); 

            // Kiểm tra rỗng (bao gồm cả tgbh)
            if ($masp == "" || $tensp == "" || $gia == "" || $solg == "" || $masx == "" || $tgbh == "") {
                echo "<script>alert('Vui lòng nhập đầy đủ thông tin');</script>";
                $data = [
                    'masp'       => $masp,
                    'tensp'      => $tensp,
                    'gia'        => $gia,
                    'solg'       => $solg,
                    'tgbh'       => $tgbh,
                    'masx'       => $masx,
                    'nhasanxuat' => $this->sp->getNhasanxuat()
                ];
                $this->view('Master', ['page' => 'Sanpham_v', 'data' => $data]);
                return;
            }

            // Kiểm tra trùng mã sản phẩm
            if ($this->sp->checktrungmaSanpham($masp)) {
                echo "<script>alert('Mã sản phẩm đã tồn tại');</script>";
                $data = [
                    'masp'       => $masp,
                    'tensp'      => $tensp,
                    'gia'        => $gia,
                    'solg'       => $solg,
                    'tgbh'       => $tgbh,
                    'masx'       => $masx,
                    'nhasanxuat' => $this->sp->getNhasanxuat()
                ];
                $this->view('Master', ['page' => 'Sanpham_v', 'data' => $data]);
                return;
            }

            // Thêm sản phẩm (Truyền thêm biến $tgbh vào Model)
            $kq = $this->sp->Sanpham_ins($masp, $tensp, $gia, $solg, $masx, $tgbh);
            
            if ($kq) {
                echo "<script>alert('Thêm sản phẩm thành công');</script>";
            } else {
                echo "<script>alert('Thêm sản phẩm thất bại');</script>";
            }

            
        $data = [
            'masp'       => '',
            'tensp'      => '',
            'gia'        => '',
            'solg'       => '',
            'tgbh'       => '', // Thêm trường hiển thị date
            'masx'       => '',
            'nhasanxuat' => $this->sp->getNhasanxuat()
        ];
            $this->view('Master', ['page' => 'Sanpham_v', 'data' => $data]);
        }
    }
}
?>