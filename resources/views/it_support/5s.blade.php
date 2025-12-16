<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard IT/5s</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial;
            background: #f7f7f7;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: #003399;
            padding-top: 40px;
            position: fixed;
            left: 0;
            top: 0;
        }

        .logo-box {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-box img {
            width: 120px;
        }

        .menu-btn {
            width: 80%;
            display: block;
            margin: 12px auto;
            padding: 12px;
            background: #bfc9e6;
            border-radius: 6px;
            font-size: 18px;
            text-align: left;
            color: #000;
            border: none;
            cursor: pointer;
        }

        .menu-btn.active {
            background: #8fa6e6;
            font-weight: bold;
        }

        .logout-btn {
            margin-top: 40px;
            width: 80%;
            display: block;
            margin-left: auto;
            margin-right: auto;
            padding: 12px;
            border-radius: 6px;
            border: none;
            background: #ddd;
            font-size: 18px;
            cursor: pointer;
        }

        /* ===== MAIN CONTENT ===== */
        .main {
            margin-left: 260px;
            padding: 20px;
        }

        .header-welcome {
            background: #d9def2;
            padding: 16px;
            font-size: 22px;
            border-radius: 4px;
            margin-bottom: 25px;
            width: 100%;
        }

        .section-title {
            font-weight: bold;
            font-size: 18px;
            background: #aab4d9;
            padding: 8px;
            width: 190px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        /* ===== TOOLBAR ===== */
        .toolbar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            align-items: center;
        }

        .add-btn {
            padding: 10px 15px;
            background: #3b66ff;
            color: white;
            font-weight: 600;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .search-box input {
            padding: 6px;
            width: 150px;
            border: 1px solid #ccc;
        }

        /* ===== TABLE ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border: 1px solid #aaa;
        }

        th, td {
            padding: 8px;
            border: 1px solid #aaa;
            text-align: center;
        }

        th {
            background: #e3e3e3;
            font-weight: bold;
        }

        .btn-edit {
            background: yellow;
            padding: 4px 10px;
            border: 1px solid #999;
            cursor: pointer;
        }

        .btn-delete {
            background: red;
            color: white;
            padding: 4px 10px;
            border: none;
            cursor: pointer;
        }

        /* ===== POPUP / MODAL ===== */
        .modal {
            display: none;
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.4);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-box {
            background: white;
            width: 460px;
            padding: 25px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        .modal-title {
            font-size: 22px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .modal-box label {
            display: block;
            margin-top: 10px;
            margin-bottom: 4px;
            font-size: 14px;
        }

        .modal-box input,
        .modal-box textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background: #eee;
        }

        .modal-close {
            text-align: right;
            font-size: 22px;
            cursor: pointer;
            margin-top: -10px;
        }

        .submit-btn {
            margin-top: 15px;
            width: 100%;
            background: #3b66ff;
            padding: 10px;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
    </style>

</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="logo-box">
            <img src="https://via.placeholder.com/120x120?text=CTI" alt="Logo">
        </div>

        <button class="menu-btn active">STRUKTUR</button>
        <button class="menu-btn">TUGAS</button>
        <button class="menu-btn">AKTIVITAS</button>

        <button class="logout-btn">LOGOUT</button>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">

        <div class="header-welcome">
            Selamat Datang Mita, di CiptaTech!
        </div>

        <div class="section-title">IT SUPPORT</div>

        <div class="toolbar">
            <button class="add-btn" id="openModal">+ Aktivitas</button>

            <div class="search-box">
                cari <input type="text">
            </div>
        </div>

        <!-- TABLE -->
        <table>
            <thead>
                <tr>
                    <th>BOX</th>
                    <th>Nama</th>
                    <th>Brand</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>QTY</th>
                    <th>Actual</th>
                    <th>QTY Komen</th>
                    <th>Opsi</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>1</td>
                    <td>Router</td>
                    <td>TP-LINK</td>
                    <td>WR 840N</td>
                    <td>08 Nov</td>
                    <td>10</td>
                    <td>9</td>
                    <td>1</td>
                    <td>
                        <button class="btn-edit">Edit</button>
                        <button class="btn-delete">Hapus</button>
                    </td>
                </tr>
            </tbody>

        </table>

    </div>

    <!-- POPUP -->
    <div class="modal" id="modalForm">
        <div class="modal-box">
            <div class="modal-close" id="closeModal">&times;</div>

            <div class="modal-title">Tambah 5s</div>

            <label>BOX</label>
            <input type="text">

            <label>Nama</label>
            <input type="text">

            <label>Brand</label>
            <input type="text">

            <label>Type</label>
            <input type="text">

            <label>Date</label>
            <input type="date">

            <label>QTY</label>
            <input type="number">

            <label>Actual QTY</label>
            <input type="number">

            <label>Komen</label>
            <textarea rows="3"></textarea>

            <button class="submit-btn">Simpan</button>
        </div>
    </div>

<script>
    const openModal = document.getElementById("openModal");
    const closeModal = document.getElementById("closeModal");
    const modal = document.getElementById("modalForm");

    openModal.onclick = function() {
        modal.style.display = "flex";
    }

    closeModal.onclick = function() {
        modal.style.display = "none";
    }

    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>

</body>
</html>
