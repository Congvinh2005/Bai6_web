<?php
class Sanpham_m extends connectDB
{
    // ================== LẤY TOÀN BỘ SẢN PHẨM ==================
    public function getAllSanpham()
    {
        $sql = "SELECT p.Masp, p.Tensp, p.Gia, 
                       p.Soluong, p.Tgbaohanh, c.Tensx
                FROM SANPHAM p
                JOIN Nhasanxuat c ON p.Masx = c.Masx";

        return mysqli_query($this->conn, $sql);
    }

    // ================== LẤY DANH SÁCH NHÀ SẢN XUẤT ==================
    public function getNhasanxuat()
    {
        $sql = "SELECT * FROM Nhasanxuat";
        return mysqli_query($this->conn, $sql);
    }

    // ================== LẤY 1 SẢN PHẨM THEO MÃ (DÙNG CHO SỬA) ==================
    function GetProductByID($masp)
    {
        // Thêm Tgbaohanh vào SELECT
        $sql = "SELECT Masp, Tensp, Gia, Soluong, Tgbaohanh, Masx
                FROM SANPHAM
                WHERE Masp = ?";

        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $masp);
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_get_result($stmt);
    }

    // ================== THÊM SẢN PHẨM ==================
    public function Sanpham_ins($masp, $tensp, $gia, $solg, $masx, $tgbh)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO SANPHAM (Masp, Tensp, Gia, Soluong, Tgbaohanh, Masx)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        // bind_param: s(string), s(string), d(double), i(int), s(date là string), s(string)
        // Thứ tự: Masp, Tensp, Gia, Soluong, Tgbaohanh, Masx
        $stmt->bind_param("ssdiss", $masp, $tensp, $gia, $solg, $tgbh, $masx);
        
        $kq = $stmt->execute();
        $stmt->close();
        return $kq;
    }

    // ================== KIỂM TRA TRÙNG MÃ ==================
    public function checktrungmaSanpham($masp)
    {
        $stmt = $this->conn->prepare(
            "SELECT Masp FROM SANPHAM WHERE Masp = ?"
        );
        $stmt->bind_param("s", $masp);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    // ================== TÌM KIẾM SẢN PHẨM ==================
    public function Sanpham_find($masp = '', $masx = '')
    {
        // Thêm Tgbaohanh vào SELECT để hiển thị ra bảng
        $sql = "SELECT p.Masp, p.Tensp, p.Gia,
                       p.Soluong, p.Tgbaohanh, c.Tensx
                FROM SANPHAM p
                JOIN Nhasanxuat c ON p.Masx = c.Masx
                WHERE 1=1";

        $params = [];
        $types  = "";

        // 🔍 TÌM THEO MÃ SẢN PHẨM
        if ($masp != '') {
            $sql .= " AND p.Masp LIKE ?";
            $params[] = "%$masp%";
            $types   .= "s";
        }

        // 🏭 TÌM THEO NHÀ SẢN XUẤT
        if ($masx != '') {
            $sql .= " AND p.Masx = ?";
            $params[] = $masx;
            $types   .= "s";
        }

        // Chuẩn bị câu lệnh
        $stmt = $this->conn->prepare($sql);

        // BẮT LỖI SQL NẾU SAI
        if (!$stmt) {
            die("Lỗi SQL (Prepare failed): " . $this->conn->error . "<br>Câu lệnh SQL: " . $sql);
        }

        // bind_param động
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        // Thực thi
        if (!$stmt->execute()) {
            die("Lỗi SQL (Execute failed): " . $stmt->error);
        }

        return $stmt->get_result();
    }

    // ================== CẬP NHẬT SẢN PHẨM ==================
    public function Sanpham_update($masp, $tensp, $gia, $solg, $masx, $tgbh)
    {
        $sql = "UPDATE SANPHAM
                SET Tensp = ?, Gia = ?, Soluong = ?, Tgbaohanh = ?, Masx = ?
                WHERE Masp = ?";

        $stmt = $this->conn->prepare($sql);
        
        // Thứ tự bind: Tensp, Gia, Soluong, Tgbaohanh, Masx, Masp (WHERE)
        // Types: s, d, i, s, s, s
        $stmt->bind_param("sdisss", $tensp, $gia, $solg, $tgbh, $masx, $masp);
        
        $kq = $stmt->execute();
        $stmt->close();

        return $kq;
    }

    // ================== XÓA SẢN PHẨM ==================
    public function Sanpham_del($masp)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM SANPHAM WHERE Masp=?"
        );
        $stmt->bind_param("s", $masp);
        $kq = $stmt->execute();
        $stmt->close();
        return $kq;
    }
}
?>