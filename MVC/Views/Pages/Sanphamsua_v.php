<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa sản phẩm</title>

    <style>
        :root {
            --bg: #f5f7fb;
            --card: #ffffff;
            --accent: #2463ff;
            --muted: #6b7280;
            --radius: 12px;
            --gap: 16px;
            font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            margin: 0;
            padding: 20px;
        }

        * { box-sizing: border-box }

        .card {
            width: 100%;
            max-width: 820px;
            background: var(--card);
            border-radius: var(--radius);
            box-shadow: 0 8px 30px rgba(24, 99, 255, 0.08);
            padding: 28px;
            margin: auto;
        }

        h1 {
            margin: 0 0 6px;
            font-size: 20px
        }

        p.lead {
            margin: 0 0 20px;
            color: var(--muted);
            font-size: 14px
        }

        form {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: var(--gap);
        }

        .full { grid-column: 1 / -1 }

        label {
            display: block;
            font-size: 13px;
            color: #253243;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e3e7ef;
            border-radius: 10px;
            background: #fbfdff;
            font-size: 14px;
            outline: none;
        }

        input:focus,
        textarea:focus,
        select:focus {
            box-shadow: 0 0 0 4px rgba(36, 99, 255, 0.08);
            border-color: var(--accent);
        }

        textarea {
            min-height: 90px;
            resize: vertical
        }

        .actions {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            grid-column: 1 / -1;
            margin-top: 6px
        }

        button {
            padding: 10px 16px;
            border-radius: 10px;
            border: 0;
            font-size: 14px;
            cursor: pointer
        }

        .btn-primary {
            background: var(--accent);
            color: #fff;
            transition: 0.2s;
        }

        .btn-primary:hover {
            background: #174fe0;
        }
    </style>
</head>

<main class="card" role="main">
    <h1>Thông tin sản phẩm</h1>
    <p class="lead">Cập nhật thông tin sản phẩm. Các trường có dấu * là bắt buộc.</p>

    <?php
    // Kiểm tra biến $result được truyền từ Controller (thông qua Master)
    if (!empty($result) && mysqli_num_rows($result) > 0) {
        $r = mysqli_fetch_assoc($result); // ✅ Lấy dữ liệu sản phẩm cần sửa
    ?>

    <form method="post" action="http://localhost/MVC_NSX/Danhsachsanpham/upd">

        <div>
            <label>Mã sản phẩm *</label>
            <input type="text" name="txtMasp"
                   value="<?= $r['Masp']; ?>" readonly style="background-color: #e9ecef; cursor: not-allowed;">
        </div>

        <div>
            <label>Nhà sản xuất *</label>
            <select name="cboMasx" required>
                <option value="">-- Chọn nhà sản xuất --</option>

                <?php
                if (!empty($nhasanxuat) && mysqli_num_rows($nhasanxuat) > 0) {
                    while ($nsx = mysqli_fetch_assoc($nhasanxuat)) {
                        // So sánh mã NSX của sản phẩm với danh sách để chọn đúng dòng
                        $selected = ($r['Masx'] == $nsx['Masx']) ? 'selected' : '';
                ?>
                    <option value="<?= $nsx['Masx']; ?>" <?= $selected ?>>
                        <?= $nsx['Tensx']; ?>
                    </option>
                <?php
                    }
                }
                ?>
            </select>
        </div>

        <div>
            <label>Giá *</label>
            <input type="number" name="txtGia"
                   value="<?= $r['Gia']; ?>" required>
        </div>

        <div>
            <label>Số lượng *</label>
            <input type="number" name="txtSolg"
                   value="<?= $r['Soluong']; ?>" required>
        </div>

        <div>
            <label>Thời gian bảo hành *</label>
            <input type="date" name="txtTgbaohanh"
                   value="<?= $r['Tgbaohanh']; ?>" required>
        </div>

        <div>
            <label>Tên sản phẩm *</label>
            <input type="text" name="txtTensp"
                   value="<?= $r['Tensp']; ?>" required>
        </div>

        <div class="actions">
            <button type="submit" class="btn-primary" name="btnSuainfor">
                Lưu thay đổi
            </button>
        </div>

    </form>

    <?php } else { ?>
        <p style="color:red; text-align:center;">Không tìm thấy dữ liệu sản phẩm.</p>
    <?php } ?>
</main>