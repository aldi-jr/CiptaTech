<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard IT/PIC</title>

    <link rel="stylesheet" href="{{ asset('css/itsupport.css') }}">

    <style>
        /* Fix tombol tidak bisa diklik */
        .header-bar, .welcome-header {
            position: relative;
            z-index: 1;
        }
        .content-section {
            position: relative;
            z-index: 2;
        }

        /* Modal overlay */
        .modal-overlay, .modal-hapus-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.55);
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .modal-box, .modal-hapus-box {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            width: 420px;
        }

        .modal-box label {
            margin-top: 7px;
            display: block;
        }

        .modal-box input, .modal-box select {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            background: #eee;
            border-radius: 6px;
            border: none;
        }

        .btn-submit {
            background: #1a4fff;
            color: white;
            padding: 10px 18px;
            border: none;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-close {
            background: #aaa;
            color: white;
            padding: 9px 14px;
            margin-left: 8px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>

</head>

<body>
    <div class="container">

        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="logo">
                <div class="logo-circle">
                    <div class="logo-text">CTI</div>
                    <div class="logo-subtext">LPK CTI</div>
                </div>
            </div>

            <nav class="nav-menu">
                <a class="nav-item active">ANGGOTA</a>
                <a class="nav-item">TUGAS</a>
                <a class="nav-item">AKTIVITAS</a>

            </nav>

            <button class="logout-btn">LOGOUT</button>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <div class="header-bar">
                <span class="dashboard-title">Dashboard IT/PIC</span>
            </div>

            <div class="welcome-header">
                Selamat Datang, di CiptaTech!
            </div>

            <div class="content-section">
                <div class="section-header">
                    <span>IT SUPPORT</span>
                </div>

                <div class="toolbar">
                    <button class="add-btn" onclick="bukaTambah()">+ Anggota</button>
                    <div class="search-box">
                        <input type="text" placeholder="cari">
                    </div>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Divisi</th>
                            <th>No. Telp</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>

                   <tbody>
    <tr>
        <td>1</td>
        <td>Mita</td>
        <td>F</td>
        <td>IT Support</td>
        <td>0123456789</td>

        <td>
            <button class="btn-edit"
                onclick='bukaEdit({
                    id: 1,
                    nama: "Mita",
                    kelas: "F",
                    divisi: "IT Support",
                    telp: "0123456789"
                })'>
                Edit
            </button>

            <button class="btn-delete" onclick="bukaModal(1)">Hapus</button>
        </td>
    </tr>

    <tr>
        <td>2</td>
        <td>Muti</td>
        <td>B</td>
        <td>Bus</td>
        <td>01234568</td>

        <td>
            <button class="btn-edit"
                onclick='bukaEdit({
                    id: 2,
                    nama: "Muti",
                    kelas: "B",
                    divisi: "Bus",
                    telp: "01234568"
                })'>
                Edit
            </button>

            <button class="btn-delete" onclick="bukaModal(2)">Hapus</button>
        </td>
    </tr>
</tbody>


                </table>
            </div>

        </main>
    </div>


    <!-- MODAL HAPUS ANGGOTA -->
<div id="modalHapus" class="modal-overlay">
    <div class="modal-box">
        <h3 class="modal-title">Apakah anda yakin ingin</h3>
        <h3 class="modal-title">menghapus anggota?</h3>

        <form id="formHapus" method="POST" class="modal-buttons">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-ya">YA</button>
            <button type="button" class="btn-tidak" onclick="tutupHapus()">TIDAK</button>
        </form>
    </div>
</div>

<style>
/* Overlay */
.modal-overlay {
    display:none;
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    background:rgba(0,0,0,0.55);
    backdrop-filter: blur(3px);
    justify-content:center;
    align-items:center;
    z-index:9999;
}

/* Box Modal */
.modal-box {
    background:#fff;
    padding:25px 25px 30px;
    border-radius:12px;
    width:450px;
    text-align:center;
    box-shadow:0px 4px 15px rgba(0,0,0,0.3);
    animation:zoom .15s ease-in-out;
}

/* Animasi masuk */
@keyframes zoom {
    0% { transform:scale(.8); opacity:.5; }
    100% { transform:scale(1); opacity:1; }
}

/* Title style */
.modal-title {
    font-size:18px;
    font-weight:600;
    color:#303030;
    line-height:1.2;
    margin-bottom:8px;
}

/* Buttons section */
.modal-buttons {
    margin-top:18px;
    display:flex;
    justify-content:center;
    gap:18px;
}

/* Button YA */
.btn-ya {
    background:#28a745;
    border:none;
    color:white;
    font-weight:600;
    padding:10px 35px;
    border-radius:7px;
    cursor:pointer;
    font-size:15px;
}

/* Button TIDAK */
.btn-tidak {
    background:#d40000;
    border:none;
    color:white;
    font-weight:600;
    padding:10px 35px;
    border-radius:7px;
    cursor:pointer;
    font-size:15px;
}

/* Hover effects */
.btn-ya:hover {
    background:#23953d;
}
.btn-tidak:hover {
    background:#bd0000;
}
</style>

<script>
// Munculkan modal hapus
function bukaHapus(url){
    document.getElementById("modalHapus").style.display = "flex";
    document.getElementById("formHapus").action = url;
}

// Tutup modal
function tutupHapus(){
    document.getElementById("modalHapus").style.display = "none";
}
</script>

