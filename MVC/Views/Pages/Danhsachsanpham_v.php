<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sản phẩm</title>

    <style>
    body {
        font-family: Arial, sans-serif;
        background: #f5f6fa;
        margin: 0;
        padding: 20px;
    }

    .container {
        max-width: 1100px;
        margin: auto;
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    .form-row {
        display: flex;
        gap: 20px;
        margin-bottom: 20px;
    }

    .form-row div {
        flex: 1;
    }

    label {
        font-weight: bold;
    }

    input,
    select {
        width: 100%;
        padding: 10px;
        margin-top: 6px;
        border: 1px solid #ccc;
        border-radius: 8px;
    }

    .actions {
        margin-top: 10px;
        display: flex;
        gap: 15px;
    }

    button {
        padding: 10px 18px;
        border: none;
        cursor: pointer;
        border-radius: 8px;
        font-size: 15px;
    }

    .btn-search {
        background: #1877f2;
        color: white;
    }

    .btn-excel {
        background: #28a745;
        color: white;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 25px;
    }

    th,
    td {
        border: 1px solid #ccc;
        padding: 10px;
        text-align: center;
    }

    th {
        background: #e9ecef;
    }

    .btn-edit {
        background: #ffc107;
        padding: 6px 10px;
        border-radius: 6px;
        color: #fff;
    }

    .btn-delete {
        background: #dc3545;
        padding: 6px 10px;
        border-radius: 6px;
        color: #fff;
    }
    </style>
</head>

<body>
    <div class="container">
        <h2>DANH SÁCH SẢN PHẨM</h2>

        <form method="post" action="http://localhost/MVC_NSX/Danhsachsanpham/Timkiem">
            <div class="form-row">

                <div>
                    <label>Mã sản phẩm</label>
                    <input type="text" name="txtMasp" value="<?= $masp ?? '' ?>">
                </div>

                <div>
                    <label>Nhà sản xuất</label>
                    <select name="ddlNhasanxuat">
                        <option value="">-- Tất cả nhà sản xuất --</option>

                        <?php if (!empty($nhasanxuat)): ?>
                        <?php while ($nsx = mysqli_fetch_assoc($nhasanxuat)): ?>
                        <option value="<?= $nsx['Masx']; ?>"
                            <?= (!empty($masx) && $masx == $nsx['Masx']) ? 'selected' : '' ?>>
                            <?= $nsx['Tensx']; ?>
                        </option>
                        <?php endwhile; ?>
                        <?php endif; ?>
                    </select>
                </div>

            </div>

            <div class="actions">
                <button class="btn-search" name="btnTimkiem">🔍 Tìm kiếm</button>
                <button class="btn-excel" name="btnXuatexcel">📥 Xuất Excel</button>
            </div>
        </form>

        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã sản phẩm</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Thời gian bảo hành</th>
                    <th>Nhà sản xuất</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($result) && mysqli_num_rows($result) > 0): ?>
                <?php $i = 1; ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= $row['Masp'] ?></td>
                    <td><?= $row['Tensp'] ?></td>
                    <td><?= number_format($row['Gia']) ?></td>
                    <td><?= $row['Soluong'] ?></td>
                    <td><?= date('d/m/Y', strtotime($row['Tgbaohanh'])) ?></td>

                    <td><?= $row['Tensx'] ?></td>
                    <td>
                        <a href="http://localhost/MVC_NSX/Danhsachsanpham/sua/<?= $row['Masp'] ?>">
                            <button class="btn-edit">✏️Sửa</button>
                        </a>
                        <a href="http://localhost/MVC_NSX/Danhsachsanpham/xoa/<?= $row['Masp'] ?>"
                            onclick="return confirm('Xoá sản phẩm này?')">
                            <button class="btn-delete">🗑️Xóa</button>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>