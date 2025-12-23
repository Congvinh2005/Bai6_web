<?php
// Debug check (có thể xóa sau khi chạy ổn)
// echo "🚀 Sanpham_v.php DA DUOC LOAD<br>";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm mới sản phẩm</title>

    <style>
        :root {
            --bg: #f5f7fb;
            --card: #ffffff;
            --accent: #2463ff;
            --muted: #6b7280;
            --radius: 12px;
            --gap: 16px;
            font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, Arial;
        }

        body {
            background: #f5f6fa;
            margin: 0;
            padding: 20px;
        }

        * { box-sizing: border-box; }

        .card {
            width: 100%;
            max-width: 820px;
            margin: auto;
            background: var(--card);
            border-radius: var(--radius);
            box-shadow: 0 8px 30px rgba(24, 99, 255, 0.08);
            padding: 28px;
        }

        h1 {
            margin: 0 0 6px;
            font-size: 20px;
        }

        p.lead {
            margin: 0 0 20px;
            color: var(--muted);
            font-size: 14px;
        }

        form {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: var(--gap);
        }

        .full { grid-column: 1 / -1; }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e3e7ef;
            border-radius: 10px;
            font-size: 14px;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(36, 99, 255, 0.08);
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            grid-column: 1 / -1;
            margin-top: 10px;
        }

        button {
            padding: 10px 18px;
            border-radius: 10px;
            border: none;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--accent);
            color: #fff;
        }

        .btn-primary:hover {
            background: #174fe0;
        }

        @media (max-width:720px) {
            form { grid-template-columns: 1fr; }
            .actions button { width: 100%; }
        }
    </style>
</head>

<body>

<main class="card">
    <h1>Thông tin sản phẩm</h1>
    <p class="lead">Vui lòng nhập đầy đủ thông tin sản phẩm. Các trường có dấu * là bắt buộc.</p>

    <form method="post" action="http://localhost/MVC_NSX/Sanpham/ins">

        <div>
            <label>Mã sản phẩm *</label>
            <input type="text" name="txtMasp" required
                   value="<?php echo $data['masp'] ?? '' ?>" placeholder="Nhập mã SP...">
        </div>

        <div>
            <label>Nhà sản xuất *</label>
            <select name="ddlNhasanxuat" required>
                <option value="">-- Chọn nhà sản xuất --</option>

                <?php
                // Kiểm tra biến nhasanxuat được truyền từ Controller
                if (isset($data['nhasanxuat']) && mysqli_num_rows($data['nhasanxuat']) > 0) {
                    while ($row = mysqli_fetch_assoc($data['nhasanxuat'])) {
                ?>
                    <option value="<?= $row['Masx']; ?>"
                        <?= (isset($data['masx']) && $data['masx'] == $row['Masx']) ? 'selected' : '' ?>>
                        <?= $row['Tensx']; ?>
                    </option>
                <?php
                    }
                }
                ?>
            </select>
        </div>

        <div>
            <label>Giá *</label>
            <input type="number" name="txtGia" required
                   value="<?php echo $data['gia'] ?? '' ?>" placeholder="Nhập giá bán...">
        </div>

        <div>
            <label>Số lượng *</label>
            <input type="number" name="txtSolg" required
                   value="<?php echo $data['solg'] ?? '' ?>" placeholder="Nhập số lượng tồn...">
        </div>

        <div>
            <label>Thời gian bảo hành *</label>
            <input type="date" name="txtTgbaohanh" required
                   value="<?php echo $data['tgbh'] ?? '' ?>">
        </div>

        <div>
            <label>Tên sản phẩm *</label>
            <input type="text" name="txtTensp"
                   value="<?php echo $data['tensp'] ?? '' ?>" placeholder="Nhập tên sản phẩm...">
        </div>

        <div class="actions">
            <button type="submit" name="btnLuu" class="btn-primary">
                Lưu thông tin
            </button>
        </div>

    </form>
</main>

</body>
</html>