<!-- MODAL TAMBAH ANGGOTA (Tampilan Disesuaikan) -->
<div id="modalTambah" class="modal-overlay">
    <div class="modal-box form-style" style="max-width:800px; padding:40px; background:white; border-radius:10px;">

        <h2 class="form-title" style="font-size:32px; margin-bottom:30px; font-weight:600;">Tambah Anggota</h2>

        <form action="/it-support/tambah" method="POST" style="width:100%;">
            @csrf

            <div class="form-group" style="display:flex; align-items:center; margin-bottom:25px;">
                <label style="width:150px; font-size:22px;">Nama</label>
                <input type="text" name="nama" required style="flex:1; padding:15px; background:#f1f1f1; border:none; font-size:18px;">
            </div>

            <div class="form-group" style="display:flex; align-items:center; margin-bottom:25px;">
                <label style="width:150px; font-size:22px;">Kelas</label>
                <input type="text" name="kelas" required style="flex:1; padding:15px; background:#f1f1f1; border:none; font-size:18px;">
            </div>

            <div class="form-group" style="display:flex; align-items:center; margin-bottom:25px;">
                <label style="width:150px; font-size:22px;">Divisi</label>
                <select name="divisi" style="flex:1; padding:15px; background:#f1f1f1; border:none; font-size:18px;">
                    <option value="IT Support">IT Support</option>
                    <option value="Bus">Bus</option>
                </select>
            </div>

            <div class="form-group" style="display:flex; align-items:center; margin-bottom:25px;">
                <label style="width:150px; font-size:22px;">No. Telp</label>
                <input type="text" name="telp" style="flex:1; padding:15px; background:#f1f1f1; border:none; font-size:18px;">
            </div>

            <div class="form-action" style="display:flex; justify-content:flex-end; gap:15px; margin-top:30px;">
                <button class="btn-submit" type="submit" style="padding:12px 25px; background:#3b5bdb; border:none; color:white; font-size:18px; border-radius:6px; cursor:pointer;">+ Anggota</button>
                <button class="btn-close" type="button" onclick="tutupTambah()" style="padding:12px 25px; background:#aaa; border:none; color:white; font-size:18px; border-radius:6px; cursor:pointer;">Tutup</button>
            </div>

        </form>
    </div>
</div>

<!-- MODAL EDIT ANGGOTA -->
<div id="modalEdit" class="modal-overlay">
    <div class="modal-box form-style" style="max-width:800px; padding:40px; background:white; border-radius:10px;">

        <h2 class="form-title" style="font-size:32px; margin-bottom:30px; font-weight:600;">Edit Anggota</h2>

        <form id="formEdit" method="POST" style="width:100%;">
            @csrf
            @method('PUT')

            <div class="form-group" style="display:flex; align-items:center; margin-bottom:25px;">
                <label style="width:150px; font-size:22px;">Nama</label>
                <input id="editNama" type="text" name="nama" required 
                       style="flex:1; padding:15px; background:#f1f1f1; border:none; font-size:18px;">
            </div>

            <div class="form-group" style="display:flex; align-items:center; margin-bottom:25px;">
                <label style="width:150px; font-size:22px;">Kelas</label>
                <input id="editKelas" type="text" name="kelas" required 
                       style="flex:1; padding:15px; background:#f1f1f1; border:none; font-size:18px;">
            </div>

            <div class="form-group" style="display:flex; align-items:center; margin-bottom:25px;">
                <label style="width:150px; font-size:22px;">Divisi</label>
                <select id="editDivisi" name="divisi" 
                        style="flex:1; padding:15px; background:#f1f1f1; border:none; font-size:18px;">
                    <option value="IT Support">IT Support</option>
                    <option value="Bus">Bus</option>
                </select>
            </div>

            <div class="form-group" style="display:flex; align-items:center; margin-bottom:25px;">
                <label style="width:150px; font-size:22px;">No. Telp</label>
                <input id="editTelp" type="text" name="telp" 
                       style="flex:1; padding:15px; background:#f1f1f1; border:none; font-size:18px;">
            </div>

            <div class="form-action" style="display:flex; justify-content:flex-end; gap:15px; margin-top:30px;">
                <button class="btn-submit" type="submit" 
                        style="padding:12px 25px; background:#3b5bdb; border:none; color:white; font-size:18px; border-radius:6px; cursor:pointer;">
                    Simpan Perubahan
                </button>
                <button class="btn-close" type="button" onclick="tutupEdit()" 
                        style="padding:12px 25px; background:#aaa; border:none; color:white; font-size:18px; border-radius:6px; cursor:pointer;">
                    Tutup
                </button>
            </div>

        </form>

    </div>
</div>







    <!-- JAVASCRIPT -->
    <script>
        let idHapus = null;

        function bukaModal(id) {
            idHapus = id;
            document.getElementById("modalHapus").style.display = "flex";
            document.getElementById("btnHapusConfirm").href = "/it-support/hapus/" + id;
        }

        function tutupModal() {
            document.getElementById("modalHapus").style.display = "none";
        }

        function bukaTambah() {
            document.getElementById("modalTambah").style.display = "flex";
        }

        function tutupTambah() {
            document.getElementById("modalTambah").style.display = "none";
        }

       function bukaEdit(data) {
    document.getElementById("modalEdit").style.display = "flex";

    document.getElementById("editNama").value = data.nama;
    document.getElementById("editKelas").value = data.kelas;
    document.getElementById("editDivisi").value = data.divisi;
    document.getElementById("editTelp").value = data.telp;

    document.getElementById("formEdit").action = "/it-support/update/" + data.id;
}

function tutupEdit() {
    document.getElementById("modalEdit").style.display = "none";
}
    </script>

</body>
</html>
