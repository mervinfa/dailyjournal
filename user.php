<div class="container">
    <button type="button" class="btn btn-secondary mb-2" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
        <i class="bi bi-plus-lg"></i> Tambah User
    </button>
    <div class="row">
        <div class="table-responsive" id="user_data">
            </div>
    </div>
</div>

<div class="modal fade" id="modalTambahUser" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Tambah User</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="formGroupExampleInput" class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" placeholder="Tuliskan Username" required>
                    </div>
                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" placeholder="Tuliskan Password" required>
                    </div>
                    <div class="mb-3">
                        <label for="formGroupExampleInput3" class="form-label">Foto Profil</label>
                        <input type="file" class="form-control" name="foto">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <input type="submit" value="simpan" name="simpan" class="btn btn-primary">
                </div>
            </form>
        </div>
    </div>
</div>
<script>
$(document).ready(function(){
    load_data();
    function load_data(hlm){
        $.ajax({
            url : "user_data.php",
            method : "POST",
            data : { hlm: hlm },
            success : function(data){
                    $('#user_data').html(data);
            }
        })
    } 

    $(document).on('click', '.halaman', function(){
        var hlm = $(this).attr("id");
        load_data(hlm);
    });
});
</script>

<?php
if ($_SESSION['username'] != 'admin' && $_SESSION['username'] != 'danny') {
    echo "
    <script>
        alert('Perhatian! Anda tidak memiliki hak akses untuk membuka halaman ini.');
        document.location='admin.php?page=dashboard';
    </script>
    ";
    die; // Hentikan script agar konten di bawahnya tidak dimuat
}

include "upload_foto.php";

// Jika tombol simpan diklik
if (isset($_POST['simpan'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $foto = '';
    $nama_gambar = $_FILES['foto']['name'];

    // Jika ada file gambar yang dikirim
    if ($nama_gambar != '') {
        $cek_upload = upload_foto($_FILES["foto"]);
        if ($cek_upload['status']) {
            $foto = $cek_upload['message'];
        } else {
            echo "<script>
                alert('" . $cek_upload['message'] . "');
                document.location='admin.php?page=user';
            </script>";
            die;
        }
    }

    // Cek apakah ini EDIT atau INSERT
    if (isset($_POST['id'])) {
        // --- UPDATE DATA ---
        $id = $_POST['id'];

        // Cek ganti gambar
        if ($nama_gambar == '') {
            $foto = $_POST['foto_lama'];
        } else {
            // Hapus gambar lama jika ada dan bukan default
            if ($_POST['foto_lama'] != '') {
                @unlink("img/" . $_POST['foto_lama']);
            }
        }

        // Logika Update Password:
        // Jika password diisi, update password. Jika kosong, pakai password lama (tidak diubah)
        if ($password == '') {
            // Update tanpa ganti password
            $stmt = $conn->prepare("UPDATE user SET username=?, foto=? WHERE id=?");
            $stmt->bind_param("ssi", $username, $foto, $id);
        } else {
            // Update dengan ganti password (MD5)
            $password_hash = md5($password);
            $stmt = $conn->prepare("UPDATE user SET username=?, password=?, foto=? WHERE id=?");
            $stmt->bind_param("sssi", $username, $password_hash, $foto, $id);
        }
        
        $simpan = $stmt->execute();
    } else {
        // --- INSERT DATA BARU ---
        $password_hash = md5($password); // Enkripsi MD5
        $stmt = $conn->prepare("INSERT INTO user (username, password, foto) VALUES (?,?,?)");
        $stmt->bind_param("sss", $username, $password_hash, $foto);
        $simpan = $stmt->execute();
    }

    if ($simpan) {
        echo "<script>
            alert('Simpan data sukses');
            document.location='admin.php?page=user';
        </script>";
    } else {
        echo "<script>
            alert('Simpan data gagal');
            document.location='admin.php?page=user';
        </script>";
    }

    $stmt->close();
    $conn->close();
}

// Jika tombol hapus diklik
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];
    $foto = $_POST['foto'];

    if ($foto != '') {
        // Hapus file foto
        @unlink("img/" . $foto);
    }

    $stmt = $conn->prepare("DELETE FROM user WHERE id = ?");
    $stmt->bind_param("i", $id);
    $hapus = $stmt->execute();

    if ($hapus) {
        echo "<script>
            alert('Hapus data sukses');
            document.location='admin.php?page=user';
        </script>";
    } else {
        echo "<script>
            alert('Hapus data gagal');
            document.location='admin.php?page=user';
        </script>";
    }

    $stmt->close();
    $conn->close();
}
?>