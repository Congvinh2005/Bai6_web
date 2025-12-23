<?php
class Danhsachsanpham extends controller
{
    private $sanpham;

    function __construct()
    {
        $this->sanpham = $this->model('Sanpham_m');
    }

    // ================= DANH SÁCH =================
    function Get_data()
    {
        $this->view('Master', [
            'page' => 'Danhsachsanpham_v',
            'data' => [
                'masp'       => '',
                'masx'       => '',
                'nhasanxuat' => $this->sanpham->getNhasanxuat(),
                'result'     => $this->sanpham->Sanpham_find()
            ]
        ]);
    }

    // ================= TÌM KIẾM + XUẤT EXCEL =================
    function Timkiem()
    {
        $masp = $_POST['txtMasp'] ?? '';
        $masx = $_POST['ddlNhasanxuat'] ?? '';

        // 👉 LẤY DỮ LIỆU THEO MÃ SP + MÃ SX
        $result = $this->sanpham->Sanpham_find($masp, $masx);

        // ====== XUẤT EXCEL ======
        if (isset($_POST['btnXuatexcel'])) {

            $objExcel = new PHPExcel();
            $objExcel->setActiveSheetIndex(0);
            $sheet = $objExcel->getActiveSheet()->setTitle('DanhSachSanPham');

            // Header tương ứng với ảnh CSDL
            $sheet->setCellValue('A1', 'Mã sản phẩm');
            $sheet->setCellValue('B1', 'Tên sản phẩm');
            $sheet->setCellValue('C1', 'Giá');
            $sheet->setCellValue('D1', 'Số lượng');
            $sheet->setCellValue('E1', 'Thời gian bảo hành'); // Thêm cột E
            $sheet->setCellValue('F1', 'Nhà sản xuất');       // Đẩy cột Nhà SX sang F

            $rowCount = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                $rowCount++;
                // Mapping field theo bảng SANPHAM và NHASANXUAT
                $sheet->setCellValue('A'.$rowCount, $row['Masp']);
                $sheet->setCellValue('B'.$rowCount, $row['Tensp']);
                $sheet->setCellValue('C'.$rowCount, $row['Gia']);
                $sheet->setCellValue('D'.$rowCount, $row['Solg']);
                $sheet->setCellValue('E'.$rowCount, $row['Tgbaohanh']); // Thêm dữ liệu Tgbaohanh
                $sheet->setCellValue('F'.$rowCount, $row['Tensx']); 
            }

            foreach (range('A','F') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            if (ob_get_length()) ob_end_clean();
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="DanhSachSanPham.xlsx"');
            header('Cache-Control: max-age=0');

            $writer = PHPExcel_IOFactory::createWriter($objExcel, 'Excel2007');
            $writer->save('php://output');
            exit;
        }

        // ====== HIỂN THỊ VIEW ======
        $this->view('Master', [
            'page' => 'Danhsachsanpham_v',
            'data' => [
                'masp'       => $masp,
                'masx'       => $masx,
                'nhasanxuat' => $this->sanpham->getNhasanxuat(),
                'result'     => $result
            ]
        ]);
    }

    // ================= FORM SỬA =================
    public function sua($masp)
    {
        $result     = $this->sanpham->GetProductByID($masp);
        $nhasanxuat = $this->sanpham->getNhasanxuat();

        $this->view("Master", [
            "page"       => "Sanphamsua_v",
            "result"     => $result,
            "nhasanxuat" => $nhasanxuat
        ]);
    }

    // ================= CẬP NHẬT =================
    public function upd()
    {
        if (isset($_POST['btnSuainfor'])) {

            // Lấy input name tương ứng yêu cầu
            $masp  = $_POST['txtMasp'];
            $tensp = $_POST['txtTensp']; 
            $gia   = $_POST['txtGia'];   
            $solg  = $_POST['txtSolg'];  
            $tgbh  = $_POST['txtTgbaohanh']; // Thêm biến lấy từ form
            $masx  = $_POST['cboMasx'];  

            // Gọi hàm update trong Model (Nhớ sửa Model thêm tham số $tgbh)
            $kq = $this->sanpham->Sanpham_update($masp, $tensp, $gia, $solg, $masx, $tgbh);

            if ($kq) {
                echo "<script>
                        alert('Sửa sản phẩm thành công');
                        location.href='http://localhost/MVC_NSX/Danhsachsanpham';
                      </script>";
            } else {
                echo "<script>alert('Sửa sản phẩm thất bại');</script>";
            }
        }
    }

    // ================= XÓA =================
    function xoa($masp)
    {
        if ($this->sanpham->Sanpham_del($masp)) {
            echo "<script>alert('Xóa sản phẩm thành công');</script>";
        } else {
            echo "<script>alert('Xóa sản phẩm thất bại');</script>";
        }

        header("Location: http://localhost/MVC_NSX/Danhsachsanpham");
        exit;
    }
}
?>